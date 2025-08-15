<?php

	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );
	
	echo dirname($_SERVER['DOCUMENT_ROOT']);

	session_start();

	echo $_SERVER['REQUEST_METHOD'];

	if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
		
		$username = $_POST['username'];
		$password = $_POST['password'];
		
		// Limpiar el RUT (eliminar puntos y guion)
		$username = preg_replace('/[^kK0-9]/', '', $username); // Eliminar puntos y guion
		
		// Validar el formato del RUT
		if (!validarRUT($username)) {
			$error = 'RUT inválido';
		} else {
		
			$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
			
			$stmt = $mysqli->prepare("SELECT password FROM users WHERE username = ?");
			$stmt->bind_param("s", $username);
			$stmt->execute();
			$stmt->store_result();
				echo "1 ";

			if ($stmt->num_rows > 0) {
				
				echo "2 ";
				$stmt->bind_result($hashed_password);
				$stmt->fetch();

				if (password_verify($password, $hashed_password)) {

//					$_SESSION['datos_sesion'] = array();
//					$_SESSION['datos_sesion']['username'] = $username;
					
					$consulta_emp = " SELECT id_emp, rut_emp, loc_emp, nom_emp FROM empresa WHERE 1 ";
					$rs_tabla_emp = $mysqli->query($consulta_emp);
					if ( $rs_tabla_emp->num_rows > 0 ) {
						$datosemp = $rs_tabla_emp->fetch_assoc();
//						$_SESSION['datos_sesion']['id_emp']  = $datosemp['id_emp'];
//						$_SESSION['datos_sesion']['rut_emp'] = $datosemp['rut_emp'];
//						$_SESSION['datos_sesion']['loc_emp'] = $datosemp['loc_emp'];
//						$_SESSION['datos_sesion']['nom_emp'] = $datosemp['nom_emp'];
					}
					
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
	} else {
		
echo "mmmmm";	
	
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

