<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'db/conexao.php';
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE usuario = ? AND senha = ?");
    $stmt->execute([$usuario, $senha]);

    if ($stmt->rowCount() == 1) {
        $_SESSION['logado'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $erro = "Login inválido!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Consultório</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h3 class="text-center">Login Administrativo</h3>
        <form method="POST" class="w-50 mx-auto mt-4">
            <input type="text" name="usuario" class="form-control mb-3" placeholder="Usuário" required>
            <input type="password" name="senha" class="form-control mb-3" placeholder="Senha" required>
            <button class="btn btn-primary w-100">Entrar</button>
            <?php if (isset($erro)) echo "<p class='text-danger mt-3'>$erro</p>"; ?>
        </form>
    </div>
</body>
</html>
