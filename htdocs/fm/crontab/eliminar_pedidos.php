<?php
	header('Content-type: text/html; charset=utf-8');
	include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

	$conn = new mysqli($Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l);
	
	session_start();
	$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
	$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
	$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
	$rut_cli = substr($rut_cli, 0, -1);

	// Verificar conexión
	if ($conn->connect_error) {
		http_response_code(500);
		die("Error de conexión: " . $conn->connect_error);
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'eliminar') {
		// Desactivar chequeo de claves foráneas temporalmente si aplica
		$conn->query("SET foreign_key_checks = 0");

		$errores = [];

		// Eliminar primero de pedidolinea por integridad
		if (!$conn->query("DELETE FROM pedidolinea_$rut_cli ")) {
			$errores[] = "Error al eliminar pedidolinea: " . $conn->error;
		}

		if (!$conn->query("DELETE FROM pedidos_$rut_cli ")) {
			$errores[] = "Error al eliminar pedidos: " . $conn->error;
		}

		// Reactivar chequeo de claves foráneas
		$conn->query("SET foreign_key_checks = 1");

		if (empty($errores)) {
			echo "Pedidos eliminados correctamente.";
		} else {
			http_response_code(500);
			echo implode("\n", $errores);
		}
	} else {
		http_response_code(400);
		echo "Solicitud no válida.";
	}
?>
