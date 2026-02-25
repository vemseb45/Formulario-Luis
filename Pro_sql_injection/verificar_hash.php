<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Verificar Hash</title>
</head>

<body>
    <h1>Información del Hash</h1>
    <?php
    $hash = password_hash("admin123", PASSWORD_DEFAULT);
    $info = password_get_info($hash);
    echo "<pre>";
    print_r($info);
    echo "</pre>";
    ?>
</body>

</htm1>