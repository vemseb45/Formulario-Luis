<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registrar Usuario</title>
</head>
<body>
    <h1>Registrar Nuevo Usuario</h1>
    <form action="index.php" method="POST">
        <input type="hidden" name="action" value="register">
        <label for="username">Usuario:</label>
        <input type="text" name="username" id="username" require>
        <br>
        <label for="password">Contraseña:</label>
        <input type="password" name="password" id="password" require>
        <br>
        <button type="submit">Registrar</button>
    </form>
    
</body>
</html>