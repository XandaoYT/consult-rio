<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Consultório</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <!-- Menu Lateral -->
    <div class="bg-dark text-white p-3" style="width: 250px; height: 100vh;">
        <h4 class="text-center mb-4">Menu</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="dashboard.php" class="nav-link text-white">🏠 Início</a></li>
            <li class="nav-item mb-2"><a href="pacientes/listar_pacientes.php" class="nav-link text-white">👤 Pacientes</a></li>
            <li class="nav-item mb-2"><a href="consultas/listar_consultas.php" class="nav-link text-white">📅 Consultas</a></li>
            <li class="nav-item mt-4"><a href="logout.php" class="btn btn-danger w-100">Sair</a></li>
        </ul>
    </div>

    <!-- Conteúdo Principal -->
    <div class="w-100">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center bg-light p-3 border-bottom">
            <img src="img/logo.png" alt="Logo" style="height: 50px;">
            <form class="w-50">
                <input type="text" class="form-control" placeholder="Pesquisar por paciente ou consulta">
            </form>
        </div>

        <!-- Conteúdo -->
        <main class="p-4">
            <h2>Bem-vindo(a), Thais!</h2>
            <p>Escolha uma das opções ao lado para começar.</p>
        </main>
    </div>
</div>
</body>
</html>
