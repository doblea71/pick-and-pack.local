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
	$codcliente=$_POST["codcliente"]; 
	$coddireccion=$_POST["cboDireccion"]; 
	$codvendedor=$_POST["codvendedor"]; 
	$transportec=$_POST["transportec"]; 
	$formaopagoc=$_POST["formaopagoc"]; 
	$descuentototal=$_POST["descuentototal"]; 
	$fecha=explota($_POST["fecha"]); 
	$iva=$_POST["iva"]; 
	$observacion=valida_caracteres($_POST["observacion"]); 
	
	$paginasfactura=1; 
	$FilasDetalleFactura = param( 'FilasDetalleFactura', 'valor' );

	if ( $accion=="nuevafactura" || $accion=="recuperafactura" ) {

		while ( $paginasfactura>0 ) {
	
			$mondesc=$descuentototal;			
			$query_operacion = " INSERT INTO facturas ";
			$query_operacion.= " (observacion, codfactura, fecha, iva, codcliente, coddir, codvendedor, estado, ";
			$query_operacion.= "  borrado, codtransportef, codformapagof, descuentototal) ";
			$query_operacion.= "  VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', ";
			$query_operacion.= " '0', '$transportec', '$formaopagoc', $mondesc )";					
			$rs_operacion=mysql_query($query_operacion);
			$codfactura=mysql_insert_id();

			if ($paginasfactura==1) {
			
				$query_tmp="SELECT * FROM factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
				$rs_tmp=mysql_query($query_tmp);
				$contador=0;
				
				// CALCULA EL NUMERO DE PAGINAS DE LA FACTURA
				//=================================================
				$numeroprod=mysql_num_rows($rs_tmp);
				$numeropaginas = intval( $numeroprod/$FilasDetalleFactura );
				$numeropaginas_resto = $numeroprod % $FilasDetalleFactura ;
				
				if( $numeropaginas_resto>0 ) {
					$numeropaginas = $numeropaginas + 1;
				}				
				
			}	
			$baseimp=0;
			$cuentafilas=0;

			while ( $contador<$numeroprod AND $cuentafilas<$FilasDetalleFactura ) {
				$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
				$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
				$codigo=mysql_result($rs_tmp,$contador,"codigo");
				$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
				$precio=mysql_result($rs_tmp,$contador,"precio");
				$importe=mysql_result($rs_tmp,$contador,"importe");
				$dcto=mysql_result($rs_tmp,$contador,"dcto");
				
				$preciosiniva=($importe*1)/(1+($iva/100));					
				$baseimp=$baseimp+$importe;		
				
				$sel_insertar = " INSERT INTO factulinea ";
				$sel_insertar.= " (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto)";
				$sel_insertar.= " VALUES ";
				$sel_insertar.= " ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
				$rs_insertar=mysql_query($sel_insertar);

				if ( 1==param( 'emitefactura', 'estado' ) ) {
					cambia_stock($codigo, 2, 'RESTA', $cantidad );			
				}
				
				$contador++;
				$cuentafilas++;
			}
			
			// CALCULO DE VALORES TOTALES
			$subtot = $baseimp - $mondesc;
			
			//=======================================================
			
			if ( $subtot<0 ) {
			
				$resto_desc = $mondesc - $baseimp;
				$mondesc = $mondesc - $resto_desc;
				$descuentototal = $resto_desc;
				$subtot = 0;
			
			} else {
			
				$descuentototal = 0;
			
			}
			
			//=======================================================
			
			//$baseiva=$subtot*($iva/100);
			//$preciotot=round($subtot+$baseiva); 

			$sel_act="UPDATE facturas SET totalfactura=$subtot, descuentototal=$mondesc WHERE codfactura='$codfactura'";
			$rs_act=mysql_query($sel_act);
			
			if ($contador < mysql_num_rows($rs_tmp)) {
				$paginasfactura++;
			} else {
				$paginasfactura=0;
			}	
		}

		if ($rs_operacion and $rs_insertar and $rs_act ) { 
			?><script>
				alert ("La factura ha sido dada de alta correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}	
	}

	if ($accion=="modificafactura") {

		$codfactura=$_POST["codfactura"];
		$act_fac = "UPDATE facturas ";
		$act_fac.= "SET observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor',";
		$act_fac.= "fecha='$fecha', iva='$iva', codtransportef='$transportec', codformapagof='$formaopagoc',";
		$act_fac.= "descuentototal='$descuentototal' WHERE codfactura='$codfactura'";
		$rs_fac=mysql_query($act_fac);

		// SE ELIMINAN LOS ITEMS DESDE FACTULINEA
		$sel_lineas = "SELECT codigo,codfamilia, cantidad FROM factulinea WHERE codfactura='$codfactura' order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);
		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");

			// SE DEVUELVE EL STOCK
			if ( 1==param( 'emitefactura', 'estado' ) ) {
				cambia_stock($codigo, 2, 'SUMA', $cantidad );			
			}			
			
			$contador++;
		}
		$sel_borrar = "DELETE FROM factulinea WHERE codfactura='$codfactura'";
		$rs_borrar = mysql_query($sel_borrar);
		
		$sel_lineastmp = "SELECT * FROM factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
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
		
			$sel_insert = "INSERT INTO factulinea ";
			$sel_insert.= "(codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto)";
			$sel_insert.= "VALUES ";
			$sel_insert.= "('$codfactura','','$codigo','$codfamilia','$cantidad','$precio','$importe','$dcto')";
			$rs_insert = mysql_query($sel_insert);	
				
			if ( 1==param( 'emitefactura', 'estado' ) ) {
				cambia_stock($codigo, 2, 'RESTA', $cantidad );			
			}			
			
			$preciosiniva=($importe*1)/(1+($iva/100));					
			$baseimp=$baseimp+$importe;
	
			$contador++;
		}
		
		// CALCULO DE VALORES TOTALES
		$mondesc=$descuentototal;
		$subtot=$baseimp-$mondesc;
		//$baseiva=$subtot*($iva/100);
		//$preciotot=round($subtot+$baseiva); 		
		
		$sel_act="UPDATE facturas SET totalfactura=$subtot WHERE codfactura='$codfactura'";
		$rs_act=mysql_query($sel_act);

		if ($rs_fac and $rs_insert and $rs_act ) { 
			?><script>
				alert ("Los datos de la factura han sido modificados correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}
	}

	if ($accion=="baja") {
		$codfactura=$_GET["codfactura"];
		$coddireccion=$_GET["coddir"];
		
		$query="UPDATE facturas SET borrado=1 WHERE codfactura='$codfactura'";
		$rs_query=mysql_query($query);

		$query="SELECT * FROM factulinea WHERE codfactura='$codfactura' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query);
		
		$contador=0; $baseimponible=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			
			if ( 1==param( 'emitefactura', 'estado' ) ) {
				cambia_stock($codigo, 2, 'SUMA', $cantidad );			
			}			
			
			$contador++;
		}
		if ( $rs_query ) { 
			?><script>
				alert ("La factura ha sido eliminada correctamente");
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