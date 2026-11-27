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

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: error.php?msg=" . urlencode("ID de critica no valido."));
    exit;
}

$stmt_sel = mysqli_prepare($conn, "SELECT id_usuario FROM criticas WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_sel, "i", $id);
mysqli_stmt_execute($stmt_sel);
$fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_sel));
mysqli_stmt_close($stmt_sel);

if (!$fila) {
    header("Location: error.php?msg=" . urlencode("La critica no existe."));
    exit;
}

if (!$es_admin && (int)$fila['id_usuario'] !== $usuario_id) {
    header("Location: error.php?msg=" . urlencode("No puedes borrar una critica que no es tuya."));
    exit;
}

$stmt_del = mysqli_prepare($conn, "DELETE FROM criticas WHERE id = ?");
mysqli_stmt_bind_param($stmt_del, "i", $id);
mysqli_stmt_execute($stmt_del);
mysqli_stmt_close($stmt_del);

header("Location: criticas.php?msg=" . urlencode("Critica borrada."));
exit;