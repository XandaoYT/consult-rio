<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../db/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: listar_pacientes.php");
    exit;
}

$id = intval($_GET['id']);

// Buscar dados do paciente
$stmt = $conn->prepare("SELECT * FROM pacientes WHERE id = ?");
$stmt->execute([$id]);
$paciente = $stmt->fetch();

if (!$paciente) {
    header("Location: listar_pacientes.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE pacientes SET nome = ?, telefone = ?, email = ? WHERE id = ?");
    $stmt->execute([$nome, $telefone, $email, $id]);

    header("Location: listar_pacientes.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Paciente</title>
    <link href="../css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>Editar Paciente</h3>
    <form method="POST" class="w-50">
        <div class="mb-3">
            <label>Nome</label>
            <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($paciente['nome']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Telefone</label>
            <input type="text" name="telefone" class="form-control" value="<?= htmlspecialchars($paciente['telefone']) ?>">
        </div>
        <div class="mb-3">
            <label>E-mail</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($paciente['email']) ?>">
        </div>
        <button class="btn btn-primary">Salvar Alterações</button>
        <a href="listar_pacientes.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
