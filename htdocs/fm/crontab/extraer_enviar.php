<?php
	
	header('Content-type: text/html; charset=utf-8');
	include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

	$conn = new mysqli($Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l);
	if ($conn->connect_error) {
		die("Conexión fallida: " . $conn->connect_error);
	}

	session_start();
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);

	// Leer pedidos
	$pedidos = [];
	$result = $conn->query("SELECT * FROM pedidos_$rut_cli WHERE borrado = '0' ");
	while ($row = $result->fetch_assoc()) {
		$pedidos[] = $row;
	}

	// Leer líneas
	$lineas = [];
	$result = $conn->query("SELECT * FROM pedidolinea_$rut_cli ");
	while ($row = $result->fetch_assoc()) {
		$lineas[] = $row;
	}
	$conn->close();

	// Preparar JSON
	$data = json_encode([
		'pedidos' => $pedidos,
		'lineas' => $lineas
	]);

	$url = 'https://www.facturemas.cl/fm/crontab/importar.php?tabla=pedidos'.'&rut='.$rut_cli;
	$ch = curl_init($url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt($ch, CURLOPT_HTTPHEADER, [
		'Content-Type: application/json'
	]);

	$response = curl_exec($ch);
	curl_close($ch);

	// Evaluamos si fue exitoso (esto depende de lo que `importar.php` devuelva)
	if ($response === false || stripos($response, 'error') !== false) {
		echo json_encode(['pedidos' => 'error', 'pedidolinea' => 'error']);
	} else {
		echo json_encode(['pedidos' => 'ok', 'pedidolinea' => 'ok']);
	}

?>