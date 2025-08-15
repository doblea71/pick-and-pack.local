<?php

	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 
	
    $conn_local = new mysqli( $Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l );

	$zinicio = $_POST['zinicio'];
	$zfin = $_POST['zfin'];
	$cualcampo = $_POST['cualcampo'];
	$idinv = $_POST['idinv'];
	$idreg = $_POST['idreg'];
	
	if ( $cualcampo==1 ) { $sector=$zinicio; }	
	if ( $cualcampo==2 ) { $sector=$zfin; }	
	
	$errorzona='';
	
	if ( $idreg>0 ) {
		$sql = "
			SELECT * 
			FROM nombrezonas 
			WHERE idinventario = $idinv 
			AND $sector >= zinicio 
			AND $sector <= zfin 
			AND id <> $idreg
		";
	} else {
		$sql = "
			SELECT * 
			FROM nombrezonas 
			WHERE idinventario = $idinv 
			AND $sector >= zinicio 
			AND $sector <= zfin 
		";
	}
	$rs_tabla_user=$conn_local->query($sql);
	if ( $rs_tabla_user->num_rows > 0 ) { echo 'error'; }
	else {  echo 'success'; }
?>
