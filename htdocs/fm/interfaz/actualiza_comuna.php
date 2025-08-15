<?php

	include( "../conectar.php" ); 

	$query_comprobar="SELECT * FROM direcciones WHERE trim(dirlocalidad)='' ";
	$rs_tabla=mysql_query($query_comprobar);
	if (mysql_num_rows($rs_tabla) > 0 ) {

		$contador=0; 
		while ($contador < mysql_num_rows($rs_tabla)) { 
		
			$coddireccion=mysql_result($rs_tabla,$contador,"coddireccion");
			$dircodprovincia=mysql_result($rs_tabla,$contador,"dircodprovincia");
			
			$agrega = " UPDATE direcciones SET dirlocalidad='$dircodprovincia' ";
			$agrega.= " WHERE coddireccion='$coddireccion' ";
			$rs_agrega=mysql_query($agrega);

			$contador++;
		}		
	}		

	
	$query_comprobar="SELECT * FROM direcciones WHERE trim(dircodprovincia)='' ";
	$rs_tabla=mysql_query($query_comprobar);
	if (mysql_num_rows($rs_tabla) > 0 ) {

		$contador=0; 
		while ($contador < mysql_num_rows($rs_tabla)) { 
		
			$coddireccion=mysql_result($rs_tabla,$contador,"coddireccion");
			$dirlocalidad=mysql_result($rs_tabla,$contador,"dirlocalidad");
			
			$agrega = " UPDATE direcciones SET dircodprovincia='$dirlocalidad' ";
			$agrega.= " WHERE coddireccion='$coddireccion' ";
			$rs_agrega=mysql_query($agrega);

			$contador++;
		}		
	}		
	
	
?>
