<?php

	include ("../conectar.php");
	include ("../funciones/graba_stock.php");	
	include ("../funciones/ean13.php");		

	//==========================================================================
	//     ACTUALIZA LAS FAMILIAS
	//==========================================================================		
	
	//$consulta = " TRUNCATE articulos ";
	//$rs_tabla = mysql_query($consulta);	

	//$consulta = " TRUNCATE familias ";
	//$rs_tabla = mysql_query($consulta);
	
	//$consulta = " TRUNCATE subfamilias ";
	//$rs_tabla = mysql_query($consulta);	
	
	//$consulta = " TRUNCATE familia_n3 ";
	//$rs_tabla = mysql_query($consulta);	
	
	//$consulta = " TRUNCATE proveedores ";
	//$rs_tabla = mysql_query($consulta);	
	
	//$consulta = " TRUNCATE stock_productos ";
	//$rs_tabla = mysql_query($consulta);		
	
	//$consulta = " TRUNCATE embalajes ";
	//$rs_tabla = mysql_query($consulta);	
	
	//==========================================================================
	//     ACTUALIZA LOS EMBALJES
	//==========================================================================		
	$consulta = " SELECT DISTINCT embalaje FROM carga_articulos WHERE trim(embalaje)<>'' ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
		$embalaje=strtoupper(trim(mysql_result($rs_tabla,$contador,embalaje))); 

		$consulta = " SELECT * FROM embalajes WHERE UPPER(trim(nombre))='$embalaje' and borrado=0";
		$rs_doble = mysql_query($consulta);
		
		if ( 0 == mysql_num_rows($rs_doble)) { 
			$agrega= " INSERT INTO embalajes VALUES ('', '$embalaje', 0)";
			$rs_agrega=mysql_query($agrega);
		}	
		$contador++;
	}	
	
	//==========================================================================
	//     ACTUALIZA LAS FAMILIAS
	//==========================================================================		
	$consulta = " SELECT DISTINCT familia FROM carga_articulos WHERE trim(familia)<>'' ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
		$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 

		$consulta = " SELECT * FROM familias WHERE UPPER(trim(nombre))='$familia' and borrado=0 ";
		$rs_doble = mysql_query($consulta);
		
		if ( 0 == mysql_num_rows($rs_doble) ) { 
			$agrega= " INSERT INTO familias VALUES ('', '$familia', 0)";
			$rs_agrega=mysql_query($agrega);
		}	
		$contador++;
	}	

	//==========================================================================
	//     ACTUALIZA LAS SUB-FAMILIAS NIVEL 2
	//==========================================================================		
	$consulta = "SELECT DISTINCT familia, subfamilia1 FROM carga_articulos WHERE trim(familia)<>'' and trim(subfamilia1)<>'' ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
		$subfamilia1=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia1))); 
		$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 

		$consulta = " SELECT ";
		$consulta.= " sf.codsubfamilia, sf.codfamilia, sf.nombre, sf.borrado, ";
		$consulta.= " f.codfamilia, f.nombre ";
		$consulta.= " FROM subfamilias sf ";
		$consulta.= " LEFT JOIN familias f on f.codfamilia=sf.codfamilia";
		$consulta.= " WHERE UPPER(trim(sf.nombre))='$subfamilia1' and UPPER(trim(f.nombre))='$familia' and sf.borrado=0 ";
		$rs_doble = mysql_query($consulta);
		
		if ( 0 == mysql_num_rows($rs_doble)) { 
			$act_subf11 = " SELECT * ";
			$act_subf11.= " FROM familias";
			$act_subf11.= " WHERE upper(trim(nombre))='$familia' and borrado=0 ";
			$rs_subf11=mysql_query($act_subf11);
			$codfamilia=strtoupper(trim(mysql_result($rs_subf11,0,codfamilia))); 

			$agrega= " INSERT INTO subfamilias VALUES ('', '$codfamilia', '$subfamilia1', 0)";
			$rs_agrega_sf=mysql_query($agrega);
		}		

		$contador++;
	}	

	//==========================================================================
	//     ACTUALIZA LAS SUB-FAMILIAS NIVEL 3
	//==========================================================================		
	$consulta = " SELECT DISTINCT familia, subfamilia1, subfamilia2 FROM carga_articulos ";
	$consulta.= " WHERE ";
	$consulta.= " trim(familia)<>'' and trim(subfamilia1)<>'' and trim(subfamilia2)<>'' ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
		$subfamilia2=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia2))); 
		$subfamilia1=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia1))); 
		$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 

		$consulta = " SELECT ";
		$consulta.= " fn3.cod_familia_n3, fn3.codsubfamilia, fn3.codfamilia, fn3.nombre, fn3.borrado, ";
		$consulta.= " sf.codsubfamilia, sf.codfamilia, sf.nombre, sf.borrado, ";
		$consulta.= " f.codfamilia, f.nombre ";
		$consulta.= " FROM familia_n3 fn3 ";
		$consulta.= " LEFT JOIN familias f on f.codfamilia=fn3.codfamilia";
		$consulta.= " LEFT JOIN subfamilias sf on sf.codsubfamilia=fn3.codsubfamilia";
		$consulta.= " WHERE UPPER(trim(f.nombre))='$familia' and UPPER(trim(sf.nombre))='$subfamilia1' and UPPER(trim(fn3.nombre))='$subfamilia2' and sf.borrado=0 ";
		$rs_doble = mysql_query($consulta);
		
		if ( 0 == mysql_num_rows($rs_doble)) { 
			$act_subf12 = " SELECT * ";
			$act_subf12.= " FROM familias";
			$act_subf12.= " WHERE upper(trim(nombre))='$familia' and borrado=0 ";
			$rs_subf12=mysql_query($act_subf12);
			$codfamilia=strtoupper(trim(mysql_result($rs_subf12,0,codfamilia))); 
			
			$act_subf12 = " SELECT * ";
			$act_subf12.= " FROM subfamilias";
			$act_subf12.= " WHERE upper(trim(nombre))='$subfamilia1' and codfamilia='$codfamilia' and borrado=0 ";
			$rs_subf12=mysql_query($act_subf12);
			$codsubfamilia=strtoupper(trim(mysql_result($rs_subf12,0,codsubfamilia))); 
			
			$agrega= " INSERT INTO familia_n3 VALUES ('', '$codsubfamilia', '$codfamilia', '$subfamilia2', 0)";
			$rs_agrega_sf=mysql_query($agrega);
		}	
		$contador++;
	}	
	
	//==========================================================================
	//     ACTUALIZA PROVEEDORES
	//==========================================================================		
	$consulta = " SELECT DISTINCT prov1, rutproveedor1 FROM carga_articulos";
	$consulta.= " WHERE trim(prov1)<>''";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
		$prov1=strtoupper(trim(mysql_result($rs_tabla,$contador,prov1))); 
		$rutproveedor1=strtoupper(trim(mysql_result($rs_tabla,$contador,rutproveedor1))); 

		$act_fac= " SELECT * FROM proveedores WHERE upper(trim(nombre))='$prov1' and borrado=0 ";
		$rs_fac=mysql_query($act_fac);
		if ( 0 < mysql_num_rows($rs_fac) ) { 
			$agrega = " UPDATE proveedores ";
			$agrega.= " SET nif='$rutproveedor1' ";
			$agrega.= " WHERE upper(trim(nombre))='$prov1' and borrado=0 ";
			$rs_agrega=mysql_query($agrega);
		} else {
			$agrega= " INSERT INTO proveedores VALUES ('', '$prov1', '$rutproveedor1', '', '1', 'localidad', '', '', '', '2345432', '', 'a@a.com', 'a.com', 0, 0, 1, '', 1, '', 1, '', '' )";
			$rs_agrega=mysql_query($agrega);
		}
		$contador++;
	}		
	
	//==========================================================================
	//     ACTUALIZA STOCK, CODIGO DE BARRAS, PRECIO Y FAMILIA
	//==========================================================================		
	$consulta = " SELECT * FROM carga_articulos";
	$consulta.= " WHERE ";
	$consulta.= " trim(embalaje)<>'' AND ";
	$consulta.= " trim(familia)<>'' AND ";
	$consulta.= " trim(prov1)<>'' AND ";
	$consulta.= " trim(codprod)<>'' ";
	$rs_tabla = mysql_query($consulta);
	$fechacarga=date("Y-m-d");

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
	
		$codprod=strtoupper(trim( mysql_result($rs_tabla,$contador,codprod) )); 
		$descrip=mysql_result($rs_tabla,$contador,descrip); 
		$familia=strtoupper(trim(mysql_result($rs_tabla,$contador,familia))); 
		$subfamilia1=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia1))); 
		$subfamilia2=strtoupper(trim(mysql_result($rs_tabla,$contador,subfamilia2))); 
		
		$preciocompra=mysql_result($rs_tabla,$contador,preciocompra); 
		$fechacompra=mysql_result($rs_tabla,$contador,fechacompra); 
		$embalaje=strtoupper(trim(mysql_result($rs_tabla,$contador,embalaje))); 
		$unidadescaja=mysql_result($rs_tabla,$contador,unidadescaja); 
		
		$prov1=strtoupper(trim(mysql_result($rs_tabla,$contador,prov1))); 
		$rutproveedor1=strtoupper(trim(mysql_result($rs_tabla,$contador,rutproveedor1))); 
		$stock=mysql_result($rs_tabla,$contador,stock); 
		$stockmin=mysql_result($rs_tabla,$contador,stockmin); 
		
		$imagen=mysql_result($rs_tabla,$contador,imagen); 
		$folio=mysql_result($rs_tabla,$contador,folio); 
		
		$precio_bodega=mysql_result($rs_tabla,$contador,precio_bodega); 
		$precio_bodega_siva=($precio_bodega*1)/(1+($ivaimp/100));
		$precio_bodega_siva=number_format($precio_bodega_siva,0,"","");	
		
		$precio_tienda=mysql_result($rs_tabla,$contador,precio_tienda); 
		$precio_tienda_siva=($precio_tienda*1)/(1+($ivaimp/100));					
		$precio_tienda_siva=number_format($precio_tienda_siva,0,"","");	

		$precio_cataiva=mysql_result($rs_tabla,$contador,precio3); 
		$precio_cataiva_siva=($precio_cataiva*1)/(1+($ivaimp/100));					
		$precio_cataiva_siva=number_format($precio_cataiva_siva,0,"","");	

		$act_emb= " SELECT * FROM embalajes WHERE upper(trim(nombre))='$embalaje' and borrado=0";
		$rs_emb=mysql_query($act_emb);
		if ( 0 < mysql_num_rows($rs_emb) ) { 
			$codembalaje= mysql_result($rs_emb,0,codembalaje); 
		} else {
			$codembalaje = 1; 
		}	

		$act_fam= " SELECT * FROM familias WHERE upper(trim(nombre))='$familia' and borrado=0";
		$rs_fam=mysql_query($act_fam);
		if ( 0 < mysql_num_rows($rs_fam) ) { 
			$codfamilia= mysql_result($rs_fam,0,codfamilia); 
		} else {
			$codfamilia = 1; 
		}	

		$act_fam= " SELECT * FROM subfamilias WHERE upper(trim(nombre))='$subfamilia1' and codfamilia=$codfamilia and borrado=0";
		$rs_fam=mysql_query($act_fam);
		if ( 0 < mysql_num_rows($rs_fam) ) { 
			$codsubfamilia= mysql_result($rs_fam,0,codsubfamilia); 
		} else {
			$codsubfamilia = 1; 
		}	
		
		$act_fam= " SELECT * FROM familia_n3 WHERE upper(trim(nombre))='$subfamilia2' and codsubfamilia=$codsubfamilia and codfamilia=$codfamilia and borrado=0";
		$rs_fam=mysql_query($act_fam);
		if ( 0 < mysql_num_rows($rs_fam) ) { 
			$cod_familia_n3= mysql_result($rs_fam,0,cod_familia_n3); 
		} else {
			$cod_familia_n3 = 1; 
		}			
		
		$act_prov= " SELECT * FROM proveedores WHERE upper(trim(nombre))='$prov1' and borrado=0";
		$rs_prov=mysql_query($act_prov);
		if ( 0 < mysql_num_rows($rs_prov) ) { 
			$codproveedor= mysql_result($rs_prov,0,codproveedor); 
		} else {
			$codproveedor = 1; 
		}			
				
		//==========================================================================
		//     ACTUALIZA EL ARTICULO O LO INGRESA SI ES NUEVO
		//==========================================================================		
		$act_fac= " SELECT * FROM articulos WHERE upper(trim(referencia))='$codprod' and borrado=0";
		$rs_fac=mysql_query($act_fac);
		$cantrega=mysql_num_rows($rs_fac);
		if ($cantrega==0) { 
			$agrega = " INSERT INTO articulos ";
			$agrega.= " VALUES ('', $codfamilia, $codsubfamilia, '$codprod', '$descrip', 0, '$codproveedor', '0', ";
			$agrega.= " '$codprod', 1, '$stock', '$stockmin', 1, '$codprod', '$fechacarga', $codembalaje, $unidadescaja, ";
			$agrega.= " 0, 0, '$codprod',  $preciocompra, '$precio_tienda', '$precio_tienda_siva', '$precio_bodega', '$precio_bodega_siva', '', '$imagen', 0, 7,"; 
			$agrega.= " '$xllegar', '$fechacarga', '$fechacompra', '$precio_cataiva', '$precio_cataiva_siva', $cod_familia_n3 )";
			$rs_agrega=mysql_query($agrega);
			$codarticulo=mysql_insert_id();			
			
		} else {
			$codarticulo= mysql_result($rs_fac,0,codarticulo); 
			$agrega = " UPDATE articulos ";
			$agrega.= " SET ";
			$agrega.= " codfamilia=$codfamilia, ";
			$agrega.= " codsubfamilia=$codsubfamilia, ";
			$agrega.= " subfamilia3=$cod_familia_n3, ";
			$agrega.= " stock=$stock, ";
			$agrega.= " stock_minimo=$stockmin, ";
			$agrega.= " precio_almacen=$precio_tienda, ";
			$agrega.= " precio_tienda=$precio_tienda_siva, ";
			$agrega.= " precio_pvp=$precio_bodega, ";
			$agrega.= " precio_iva=$precio_bodega_siva, ";
			$agrega.= " precio_catalogo=$precio_cataiva_siva, ";
			$agrega.= " precio_cataiva=$precio_cataiva, ";
			$agrega.= " fechacompra='$fechacompra', ";
			$agrega.= " precio_compra=$preciocompra, ";
			$agrega.= " codembalaje=$codembalaje, ";
			$agrega.= " unidades_caja=$unidadescaja, ";
			$agrega.= " imagen='$imagen', ";
			$agrega.= " codproveedor1=$codproveedor ";
			$agrega.= " WHERE upper(trim(referencia))='$codprod' and borrado=0 ";
			$rs_agrega=mysql_query($agrega);
		}

		//======================================
		//     ACTUALIZA EL CODIGO DE BARRAS
		//======================================		
		$codigobarras=genera_ean13($codarticulo);			
		$agrega = " UPDATE articulos SET codigobarras='$codigobarras' ";
		$agrega.= " WHERE codarticulo=$codarticulo and borrado=0 ";
		$rs_agrega=mysql_query($agrega);
		
		//===========================================================
		//     ACTUALIZA EL STOCK EN LA BODEGA CENTRAL=2
		//     BORRA STOCK EN PRODUCTOS DEFECTUOSOS =1
		//     SI NO EXISTE EL ARTICULO, LA FUNCION  LO AGREGA
		//===========================================================		
		cambia_stock($codarticulo, 2, 'CAMBIA', $stock );
		cambia_stock($codarticulo, 1, 'CAMBIA', 0 );

		$contador++;
	}	
	
	//==============================
	//	   BORRA TABLA DE CARGA
	//==============================
	$consulta = " TRUNCATE carga_articulos ";
	$rs_tabla = mysql_query($consulta);

?>
