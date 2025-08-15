<?php
	header("Content-type: application/pdf");

	include( "../conectar.php" ); 
	include( "../tcpdf/genera_pdf417_52.php" );
	require_once ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	
	$dir_doc=$_SERVER['DOCUMENT_ROOT'];
	
	$consulta_fac = "Select * from guias where coddoc=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numdocimpreso"];
	$tipodte = $lafila["tipodte"];

	$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
	$archivo = $dir_doc.'/fm/xml_dte/guias//'.$nombre_doc_pdf;
	
	if ( file_exists( $archivo ) ) {
	
		header("Content-length: ".filesize($archivo));
		readfile($archivo);
 
	} else {

		//=======================================================
		//           GENERA PDF TIMBRADO CON PDF417
		//=======================================================
		$guia_separada=param( 'guia_separada', 'valor' );
		$formato_guia=param( 'formato_guia', 'valor' );
		if ( $formato_guia==1 ) {
			if ( $guia_separada==1 ) {
				genera_dte_pdf( $numero_factura, 1 );		
				genera_dte_pdf( $numero_factura, 2 );		
			} else {
				genera_dte_pdf( $numero_factura, 0 );		
			}	
		}	
			
		//=======================================================
		//           ENVIA FACTURA PDF AL NAVEGADOR
		//=======================================================
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
		$archivo = $dir_doc.'/fm/xml_dte/guias//'.$nombre_doc_pdf;
		
		if ( file_exists( $archivo ) ) {
			header("Content-length: ".filesize($archivo));
			readfile($archivo);
		}
	}
	
	
?>