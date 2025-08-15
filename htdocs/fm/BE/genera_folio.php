<?php

	function tomar_folio( $tipodte, $ambiente_ejecucion ) {
	
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	

	//	session_start();
		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];	

		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		if ($mysqli->connect_error) {
			die("Error de conexión: " . $mysqli->connect_error);
		}	
		
		$folio=0;
		$query_tmp = " SELECT * 
			FROM sii_folios 
			WHERE 
				tipodte=$tipodte and 
				vigentes=1 AND 
				rut_emi='$rutempresa' AND
				ambiente=$ambiente_ejecucion
		";
		$rs_consulta=$mysqli->query($query_tmp);
		if ( $rs_consulta and $rs_consulta->num_rows > 0 ) {
			$lafila = $rs_consulta->fetch_assoc();
			$folio = $lafila["actual"];
			$fin = $lafila["fin"];
			$correlativo = $lafila["correlativo"];
						
			//================================================
			//    CONSULTA SI AUN QUEDAN FOLIOS
			//================================================
			if ( $folio<$fin ) {

				$query_tmp = " UPDATE sii_folios 
					SET   actual=actual+1 
					Where tipodte=$tipodte 
					AND   vigentes=1
					AND   rut_emi='$rutempresa' 
					AND   ambiente=$ambiente_ejecucion
				";
				$rs_tmp=$mysqli->query($query_tmp);
				if ( $rs_tmp==true ) { 
					$folio=$folio+1; 
				} else { 
					$folio = -3; 	// No se pudo actualizar registro de folios
				}	

			} else {

				//=====================================================
				//    SI NO QUEDAN, SE INHABILITA FOLIOS ACTUALES 
				//=====================================================
				$query = " UPDATE sii_folios 
					SET   vigentes=0 
					WHERE rut_emi='$rutempresa' 
					AND   tipodte=$tipodte 
					AND   vigentes=1 
					AND   actual=fin
					AND   ambiente=$ambiente_ejecucion
				";
				$mysqli->query($query);

				//=====================================================
				//    SE BUSCAN FOLIOS CORRELATIVOS DISPONIBLES
				//=====================================================
				$query_folios = " SELECT * 
					FROM  sii_folios 
					WHERE rut_emi='$rutempresa' 
					AND   tipodte=$tipodte
					AND   vigentes=0 
					AND   correlativo=$correlativo+1
					AND   ambiente=$ambiente_ejecucion
				";
				$rs_cfolio=$mysqli->query($query_folios);
				if ( $rs_cfolio->num_rows > 0 ) {

					//=====================================================
					//    SI HAY SE HABILITAN
					//=====================================================
					$lafila = $rs_cfolio->fetch_assoc();
					$query = " UPDATE sii_folios 
						SET   vigentes=1 
						WHERE rut_emi='$rutempresa' 
						AND   tipodte=$tipodte 
						AND   vigentes=0 
						AND   correlativo=$correlativo+1
						AND   ambiente=$ambiente_ejecucion
					";
					$mysqli->query($query);

					//=====================================================
					//    SACAMOS EL FOLIO
					//=====================================================
					$query_tmp = " SELECT * 
						FROM sii_folios 
						WHERE 
							tipodte=$tipodte and 
							vigentes=1 AND 
							rut_emi='$rutempresa' AND
							ambiente=$ambiente_ejecucion
					";
					$rs_consulta=$mysqli->query($query_tmp);
					if ( $rs_consulta->num_rows > 0 ) {
						$lafila = $rs_consulta->fetch_assoc();
						$folio = $lafila["actual"];

						$query_tmp = " UPDATE sii_folios 
							SET   actual=actual+1 
							Where tipodte=$tipodte 
							AND   vigentes=1
							AND   rut_emi='$rutempresa' 
							AND   ambiente=$ambiente_ejecucion
						";
						$rs_tmp=$mysqli->query($query_tmp);
						if ( $rs_tmp==true ) { 
							$folio=$folio+1; 
						} else { 
							$folio = -3; 	// No se pudo actualizar registro de folios
						}
					}

				} else {
					$folio = -1; 		// Se acavaron los folios
				}
			}

		} else {
			$folio = -2; 		    	// No hay definicion de folios para este tipo de DTE	
		}
		return $folio;
	}		
	
?>