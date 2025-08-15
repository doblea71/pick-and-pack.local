<?php
	header('Content-Type: text/html; charset=UTF-8');
	include ("../conectar.php"); 

	include( "genera_folio.php" ); 
	include( "genera_dte_auto.php" );
	include( "genera_envio.php" );
	include( "../tcpdf/genera_pdf417.php" );
	
	function car_xml_d( $entrada ) {
		$paso = str_replace( '&', '&amp;', $entrada );
		$paso = str_replace( '<', '&lt;', $paso );
		$paso = str_replace( '>', '&gt;', $paso );
		$paso = str_replace( "'", '&apos;', $paso );
		$paso = str_replace( '"', '&quot;', $paso );
		//$paso = str_replace( "/", '&#47;', $paso );
		//$paso = str_replace( "ñ", '&ntilde;', $paso );
		//$paso = str_replace( "Ñ", '&ntilde;', $paso );
		return $paso;
	}
	
	$sel_update="UPDATE sii_folios SET actual=inicio-1 WHERE tipodte=33 and vigentes=1";
	$rs_update=mysql_query($sel_update);

	$sel_update="UPDATE set_factura SET cod_doc=0 ";
	$rs_update=mysql_query($sel_update);
	
	$sel_alb="TRUNCATE TABLE sii_envio_folios ";
	$rs_lineas=mysql_query($sel_alb);

