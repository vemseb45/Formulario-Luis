<?php
session_name("LOGIN");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($_POST['usuario'] == "Luis" && $_POST['clave'] == "1234") {

        $_SESSION["Nombre"] = "Luis";

        // Redirigir automáticamente
        header("Location: contador.php");
        exit();

    } else {
        echo "Datos incorrectos";
        echo "<br><a href='index.php'>Volver</a>";
    }

} else {
    header("Location: index.php");
    exit();
}
?>