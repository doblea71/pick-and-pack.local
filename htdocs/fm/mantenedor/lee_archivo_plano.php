<?php
	
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	
	$id_tabla=$_GET["id_tabla"];	
	$sep=$_GET["separador"];	
	if (!isset($id_tabla)) { 
		exit;
	}
	if ( $sep=="CO" ) { $separador=','; }
	if ( $sep=="PC" ) { $separador=';'; }
	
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
	
	$campos=1; $contador=0; 
	$sql_insertar_head = " INSERT INTO carga_archivo_plano ( id, ";

	while ( $contador < mysql_num_rows($rs_comprobar) ) { 
		$origen=mysql_result($rs_comprobar,$contador,"origen");		
		$tipo=mysql_result($rs_comprobar,$contador,"tipo");		

		if ( $tipo<>"J" and $origen<>"JOIN" ) {
			if ( $campos<10 ) { $nombre_campo='c00'; }
			if ( $campos>=10 and $campos<=60 ) { $nombre_campo='c0'; }
			$sql_insertar_head.=$nombre_campo.$campos.", ";
			$campos++;
		}
		$contador++;
	}	
	$sql_insertar_head = substr( $sql_insertar_head, 0, strlen($sql_insertar_head)-2 );	
	$sql_insertar_head.= " ) VALUES ( '', ";

	// ===============================	
	//      DIRECTORIOS DE TRABAJO	
	// ===============================	
	$directdatos='../copias/';
	$nombredelarchivo=$tabla.'.csv';

	if ( file_exists($directdatos.$nombredelarchivo) ) {
		
		//=====================================
		//     SE LIMPIA  LA TABLA DE TRABAJO
		//=====================================
		$sel_insertar =" TRUNCATE carga_archivo_plano ";
		$rs_insertar=mysql_query($sel_insertar);
			
		//=================================================
		//     LEE ARCHIVO Y CARGA LA TABLA DE TRABAJO
		//=================================================
		$contador=0;
		$arc = fopen($directdatos.$nombredelarchivo, "r");
		while ( $linea = fgetcsv($arc,0,$separador) ) {
				
			//=============================================
			// CARGA DATOS 
			//=============================================
			$campos=0;
			$sql_insertar=$sql_insertar_head;
			while( $campos<$numero_registros ) {
				$sql_insertar.= "'".limpia_var($linea[$campos])."'";
				$sql_insertar.= ', ';
				$campos++;
			}
			$sql_insertar = substr( $sql_insertar, 0, strlen($sql_insertar)-2 );	
			$sql_insertar.= " ) ";

			//===============================
			//   SE SALTA LA FILA DE TITULOS
			//===============================
			if ( $contador>0 ) {
				$rs_insertar=mysql_query($sql_insertar);
			}
			$contador++;
		}
		fclose($arc);

		$hoy=date("Y-m-d_H-i");
		copy ($directdatos.$nombredelarchivo, $directdatos."copia_".$hoy."_".$nombredelarchivo);
		unlink($directdatos.$nombredelarchivo); 
		
		?><script>
			alert( "Se cargo la tabla de paso correctamente ... " );
		</script><?	
		
	} else {
		?><script>
			alert("No ha enviado una archivo CSV para carga ... ");
		</script><?	
	}	
	
	function limpia_var( $columna )
	{	
		$limpiecita = str_replace('á','a',$columna);
		$limpiecita = str_replace('é','e',$limpiecita);
		$limpiecita = str_replace('í','i',$limpiecita);
		$limpiecita = str_replace('ó','o',$limpiecita);
		$limpiecita = str_replace('ú','u',$limpiecita);
		$limpiecita = str_replace('ñ','n',$limpiecita);
		$limpiecita = str_replace('Á','A',$limpiecita);
		$limpiecita = str_replace('É','E',$limpiecita);
		$limpiecita = str_replace('Í','I',$limpiecita);
		$limpiecita = str_replace('Ó','O',$limpiecita);
		$limpiecita = str_replace('Ú','U',$limpiecita);
		$limpiecita = str_replace('Ñ','N',$limpiecita);
		$limpiecita = str_replace('"','',$limpiecita);
		$limpiecita = str_replace('*','',$limpiecita);
		$limpiecita = str_replace('/','',$limpiecita);
		
		return $limpiecita;	
	}
	
?>