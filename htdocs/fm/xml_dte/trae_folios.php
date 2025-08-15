<?

	include( "../conectar.php" ); 
	include( "../funciones/trae_parametros.php" );	
	include( "../funciones/leer_ftp.php" ); 
	
	$directorio_cliente=param( 'RUT', 'valor' );
	
	$okok = leer_directorio( 'ftp.facturemas.cl', 'opizarro@facturemas.cl', 'Mp52523232!', "$directorio_cliente" );
	
	$sel_lineas="SELECT * FROM lee_ftp ORDER BY fecha_envio ASC, fecha_hora ASC ";
	$rs_lineas=mysql_query($sel_lineas);

	$contador=0;
	while ( $contador < mysql_num_rows($rs_lineas)) {

		echo mysql_result( $rs_lineas, $contador, "fecha_envio") . "--" ;
		echo mysql_result( $rs_lineas, $contador, "fecha_hora") . "--" ;
		echo mysql_result( $rs_lineas, $contador, "nombre") . "<BR>" ;

		$contador=$contador+1;
	}	
	
	
	
	
	
	
	
	
?>