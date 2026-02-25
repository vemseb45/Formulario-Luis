<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h1>Bienvenido al Dashboard</h1>

<p>
Usuario: 
<?php echo htmlspecialchars($_SESSION["user"]["username"]); ?>
</p>

<br>
<a href="index.php?action=logout">Cerrar Sesión</a>

</body>
</html>