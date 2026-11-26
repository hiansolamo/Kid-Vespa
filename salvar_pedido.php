<?php
session_start();
include "conexao.php";
include "partes/funcoes_carrinho.php";
include "partes/loja.php";

$erros = [];
$sucesso = false;
$numeroPedido = 0;
$linhas = [];
$total = 0;

if (isset($_POST["nome"])) {

    $nome           = trim($_POST["nome"]);
    $telefone       = limparTelefone($_POST["telefone"] ?? "");
    $tipoEntrega    = $_POST["tipo_entrega"] ?? "";
    $endereco       = trim($_POST["endereco"] ?? "");
    $complemento    = trim($_POST["complemento"] ?? "");
    $formaPagamento = $_POST["forma_pagamento"] ?? "";
    $trocoTexto     = trim($_POST["troco_para"] ?? "");
    $observacoes    = trim($_POST["observacoes"] ?? "");
    $trocoPara      = null;

    if (!lojaAberta()) {
        $erros[] = "A loja está fechada agora. Tente novamente no nosso horário de funcionamento.";
    }
    if (strlen($nome) < 3) {
        $erros[] = "O nome precisa ter pelo menos 3 letras.";
    }
    if (strlen($telefone) < 10 || strlen($telefone) > 11) {
        $erros[] = "Telefone inválido: informe com DDD, por exemplo (62) 99999-0000.";
    }
    if ($tipoEntrega != "entrega" && $tipoEntrega != "retirada") {
        $erros[] = "Escolha entre entrega ou retirada.";
    }
    if ($tipoEntrega == "entrega" && strlen($endereco) < 5) {
        $erros[] = "Informe o endereço de entrega.";
    }
    if ($tipoEntrega == "retirada") {
        $endereco = "";
        $complemento = "";
    }
    if (!in_array($formaPagamento, $formasPagamento)) {
        $erros[] = "Escolha uma forma de pagamento válida.";
    }

    $carrinho = montarCarrinho($con, $_SESSION["carrinho"] ?? []);
    $linhas = $carrinho["linhas"];
    $produtos = $carrinho["produtos"];
    $total = $carrinho["total"];

    if (count($linhas) == 0) {
        $erros[] = "Seu carrinho está vazio.";
    }

    $taxa = $tipoEntrega == "entrega" ? $taxaEntrega : 0;
    $subtotal = $total;
    $total = $subtotal + $taxa;

    if ($formaPagamento == "Dinheiro" && $trocoTexto != "") {
        $trocoPara = (float) str_replace(",", ".", preg_replace("/[^0-9,\.]/", "", $trocoTexto));
        if ($trocoPara < $total) {
            $erros[] = "O valor do troco precisa ser maior que o total do pedido.";
        }
    }

    if (count($erros) == 0) {
        mysqli_begin_transaction($con);

        try {
            $stmt = mysqli_prepare($con, "SELECT id FROM clientes WHERE telefone = ?");
            mysqli_stmt_bind_param($stmt, "s", $telefone);
            mysqli_stmt_execute($stmt);
            $cliente = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);

            if ($cliente) {
                $clienteId = $cliente["id"];
            } else {
                $stmt = mysqli_prepare($con, "INSERT INTO clientes (nome, telefone, endereco) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $nome, $telefone, $endereco);
                mysqli_stmt_execute($stmt);
                $clienteId = mysqli_insert_id($con);
                mysqli_stmt_close($stmt);
            }

            $sql = "INSERT INTO pedidos (cliente_id, nome, telefone, tipo_entrega, endereco, complemento,
                                         forma_pagamento, troco_para, taxa_entrega, observacoes, total)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "issssssddsd", $clienteId, $nome, $telefone, $tipoEntrega, $endereco,
                                   $complemento, $formaPagamento, $trocoPara, $taxa, $observacoes, $total);
            mysqli_stmt_execute($stmt);
            $numeroPedido = mysqli_insert_id($con);
            mysqli_stmt_close($stmt);

            $stmtItem = mysqli_prepare($con, "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario, sabor) VALUES (?, ?, ?, ?, ?)");
            $stmtAdicional = mysqli_prepare($con, "INSERT INTO itens_adicionais (item_id, produto_id, preco_unitario) VALUES (?, ?, ?)");

            foreach ($linhas as $linha) {
                $produtoId = $linha["produto"]["id"];
                $precoProduto = $linha["produto"]["preco"];
                $sabor = $linha["sabor"] != "" ? $linha["sabor"] : null;

                mysqli_stmt_bind_param($stmtItem, "iiids", $numeroPedido, $produtoId, $linha["quantidade"], $precoProduto, $sabor);
                mysqli_stmt_execute($stmtItem);
                $itemId = mysqli_insert_id($con);

                foreach ($linha["adicionais"] as $codigoAdicional) {
                    $adicional = $produtos[$codigoAdicional];
                    mysqli_stmt_bind_param($stmtAdicional, "iid", $itemId, $adicional["id"], $adicional["preco"]);
                    mysqli_stmt_execute($stmtAdicional);
                }
            }

            mysqli_stmt_close($stmtItem);
            mysqli_stmt_close($stmtAdicional);

            mysqli_commit($con);
            $sucesso = true;
            $_SESSION["carrinho"] = [];
        } catch (Exception $e) {
            mysqli_rollback($con);
            $erros[] = "Erro ao salvar o pedido. Tente novamente.";
        }
    }
} else {
    $erros[] = "Nenhum pedido foi enviado. Use o formulário da página Fazer pedido.";
}

