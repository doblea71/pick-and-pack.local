<?php

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
	?> <script language="javascript">
		location.href="editar_usuario.php?id=<? echo $registro;?>&idtabla=<? echo $idtabla;?>&accion=modificar";
	</script> <?		
	
?> 
<html>
	<head></head>
	<body></body>
</html>
