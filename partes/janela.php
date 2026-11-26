<?php
$listaAdicionais = mysqli_query($con, "SELECT codigo, nome, preco FROM produtos WHERE categoria = 'adicional' ORDER BY id");
?>
    <dialog id="janelaProduto" class="janela">
        <button class="fechar" id="fecharJanela" aria-label="Fechar">&times;</button>
        <img id="janelaImagem" src="" alt="">
        <div class="janela-texto">
            <h3 id="janelaNome"></h3>
            <p id="janelaDescricao"></p>

            <form action="carrinho.php" method="post" id="formJanela">
                <input type="hidden" name="acao" value="adicionar">
                <input type="hidden" name="codigo" id="janelaCodigo">
                <input type="hidden" name="voltar" value="<?php echo basename($_SERVER["PHP_SELF"]); ?>">

                <div class="opcao" id="grupoSabor">
                    <label for="janelaSabor">Sabor *</label>
                    <select name="sabor" id="janelaSabor"></select>
                    <p class="msg-erro" id="erroSabor"></p>
                </div>

                <div class="opcao" id="grupoAdicionais">
                    <p class="opcao-titulo">Adicionais (em cada lanche)</p>
                    <?php while ($adicional = mysqli_fetch_assoc($listaAdicionais)) { ?>
                        <label class="opcao-check">
                            <input type="checkbox" name="adicionais[]"
                                   value="<?php echo $adicional["codigo"]; ?>"
                                   data-preco="<?php echo $adicional["preco"]; ?>">
                            <?php echo htmlspecialchars($adicional["nome"]); ?>
                            (+ R$ <?php echo number_format($adicional["preco"], 2, ",", "."); ?>)
                        </label>
                    <?php } ?>
                </div>

                <div class="opcao opcao-linha">
                    <label for="janelaQuantidade">Quantidade</label>
                    <input type="number" name="quantidade" id="janelaQuantidade" min="1" max="20" value="1">
                </div>

                <span class="preco" id="janelaPreco"></span>
                <button type="submit" class="botao">Adicionar ao pedido</button>
            </form>
        </div>
    </dialog>
