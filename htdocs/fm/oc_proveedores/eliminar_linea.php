<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conectar.php");

$codoc=$_GET["codguiatmp"];
$numlinea=$_GET["numlinea"];
$observ=$_GET["observ"];
$descuentot=$_GET["descuentot"];

$consulta = "DELETE FROM oc_albalineaptmp WHERE codoc ='".$codoc."' AND numlinea='".$numlinea."'";
$rs_consulta = mysql_query($consulta);
echo "<script>parent.location.href='frame_lineas.php?codguiatmp=".$codoc."&observ=".$observ."&descuentot=".$descuentot. "';</script>";

?>