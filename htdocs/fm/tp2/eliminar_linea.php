<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar.php");

	$codpedido=$_GET["codpedidotmp"];
	$numlinea=$_GET["numlinea"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impr=$_GET["impr"];

	$consulta = "DELETE FROM pedidoslineatmp WHERE codpedido='$codpedido' AND numlinea='$numlinea'";
	$rs_consulta = mysql_query($consulta);
	
	?><script>
		location.href="verpedido.php?codpedidotmp=<? echo $codpedido?>&user_id=<? echo $user_id; ?>&local=<? echo $local; ?>&impr=<? echo $impr; ?>";
	</script><?	
	
?>
