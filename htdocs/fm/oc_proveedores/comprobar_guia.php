<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	
	include ("../conectar.php");
	
	$numeroguia=$_GET["numeroguia"];
	$codproveedor=$_GET["codproveedor"];

	$consulta="SELECT * FROM albaranesp WHERE codproveedor='$codproveedor' AND codalbaran='$numeroguia'  AND borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) { ?>

		<script language="javascript">
			alert("Esta guia ya existe en el sistema ...");
		</script>
		 
	<?php } 
?>
<html>
	<head>	</head>
	<body>	</body>
</html>
