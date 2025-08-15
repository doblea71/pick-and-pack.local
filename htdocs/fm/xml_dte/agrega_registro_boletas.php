<?php

	include( "../conectar.php" ); 
	include( "genera_libro_boletas.php" ); 
	
	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$periodo=$_GET["periodo"];
	$tipolibro=$_GET["tipolibro"];
	$tipoenvio=$_GET["tipoenvio"];
	
	$id_movimientos = genera_libro_bo( $fechainicio, $fechafin, $periodo, $tipoenvio, $tipolibro );
	
	?><script language="javascript">
		window.close();
		location.href='../../fm.php?p=54';
	</script><?
	
?> 

