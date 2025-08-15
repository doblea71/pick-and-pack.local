<?php
	header("Content-type: application/pdf");
	include( "../conectar.php" ); 
	include( "../tcpdf/genera_pdf417_xml.php" );
	
	$codigo_factura=$_GET["registro"];
	
	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas_compra where codfactura=$codigo_factura and borrado=0";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$numero_factura = $lafila["folio"];
	$tipodte = $lafila["tipodte"];
	$FechaEmision = $lafila["fechaemision"];

	//$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
	//$caf_sii = fwrite( $logfm, "procesa_dte_xml.php ---> ...\r" );
	//$caf_sii = fwrite( $logfm, "numero_factura : $numero_factura ...\r" );
	//$caf_sii = fwrite( $logfm, "tipodte : $tipodte ...\r" );

	
	//=======================================================
	//           GENERA PDF
	//=======================================================
	genera_dte_pdf( $codigo_factura, 0, $tipodte );		
		
	//=======================================================
	//           ENVIA FACTURA PDF AL NAVEGADOR
	//=======================================================
	$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
	$archivo = 'c://xampplite/htdocs/fm/xml_dte/dte/'.$nombre_doc_pdf;

	//$caf_sii = fwrite( $logfm, "archivo : $archivo ...\r" );
	//fclose($logfm);	
		
	if ( file_exists( $archivo ) ) {
		header("Content-length: ".filesize($archivo));
		readfile($archivo);
	}

?>