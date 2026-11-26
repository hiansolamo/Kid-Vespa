<?php
session_start();

if (isset($_SESSION["usuario_id"])) {
    header("Location: pedidos.php");
    exit;
}

$erro = "";

if (isset($_POST["email"])) {
    include "conexao.php";

    $email = trim($_POST["email"]);
    $senha = $_POST["senha"] ?? "";

    if ($email == "" || $senha == "") {
        $erro = "Preencha o e-mail e a senha.";
    } else {
        $stmt = mysqli_prepare($con, "SELECT id, nome, senha FROM usuarios WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($usuario && password_verify($senha, $usuario["senha"])) {
            session_regenerate_id(true);
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];

            mysqli_close($con);
            header("Location: pedidos.php");
            exit;
        } else {
            $erro = "E-mail ou senha incorretos.";
        }
    }

    mysqli_close($con);
}

$titulo = "Login";
$pagina = "login";
include "partes/topo.php";
?>

    <main>
        <section>
            <h2>Login</h2>
            <p style="margin-bottom: 20px;">Entre com sua conta.</p>

            <form action="login.php" method="post" class="form-login">
                <?php if ($erro != "") { ?>
                    <p class="msg-erro" style="margin-bottom: 15px;"><?php echo $erro; ?></p>
                <?php } ?>

                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="text" id="email" name="email" placeholder="seu@email.com"
                           value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" required>
                </div>

                <div class="campo">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="botao">Entrar</button>
            </form>
        </section>
    </main>

<?php include "partes/rodape.php"; ?>

</body>
</html>
