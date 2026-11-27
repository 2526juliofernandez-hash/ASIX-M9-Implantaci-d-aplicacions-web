<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once "conexion.php";

$usuario =$_SESSION['usuario'];
$usuario_id = (int)$usuario['id'];
$es_admin = ($usuario['rol'] === 'admin');
$mensaje =$_GET['msg'] ?? "";

$sql = "SELECT c.*, u.nombre AS usuario_nombre, p.titulo AS pelicula_titulo
        FROM criticas c
        JOIN usuarios u ON c.id_usuario = u.id
        JOIN peliculas p ON c.id_pelicula = p.id
        ORDER BY c.puntuacion DESC, c.fecha_critica DESC";
$resultado = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Criticas - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Criticas de peliculas</h1>

    <?php if ($mensaje !== ""): ?>
        <p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <p><a href="crear_critica.php">+ Escribir nueva critica</a></p>

    <table border="1" cellpadding="6">
        <tr>
            <th>Pelicula</th>
            <th>Usuario</th>
            <th>Puntuacion</th>
            <th>Comentario</th>
            <th>Fecha</th>
            <th>Accion</th>
        </tr>
        <?php while ($crit = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?php echo htmlspecialchars($crit['pelicula_titulo'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($crit['usuario_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$crit['puntuacion'], ENT_QUOTES, 'UTF-8'); ?> / 10</td>
                <td><?php echo htmlspecialchars($crit['comentario'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($crit['fecha_critica'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <?php if ($es_admin || (int)$crit['id_usuario'] ===$usuario_id): ?>
                        <a href="borrar_critica.php?id=<?php echo (int)$crit['id']; ?>" onclick="return confirm('Borrar esta critica?');">Borrar</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="acces.php">Volver al panel</a></p>
</body>
</html>