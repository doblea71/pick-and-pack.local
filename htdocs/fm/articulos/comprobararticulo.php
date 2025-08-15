<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 

	$Areferencia=$_GET["Areferencia"];
	$consulta="SELECT * FROM articulos WHERE referencia='$Areferencia' AND borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {
		?>
		<script language="javascript">
			parent.document.getElementById("Areferencia").focus();
			alert("El codigo del articulo ya existe en el sistema ...");
		</script>
		<? 
	}
?> 
<html>
	<head></head>
	<body></body>
</html>
