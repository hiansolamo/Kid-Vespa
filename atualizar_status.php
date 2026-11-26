<?php
include "partes/protecao.php";
include "conexao.php";
include "partes/loja.php";

$pedidoId = (int) ($_POST["pedido_id"] ?? 0);
$status = $_POST["status"] ?? "";

if ($pedidoId > 0 && in_array($status, $statusPedido)) {
    $stmt = mysqli_prepare($con, "UPDATE pedidos SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $pedidoId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

mysqli_close($con);
header("Location: pedidos.php?atualizado=" . $pedidoId);
exit;
?>
