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

$stmt = $conn->prepare("DELETE FROM pacientes WHERE id = ?");
$stmt->execute([$id]);

header("Location: listar_pacientes.php");
exit;
?>
