<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashborad</title>
</head>
<body>
    <h1>Bienvenido al Dashborad</h1>
    <p>Usuario:<?php echo htmlspecialchars($_SESSION["user"]["username"]) ?></p>
    <a href="index.php?action=logout">Cerrar Sesion</a>
</body>
</html>