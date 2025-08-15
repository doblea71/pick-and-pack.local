<?php
	include ("../conectar.php");
	
	$consulta = " SELECT * FROM carga_archivo_plano";
	$rs_tabla_final = mysql_query($consulta);
	
	$contador=0;  
	while ( $contador < mysql_num_rows($rs_tabla_final) ) { 
		
		$branch=mysql_result($rs_tabla_final,$contador,"c001");		
		$referencia=mysql_result($rs_tabla_final,$contador,"c003");		
		$stock=mysql_result($rs_tabla_final,$contador,"c004");		
		
		$consulta_existe = " SELECT * FROM reposicion WHERE branch='$branch' and referencia='$referencia' ";
		$rs_existe = mysql_query($consulta_existe);

		if ( 0 < mysql_num_rows($rs_existe) ) { 
		
			//=============================================
			// SI EL REGISTRO EXISTE LO ACTUALIZA 
			//=============================================
			$sql_updater_head = " UPDATE reposicion SET ";	
			$sql_updater_head.= " stockmaximo=$stock ";	
			$sql_updater_head.= " WHERE branch='$branch' and referencia='$referencia' ";				
			$rs_insertar = mysql_query($sql_updater_head);
			
		} else {
		
			//=============================================
			// SI EL REGISTRO NO EXISTE LO INSERTA 
			//=============================================
			$sql_insertar = " INSERT INTO reposicion ";	
			$sql_insertar.= " ( id, branch, referencia, stockmaximo ) ";
			$sql_insertar.= " VALUES ";
			$sql_insertar.= " ( '', '$branch', '$referencia', $stock ) ";				
			$rs_insertar = mysql_query($sql_insertar);
			
			
		}
		$contador++;
		
	}	

	include ("../reposicion/completa.php");
	
	//===================================
	//	   LIMPIA LA TABLA DE CARGA
	//===================================
	$consulta = " TRUNCATE carga_archivo_plano ";
	$rs_tabla = mysql_query($consulta);
		
	?><script>
		//alert( "Se cargo la tabla de reposicion correctamente...");
	</script><?			

?>
