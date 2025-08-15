<?php
	include( "../conectar.php" ); 
	include( "../tcpdf/genera_pdf417_52.php" );
	require_once ("../funciones/fechas.php"); 
	require_once ("../funciones/trae_parametros.php");
	include ("../funciones/guia_despacho_esc.php");
	
	$idtabla=$_GET["idtabla"];
	$codigo_guia=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	$consulta_fac = "Select * from guias where coddoc=$codigo_guia ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$numero_factura = $lafila["numdocimpreso"];
	$tipodte = $lafila["tipodte"];

	imprime_guia_esc( $numero_factura, 1, $tipodte );
?>