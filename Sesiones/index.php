<?php
session_name("LOGIN");
session_start();

// Si ya hay sesión iniciada, redirigir al contador
if (isset($_SESSION["Nombre"])) {
    header("Location: contador.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<form action="login.php" method="POST">
    <label>Usuario:</label>
    <input type="text" name="usuario" required>
    <br><br>

    <label>Clave:</label>
    <input type="password" name="clave" required>
    <br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>