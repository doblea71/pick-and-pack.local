<?
	//==========================================================================================
	//       ACTUALIZA EL STOCK
	// =========================================================================================

	function cambia_stock( $codprod, $codubi, $operacion, $cantidad )
	{	
		$query_stock1 = " SELECT * FROM articulos WHERE codarticulo=$codprod AND borrado=0 ";
		$rs_query_stock=mysql_query($query_stock1);
		if ( mysql_num_rows($rs_query_stock) > 0 ) {
			$referencia=mysql_result($rs_query_stock,0,"referencia");
			$descripcion=mysql_result($rs_query_stock,0,"descripcion");
			$codproveedor1=mysql_result($rs_query_stock,0,"codproveedor1");
		} else {
			$referencia="";
			$descripcion="";
			$codproveedor1=1;
		}

		$query_stock1 = " SELECT * FROM proveedores WHERE codproveedor=$codproveedor1 AND borrado=0 ";
		$rs_query_stock=mysql_query($query_stock1);
		if ( mysql_num_rows($rs_query_stock) > 0 ) {
			$codproveedor=mysql_result($rs_query_stock,0,"codproveedor");
			$nombre=mysql_result($rs_query_stock,0,"nombre");
		} else {
			$codproveedor=1;
			$nombre="";
		}
		
		$query_stock1 =" SELECT * FROM stock_productos ";
		$query_stock1.=" WHERE codproducto='$codprod' AND codubicacion='$codubi'";
		$rs_query_stock=mysql_query($query_stock1);
		if (mysql_num_rows($rs_query_stock) > 0 ) {
			$query_cambia =" UPDATE stock_productos SET ";
			if ($operacion=='SUMA') { $query_cambia.=" cantidad=(cantidad+'$cantidad') "; }
			if ($operacion=='RESTA') { $query_cambia.=" cantidad=(cantidad-'$cantidad') "; }
			if ($operacion=='CAMBIA') { $query_cambia.=" cantidad='$cantidad' "; }
			$query_cambia.=" ,referencia='$referencia', descripcion='$descripcion', codpro=$codproveedor, nompro='$nombre' ";
			$query_cambia.=" WHERE codproducto='$codprod' AND codubicacion='$codubi'";
		} else {
			$query_cambia =" INSERT INTO stock_productos ";
			$query_cambia.=" ( codproducto, codubicacion, cantidad, referencia, descripcion, codpro, nompro ) ";
			$query_cambia.=" VALUES ";
			$query_cambia.=" ('$codprod', '$codubi', '$cantidad', '$referencia', '$descripcion', $codproveedor, '$nombre' )";
		}
		$rs_query=mysql_query($query_cambia);	
		return $rs_query;	
	}
?>
