<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?> 
<html>
	<head>
	</head>
	<? include ("../conectar.php"); ?>
	<body>
		<?	$codfactura=$_GET["codfactura"];
			$cadena_busqueda=$_GET["cadena_busqueda"];		
			$sel_alb="UPDATE nc_facturas SET estado=3 WHERE codfactura='$codfactura'";	
			$rs_tabla = mysql_query($sel_alb);
		?>
		<script language="javascript">
			alert ("La factura fue anulada exitosamente...");
		</script>
	</body>
</html>
