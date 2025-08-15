<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar.php");

	$codfactura=$_GET["codfacturatmp"];
	$numlinea=$_GET["numlinea"];
	$descuentot=$_GET["descuentot"];

	$consulta = "DELETE FROM factulineatmp WHERE codfactura ='".$codfactura."' AND numlinea='".$numlinea."'";
	$rs_consulta = mysql_query($consulta);
	echo "<script>parent.location.href='frame_lineas.php?codfacturatmp=".$codfactura."&descuentot=".$descuentot."';</script>";
?>
