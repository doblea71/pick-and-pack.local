<?
	include ("../conectar.php");

	$proveedor=$_POST["AcboProveedores"];
	$monto=$_POST["Aporcentaje_art"];
	$familia=$_POST["cbofamilia"];
	$aumento=$_POST["GrupoOpciones1"];

	if ($aumento==0) {
		$monto = 1 + number_format($monto/100,2,".",",");
	} else {
		$monto = 1 - number_format($monto/100,2,".",",");
	}
	
	// SE ACTUALIZAN LOS DATOS
	$busqueda =" UPDATE articulos SET ";
	$busqueda.=" precio_tienda=(precio_tienda*'$monto') ";
	if ($familia>0) {
		$busqueda.=" WHERE codproveedor1='$proveedor' AND codfamilia='$familia'";
	} else {
		$busqueda.=" WHERE codproveedor1='$proveedor'";
	}
	$rs_guias=mysql_query($busqueda);

	if ( $rs_guias ) {
		?><script>
			alert ("Los precios han sido corregidos en forma exitosa ...");
		</script><?				
	}
?>
<html>
	<head>
	</head>
	<body>
	</body>
</html>
