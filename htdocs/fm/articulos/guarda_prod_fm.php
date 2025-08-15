<?
	header('Content-Type: text/html; charset=UTF-8');
	
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");	
	include ("../funciones/ean13.php");		

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }
	$Areferencia=$_POST["Areferencia"];
	$Adescripcion_corta=valida_caracteres_ok($_POST["adescripcion_corta"]);
	$aobservaciones=trim(valida_caracteres_ok($_POST["aobservaciones"]));
	$AcboFamilias=$_POST["AcboFamilias"];
	$Asubfamilias=$_POST["asubfamilias"];						
	$AcboProveedores1=$_POST["AcboProveedores1"];
	$acboProveedores2=$_POST["acboProveedores2"];	
	$cboUbicacion=$_POST["cboUbicacion"];
	$nstock=$_POST["nstock"];
	$xllegar=$_POST["xllegar"];
	$nstock_minimo=$_POST["nstock_minimo"];
	$aaviso_minimo=$_POST["aaviso_minimo"];
	$fecha=$_POST["fecha"];
	$subfamilian3=$_POST["subfamilian3"];
	$calculo=$_POST["calculo"];
	$campo_excento=$_POST["campo_excento"];
	
	// Se formatea fecha para que MySql pueda guardar el valor en un campo date	
	if ($fecha<>"") { $fecha=explota($fecha); } else { $fecha="0000-00-00"; }     
	
	$AcboEmbalaje=$_POST["acboEmbalaje"];
	$nunidades_caja=$_POST["nunidades_caja"];

	// Se cambia la "," por el "." para que MySql pueda guardar el valor en un campo float
	$qprecio_compra=str_replace(",",".",$_POST["Nprecio_compra"]);
	
	$qprecio_almacen=$_POST["qprecio_almacen"];
	$qprecio_tienda=$_POST["qprecio_tienda"];
	$qprecio_iva=$_POST["qprecio_iva"];
	$qprecio_pvp=$_POST["qprecio_pvp"];
	
	$qprecio_cata=$_POST["qprecio_cata"];
	$qprecio_cataiva=$_POST["qprecio_cataiva"];
	
	$Adescripcion=$_POST["Adescripcion"];
