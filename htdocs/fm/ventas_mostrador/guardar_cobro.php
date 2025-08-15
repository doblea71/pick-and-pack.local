<? 
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");		
	require_once ("../funciones/trae_parametros.php");		
	
//	require_once ("../funciones/ticket_esc_encaja.php");		
//	$aaaa=imprime_ticket_esc( 2, 1 );	
	
	$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
	$caf_sii = fwrite( $logfm, "Guardar_cobro.php ---> Ingreso a Guardar Cobro ...\r" );
	fclose($logfm);		
	
	//======================================================
	//  INDICADOR SI LA COMPRA ES CON FACTURA, BOLETA o REDBANC
	//======================================================
	$bolfact=$_POST["bolfact"];
	//======================================================

	$codfactura=$_POST["codfactura2"];
	$numboleta=$_POST["numboleta"];
			
	//======================================================
	//                  SE GRABA LA FACTURA O BOLETA
	//======================================================
	$numeroguia=$_POST["numeroguia"];
	$codpedido=$_POST["codpedido"];
	$user_j=$_POST["user_j"];
	$codfacturatmp=$_POST["codfacturatmp"];
	$codvendedor=valida_caracteres($_POST["codvendedor"]);
	$coddireccion=valida_caracteres($_POST["coddireccion"]);
	$observacion=valida_caracteres($_POST["observacion"]);
	$dctofactura=$_POST["dctofactura"];
	$fecha=explota($_POST["fecha"]);
	$iva=valida_caracteres($_POST["iva"]);	
	$codcliente=$_POST["codcliente"];	
	$formapago=$_POST["formapago"];
	$cuotas=$_POST["cuotas"];

	$local=$_POST["local"];
	//$local = param( 'numerodelocal', 'valor' );
	
	$comentario=$_POST["comentario"]."- (Guia $numeroguia - Pedido $codpedido)";
	
	$contacto=$_POST["contacto"];
	$total_apagar=$_POST["apagar"];

	$paginasfactura=1; 
	$preciofinal=0; 
	
	$FilasDetalleFactura = param( 'FilasDetalleFactura', 'valor' );
	
	//===========================================================
	//  SE ELIMINA EL "." EN EL VALOR A PAGAR
	//===========================================================
	$total_apagar = str_replace( ".", "", $total_apagar );	
	$totalventa=$dctofactura+$total_apagar;
	
	//===========================================================
	//   SE CALCULA EL VALOR DEL DCTO EN %
	//===========================================================
	$porc_dcto_total = ($dctofactura/$totalventa) * 100;

	//===========================================================
	//   SE CALCULA EL MONTO DEL DESCUENTO EN PESOS SIN IVA
	//===========================================================
	if ( $bolfact=='f' ) {
		$dctofactura =  ($dctofactura*100) / 119;
	}
		
	while ( $paginasfactura>0 ) {
		
		$mondesc=0;
		$query_operacion = " INSERT INTO facturas ";
		$query_operacion.= " (codfactura, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas, local, codfactmp, contactof, comentario)";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ('', '$formapago', '$fecha', '$iva', '$codcliente', '$coddireccion', $codvendedor, '0', '0', '$observacion', $mondesc, '$cuotas', $local, $codfacturatmp, '$contacto', '$comentario' )";					
		$rs_operacion=mysql_query($query_operacion);
		$codfactura=mysql_insert_id();

		if ($paginasfactura==1) {
			//=================================================
			// CALCULA EL NUMERO DE PAGINAS DE LA FACTURA
			//=================================================
			$query_tmp="SELECT * FROM factulineatmp WHERE codfactura='$codfacturatmp' ORDER BY numlinea ASC";
			$rs_tmp=mysql_query($query_tmp);
			$contador=0;
			
			$numeroprod=mysql_num_rows($rs_tmp);
			$numeropaginas = intval( $numeroprod/$FilasDetalleFactura );
			$numeropaginas_resto = $numeroprod % $FilasDetalleFactura ;
				
			if( $numeropaginas_resto>0 ) {
				$numeropaginas = $numeropaginas + 1;
			}							
		}	
		$totalconiva=0;
		$baseimponible=0;
		$subtot_excento=0;
		$cuentafilas=0;
		$tot_impto=0;
			
		while ( $contador<$numeroprod AND $cuentafilas<$FilasDetalleFactura ) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
			$precio=mysql_result($rs_tmp,$contador,"precio");
			$pre_iva=mysql_result($rs_tmp,$contador,"pre_iva");
			$importe=mysql_result($rs_tmp,$contador,"importe");
			$importe_iva=mysql_result($rs_tmp,$contador,"importe_iva");
			$dcto=mysql_result($rs_tmp,$contador,"dcto");
			$bodega=mysql_result($rs_tmp,$contador,"bodega");
			$glosa=mysql_result($rs_tmp,$contador,"glosa");			
			
			$descripcion_cod=str_replace( '"', "@", $glosa);
			$glosa=str_replace( "'", "¬", $descripcion_cod);			
			
			//PARA MANEJO DE IMPUESTOS ADICIONALES
			$cod_impto=mysql_result($rs_tmp,$contador,"cod_impto");
			$por_impto=mysql_result($rs_tmp,$contador,"por_impto");
			$ret_impto=mysql_result($rs_tmp,$contador,"ret_impto");			
			
			$sel_insertar =" INSERT INTO factulinea ";
			$sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega, pre_iva, importe_iva, glosa,cod_impto,por_impto,ret_impto) ";
			$sel_insertar.=" VALUES "; 
			$sel_insertar.=" ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto', $bodega, '$pre_iva', $importe_iva, '$glosa',$cod_impto,$por_impto,$ret_impto)";
			$rs_insertar=mysql_query($sel_insertar);		

