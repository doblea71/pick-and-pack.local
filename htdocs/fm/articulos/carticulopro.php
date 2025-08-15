<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 

	$adescripcion_corta=$_GET["adescripcion_corta"];
	$consulta="SELECT * FROM articulos WHERE descripcion_corta='$adescripcion_corta' AND borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {
		?>
		<script language="javascript">
			parent.document.getElementById("adescripcion_corta").focus();
			alert("El codigo del proveedor del articulo ya existe en el sistema ...");
		</script>
		<? 
	}
?> 
<html>
	<head></head>
	<body></body>
</html>
