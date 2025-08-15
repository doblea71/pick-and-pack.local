<?
	include ("../conectar.php"); 

	$codigopedido=$_GET["codigopedido"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impr=$_GET["impr"];
	
	$fechahoy=date("Y-m-d");
	
	$sel_alb="SELECT * FROM pedidos WHERE codpedido=$codigopedido and borrado=0 ";
	$rs_alb=mysql_query($sel_alb);

	if ( 0 < mysql_num_rows($rs_alb) ) {	
	
		$codcliente=mysql_result($rs_alb,0,"codcliente");
		$coddireccion=mysql_result($rs_alb,0,"coddir");
		$codvendedor=mysql_result($rs_alb,0,"codvendedor");
		$transportec=mysql_result($rs_alb,0,"codtransportef");
		$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
		$observacion=mysql_result($rs_alb,0,"observacion");		
		$fecha=mysql_result($rs_alb,0,"fecha");		
		$numfacturaimpresa=mysql_result($rs_alb,0,"numfacturaimpresa");		
		
		$sel_cliente="SELECT nombre, nif, codcategoria FROM clientes WHERE codcliente='$codcliente' and borrado=0";
		$rs_cliente=mysql_query($sel_cliente);
		$nombre=mysql_result($rs_cliente,0,"nombre");
		$arut=mysql_result($rs_cliente,0,"nif");
		$codcategoria=mysql_result($rs_cliente,0,"codcategoria");	
				
		$sel_albaran="INSERT INTO pedidostmp (codpedido,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
		$rs_albaran=mysql_query($sel_albaran);
		$codfacturatmp=mysql_insert_id($conexion);
		
		$sel_clie2 = " UPDATE pedidostmp ";
		$sel_clie2.= " SET observacion='$codcliente'";
		$sel_clie2.= " Where codpedido='$codfacturatmp'";
		$rs_cli2=mysql_query($sel_clie2);			

		$sel_lineas="SELECT * FROM pedidolinea WHERE codpedido='$codigopedido' ORDER BY numlinea ASC";
		$rs_lineas=mysql_query($sel_lineas);
		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
			$precio=mysql_result($rs_lineas,$contador,"precio");
			$pre_iva=mysql_result($rs_lineas,$contador,"pre_iva");
			$importe=mysql_result($rs_lineas,$contador,"importe");
			$importe_iva=mysql_result($rs_lineas,$contador,"importe_iva");
			$baseimponible=$baseimponible+$importe;
			$dcto=mysql_result($rs_lineas,$contador,"dcto");
			$bodega=mysql_result($rs_lineas,$contador,"bodega");
			$sel_tmp = " INSERT INTO pedidoslineatmp (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto,bodega,pre_iva,importe_iva) ";
			$sel_tmp.= " VALUES ('$codfacturatmp','','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto',$bodega, $pre_iva, $importe_iva)";
			$rs_tmp=mysql_query($sel_tmp);
			$contador++;
		}
		?><script>
			location.href="verpedido.php?codpedidotmp=<? echo $codfacturatmp; ?>&user_id=<? echo $user_id; ?>&local=<? echo $local; ?>&impr=<? echo $impr; ?>";
		</script><?				
	} else {
		?><script>
			alert("Pedido: <? echo $codigopedido ?> no existe ...");
			location.href="index.php?parametro=NO&user_id=<? echo $user_id; ?>&local=<? echo $local; ?>&impr=<? echo $impr; ?>";
		</script><?	
	}
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
