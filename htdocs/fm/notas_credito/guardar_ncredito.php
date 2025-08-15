<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");
	include ("../funciones/graba_stock.php");	
	 
	$accion=$_POST["accion"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }

	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { $cadena_busqueda=$_GET["cadena_busqueda"]; }

	$codfacturatmp=$_POST["codfacturatmp"];
	$codcliente=$_POST["codcliente"];
	$coddireccion=valida_caracteres($_POST["cboDireccion"]);
	$tiponc=$_POST["cbotiponc"];
	$codvendedor=$_POST["codvendedor"];
	$transportec=$_POST["transportec"];
	$formaopagoc=$_POST["formaopagoc"];
	$descuentototal=$_POST["descuentototal"];
	$fecha=explota($_POST["fecha"]);
	$iva=$_POST["iva"];
	$observacion=valida_caracteres($_POST["observacion"]);

	if ( $accion=="nuevafactura" || $accion=="recuperafactura" ) {

		// SE INGRESA LA NOTA DE CREDITO
		$query_operacion="INSERT INTO nc_facturas (tiponc, codfactura, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, codtransportef, codformapagof, descuentototal, observacion) VALUES ('$tiponc', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0', '$transportec', '$formaopagoc', '$descuentototal', '$observacion' )";					
		$rs_operacion=mysql_query($query_operacion);
		$codfactura=mysql_insert_id();
		
		// SE RECUPERAN LOS REGISTROS DE FACTULINEATMP PARA INGRESARLOS A FACTULINEA
		$query_tmp="SELECT * FROM nc_factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query_tmp);
		$contador=0;
		$baseimponible=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$baseimponible=$baseimponible+$importe;
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
			$factura=mysql_result($rs_tmp,$contador,"factura");
			$ffactura=mysql_result($rs_tmp,$contador,"fechaitem");
			$estado=mysql_result($rs_tmp,$contador,"estadoproducto");	
			
			$sel_insertar="INSERT INTO nc_factulinea (fechaitem,estadoproducto, factura,codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ('$ffactura','$estado','$factura','$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
			$rs_insertar=mysql_query($sel_insertar);
			
			// ACTUALIZA STOCK PARA CADA PRODUCTO
			// $sel_articulos="UPDATE articulos SET stock=(stock-'$cantidad') WHERE codarticulo='$codigo' AND codfamilia='$codfamilia'";
			// $rs_articulos=mysql_query($sel_articulos);
			$contador++;
		}
		
		// SE ACTUALIZA LOS MONTOS TOTALES
		$baseimpuestos=$baseimponible*($iva/100);
		$preciototal=$baseimponible+$baseimpuestos;
		$sel_act="UPDATE nc_facturas SET totalfactura='$preciototal' WHERE codfactura='$codfactura'";
		$rs_act=mysql_query($sel_act);

		//if ($rs_operacion and $rs_insertar and $rs_act and $rs_articulos) { 
		if ($rs_operacion) { 
			?><script>
				alert ("La nota de credito ha sido dada de alta correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}	
	}

	if ($accion=="modificafactura") {

		// SE ACTUALIZAN LOS DATOS DE LA NOTA DE CREDITO
		$codfactura=$_POST["codfactura"];
		$act_fac="UPDATE nc_facturas SET observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor', fecha='$fecha', iva='$iva', codtransportef='$transportec', codformapagof='$formaopagoc', descuentototal='$descuentototal' WHERE codfactura='$codfactura'";
		$rs_fac=mysql_query($act_fac);
		
		// SE RECUPERAN TODOS LOS ITEMS DE LA NOTA DE CREDITO PARA DEVOLVERLOS AL STOCK
		$sel_lineas = "SELECT codigo,codfamilia, cantidad FROM nc_factulinea WHERE codfactura='$codfactura' order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);
		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");

			// SE DEVUELVE AL STOCK
			//$sel_actualizar="UPDATE articulos SET stock=(stock+'$cantidad') WHERE codarticulo='$codigo' AND codfamilia='$codfamilia'";
			//$rs_actualizar = mysql_query($sel_actualizar);
			$contador++;
		}
		
		// SE ELIMINAN LOS ITEMS DE FACTULINEA
		$sel_borrar = "DELETE FROM nc_factulinea WHERE codfactura='$codfactura'";
		$rs_borrar = mysql_query($sel_borrar);

		// SE RECUPERAN TODOS LOS ITEMS DESDE FACTULINEATMP PARA INSERTARLOS EN FACTULINEA
		$sel_lineastmp = "SELECT * FROM nc_factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
		$rs_lineastmp = mysql_query($sel_lineastmp);
		$contador=0;
		$baseimponible=0;
		while ($contador < mysql_num_rows($rs_lineastmp)) {
			$numlinea=mysql_result($rs_lineastmp,$contador,"numlinea");
			$codigo=mysql_result($rs_lineastmp,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineastmp,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineastmp,$contador,"cantidad");
			$precio=mysql_result($rs_lineastmp,$contador,"precio");
			$importe=mysql_result($rs_lineastmp,$contador,"importe");
			$baseimponible=$baseimponible+$importe;
			$dcto=mysql_result($rs_lineastmp,$contador,"dcto");
			$factura=mysql_result($rs_lineastmp,$contador,"factura");	
			$estado=mysql_result($rs_lineastmp,$contador,"estadoproducto");
			$ffactura=mysql_result($rs_lineastmp,$contador,"fechaitem");		
		
			$sel_insert = "INSERT INTO nc_factulinea (fechaitem,estadoproducto,factura,codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES ('$ffactura','$estado','$factura','$codfactura','','$codigo','$codfamilia','$cantidad','$precio','$importe','$dcto')";
			$rs_insert = mysql_query($sel_insert);	

			// SE ACTUALIZA STOCK		
			//$sel_actualiza="UPDATE articulos SET stock=(stock-'$cantidad') WHERE codarticulo='$codigo' AND codfamilia='$codfamilia'";
			//$rs_actualiza = mysql_query($sel_actualiza);		
			$contador++;
		}
		
		// SE ACTUALIZA MONTO TOTAL
		$baseimpuestos=$baseimponible*($iva/100);
		$preciototal=$baseimponible+$baseimpuestos;
		$sel_act="UPDATE nc_facturas SET totalfactura='$preciototal' WHERE codfactura='$codfactura'";
		$rs_act=mysql_query($sel_act);
		
		if ($rs_fac) { 
			?><script>
				alert ("Los datos de la nota de credito han sido modificados correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}		
	}

	if ($accion=="baja") {
		$codfactura=$_GET["codfactura"];

		// SE MARCA COMO ELIMINADA LA NOTA DE CREDITO	
		$query="UPDATE nc_facturas SET borrado=1 WHERE codfactura='$codfactura'";
		$rs_query=mysql_query($query);

		$query="SELECT * FROM nc_factulinea WHERE codfactura='$codfactura' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query);
		$contador=0;
		$baseimponible=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			
			// ACTUALIZA STOCK
			//$sel_articulos="UPDATE articulos SET stock=(stock+'$cantidad') WHERE codarticulo='$codigo' AND codfamilia='$codfamilia'";
			//$rs_articulos=mysql_query($sel_articulos);
			$contador++;
		}

		if ($rs_query) { 
			?><script>
				alert ("La nota de credito ha sido eliminada correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}	
	}

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>