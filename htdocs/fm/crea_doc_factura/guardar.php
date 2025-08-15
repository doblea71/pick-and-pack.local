<?
	header('Content-Type: text/html; charset=UTF-8');	include ("../conectar.php"); 	include ("../funciones/fechas.php"); 	include ("../funciones/val_caracteres.php");		include ("../funciones/graba_stock.php");		include ("../funciones/trae_parametros.php");		
	$cpedido=$_GET["cpedido"];	$accion=$_GET["accion"];	$tipo_dte=$_GET["tipo_dte"];	$coddoc=$_GET["coddoc"];
	//$local=$_GET["local"];	$local = param( 'numerodelocal', 'valor' );	$coddoctmp=$_GET["coddoctmp"];	$codcliente=valida_caracteres($_GET["codcliente"]);	$cod_usuario=valida_caracteres($_GET["codvendedor"]);	$coddireccion=valida_caracteres($_GET["cboDireccion"]);	$observacion=valida_caracteres($_GET["observacion"]);	$referencia=valida_caracteres($_GET["referencia"]);	$dctodoc=$_GET["dctodoc"];	$fecha=explota($_GET["fecha"]);	$iva=valida_caracteres($_GET["iva"]);	$formapago=valida_caracteres($_GET["formapago"]);	$contacto=valida_caracteres($_GET["contacto"]);	$comentario=valida_caracteres($_GET["comentario"]);	$transportec=$_POST["transportec"];	//$formaopagoc=$_POST["formaopagoc"];	$tipoguia='N';	$estado=$_POST["estado"];		$archivo_cabecera=$_GET["archivo_cabecera"];	$archivo_detalle=$_GET["archivo_detalle"];	$archivo_cabecera_tmp=$_GET["archivo_cabecera_tmp"];	$archivo_detalle_tmp=$_GET["archivo_detalle_tmp"];
	$query_tabla="SELECT * FROM mantenedor WHERE tabla='$archivo_cabecera'";	$rs_tabla=mysql_query($query_tabla);
	if ( 0 < mysql_num_rows($rs_tabla) ) {		$id_tab=mysql_result($rs_tabla,0,"id");	} else {		$id_tab=0;	}	
	$ambiente_cert=param( 'AMBIENTE', 'valor' );	if ( $ambiente_cert==1 || $ambiente_cert==0) {		$observacion=$referencia;	} 	list( $ref, $cod_referencia, $cod_hes, $fecha_ref, $fecha_hes ) = split( ';', $referencia );	$fecha_ref  = str_replace( ' ', '/', $fecha_ref);	$fecha_hes  = str_replace( ' ', '/', $fecha_hes);		$fecha_ref=explota($fecha_ref);	$fecha_hes=explota($fecha_hes);		$observacion = $ref . ";" . $cod_referencia . ";" . $cod_hes . ";" . $fecha_ref . ";" . $fecha_hes;
	//========================================	//        GRABA NUEVO DOCUMENTO	//========================================	if ( $accion=="nuevodoc" or $accion=="cargapedido" ) {		$query_operacion = " INSERT INTO $archivo_cabecera ";		$query_operacion.= " (observacion, codfactura, fecha, iva, codcliente, coddir, codvendedor, estado, borrado,";		$query_operacion.= " codtransportef, codformapagof, descuentototal, local, guia, contactof, comentario )";		$query_operacion.= " VALUES ";		$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$cod_usuario', '1', '0',";		$query_operacion.= " '$transportec', '$formapago', $dctodoc, $local, $cpedido, '$contacto', '$comentario' )";							$rs_operacion=mysql_query($query_operacion);		$coddoc=mysql_insert_id();
		$query_tmp="SELECT * FROM $archivo_detalle_tmp WHERE codfactura='$coddoctmp' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query_tmp);
		$contador=0;
		$baseimp=0;
		$subtot_excento=0;

		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
			$bodega=mysql_result($rs_tmp,$contador,"bodega");
			$glosa=mysql_result($rs_tmp,$contador,"glosa");
			
			$descripcion_cod=str_replace( '"', "@", $glosa);
			$glosa=str_replace( "'", "¬", $descripcion_cod);
			
			$cod_impto=mysql_result($rs_tmp,$contador,"cod_impto");
			$por_impto=mysql_result($rs_tmp,$contador,"por_impto");
			$ret_impto=mysql_result($rs_tmp,$contador,"ret_impto");			
			
			$sel_insertar =" INSERT INTO $archivo_detalle (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, cod_impto,por_impto,ret_impto) ";
			$sel_insertar.=" VALUES ('$coddoc','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe',$dcto, $bodega, '$glosa',$cod_impto,$por_impto,$ret_impto)";
			$rs_insertar=mysql_query($sel_insertar);
			
			if ( 1==param( 'emitefactura', 'estado' ) ) {
				cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
			}	
				
			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codigo ";
			$rs_articulos=mysql_query($sel_articulos);
			$excento=mysql_result($rs_articulos,0,"excento");
			if ( $excento==1 ) {
				$subtot_excento = $subtot_excento + $importe;				// Acumula el valor total sin IVA de productos excentos	
			} else {
				$baseimp = $baseimp + $importe;								// Acumula el valor total sin IVA de productos NO excentos	
			}
			$contador++;
		}
		
		$mondesc=$dctodoc;			
		$subtot = $baseimp-$mondesc;
		$subtot = round( $subtot, 0 );

		$totiva = ( $subtot * $iva ) / 100;
		$totiva = round( $totiva, 0 );		
		
		if ( $baseimp>0 ) {
			$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
		} else {
			$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
			$subtot=0;
		}

		$sel_act="UPDATE $archivo_cabecera SET totalfactura=$subtot+$totiva+$subtot_excento, tipodte=$Tipo_de_DTE, estado=0 WHERE codfactura=$coddoc";
		$rs_act=mysql_query($sel_act);
		
		if ($rs_operacion and $rs_insertar and $rs_act ) { 
		
			//================================================
			//         BUSCA RUT DEL CLIENTE
			//================================================
			$busca_rut = " SELECT * FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
			$rs_busca_rut=mysql_query($busca_rut);
			if ( mysql_num_rows($rs_busca_rut) > 0 ) {
				$rut_cliente=mysql_result($rs_busca_rut,0,"nif");
				$nombre_cliente=mysql_result($rs_busca_rut,0,"nombre");
			} else {
				$rut_cliente='';
				$nombre_cliente='';
			}		
		
			//================================================
			//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
			//================================================
			$sel_insertar =" INSERT INTO librodiario ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, local, tipo, rutdoc, rznsoc ) ";
			$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$Tipo_de_DTE', '$coddoc', $formapago, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
			$rs_insertar=mysql_query($sel_insertar);
		
			//================================================
			//     REGISTRA EN TABLA DE FACTURAS IMPAGAS
			//================================================
			//$sel_insertar =" INSERT INTO pagos_saldos ( id, fecha_de_ingreso, operacion, estado_pago, cod_factura, num_factura, ";
			//$sel_insertar.=" cod_cliente, rut_cliente, nom_cliente, monto_abono_coniva, monto_doc_coniva, saldo_impago, cod_formapago, ";
			//$sel_insertar.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones ) ";
			//$sel_insertar.=" VALUES ( '', '$fecha', 1, 0, '$coddoc', 0, ";
			//$sel_insertar.=" $codcliente, '$rut_cliente', '$nombre_cliente', 0, $subtot+$totiva+$subtot_excento, $subtot+$totiva+$subtot_excento, 0, ";
			//$sel_insertar.=" '0000-00-00', $cod_usuario, 0, 'Ingreso facturas' ) ";
			//$rs_insertar=mysql_query($sel_insertar);
		
			?><script>
				alert ( "El dcoumento ha sido grabado correctamente ..." );
				location.href='../../fm.php?p=<? echo $id_tab;?>'; 
			</script><?		
		}	
	}

	//========================================
	//   GRABA LA MODIFICACION DEL DOCUMENTO
	//========================================
	if ($accion=="modifica") {
	
		$act_fac = " UPDATE $archivo_cabecera SET ";
		$act_fac.= " observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$cod_usuario', guia=$cpedido,";
		$act_fac.= " fecha='$fecha', iva='$iva', codtransportef='$transportec', codformapagof='$formapago', descuentototal=$dctodoc, local=$local, ";
		$act_fac.= " contactof='$contacto', comentario='$comentario' ";
		$act_fac.= " WHERE codfactura='$coddoc'";
	
		$rs_fac=mysql_query($act_fac);
		$sel_lineas = "SELECT codigo, codfamilia, cantidad, bodega FROM $archivo_detalle WHERE codfactura='$coddoc' order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);

		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
			$bodega=mysql_result($rs_lineas,$contador,"bodega");

			if ( 1==param( 'emitefactura', 'estado' ) ) {
				cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
			}	

			$contador++;
		}
		$sel_borrar = "DELETE FROM $archivo_detalle WHERE codfactura='$coddoc'";
		$rs_borrar = mysql_query($sel_borrar);
		$sel_lineastmp = "SELECT * FROM $archivo_detalle_tmp WHERE codfactura='$coddoctmp' ORDER BY numlinea ASC";
		$rs_lineastmp = mysql_query($sel_lineastmp);
		$contador=0;
		$baseimp=0; $subtot_excento=0;
		while ($contador < mysql_num_rows($rs_lineastmp)) {
			$numlinea=mysql_result($rs_lineastmp,$contador,"numlinea");
			$codigo=mysql_result($rs_lineastmp,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineastmp,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineastmp,$contador,"cantidad");
			$precio=mysql_result($rs_lineastmp,$contador,"precio");
			$importe=mysql_result($rs_lineastmp,$contador,"importe");
			$dcto=mysql_result($rs_lineastmp,$contador,"dcto");			
			$bodega=mysql_result($rs_lineastmp,$contador,"bodega");			
			$glosa=mysql_result($rs_lineastmp,$contador,"glosa");			
			
			$descripcion_cod=str_replace( '"', "@", $glosa);
			$glosa=str_replace( "'", "¬", $descripcion_cod);
			
			$cod_impto=mysql_result($rs_lineastmp,$contador,"cod_impto");
			$por_impto=mysql_result($rs_lineastmp,$contador,"por_impto");
			$ret_impto=mysql_result($rs_lineastmp,$contador,"ret_impto");			
		
			$sel_insert = " INSERT INTO $archivo_detalle (codfactura,numlinea,codigo,codfamilia,cantidad,precio,importe, dcto, bodega, glosa, cod_impto,por_impto,ret_impto) VALUES ";
			$sel_insert.= "( '$coddoc','','$codigo','$codfamilia','$cantidad','$precio','$importe', $dcto, $bodega, '$glosa', $cod_impto,$por_impto,$ret_impto)";
			$rs_insert = mysql_query($sel_insert);	
			
			if ( 1==param( 'emitefactura', 'estado' ) ) {
				cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
			}	
			
			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codigo ";
			$rs_articulos=mysql_query($sel_articulos);
			$excento=mysql_result($rs_articulos,0,"excento");
			if ( $excento==1 ) {
				$subtot_excento = $subtot_excento + $importe;				// Acumula el valor total sin IVA de productos excentos	
			} else {
				$baseimp = $baseimp + $importe;								// Acumula el valor total sin IVA de productos NO excentos	
			}
			$contador++;
		}
		
		$mondesc=$dctodoc;			
		$subtot=$baseimp-$mondesc;
		$subtot = round( $subtot, 0 );

		$totiva = ( $subtot * $iva ) / 100;
		$totiva = round( $totiva, 0 );		
		
		if ( $baseimp>0 ) {
			$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
		} else {
			$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
			$subtot=0;
		}
		
		$sel_act="UPDATE $archivo_cabecera SET totalfactura=$subtot+$totiva+$subtot_excento, estado=0 WHERE codfactura=$coddoc";
		$rs_act=mysql_query($sel_act);

		if ( $rs_fac and $rs_insert and $rs_act ) { 
		
			//================================================
			//         BUSCA RUT DEL CLIENTE
			//================================================
			$busca_rut = " SELECT * FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
			$rs_busca_rut=mysql_query($busca_rut);
			if ( mysql_num_rows($rs_busca_rut) > 0 ) {
				$rut_cliente=mysql_result($rs_busca_rut,0,"nif");
				$nombre_cliente=mysql_result($rs_busca_rut,0,"nombre");
			} else {
				$rut_cliente='';
				$nombre_cliente='';
			}			
		
			//================================================
			//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
			//================================================
			$sel_insertar =" SELECT * FROM librodiario WHERE coddocumento='$coddoc' and tipodocumento=33 ";
			$rs_insertar=mysql_query($sel_insertar);
			if ( 0 < mysql_num_rows($rs_insertar) ) {
				$sel_insertar =" UPDATE librodiario SET ";
				$sel_insertar.=" fecha='$fecha', fecha_libro='$fecha', tipodocumento='$Tipo_de_DTE', coddocumento='$coddoc', codformapago=$formapago, totalexento=$subtot_excento, ";
				$sel_insertar.=" totalneto=$subtot, totaliva=$totiva, total=$subtot+$totiva+$subtot_excento, local=$local, rutdoc='$rut_cliente', rznsoc='$nombre_cliente' ";
				$sel_insertar.=" WHERE coddocumento='$coddoc' and tipodocumento=33 ";
				$rs_insertar=mysql_query($sel_insertar);
			} else {
				$sel_insertar =" INSERT INTO librodiario ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, local, tipo, rutdoc, rznsoc ) ";
				$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$Tipo_de_DTE', '$coddoc', $formapago, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
				$rs_insertar=mysql_query($sel_insertar);
			}	
			
			//================================================
			//     ACTUALIZA EN TABLA DE FACTURAS IMPAGAS
			//================================================
			//$sel_insertar =" UPDATE pagos_saldos SET ";
			//$sel_insertar.=" monto_doc_coniva=$subtot+$totiva+$subtot_excento, ";
			//$sel_insertar.=" saldo_impago=$subtot+$totiva+$subtot_excento-monto_abono_coniva, ";
			//$sel_insertar.=" observaciones='Modifica factura', fecha_de_abono='$fecha', cod_usuario=$cod_usuario, operacion=2 ";
			//$sel_insertar.=" WHERE cod_factura=$coddoc ";
			//$rs_insertar=mysql_query($sel_insertar);
			
			?><script>
				alert ("El dcoumento ha sido grabado correctamente ...");
				location.href='../../fm.php?p=<? echo $id_tab;?>';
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
