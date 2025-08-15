<?php
	session_start();

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		$username = $_POST['username'];
		$password = $_POST['password'];
		
		// Limpiar el RUT (eliminar puntos y guion)
		$username = preg_replace('/[^kK0-9]/', '', $username); // Eliminar puntos y guion
		
		// Validar el formato del RUT
		if (!validarRUT($username)) {
			$error = 'RUT inválido';
		} else {
		
			$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );
			
			$stmt = $mysqli->prepare("SELECT password FROM users WHERE username = ?");
			$stmt->bind_param("s", $username);
			$stmt->execute();
			$stmt->store_result();

			if ($stmt->num_rows > 0) {
				$stmt->bind_result($hashed_password);
				$stmt->fetch();

				if (password_verify($password, $hashed_password)) {
					$_SESSION['username'] = $username;
					header("Location: index.php");
					exit();
				} else {
					$error = 'Incorrecto';
				}
			} else {
				$error = 'Incorrecto';
			}
			$stmt->close();	
		}	
	}

	function validarRUT($rut) {
		if (!preg_match("/^[0-9]+[kK0-9]{1}$/", $rut)) {
			return false; // Formato inválido
		}

		$numero = substr($rut, 0, -1); // Todos los números excepto el último
		$digitoVerificador = strtolower(substr($rut, -1)); // Último dígito

		// Calcular el dígito verificador
		$suma = 0;
		$factor = 2;
		for ($i = strlen($numero) - 1; $i >= 0; $i--) {
			$suma += $numero[$i] * $factor;
			$factor = $factor == 7 ? 2 : $factor + 1;
		}

		$modulo = 11 - ($suma % 11);
		if ($modulo == 11) {
			$digitoCalculado = '0';
		} elseif ($modulo == 10) {
			$digitoCalculado = 'k';
		} else {
			$digitoCalculado = (string)$modulo;
		}

		return $digitoVerificador == $digitoCalculado;
	}

?>

