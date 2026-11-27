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

if ($es_admin) {$sql = "SELECT l.*, u.nombre AS autor
            FROM listas l
            JOIN usuarios u ON l.id_usuario = u.id
            ORDER BY l.id DESC";
    $stmt = mysqli_prepare($conn,$sql);
} else {
    $sql = "SELECT l.*, u.nombre AS autor
            FROM listas l
            JOIN usuarios u ON l.id_usuario = u.id
            WHERE l.id_usuario = ? OR l.es_publica = 1
            ORDER BY l.id DESC";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "i", $usuario_id);
}

mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listas - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Listas de peliculas</h1>
    <p><a href="crear_lista.php">+ Nueva lista</a></p>

    <table border="1" cellpadding="6">
        <tr>
            <th>Nombre</th>
            <th>Autor</th>
            <th>Descripcion</th>
            <th>Visible</th>
            <th>Acciones</th>
        </tr>
        <?php while ($lista = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?php echo htmlspecialchars($lista['nombre_lista'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($lista['autor'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($lista['descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo ((int)$lista['es_publica'] === 1) ? "Publica" : "Privada"; ?></td>
                <td>
                    <?php if ($es_admin || (int)$lista['id_usuario'] ===$usuario_id): ?>
                        <a href="editar_lista.php?id=<?php echo (int)$lista['id']; ?>">Editar</a> |
                        <a href="borrar_lista.php?id=<?php echo (int)$lista['id']; ?>" onclick="return confirm('Borrar esta lista?');">Borrar</a>
                    <?php else: ?>
                        Solo lectura
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <?php mysqli_stmt_close($stmt); ?>

    <p><a href="acces.php">Volver al panel</a></p>
</body>
</html>