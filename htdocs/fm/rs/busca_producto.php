<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	$codarticulo=$_GET["codarticulo"];
	$codpedido=$_GET["codpedido"];
	$codpedidotmp=$_GET["codpedidotmp"];
	$codfamilia=$_GET["codfamilia"];
	$entrada=$_GET["entrada"];
	$codmesa=$_GET["codmesa"];
	$user_id=$_GET["user_id"];
	?> <script>
		//alert( "codarticulo :<? echo $codarticulo;?>codpedido: <? echo $codpedido;?>codpedidotmp:<? echo $codpedidotmp;?>codfamilia:<? echo $codfamilia;?>" );
		parent.location.href='frame_articulo.php?codpedido=<? echo $codpedido;?>&user_id=<? echo $user_id;?>&entrada=<? echo $entrada;?>&codmesa=<? echo $codmesa;?>&codarticulo=<? echo $codarticulo;?>&codpedidotmp=<? echo $codpedidotmp;?>&codfamilia=<? echo $codfamilia;?>';
	</script><?	
?>
