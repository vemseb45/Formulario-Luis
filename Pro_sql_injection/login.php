<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<title>Login</title>
	<style>
		/* Estilos CSS */
	</style>
</head>

<body>
	<div class="login-container">
	<h2>Login</h2>
	<form method="post">
		<input type="text" name="username" placeholder="Usuario" required>
		<input type="password" name="password" placeholder="Contrasena" required>
		<input type="submit" value="Ingresar">
	</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$username = $_POST['username'];
	$password = $_POST['password'];

	// Conexión a la base de datos
	$conn = new mysqli("localhost", "root", "", "prueba_db");

	// Verificar conexión
	if ($conn->connect_error) {
		die("Conexión fallida: " . $conn->connect_error);
	}

	// Consulta SQL segura usando prepared statements
	$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
	$stmt->bind_param("s", $username);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows > 0) {
		$user = $result->fetch_assoc();
		// Verificar la contraseña usando password_verify()
		if (password_verify($password, $user['password'])) {
			// Iniciar sesión
			session_start();
			$_SESSION['username'] = $user['username'];
			$_SESSION['user_id'] = $user['id'];
			header("Location: principal.php");
			exit();
		} else {
			echo '<div class="error-message">Usuario o contraseña incorrectos.</div>';
		}
	} else {
		echo '<div class="error-message">Usuario o contrasena incorrectos.</div>';
	}

	$stmt->close();
	$conn->close();
}
?>

</div>
</body>

</html>