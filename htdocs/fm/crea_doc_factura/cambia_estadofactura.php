<?php
	include ("../conectar.php");
	
	$estado=$_GET["estado"];
	$codfactura=$_GET["codfactura"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$act_fac = "UPDATE facturas ";
	$act_fac.= "SET estado=$estado ";
	$act_fac.= "WHERE codfactura=$codfactura";
	$rs_fac=mysql_query($act_fac);	
	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript"></script>
	<body>
		<script language="javascript">
			alert( "El estado de la factura fue cambiado correctamente..." ); 				
		</script>
	</body>
</html>