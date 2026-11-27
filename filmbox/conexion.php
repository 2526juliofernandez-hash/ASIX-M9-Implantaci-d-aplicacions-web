<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "filmbox_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    header("Location: error.php?msg=" . urlencode("No se ha podido conectar con la base de datos."));
    exit;
}

mysqli_set_charset($conn, "utf8mb4");