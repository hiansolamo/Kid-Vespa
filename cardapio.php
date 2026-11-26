<?php
include "conexao.php";

$sql = "SELECT produtos.*, GROUP_CONCAT(sabores.nome ORDER BY sabores.id SEPARATOR '|') AS sabores
        FROM produtos
        LEFT JOIN sabores ON sabores.produto_id = produtos.id
        WHERE produtos.categoria <> 'adicional'
        GROUP BY produtos.id
        ORDER BY FIELD(produtos.categoria, 'lanche', 'acompanhamento', 'bebida', 'sobremesa'), produtos.id";
$resultado = mysqli_query($con, $sql);

$titulo = "Cardápio";
$pagina = "cardapio";
include "partes/topo.php";
?>

    <main>
        <section>
            <h2>Cardápio</h2>

            <div class="filtros">
                <button class="filtro ativo" data-categoria="todos">Todos</button>
                <button class="filtro" data-categoria="lanche">Lanches</button>
                <button class="filtro" data-categoria="acompanhamento">Acompanhamentos</button>
                <button class="filtro" data-categoria="bebida">Bebidas</button>
                <button class="filtro" data-categoria="sobremesa">Sobremesas</button>
            </div>

            <div class="grade">
                <?php
                while ($produto = mysqli_fetch_assoc($resultado)) {
                    include "partes/card.php";
                }
                ?>
            </div>

            <p style="margin-top: 30px;">
                <a href="pedido.php" class="botao">Fazer meu pedido</a>
            </p>
        </section>
    </main>

<?php include "partes/janela.php"; ?>

<?php include "partes/rodape.php"; ?>

    <script src="js/cardapio.js"></script>
    <script src="js/produto.js"></script>
</body>
</html>
<?php mysqli_close($con); ?>
