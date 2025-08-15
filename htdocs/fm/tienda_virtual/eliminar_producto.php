<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conectar.php");

$codigo=$_GET["codigo"];
$numlinea=$_GET["numlinea"];
$codpedidotmp=$_GET["codpedidotmp"];
$consulta = "DELETE FROM pedidoslineatmp WHERE codpedido='$codpedidotmp' AND numlinea='$numlinea'";
$rs_consulta = mysql_query($consulta);
echo "<script>parent.location.href='ver_pedido.php';</script>";
?>