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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre_lista = trim($_POST['nombre_lista'] ?? "");
    $descripcion = trim($_POST['descripcion'] ?? "");
    $es_publica = isset($_POST['es_publica']) ? 1 : 0;

    if ($nombre_lista === "") {
        $error = "El nombre de la lista es obligatorio.";
    } else {
        $sql = "INSERT INTO listas (id_usuario, nombre_lista, descripcion, es_publica) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "issi", $usuario_id, $nombre_lista, $descripcion, $es_publica);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: listas.php");
            exit;
        }
        $error = "Error al crear la lista.";
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva lista - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Nueva lista</h1>
    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="crear_lista.php">
        <p>
            <label>Nombre de la lista:</label><br>
            <input type="text" name="nombre_lista" required>
        </p>
        <p>
            <label>Descripcion:</label><br>
            <textarea name="descripcion" rows="3"></textarea>
        </p>
        <p>
            <label>
                <input type="checkbox" name="es_publica" value="1" checked>
                Lista publica
            </label>
        </p>
        <button type="submit">Crear lista</button>
        <a href="listas.php">Cancelar</a>
    </form>
</body>
</html>