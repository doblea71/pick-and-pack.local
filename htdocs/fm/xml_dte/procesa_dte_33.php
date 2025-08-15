<?php
	header("Content-type: application/pdf");

	include( "../conectar.php" ); 
	include( "../tcpdf/genera_pdf417_termica.php" );
	include( "../tcpdf/genera_boleta417_termica.php" );
	include( "../tcpdf/genera_pdf417.php" );
	require_once ("../funciones/trae_parametros.php");		
	include ("../funciones/factura_esc.php");		
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura and borrado=0";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numfacturaimpresa"];
	$tipodte = $lafila["tipodte"];
	$boleta = $lafila["boleta"];

	$dir_doc=$_SERVER['DOCUMENT_ROOT'];
	
	if ( $tipodte<>39 ) {
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
		//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_pdf;
		$archivo = $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_pdf;
	} else {
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$boleta.'_'.$FechaEmision.'.pdf';
		//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
		$archivo = $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_pdf;
	}	
	if ( ! file_exists( $archivo ) ) {
		//=======================================================
		//           GENERA PDF TIMBRADO CON PDF417
		//=======================================================
		if ( $tipodte<>39 ) {
			$factura_separada=param( 'factura_separada', 'valor' );
			$formato_factura=param( 'formato_factura', 'valor' );
			if ( $formato_factura==1 ) {
				if ( $factura_separada==1 ) {
					genera_dte_pdf( $numero_factura, 1, $tipodte );		
					genera_dte_pdf( $numero_factura, 2, $tipodte );		
				} else {
					genera_dte_pdf( $numero_factura, 0, $tipodte );		
				}	
			}		
			if ( $formato_factura==2 ) {
				if ( $factura_separada==1 ) {
					genera_dte_pdf_termica( $numero_factura, 1, $tipodte );				
					genera_dte_pdf_termica( $numero_factura, 2, $tipodte );				
				} else {
					genera_dte_pdf_termica( $numero_factura, 0, $tipodte );				
				}	
			}			
		} else {
			if ( $factura_separada==1 ) {
				genera_boleta_pdf_termica( $boleta, 1, $tipodte );				
				genera_boleta_pdf_termica( $boleta, 2, $tipodte );				
			} else {
				genera_boleta_pdf_termica( $boleta, 0, $tipodte );				
			}	
		}	
	} 
		
	//=======================================================
	//           ENVIA FACTURA PDF AL NAVEGADOR
	//=======================================================
	if ( $tipodte<>39 ) {
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
		//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_pdf;
		$archivo = $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_pdf;
		
		
		//file_put_contents( $archivo.".txt",  $archivo);
	
		
		if ( file_exists( $archivo ) ) {
			header("Content-length: ".filesize($archivo));
			readfile($archivo);
		}
		
	} else {
		$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$boleta.'_'.$FechaEmision.'.pdf';
		//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
		$archivo = $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_pdf;
		
		if ( file_exists( $archivo ) ) {
			header("Content-length: ".filesize($archivo));
			readfile($archivo);
		}
	}	
	
?>