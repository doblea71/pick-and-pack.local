<?php

	include( "../conectar.php" ); 
	include( "genera_folio.php" ); 
	include( "genera_dte_boleta_electronica.php" );
	include( "genera_envio_boleta.php" );
	
	$impresora=$_GET["impresora"];
	$codigo_factura=$_GET["codfactura"];
	$user_j=$_GET["user_j"];

	$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
	$caf_sii = fwrite( $logfm, "Genera_boleta_esc.php ---> ...\r"."Impresora: ".$impresora );
	fclose($logfm);	

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numfacturaimpresa"];
	$numero_boleta = $lafila["boleta"];
	$tipodte = $lafila["tipodte"];
	$estado = $lafila["estado"];

	//=======================================================
	//                   GENERA FOLIO
	//=======================================================
	if ( $numero_boleta==0 ) {
		$numero_boleta = tomar_folio( $codigo_factura, $tipodte );
	} 
	if ( $numero_boleta>0 ) {
		//=======================================================
		//                GENERA DTE TIMBRADO
		//=======================================================
		genera_dte_boleta_timbrado( $numero_boleta, $tipodte, $user_j );
		genera_setenvio_boleta( $numero_boleta, $tipodte ); 
		
		?><script>
			window.open("procesa_dte_com.php?registro=<? echo $codigo_factura; ?>&impresora=<? echo $impresora; ?>", "miwin","width=1,height=1,scrollbars=yes");		
		</script><?			
		
	} else {
	
		?><script>
			alert( "Se acavaron los folios ..." );
			window.close();
		</script><?		
		
	}
	
?>