//	$sel_alb="TRUNCATE TABLE sii_envio_boletas ";
	$rs_lineas=mysql_query($sel_alb);

	$sel_alb="TRUNCATE TABLE ncred ";
	$rs_lineas=mysql_query($sel_alb);
	
	$sel_alb="TRUNCATE TABLE ncred_linea ";
	$rs_lineas=mysql_query($sel_alb);
	
	$sel_alb="TRUNCATE TABLE factulinea ";
	$rs_lineas=mysql_query($sel_alb);

	$sel_alb="TRUNCATE TABLE facturas ";
	$rs_lineas=mysql_query($sel_alb);
	
	$sel_alb="TRUNCATE TABLE librodiario ";
	$rs_lineas=mysql_query($sel_alb);

	$sel_alb="SELECT * FROM set_factura Order by CASO asc, id asc ";
	$rs_lineas=mysql_query($sel_alb);
	
	$contador=0;
	$codcliente=2;
	$coddireccion=2;
	$codvendedor=25;
	$observacion='Factura';
	$contacto='Oscar Pizarro Cruz';
	$comentario='Generador Set Facturas';
	$comentario='';
	$fecha=date("Y-m-d");
	$primer_CASO='primero';
	$formapago=1;
	$iva=19;	
	$cuotas=1;
	$local = 1;
	$codfacturatmp=999;
	while ( $contador < mysql_num_rows($rs_lineas) ) {

		$ID=mysql_result($rs_lineas,$contador,"ID");
		$CASO=mysql_result($rs_lineas,$contador,"CASO");
		$DTE=mysql_result($rs_lineas,$contador,"DTE");
		$ITEM=mysql_result($rs_lineas,$contador,"ITEM");
		$referencia=mysql_result($rs_lineas,$contador,"CODIGO");
		$DESCRIPCION_prod=mysql_result($rs_lineas,$contador,"DESCRIPCION");
		$cantidad=mysql_result($rs_lineas,$contador,"CANTIDAD");
		$dcto=mysql_result($rs_lineas,$contador,"dcto");
		$pre_iva=mysql_result($rs_lineas,$contador,"PrecioIVA");
		$cod_doc=mysql_result($rs_lineas,$contador,"cod_doc");
		$dctoglobal=mysql_result($rs_lineas,$contador,"dctoglobal");
		$excento=mysql_result($rs_lineas,$contador,"excento");
		$cod_ref=mysql_result($rs_lineas,$contador,"cod_ref");
		$refe_caso=mysql_result($rs_lineas,$contador,"Referencia");
		$desc_refe=mysql_result($rs_lineas,$contador,"desc_refe");
		
		if ( $DTE==33 ) {
			$dctofactura=0;
			$total_apagar=0;
			$totalventa=0;
			$porc_dcto_total = 0;

			if ( $primer_CASO<>$CASO ) {
			
				if ( $contador>0 ) {
				
					//======================================
					//  Calculo descuento por %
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
					
					//======================================
					//  CALCULAMOS EL IVA
					//======================================
					$totiva = number_format( ( $baseneto * $iva ) / 100, 0, "", "" );		
					
					$total_factura=$totaltotal;
					echo " TOTAL: ".$total_factura."<BR>";
				
					$sel_act="UPDATE facturas SET totalfactura=$totaltotal, descuentototal=$mondesc, tipodte=33, observacion='$primer_CASO', boleta=0, numfacturaimpresa=0, estado=0  WHERE codfactura=$codfactura";
					$rs_act=mysql_query($sel_act);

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
					$sel_insert2 = " INSERT INTO librodiario ";
					$sel_insert2.= " ( id, enviada,  codfactmp, fecha, fecha_libro, tipodocumento,  coddocumento, codformapago,         total,  local, tipo, totalneto, totaliva,     totalexento, numdoc,         rutdoc,  rznsoc ) ";
					$sel_insert2.= " VALUES ";
					$sel_insert2.= " ( '', 1, $codfacturatmp,  '$fecha',  '$fecha',            33, '$codfactura', '$formapago', $totaltotal, $local,  'V',   $subtot,  $totiva, $subtot_excento,      0, '$rut_cliente', '$nombre_cli' ) ";
					$rs_insert2 = mysql_query($sel_insert2);
					
					$numero_factura = tomar_folio( $codfactura, 33 );
					genera_dte_timbrado( $numero_factura, 33, 92 );
					genera_setenvio( $numero_factura, 33 ); 
					genera_dte_pdf( $numero_factura, 1, 33 );				
					genera_dte_pdf( $numero_factura, 2, 33 );				
				}
				
				echo "====================================================="."<BR>";
				echo " CASO: ".$CASO."<BR>";
			
				$mondesc=0;
				$query_operacion = " INSERT INTO facturas ";
				$query_operacion.= " (codfactura, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas, local, codfactmp, contactof, comentario)";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ('', '$formapago', '$fecha', '$iva', '$codcliente', '$coddireccion', $codvendedor, '0', '0', '$CASO', $mondesc, '$cuotas', $local, $codfacturatmp, '$contacto', '$comentario' )";					
				$rs_operacion=mysql_query($query_operacion);
				$codfactura=mysql_insert_id();
				$primer_CASO=$CASO;
				$numlinea=1;
				$totalconiva=0;
				$baseimponible=0;
				$subtot_excento=0;
				$cuentafilas=0;
				$tot_impto=0;		
			}	
			
			$sel_art="SELECT * FROM articulos WHERE referencia='$referencia' ";
			$rs_articulos=mysql_query($sel_art);
			
			if ( 0 < mysql_num_rows($rs_articulos) ) {
			
				$excento=mysql_result($rs_articulos,0,"excento");
				$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
				$codigo=mysql_result($rs_articulos,0,"codarticulo");
				$precio=mysql_result($rs_articulos,0,"precio_tienda");
				$dcto=0;
				$bodega=1;
				$glosa=mysql_result($rs_articulos,0,"descripcion");			
					
				$importe=$cantidad*$precio;
				$importe_iva=$cantidad*$pre_iva;
				
				echo $referencia."---".$glosa."---".$cantidad." * ".$pre_iva." = ".$importe_iva."<BR>";
					
				//PARA MANEJO DE IMPUESTOS ADICIONALES
				$cod_impto=0;
				$por_impto=0;
				$ret_impto=0;			
					
				$sel_insertar =" INSERT INTO factulinea ";
				$sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega, pre_iva, importe_iva, glosa,cod_impto,por_impto,ret_impto) ";
				$sel_insertar.=" VALUES "; 
				$sel_insertar.=" ('$codfactura','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto', $bodega, '$pre_iva', $importe_iva, '$glosa',$cod_impto,$por_impto,$ret_impto)";
				$rs_insertar=mysql_query($sel_insertar);		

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
				$numlinea++;
				
				$sel_update="UPDATE set_factura SET cod_doc=$codfactura WHERE ID=$ID";
				$rs_update=mysql_query($sel_update);
		
			} else {
				echo "No se encuentra articulo: ".$referencia."<BR>"; 
			}
		}
		$contador++;
	}
	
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
					
	//======================================
	//  CALCULAMOS EL IVA
	//======================================
	$totiva = number_format( ( $baseneto * $iva ) / 100, 0, "", "" );		
					
	$total_factura=$totaltotal;
	echo " TOTAL: ".$total_factura."<BR>";
				
	$sel_act="UPDATE facturas SET totalfactura=$totaltotal, observacion='$CASO', descuentototal=$mondesc, tipodte=33, boleta=0, numfacturaimpresa=0, estado=0  WHERE codfactura=$codfactura";
	$rs_act=mysql_query($sel_act);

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
	$sel_insert2 = " INSERT INTO librodiario ";
	$sel_insert2.= " ( id, enviada,  codfactmp, fecha, fecha_libro, tipodocumento,  coddocumento, codformapago,         total,  local, tipo, totalneto, totaliva,     totalexento, numdoc,         rutdoc,  rznsoc ) ";
	$sel_insert2.= " VALUES ";
	$sel_insert2.= " ( '', 1, $codfacturatmp,  '$fecha',  '$fecha',            33, '$codfactura', '$formapago', $totaltotal, $local,  'V',   $subtot,  $totiva, $subtot_excento,      0, '$rut_cliente', '$nombre_cli' ) ";
	$rs_insert2 = mysql_query($sel_insert2);
		
	$numero_factura = tomar_folio( $codfactura, 33 );
	genera_dte_timbrado( $numero_factura, 33, 92 );
	genera_setenvio( $numero_factura, 33 ); 
	genera_dte_pdf( $numero_factura, 1, 33 );				
	genera_dte_pdf( $numero_factura, 2, 33 );				
	
?>
	