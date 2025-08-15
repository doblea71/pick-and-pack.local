<?php
	include( "../conectar.php" ); 
	require_once ("../funciones/fechas.php"); 
	require_once ("../funciones/trae_parametros.php");		
	include ("../funciones/boleta_esc.php");		
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$tipodte = $lafila["tipodte"];
	$numero_factura = $lafila["boleta"];

	$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
	$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
	if ( file_exists( $archivo ) ) {
		unlink( $archivo ); 
	}	
	
	//=======================================================
	//           GENERA FACTURA ESC TIMBRADO CON PDF417
	//=======================================================
	imprime_boleta_esc( $numero_factura, 1, $tipodte );					

?>