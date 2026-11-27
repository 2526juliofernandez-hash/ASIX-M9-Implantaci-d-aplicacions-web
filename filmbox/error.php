<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$mensaje = trim($_GET['msg'] ?? "Ha ocurrido un error inesperado.");
if ($mensaje === "") {
    $mensaje = "Ha ocurrido un error inesperado.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Error</h1>
    <p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>

    <?php if (isset($_SESSION['usuario'])): ?>
        <p><a href="acces.php">Volver al panel</a></p>
    <?php else: ?>
        <p><a href="index.html">Volver al inicio</a> | <a href="login.php">Iniciar sesion</a></p>
    <?php endif; ?>
</body>
</html>