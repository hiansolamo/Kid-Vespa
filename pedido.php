<?php
session_start();
include "conexao.php";
include "partes/funcoes_carrinho.php";
include "partes/loja.php";

$carrinho = montarCarrinho($con, $_SESSION["carrinho"] ?? []);
mysqli_close($con);

$aberta = lojaAberta();

$titulo = "Fazer pedido";
$pagina = "pedido";
include "partes/topo.php";
?>

    <main>
        <section>
            <h2>Seu pedido</h2>

            <?php if (count($carrinho["linhas"]) == 0) { ?>
                <div class="caixa">
                    <p>Seu carrinho está vazio.</p>
                    <p style="margin-top: 15px;">
                        <a href="cardapio.php" class="botao">Ver o cardápio</a>
                    </p>
                </div>
            <?php } else { ?>
                <div class="carrinho">
                    <?php foreach ($carrinho["linhas"] as $linha) { ?>
                        <div class="linha-carrinho">
                            <img src="img/<?php echo $linha["produto"]["imagem"]; ?>" alt="<?php echo htmlspecialchars($linha["produto"]["nome"]); ?>">

                            <div class="linha-info">
                                <strong><?php echo htmlspecialchars($linha["produto"]["nome"]); ?></strong>
                                <?php if ($linha["sabor"] != "") { ?>
                                    <small>Sabor: <?php echo htmlspecialchars($linha["sabor"]); ?></small>
                                <?php } ?>
                                <?php if (count($linha["nomes_adicionais"]) > 0) { ?>
                                    <small>Adicionais: <?php echo htmlspecialchars(implode(", ", $linha["nomes_adicionais"])); ?></small>
                                <?php } ?>
                                <small>R$ <?php echo number_format($linha["preco_unitario"], 2, ",", "."); ?> cada</small>
                            </div>

                            <div class="linha-quantidade">
                                <form action="carrinho.php" method="post">
                                    <input type="hidden" name="acao" value="mudar">
                                    <input type="hidden" name="chave" value="<?php echo htmlspecialchars($linha["chave"]); ?>">
                                    <input type="hidden" name="mudanca" value="-1">
                                    <button type="submit" class="botao-qtd" aria-label="Diminuir">&minus;</button>
                                </form>
                                <span><?php echo $linha["quantidade"]; ?></span>
                                <form action="carrinho.php" method="post">
                                    <input type="hidden" name="acao" value="mudar">
                                    <input type="hidden" name="chave" value="<?php echo htmlspecialchars($linha["chave"]); ?>">
                                    <input type="hidden" name="mudanca" value="1">
                                    <button type="submit" class="botao-qtd" aria-label="Aumentar">+</button>
                                </form>
                            </div>

                            <div class="linha-subtotal">
                                R$ <?php echo number_format($linha["subtotal"], 2, ",", "."); ?>
                                <form action="carrinho.php" method="post">
                                    <input type="hidden" name="acao" value="remover">
                                    <input type="hidden" name="chave" value="<?php echo htmlspecialchars($linha["chave"]); ?>">
                                    <button type="submit" class="botao-remover">Remover</button>
                                </form>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="carrinho-rodape">
                        <a href="cardapio.php">&larr; Adicionar mais itens</a>
                        <p class="subtotal">Subtotal: R$ <?php echo number_format($carrinho["total"], 2, ",", "."); ?></p>
                    </div>
                </div>

                <?php if (!$aberta) { ?>
                    <div class="aviso aviso-erro" style="width: 100%; margin: 0 0 25px;">
                        Estamos fechados agora. Você pode montar seu pedido, mas só vai conseguir enviar dentro do horário:
                        terça a quinta das 18h às 23h, sexta e sábado das 18h à 0h e domingo das 18h às 22h.
                    </div>
                <?php } ?>

                <form id="formPedido" action="salvar_pedido.php" method="post"
                      data-subtotal="<?php echo $carrinho["total"]; ?>"
                      data-taxa="<?php echo $taxaEntrega; ?>">

                    <h3 class="titulo-form">Entrega</h3>

                    <fieldset>
                        <label><input type="radio" name="tipo_entrega" value="entrega" checked> Entrega (+ R$ <?php echo number_format($taxaEntrega, 2, ",", "."); ?>)</label>
                        <label><input type="radio" name="tipo_entrega" value="retirada"> Retirar no balcão (grátis)</label>
                    </fieldset>

                    <div id="camposEntrega">
                        <div class="campo">
                            <label for="endereco">Endereço de entrega *</label>
                            <input type="text" id="endereco" name="endereco" placeholder="Rua, número e bairro">
                            <p class="msg-erro" id="erroEndereco"></p>
                        </div>

                        <div class="campo">
                            <label for="complemento">Complemento</label>
                            <input type="text" id="complemento" name="complemento" placeholder="Ex.: apto 302, bloco B, casa dos fundos">
                        </div>
                    </div>

                    <h3 class="titulo-form">Seus dados</h3>

                    <div class="campo">
                        <label for="nome">Nome completo *</label>
                        <input type="text" id="nome" name="nome" placeholder="Digite seu nome">
                        <p class="msg-erro" id="erroNome"></p>
                    </div>

                    <div class="campo">
                        <label for="telefone">Telefone (com DDD) *</label>
                        <input type="tel" id="telefone" name="telefone" placeholder="Ex.: (62) 99999-0000">
                        <p class="msg-erro" id="erroTelefone"></p>
                    </div>

                    <h3 class="titulo-form">Pagamento</h3>

                    <fieldset>
                        <?php foreach ($formasPagamento as $indice => $forma) { ?>
                            <label><input type="radio" name="forma_pagamento" value="<?php echo $forma; ?>" <?php echo $indice == 0 ? "checked" : ""; ?>> <?php echo $forma; ?></label>
                        <?php } ?>
                    </fieldset>

                    <div class="campo" id="campoTroco">
                        <label for="troco">Troco para quanto?</label>
                        <input type="text" id="troco" name="troco_para" placeholder="Ex.: 100 (deixe vazio se não precisar)">
                        <p class="msg-erro" id="erroTroco"></p>
                    </div>

                    <div class="campo">
                        <label for="observacoes">Observações</label>
                        <textarea id="observacoes" name="observacoes" rows="3" placeholder="Ex.: sem cebola, ponto da carne..."></textarea>
                    </div>

                    <div class="resumo-pedido">
                        <p>Subtotal: <span>R$ <?php echo number_format($carrinho["total"], 2, ",", "."); ?></span></p>
                        <p>Taxa de entrega: <span id="valorTaxa">R$ <?php echo number_format($taxaEntrega, 2, ",", "."); ?></span></p>
                        <p class="total">Total: <span id="valorTotal">R$ <?php echo number_format($carrinho["total"] + $taxaEntrega, 2, ",", "."); ?></span></p>
                    </div>

                    <?php if ($aberta) { ?>
                        <button type="submit" name="enviar" class="botao">Enviar pedido</button>
                    <?php } else { ?>
                        <button type="button" class="botao" disabled style="opacity: 0.5; cursor: not-allowed;">Loja fechada</button>
                    <?php } ?>
                </form>
            <?php } ?>
        </section>
    </main>

<?php include "partes/rodape.php"; ?>

    <script src="js/pedido.js"></script>
</body>
</html>
