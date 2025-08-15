<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 

	$codigobarras=$_GET["codigobarras"];
	$consulta="SELECT * FROM articulos WHERE codigobarras='$codigobarras' AND borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {
		?>
		<script language="javascript">
			parent.document.getElementById("codigobarras").focus();
			alert("El codigo de barra ya existe en el sistema ...");
		</script>
		<? 
	}
?> 
<html>
	<head></head>
	<body></body>
</html>
