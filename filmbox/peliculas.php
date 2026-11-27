<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once "conexion.php";

$es_admin = ($_SESSION['usuario']['rol'] === 'admin');
$buscar = trim($_GET['buscar'] ?? "");
$orden =$_GET['orden'] ?? "fecha_desc";

$order_sql = "p.fecha_estreno DESC";
if ($orden === "titulo_asc") {
    $order_sql = "p.titulo ASC";
} elseif ($orden === "duracion_desc") {
    $order_sql = "p.duracion_min DESC";
}

if ($buscar !== "") {
    $like = "\%" . $buscar . "%";
    $sql = "SELECT p.*, g.nombre AS genero_nombre
            FROM peliculas p
            JOIN generos g ON p.id_genero = g.id
            WHERE p.titulo LIKE ? OR g.nombre LIKE ?
            ORDER BY " . $order_sql;
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "ss", $like,$like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT p.*, g.nombre AS genero_nombre
            FROM peliculas p
            JOIN generos g ON p.id_genero = g.id
            ORDER BY " . $order_sql;
    $res = mysqli_query($conn,$sql);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Peliculas - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Peliculas</h1>

    <?php if ($es_admin): ?>
        <p><a href="crear_pelicula.php">+ Anadir nueva pelicula</a></p>
    <?php endif; ?>

    <form method="GET" action="peliculas.php">
        <label>Buscar (titulo o genero):</label>
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>">

        <label>Ordenar:</label>
        <select name="orden">
            <option value="fecha_desc" <?php if ($orden === "fecha_desc") echo "selected"; ?>>Mas recientes</option>
            <option value="titulo_asc" <?php if ($orden === "titulo_asc") echo "selected"; ?>>Titulo (A-Z)</option>
            <option value="duracion_desc" <?php if ($orden === "duracion_desc") echo "selected"; ?>>Mayor duracion</option>
        </select>

        <button type="submit">Aplicar</button>
        <a href="peliculas.php">Limpiar</a>
    </form>

    <br>

    <table border="1" cellpadding="6">
        <tr>
            <th>Titulo</th>
            <th>Genero</th>
            <th>Director</th>
            <th>Duracion</th>
            <th>Estreno</th>
            <th>Sinopsis</th>
            <?php if ($es_admin): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>
        <?php while ($p = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['titulo'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($p['genero_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($p['director'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo (int)$p['duracion_min']; ?> min</td>
                <td><?php echo htmlspecialchars($p['fecha_estreno'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($p['sinopsis'], ENT_QUOTES, 'UTF-8'); ?></td>
                <?php if ($es_admin): ?>
                    <td>
                        <a href="editar_pelicula.php?id=<?php echo (int)$p['id']; ?>">Editar</a> |
                        <a href="borrar_pelicula.php?id=<?php echo (int)$p['id']; ?>" onclick="return confirm('Borrar pelicula?');">Borrar</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="acces.php">Volver al panel</a></p>
</body>
</html>