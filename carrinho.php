<?php
session_start();
include "conexao.php";
include "partes/funcoes_carrinho.php";

if (!isset($_SESSION["carrinho"])) {
    $_SESSION["carrinho"] = [];
}

$acao = $_POST["acao"] ?? "";

if ($acao == "adicionar") {
    $codigo     = $_POST["codigo"] ?? "";
    $sabor      = trim($_POST["sabor"] ?? "");
    $adicionais = $_POST["adicionais"] ?? [];
    $quantidade = (int) ($_POST["quantidade"] ?? 1);

    $paginasPermitidas = ["index.php", "cardapio.php"];
    $voltar = $_POST["voltar"] ?? "cardapio.php";
    if (!in_array($voltar, $paginasPermitidas)) {
        $voltar = "cardapio.php";
    }

    if (!is_array($adicionais)) {
        $adicionais = [];
    }
    $adicionais = array_values(array_unique($adicionais));
    sort($adicionais);

    $produtos = buscarProdutos($con);
    $erro = validarItem($produtos, $codigo, $sabor, $adicionais);

    if ($erro == "" && $quantidade >= 1 && $quantidade <= 20) {
        $chave = $codigo . "|" . $sabor . "|" . implode(",", $adicionais);

        if (isset($_SESSION["carrinho"][$chave])) {
            $novaQuantidade = $_SESSION["carrinho"][$chave]["quantidade"] + $quantidade;
            $_SESSION["carrinho"][$chave]["quantidade"] = min($novaQuantidade, 20);
        } else {
            $_SESSION["carrinho"][$chave] = [
                "codigo"     => $codigo,
                "sabor"      => $sabor,
                "adicionais" => $adicionais,
                "quantidade" => $quantidade
            ];
        }

        header("Location: " . $voltar . "?adicionado=" . urlencode($produtos[$codigo]["nome"]));
    } else {
        header("Location: " . $voltar . "?erro=" . urlencode($erro != "" ? $erro : "Quantidade inválida."));
    }
    mysqli_close($con);
    exit;
}

if ($acao == "mudar") {
    $chave = $_POST["chave"] ?? "";
    $mudanca = (int) ($_POST["mudanca"] ?? 0);

    if (isset($_SESSION["carrinho"][$chave])) {
        $novaQuantidade = $_SESSION["carrinho"][$chave]["quantidade"] + $mudanca;

        if ($novaQuantidade <= 0) {
            unset($_SESSION["carrinho"][$chave]);
        } else {
            $_SESSION["carrinho"][$chave]["quantidade"] = min($novaQuantidade, 20);
        }
    }
}

if ($acao == "remover") {
    unset($_SESSION["carrinho"][$_POST["chave"] ?? ""]);
}

if ($acao == "limpar") {
    $_SESSION["carrinho"] = [];
}

mysqli_close($con);
header("Location: pedido.php");
exit;
?>
