
<?php
session_start();
require_once "conexao.php";

$erro = "";
$sucesso = "";

if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $empresa = trim($_POST["empresa"] ?? "");
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $confirmar = $_POST["confirmar"] ?? "";

    if (
        $empresa === "" ||
        $nome === "" ||
        $email === "" ||
        $senha === "" ||
        $confirmar === ""
    ) {

        $erro = "Preencha todos os campos.";

    } elseif (strlen($empresa) > 150) {

        $erro = "O nome da empresa deve ter até 150 caracteres.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $erro = "Digite um e-mail válido.";

    } elseif (strlen($senha) < 6) {

        $erro = "A senha precisa ter pelo menos 6 caracteres.";

    } elseif ($senha !== $confirmar) {

        $erro = "As senhas não são iguais.";

    } else {

        $verificar = $pdo->prepare(
            "SELECT id FROM usuarios WHERE email = ?"
        );

        $verificar->execute([$email]);

        if ($verificar->fetch()) {

            $erro = "Este e-mail já está cadastrado.";

        } else {

            $senhaHash = password_hash(
                $senha,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare(
                "INSERT INTO usuarios
                (nome, empresa_nome, email, senha)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $nome,
                $empresa,
                $email,
                $senhaHash
            ]);

            $sucesso = "Empresa cadastrada com sucesso! Agora você pode entrar.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Líder RH - Criar Conta</title>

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

.container {
    background: white;
    width: 100%;
    max-width: 440px;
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
    margin-bottom: 18px;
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

.sucesso {
    background: #e5f5eb;
    color: #237443;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
    text-align: center;
}

.voltar {
    text-align: center;
    margin-top: 25px;
    color: #777;
    font-size: 14px;
}

.voltar a {
    color: #1769aa;
    font-weight: bold;
    text-decoration: none;
}

.voltar a:hover {
    text-decoration: underline;
}

</style>
</head>

<body>

<div class="container">

    <div class="logo">
        <h1>Líder RH</h1>
        <p>Gestão de Pessoas</p>
    </div>

    <h2>Criar uma conta</h2>

    <?php if ($erro): ?>
        <div class="erro">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="sucesso">
            <?= htmlspecialchars($sucesso) ?>
            <br><br>
            <a href="login.php">Ir para o login</a>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="grupo">
            <label>Nome da empresa</label>
            <input
                type="text"
                name="empresa"
                maxlength="150"
                placeholder="Digite o nome da empresa"
                value="<?= htmlspecialchars($_POST["empresa"] ?? "") ?>"
                required
            >
        </div>

        <div class="grupo">
            <label>Nome do responsável</label>
            <input
                type="text"
                name="nome"
                maxlength="100"
                placeholder="Digite seu nome"
                value="<?= htmlspecialchars($_POST["nome"] ?? "") ?>"
                required
            >
        </div>

        <div class="grupo">
            <label>E-mail</label>
            <input
                type="email"
                name="email"
                maxlength="150"
                placeholder="Digite seu e-mail"
                value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                required
            >
        </div>

        <div class="grupo">
            <label>Senha</label>
            <input
                type="password"
                name="senha"
                minlength="6"
                placeholder="Crie uma senha"
                required
            >
        </div>

        <div class="grupo">
            <label>Confirmar senha</label>
            <input
                type="password"
                name="confirmar"
                minlength="6"
                placeholder="Digite a senha novamente"
                required
            >
        </div>

        <button type="submit">Criar conta</button>

    </form>

    <div class="voltar">
        Já tem uma conta?
        <a href="login.php">Entrar</a>
    </div>

</div>

</body>
</html>
