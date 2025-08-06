<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../db/conexao.php';

$pacientes = $conn->query("SELECT id, nome FROM pacientes ORDER BY nome")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paciente_id = $_POST['paciente_id'];
    $data = $_POST['data'];
    $observacao = $_POST['observacao'];

    $stmt = $conn->prepare("INSERT INTO consultas (paciente_id, data, observacao) VALUES (?, ?, ?)");
    $stmt->execute([$paciente_id, $data, $observacao]);

    header("Location: listar_consultas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Consulta</title>
    <link href="../css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>Agendar Consulta</h3>
    <form method="POST" class="w-50">
        <div class="mb-3">
            <label>Paciente</label>
            <select name="paciente_id" class="form-control" required>
                <option value="">Selecione</option>
                <?php foreach ($pacientes as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Data e Hora</label>
            <input type="datetime-local" name="data" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Observação</label>
            <textarea name="observacao" class="form-control"></textarea>
        </div>
        <button class="btn btn-success">Agendar</button>
        <a href="listar_consultas.php" class="btn btn-secondary">Voltar</a>
    </form>
</body>
</html>
