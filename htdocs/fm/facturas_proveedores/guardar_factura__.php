<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");
	include ("../funciones/graba_stock.php");	
	include ("../funciones/trae_parametros.php");		
	 
	$accion=$_POST["accion"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }

	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { $cadena_busqueda=$_GET["cadena_busqueda"]; }

	$codfacturatmp=$_POST["codfacturatmp"];
	$codproveedor=$_POST["codproveedor"];
	$descuentototal=$_POST["descuentototalx"];
	$ajuste=$_POST["ajustex"];
	$fecha=explota($_POST["fecha"]);
	$caliva=$_POST["iva"];
	$observacion=valida_caracteres($_POST["observacionx"]);
	$numerofactura=$_POST["numerofactura"];
	$codmoneda=$_POST["codmoneda"];

	if ( $accion=="nuevafactura" || $accion=="recuperafactura" ) {

		$query_comprobar="SELECT * FROM facturasp WHERE codfactura='$numerofactura' AND codproveedor='$codproveedor'";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			?><script>
				alert ("No se puede dar de alta este numero de factura con este proveedor, ya existe una en el sistema...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?
		} else {

			$query_operacion="INSERT INTO facturasp (ajuste, descuentototal, codmoneda, observacion, codfactura, fecha, iva, codproveedor, estado, borrado ) VALUES ('$ajuste', '$descuentototal', '$codmoneda', '$observacion', '$numerofactura', '$fecha', '$caliva', '$codproveedor', '1', '0' )";					
			$rs_operacion=mysql_query($query_operacion);

			$query_tmp="SELECT * FROM factulineaptmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
			$rs_tmp=mysql_query($query_tmp);
			$contador=0;
			$baseimp=0;

			while ($contador < mysql_num_rows($rs_tmp)) {
				$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
				$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
				$codigo=mysql_result($rs_tmp,$contador,"codigo");
				$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
				$precio=mysql_result($rs_tmp,$contador,"precio");
				$importe=mysql_result($rs_tmp,$contador,"importe");
				$dcto=mysql_result($rs_tmp,$contador,"dcto");
				
				$sel_insertar="INSERT INTO factulineap (codfactura,codproveedor,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ('$numerofactura','$codproveedor','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
				$rs_insertar=mysql_query($sel_insertar);
				
				// SE AGREGAN LOS ARTICULOS AL STOCK
				// ACTUALIZA PRECIO DE COMPRA, FECHA Y MONEDA DEL PRODUCTO	
				$sel_articulos="UPDATE articulos SET precio_compra='$precio', codmonedaa='$codmoneda', fechacompra='$fecha' WHERE codarticulo='$codigo'";
				
				//echo $sel_articulos;
				
				$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
				$caf_sii = fwrite( $logfm, "guardar_factura.php --->...\r". $sel_articulos );
				fclose($logfm);					
				
				
				
				$rs_articulos=mysql_query($sel_articulos);
				
				if ( 1==param( 'facturaproveedor', 'estado' ) ) {
					cambia_stock($codigo, 2, 'SUMA', $cantidad );			
				}				
				
				$baseimp=$baseimp+$importe;		
				$contador++;
			}
			
			// CALCULO DE VALORES TOTALES
			$mondesc=($baseimp*(number_format($descuentototal,0,",",".")/100));
			$basedesc=$baseimp - $mondesc;
			$subtot=$baseimp-$mondesc;
			$subtot=$subtot-$ajuste;
			$baseiva=$subtot*(number_format($caliva,0,",",".")/100);
			$preciotot=$subtot+$baseiva; 	

			$sel_act="UPDATE facturasp SET totalfactura='$preciotot' WHERE codfactura='$numerofactura' AND codproveedor='$codproveedor'";
			$rs_act=mysql_query($sel_act);

			if ($rs_operacion and $rs_insertar and $rs_act and $rs_articulos) { 
				?><script>
					alert ("La factura ha sido dada de alta correctamente...");
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?		
			}
		}		
	}

	if ($accion=="modificafactura") {

		$codfactura=$_POST["codfactura"];
		$act_fac = " UPDATE facturasp SET ajuste='$ajuste', descuentototal='$descuentototal', codmoneda='$codmoneda',";
		$act_fac.= " observacion='$observacion', codproveedor='$codproveedor', fecha='$fecha', iva='$caliva'";
		$act_fac.= " WHERE codfactura='$codfactura' AND codproveedor='$codproveedor'";
		
		$rs_fac=mysql_query($act_fac);
		$sel_lineas = "SELECT codigo, codfamilia, cantidad FROM factulineap WHERE codfactura='$codfactura' AND codproveedor='$codproveedor' order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);
		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");

			// SE DEVUELVEN LOS ARTICULOS DEL STOCK
			if ( 1==param( 'facturaproveedor', 'estado' ) ) {
				cambia_stock($codigo, 2, 'RESTA', $cantidad );			
			}			
			
			$contador++;
		}
		$sel_borrar = "DELETE FROM factulineap WHERE codfactura='$codfactura' AND codproveedor='$codproveedor'";
		$rs_borrar = mysql_query($sel_borrar);
		$sel_lineastmp = "SELECT * FROM factulineaptmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
		$rs_lineastmp = mysql_query($sel_lineastmp);
		$contador=0;
		$baseimp=0;
		while ($contador < mysql_num_rows($rs_lineastmp)) {
			$numlinea=mysql_result($rs_lineastmp,$contador,"numlinea");
			$codigo=mysql_result($rs_lineastmp,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineastmp,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineastmp,$contador,"cantidad");
			$precio=mysql_result($rs_lineastmp,$contador,"precio");
			$importe=mysql_result($rs_lineastmp,$contador,"importe");
			$dcto=mysql_result($rs_lineastmp,$contador,"dcto");
		
			$sel_insert = "INSERT INTO factulineap (codfactura,codproveedor,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES
			('$codfactura','$codproveedor','','$codigo','$codfamilia','$cantidad','$precio','$importe','$dcto')";
			$rs_insert = mysql_query($sel_insert);	

			// SE AGREGAN ARTICULOS DEL STOCK
			// ACTUALIZA PRECIO DE COMPRA, FECHA Y MONEDA DEL PRODUCTO	
			$sel_actualiza="UPDATE articulos SET precio_compra='$precio', codmonedaa='$codmoneda', fechacompra='$fecha' WHERE codarticulo='$codigo'";
			$rs_actualiza = mysql_query($sel_actualiza);

			if ( 1==param( 'facturaproveedor', 'estado' ) ) {
				cambia_stock($codigo, 2, 'SUMA', $cantidad );			
			}			
			
			$baseimp=$baseimp+$importe;		
			$contador++;
		}
		
		// CALCULO DE VALORES TOTALES
		$mondesc=($baseimp*(number_format($descuentototal,0,",",".")/100));
		$basedesc=$baseimp - $mondesc;
		$subtot=$baseimp-$mondesc;
		$subtot=$subtot-$ajuste;
		$baseiva=$subtot*(number_format($caliva,0,",",".")/100);
		$preciotot=$subtot+$baseiva; 		
		
		$sel_act="UPDATE facturasp SET totalfactura='$preciotot' WHERE codfactura='$codfactura' AND codproveedor='$codproveedor'";
		$rs_act=mysql_query($sel_act);
			
		if ($rs_fac and $rs_insert and $rs_act and $rs_actualiza) { 
			?><script>
				alert ("La factura ha sido modificada correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}
	}

	if ($accion=="baja") {
		$codfactura=$_GET["codfactura"];
		$codproveedor=$_GET["codproveedor"];
		$query="UPDATE facturasp SET borrado=1 WHERE codfactura='$codfactura' AND codproveedor='$codproveedor'";
		$rs_query=mysql_query($query);
		
		$query="SELECT * FROM factulineap WHERE codfactura='$codfactura' AND codproveedor='$codproveedor' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query);
		$contador=0;
		$baseimponible=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");

			// SE RESTAN LOS ARTICULOS DEL STOCK
			if ( 1==param( 'facturaproveedor', 'estado' ) ) {
				cambia_stock($codigo, 2, 'RESTA', $cantidad );			
			}
				
			$contador++;
		}
		
		if ( $rs_query ) { 
			?><script>
				alert ("La factura ha sido eliminada correctamente...");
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