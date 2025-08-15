<?php
	include ("../conectar.php");

	$id_tabla=$_GET["id_tabla"];	
	if (!isset($id_tabla)) { 
		exit;
	}
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda_param.= " ORDER BY id_campo ASC ";
	$rs_comprobar=mysql_query($busqueda_param);

	$numero_registros=mysql_num_rows($rs_comprobar);

	if ( 0<$numero_registros ) {
		$tabla=mysql_result($rs_comprobar,0,"tabla");		
	} else {
		exit;
	}		
	
	//==========================================================================
	//     GENERA HEADER DE INSERT
	//==========================================================================	
	$contador=0; $campos=0;
	$sql_insertar_head = " INSERT INTO ".$tabla." ( ";

	while ( $contador < mysql_num_rows($rs_comprobar) ) { 
		$origen=mysql_result($rs_comprobar,$contador,"origen");		
		$tipo=mysql_result($rs_comprobar,$contador,"tipo");		
		$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");		

		if ( $tipo<>"J" and $origen<>"JOIN" ) {
			$sql_insertar_head.=$nombre_campo.", ";
			$campos++;
		}
		$contador++;
	}	
	$sql_insertar_head = substr( $sql_insertar_head, 0, strlen($sql_insertar_head)-2 );	
	$sql_insertar_head.= " ) VALUES ( ";	
	
	//=============================================================================
	//  LA TABLA QUE SE ACTUALIZA DEBE TENER COMO PRIMERA COLUMNA "ID", DE 
	//	TAL FORMA DE PODER ACTUALIZAR EN BASE A ESTE id, SI EXISTE SE ACTUALIZA,
	//	SI NO EXISTE SE INGRESA EL REGISTRO
	//	El orden de los campos de la tabla en la tabla man_campos se debe respetar
	//=============================================================================
	
	//=============================================================================
	//     INGRESA/ACTUALIZA LOS REGISTROS A LA TABLA FINAL
	//=============================================================================		
	$consulta = " SELECT * FROM carga_archivo_plano";
	$rs_tabla_final = mysql_query($consulta);

	$contador=0;  
	if ( 0 < mysql_num_rows($rs_tabla_final) ) { 
	
		while ( $contador < mysql_num_rows($rs_tabla_final) ) { 
		
			$id_indice=mysql_result($rs_tabla_final,$contador,"c001");		
		
			$consulta_existe = " SELECT * FROM ".$tabla." WHERE id=".$id_indice;
			$rs_existe = mysql_query($consulta_existe);

			if ( 0 < mysql_num_rows($rs_existe) ) { 
			
				//=============================================
				// SI EL REGISTRO EXISTE LO ACTUALIZA 
				//=============================================
				$contupdate=0; 
				$sql_updater_head = " UPDATE ".$tabla." SET ";
				while ( $contupdate < $numero_registros ) { 
					$origen=mysql_result($rs_comprobar,$contupdate,"origen");		
					$tipo=mysql_result($rs_comprobar,$contupdate,"tipo");		
					$nombre_campo=mysql_result($rs_comprobar,$contupdate,"nombre_campo");		

					if ( $tipo<>"J" and $origen<>"JOIN" and $contupdate>0 ) {
						$numc=$contupdate+1;
						if ( $numc<10 ) { $nombre_cd='c00'; }
						if ( $numc>=10 and $numc<=60 ) { $nombre_cd='c0'; }
						$dato=mysql_result($rs_tabla_final,$contador,$nombre_cd.$numc);	
						$sql_updater_head.=$nombre_campo."='".$dato."', ";
					}
					$contupdate++;
				}	
				$sql_updater_head = substr( $sql_updater_head, 0, strlen($sql_updater_head)-2 );	
				$sql_updater_head.= "  WHERE id=".$id_indice;				
				
				$rs_insertar = mysql_query($sql_updater_head);
			
			} else {
		
				//=============================================
				// SI EL REGISTRO NO EXISTE LO INSERTA 
				//=============================================
				$i=1;
				$sql_insertar=$sql_insertar_head;
				while( $i<=$campos ) {
					if ( $i<10 ) { $nombre_campo='c00'; }
					if ( $i>=10 and $i<=60 ) { $nombre_campo='c0'; }
					$dato=mysql_result($rs_tabla_final,$contador,$nombre_campo.$i);		
					$sql_insertar.= "'".$dato."', ";
					$i++;
				}
				$sql_insertar = substr( $sql_insertar, 0, strlen($sql_insertar)-2 );	
				$sql_insertar.= " ) ";
			
				$rs_insertar = mysql_query($sql_insertar);

			}
				
			?><script>
				//alert("SQL : <? echo $sql_insertar;?>");
				//alert("SQL : <? echo $sql_updater_head;?>");
			</script><?		

			$contador++;
		}	
		
		//===================================
		//	   LIMPIA LA TABLA DE CARGA
		//===================================
		$consulta = " TRUNCATE carga_archivo_plano ";
		$rs_tabla = mysql_query($consulta);
		
		?><script>
			alert( "Se cargo la tabla <? echo $tabla;?> correctamente...");
		</script><?			
		
		//===================================
		//	   SE INVOCA EL POST PROCESO
		//===================================
		$busqueda_proceso = " SELECT * FROM man_procesos WHERE id_tabla=$id_tabla ";
		$rs_comprobar_proceso=mysql_query($busqueda_proceso);

		if ( 0 < mysql_num_rows($rs_comprobar_proceso) ) {
			include ( mysql_result($rs_comprobar_proceso,0,"script").".php" );
		}	
		
	} else {
	
		?><script>
			alert( "No hay registros en la tabla de paso para la carga...");
		</script><?		
			
	}

?>
