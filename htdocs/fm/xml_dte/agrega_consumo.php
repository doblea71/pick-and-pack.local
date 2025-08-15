<?php

	include( "../conectar.php" ); 
	include( "genera_consumo_folios.php" ); 
	
	$tipodte=39;
	$fecha_inicio=$_GET["fecha_inicio"];
	$fecha_fin=$fecha_inicio;
	
	$id_movimientos = genera_consumo_f( $fecha_inicio, $fecha_fin, $tipodte );
	
	?><script language="javascript">
		window.close();
		location.href='../../fm.php?p=48';
	</script><?
	
?> 

