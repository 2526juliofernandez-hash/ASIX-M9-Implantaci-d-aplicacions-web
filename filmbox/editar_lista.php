<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once "conexion.php";

$usuario = $_SESSION['usuario'];
$usuario_id = (int)$usuario['id'];
$es_admin = ($usuario['rol'] === 'admin');

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header("Location: error.php?msg=" . urlencode("ID de lista no valido."));
    exit;
}

$stmt_chk = mysqli_prepare($conn, "SELECT * FROM listas WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_chk, "i", $id);
mysqli_stmt_execute($stmt_chk);
$lista = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_chk));
mysqli_stmt_close($stmt_chk);

if (!$lista) {
    header("Location: error.php?msg=" . urlencode("La lista no existe."));
    exit;
}

if (!$es_admin && (int)$lista['id_usuario'] !== $usuario_id) {
    header("Location: error.php?msg=" . urlencode("No tienes permiso para editar esta lista."));
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre_lista = trim($_POST['nombre_lista'] ?? "");
    $descripcion = trim($_POST['descripcion'] ?? "");
    $es_publica = isset($_POST['es_publica']) ? 1 : 0;

    if ($nombre_lista === "") {
        $error = "El nombre de la lista es obligatorio.";
    } else {
        $sql = "UPDATE listas SET nombre_lista = ?, descripcion = ?, es_publica = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssii", $nombre_lista, $descripcion, $es_publica, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: listas.php");
            exit;
        }
        $error = "Error al actualizar la lista.";
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar lista - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Editar lista</h1>
    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="editar_lista.php">
        <input type="hidden" name="id" value="<?php echo (int)$lista['id']; ?>">

        <p>
            <label>Nombre de la lista:</label><br>
            <input type="text" name="nombre_lista" required value="<?php echo htmlspecialchars($lista['nombre_lista'], ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label>Descripcion:</label><br>
            <textarea name="descripcion" rows="3"><?php echo htmlspecialchars($lista['descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </p>
        <p>
            <label>
                <input type="checkbox" name="es_publica" value="1" <?php if ((int)$lista['es_publica'] === 1) echo "checked"; ?>>
                Lista publica
            </label>
        </p>
        <button type="submit">Guardar cambios</button>
        <a href="listas.php">Cancelar</a>
    </form>
</body>
</html>