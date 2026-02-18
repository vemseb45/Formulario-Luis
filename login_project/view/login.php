<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesion</title>
</head>
<body>
    <h1>Iniciar Sesion</h1>
    <form action="index.php" method="POST">
        <input type="hidden" name="action" value="login">
        <label for="username">Usuario: </label>
        <input type="text" name="username" id="username" required>
        <br>
        <label for="password">Contraseña: </label>
        <input type="password" name="password" id="password" required>
        <br>
        <button type="submit">Iniciar Sesión</button>
    </form>

    <hr>
    <a href="view/register.php">Registrese</a>
</body>
</html>