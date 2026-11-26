<article class="card" data-categoria="<?php echo $produto["categoria"]; ?>"
         data-codigo="<?php echo $produto["codigo"]; ?>"
         data-nome="<?php echo htmlspecialchars($produto["nome"]); ?>"
         data-descricao="<?php echo htmlspecialchars($produto["descricao"]); ?>"
         data-preco="<?php echo $produto["preco"]; ?>"
         data-sabores="<?php echo htmlspecialchars($produto["sabores"] ?? ""); ?>"
         data-imagem="img/<?php echo $produto["imagem"]; ?>">
    <img src="img/<?php echo $produto["imagem"]; ?>" alt="<?php echo htmlspecialchars($produto["nome"]); ?>">
    <div class="card-texto">
        <h3><?php echo htmlspecialchars($produto["nome"]); ?></h3>
        <p><?php echo htmlspecialchars($produto["descricao_curta"]); ?></p>
        <span class="preco">R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></span>
    </div>
</article>
