<? 
	include ("../conectar.php");

	$codpedidotmp=$_GET["codpedidotmp"];
	$numlinea=$_GET["numlinea"];
	$cantidad=$_GET["cantidad"];
	$descuentot=$_GET["descuentot"];
	
	$consulta = " UPDATE factulineatmp SET cantidad=$cantidad, importe_iva=pre_iva*$cantidad, importe=precio*$cantidad WHERE codfactura=$codpedidotmp AND numlinea=$numlinea ";
	$rs_consulta = mysql_query($consulta);
	echo "<script>parent.location.href='frame_lineas.php?codfacturatmp=".$codpedidotmp."&descuentot=".$descuentot."';</script>";
	
?>
