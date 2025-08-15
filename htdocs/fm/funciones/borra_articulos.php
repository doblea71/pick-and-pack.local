<?php
	include ("../conectar.php");		
	
	$consulta = "Truncate  articulos";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  familias";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  subfamilias";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  familia_n3";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  proveedores";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  stock_productos";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate kardex";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "INSERT INTO familias (codfamilia, nombre, borrado) VALUES 
	( 1, 'Certificación Factura Electrónica SII', '0')";
	//$rs_tabla = mysql_query($consulta);

	$consulta = "INSERT INTO subfamilias (codsubfamilia, codfamilia, nombre, borrado) VALUES
	( 1, 1, 'Productos de prueba SII', '0')";
	//$rs_tabla = mysql_query($consulta);	

	$consulta = "INSERT INTO articulos ( codarticulo, codfamilia, codsubfamilia, referencia, descripcion, impuesto, codproveedor1, codproveedor2, descripcion_corta, codubicacion, stock, stock_minimo, aviso_minimo, datos_producto, fecha_alta, codembalaje, unidades_caja, precio_ticket, modificar_ticket, observaciones, precio_compra, precio_almacen, precio_tienda, precio_pvp, precio_iva, codigobarras, imagen, borrado, codmonedaa, xllegar, fechallegada, fechacompra, precio_cataiva, precio_catalogo, subfamilia3, calculo, margen_detalle, margen_mayor, margen_embalaje, excento) VALUES
	( '1', 1, 1, 'cajon', 'Cajón AFECTO', 0.00, 31, 0, 'CAJON', 1, 1226, 1, '1', 'CAJON', '2015-08-14', 1, 1, '0', '0', 'CAJON', 3276.00, 3898.00, 3276.00, 3898.00, 3276.00, '7800000019360', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 3898.00, 3276.00, 1, 0.000, 30, 20, 15, 0),
	( '2', 1, 1, 'relleno', 'Relleno AFECTO', 0.00, 31, 0, 'RELLENOA', 1, 535, 1, '1', 'RELLENOA', '2015-08-14', 1, 1, '0', '0', 'RELLENOA', 5451.00, 6487.00, 5451.00, 6487.00, 5451.00, '7800000019377', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 6487.00, 5451.00, 1, 0.000, 30, 20, 15, 0),
	( '3', 1, 1, 'pintura', 'Pintura B&W AFECTO', 0.00, 31, 0, 'PinturaBw', 1, -37, 1, '1', 'PinturaBw', '2015-08-14', 1, 1, '0', '0', 'PINTURABW', 6495.00, 7729.00, 6495.00, 7729.00, 6495.00, '7800000019407', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 7729.00, 6495.00, 1, 0.000, 30, 20, 15, 0),
	( '4', 1, 1, 'item1', 'ITEM 1 AFECTO', 0.00, 31, 0, 'ITEM1Af', 1, -6202, 1, '1', 'ITEM1Af', '2015-08-14', 1, 1, '0', '0', 'ITEM1Af', 5564.00, 6621.00, 5564.00, 6621.00, 5564.00, '7800000019438', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 6621.00, 5564.00, 1, 0.000, 30, 20, 15, 0),
	( '5', 1, 1, 'item2', 'ITEM 2 AFECTO', 0.00, 31, 0, 'item2a', 1, -4423, 1, '1', 'ITEM2A', '2015-08-14', 1, 1, '0', '0', 'item2a', 6720.00, 7997.00, 6720.00, 7997.00, 6720.00, '7800000019445', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 7997.00, 6720.00, 1, 0.000, 30, 20, 15, 0),
	( '6', 1, 1, 'item3', 'ITEM 3 SERVICIO EXENTO', 0.00, 31, 0, 'ITEM3SE', 1, -24, 1, '1', 'ITEM3SE', '2015-08-14', 1, 1, '0', '0', 'ITEM3SE', 6827.00, 8124.00, 6827.00, 8124.00, 6827.00, '7800000019452', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 8124.00, 6827.00, 1, 0.000, 30, 20, 15, 1),
	( '7', 1, 1, 'item3a', 'ITEM 3 AFECTO', 0.00, 31, 0, 'item3a', 1, -4423, 1, '1', 'item3a', '2015-08-14', 1, 1, '0', '0', 'item3a', 6720.00, 7997.00, 6720.00, 7997.00, 6720.00, '7800000019445', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 7997.00, 6720.00, 1, 0.000, 30, 20, 15, 0),
	( '8', 1, 1, 'panuelo', 'Pañuelo AFECTO', 0.00, 31, 0, 'PANUELO', 1, 3699, 1, '1', 'PANUELO', '2015-08-14', 3, 480, '0', '0', 'PANUELO', 0.00, 1000.00, 840.00, 600.00, 504.00, 'NHBG', 'nuevaimagen.jpg', '0', 1, 0, '2015-08-14', '0000-00-00', 500.00, 420.00, 1, 0.000, 30, 20, 15, 0)";
	//$rs_tabla = mysql_query($consulta);
	
	$consulta = "INSERT INTO stock_productos ( id, codproducto, codubicacion, cantidad, referencia, descripcion, codpro, nompro ) VALUES
	(1, 1, 2, 1000, 'cajon', 'Cajón AFECTO', 1, ''),
	(2, 2, 2, 1000, 'relleno', 'Relleno AFECTO', 1, ''),
	(3, 3, 2, 1000, 'pintura', 'Pintura B&W AFECTO', 1, ''),
	(4, 4, 2, 1000, 'item1', 'ITEM 1 AFECTO', 1, ''),
	(5, 5, 2, 1000, 'item2', 'ITEM 2 AFECTO', 1, ''),
	(6, 6, 2, 1000, 'item3', 'ITEM 3 SERVICIO EXENTO', 1, ''),
	(7, 7, 2, 1000, 'item3a', 'ITEM 3 AFECTO', 1, ''),
	(8, 8, 2, 1000, 'panuelo', 'Pañuelo AFECTO', 1, '')";	
	//$rs_tabla = mysql_query($consulta);
	
	// AGREGA EL RUT A LAS DIRECCIONES
	// SE DEBE EJECUTAR DESPUES DE AGREGAR LOS ARTICULOS
	// UPDATE clientes c, direcciones d SET d.rut=c.nif WHERE c.codcliente=d.codcliente
	
?>
