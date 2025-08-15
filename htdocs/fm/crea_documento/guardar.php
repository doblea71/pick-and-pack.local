<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");	
	include ("../funciones/trae_parametros.php");	
	
	$ope_guia=$_GET["ope_guia"];
	$codref=$_GET["codref"];
	$codtraslado=$_GET["codtraslado"];
	$tipodespacho=$_GET["tipodespacho"];
	$numfactura=$_GET["numfactura"];
	$codfactura=$_GET["codfactura"];
	$accion=$_GET["accion"];
	$coddoc=$_GET["coddoc"];

	//$local=$_GET["local"];	
	$local = param( 'numerodelocal', 'valor' );
	
	$coddoctmp=$_GET["coddoctmp"];
	$codcliente=valida_caracteres($_GET["codcliente"]);
	$codvendedor=valida_caracteres($_GET["codvendedor"]);
	$coddireccion=valida_caracteres($_GET["cboDireccion"]);
	$observacion=valida_caracteres($_GET["observacion"]);
	$dctodoc=$_GET["dctodoc"];
	$fecha=explota($_GET["fecha"]);
	$iva=valida_caracteres($_GET["iva"]);
	$comentario=valida_caracteres($_GET["comentario"]);

	$transportec=$_POST["transportec"];
	$formaopagoc=$_POST["formaopagoc"];
	$tipoguia='N';
	$estado=$_POST["estado"];
	
	$archivo_detalle=$_GET["archivo_detalle"];
	$archivo_cabecera=$_GET["archivo_cabecera"];
	$archivo_cabecera_tmp=$_GET["archivo_cabecera_tmp"];
	$archivo_detalle_tmp=$_GET["archivo_detalle_tmp"];
	
	$formapago=0;
	
	$query_tabla="SELECT * FROM mantenedor WHERE tabla='$archivo_cabecera'";
	$rs_tabla=mysql_query($query_tabla);
	if ( 0 < mysql_num_rows($rs_tabla) ) {
		$id_tab=mysql_result($rs_tabla,0,"id");
	} else {
		$id_tab=0;
	}	

	//========================================
	//        GRABA NUEVO DOCUMENTO
	//========================================
	if ( $accion=="nuevodoc" or $accion=="cargapedido" ) {
		
		if ( $archivo_cabecera=="ncred" and $codref<>4 ) {
			$dice=$_GET["dice"];
			$debedecir=$_GET["debedecir"];
			$query_operacion = " INSERT INTO $archivo_cabecera ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, ";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, codfactura, codref, dice, debedecir )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, $numfactura, $codref, '$dice', '$debedecir' )";					
		} 
		if ( $archivo_cabecera=="ncred" and $codref==4 ) {
			$dice=$_GET["dice"];
			$debedecir=$_GET["debedecir"];
			$query_operacion = " INSERT INTO $archivo_cabecera ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, ";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, codfactura, codref, dice, debedecir )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, $numfactura, $codref, '$dice', '$debedecir' )";					
		} 
		if ( $archivo_cabecera=="ndebito" and ( $codref==2 or $codref==3 ) ) {
			$query_operacion = " INSERT INTO $archivo_cabecera ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, ";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, codfactura, codref )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, $numfactura, $codref )";					
		} 
		if ( $archivo_cabecera=="ndebito" and $codref==1 ) {
			$query_operacion = " INSERT INTO $archivo_cabecera ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, ";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, guia, codref )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, $numfactura, $codref )";					
		} 
		if ( $archivo_cabecera=="guias" ) {		/*
			if ( $codtraslado==5 ) {
				$codcliente=1;
				$coddireccion=1;
				$codvendedor=1;
			}		*/			
			$query_operacion = " INSERT INTO $archivo_cabecera ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, ";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, codfactura, codtraslado, tipodespacho, anulado )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion$comentario', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, $numfactura, $codtraslado, $tipodespacho, $ope_guia )";					
		}
		$rs_operacion=mysql_query($query_operacion);
		$coddoc=mysql_insert_id();
		
		$query_tmp="SELECT * FROM $archivo_detalle_tmp WHERE coddoc='$coddoctmp' ORDER BY numlinea ASC";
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
			
			$sel_insertar =" INSERT INTO $archivo_detalle (coddoc,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, cod_impto,por_impto,ret_impto) ";
			$sel_insertar.=" VALUES ('$coddoc','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe',$dcto, $bodega, '$glosa',$cod_impto,$por_impto,$ret_impto)";
			$rs_insertar=mysql_query($sel_insertar);
			
			if ( $archivo_cabecera=='guias' ) {
				if ( 1==param( 'emiteguia', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
				}			
			}	
			if ( $archivo_cabecera=='ncred' ) {
				if ( 1==param( 'notacredito', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
				}			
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
		
		$mondesc = $dctodoc;			
		$subtot  = $baseimp - $mondesc;
//		$subtot  = round( $subtot, 0 );	
		if ( $baseimp==0 ) {
			$subtot=0;
		}
		
		$totiva = ( $subtot * $iva ) / 100;
//		$totiva = round( $totiva, 0 );		
		
		//========================================================
		//  AJUSTE DEL PESO
		//========================================================
		$MontoTotalD = number_format( $subtot + $totiva,0,",","");
		$subtot = ($MontoTotalD*100)/119;
		$subtot = number_format( $subtot, 0,",","" );
		$totiva = $MontoTotalD - $subtot;		
		//========================================================
		
		if ( $archivo_cabecera=='guias' )   { $tipo_dte='52'; }
		if ( $archivo_cabecera=='ncred' )   { $tipo_dte='61'; }
		if ( $archivo_cabecera=='ndebito' ) { $tipo_dte='56'; }

		$sel_act="UPDATE $archivo_cabecera SET totaldoc=$subtot+$totiva+$subtot_excento, tipodte='$tipo_dte', estado=0 WHERE coddoc=$coddoc";
		$rs_act=mysql_query($sel_act);
		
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
		
		if ( $rs_operacion and $rs_insertar and $rs_act ) { 

			if ( $tipo_dte=='61' ) {
				$query_operacion = " SELECT codref FROM $archivo_cabecera WHERE coddoc=$coddoc ";
				$rs_codref = mysql_query( $query_operacion );
				$codref = mysql_result( $rs_codref, 0, "codref" );
				if ( $codref==4 ) {  // codref==4 Anula Boleta electronica de la Referencia
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" UPDATE librodiario SET enviada='8' WHERE numdoc=$numfactura ";
					$rs_insertar=mysql_query($sel_insertar);
					
					$sel_insertar =" INSERT INTO librodiario ";
					$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, ";
					$sel_insertar.="   totaliva, total, local, tipo, rutdoc, rznsoc ) ";
					$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
					$rs_insertar=mysql_query($sel_insertar);
				}
				if ( $codref==2 ) {  // codref==2 Corrige Texto del Documento de Referencia
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" INSERT INTO librodiario ";
					$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, ";
					$sel_insertar.="   totalneto, totaliva, total, local, tipo, rutdoc, rznsoc ) ";
					$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, 0, 0, 0, 0, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
					$rs_insertar=mysql_query($sel_insertar);
				}
				if ( $codref==1 or $codref==3 or $codref==5 ) {   	// codref==1 Anula Documento de Referencia
																	// codref==3 Corrige Montos factura electronica
																	// codref==5 Corrige Montos boleta electronica
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" INSERT INTO librodiario ";
					$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, ";
					$sel_insertar.="   totaliva, total, local, tipo, rutdoc, rznsoc ) ";
					$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
					$rs_insertar=mysql_query($sel_insertar);
				}
			}
			
			if ( $tipo_dte=='52' ) {
				
				$tipooper=$_GET["codtraslado"];
				$tipodespacho=$_GET["tipodespacho"];
			
				//===================================================
				//     SI ES UNA GUIA ANULADA LA OPERACION ES 2
				//===================================================
				$operacion=1;
				if ( $ope_guia==2 ) { $operacion=2; }	
			
				//================================================
				//         ACTUALIZA EL LIBRO DE GUIAS
				//================================================
				$sel_insertar =" INSERT INTO libro_guias ";
				$sel_insertar.=" ( id, fecha, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, local, ";
				$sel_insertar.="   tipo, numdoc, operacion, tipooper, rutdoc, rznsoc, mntmodificado, tpodocref, foliodocref, fchdocref, TasaImp, anulado ) ";
				$sel_insertar.=" VALUES ";
				$sel_insertar.=" ( '', '$fecha', '$tipo_dte', '$coddoc', 0, $subtot_excento, $subtot, $totiva, $subtot+$totiva, $local,  ";
				$sel_insertar.="  'G', 0, $operacion, $tipooper, '$rut_cliente', '$nombre_cliente', 0, 0, 0, '000-00-00', $iva, $ope_guia  ) ";
				$rs_insertar=mysql_query($sel_insertar);
			}
			
			if ( $tipo_dte=='56' ) {
				$query_operacion = " SELECT codref FROM $archivo_cabecera WHERE coddoc=$coddoc ";
				$rs_codref = mysql_query( $query_operacion );
				$codref = mysql_result( $rs_codref, 0, "codref" );
				if ( $codref==1 or $codref==2 ) {  // codref==2 Corrige Texto del Documento de Referencia; codref==1 Anula Documento de Referencia
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" INSERT INTO librodiario ";
					$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, ";
					$sel_insertar.="   totaliva, total, local, tipo, rutdoc, rznsoc ) ";
					$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, 0, 0, 0, 0, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
					$rs_insertar=mysql_query($sel_insertar);
				}
				if (  $codref==3 ) {   // codref==3 Corrige Montos
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" INSERT INTO librodiario ";
					$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, ";
					$sel_insertar.="   totaliva, total, local, tipo, rutdoc, rznsoc ) ";
					$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
					$rs_insertar=mysql_query($sel_insertar);
				}
			}
			
			?><script>
				alert ("El dcoumento ha sido grabado correctamente ...");
				location.href='../../fm.php?p=<? echo $id_tab;?>';
			</script><?		
		}	
	}

	//========================================
	//   GRABA LA MODIFICACION DEL DOCUMENTO
	//========================================
	if ($accion=="modifica") {
	
		if ( $archivo_cabecera=="ncred" ) {
			$dice=$_GET["dice"];
			$debedecir=$_GET["debedecir"];
			$act_fac = " UPDATE $archivo_cabecera SET ";
			$act_fac.= " observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor', codref=$codref, ";
			$act_fac.= " fecha='$fecha', iva='$iva', codtransporte='$transportec', codformapago='$formaopagoc', tipodoc='$tipoguia', descuentototal=$dctodoc, local=$local, ";
			$act_fac.= " dice='$dice', debedecir='$debedecir' ";
			$act_fac.= " WHERE coddoc='$coddoc'";
		}	
		if ( $archivo_cabecera=="ndebito" ) {
			$act_fac = " UPDATE $archivo_cabecera SET ";
			$act_fac.= " observacion='$observacion', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor', codref=$codref, ";
			$act_fac.= " fecha='$fecha', iva='$iva', codtransporte='$transportec', codformapago='$formaopagoc', tipodoc='$tipoguia', descuentototal=$dctodoc, local=$local ";
			$act_fac.= " WHERE coddoc='$coddoc'";
		}	
		if ( $archivo_cabecera=="guias" ) {	
			$act_fac = " UPDATE $archivo_cabecera SET ";
			$act_fac.= " observacion='$observacion$comentario', codcliente='$codcliente', coddir='$coddireccion', codvendedor='$codvendedor', codtraslado=$codtraslado, tipodespacho=$tipodespacho, ";
			$act_fac.= " fecha='$fecha', iva='$iva', codtransporte='$transportec', codformapago='$formaopagoc', tipodoc='$tipoguia', descuentototal=$dctodoc, local=$local, anulado=$ope_guia ";
			$act_fac.= " WHERE coddoc='$coddoc'";
		}
		$rs_fac=mysql_query($act_fac);
		$sel_lineas = "SELECT codigo, codfamilia, cantidad, bodega FROM $archivo_detalle WHERE coddoc='$coddoc' order by numlinea";
		$rs_lineas = mysql_query($sel_lineas);

		$contador=0;
		while ($contador < mysql_num_rows($rs_lineas)) {
			$codigo=mysql_result($rs_lineas,$contador,"codigo");
			$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
			$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
			$bodega=mysql_result($rs_lineas,$contador,"bodega");

			if ( $archivo_cabecera=='guias' ) {
				if ( 1==param( 'emiteguia', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
				}				
			}	
			if ( $archivo_cabecera=='ncred' ) {
				if ( 1==param( 'notacredito', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
				}				
			}	

			$contador++;
		}
		$sel_borrar = "DELETE FROM $archivo_detalle WHERE coddoc='$coddoc'";
		$rs_borrar = mysql_query($sel_borrar);
		$sel_lineastmp = "SELECT * FROM $archivo_detalle_tmp WHERE coddoc='$coddoctmp' ORDER BY numlinea ASC";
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
		
			$sel_insert = " INSERT INTO $archivo_detalle (coddoc,numlinea,codigo,codfamilia,cantidad,precio,importe, dcto, bodega, glosa, cod_impto, por_impto, ret_impto ) VALUES ";
			$sel_insert.= "( '$coddoc','','$codigo','$codfamilia','$cantidad','$precio','$importe', $dcto, $bodega, '$glosa', $cod_impto, $por_impto, $ret_impto )";
			$rs_insert = mysql_query($sel_insert);	
			
			if ( $archivo_cabecera=='guias' ) {
				if ( 1==param( 'emiteguia', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'RESTA', $cantidad );			
				}					
			}	
			if ( $archivo_cabecera=='ncred' ) {
				if ( 1==param( 'notacredito', 'estado' ) ) {
					cambia_stock($codigo, $bodega, 'SUMA', $cantidad );			
				}				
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
//		$subtot = round( $subtot, 0 );		
		if ( $baseimp==0 ) {
			$subtot=0;
		}
		
		$totiva = ( $subtot * $iva ) / 100;
//		$totiva = round( $totiva, 0 );			
		
		//========================================================
		//  AJUSTE DEL PESO
		//========================================================
		$MontoTotalD = number_format( $subtot + $totiva,0,",","");
		$subtot = ($MontoTotalD*100)/119;
		$subtot = number_format( $subtot, 0,",","" );
		$totiva = $MontoTotalD - $subtot;		
		//========================================================

		if ( $archivo_cabecera=='guias' )   { $tipo_dte='52'; }
		if ( $archivo_cabecera=='ncred' )   { $tipo_dte='61'; }
		if ( $archivo_cabecera=='ndebito' ) { $tipo_dte='56'; }		
		
		$sel_act="UPDATE $archivo_cabecera SET totaldoc=$subtot+$totiva+$subtot_excento, estado=0 WHERE coddoc=$coddoc";
		$rs_act=mysql_query($sel_act);
		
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

		if ($rs_fac and $rs_insert and $rs_act ) { 
		
			if ( $tipo_dte=='61' ) {
				$query_operacion = " SELECT codref FROM $archivo_cabecera WHERE coddoc=$coddoc ";
				$rs_codref = mysql_query( $query_operacion );
				$codref = mysql_result( $rs_codref, 0, "codref" );
				if ( $codref==2 ) {  // codref==2 Corrige Textos del Documento de Referencia
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" SELECT * FROM librodiario WHERE coddocumento='$coddoc' and tipodocumento=61 ";
					$rs_insertar=mysql_query($sel_insertar);
					if ( 0 < mysql_num_rows($rs_insertar) ) {
						$sel_insertar =" UPDATE librodiario SET ";
						$sel_insertar.=" fecha='$fecha', fecha_libro='$fecha', tipodocumento='$tipo_dte', coddocumento='$coddoc', codformapago=$formapago, totalexento=0, ";
						$sel_insertar.=" totalneto=0, totaliva=0, total=0, local=$local, rutdoc='$rut_cliente', rznsoc='$nombre_cliente' ";
						$sel_insertar.=" WHERE coddocumento='$coddoc' and tipodocumento=61 ";
						$rs_insertar=mysql_query($sel_insertar);
					} else {
						$sel_insertar =" INSERT INTO librodiario ";
						$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, ";
						$sel_insertar.="   total, local, tipo, rutdoc, rznsoc ) ";
						$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, 0, 0, 0, 0, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
						$rs_insertar=mysql_query($sel_insertar);
					}	
				}
				if ( $codref==5 or $codref==4 or $codref==3 or $codref==1 ) {  // codref==4 anula documento; codref==3 Corrige Montos; codref==1 Anula Documento de Referencia
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" SELECT * FROM librodiario WHERE coddocumento='$coddoc' and tipodocumento=61 ";
					$rs_insertar=mysql_query($sel_insertar);
					if ( 0 < mysql_num_rows($rs_insertar) ) {
						$sel_insertar =" UPDATE librodiario SET ";
						$sel_insertar.=" fecha='$fecha', fecha_libro='$fecha', tipodocumento='$tipo_dte', coddocumento='$coddoc', codformapago=0, totalexento=$subtot_excento, ";
						$sel_insertar.=" totalneto=$subtot, totaliva=$totiva, total=$subtot+$totiva+$subtot_excento, local=$local, rutdoc='$rut_cliente', rznsoc='$nombre_cliente' ";
						$sel_insertar.=" WHERE coddocumento='$coddoc' and tipodocumento=61 ";
						$rs_insertar=mysql_query($sel_insertar);
					} else {
						$sel_insertar =" INSERT INTO librodiario ";
						$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, ";
						$sel_insertar.="   local, tipo, rutdoc, rznsoc ) ";
						$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
						$rs_insertar=mysql_query($sel_insertar);
					}	
				}
			}
			
			if ( $tipo_dte=='56' ) {
				$query_operacion = " SELECT codref FROM $archivo_cabecera WHERE coddoc=$coddoc ";
				$rs_codref = mysql_query( $query_operacion );
				$codref = mysql_result( $rs_codref, 0, "codref" );
				if ( $codref==2 or $codref==1 ) {  // codref==2 Corrige Textos del Documento de Referencia; codref==1 Anula Documento de Referencia
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" SELECT * FROM librodiario WHERE coddocumento='$coddoc' and tipodocumento=56 ";
					$rs_insertar=mysql_query($sel_insertar);
					if ( 0 < mysql_num_rows($rs_insertar) ) {
						$sel_insertar =" UPDATE librodiario SET ";
						$sel_insertar.=" fecha='$fecha', fecha_libro='$fecha', tipodocumento='$tipo_dte', coddocumento='$coddoc', codformapago=$formapago, totalexento=0, ";
						$sel_insertar.=" totalneto=0, totaliva=0, total=0, local=$local, rutdoc='$rut_cliente', rznsoc='$nombre_cliente' ";
						$sel_insertar.=" WHERE coddocumento='$coddoc' and tipodocumento=56 ";
						$rs_insertar=mysql_query($sel_insertar);
					} else {
						$sel_insertar =" INSERT INTO librodiario ";
						$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, ";
						$sel_insertar.="   totaliva, total, local, tipo, rutdoc, rznsoc ) ";
						$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, 0, 0, 0, 0, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
						$rs_insertar=mysql_query($sel_insertar);
					}	
				}
				if ( $codref==3 OR $codref==4 ) {  // codref==3 Corrige Montos; 
					//================================================
					//     ACTUALIZA EL LIBRO DIARIO DE VENTAS
					//================================================
					$sel_insertar =" SELECT * FROM librodiario WHERE coddocumento='$coddoc' and tipodocumento=56 ";
					$rs_insertar=mysql_query($sel_insertar);
					if ( 0 < mysql_num_rows($rs_insertar) ) {
						$sel_insertar =" UPDATE librodiario SET ";
						$sel_insertar.=" fecha='$fecha', fecha_libro='$fecha', tipodocumento='$tipo_dte', coddocumento='$coddoc', codformapago=0, totalexento=$subtot_excento, ";
						$sel_insertar.=" totalneto=$subtot, totaliva=$totiva, total=$subtot+$totiva+$subtot_excento, local=$local, rutdoc='$rut_cliente', rznsoc='$nombre_cliente' ";
						$sel_insertar.=" WHERE coddocumento='$coddoc' and tipodocumento=56 ";
						$rs_insertar=mysql_query($sel_insertar);
					} else {
						$sel_insertar =" INSERT INTO librodiario ";
						$sel_insertar.=" ( id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, ";
						$sel_insertar.="   total, local, tipo, rutdoc, rznsoc ) ";
						$sel_insertar.=" VALUES ( '', '$fecha', '$fecha', '$tipo_dte', '$coddoc', 0, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local, 'V', '$rut_cliente', '$nombre_cliente' ) ";
						$rs_insertar=mysql_query($sel_insertar);
					}	
				}

			}
			
			if ( $tipo_dte=='52' ) {
				//===================================================
				//     SI ES UNA GUIA ANULADA LA OPERACION ES 2
				//===================================================
				
				$tipooper=$_GET["codtraslado"];
				$tipodespacho=$_GET["tipodespacho"];
				
				$operacion=1;
				if ( $ope_guia==2 ) { $operacion=2; }		
			
				//================================================
				//     ACTUALIZA EL LIBRO DE GUIAS
				//================================================
				$sel_insertar =" SELECT * FROM libro_guias WHERE coddocumento='$coddoc' and tipodocumento=52 ";
				$rs_insertar=mysql_query($sel_insertar);
				if ( 0 < mysql_num_rows($rs_insertar) ) {
					$sel_insertar =" UPDATE libro_guias SET ";
					$sel_insertar.=" fecha='$fecha', tipodocumento='$tipo_dte', coddocumento='$coddoc', codformapago=$formapago, totalexento=$subtot_excento, ";
					$sel_insertar.=" totalneto=$subtot, totaliva=$totiva, total=$subtot+$totiva, local=$local, ";
					$sel_insertar.=" tipo='G', tipooper=$tipooper, rutdoc='$rut_cliente', rznsoc='$nombre_cliente', anulado=$ope_guia, operacion=$operacion ";
					$sel_insertar.=" WHERE coddocumento='$coddoc' and tipodocumento=52 ";
					$rs_insertar=mysql_query($sel_insertar);
				} else {
					$sel_insertar =" INSERT INTO libro_guias ";
					$sel_insertar.=" ( id, fecha, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, total, local, ";
					$sel_insertar.="   tipo, numdoc, operacion, tipooper, rutdoc, rznsoc, mntmodificado, tpodocref, foliodocref, ";
					$sel_insertar.="   fchdocref, TasaImp, anulado ) ";
					$sel_insertar.=" VALUES ";
					$sel_insertar.=" ( '', '$fecha', '$tipo_dte', '$coddoc', 0, $subtot_excento, $subtot, $totiva, $subtot+$totiva+$subtot_excento, $local,  ";
					$sel_insertar.="  'G', 0, $operacion, $tipooper, '$rut_cliente', '$nombre_cliente', 0, 0, 0, '000-00-00', $iva, $ope_guia  ) ";
					$rs_insertar=mysql_query($sel_insertar);
				}	
			}
			?><script>
				alert ( "El dcoumento ha sido grabado correctamente ..." );
				location.href='../../fm.php?p=<? echo $id_tab;?>';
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
