<?php
	header('Content-type: text/html; charset=utf-8');
	
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	
	$nombre_archivo=$_GET["nombre_archivo"];
	
	// ===============================	
	//      DIRECTORIOS DE TRABAJO	
	// ===============================	
	$directdatos='../xml_dte/libros/';
	$nombredelarchivo='';
	$nombredelarchivo=$nombre_archivo;

	if ( file_exists($directdatos.$nombredelarchivo) and $nombredelarchivo<>'' )  {
		
		//=================================================
		//     LEE ARCHIVO Y CARGA LA TABLA DE TRABAJO
		//=================================================
		$fp = fopen( $directdatos.$nombredelarchivo, "r" );
		$sentencia_sql = fread( $fp, filesize( $directdatos.$nombredelarchivo ) );
		fclose($fp);
		
		$cada_sql = explode( "##", $sentencia_sql);

		//=================================================
		//  SE INSERTAN LOS REGISTROS EN TABLA TEMPORAL
		//=================================================
		$rs_limpia_tmp=mysql_query("DELETE FROM librodiario_tmp");
		if ( $cada_sql[0]<>'' ) { 
			$query_libro = "INSERT INTO librodiario_tmp ".$cada_sql[0];
			$rs_tabla = mysql_query($query_libro);		
			//echo $query_libro. "<BR><BR>";
		}
		//=================================================
		//  SE VALIDAN REGISTROS DUPLICADOS
		//=================================================
		//$consulta_sql = " SELECT ld.id as id1, ldt.id as id2 FROM librodiario_tmp ldt ";
		//$consulta_sql.= " LEFT JOIN librodiario ld ON ld.tipodocumento = ldt.tipodocumento ";
		//$consulta_sql.= " AND ld.total = ldt.total ";
		//$consulta_sql.= " AND ld.numdoc = ldt.numdoc ";
		//$consulta_sql.= " AND ld.tipo = ldt.tipo ";
		//$consulta_sql.= " AND ld.rutdoc = ldt.rutdoc ";
		//$consulta_sql.= " AND ld.fecha = ldt.fecha ";

		// CONSULTA VENTAS DE SEPTIEMBRE EN LIBRO DIARIO
		//SELECT *
		//FROM `librodiario`
		//WHERE fecha >= '2016-09-01'
		//and fecha <= '2016-09-30'
		//and tipo = 'V'		
		//and tipodocumento <> 350
		//order by numdoc asc

		/*	
		//==========================================================
		//   QUERY DETECTA LOS REPETIDOS
		//==========================================================
		
		SELECT ldt.numdoc AS numdoc, ld.numdoc AS numdocimpreso 
		FROM librodiario ld, librodiario_tmp ldt 
		WHERE ld.numdoc = ldt.numdoc  
		AND ld.total = ldt.total 
		AND ld.numdoc = ldt.numdoc 
		AND ld.tipo = ldt.tipo 
		AND ld.rutdoc = ldt.rutdoc 
		AND ld.fecha = ldt.fecha 
		*/
		
		$consulta_sql = " SELECT ldt.numdoc AS numdoc, ld.numdoc AS numdocimpreso ";
		$consulta_sql.= " FROM librodiario ld, librodiario_tmp ldt ";
		$consulta_sql.= " WHERE ld.numdoc = ldt.numdoc  ";
		$consulta_sql.= " AND ld.total = ldt.total ";
		$consulta_sql.= " AND ld.numdoc = ldt.numdoc ";
		$consulta_sql.= " AND ld.tipo = ldt.tipo ";
		$consulta_sql.= " AND ld.rutdoc = ldt.rutdoc ";
		$consulta_sql.= " AND ld.fecha = ldt.fecha ";
		$rs_consulta=mysql_query( $consulta_sql );
		if ( 0 < mysql_num_rows($rs_consulta) ) {
			echo "Repetidos en ambas sucursales:<BR>";
			$contador=0;
			while ( $contador < mysql_num_rows($rs_consulta) ) {
				echo mysql_result($rs_consulta,$contador,"numdoc")."<BR>";
				$contador=$contador+1;
			}
			echo "<BR><BR><BR>";
			echo $query_libro. "<BR><BR>";
			?><script>
				alert( "Este archivo de sucursal ya fue cargado anteriormente.\n\n No se puede cargar dos veces un libro de sucursal...");
				window.close();
			</script><?		
		} else {		
			echo $query_libro. "<BR><BR>";
			//=================================================
			//  PRIMERO SE INSERTA EL REGISTRO EN LA TABLA
			//  DE ENVIOS PARA OBTENER EL ID
			//=================================================
			if ( $cada_sql[1]<>'' ) { 
				$rs_tabla = mysql_query($cada_sql[1]);		
				echo $cada_sql[1]. "<BR><BR>";
			}
			$caracteres=$cada_sql[1];
			$pos = strpos( $caracteres, 'sii_envio_ventas' );
			if ( $pos>0 ) { 
				$query_envio = " SELECT MAX(id) as maximoid FROM sii_envio_ventas "; 
			} else {
				$query_envio = " SELECT MAX(id) as maximoid FROM sii_envio_compras "; 
			}		
			
			$rs_lineas=mysql_query( $query_envio );
			if ( 0 < mysql_num_rows($rs_lineas)) {
				$id_final=mysql_result($rs_lineas,0,"maximoid");
			}
			//=================================================
			//  SE ACTUALIZA NUMERO DE LIBRO EN REGISTROS
			//=================================================		
			$rs_lineas=mysql_query(" UPDATE librodiario_tmp SET id_libro=$id_final" );
			
			//=================================================
			//  SE AGREGAN REGISTROS A TABLA DE LIBRO DIARIO
			//=================================================		
			$consulta_sql = " insert into librodiario";
			$consulta_sql.= " select '', fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, CodIVANoRec, MntIVANoRec, CodImp, TasaImp, MntImp, TotOpIVAUsoComun, TotIVAUsoComun, FctProp, TotCredIVAUsoComun, total, ivafueraplazo, local, numdoc, tipo, enviada, rutdoc, rznsoc, codfactmp, '0', id_libro ";
			$consulta_sql.= " from librodiario_tmp ";
			$rs_lineas=mysql_query( $consulta_sql );
		}	
	} else {
		?><script>
			alert( "Seleccione el archivo del libro para carga ... ");
			window.close();
		</script><?	
	}	
	
?>