<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	
	$formatopdf=$_GET["formatopdf"];
	
	$sel_act = "UPDATE parametros_fm SET valor=$formatopdf WHERE tipo='FACTURA' AND nombre='formato_factura' ";			
	$rs_act=mysql_query($sel_act);

?>
<html>
	<head>
	</head>
	<body>
	</body>
</html>
