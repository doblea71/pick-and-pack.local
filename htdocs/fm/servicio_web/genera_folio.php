<?php

	function tomar_folio( $tipodte ) {

		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	
		
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		if ($mysqli->connect_error) {
			die("Error de conexión: " . $mysqli->connect_error);
		}	
		
		$folio=0;
		$query_tmp = " SELECT * FROM sii_folios WHERE tipodte=$tipodte and vigentes=1 ";
		$rs_consulta=$mysqli->query($query_tmp);
		if ( $rs_consulta->num_rows > 0 ) {
			$lafila = $rs_consulta->fetch_assoc();
			$folio = $lafila["actual"];
			$fin = $lafila["fin"];
						
			if ( $folio<$fin ) {
				$query_tmp = "UPDATE sii_folios SET actual=actual+1 Where tipodte=$tipodte and vigentes=1";
				$rs_tmp=$mysqli->query($query_tmp);
				if ( $rs_tmp==true ) { 
					$folio=$folio+1; 
				} else { 
					$folio = -3; 	// No se pudo actualizar registro de folios
				}	
			} else {
				$folio = -1; 		// Se acavaron los folios
			}

		} else {
			$folio = -2; 			// No hay definicion de folios para este tipo de DTE	
		}
		return $folio;
	}
	
?>