<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	$codfamilia=$_GET["codfamilia"];
	$codpedido=$_GET["codpedido"];
	$codpedidotmp=$_GET["codpedidotmp"];
	$entrada=$_GET["entrada"];
	$codmesa=$_GET["codmesa"];
	$user_id=$_GET["user_id"];
	
	?> <script>
		//alert( "codpedido: <? echo $codpedido;?>codpedidotmp:<? echo $codpedidotmp;?>codfamilia:<? echo $codfamilia;?>" );
		parent.location.href='frame_detfamilias.php?codfamilia=<? echo $codfamilia;?>&user_id=<? echo $user_id;?>&codmesa=<? echo $codmesa;?>&entrada=<? echo $entrada;?>&codpedido=<? echo $codpedido;?>&codpedidotmp=<? echo $codpedidotmp;?>';
	</script><?	
?>
