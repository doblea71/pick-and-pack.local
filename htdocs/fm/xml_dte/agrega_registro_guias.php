<?php

	include( "../conectar.php" ); 
	include( "genera_libro_guias.php" ); 
	
	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$periodo=$_GET["periodo"];
	$tipolibro=$_GET["tipolibro"];
	$tipoenvio=$_GET["tipoenvio"];
	
	genera_libro_g( $fechainicio, $fechafin, $periodo, $tipoenvio, $tipolibro );
	
?> 

