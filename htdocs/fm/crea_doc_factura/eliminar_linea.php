<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar.php");

	$coddoctmp=$_GET["coddoctmp"];
	$numlinea=$_GET["numlinea"];
	$descuentot=$_GET["descuentot"];
	$archivo_detalle_tmp=$_GET["archivo_detalle_tmp"];

	$consulta = "DELETE FROM $archivo_detalle_tmp WHERE codfactura ='".$coddoctmp."' AND numlinea='".$numlinea."'";
	$rs_consulta = mysql_query($consulta);
	echo "<script>parent.location.href='frame_lineas.php?coddoctmp=".$coddoctmp."&descuentot=".$descuentot."&archivo_detalle_tmp=".$archivo_detalle_tmp."';</script>";
?>
