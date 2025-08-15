<?
	include ("../conectar.php");	

	$logfm = fopen( "C:/xampplite/htdocs/fm/funciones/migrar.sql", "a+" );

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='RUT'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RUT';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RUT';"."\r" );
	}
	
	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='DVRUT'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='DVRUT';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='DVRUT';"."\r" );
	}
	
	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='nomempresa'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='nomempresa';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='nomempresa';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='GIROEMISOR'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='GIROEMISOR';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='GIROEMISOR';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='RAZONSOCIAL'"; 
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RAZONSOCIAL';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RAZONSOCIAL';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='RUT_PDF'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RUT_PDF';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RUT_PDF';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='RAZONS_PDF'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RAZONS_PDF';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RAZONS_PDF';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='RAZONS_PDF2'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RAZONS_PDF2';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RAZONS_PDF2';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='GIROE_PDF'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='GIROE_PDF';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='GIROE_PDF';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='GIROE_PDF2'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
		$parametro=mysql_result($res_param,0,"valor");
		$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='GIROE_PDF2';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='GIROE_PDF2';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='FACTURA' AND nombre='nombre_logo'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='nombre_logo';"."\r" );
	} else {
		$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='nombre_logo';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='FACTURA' AND nombre='posicion_logo_y'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='posicion_logo_y';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='posicion_logo_y';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='FACTURA' AND nombre='fila_y_datosfactura'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='fila_y_datosfactura';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='fila_y_datosfactura';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='FACTURA' AND nombre='fila_y_datosfactura'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='fila_y_datosfactura';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='fila_y_datosfactura';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='FACTURA' AND nombre='habilita_logo_factura'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='habilita_logo_factura';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='FACTURA' AND nombre='habilita_logo_factura';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='DIRECCION'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='DIRECCION';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='DIRECCION';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='COMUNAORIGEN'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='COMUNAORIGEN';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='COMUNAORIGEN';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='CIUDADORIGEN'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='CIUDADORIGEN';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='CIUDADORIGEN';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='RUTENVIA'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RUTENVIA';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='RUTENVIA';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='DVRUTENVIA'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='DVRUTENVIA';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='DVRUTENVIA';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='TELEFONOS'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='TELEFONOS';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='TELEFONOS';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='WEB'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='WEB';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='WEB';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='FECHARESCERTIFICACION'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='FECHARESCERTIFICACION';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='FECHARESCERTIFICACION';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='FECHARESOLUCION'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='FECHARESOLUCION';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='FECHARESOLUCION';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='resolucion'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='resolucion';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='resolucion';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='ACTIVIDADECO'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='ACTIVIDADECO';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='ACTIVIDADECO';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='SUCURSALSII'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='SUCURSALSII';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='SUCURSALSII';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='EMPRESA' AND nombre='NOMBRE_SUCSII'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='NOMBRE_SUCSII';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='EMPRESA' AND nombre='NOMBRE_SUCSII';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='sistema' AND nombre='certificado'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='sistema' AND nombre='certificado';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='sistema' AND nombre='certificado';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='sistema' AND nombre='certificadolla'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='sistema' AND nombre='certificadolla';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='sistema' AND nombre='certificadolla';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='CORREO'  AND nombre='copia_correo'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='copia_correo';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='copia_correo';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='CORREO'  AND nombre='host_correo'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='host_correo';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='host_correo';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='CORREO'  AND nombre='user_correo'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='user_correo';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='user_correo';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='CORREO'  AND nombre='pass_correo'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='pass_correo';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='pass_correo';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='CORREO'  AND nombre='correo_desde_correo'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='correo_desde_correo';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='correo_desde_correo';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='CORREO'  AND nombre='nombre_desde_correo'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='nombre_desde_correo';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='CORREO'  AND nombre='nombre_desde_correo';"."\r" );
	}

	$query="SELECT valor FROM parametros_fm WHERE tipo='factura' AND nombre='tamano_letra_razons'";
	$res_param=mysql_query($query);
	if ( 0 < mysql_num_rows($res_param) ) {
	$parametro=mysql_result($res_param,0,"valor");
	$caf_sii = fwrite( $logfm, "UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='factura' AND nombre='tamano_letra_razons';"."\r" );
	} else {
	$caf_sii = fwrite( $logfm, "-- UPDATE parametros_fm SET valor='".$parametro."' WHERE tipo='factura' AND nombre='tamano_letra_razons';"."\r" );
	}
	
	$query="SELECT nombre FROM locales WHERE codlocal=1";
	$res_param=mysql_query($query);
	$nombre=mysql_result($res_param,0,"nombre");
	
	$query="SELECT direccion FROM locales WHERE codlocal=1";
	$res_param=mysql_query($query);
	$direccion=mysql_result($res_param,0,"direccion");
	
	$query="SELECT fono FROM locales WHERE codlocal=1";
	$res_param=mysql_query($query);
	$fono=mysql_result($res_param,0,"fono");

	$caf_sii = fwrite( $logfm, "UPDATE locales SET nombre='".$nombre."', direccion='".$direccion."', fono='".$fono."' WHERE codlocal='1' ;"."\r" );

	fclose($logfm);

?>
