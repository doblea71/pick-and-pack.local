<?php 
	include ("../conectar.php"); 
	
	$codpedidotmp=$_GET["codpedidotmp"];
	$codpro=$_GET["codpro"];
	$cantidad=$_GET["cantidad"];
	$precio=$_GET["precio"];
	$precio_neto=$_GET["precio_neto"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impr=$_GET["impr"];
	$descuento=0;
	$importe=$precio*$cantidad;
	$importe_neto=$precio_neto*$cantidad;

	$sel_articulos="SELECT * FROM articulos WHERE referencia='$codpro' AND borrado=0";
	$rs_articulos=mysql_query($sel_articulos);		
			
	$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
	$codarticulo=mysql_result($rs_articulos,0,"codarticulo");

	$sel_insert = " INSERT INTO pedidoslineatmp ";
	$sel_insert.= " (codpedido,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto,bodega,pre_iva,importe_iva) ";
	$sel_insert.= " VALUES ";
	$sel_insert.= " ('$codpedidotmp','','$codarticulo','$codfamilia','$cantidad','$precio_neto','$importe_neto','$descuento',$local,$precio,$importe)";
	$rs_insert=mysql_query($sel_insert);	
	
	echo "<script>parent.location.href='index.php?codpedidotmp=".$codpedidotmp."&parametro=SI&user_id=".$user_id."&local=".$local."&impr=".$impr."';</script>";
	
?>