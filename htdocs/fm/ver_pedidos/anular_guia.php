<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?> 
<html>
	<head>
	</head>
	<? include ("../conectar.php"); ?>
	<body>
		<?	$codalbaran=$_GET["codfactura"];
			$cadena_busqueda=$_GET["cadena_busqueda"];		
			$sel_alb="UPDATE albaranes SET estado=3 WHERE codalbaran='$codalbaran'";	
			$rs_tabla = mysql_query($sel_alb);
		?>
		<script language="javascript">
			alert ("La Guia fue anulada exitosamente...");
		</script>
	</body>
</html>
