<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <strong>FilmBox</strong> |
    <?php if (isset($_SESSION['usuario'])): ?>
        <span>
            Usuario: <?php echo htmlspecialchars($_SESSION['usuario']['nombre'], ENT_QUOTES, 'UTF-8'); ?>
            (<?php echo htmlspecialchars($_SESSION['usuario']['rol'], ENT_QUOTES, 'UTF-8'); ?>)
        </span> |
        <a href="acces.php">Panel</a> |
        <a href="peliculas.php">Peliculas</a> |
        <a href="listas.php">Listas</a> |
        <a href="criticas.php">Criticas</a> |
        <a href="logout.php">Cerrar sesion</a>
    <?php else: ?>
        <a href="index.html">Inicio</a> |
        <a href="login.php">Iniciar sesion</a> |
        <a href="registro.php">Registrarse</a>
    <?php endif; ?>
</header>
<hr>