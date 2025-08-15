<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	
	$codarticulo=$_GET["codarticulo"];
	$codfamilia=$_GET["codfamilia"];
	$codpedido=$_GET["codpedido"];
	$codpedidotmp=$_GET["codpedidotmp"];
	$cantidad=$_GET["cantidad"];
	$entrada=$_GET["entrada"];
	$codmesa=$_GET["codmesa"];
	$user_id=$_GET["user_id"];
	
	?> <script>
		//alert( "Inserta_articulo entrada<? echo $entrada;?>codpedidotmp=<? echo $codpedidotmp;?> codarticulo=<? echo $codarticulo;?>sel_articulos=<? echo $sel_articulos;?>");
		//parent.location.href='frame_detfamilias.php?codfamilia=<? echo $codfamilia;?>&codpedido=<? echo $codpedido;?>&codpedidotmp=<? echo $codpedidotmp;?>';
		parent.location.href="frame_agrega_articulo.php?codpedido=<? echo $codpedido;?>&user_id=<? echo $user_id;?>&codmesa=<? echo $codmesa;?>&entrada=<? echo $entrada;?>&codpedidotmp=<? echo $codpedidotmp;?>&codarticulo=<? echo $codarticulo;?>&cantidad=<? echo $cantidad;?>";
	</script><?	
?>
