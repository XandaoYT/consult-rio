<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../db/conexao.php';

$pacientes = $conn->query("SELECT * FROM pacientes ORDER BY nome")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Pacientes</title>
    <link href="../css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    
    <h3>Pacientes</h3>
    <a href="cadastrar_paciente.php" class="btn btn-primary mb-3">Novo Paciente</a>
    <table class="table table-bordered table-striped">
        <thead>
    <tr>
        <th>Nome</th><th>Telefone</th><th>E-mail</th><th>Ações</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($pacientes as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['nome']) ?></td>
        <td><?= htmlspecialchars($p['telefone']) ?></td>
        <td><?= htmlspecialchars($p['email']) ?></td>
        <td>
            <a href="editar_paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
            <a href="excluir_paciente.php?id=<?= $p['id'] ?>" onclick="return confirm('Confirmar exclusão?')" class="btn btn-sm btn-danger">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>

    </table>
    <a href="../dashboard.php" class="btn btn-secondary">Voltar ao Painel</a>
</body>
</html>
