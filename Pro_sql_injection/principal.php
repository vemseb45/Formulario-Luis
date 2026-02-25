<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <style>
        /* Estilos CSS */
    </style>
</head>

<body>
    <?php
    session_start();

    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }

    // Conexión a la base de datos
    $conn = new mysqli("localhost", "root", "", "prueba_db");

    // Verificar conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Manejar la creación de nuevos usuarios
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_user'])) {
        $new_username = $_POST['new_username'];
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        // Insertar nuevo usuario en la base de datos
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $new_username, $new_password);

        if ($stmt->execute()) {
            echo '<div class="success-message">Usuario creado exitosamente.</div>';
        } else {
            echo '<div class="error-message">Error al crear el usuario.</div>';
        }

        $stmt->close();
    }

    // Obtener el nombre de usuario para mostrar en la bienvenida
    $username = $_SESSION['username'];
    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();
    $conn->close();
    ?>

    <div class="welcome-container">
        <h1>Bienvenido, <?php echo htmlspecialchars($user['username']); ?>!</h1>
        <form class="create-user-form" method="post">
            <input type="text" name="new_username" placeholder="Nuevo Usuario" required>
            <input type="password" name="new_password" placeholder="Nueva Contraseña" required>
            <input type="submit" name="create_user" value="Crear Usuario">
        </form>
    </div>
</body>

</html>