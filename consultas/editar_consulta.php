<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../db/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: listar_consultas.php");
    exit;
}

$id = intval($_GET['id']);

// Buscar dados da consulta
$stmt = $conn->prepare("SELECT * FROM consultas WHERE id = ?");
$stmt->execute([$id]);
$consulta = $stmt->fetch();

if (!$consulta) {
    header("Location: listar_consultas.php");
    exit;
}

$pacientes = $conn->query("SELECT id, nome FROM pacientes ORDER BY nome")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paciente_id = $_POST['paciente_id'];
    $data = $_POST['data'];
    $observacao = $_POST['observacao'];

    $stmt = $conn->prepare("UPDATE consultas SET paciente_id = ?, data = ?, observacao = ? WHERE id = ?");
    $stmt->execute([$paciente_id, $data, $observacao, $id]);

    header("Location: listar_consultas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Consulta</title>
    <link href="../css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>Editar Consulta</h3>
    <form method="POST" class="w-50">
        <div class="mb-3">
            <label>Paciente</label>
            <select name="paciente_id" class="form-control" required>
                <?php foreach ($pacientes as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($p['id'] == $consulta['paciente_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Data e Hora</label>
            <input type="datetime-local" name="data" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($consulta['data'])) ?>" required>
        </div>
        <div class="mb-3">
            <label>Observação</label>
            <textarea name="observacao" class="form-control"><?= htmlspecialchars($consulta['observacao']) ?></textarea>
        </div>
        <button class="btn btn-primary">Salvar Alterações</button>
        <a href="listar_consultas.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
