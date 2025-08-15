<?php

	header("Content-type: application/pdf");
	date_default_timezone_set('America/Santiago');
	include("trae_parametro.php");
	include( "../tcpdf/genera_pdf417_61.php" );

	session_start();
	$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

	$folio = isset($_GET['folio']) ? (int)$_GET['folio'] : 0;
	$archivo = genera_dte_pdf61( $folio, $ambiente_ejecucion );	
		
	if ( file_exists( $archivo ) ) {
		header("Content-length: ".filesize($archivo));
		readfile($archivo);
	}

?>