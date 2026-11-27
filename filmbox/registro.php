<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['usuario'])) {
    header("Location: acces.php");
    exit;
}

require_once "conexion.php";

$error = "";
$nombre = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $repetir_password = $_POST['repetir_password'] ?? "";

    if ($nombre === "" || $email === "" || $password === "" || $repetir_password === "") {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Introduce un correo electronico valido.";
    } elseif (strlen($password) < 4) {
        $error = "La contrasena debe tener al menos 4 caracteres.";
    } elseif ($password !== $repetir_password) {
        $error = "Las contrasenas no coinciden.";
    } else {
        // Comprobar si el email ya existe
        $stmt_chk = mysqli_prepare($conn, "SELECT id FROM usuarios WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt_chk, "s", $email);
        mysqli_stmt_execute($stmt_chk);
        mysqli_stmt_store_result($stmt_chk);
        $existe = (mysqli_stmt_num_rows($stmt_chk) > 0);
        mysqli_stmt_close($stmt_chk);

        if ($existe) {
            $error = "Ese correo ya esta registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $rol = "espectador";

            $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $nombre, $email, $hash, $rol);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: login.php?registrado=1");
                exit;
            }
            $error = "No se ha podido completar el registro.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Registro de usuario</h1>

    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="registro.php">
        <p>
            <label>Nombre:</label><br>
            <input type="text" name="nombre" required value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label>Contrasena:</label><br>
            <input type="password" name="password" required>
        </p>
        <p>
            <label>Repetir contrasena:</label><br>
            <input type="password" name="repetir_password" required>
        </p>
        <button type="submit">Registrarse</button>
    </form>

    <p>Ya tienes cuenta? <a href="login.php">Inicia sesion</a></p>
</body>
</html>