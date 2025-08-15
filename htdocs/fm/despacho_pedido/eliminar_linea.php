<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar.php");

	$codpedido=$_GET["codpedidotmp"];
	$numlinea=$_GET["numlinea"];
	$descuentot=$_GET["descuentot"];

	$consulta = "DELETE FROM despachoslineatmp WHERE cod_despacho ='".$codpedido."' AND numlinea='".$numlinea."'";
	$rs_consulta = mysql_query($consulta);
	echo "<script>parent.location.href='frame_lineas.php?codpedidotmp=".$codpedido."&descuentot=".$descuentot."';</script>";
?>
