<?php

$host  = "localhost";
$user  = "SEU_USUARIO";
$senha = "SUA_SENHA";
$banco = "hamburgueria";

$con = mysqli_connect($host, $user, $senha, $banco);

if (!$con) {
    die("Falha na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");
?>
