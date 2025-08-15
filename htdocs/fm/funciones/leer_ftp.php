<?

	function leer_directorio( $servidor_ftp, $ftp_usuario, $ftp_clave, $ftp_carpeta_remota )
	{	
		$conexion_id = ftp_connect($servidor_ftp);
		$resultado_login = ftp_login($conexion_id, $ftp_usuario, $ftp_clave);
		if ( (!$conexion_id) || (!$resultado_login)) {
			return 0;
		}
		
		$rs_operacion=mysql_query( "TRUNCATE TABLE lee_ftp" );		
		
		$chdirftp = ftp_chdir( $conexion_id, "$ftp_carpeta_remota");
		
		if ( $chdirftp ) {
		
			$contents = ftp_nlist( $conexion_id, ".");
			
			for ($i = 0 ; $i < count($contents) ; $i++) {
				
				$fecha_archivo  = date("Y-m-d" , ftp_mdtm( $conexion_id, substr($contents[$i],1)));
				$fecha_hora     = date("H-i-s" , ftp_mdtm( $conexion_id, substr($contents[$i],1)));
				$nombre_archivo = substr($contents[$i],2);
				
				$query_operacion = " INSERT INTO lee_ftp ";
				$query_operacion.= " ( id, fecha_envio, fecha_hora, nombre,	estado ) ";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ( '', '$fecha_archivo', '$fecha_hora', '$nombre_archivo', '0' )";
				$rs_operacion=mysql_query($query_operacion);

				// echo substr($contents[$i],2) . "---" .  date("Y-m-d H:i:s" , ftp_mdtm( $conexion_id, substr($contents[$i],1))) . "<BR>";
			
			}
		}

		ftp_close($conexion_id);
		return 1;
	}
	
?>
