
<?php
require_once "proteger.php";
require_once "conexao.php";

// Total de funcionários
$totalFuncionarios = $pdo->query(
    "SELECT COUNT(*) FROM funcionarios"
)->fetchColumn();

// Total de departamentos
$totalDepartamentos = $pdo->query(
    "SELECT COUNT(*) FROM departamentos"
)->fetchColumn();

// Últimos funcionários cadastrados
$ultimosFuncionarios = $pdo->query(
    "SELECT f.nome, f.cargo, f.cpf, d.nome AS departamento
     FROM funcionarios f
     LEFT JOIN departamentos d ON f.departamento_id = d.id
     ORDER BY f.id DESC
     LIMIT 5"
)->fetchAll(PDO::FETCH_ASSOC);

$nomeUsuario = $_SESSION["usuario_nome"] ?? "Usuário";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Líder RH - Painel Inicial</title>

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
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.topo h1 {
    color: #347348;
    margin-bottom: 8px;
}

.usuario {
    background: white;
    padding: 13px 18px;
    border-radius: 9px;
    color: #347348;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #0000000d;
}

.card p {
    color: #777;
    margin-bottom: 12px;
}

.card h2 {
    color: #347348;
    font-size: 30px;
}

.painel {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #0000000d;
}

.painel h2 {
    color: #347348;
    margin-bottom: 20px;
}

.tabela {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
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

@media(max-width: 850px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .conteudo {
        margin-left: 0;
        padding: 20px;
    }

    .cards {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <h2>Líder RH</h2>

    <a href="index.php" class="ativo">Painel inicial</a>
    <a href="funcionarios.php">Cadastrar funcionário</a>
    <a href="listar.php">Funcionários</a>

    <a href="logout.php" class="sair">Sair do sistema</a>

</aside>

<main class="conteudo">

    <div class="topo">

        <div>
            <h1>Painel Inicial</h1>
            <p>Bem-vindo ao sistema de gestão de pessoas.</p>
        </div>

        <div class="usuario">
            Olá, <?= htmlspecialchars($nomeUsuario) ?>!
        </div>

    </div>

    <section class="cards">

        <div class="card">
            <p>Total de funcionários</p>
            <h2><?= $totalFuncionarios ?></h2>
        </div>

        <div class="card">
            <p>Departamentos</p>
            <h2><?= $totalDepartamentos ?></h2>
        </div>

        <div class="card">
            <p>Últimos cadastros</p>
            <h2><?= count($ultimosFuncionarios) ?></h2>
        </div>

    </section>

    <section class="painel">

        <h2>Funcionários recentes</h2>

        <div class="tabela">

            <table>

                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Cargo</th>
                        <th>Departamento</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($ultimosFuncionarios) > 0): ?>

                    <?php foreach ($ultimosFuncionarios as $f): ?>

                        <tr>
                            <td><?= htmlspecialchars($f["nome"]) ?></td>
                            <td><?= htmlspecialchars($f["cpf"]) ?></td>
                            <td><?= htmlspecialchars($f["cargo"]) ?></td>
                            <td><?= htmlspecialchars($f["departamento"] ?? "Sem departamento") ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">Nenhum funcionário cadastrado ainda.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
