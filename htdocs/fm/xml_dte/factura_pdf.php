<?php
	header("Content-type: application/pdf");

	include( "../conectar.php" ); 
	include( "genera_folio.php" ); 
	include( "genera_dte.php" );
	include( "genera_envio.php" );
	include( "../tcpdf/genera_pdf417.php" );
	include( "../tcpdf/genera_pdf417_termica.php" );
	//require_once( "../funciones/trae_parametros.php");		
	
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
		
		$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
		$caf_sii = fwrite( $logfm, "Factura_pdf.php ---> toma folio ...\r" );
		fclose($logfm);			
	} 
	if ( $numero_factura>0 ) {
		
		//=======================================================
		//                GENERA DTE TIMBRADO
		//=======================================================
		genera_dte_timbrado( $numero_factura, $tipodte, $user_j );
		
		$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
		$caf_sii = fwrite( $logfm, "Factura_pdf.php --> se timbra ...\r" );
		fclose($logfm);	
		
		//=======================================================
		//                ELIMINA PDF SI EXISTE
		//=======================================================
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_pdf;
		if ( file_exists( $archivo ) ) { unlink( $archivo ); }

		//=======================================================
		//                GENERA PDF
		//=======================================================
		$formato_factura=param( 'formato_factura', 'valor' );
		
		if ( $formato_factura==1 ) {
			genera_dte_pdf( $numero_factura, 0, $tipodte );			
		}		
		if ( $formato_factura==2 ) {
			genera_dte_pdf_termica( $numero_factura, 0, $tipodte );				
		}				

		//=======================================================
		//           ENVIA FACTURA PDF AL NAVEGADOR
		//=======================================================
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_pdf;
		if ( file_exists( $archivo ) ) {
			header("Content-length: ".filesize($archivo));
			readfile($archivo);
		}	
		?><script>
			window.close();
		</script><?		
		
	} else {
		?><script>
			window.close();
		</script><?		 
	}
	
?>


