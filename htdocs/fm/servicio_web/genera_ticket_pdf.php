<?php
	while (ob_get_level()) ob_end_clean(); // Limpiar buffers existentes
	session_start();

	date_default_timezone_set('America/Santiago');

	$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

	$cotiza_tipo = paramx2( "$rut_emis", $loc_emp, 'cotiza_tipo', 'valor' );
	$folio = isset($_GET['codpedido']) ? (int)$_GET['codpedido'] : 0;

	if ( $cotiza_tipo == 'NOEXISTE' || $cotiza_tipo == '0' ) {
		include( "pedido_bootstrap.php" );
		$archivo = imprime_ticket_bootstrap( $folio );	
	} 
	
	if ( $cotiza_tipo == '1' ) {	
		header("Content-type: application/pdf");
		include( "../tcpdf/pedido_pdf.php" );
		$archivo = imprime_ticket_pdf( $folio, 1 );		
	}
		
	if ( file_exists( $archivo ) ) {
		if ( $cotiza_tipo == 'NOEXISTE' ) {
			header("Content-length: ".filesize($archivo));
		} 
		readfile($archivo);
	}

	function paramx2($empresa, $local, $nombre_parametro, $campo) {	
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		$mysqli->set_charset("utf8");
		$res = $mysqli->query("SELECT * FROM parametros_fm WHERE rutemisor='$empresa' and codlocal='$local' and nombre='$nombre_parametro'");

		if ($res->num_rows > 0) {
			$valores = $res->fetch_assoc();
			$valor_parametro = $valores[$campo];
		} else {
			$valor_parametro = 'NOEXISTE';
		} 
		return $valor_parametro;	
	}

?>