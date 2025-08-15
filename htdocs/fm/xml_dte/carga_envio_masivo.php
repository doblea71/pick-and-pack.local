<?php

	include( "../conectar.php" ); 

	$query_operacion = " TRUNCATE TABLE sii_envio ";
	$rs_operacion=mysql_query($query_operacion);

	$contador=0;
	$maxenvio=20;
	$consulta = "SELECT * FROM facturas WHERE tipodte=33 and estado=5 and borrado=0 ";
	$res_envio = mysql_query($consulta);
	
	while ( $contador < mysql_num_rows($res_envio) AND $contador<$maxenvio) {
		
		$tipodte=mysql_result($res_envio,$contador,"tipodte");
		$folio=mysql_result($res_envio,$contador,"numfacturaimpresa");
	
		$query_operacion = " INSERT INTO sii_envio ";
		$query_operacion.= " ( id,  tipodte,  folio,  contador, setdte )";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '', $tipodte, $folio, 1,      1 )";					
		$rs_operacion=mysql_query($query_operacion);
		
		$contador=$contador+1;

	}
	
?>



