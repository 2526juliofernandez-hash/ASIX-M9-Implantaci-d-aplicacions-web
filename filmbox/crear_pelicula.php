<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: error.php?msg=" . urlencode("Solo el administrador puede crear peliculas."));
    exit;
}

require_once "conexion.php";

$error = "";
$generos = mysqli_query($conn, "SELECT id, nombre FROM generos ORDER BY nombre ASC");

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
        $sql = "INSERT INTO peliculas (id_genero, titulo, director, duracion_min, fecha_estreno, sinopsis) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ississ", $id_genero, $titulo, $director, $duracion, $fecha_estreno, $sinopsis);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: peliculas.php");
            exit;
        }
        $error = "Error al guardar la pelicula.";
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva pelicula - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Nueva pelicula</h1>
    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="crear_pelicula.php">
        <p>
            <label>Titulo:</label><br>
            <input type="text" name="titulo" required>
        </p>
        <p>
            <label>Genero:</label><br>
            <select name="id_genero" required>
                <option value="">-- Selecciona --</option>
                <?php while ($g = mysqli_fetch_assoc($generos)): ?>
                    <option value="<?php echo (int)$g['id']; ?>"><?php echo htmlspecialchars($g['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>
            <label>Director:</label><br>
            <input type="text" name="director" required>
        </p>
        <p>
            <label>Duracion (min):</label><br>
            <input type="number" name="duracion_min" min="1" required>
        </p>
        <p>
            <label>Fecha de estreno:</label><br>
            <input type="date" name="fecha_estreno" required>
        </p>
        <p>
            <label>Sinopsis:</label><br>
            <textarea name="sinopsis" rows="3" required></textarea>
        </p>
        <button type="submit">Guardar</button>
        <a href="peliculas.php">Cancelar</a>
    </form>
</body>
</html>