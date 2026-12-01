
<?php
require_once "proteger.php";
require_once "conexao.php";

$mensagem = "";

if (isset($_GET["atualizado"])) {
    $mensagem = "Funcionário atualizado com sucesso!";
}

if (isset($_POST["excluir_id"])) {

    $idExcluir = (int) $_POST["excluir_id"];

    if ($idExcluir > 0) {
        $stmt = $pdo->prepare("DELETE FROM funcionarios WHERE id = ?");
        $stmt->execute([$idExcluir]);

        $mensagem = "Funcionário excluído com sucesso!";
    }
}

$busca = trim($_GET["busca"] ?? "");

$sql = "SELECT f.*, d.nome AS departamento
        FROM funcionarios f
        LEFT JOIN departamentos d ON f.departamento_id = d.id";

if ($busca !== "") {
    $sql .= " WHERE f.nome LIKE :busca
              OR f.cpf LIKE :busca
              OR f.cargo LIKE :busca
              OR d.nome LIKE :busca";
}

$sql .= " ORDER BY f.id DESC";

$stmt = $pdo->prepare($sql);

if ($busca !== "") {
    $stmt->bindValue(":busca", "%$busca%");
}

$stmt->execute();
$funcionarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Líder RH - Funcionários</title>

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
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #0000000d;
}

.acoes {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.pesquisa {
    display: flex;
    gap: 8px;
    flex: 1;
    max-width: 450px;
}

input {
    padding: 12px;
    border: 1px solid #dce7de;
    border-radius: 7px;
    flex: 1;
    min-width: 120px;
}

button, .botao {
    padding: 11px 15px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    text-decoration: none;
    color: white;
    background: #70ad7e;
}

.novo {
    background: #347348;
}

.editar {
    background: #6b9fba;
}

.excluir {
    background: #d66b6b;
}

.tabela {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th, td {
    padding: 15px 12px;
    text-align: left;
    border-bottom: 1px solid #edf1ed;
    font-size: 14px;
}

th {
    color: #477553;
    background: #f3f8f4;
}

.mensagem {
    background: #e1f3e5;
    color: #347348;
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
        <h1>Funcionários</h1>
        <p>Consulte e gerencie os funcionários cadastrados.</p>
    </div>

    <section class="painel">

        <?php if ($mensagem): ?>
            <div class="mensagem">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <div class="acoes">

            <form method="GET" class="pesquisa">
                <input type="text" name="busca"
                       placeholder="Pesquisar por nome, CPF ou cargo..."
                       value="<?= htmlspecialchars($busca) ?>">
                <button type="submit">Pesquisar</button>
            </form>

            <a href="funcionarios.php" class="botao novo">
                + Novo funcionário
            </a>

        </div>

        <div class="tabela">

            <table>

                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>Cargo</th>
                        <th>Departamento</th>
                        <th>Salário</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($funcionarios) > 0): ?>

                    <?php foreach ($funcionarios as $f): ?>

                        <tr>
                            <td><?= htmlspecialchars($f["nome"]) ?></td>
                            <td><?= htmlspecialchars($f["cpf"]) ?></td>
                            <td><?= htmlspecialchars($f["telefone"] ?? "") ?></td>
                            <td><?= htmlspecialchars($f["cargo"]) ?></td>
                            <td><?= htmlspecialchars($f["departamento"] ?? "Sem departamento") ?></td>
                            <td>R$ <?= number_format((float)$f["salario"], 2, ",", ".") ?></td>

                            <td>
                                <a class="botao editar"
                                   href="editar.php?id=<?= (int)$f["id"] ?>">
                                   Editar
                                </a>

                                <form method="POST" style="display:inline"
                                      onsubmit="return confirm('Deseja realmente excluir este funcionário?')">

                                    <input type="hidden" name="excluir_id"
                                           value="<?= (int)$f["id"] ?>">

                                    <button type="submit" class="excluir">
                                        Excluir
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">Nenhum funcionário encontrado.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
