<?php
	include 'config.php'; 

	$error = '';
	$success = '';

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$username = $_POST['username'];
		$password = $_POST['password'];
		$confirm_password = $_POST['confirm_password'];

		if ($password !== $confirm_password) {
			$error = 'Las contraseñas no coinciden';
		} else {
			$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
			$stmt->bind_param("s", $username);
			$stmt->execute();
			$stmt->store_result();

			if ($stmt->num_rows > 0) {
				$error = 'El usuario ya existe';
			} else {
				$stmt->close();
				$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
				$hashed_password = password_hash($password, PASSWORD_BCRYPT);
				$stmt->bind_param("ss", $username, $hashed_password);
				$stmt->execute();
				$stmt->close();

				$success = 'Usuario registrado exitosamente. <a href="login.php">Inicia sesión aquí</a>';
			}
		}
	}
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Registro</title>
	</head>
	<body>
		<h2>Registro</h2>
		<form method="POST">
			<label>Usuario:</label>
			<input type="text" name="username" required><br>
			<label>Contraseña:</label>
			<input type="password" name="password" required><br>
			<label>Confirmar Contraseña:</label>
			<input type="password" name="confirm_password" required><br>
			<button type="submit">Registrarse</button>
		</form>
		<?php if ($error): ?>
			<p style="color: red;"><?php echo $error; ?></p>
		<?php endif; ?>
		<?php if ($success): ?>
			<p style="color: green;"><?php echo $success; ?></p>
		<?php endif; ?>
	</body>
</html>
