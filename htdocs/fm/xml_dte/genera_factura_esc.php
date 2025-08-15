<?php

	include( "../conectar.php" ); 
	include( "genera_folio.php" ); 
	include( "genera_dte.php" );
	
	$impresora=$_GET["impresora"];
	$codigo_factura=$_GET["codfactura"];
	$user_j=$_GET["user_j"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numfacturaimpresa"];
	$tipodte = $lafila["tipodte"];
	$estado = $lafila["estado"];

	//=======================================================
	//                   GENERA FOLIO
	//=======================================================
	if ( $numero_factura==0 ) {
		$numero_factura = tomar_folio( $codigo_factura, $tipodte );
	} 
	if ( $numero_factura>0 ) {
		//=======================================================
		//                GENERA DTE TIMBRADO
		//=======================================================
		genera_dte_timbrado( $numero_factura, $tipodte, $user_j );
		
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


