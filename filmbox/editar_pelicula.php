<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: error.php?msg=" . urlencode("Solo el administrador puede editar peliculas."));
    exit;
}

require_once "conexion.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header("Location: error.php?msg=" . urlencode("ID de pelicula no valido."));
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_genero = (int)($_POST['id_genero'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? "");
    $director = trim($_POST['director'] ?? "");
    $duracion = (int)($_POST['duracion_min'] ?? 0);
    $fecha_estreno = trim($_POST['fecha_estreno'] ?? "");
    $sinopsis = trim($_POST['sinopsis'] ?? "");

    if ($id_genero <= 0 || $titulo === "" || $director === "" || $duracion <= 0 || $fecha_estreno === "" || $sinopsis === "") {
        $error = "Completa todos los campos correctamente.";
    } else {
        $sql = "UPDATE peliculas SET id_genero = ?, titulo = ?, director = ?, duracion_min = ?, fecha_estreno = ?, sinopsis = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ississi", $id_genero, $titulo, $director, $duracion, $fecha_estreno, $sinopsis, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: peliculas.php");
            exit;
        }
        $error = "Error al actualizar la pelicula.";
        mysqli_stmt_close($stmt);
    }
}

$stmt_sel = mysqli_prepare($conn, "SELECT * FROM peliculas WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_sel, "i", $id);
mysqli_stmt_execute($stmt_sel);
$peli = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_sel));
mysqli_stmt_close($stmt_sel);

if (!$peli) {
    header("Location: error.php?msg=" . urlencode("La pelicula no existe."));
    exit;
}

$generos = mysqli_query($conn, "SELECT id, nombre FROM generos ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar pelicula - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Editar pelicula</h1>
    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="editar_pelicula.php">
        <input type="hidden" name="id" value="<?php echo (int)$peli['id']; ?>">

        <p>
            <label>Titulo:</label><br>
            <input type="text" name="titulo" required value="<?php echo htmlspecialchars($peli['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label>Genero:</label><br>
            <select name="id_genero" required>
                <?php while ($g = mysqli_fetch_assoc($generos)): ?>
                    <option value="<?php echo (int)$g['id']; ?>" <?php if ((int)$g['id'] === (int)$peli['id_genero']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($g['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>
            <label>Director:</label><br>
            <input type="text" name="director" required value="<?php echo htmlspecialchars($peli['director'], ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label>Duracion (min):</label><br>
            <input type="number" name="duracion_min" min="1" required value="<?php echo (int)$peli['duracion_min']; ?>">
        </p>
        <p>
            <label>Fecha de estreno:</label><br>
            <input type="date" name="fecha_estreno" required value="<?php echo htmlspecialchars($peli['fecha_estreno'], ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label>Sinopsis:</label><br>
            <textarea name="sinopsis" rows="3" required><?php echo htmlspecialchars($peli['sinopsis'], ENT_QUOTES, 'UTF-8'); ?></textarea>
        </p>
        <button type="submit">Guardar cambios</button>
        <a href="peliculas.php">Cancelar</a>
    </form>
</body>
</html>