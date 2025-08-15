<?php

	include( "../conectar.php" ); 
	include( "genera_libro_compras.php" ); 
	
	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$periodo=$_GET["periodo"];
	$tipolibro=$_GET["tipolibro"];
	$tipoenvio=$_GET["tipoenvio"];
	$rectifica=$_GET["rectifica"];
	
	$id_movimientos = genera_libro_c( $fechainicio, $fechafin, $periodo, $tipoenvio, $tipolibro, $rectifica );
	
	?><script language="javascript">
		window.close();
		location.href='../../fm.php?p=51';
	</script><?	
?> 

