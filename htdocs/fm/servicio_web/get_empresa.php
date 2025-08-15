<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );	
	
$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
	die("Error de conexión: " . $mysqli->connect_error);
}

$rut = $mysqli->real_escape_string($_GET['rutemisor']);
$result = $mysqli->query("SELECT nombre, direccion, telefono FROM parametros_fm WHERE rutemisor = '$rut' LIMIT 1");

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode([]);
}
$mysqli->close();
?>

