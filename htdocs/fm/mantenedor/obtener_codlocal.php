<?php
	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$codcliente = isset($_GET['codcliente']) ? $_GET['codcliente'] : 0;

if ($codcliente) {
    // Consulta para obtener el siguiente código de local
    $sql = "SELECT MAX(codlocal) as max_codlocal FROM locales WHERE codcliente = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $codcliente);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Si no hay locales aún, el código será 1. De lo contrario, se incrementa.
    $siguiente_codlocal = $row['max_codlocal'] ? $row['max_codlocal'] + 1 : 1;
    
    echo $siguiente_codlocal;
}

$mysqli->close();
?>