<?php
	include ("../conectar.php");
	
	function filtroinicial( $usuario, $tabla, $localu, $nombretabla ) 
	{
		// Esta funcion es para la tabla de facturas para el libro diario
		// para filtrar los registros que son boletas, se requieren solo las facturas
		?><script>
			//alert ("<? echo $usuario.'-'.$tabla.'-'.$localu.'-'.$nombretabla ?>");
		</script><?
		
		return " AND $nombretabla.boleta=0 ";
	}	
	
	function trae_stock( $id_entrada ) 
	{
		$consultas =" SELECT sum(cantidad) as total FROM stock_productos ";
		$consultas.=" WHERE stock_productos.codproducto='$id_entrada' AND codubicacion>0 ";
		$consultas.=" GROUP BY codproducto ";
		$rs_tablas=mysql_query($consultas);				
		if ( 0 < mysql_num_rows($rs_tablas) ) { 
			$stockp=mysql_result($rs_tablas,0,"total"); 
		} else { 
			$stockp=0; 
		}		
		return $stockp;		
	}	

	function formato_tpo( $id_entrada ) 
	{
		$busqueda = " SELECT * ";
		$busqueda.= " FROM st_rep_poroperario ";
		$busqueda.= " WHERE id=$id_entrada ";
		$rs_comprobar=mysql_query($busqueda);	
		if ( 0 < mysql_num_rows($rs_comprobar) ) { 
			$horas=mysql_result($rs_comprobar,0,"horas"); 
			
			while ( strlen($horas)<6 ) {
				$horas='0'.$horas;
			}
			$horas=substr($horas,0,2).":".substr($horas,2,2).":".substr($horas,4,2);
		} else { 
			$horas='00:00:00'; 
		}	
		return $horas;
	}	
	
	function saca_stock( $id_entrada ) 
	{
		$consultas =" SELECT cantidad";
		$consultas.=" FROM stock_productos";
		$consultas.=" WHERE stock_productos.codubicacion=2 AND stock_productos.codproducto=$id_entrada ";
		$rs_tablas=mysql_query($consultas);				
		if ( 0 < mysql_num_rows($rs_tablas) ) { 
			$stockp=mysql_result($rs_tablas,0,"cantidad"); 
		} else { 
			$stockp=0; 
		}		
		return $stockp;
	}	
	
	function saca_ordenes( $id_entrada ) 
	{
		$consulta2 = "Select * from carga_ordenes where id_guia=$id_entrada order by id_orden DESC";
		$resultado2 = mysql_query($consulta2);

		$ordenes=""; $contador=0;
		while ( $contador < mysql_num_rows($resultado2) )
		{
			$ordenes=$ordenes.mysql_result($resultado2,$contador,"id_orden")."~";
			$contador++;
		}
		
		return $ordenes;
	}	
	
	function saca_ordenes_cajas( $id_entrada ) 
	{
		$consulta2 = "Select * from carga_ordenes where id_caja=$id_entrada order by id_orden DESC";
		$resultado2 = mysql_query($consulta2);

		$ordenes=""; $contador=0; $cuenta_cuantos=0;
		while ( $contador < mysql_num_rows($resultado2) )
		{
			$ordenes=$ordenes.mysql_result($resultado2,$contador,"id_orden")."~";
			
			if ( $cuenta_cuantos==8 ) {
				$ordenes=$ordenes.' '; $cuenta_cuantos=0;
			} 
			
			$contador++;
			$cuenta_cuantos++;
		}
		
		return $ordenes;
	}
	
	function muestra_local( $id_entrada ) 
	{
		$busqueda = " SELECT * ";
		$busqueda.= " FROM st_guias_despacho ";
		$busqueda.= " WHERE id_guia=$id_entrada ";
		$rs_comprobar=mysql_query($busqueda);
		
		$fecha=mysql_result($rs_comprobar,0,"fecha");		
		$numeroguia=mysql_result($rs_comprobar,0,"numeroguia");		
		$id_tipo=mysql_result($rs_comprobar,0,"id_tipo");
		$tipo_cliente=mysql_result($rs_comprobar,0,"tipo_cliente");		
		if ( $tipo_cliente==1 ) {
			$localsaxoline=mysql_result($rs_comprobar,0,"id_local");

			$busqueda = " SELECT * ";
			$busqueda.= " FROM carga_locales ";
			$busqueda.= " WHERE id_local=$localsaxoline ";
			$rs_comprobar=mysql_query($busqueda);
			$nombre_local=mysql_result($rs_comprobar,0,"nombre_local");
		}
		if ( $tipo_cliente==2 ) {
			$cliente=mysql_result($rs_comprobar,0,"id_cliente");		
			$localcliente=mysql_result($rs_comprobar,0,"id_local");		
			
			$busqueda = " SELECT * ";
			$busqueda.= " FROM carga_clientes_det_local ";
			$busqueda.= " WHERE id=$localcliente ";
			$rs_comprobar=mysql_query($busqueda);
			$nombre_local=mysql_result($rs_comprobar,0,"nombre");			
		}
	
		return $nombre_local;
	}	
?>
