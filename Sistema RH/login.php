
<?php
session_start();
require_once "conexao.php";

$erro = "";

if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($email === "" || $senha === "") {

        $erro = "Preencha o e-mail e a senha.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, nome, email, senha
             FROM usuarios
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->execute([$email]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario["senha"])) {

            session_regenerate_id(true);

            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];

            header("Location: index.php");
            exit;

        } else {

            $erro = "E-mail ou senha incorretos.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Líder RH - Entrar</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eef4fb;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-container {
    background: white;
    width: 100%;
    max-width: 420px;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 5px 25px #00000010;
}

.logo {
    text-align: center;
    margin-bottom: 30px;
}

.logo h1 {
    color: #1769aa;
    font-size: 32px;
    margin-bottom: 8px;
}

.logo p {
    color: #777;
    font-size: 14px;
}

h2 {
    color: #263746;
    margin-bottom: 25px;
    text-align: center;
}

.grupo {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #34495e;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #d5e0ec;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
}

input:focus {
    border-color: #1769aa;
}

button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 7px;
    background: #1769aa;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #10558d;
}

.erro {
    background: #fdeaea;
    color: #a83232;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
    text-align: center;
}

.criar-conta {
    text-align: center;
    margin-top: 25px;
    color: #777;
    font-size: 14px;
}

.criar-conta a {
    color: #1769aa;
    font-weight: bold;
    text-decoration: none;
}

.criar-conta a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="login-container">

    <div class="logo">
        <h1>Líder RH</h1>
        <p>Gestão de Pessoas</p>
    </div>

    <h2>Entrar no sistema</h2>

    <?php if ($erro): ?>
        <div class="erro">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="grupo">
            <label>E-mail</label>
            <input
                type="email"
                name="email"
                placeholder="Digite seu e-mail"
                autocomplete="username"
                required
            >
        </div>

        <div class="grupo">
            <label>Senha</label>
            <input
                type="password"
                name="senha"
                placeholder="Digite sua senha"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit">Entrar</button>

    </form>

    <div class="criar-conta">
        Não tem uma conta?
        <a href="registrar.php">Criar conta</a>
    </div>

</div>

</body>
</html>
