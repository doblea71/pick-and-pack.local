<?
	include ("../conectar.php"); 

	$documento=$_POST["documento"];

	$cantidad=$_POST["cantidad"];
	$descripcion=$_POST["descripcion"];
	$codigo=$_POST["codigo"];
	$precio=$_POST["precio"];
	$dcto=$_POST["dcto"];
	$total=$_POST["total"];
	$fecha=$_POST["fecha"];
	$margeni=$_POST["margeni"];
	$margend=$_POST["margend"];
	$lineas_detalle=$_POST["lineas_detalle"];
	$indice_filas=$_POST["indice_filas"];
	$con_descuento=$_POST["con_descuento"];
	$alin_fecha=$_POST["alin_fecha"];
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$cantidad ";
	$query.= " WHERE doc='$documento' AND campo='montodctotali'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$descripcion ";
	$query.= " WHERE doc='$documento' AND campo='totalsinivai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$codigo ";
	$query.= " WHERE doc='$documento' AND campo='descuentototali'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$precio ";
	$query.= " WHERE doc='$documento' AND campo='valornetoi'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$dcto ";
	$query.= " WHERE doc='$documento' AND campo='dirempresai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$total ";
	$query.= " WHERE doc='$documento' AND campo='diarecepcioni'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$fecha ";
	$query.= " WHERE doc='$documento' AND campo='mesrecepcioni'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$margeni ";
	$query.= " WHERE doc='$documento' AND campo='anorecepcioni'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$margend ";
	$query.= " WHERE doc='$documento' AND campo='etiquetaivai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$lineas_detalle ";
	$query.= " WHERE doc='$documento' AND campo='valorivai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$indice_filas ";
	$query.= " WHERE doc='$documento' AND campo='imponiblei'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$con_descuento ";
	$query.= " WHERE doc='$documento' AND campo='totalfacturai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$alin_fecha ";
	$query.= " WHERE doc='$documento' AND campo='mpalabras1i'";
	$rs_query=mysql_query($query);	
	
	?><script>
		location.href="index.php?documento=<? echo $documento; ?>";
	</script><?

?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
