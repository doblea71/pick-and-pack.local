<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	
	include ("../conectar.php");
	
	$numerofactura=$_GET["numerofactura"];
	$codproveedor=$_GET["codproveedor"];

	$consulta="SELECT * FROM facturasp WHERE codproveedor='$codproveedor' AND codfactura='$numerofactura'  AND borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) { ?>

		<script language="javascript">
			alert("Esta factura ya existe en el sistema ...");
		</script>
		 
	<?php } 
?>
<html>
	<head>	</head>
	<body>	</body>
</html>
