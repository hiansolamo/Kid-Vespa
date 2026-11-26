<?php
include "partes/protecao.php";
include "conexao.php";
include "partes/loja.php";

$resumo = mysqli_query($con, "SELECT COUNT(*) AS qtd,
                                     SUM(CASE WHEN status <> 'Cancelado' THEN total ELSE 0 END) AS soma,
                                     SUM(CASE WHEN status NOT IN ('Entregue', 'Cancelado') THEN 1 ELSE 0 END) AS abertos
                              FROM pedidos");
$dadosResumo = mysqli_fetch_assoc($resumo);
$totalPedidos = $dadosResumo["qtd"];
$totalVendido = $dadosResumo["soma"] ?? 0;
$pedidosAbertos = $dadosResumo["abertos"] ?? 0;

$clientes = mysqli_query($con, "SELECT COUNT(*) AS qtd FROM clientes");
$totalClientes = mysqli_fetch_assoc($clientes)["qtd"];

$resultado = mysqli_query($con, "SELECT * FROM pedidos ORDER BY criado_em DESC");

$stmtItens = mysqli_prepare($con,
    "SELECT itens_pedido.quantidade, itens_pedido.sabor, produtos.nome,
            GROUP_CONCAT(adicionais.nome SEPARATOR ', ') AS adicionais
     FROM itens_pedido
     JOIN produtos ON produtos.id = itens_pedido.produto_id
     LEFT JOIN itens_adicionais ON itens_adicionais.item_id = itens_pedido.id
     LEFT JOIN produtos AS adicionais ON adicionais.id = itens_adicionais.produto_id
     WHERE itens_pedido.pedido_id = ?
     GROUP BY itens_pedido.id");

function buscarItens($stmtItens, $pedidoId) {
    mysqli_stmt_bind_param($stmtItens, "i", $pedidoId);
    mysqli_stmt_execute($stmtItens);
    $resultadoItens = mysqli_stmt_get_result($stmtItens);

    $textos = [];
    while ($item = mysqli_fetch_assoc($resultadoItens)) {
        $texto = $item["quantidade"] . "x " . htmlspecialchars($item["nome"]);
        if ($item["sabor"]) {
            $texto = $texto . " (" . htmlspecialchars($item["sabor"]) . ")";
        }
        if ($item["adicionais"]) {
            $texto = $texto . "<br><small>+ " . htmlspecialchars($item["adicionais"]) . "</small>";
        }
        $textos[] = $texto;
    }
    return implode("<br>", $textos);
}

$titulo = "Pedidos recebidos";
$pagina = "pedidos";
include "partes/topo.php";
?>

    <main>
        <section>
            <h2>Pedidos recebidos</h2>
            <p style="margin-bottom: 20px;">
                Olá, <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?>!
                A loja está <strong><?php echo lojaAberta() ? "aberta" : "fechada"; ?></strong> agora.
            </p>

            <?php if (isset($_GET["atualizado"])) { ?>
                <div class="aviso" style="width: 100%; margin: 0 0 20px;">Status do pedido nº <?php echo (int) $_GET["atualizado"]; ?> atualizado.</div>
            <?php } ?>

            <div class="resumo">
                <div>Total de pedidos <strong><?php echo $totalPedidos; ?></strong></div>
                <div>Em andamento <strong><?php echo $pedidosAbertos; ?></strong></div>
                <div>Clientes cadastrados <strong><?php echo $totalClientes; ?></strong></div>
                <div>Valor vendido <strong>R$ <?php echo number_format($totalVendido, 2, ",", "."); ?></strong></div>
            </div>

            <?php if ($totalPedidos == 0) { ?>
                <p>Nenhum pedido ainda. <a href="pedido.php">Faça o primeiro!</a></p>
            <?php } else { ?>
                <div class="tabela-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nº</th>
                                <th>Cliente</th>
                                <th>Entrega</th>
                                <th>Itens</th>
                                <th>Pagamento</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pedido = mysqli_fetch_assoc($resultado)) { ?>
                                <tr class="<?php echo $pedido["status"] == "Cancelado" ? "pedido-cancelado" : ""; ?>">
                                    <td>
                                        <?php echo $pedido["id"]; ?>
                                        <br><small><?php echo date("d/m H:i", strtotime($pedido["criado_em"])); ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($pedido["nome"]); ?>
                                        <br><small><?php echo htmlspecialchars($pedido["telefone"]); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($pedido["tipo_entrega"] == "retirada") { ?>
                                            Retirada no balcão
                                        <?php } else { ?>
                                            <?php echo htmlspecialchars($pedido["endereco"]); ?>
                                            <?php if ($pedido["complemento"]) { ?>
                                                <br><small><?php echo htmlspecialchars($pedido["complemento"]); ?></small>
                                            <?php } ?>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php echo buscarItens($stmtItens, $pedido["id"]); ?>
                                        <?php if ($pedido["observacoes"]) { ?>
                                            <br><small>Obs.: <?php echo htmlspecialchars($pedido["observacoes"]); ?></small>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($pedido["forma_pagamento"]); ?>
                                        <?php if ($pedido["troco_para"]) { ?>
                                            <br><small>Troco para R$ <?php echo number_format($pedido["troco_para"], 2, ",", "."); ?></small>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        R$ <?php echo number_format($pedido["total"], 2, ",", "."); ?>
                                        <?php if ($pedido["taxa_entrega"] > 0) { ?>
                                            <br><small>com taxa de R$ <?php echo number_format($pedido["taxa_entrega"], 2, ",", "."); ?></small>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <form action="atualizar_status.php" method="post" class="form-status">
                                            <input type="hidden" name="pedido_id" value="<?php echo $pedido["id"]; ?>">
                                            <select name="status">
                                                <?php foreach ($statusPedido as $status) { ?>
                                                    <option value="<?php echo $status; ?>" <?php echo $pedido["status"] == $status ? "selected" : ""; ?>><?php echo $status; ?></option>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" class="botao-salvar">Salvar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </section>
    </main>

<?php include "partes/rodape.php"; ?>

</body>
</html>
<?php mysqli_close($con); ?>
