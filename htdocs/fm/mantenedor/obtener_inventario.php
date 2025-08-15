<?php

	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

if (isset($_GET['idinventario'])) {
    $idinventario = $_GET['idinventario'];

    $sql = "SELECT inventarios.codcliente, clientes.nombre AS nombre_cliente, inventarios.codlocal, locales.nombrelocal 
            FROM inventarios
            LEFT JOIN clientes ON inventarios.codcliente = clientes.codcliente 
            LEFT JOIN locales ON inventarios.codlocal = locales.codlocal AND inventarios.codcliente = locales.codcliente
            WHERE inventarios.id = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $idinventario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'No se encontraron datos']);
    }
}

