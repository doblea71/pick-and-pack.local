<?php
	include ("../conectar.php");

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
	//     ACTUALIZA EL PAIS
	//==========================================================================		
	$consulta = " SELECT DISTINCT pais FROM carga_clientes WHERE trim(pais)<>'' ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
		$pais=strtoupper(trim(mysql_result($rs_tabla,$contador,pais))); 

		$consulta = " SELECT * FROM paises WHERE UPPER(trim(nombrepais))='$pais' and borrado=0";
		$rs_doble = mysql_query($consulta);
		
		if ( 0 == mysql_num_rows($rs_doble)) { 
			$agrega= " INSERT INTO paises VALUES ('', '$pais', 0)";
			$rs_agrega=mysql_query($agrega);
		}	
		$contador++;
	}	
	
	//==========================================================================
	//     ACTUALIZA LA CATEGORIA
	//==========================================================================		
	$consulta = " SELECT DISTINCT categoria FROM carga_clientes WHERE trim(categoria)<>'' ";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
		$categoria=strtoupper(trim(mysql_result($rs_tabla,$contador,categoria))); 

		$consulta = " SELECT * FROM categorias WHERE UPPER(trim(nombrecategoria))='$categoria' and borrado=0 ";
		$rs_doble = mysql_query($consulta);
		
		if ( 0 == mysql_num_rows($rs_doble)) { 
			$agrega= " INSERT INTO categorias VALUES ('', '$categoria', 0)";
			$rs_agrega=mysql_query($agrega);
		}	
		$contador++;
	}	
	
	//==========================================================================
	//     ACTUALIZA STOCK, CODIGO DE BARRAS, PRECIO Y FAMILIA
	//==========================================================================		
	$consulta = " SELECT * FROM carga_clientes";
	$rs_tabla = mysql_query($consulta);

	$contador=0; 
	while ($contador < mysql_num_rows($rs_tabla)) { 
	
		$cod_cliente=strtoupper(trim( mysql_result($rs_tabla,$contador,cod_cliente) ));
		$cod_direccion=strtoupper(trim( mysql_result($rs_tabla,$contador,cod_direccion) ));
		$cliente=strtoupper(trim( mysql_result($rs_tabla,$contador,cliente) ));
		$rut=strtoupper(trim( mysql_result($rs_tabla,$contador,rut) ));
		$categoria=strtoupper(trim( mysql_result($rs_tabla,$contador,categoria) ));
		$pais=strtoupper(trim( mysql_result($rs_tabla,$contador,pais) ));
		$telefono=strtoupper(trim( mysql_result($rs_tabla,$contador,telefono) ));
		$contacto=strtoupper(trim( mysql_result($rs_tabla,$contador,contacto) ));
		$dcto=strtoupper(trim( mysql_result($rs_tabla,$contador,dcto) ));
		$tarifa=strtoupper(trim( mysql_result($rs_tabla,$contador,tarifa) ));
		$direccion=strtoupper(trim( mysql_result($rs_tabla,$contador,direccion) ));
		$celular=strtoupper(trim( mysql_result($rs_tabla,$contador,celular) ));
		$correo=strtoupper(trim( mysql_result($rs_tabla,$contador,correo) ));
		$web=strtoupper(trim( mysql_result($rs_tabla,$contador,web) ));
		$giro=strtoupper(trim( mysql_result($rs_tabla,$contador,giro) ));
		$ciudad=strtoupper(trim( mysql_result($rs_tabla,$contador,ciudad) ));
		$comuna=strtoupper(trim( mysql_result($rs_tabla,$contador,comuna) ));
	
		$act_emb= "  SELECT * FROM paises WHERE UPPER(trim(nombrepais))='$pais' and borrado=0 ";
		$rs_emb=mysql_query($act_emb);
		if ( 0 < mysql_num_rows($rs_emb) ) { 
			$codpais = mysql_result($rs_emb,0,codpais); 
		} else {
			$codpais = 1; 
		}	

		$act_fam= " SELECT * FROM categorias WHERE UPPER(trim(nombrecategoria))='$categoria' and borrado=0 ";
		$rs_fam=mysql_query($act_fam);
		if ( 0 < mysql_num_rows($rs_fam) ) { 
			$codcategoria = mysql_result($rs_fam,0,codcategoria); 
		} else {
			$codcategoria = 1; 
		}	
		
		$cuentabancaria='Cta';
		$codpostal='123';
		$codvendedor=1;
		$codtransporte=1;
		$notas='Prueba Notas';
				
		//==========================================================================
		//     ACTUALIZA EL CLIENTE O LO INGRESA SI ES NUEVO
		//==========================================================================		
		$act_fac= " SELECT * FROM clientes WHERE upper(trim(nif))='$rut' and borrado=0";
		$rs_fac=mysql_query($act_fac);
		$cantrega=mysql_num_rows($rs_fac);
		if ($cantrega==0) { 
			$agrega = " INSERT INTO clientes ";
			$agrega.= " VALUES ('', $cliente, $rut, '$direccion', '$ciudad', '$comuna', 1, 1, '$cuentabancaria', '$codpostal', ";
			$agrega.= " '$telefono', '$celular', '$correo', '$web', $codvendedor, $codtransporte, $codcategoria, ";
			$agrega.= " '$contacto',  0, $codpais, '$giro', '$notas', $dcto, $tarifa, 0, 0 )";
			$rs_agrega=mysql_query($agrega);
		} else {
			$agrega = " UPDATE clientes ";
			$agrega.= " SET ";
			$agrega.= " nombre='$cliente', ";
			//$agrega.= " nif='$rut', ";
			$agrega.= " direccion='$direccion', ";
			$agrega.= " codprovincia='$ciudad', ";
			$agrega.= " localidad='$comuna', ";
			$agrega.= " telefono='$telefono', ";
			$agrega.= " movil='$celular', ";
			$agrega.= " email='$correo', ";
			$agrega.= " web='$web', ";
			$agrega.= " contacto='$contacto', ";
			$agrega.= " dctoc=$dcto, ";
			$agrega.= " codtarifa=$tarifa ";
			$agrega.= " WHERE upper(trim(nif))='$rut' and borrado=0 ";
			$rs_agrega=mysql_query($agrega);
		}
		$contador++;
	}	
	
	//==============================
	//	   BORRA TABLA DE CARGA
	//==============================
	$consulta = " TRUNCATE carga_clientes ";
	$rs_tabla = mysql_query($consulta);

?>
