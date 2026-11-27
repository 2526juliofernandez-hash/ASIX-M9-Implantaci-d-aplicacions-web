<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once "conexion.php";

$usuario_id = (int)$_SESSION['usuario']['id'];
$error = "";

$peliculas = mysqli_query($conn, "SELECT id, titulo FROM peliculas ORDER BY titulo ASC");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_pelicula = (int)($_POST['id_pelicula'] ?? 0);
    $puntuacion = (float)($_POST['puntuacion'] ?? -1);
    $comentario = trim($_POST['comentario'] ?? "");

    if ($id_pelicula <= 0 || $puntuacion < 0 || $puntuacion > 10 || $comentario === "") {
        $error = "Completa todos los campos (puntuacion entre 0 y 10).";
    } else {
        $stmt_peli = mysqli_prepare($conn, "SELECT id FROM peliculas WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt_peli, "i", $id_pelicula);
        mysqli_stmt_execute($stmt_peli);
        mysqli_stmt_store_result($stmt_peli);
        $existe_peli = (mysqli_stmt_num_rows($stmt_peli) > 0);
        mysqli_stmt_close($stmt_peli);

        if (!$existe_peli) {
            $error = "La pelicula seleccionada no existe.";
        } else {
            $stmt_dup = mysqli_prepare($conn, "SELECT id FROM criticas WHERE id_usuario = ? AND id_pelicula = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt_dup, "ii", $usuario_id, $id_pelicula);
            mysqli_stmt_execute($stmt_dup);
            mysqli_stmt_store_result($stmt_dup);
            $ya_critico = (mysqli_stmt_num_rows($stmt_dup) > 0);
            mysqli_stmt_close($stmt_dup);

            if ($ya_critico) {
                $error = "Ya has publicado una critica para esta pelicula.";
            } else {
                $sql = "INSERT INTO criticas (id_usuario, id_pelicula, puntuacion, comentario) VALUES (?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "iids", $usuario_id, $id_pelicula, $puntuacion, $comentario);

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: criticas.php?msg=" . urlencode("Critica publicada."));
                    exit;
                }
                $error = "Error al guardar la critica.";
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva critica - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Escribir critica</h1>

    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="crear_critica.php">
        <p>
            <label>Pelicula:</label><br>
            <select name="id_pelicula" required>
                <option value="">-- Selecciona una pelicula --</option>
                <?php while ($p = mysqli_fetch_assoc($peliculas)): ?>
                    <option value="<?php echo (int)$p['id']; ?>">
                        <?php echo htmlspecialchars($p['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>
            <label>Puntuacion (0.0 a 10.0):</label><br>
            <input type="number" name="puntuacion" step="0.5" min="0" max="10" required>
        </p>
        <p>
            <label>Comentario:</label><br>
            <textarea name="comentario" rows="3" required></textarea>
        </p>
        <button type="submit">Publicar critica</button>
        <a href="criticas.php">Cancelar</a>
    </form>
</body>
</html>