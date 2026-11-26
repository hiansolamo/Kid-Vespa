<?php
include "conexao.php";

$sql = "SELECT produtos.*, GROUP_CONCAT(sabores.nome ORDER BY sabores.id SEPARATOR '|') AS sabores
        FROM produtos
        LEFT JOIN sabores ON sabores.produto_id = produtos.id
        WHERE produtos.codigo IN ('classico', 'bacon', 'duplo')
        GROUP BY produtos.id
        ORDER BY produtos.preco";
$resultado = mysqli_query($con, $sql);

$titulo = "Início";
$pagina = "inicio";
include "partes/topo.php";
?>

    <main>
        <section class="banner">
            <img src="img/mascote.png" alt="Mascote Kid Vespa" class="mascote-banner">
            <div class="banner-texto">
                <h1>Hambúrguer na brasa, do jeito certo</h1>
                <p>Peça pelo site e receba em casa ou retire no balcão.</p>
                <a href="pedido.php" class="botao">Peça agora</a>
            </div>
        </section>

        <section>
            <h2>Mais pedidos</h2>
            <div class="grade">
                <?php
                while ($produto = mysqli_fetch_assoc($resultado)) {
                    include "partes/card.php";
                }
                ?>
            </div>
            <p style="margin-top: 20px;"><a href="cardapio.php">Ver o cardápio completo &rarr;</a></p>
        </section>

        <section class="duas-colunas">
            <div>
                <h2>Sobre nós</h2>
                <p>
                    A Kid Vespa nasceu em 2026 com uma ideia simples: hambúrguer artesanal
                    feito na brasa, com ingredientes frescos e preço justo. Agora você pode
                    pedir direto pelo site, sem precisar ligar.
                </p>
            </div>
            <div>
                <h2>Horário</h2>
                <ul>
                    <li>Terça a quinta: 18h às 23h</li>
                    <li>Sexta e sábado: 18h às 0h</li>
                    <li>Domingo: 18h às 22h</li>
                    <li>Segunda: fechado</li>
                </ul>
            </div>
        </section>
    </main>

<?php include "partes/janela.php"; ?>

<?php include "partes/rodape.php"; ?>

    <script src="js/produto.js"></script>
</body>
</html>
<?php mysqli_close($con); ?>
