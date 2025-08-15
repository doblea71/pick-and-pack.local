<?php 
	include ("../conectar.php");

	$referencia=$_GET["referencia"];
	$codpedidotmp=$_GET["codpedidotmp"];
	$cantidad=$_GET["cantidad"];	
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$sel_articulos="SELECT * FROM articulos WHERE referencia='$referencia'";
	$rs_articulos=mysql_query($sel_articulos);		
			
	if ( 0 < mysql_num_rows($rs_articulos)) {			
		$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
		$codarticulo=mysql_result($rs_articulos,0,"codarticulo");
		$precio=mysql_result($rs_articulos,0,"precio_pvp");
		
		$importe=$cantidad*$precio;
		$descuento=0;
		$sel_insert="INSERT INTO pedidoslineatmp (codpedido,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES ('$codpedidotmp','','$codarticulo','$codfamilia','$cantidad','$precio','$importe','$descuento')";
		$rs_insert=mysql_query($sel_insert);	
		?><script>
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		</script><?			
	}
?>
<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
	</head>
	<body></body>	
</html>	