mysqli_close($con);

$titulo = "Pedido";
$pagina = "pedido";
include "partes/topo.php";
?>

    <main>
        <?php if ($sucesso) { ?>
            <div class="caixa">
                <h2>Pedido nº <?php echo $numeroPedido; ?> enviado!</h2>
                <p>Obrigado, <?php echo htmlspecialchars($nome); ?>. Recebemos seu pedido e a loja vai confirmar em instantes pelo telefone informado.</p>
                <ul>
                    <?php foreach ($linhas as $linha) { ?>
                        <li>
                            <?php echo $linha["quantidade"]; ?>x <?php echo htmlspecialchars(descreverItem($linha)); ?>
                            - R$ <?php echo number_format($linha["subtotal"], 2, ",", "."); ?>
                        </li>
                    <?php } ?>
                    <?php if ($taxa > 0) { ?>
                        <li>Taxa de entrega - R$ <?php echo number_format($taxa, 2, ",", "."); ?></li>
                    <?php } ?>
                    <li><strong>Total: R$ <?php echo number_format($total, 2, ",", "."); ?></strong></li>
                </ul>
                <p>
                    <?php if ($tipoEntrega == "entrega") { ?>
                        Entrega em: <?php echo htmlspecialchars($endereco); ?><?php echo $complemento != "" ? " - " . htmlspecialchars($complemento) : ""; ?>
                    <?php } else { ?>
                        Retirada no balcão: Av. Perimetral Norte, 4129 - Vila João Vaz, Goiânia - GO.
                    <?php } ?>
                </p>
                <p>
                    Pagamento: <?php echo htmlspecialchars($formaPagamento); ?>
                    <?php if ($trocoPara) { ?>
                        (troco para R$ <?php echo number_format($trocoPara, 2, ",", "."); ?>)
                    <?php } ?>
                </p>
                <p style="margin-top: 20px;">
                    <a href="index.php" class="botao">Voltar ao início</a>
                    <a href="cardapio.php" class="botao" style="background-color: #444; color: #fff;">Ver cardápio</a>
                </p>
            </div>
        <?php } else { ?>
            <div class="caixa">
                <h2>Não foi possível enviar o pedido</h2>
                <ul>
                    <?php foreach ($erros as $erro) { ?>
                        <li><?php echo $erro; ?></li>
                    <?php } ?>
                </ul>
                <a href="pedido.php" class="botao">Voltar ao formulário</a>
            </div>
        <?php } ?>
    </main>

<?php include "partes/rodape.php"; ?>

</body>
</html>
