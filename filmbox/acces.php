<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$es_admin = ($usuario['rol'] === 'admin');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Panel principal</h1>
    <p>Hola, <strong><?php echo htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8'); ?></strong>.</p>
    <p>Rol actual: <strong><?php echo htmlspecialchars($usuario['rol'], ENT_QUOTES, 'UTF-8'); ?></strong></p>

    <?php if ($es_admin): ?>
        <h2>Opciones de administrador</h2>
        <ul>
            <li><a href="peliculas.php">Gestionar catalogo de peliculas</a></li>
            <li><a href="crear_pelicula.php">Anadir una nueva pelicula</a></li>
            <li><a href="listas.php">Ver y moderar listas</a></li>
            <li><a href="criticas.php">Ver y moderar criticas</a></li>
        </ul>
    <?php else: ?>
        <h2>Opciones de espectador</h2>
        <ul>
            <li><a href="peliculas.php">Explorar, buscar y ordenar peliculas</a></li>
            <li><a href="listas.php">Gestionar mis listas de peliculas</a></li>
            <li><a href="criticas.php">Leer y publicar criticas</a></li>
        </ul>
    <?php endif; ?>

    <p><a href="logout.php">Cerrar sesion</a></p>
</body>
</html>