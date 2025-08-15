<? 
	include ("../conectar.php");

	$codpedidotmp=$_GET["codpedidotmp"];
	$numlinea=$_GET["numlinea"];
	$cantidad=$_GET["cantidad"];
	$descuentot=$_GET["descuentot"];
	
	$consulta = " UPDATE pedidoslineatmp SET cantidad=$cantidad, importe_iva=pre_iva*$cantidad, importe=precio*$cantidad WHERE codpedido=$codpedidotmp AND numlinea=$numlinea ";
	$rs_consulta = mysql_query($consulta);
	echo "<script>parent.location.href='frame_lineas.php?codpedidotmp=".$codpedidotmp."&descuentot=".$descuentot."';</script>";
	
?>