/*
			$sel_insertar =" INSERT INTO factulinea ";
			$sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega, pre_iva, importe_iva, glosa ) ";
			$sel_insertar.=" VALUES "; 
			$sel_insertar.=" ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto', $bodega, '$pre_iva', $importe_iva, '$glosa' )";
			$rs_insertar=mysql_query($sel_insertar);		
*/			
			if ( 1==param( 'boletaencaja', 'estado' ) ) {
				cambia_stock( $codigo, $bodega, 'RESTA', $cantidad );			
			}			

			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codigo ";
			$rs_articulos=mysql_query($sel_articulos);
			$excento=mysql_result($rs_articulos,0,"excento");
			if ( $excento==1 ) {
				//=============================================================
				//	ACUMULA TOTAL EXCENTO PRECIO CON IVA
				//=============================================================
				$subtot_excento = $subtot_excento + ( $cantidad * $pre_iva );	
				
			} else {
				//=============================================================
				//	ACUMULA TOTAL NETO
				//=============================================================
				$baseimponible = $baseimponible + ( $cantidad * $precio );		
				//=============================================================
				//	ACUMULA TOTAL CON IVA
				//=============================================================
				$totalconiva = $totalconiva + $importe_iva;				
			}			
			
/*			PARA MANEJO DE IMPUESTOS ADICIONALES			
			//=============================================================
			//	ACUMULA IMPUESTOS ADICIONALES
			//=============================================================
			if ( $cod_impto>0 ) {
				$tot_impto = $tot_impto + ( ( $importe * $por_impto ) / 100 );
			}			
*/
			
			$contador++;
			$cuentafilas++;
		}
		
		if ( $bolfact=='f' ) {
		
			//==============================================
			//  CALCULAMOS PRECIO NETO MENOS DESCUENTO
			//==============================================
			$mondesc = ( $baseimponible * $porc_dcto_total ) / 100 ;
			$subtot = $baseimponible  - $mondesc;
			
			//==============================================
			//  CALCULAMOS TOTAL EXCENTO MENOS DESCUENTO
			//==============================================
			$subtot_excento = $subtot_excento - ( ( $subtot_excento * $porc_dcto_total ) / 100 );
			
			//==============================================
			//  CALCULAMOS EL MONTO DEL IVA
			//==============================================
			$totiva = ( $subtot * $iva ) / 100;
			//$totiva = round( $totiva, 0 );
			
			//==============================================
			// CALCULA TIPO DTE
			//==============================================
			if ( $subtot>0 ) {
				$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
			} else {
				$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
				$subtot=0;
			}		

			//==============================================
			//  CALCULAMOS EL TOTAL
			//==============================================
			$totaltotal = $subtot + $totiva + $subtot_excento;		
				
			$sel_act="UPDATE facturas SET totalfactura=$totaltotal, descuentototal=$mondesc, tipodte=$Tipo_de_DTE WHERE codfactura=$codfactura";
			$rs_act=mysql_query($sel_act);
		}
		
		if ( $bolfact=='b' ) {

			//======================================
			//  Calculo decuento por %
			//==============================================
			$mondesc = ( $totalconiva * $porc_dcto_total ) / 100 ;
			$subtot_excento = $subtot_excento - ( ( $subtot_excento * $porc_dcto_total ) / 100 );
			
			//======================================
			//  CALCULAMOS EL NETO
			//======================================
			$baseneto = ( ( $totalconiva - $mondesc )  * 100 ) / 119;

			//======================================
			//  CALCULAMOS EL TOTAL
			//======================================
			$totaltotal = $totalconiva  - $mondesc + $subtot_excento;
			//$subtot = number_format( $baseneto, 0, "", "" );
			$subtot = $baseneto;
			
			//======================================
			//  CALCULAMOS EL IVA
			//======================================
			//$totiva = number_format( ( $baseneto * $iva ) / 100, 0, "", "" );		
			$totiva = ( $baseneto * $iva ) / 100;
			
			//===========================================		
			// CALCULA TIPO DTE
			//===========================================		
			if ( $totalconiva>0 ) {
				$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
			} else {
				$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
				$subtot=0;
			}		
				
			if ($contador < mysql_num_rows($rs_tmp)) {
				$paginasfactura++;
			} else {
				$paginasfactura=0;
			}			
			
			//====================================================
			//   SI ES BOLETA ELECTRONICA...
			//====================================================
			if ( 1==param( 'boleta_electronica', 'estado' ) ) {
				$sel_act="UPDATE facturas SET totalfactura=$totaltotal+$subtot_excento, descuentototal=$mondesc, tipodte=39, observacion='boleta', boleta=0, numfacturaimpresa=0, estado=0  WHERE codfactura=$codfactura";
				$rs_act=mysql_query($sel_act);
			} else {
				$sel_act="UPDATE facturas SET totalfactura=$totaltotal, tipodte=35, descuentototal=$mondesc, observacion='boleta', boleta=$numboleta, estado=0  WHERE codfactura=$codfactura";
				$rs_act=mysql_query($sel_act);

				$sel_act="UPDATE numeroboletas SET boleta=$numboleta+1 ";
				$rs_act=mysql_query($sel_act);				
			}	
				
		}	
		
		if ( $bolfact=='t' ) {

			//======================================
			//  Calculo decuento por %
			//==============================================
			$mondesc = ( $totalconiva * $porc_dcto_total ) / 100 ;
			$subtot_excento = $subtot_excento - ( ( $subtot_excento * $porc_dcto_total ) / 100 );
			
			//======================================
			//  CALCULAMOS EL NETO
			//======================================
			$baseneto = ( ( $totalconiva - $mondesc )  * 100 ) / 119;

			//======================================
			//  CALCULAMOS EL TOTAL
			//======================================
			$totaltotal = $totalconiva  - $mondesc + $subtot_excento;
			$subtot = number_format( $baseneto, 0, "", "" );
			//$subtot = $baseneto;
			
			//======================================
			//  CALCULAMOS EL IVA
			//======================================
			$totiva = number_format( ( $baseneto * $iva ) / 100, 0, "", "" );		
			//$totiva = ( $baseneto * $iva ) / 100;		
					
				
			if ($contador < mysql_num_rows($rs_tmp)) {
				$paginasfactura++;
			} else {
				$paginasfactura=0;
			}			
			
			$sel_act="UPDATE facturas SET totalfactura=$totaltotal, descuentototal=$mondesc, tipodte=40 WHERE codfactura=$codfactura";
			$rs_act=mysql_query($sel_act);	
				
		}
		
		if ($contador < mysql_num_rows($rs_tmp)) {
			$paginasfactura++;
		} else {
			$paginasfactura=0;
		}			

		//================================================
		//         BUSCA RUT DEL CLIENTE
		//================================================
		$busca_rut = " SELECT * FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
		$rs_busca_rut=mysql_query($busca_rut);
		if ( mysql_num_rows($rs_busca_rut) > 0 ) {
			$rut_cliente=mysql_result($rs_busca_rut,0,"nif");
			$nombre_cli=mysql_result($rs_busca_rut,0,"nombre");
		} else {
			$rut_cliente='';
			$nombre_cli='';
		}		
		
		if ( $bolfact=='f' ) {
			//=========================================================================
			// REGISTRA LA FACTURA EN EL LIBRO DIARIO
			// QUEDA EN ESTADO 0, LUEGO CUANDO ES ENVIADA Y ACEPTADA OK
			// CAMBIA A ESTADO 1 ACEPTADA POR SII
			//=========================================================================
			$sel_insert2 = " INSERT INTO librodiario ";
			$sel_insert2.= " ( id,    codfactmp, fecha, fecha_libro, tipodocumento,  coddocumento, codformapago,      total,  local, tipo, totalneto,  totaliva,     totalexento, rutdoc, rznsoc ) ";
			$sel_insert2.= " VALUES ";
			$sel_insert2.= " ( '', $codfacturatmp, '$fecha', '$fecha',  $Tipo_de_DTE, '$codfactura', '$formapago', '$totaltotal', $local,  'V',   $subtot, $totiva, $subtot_excento, '$rut_cliente', '$nombre_cli' ) ";
			$rs_insert2 = mysql_query($sel_insert2);
		}	
		if ( $bolfact=='b' ) {
			//=============================================================
			//   SI ES BOLETA ELECTRONICA SE GUARDA EN LIBRO DE BOLETAS
			//=============================================================
			if ( 1==param( 'boleta_electronica', 'estado' ) ) {
				$sel_insert2 = " INSERT INTO librodiario ";
				$sel_insert2.= " ( id, enviada,  codfactmp, fecha, fecha_libro, tipodocumento,  coddocumento, codformapago,         total,  local, tipo, totalneto, totaliva,     totalexento, numdoc,         rutdoc,  rznsoc ) ";
				$sel_insert2.= " VALUES ";
				$sel_insert2.= " ( '', 1, $codfacturatmp,  '$fecha',  '$fecha',            39, '$codfactura', '$formapago', $totaltotal+$subtot_excento, $local,  'V',   $subtot,  $totiva, $subtot_excento,      0, '$rut_cliente', '$nombre_cli' ) ";
				$rs_insert2 = mysql_query($sel_insert2);
			} else {
				$sel_insert2 = " INSERT INTO librodiario ";
				$sel_insert2.= " ( id,     enviada,  codfactmp,    fecha, fecha_libro, tipodocumento,  coddocumento, codformapago,         total,  local, tipo, totalneto, totaliva,     totalexento, numdoc, rutdoc, rznsoc ) ";
				$sel_insert2.= " VALUES ";
				$sel_insert2.= " ( '', 1, $codfacturatmp, '$fecha',    '$fecha',            35, '$codfactura', '$formapago', $totaltotal, $local,  'V',   $subtot,  $totiva, $subtot_excento, $numboleta, '$rut_cliente', '$nombre_cli' ) ";
				//=================================================================
				// $rs_insert2 = mysql_query($sel_insert2);
				// NO SE GUARDAN LAS BOLETAS MANUALES EN EL LIBRO DIARIO
				// PORQUE SE INGRESA COMO RANGO AL FINAL DEL DIA
				//=================================================================
			}	
			//=============================================================
			//   SI ES BOLETA CON PAGO CREDITO O CHECQUES
			//   SE REGISTRA EN BOLETAS IMPAGAS
			//=============================================================
			// Operacion=1 	 ; Inser de factura nueva
			// Operacion=2 	 ; Update de factura
			// Operacion=3	 ; Ingreso de un pago factura	
			// Operacion=4	 ; Update de un pago factura	
			// Estado_pago=0 ; Factura impaga
			// Estado_pago=1 ; Factura con algun abono
			// Estado_pago=2 ; Factura pagada
			// Operacion=11	 ; Inser de boleta nueva
			// Operacion=12	 ; Update de boleta
			// Operacion=13	 ; Ingreso de un pago boleta	
			// Operacion=14	 ; Update de un pago boleta	
			// Estado_pago=10 ; Boleta impaga
			// Estado_pago=11 ; Boleta con algun abono
			// Estado_pago=12 ; Boleta pagada
			//================================================	
			
		}	
		if ( $formapago == 99 ) {
				$sel_pag_cob =" INSERT INTO pagos_saldos ( id, fecha_de_ingreso, operacion, estado_pago, cod_factura, num_factura, ";
				$sel_pag_cob.=" cod_cliente, rut_cliente, nom_cliente, monto_abono_coniva, monto_doc_coniva, saldo_impago, cod_formapago, ";
				$sel_pag_cob.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones ) ";
				$sel_pag_cob.=" VALUES ( '', '$fecha', 11, 10, '$codfactura', $numboleta, ";
				$sel_pag_cob.=" $codcliente, '$rut_cliente', '$nombre_cli', 0, $totaltotal+$subtot_excento, $totaltotal+$subtot_excento, $formapago, ";
				$sel_pag_cob.=" '0000-00-00', $user_j, $codvendedor, 'Ingreso Boleta Credito' ) ";
				$rs_pag_cob=mysql_query($sel_pag_cob);
			}
	}	

	//============================================
	//            SE GRABA EL COBRO
	//============================================
	$importe=$_POST["importe"];
	$importevale=$_POST["importevale"];
	$importe=$importe-$importevale;
	$numdocumento=$_POST["numdocumento"];
	$formapago=$_POST["formapago"];
	$nombre_cliente=$_POST["nombre_cliente"];
	$banco1=strtoupper($_POST["banco1"]);
	$apagar=number_format($_POST["apagar"],0,"","");

	$numdocumento=$_POST["numdocumento"];
	$monto1=$_POST["monto1"];
	$fechacobro=explota($_POST["fechacobro"]);	
	
	$numdocumento2=$_POST["numdocumento2"];
	$monto2=$_POST["monto2"];
	$fcobro2=explota($_POST["fcobro2"]);	
	
	$numdocumento3=$_POST["numdocumento3"];
	$monto3=$_POST["monto3"];
	$fechacobro3=explota($_POST["fechacobro3"]);	

	$sel_insert = " INSERT INTO cobros ";
	$sel_insert.= " (id,codfactura,codcliente,importe,codformapago,numdocumento,fechacobro,observaciones) ";
	$sel_insert.= " VALUES ";
	$sel_insert.= " ('','$codfactura','$codcliente','$importe','$formapago','$numdocumento','$fechacobro','' )";
	$rs_insert = mysql_query($sel_insert);
			
	$sel_comision = "SELECT comision FROM vendedores WHERE codvendedor=$codvendedor LIMIT 1";
	$rs_comision = mysql_query($sel_comision);
	$comision = mysql_result($rs_comision,0,"comision");
	
	//=====================================================
	//  SI LA FORMA DE PAGO ES CON CHEQUE SE REGISTRAN
	//=====================================================
	if ( $formapago==2 ) {
		if ( $numdocumento<>"" AND $monto1<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado, local ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fechacobro', hora, '$formapago','$monto1','$numdocumento', '$codcliente', '$banco1', '$codfactura', 0, $local )";
			$rs_insert = mysql_query($sel_insert);
		}
		if ( $numdocumento2<>"" AND $monto2<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado, local ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fcobro2', hora, '$formapago','$monto2','$numdocumento2', '$codcliente', '$banco1', '$codfactura', 0, $local )";
			$rs_insert = mysql_query($sel_insert);
		}
		if ( $numdocumento3<>"" AND $monto3<>"" ) {
			$sel_insert = " INSERT INTO cheques ";
			$sel_insert.= " ( id, nombre, fecha, hora, tipopago, monto, numdoc, codbeneficiario, banco, codfactura, borrado, local ) ";
			$sel_insert.= " VALUES ";
			$sel_insert.= " ( '', '$nombre_cliente', '$fechacobro3', hora, '$formapago','$monto3','$numdocumento3', '$codcliente', '$banco1', '$codfactura', 0, $local )";
			$rs_insert = mysql_query($sel_insert);
		}			
	}

	if ( $bolfact=='f' ) {
		?><script>
			parent.document.getElementById("bacept").disabled=true;
			parent.document.getElementById("codfactura2").value=<? echo $codfactura?>;
			parent.document.getElementById("pagado").value=<? echo $totaltotal?>;
			parent.document.getElementById("apagar").value=<? echo $totaltotal?>;
			parent.document.getElementById("imprfact").disabled=false;
			parent.document.getElementById("imprfact").style.visibility = "visible";
			parent.document.getElementById("imprfact").focus();
			parent.document.getElementById("imprfact").select();
			parent.document.getElementById("imprticket").disabled=false;
			parent.document.getElementById("bcanc").style.visibility = "hidden";
			parent.document.getElementById("bboleta").style.visibility = "hidden";
		</script>;<?
	}	
	
	if ( $bolfact=='b' ) {
		//=====================================
		//   SE HABILITA BOLETA ELECTRONICA
		//=====================================
		if ( 1==param( 'boleta_electronica', 'estado' ) ) {
			?><script>
				parent.document.getElementById("codfactura2").value=<? echo $codfactura?>;
				parent.document.getElementById("pagado").value=<? echo $totaltotal?>;
				parent.document.getElementById("apagar").value=<? echo $totaltotal?>;
			
				parent.document.getElementById("bboleta").disabled=true;
				parent.document.getElementById("bacept").style.visibility = "hidden";
				parent.document.getElementById("imprfact").style.visibility = "hidden";
				parent.document.getElementById("bcanc").style.visibility = "hidden";
				parent.document.getElementById("imprboleta").style.visibility = "hidden";
				parent.document.getElementById("imprboleta").disabled=false;
				parent.document.getElementById("imprboleta").style.visibility = "visible";
				parent.document.getElementById("imprboleta").focus();
				parent.document.getElementById("imprboleta").select();
				parent.document.getElementById("boletapdf").style.visibility = "hidden";
				parent.document.getElementById("boletapdf").disabled=false;
				parent.document.getElementById("boletapdf").style.visibility = "visible";
				parent.document.getElementById("boletapdf").focus();
				parent.document.getElementById("boletapdf").select();
			</script><?php
		} else {	
			?><script>
				parent.document.getElementById("bacept").style.visibility = "hidden";
				parent.document.getElementById("imprfact").style.visibility = "hidden";
				parent.document.getElementById("bboleta").style.visibility = "hidden";
				parent.document.getElementById("imprfact").style.visibility = "hidden";
				parent.document.getElementById("bcanc").focus();
				parent.document.getElementById("bcanc").select();
			</script>;<?
		}	
		if ( 1==param( 'imprimeboleta', 'estado' ) ) {
			?><script language="javascript">
				miPopup = window.open("../fpdf/imprime_boleta_html.php?codfactura=<? echo $codfactura?>","miwin","width=100,height=100,scrollbars=yes");			
			</script><?php
		}	
	}	
	
	if ( $bolfact=='t' ) {
		if ( 1==param( 'imprimedetalle', 'estado' ) ) {
			
			$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
			$caf_sii = fwrite( $logfm, "guardar_cobro.php ---> Salida ...\r" );
			fclose($logfm);
			
			?><script language="javascript">
				location.href="imprime_ticket.php?codfactura=<? echo $codfactura?>";
			</script><?php
		}
	}
?>
