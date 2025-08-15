<?php
	header("Content-type: application/pdf");

	include( "../conectar.php" ); 
	include( "../tcpdf/genera_pdf417_56.php" );
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	
	$dir_doc=$_SERVER['DOCUMENT_ROOT'];
	
	$consulta_fac = "Select * from ndebito where coddoc=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numdocimpreso"];
	$tipodte = $lafila["tipodte"];

	$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
	$archivo = $dir_doc.'/fm/xml_dte/ndebito//'.$nombre_doc_pdf;
	if ( file_exists( $archivo ) ) {
	
		header("Content-length: ".filesize($archivo));
		readfile($archivo);
 
	} else {

		//=======================================================
		//           GENERA PDF TIMBRADO CON PDF417
		//=======================================================
		genera_dte_pdf( $numero_factura );
			
		//=======================================================
		//           ENVIA FACTURA PDF AL NAVEGADOR
		//=======================================================
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
		$archivo = $dir_doc.'/fm/xml_dte/ndebito//'.$nombre_doc_pdf;
		if ( file_exists( $archivo ) ) {
			header("Content-length: ".filesize($archivo));
			readfile($archivo);
		}
	}
	
?>