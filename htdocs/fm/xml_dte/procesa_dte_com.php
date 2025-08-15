<?php
	include( "../conectar.php" ); 
	require_once ("../funciones/fechas.php"); 
	require_once ("../funciones/trae_parametros.php");		
	include ("../funciones/factura_esc.php");		
	include ("../funciones/boleta_esc.php");		
	
	$impresora=$_GET["impresora"];
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$imprtmc=$_GET["imprtmc"];
		
	$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
	$caf_sii = fwrite( $logfm, "procesa_dte_com.php ---> ...\r"."Impresora: ".$impresora );
	fclose($logfm);	

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numfacturaimpresa"];
	$tipodte = $lafila["tipodte"];
	$numero_boleta = $lafila["boleta"];

	
	if ( $tipodte==33 OR $tipodte==34 ) {
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_pdf;
		if ( file_exists( $archivo ) ) {
			unlink( $archivo ); 
		}	
		
		//=======================================================
		//           GENERA FACTURA ESC TIMBRADO CON PDF417
		//=======================================================
		imprime_factura_esc( $numero_factura, 1, $tipodte, $imprtmc );							
	}
	
	if ( $tipodte==39 ) {
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'.pdf';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
		if ( file_exists( $archivo ) ) {
			unlink( $archivo ); 
		}	
		
		//=======================================================
		//           GENERA FACTURA ESC TIMBRADO CON PDF417
		//=======================================================
		imprime_boleta_esc( $numero_boleta, 1, $tipodte, $imprtmc );					
	}
	
?>