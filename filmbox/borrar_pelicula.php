<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: error.php?msg=" . urlencode("Solo el administrador puede borrar peliculas."));
    exit;
}

require_once "conexion.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: error.php?msg=" . urlencode("ID de pelicula no valido."));
    exit;
}

$stmt_c = mysqli_prepare($conn, "SELECT id FROM criticas WHERE id_pelicula = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_c, "i", $id);
mysqli_stmt_execute($stmt_c);
mysqli_stmt_store_result($stmt_c);
$tiene_criticas = (mysqli_stmt_num_rows($stmt_c) > 0);
mysqli_stmt_close($stmt_c);

$stmt_l = mysqli_prepare($conn, "SELECT id FROM lista_peliculas WHERE id_pelicula = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_l, "i", $id);
mysqli_stmt_execute($stmt_l);
mysqli_stmt_store_result($stmt_l);
$en_lista = (mysqli_stmt_num_rows($stmt_l) > 0);
mysqli_stmt_close($stmt_l);

if ($tiene_criticas || $en_lista) {
    header("Location: error.php?msg=" . urlencode("No se puede borrar la pelicula porque tiene criticas o esta en alguna lista."));
    exit;
}

$stmt_del = mysqli_prepare($conn, "DELETE FROM peliculas WHERE id = ?");
mysqli_stmt_bind_param($stmt_del, "i", $id);
mysqli_stmt_execute($stmt_del);
mysqli_stmt_close($stmt_del);

header("Location: peliculas.php");
exit;