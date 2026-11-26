<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$logado = isset($_SESSION["usuario_id"]);
$itensCarrinho = array_sum(array_column($_SESSION["carrinho"] ?? [], "quantidade"));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kid Vespa | <?php echo $titulo; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">
            <img src="img/mascote.png" alt="Mascote da Kid Vespa">
            Kid Vespa
        </a>
        <nav>
            <ul>
                <li><a href="index.php" class="<?php echo $pagina == 'inicio' ? 'ativo' : ''; ?>">Início</a></li>
                <li><a href="cardapio.php" class="<?php echo $pagina == 'cardapio' ? 'ativo' : ''; ?>">Cardápio</a></li>
                <li><a href="pedido.php" class="<?php echo $pagina == 'pedido' ? 'ativo' : ''; ?>">Fazer pedido <span class="contador"><?php echo $itensCarrinho; ?></span></a></li>
                <?php if ($logado) { ?>
                    <li><a href="pedidos.php" class="<?php echo $pagina == 'pedidos' ? 'ativo' : ''; ?>">Pedidos recebidos</a></li>
                    <li><a href="logout.php">Sair</a></li>
                <?php } ?>
            </ul>
        </nav>
    </header>

    <?php if (isset($_GET["adicionado"])) { ?>
        <div class="aviso">
            <?php echo htmlspecialchars($_GET["adicionado"]); ?> foi adicionado ao seu pedido.
            <a href="pedido.php">Ver pedido &rarr;</a>
        </div>
    <?php } ?>

    <?php if (isset($_GET["erro"])) { ?>
        <div class="aviso aviso-erro">
            <?php echo htmlspecialchars($_GET["erro"]); ?>
        </div>
    <?php } ?>
