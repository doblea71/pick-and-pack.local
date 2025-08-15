<?php
	header("Content-type: application/pdf");

	include( "../conectar.php" ); 
	include( "genera_folio.php" ); 
	include( "genera_dte_boleta_electronica.php" );
	include( "../tcpdf/genera_boleta417_termica.php" );
	include( "genera_envio_boleta.php" );
	
	$codigo_factura=$_GET["codfactura"];
	$user_j=$_GET["user_j"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$folio_boleta = $lafila["boleta"];
	$tipodte = $lafila["tipodte"];
	$estado = $lafila["estado"];

	//=======================================================
	//                   GENERA FOLIO
	//=======================================================
	if ( $folio_boleta==0 ) {
		$folio_boleta = tomar_folio( $codigo_factura, $tipodte );
	} 
	if ( $folio_boleta>0 ) {
		
		//=======================================================
		//                GENERA DTE TIMBRADO
		//=======================================================
		genera_dte_boleta_timbrado( $folio_boleta, $tipodte, $user_j );
		genera_setenvio_boleta( $folio_boleta, $tipodte ); 
		
		//=======================================================
		//                ELIMINA PDF SI EXISTE
		//=======================================================
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$folio_boleta.'_'.$FechaEmision.'.pdf';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
		
		//file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\alog.txt', "$archivo" );
		
		if ( file_exists( $archivo ) ) { unlink( $archivo ); }

		//=======================================================
		//                GENERA PDF
		//=======================================================
		$formato_boleta=param( 'formato_boleta', 'valor' );
		
		if ( $formato_boleta==1 ) {
			genera_boleta_pdf( $folio_boleta, 0, $tipodte );			
		}		
		if ( $formato_boleta==2 OR $formato_boleta==3 ) {
			genera_boleta_pdf_termica( $folio_boleta, 0, $tipodte );		
		}				
		
		//=======================================================
		//           ENVIA BOLETA PDF AL NAVEGADOR
		//=======================================================
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$folio_boleta.'_'.$FechaEmision.'.pdf';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
		if ( file_exists( $archivo ) ) {
			header("Content-length: ".filesize($archivo));
			readfile($archivo);
		}	
		?><script>
			window.close();
		</script><?		
		
	} else {
		?><script>
			alert( "No hay definicion de folios para este tipo de DTE..." );
			window.close();
		</script><?		 
	}
	
?>


