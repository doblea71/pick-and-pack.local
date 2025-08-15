<?php
  
	$Servidor='cloud.random.cl';
	$Puerto='8058';
	$Usuario='usr_enmonegocios';
	$Password='*.,3nm0n,,c105!*';
	$BaseDeDatos='rd112bd01';
    
	$serverName = "$Servidor, $Puerto";
	$connectionOptions = array(
		"Database" => "$BaseDeDatos", 
		"Uid" => "$Usuario", 
		"PWD" => "$Password" 
	);  
  
	$conn = sqlsrv_connect($serverName, $connectionOptions);

	if ($conn) {
		echo "Conexión establecida.<br />";
	} else {
		echo "Error al conectar a la base de datos: " . sqlsrv_errors();
	}
  
?>
