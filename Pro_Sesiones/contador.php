<?php
session_name("LOGIN");
session_start();

// Si no hay sesión, redirigir
if (!isset($_SESSION['Nombre'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador</title>
</head>
<body>

<h2>
<?php
echo "Hola " . $_SESSION['Nombre'];
?>
</h2>

<br>
<a href="cerrar.php">Cerrar sesión</a>

</body>
</html>