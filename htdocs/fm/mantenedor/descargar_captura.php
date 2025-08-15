<?php

	include(dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php");

	$mysqli = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	$idinventario = $_GET['idinventario'];
	
	// Consulta Cliente y Almacen
	$sql = "
		SELECT * FROM inventarios WHERE id=?
	";
	$stmt = $mysqli->prepare($sql);
	$stmt->bind_param( 'i', $idinventario );
	$stmt->execute();
	$result = $stmt->get_result();
	if ( $result->num_rows > 0 ) {
		$row = $result->fetch_assoc();
		$idcliente = $row['codcliente'];
		$almacen = $row['codlocal'];
	}
	
	// Consulta para obtener los registros filtrados
	$sql = "
		SELECT * 
		FROM captura 
		WHERE idcliente = ? AND bodega = ? AND idinventario = ?
		ORDER BY codcaptura ASC	
	";
	$stmt = $mysqli->prepare($sql);
	$stmt->bind_param('isi', $idcliente, $almacen, $idinventario);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows > 0) {
		header('Content-Type: text/csv');
		header('Content-Disposition: attachment; filename="captura.csv"');
		
		$output = fopen('php://output', 'w');
		
		fwrite($output, "\n");
		
		fputcsv($output, array('zona', 'codigobarra', 'sku', 'nom_sku', 'cantidad', 'username', 'fecha' ));

		while ($row = $result->fetch_assoc()) {
			    fputcsv($output, [
				$row['zona'],
				$row['codigobarra'],
				$row['sku'],
				$row['nom_sku'],
				$row['cantidad'],
				$row['username'],
				$row['fecha']
			]);
		}
		fclose($output);
	} else {
		echo "No hay registros para descargar.";
	}
	$mysqli->close();
	
?>
