<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../db/conexao.php';

$sql = "
SELECT c.id, c.data, c.observacao, p.nome AS paciente
FROM consultas c
JOIN pacientes p ON c.paciente_id = p.id
ORDER BY c.data DESC
";
$consultas = $conn->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consultas Agendadas</title>
    <link href="../css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>Consultas Agendadas</h3>
    <a href="cadastrar_consulta.php" class="btn btn-primary mb-3">Nova Consulta</a>
    <table class="table table-bordered table-striped">
       <thead>
    <tr>
        <th>Paciente</th><th>Data e Hora</th><th>Observação</th><th>Ações</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($consultas as $c): ?>
    <tr>
        <td><?= htmlspecialchars($c['paciente']) ?></td>
        <td><?= date('d/m/Y H:i', strtotime($c['data'])) ?></td>
        <td><?= htmlspecialchars($c['observacao']) ?></td>
        <td>
            <a href="editar_consulta.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
            <a href="excluir_consulta.php?id=<?= $c['id'] ?>" onclick="return confirm('Confirmar exclusão?')" class="btn btn-sm btn-danger">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>
    </table>
    <a href="../dashboard.php" class="btn btn-secondary">Voltar ao Painel</a>
</body>
</html>
