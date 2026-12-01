
<?php
require_once "proteger.php";
require_once "conexao.php";

if (!isset($_GET["id"]) || !ctype_digit((string)$_GET["id"])) {
    header("Location: listar.php");
    exit;
}

$id = (int) $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = ?");
$stmt->execute([$id]);
$funcionario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$funcionario) {
    header("Location: listar.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $cpf = trim($_POST["cpf"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $cargo = trim($_POST["cargo"] ?? "");
    $salario = $_POST["salario"] ?? "";
    $departamento = $_POST["departamento"] ?? "";

    if ($nome === "" || $cpf === "" || $cargo === "" ||
        $salario === "" || $departamento === "") {

        $mensagem = "Preencha todos os campos obrigatórios.";

    } elseif (!is_numeric($salario) || $salario < 0 ||
              !ctype_digit((string)$departamento)) {

        $mensagem = "Verifique o salário e o departamento.";

    } else {

        try {
            $sql = "UPDATE funcionarios SET
                    nome = ?, cpf = ?, telefone = ?,
                    cargo = ?, salario = ?, departamento_id = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $nome,
                $cpf,
                $telefone,
                $cargo,
                $salario,
                $departamento,
                $id
            ]);

            header("Location: listar.php?atualizado=1");
            exit;

        } catch (PDOException $e) {
            $mensagem = "Erro ao atualizar. Verifique se o CPF já está cadastrado.";
        }
    }

    $funcionario["nome"] = $nome;
    $funcionario["cpf"] = $cpf;
    $funcionario["telefone"] = $telefone;
    $funcionario["cargo"] = $cargo;
    $funcionario["salario"] = $salario;
    $funcionario["departamento_id"] = $departamento;
}

$departamentos = $pdo->query(
    "SELECT * FROM departamentos ORDER BY nome"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Líder RH - Editar Funcionário</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f8f4;
    color: #34443a;
}

.sidebar {
    width: 240px;
    height: 100vh;
    background: #dcefe0;
    position: fixed;
    padding: 30px 20px;
}

.sidebar h2 {
    color: #347348;
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    padding: 14px;
    margin-bottom: 10px;
    text-decoration: none;
    color: #345b3d;
    border-radius: 8px;
}

.sidebar a:hover,
.sidebar .ativo {
    background: #a9d5b3;
}

.sidebar .sair {
    margin-top: 35px;
    color: #a13e3e;
}

.conteudo {
    margin-left: 240px;
    padding: 35px;
}

.topo {
    margin-bottom: 30px;
}

.topo h1 {
    color: #347348;
    margin-bottom: 8px;
}

.painel {
    background: white;
    padding: 30px;
    border-radius: 12px;
    max-width: 850px;
    box-shadow: 0 3px 12px #0000000d;
}

.painel h2 {
    color: #347348;
    margin-bottom: 25px;
}

.grupo {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #46634d;
}

input, select {
    width: 100%;
    padding: 13px;
    border: 1px solid #dce7de;
    border-radius: 7px;
    outline: none;
    background: white;
}

.linha {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

button, .botao {
    display: inline-block;
    padding: 13px 20px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    text-decoration: none;
    color: white;
    background: #347348;
}

.cancelar {
    background: #777;
}

.mensagem {
    background: #fce8e8;
    color: #9c3333;
    padding: 13px;
    border-radius: 7px;
    margin-bottom: 20px;
}

@media(max-width: 800px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .conteudo {
        margin-left: 0;
        padding: 20px;
    }

    .linha {
        grid-template-columns: 1fr;
        gap: 0;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <h2>Líder RH</h2>

    <a href="index.php">Painel inicial</a>
    <a href="funcionarios.php">Cadastrar funcionário</a>
    <a href="listar.php" class="ativo">Funcionários</a>
    <a href="logout.php" class="sair">Sair do sistema</a>
</aside>

<main class="conteudo">

    <div class="topo">
        <h1>Editar funcionário</h1>
        <p>Atualize as informações do funcionário.</p>
    </div>

    <section class="painel">

        <h2>Informações do funcionário</h2>

        <?php if ($mensagem): ?>
            <div class="mensagem">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="grupo">
                <label>Nome completo</label>
                <input type="text" name="nome"
                       value="<?= htmlspecialchars($funcionario["nome"]) ?>" required>
            </div>

            <div class="linha">

                <div class="grupo">
                    <label>CPF</label>
                    <input type="text" name="cpf" maxlength="14"
                           value="<?= htmlspecialchars($funcionario["cpf"]) ?>" required>
                </div>

                <div class="grupo">
                    <label>Telefone</label>
                    <input type="text" name="telefone"
                           value="<?= htmlspecialchars($funcionario["telefone"] ?? "") ?>">
                </div>

            </div>

            <div class="linha">

                <div class="grupo">
                    <label>Cargo</label>
                    <input type="text" name="cargo"
                           value="<?= htmlspecialchars($funcionario["cargo"]) ?>" required>
                </div>

                <div class="grupo">
                    <label>Salário</label>
                    <input type="number" name="salario" step="0.01" min="0"
                           value="<?= htmlspecialchars((string)$funcionario["salario"]) ?>" required>
                </div>

            </div>

            <div class="grupo">
                <label>Departamento</label>

                <select name="departamento" required>
                    <option value="">Selecione</option>

                    <?php foreach ($departamentos as $dep): ?>
                        <option value="<?= (int)$dep["id"] ?>"
                            <?= $dep["id"] == $funcionario["departamento_id"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($dep["nome"]) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit">Salvar alterações</button>
            <a href="listar.php" class="botao cancelar">Cancelar</a>

        </form>

    </section>

</main>

</body>
</html>
