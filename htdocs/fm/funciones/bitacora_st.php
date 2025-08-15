<?
	function registra_bitacora( $id_orden, $observacion ) {

		$fechahoy=date("Y-m-d");
		$hora = getdate(time());
		$hora = $hora["hours"] . ":" . $hora["minutes"] . ":" . $hora["seconds"];
		
		$query_operacion = " SELECT * FROM carga_ordenes_estados WHERE id_orden=$id_orden ";
		$query_operacion.= " ORDER BY fecha DESC, hora DESC ";
		$rs_operacion=mysql_query($query_operacion);

		if ( 0<mysql_num_rows($rs_operacion) ) { 
			$id_estado = mysql_result($rs_operacion,0,"id_estado");
	
			$query_operacion = " INSERT INTO carga_ordenes_estados ";
			$query_operacion.= " ( id, id_orden, id_estado, fecha, hora, observacion ) ";
			$query_operacion.= " VALUES ";					
			$query_operacion.= " ( '', $id_orden, $id_estado, '$fechahoy', '$hora', '$observacion' )";					
			$rs_operacion=mysql_query($query_operacion);	
		}
		return true;
	}
	
?>
