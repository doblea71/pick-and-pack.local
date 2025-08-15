<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conectar.php");

$codfactura=$_GET["codfacturatmp"];
$numlinea=$_GET["numlinea"];
$observ=$_GET["observ"];
$descuentot=$_GET["descuentot"];

$consulta = "DELETE FROM pedidoslineatmp WHERE codpedido ='".$codfactura."' AND numlinea='".$numlinea."'";
$rs_consulta = mysql_query($consulta);
echo "<script>parent.location.href='frame_lineas.php?codfacturatmp=".$codfactura."&observ=".$observ."&descuentot=".$descuentot. "';</script>";

?>