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
$email = "";
$registrado = isset($_GET['registrado']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($email === "" || $password === "") {
        $error = "Introduce tu email y tu contrasena.";
    } else {
        $sql = "SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $fila = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($fila && password_verify($password, $fila['password'])) {
            $_SESSION['usuario'] = [
                'id'     => (int)$fila['id'],
                'nombre' => $fila['nombre'],
                'email'  => $fila['email'],
                'rol'    => $fila['rol']
            ];
            header("Location: acces.php");
            exit;
        } else {
            $error = "Email o contrasena incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesion - FilmBox</title>
</head>
<body>
    <?php require_once "header.php"; ?>

    <h1>Iniciar sesion</h1>

    <?php if ($registrado): ?>
        <p>Registro completado. Ya puedes iniciar sesion.</p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label>Contrasena:</label><br>
            <input type="password" name="password" required>
        </p>
        <button type="submit">Entrar</button>
    </form>

    <p>No tienes cuenta? <a href="registro.php">Registrate aqui</a></p>
</body>
</html>