//	$Adescripcion=trim(valida_caracteres_ok($Adescripcion));
	//$Adescripcion=trim($_POST["Adescripcion"]);
	$adatos=trim(valida_caracteres($_POST["adatos"]));	
	$imagen=$_POST["imagen"];
	$codigobarras=$_POST["codigobarras"];
	$codarticulo=$_POST["codarticulo"];
	$AcboMoneda=$_POST["AcboMoneda"];
	$fechallegada=$_POST["fechallegada"];	
	
	$impuestoc=$_POST["impuestoc"];	
	
	$margen_detalle=$_POST["margen_detalle"];	
	$margen_mayor=$_POST["margen_mayor"];	
	$margen_embalaje=$_POST["margen_embalaje"];	
	
	$desde_compras=$_POST["desde_compras"];	

	// Se formatea fecha para que MySql pueda guardar el valor en un campo date	
	if ($fechallegada<>"") { $fechallegada=explota($fechallegada); } else { $fechallegada="0000-00-00"; }  	
	
	$cadena_devuelta="~".$Areferencia."~".$Adescripcion_corta."~".$aobservaciones."~".$AcboFamilias."~".$Asubfamilias."~".$AcboProveedores1."~".$AcboProveedores2."~".$cboUbicacion;
	$cadena_devuelta.="~".$nstock."~".$xllegar."~".$nstock_minimo."~".$aaviso_minimo;
	$cadena_devuelta.="~".$fecha."~".$AcboEmbalaje."~".$nunidades_caja."~".$qprecio_compra."~".$qprecio_almacen."~".$qprecio_tienda."~".$qprecio_iva;
	$cadena_devuelta.="~".$Adescripcion."~".$adatos."~".$imagen."~".$codigobarras."~".$codarticulo."~".$AcboMoneda."~".$fechallegada."~".$qprecio_pvp;
	$cadena_devuelta.="~".$margen_detalle."~".$margen_mayor."~".$margen_embalaje."~".$campo_excento;

	if ($accion=="alta") {
		
		$query_comprobar="SELECT * FROM articulos WHERE referencia='$Areferencia' and codubicacion='$cboUbicacion' and borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			?><script>
				alert ("No se puede agregar este producto porque existe en la bodega <? echo $cboUbicacion?>" );
				location.href="edita_prod_fm.php?cadena_busqueda=<? echo $cadena_busqueda?>" + "&cadena_devuelta=<? echo $cadena_devuelta?>" + "&accion=alta";
			</script><?
		} else {
			$query_operacion = " INSERT INTO articulos ";
			$query_operacion.= " ( codarticulo, referencia,	descripcion_corta, observaciones, codfamilia, codsubfamilia, ";
			$query_operacion.= " codproveedor1, codproveedor2, codubicacion, stock, stock_minimo, aviso_minimo, fecha_alta, ";
			$query_operacion.= " codembalaje, unidades_caja, precio_compra, precio_almacen, precio_tienda, precio_iva, ";
			$query_operacion.= " descripcion, datos_producto, imagen, codigobarras, codmonedaa, xllegar, fechallegada, precio_pvp, ";
			$query_operacion.= " precio_catalogo, precio_cataiva, subfamilia3, impuesto, calculo, margen_detalle, margen_mayor, margen_embalaje, excento ) ";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$Areferencia', '$Adescripcion_corta', '$aobservaciones', '$AcboFamilias', '$Asubfamilias',";
			$query_operacion.= " '$AcboProveedores1', '$acboProveedores2', $cboUbicacion, '$nstock', '$nstock_minimo', '$aaviso_minimo', ";
			$query_operacion.= " '$fecha', '$AcboEmbalaje', '$nunidades_caja', '$qprecio_compra', '$qprecio_almacen', '$qprecio_tienda', ";
			$query_operacion.= " '$qprecio_iva', '$Adescripcion', '$adatos', '$imagen', '$codigobarras', $AcboMoneda, '$xllegar', ";
			$query_operacion.= " '$fechallegada', '$qprecio_pvp', '$qprecio_cata', '$qprecio_cataiva', '$subfamilian3', $impuestoc, $calculo, ";
			$query_operacion.= "  $margen_detalle, $margen_mayor, $margen_embalaje, $campo_excento )";
			$rs_operacion=mysql_query($query_operacion);
			$codarticulo=mysql_insert_id();			
			
			// 780 representa a CHILE, EEE representa la empresa y los siguientes representan el producto
			// Mas informacion en: http://www.planetacodigo.com/planeta/4009/ean-13/

			if ( $codigobarras=="" ) {
				$codigobarras=genera_ean13($codarticulo);			
			} 			

			if (file_exists("../fotos/fotosubida.jpg")) {
				$foto_namea="fotosubida.jpg";		
				$foto_name="foto".$codarticulo.".jpg";		
				copy ("../fotos/$foto_namea", "../fotos/$foto_name");
				unlink("../fotos/$foto_namea"); 
				$imagen=$foto_name;
			}	
		
			// Actualizamos el codigo de barras			
			$sel_actualizar="UPDATE articulos SET codigobarras='$codigobarras', imagen='$imagen' WHERE codarticulo='$codarticulo'";
			$rs_actualizar=mysql_query($sel_actualizar);			
			
			if ($rs_operacion) { 
			
				// INSERT INTO kardex_tmp 
				// Select '', refe, descrip, coda, fech, codm, cant, bode, prov, user, 32, 33, 123, '9123910-8', 'Oscar Pizarro Cruz' 
				// from kardex;
			
				//=====================================================================		
				//     ACTUALIZA EL KARDEX EN LA BODEGA INDICADA
				//=====================================================================		
				$fecha_kardex = date("Y-m-d H:i:s");
				$query_kardex = " INSERT INTO kardex ";
				$query_kardex.= " ( id, refe, descrip, coda, fech, codm, cant, bode, prov, user ) ";
				$query_kardex.= " VALUES ";
				$query_kardex.= " ( NULL, '$Areferencia', '$Adescripcion', $codarticulo, '$fecha_kardex', 'IN', $nstock, $cboUbicacion, $AcboProveedores1, 0 )";
				$rs_kardex=mysql_query($query_kardex);	
				
				//=============================================================================================
				//   ACTUALIZA EL STOCK DE PRODUCTOS
				//=============================================================================================
				if ($cboUbicacion>0) {
					cambia_stock($codarticulo, $cboUbicacion, 'CAMBIA', $nstock );
				}			
			
				if ( $desde_compras=='' ) {
					?><script>
						alert ("El nuevo producto han sido ingresado correctamente a la bodega "."$cboUbicacion" );
						location.href="../../fm.php?p=2&cadena_busqueda=<? echo $cadena_busqueda?>";			
					</script><?		
				} else {
					?><script>
						parent.opener.document.formulario_lineas.codbarras.value='<? echo $codigobarras; ?>';
						parent.opener.document.formulario_lineas.descripcion.value='<? echo $Adescripcion; ?>';
						
						parent.opener.document.getElementById("precio").value='<? echo $qprecio_almacen; ?>';
						parent.opener.document.getElementById("importe").value='<? echo $qprecio_almacen; ?>';
						tipocli=parent.opener.document.getElementById("tipocli").value;
						
						if (tipocli==1) {
							parent.opener.document.getElementById("precio").value='<? echo $qprecio_almacen; ?>';
							parent.opener.document.getElementById("importe").value='<? echo $qprecio_almacen; ?>';
						}				
						if (tipocli==2) {
							parent.opener.document.getElementById("precio").value='<? echo $qprecio_pvp; ?>';
							parent.opener.document.getElementById("importe").value='<? echo $qprecio_pvp; ?>';
						} 
						if (tipocli==3) {
							parent.opener.document.getElementById("precio").value='<? echo $qprecio_cataiva; ?>';
							parent.opener.document.getElementById("importe").value='<? echo $qprecio_cataiva; ?>';
						} 						
						parent.opener.document.formulario_lineas.cantidad.value=1;
						parent.opener.document.formulario_lineas.cantidad.focus();
						parent.opener.document.formulario_lineas.cantidad.select();	
						window.close();
					</script><?		
				}
			}
		}
	}

	if ($accion=="modificar") {
		$referencia=$_POST["id"];
		
		// 780 representa a CHILE, EEE representa la empresa y los siguientes representan el producto
		// Mas informacion en: http://www.planetacodigo.com/planeta/4009/ean-13/
		if ($codigobarras=="") {
			$codigobarras=genera_ean13($codarticulo);			
		}		
		$query =" UPDATE articulos SET ";
		$query.=" codigobarras='$codigobarras', fechallegada='$fechallegada', xllegar='$xllegar',";
		$query.=" codmonedaa='$AcboMoneda', descripcion_corta='$Adescripcion_corta', observaciones='$aobservaciones', ";
		$query.=" codfamilia='$AcboFamilias', codsubfamilia='$Asubfamilias', codproveedor1='$AcboProveedores1', ";
		$query.=" codproveedor2='$acboProveedores2', codubicacion='$cboUbicacion', stock='$nstock', stock_minimo='$nstock_minimo', ";
		$query.=" aviso_minimo='$aaviso_minimo', fecha_alta='$fecha', codembalaje='$AcboEmbalaje', unidades_caja='$nunidades_caja', ";
		$query.=" precio_compra='$qprecio_compra', precio_almacen='$qprecio_almacen', precio_tienda='$qprecio_tienda', ";
		$query.=" precio_iva='$qprecio_iva', descripcion='$Adescripcion', datos_producto='$adatos', imagen='$imagen', precio_pvp='$qprecio_pvp', ";
		$query.=" precio_catalogo='$qprecio_cata', precio_cataiva='$qprecio_cataiva', subfamilia3='$subfamilian3', impuesto=$impuestoc, calculo=$calculo, ";
		$query.=" margen_detalle=$margen_detalle, margen_mayor=$margen_mayor, margen_embalaje=$margen_embalaje, excento=$campo_excento ";
		$query.=" WHERE referencia='$referencia' and codubicacion='$cboUbicacion' ";
		$rs_query=mysql_query($query);
		if ($rs_query) { 
		
			//=====================================================================		
			//     ACTUALIZA EL KARDEX EN LA BODEGA INDICADA
			//=====================================================================		
			$fecha_kardex = date("Y-m-d H:i:s");
			$query_kardex = " INSERT INTO kardex ";
			$query_kardex.= " ( id, refe, descrip, coda, fech, codm, cant, bode, prov, user ) ";
			$query_kardex.= " VALUES ";
			$query_kardex.= " ( NULL, '$Areferencia', '$Adescripcion', $codarticulo, '$fecha_kardex', 'MO', $nstock, $cboUbicacion, $AcboProveedores1, 0 )";
			$rs_kardex=mysql_query($query_kardex);	
				
			//=============================================================================================
			//   ACTUALIZA EL STOCK DE PRODUCTOS
			//=============================================================================================
			if ($cboUbicacion>0) {
				cambia_stock($codarticulo, $cboUbicacion, 'CAMBIA', $nstock );				
			}
			?><script>
				alert ("Los datos del producto han sido modificados correctamente ...");
				location.href="../../fm.php?p=2&cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$referencia=$_GET["referencia"];
		$query="UPDATE articulos SET borrado=1 WHERE referencia='$referencia'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("El producto han sido eliminado correctamente...");
				location.href="../../fm.php?p=2&cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

?>

<html>
	<head>		
		<meta charset=utf-8">	
	</head>
	<body>
	</body>
</html>
