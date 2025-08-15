<?php

	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
	
    $conn_local = new mysqli( $Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l );

	// Verificar si hay errores de conexión
	if ($conn_local->connect_error) {
		die("Error de conexión: " . $conexion->connect_error);
	}

	// Obtener los datos enviados por AJAX
	$sector = $_POST['sector'];
	$idinventario = $_POST['idinventario'];
	$idusuario = $_POST['idusuario'];
	
	// VALIDA QUE LA ZONA ESTE DEFINIDA
	$errorzona='';
	$sql = "
		SELECT * 
		FROM nombrezonas 
		WHERE idinventario = $idinventario AND $sector BETWEEN zinicio AND zfin 
	";
	$rs_tabla_user=$conn_local->query($sql);
	if ( $rs_tabla_user->num_rows > 0 ) {
		$errorzona="success";

		// VALIDA QUE LA ZONA NO ESTE LEIDA
		$sql = "
			SELECT * 
			FROM zonas 
			WHERE idinventario=$idinventario AND idzona=$sector  
		";
		$rs_tabla_user=$conn_local->query($sql);
		if ( $rs_tabla_user->num_rows == 0 ) {
			$errorzona="success";
		} else {

			// VALIDA QUE LA ZONA ESTE HABILITADA
			$sql = "
				SELECT * 
				FROM zonas 
				WHERE idinventario=$idinventario AND idzona=$sector AND estado=1  
			";
			$rs_tabla_user=$conn_local->query($sql);
			if ( $rs_tabla_user->num_rows > 0 ) {
				$errorzona="success";
				
				// VALIDA QUE LA ZONA NO ESTE UTILIZADA POR OTRO AUDITOR
				$sql = "
					SELECT * 
					FROM zonas 
					WHERE idinventario=$idinventario AND idzona=$sector AND estado=1 AND idusuario=$idusuario 
				";
				$rs_tabla_user=$conn_local->query($sql);
				if ( $rs_tabla_user->num_rows > 0 ) {
					$errorzona="success";
				} else {
					$errorzona="error3";
				}
				
			} else {
				$errorzona="error2";
			}
			
		}
		
	} else {
		$errorzona="error1";
	}

	echo $errorzona;
	
	// Cerrar la conexión
	$conn_local->close();

?>
