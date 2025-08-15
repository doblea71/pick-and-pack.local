<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	
	include ("../conectar.php");	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript"></script>
	<body>
		<?php 
		$rut=$_GET["rut"];
		
		$consulta="SELECT * FROM clientes WHERE nif='$rut' AND borrado=0";
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) { ?>
			<script language="javascript">
				alert ("El RUT ingresado ya existe en el sistema ...");
				opener.document.getElementById("arut").focus();				
			</script>
			<?php 
		} else { ?>
			<script language="javascript">
				opener.document.getElementById("Anombre").focus();	
			</script>
		<?php } ?>
	</body>
</html>