<?php

	// PRIMERAS LÍNEAS DEL ARCHIVO - Sin espacios/blancos antes
	while (ob_get_level()) ob_end_clean(); // Limpiar buffers existentes

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}

	include("trae_parametro.php");
	include( "../tcpdf/genera_pdf417.php" );

	$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

	$folio = isset($_GET['folio']) ? (int)$_GET['folio'] : 0;

    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");
    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

	$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
	$rut_cli = substr($rut_cli, 0, -1);

    $consulta_f = "Select *
		from facturas_$rut_cli
		where 
			numfacturaimpresa=$folio and 
			tipodte=33 and 
			loc_emi = $loc_emp 
	";
    $resultado_f = mysqli_query( $conn, $consulta_f );
    $lafila_f = mysqli_fetch_array( $resultado_f );
    $codfactura = $lafila_f["codfactura"];

	$consulta_f = " SELECT COUNT(*) AS cantidad_lineas
		FROM factulinea_$rut_cli
		WHERE codfactura = $codfactura
	";
    $resultado_f = mysqli_query( $conn, $consulta_f );
    $lafila_f = mysqli_fetch_array( $resultado_f );
    $cantidad_lineas = $lafila_f["cantidad_lineas"];

	if ( $cantidad_lineas<26 ) {

		header("Content-type: application/pdf");
		date_default_timezone_set('America/Santiago');
		$archivo = genera_dte_pdf( $folio, $ambiente_ejecucion );	
		if ( file_exists( $archivo ) ) {
			header("Content-length: ".filesize($archivo));
			readfile($archivo);
			exit;
		}
		
	} else {
		echo "<BR>";
		echo "<BR>";
		echo "<BR>";
		echo "<BR>";
		echo "La factura tiene mas de 25 lineas, imprima en termica...";
		exit;
	}

?>