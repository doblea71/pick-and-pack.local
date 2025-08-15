<?

	function enviar_archivo( $servidor_ftp, $ftp_usuario, $ftp_clave, $ftp_carpeta_local, $ftp_carpeta_remota, $mi_nombredearchivo, $destino )
	{	
		$conexion_id = ftp_connect($servidor_ftp);
		$nombre_archivo = $ftp_carpeta_local.$mi_nombredearchivo;
		$archivo_destino = $destino;
		$resultado_login = ftp_login($conexion_id, $ftp_usuario, $ftp_clave);
		if ( (!$conexion_id) || (!$resultado_login)) {
			exit;
		}
		$upload = ftp_put($conexion_id, $archivo_destino, $nombre_archivo, FTP_BINARY);

		ftp_close($conexion_id);
	}
	
?>
