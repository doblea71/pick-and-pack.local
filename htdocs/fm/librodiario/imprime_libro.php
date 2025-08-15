<?php 
	include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];	

	?> <script language="javascript">
		window.open("../fpdf/imprime_libro.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&nombre="+nombre );
	</script> <?	
					

?>
<html>
	<head></head>
	<body></body>
</html>
