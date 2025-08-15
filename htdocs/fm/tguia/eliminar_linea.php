<?php

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 

	if ( isset($_GET["codpedidotmp"]) ) { $codpedidotmp=$_GET["codpedidotmp"]; }	
	if ( isset($_GET["numlinea"]) ) { $numlinea=$_GET["numlinea"]; }	
	if ( isset($_GET["user_id"]) ) { $user_id=$_GET["user_id"]; }	
	if ( isset($_GET["local"]) ) { $local=$_GET["local"]; }	
	if ( isset($_GET["sector"]) ) { $sector=$_GET["sector"]; }	
	if ( isset($_GET["bodega"]) ) { $bodega=$_GET["bodega"]; }
	if ( isset($_GET["pedtmpx"]) ) { $pedtmpx=$_GET["pedtmpx"]; }
	if ( isset($_GET["dispositivo"]) ) { $dispositivo=$_GET["dispositivo"]; }
	
    $conn_local = new mysqli( $Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l );

	$consulta = "DELETE FROM guiasltmp WHERE codpedido='$codpedidotmp' AND numlinea='$numlinea'";
	$rs_consulta = $conn_local->query( $consulta );
	
	?><script>
		location.href="ver_guia.php?codpedidotmp=<?php echo $codpedidotmp ?>&user_id=<?php echo $user_id ?>&sector=<?php echo $sector ?>&local=<?php echo $local ?>&pedtmpx=<?php echo $pedtmpx ?>&bodega=<?php echo $bodega ?>&dispositivo=<?php echo $dispositivo ?>";  
	</script><?php	
	
?>
