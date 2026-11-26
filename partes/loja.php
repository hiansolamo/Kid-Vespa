<?php
date_default_timezone_set("America/Sao_Paulo");

$taxaEntrega = 6.00;

$formasPagamento = ["Pix", "Cartão na entrega", "Dinheiro"];

$statusPedido = ["Recebido", "Confirmado", "Em preparo", "Saiu para entrega", "Pronto para retirada", "Entregue", "Cancelado"];

$modoDemonstracao = false;

$horarios = [
    0 => [18, 22],
    1 => null,
    2 => [18, 23],
    3 => [18, 23],
    4 => [18, 23],
    5 => [18, 24],
    6 => [18, 24]
];

function lojaAberta() {
    global $horarios, $modoDemonstracao;

    if ($modoDemonstracao) {
        return true;
    }

    $diaSemana = (int) date("w");
    $hora = (int) date("G");

    if ($horarios[$diaSemana] == null) {
        return false;
    }

    return $hora >= $horarios[$diaSemana][0] && $hora < $horarios[$diaSemana][1];
}

function limparTelefone($telefone) {
    return preg_replace("/[^0-9]/", "", $telefone);
}
?>
