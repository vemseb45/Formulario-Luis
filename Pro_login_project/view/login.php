<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
</head>
<body>

<h1>Iniciar Sesión</h1>

<form action="index.php" method="POST">
    <input type="hidden" name="action" value="login">

    <label>Usuario:</label>
    <input type="text" name="username" required>
    <br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Iniciar Sesión</button>
</form>

<hr>
<a href="view/register.php">Registrarse</a>

</body>
</html>