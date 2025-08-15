<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	$codpedido=$_GET["codpedido"];
	$codpedidotmp=$_GET["codpedidotmp"];
	$user_id=$_GET["user_id"];
	$entrada=$_GET["entrada"];	
	$codmesa=$_GET["codmesa"];	
	
	?> <script>
		parent.location.href='frame_familias.php?codpedido=<? echo $codpedido;?>&codpedidotmp=<? echo $codpedidotmp;?>&user_id=<? echo $user_id;?>&entrada=<? echo $entrada;?>&codmesa=<? echo $codmesa;?>';
	</script><?	
?>
