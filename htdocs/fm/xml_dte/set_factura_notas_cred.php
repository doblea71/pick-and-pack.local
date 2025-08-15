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
	
	$sel_update="UPDATE sii_folios SET actual=inicio-1 WHERE tipodte=64 and vigentes=1";
//	$rs_update=mysql_query($sel_update);

	$sel_update="UPDATE set_factura SET cod_doc=0 WHERE DTE<>33 ";
	$rs_update=mysql_query($sel_update);
	
	$sel_alb="TRUNCATE TABLE sii_envio_folios ";
//	$rs_lineas=mysql_query($sel_alb);

//	$sel_alb="TRUNCATE TABLE sii_envio_boletas ";
	$rs_lineas=mysql_query($sel_alb);

	$sel_alb="TRUNCATE TABLE ncred ";
	$rs_lineas=mysql_query($sel_alb);
	
	$sel_alb="TRUNCATE TABLE ncred_linea ";
	$rs_lineas=mysql_query($sel_alb);
	
	$sel_alb="TRUNCATE TABLE factulinea ";
//	$rs_lineas=mysql_query($sel_alb);

	$sel_alb="TRUNCATE TABLE facturas ";
//	$rs_lineas=mysql_query($sel_alb);
	
	$sel_alb="TRUNCATE TABLE librodiario ";
//	$rs_lineas=mysql_query($sel_alb);

	$sel_alb="SELECT * FROM set_factura Where DTE=61 Order by CASO asc, id asc ";
	$rs_lineas=mysql_query($sel_alb);
	
	$contador=0;
	$codcliente=2;
	$coddireccion=2;
	$codvendedor=25;
	$observacion='ncred';
	$contacto='Oscar Pizarro Cruz';
	$comentario='Generador Set Facturas';
	$comentario='';
	$fecha=date("Y-m-d");
	$primer_CASO='primero';
	$formapago=1;
	$iva=19;	
	$cuotas = 1;
	$local = 1;
	
	// codref==1 Anula Documento de Referencia
	// codref==2 Corrige Texto del Documento de Referencia
	// codref==3 Corrige Montos factura electronica
	// codref==4 Anula Boleta electronica de la Referencia
	// codref==5 Corrige Montos boleta electronica	
	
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
		$codref=mysql_result($rs_lineas,$contador,"cod_ref");
		$refe_caso=mysql_result($rs_lineas,$contador,"Referencia");
		$desc_refe=mysql_result($rs_lineas,$contador,"desc_refe");
		$dice=mysql_result($rs_lineas,$contador,"dice");
		$debedecir=mysql_result($rs_lineas,$contador,"debedecir");
		
		$dctofactura=0;
		$total_apagar=0;
		$totalventa=0;
		$porc_dcto_total = 0;

		if ( $primer_CASO<>$CASO ) {
		
			echo "====================================================="."<BR>";
			echo $CASO."<BR>";
		
			echo $desc_refe." ".$refe_caso."<BR>";
			
			$sel_caso="SELECT * FROM set_factura Where CASO='$refe_caso' ";
			$rs_caso=mysql_query($sel_caso);				
			if ( 0 < mysql_num_rows($rs_caso) ) {
				$cod_fac=mysql_result($rs_caso,0,"cod_doc");
			}
			
			$sel_caso=" SELECT * FROM facturas Where codfactura=$cod_fac ";
			$rs_casof=mysql_query($sel_caso);				
			if ( 0 < mysql_num_rows($rs_casof) ) {
				$fecha=mysql_result($rs_casof,0,"fecha");
				$codcliente=mysql_result($rs_casof,0,"codcliente");
				$busca_rut = " SELECT * FROM direcciones WHERE codcliente=$codcliente ";
				$rs_busca_rut=mysql_query($busca_rut);
				if ( mysql_num_rows($rs_busca_rut) > 0 ) {
					$coddireccion=mysql_result($rs_busca_rut,0,"coddireccion");
				}					
				$codvendedor=mysql_result($rs_casof,0,"codvendedor");
				$transportec=mysql_result($rs_casof,0,"codtransportef");
				$transportec=1;
				$formaopagoc=mysql_result($rs_casof,0,"codformapagof");
				$dctodoc=mysql_result($rs_casof,0,"descuentototal");
				$local=mysql_result($rs_casof,0,"local");
				$numfactura=mysql_result($rs_casof,0,"numfacturaimpresa");
			}
		
			$tipoguia='N';
			$observacion=$desc_refe." ".$refe_caso;
			$query_operacion = " INSERT INTO ncred ";
			$query_operacion.= " (observacion, coddoc, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, ";
			$query_operacion.= " codtransporte, codformapago, tipodoc, descuentototal, local, codfactura, codref, dice, debedecir, tipodte )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('$observacion', '', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '0', '0',";
			$query_operacion.= " '$transportec', '$formaopagoc', '$tipoguia', $dctodoc, $local, $numfactura, $codref, '$dice', '$debedecir', 61 )";					
			
			$rs_operacion=mysql_query($query_operacion);
			$coddoctmp=mysql_insert_id();
			$primer_CASO=$CASO;
				
			echo " query_operacion ".$query_operacion."<BR>";
		}	
		
		$numlinea=1;
		$totalconiva=0;
		$baseimponible=0;
		$subtot_excento=0;
		$cuentafilas=0;
		$tot_impto=0;		
		
		// codref==1 Anula Documento de Referencia
		if ( $codref==1 ) {
		
			$sel_lineas="SELECT * FROM factulinea WHERE codfactura=$cod_fac ORDER BY numlinea ASC";
			$rs_lineaanula=mysql_query($sel_lineas);
			$contador_detalle=0;
			$subtot_excento=0;
			$baseimp=0;
			while ($contador_detalle < mysql_num_rows($rs_lineaanula)) {
			
				$codfamilia=mysql_result($rs_lineaanula,$contador_detalle,"codfamilia");
				$codigo=mysql_result($rs_lineaanula,$contador_detalle,"codigo");
				$cantidad=mysql_result($rs_lineaanula,$contador_detalle,"cantidad");
				$precio=mysql_result($rs_lineaanula,$contador_detalle,"precio");
				$importe=mysql_result($rs_lineaanula,$contador_detalle,"importe");
				$baseimponible=$baseimponible+$importe;
				$dcto=mysql_result($rs_lineaanula,$contador_detalle,"dcto");
				$bodega=mysql_result($rs_lineaanula,$contador_detalle,"bodega");
				$glosa=mysql_result($rs_lineaanula,$contador_detalle,"glosa");
				$importe=$cantidad*$precio;
				
				$cod_impto=mysql_result($rs_lineaanula,$contador_detalle,"cod_impto");
				$por_impto=mysql_result($rs_lineaanula,$contador_detalle,"por_impto");
				$ret_impto=mysql_result($rs_lineaanula,$contador_detalle,"ret_impto");					

				$sel_insertar =" INSERT INTO ncred_linea ";
				$sel_insertar.=" (coddoc,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, cod_impto,por_impto,ret_impto) ";
				$sel_insertar.=" VALUES ('$coddoctmp','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe',$dcto, $bodega, '$glosa',$cod_impto,$por_impto,$ret_impto)";
				$rs_insertar=mysql_query($sel_insertar);
				
				$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codigo ";
				$rs_articulos=mysql_query($sel_articulos);
				$excento=mysql_result($rs_articulos,0,"excento");
				if ( $excento==1 ) {
					$subtot_excento = $subtot_excento + $importe;	// Acumula el valor total sin IVA de productos excentos	
				} else {
					$baseimp = $baseimp + $importe;					// Acumula el valor total sin IVA de productos NO excentos	
				}			
				$numlinea++;
				$contador_detalle++;
				
			}

			$mondesc = $dctodoc;			
			$subtot  = $baseimp - $mondesc;
			if ( $baseimp==0 ) {
				$subtot=0;
			}
			$totiva = ( $subtot * $iva ) / 100;
			
			//========================================================
			//  AJUSTE DEL PESO
			//========================================================
			$MontoTotalD = number_format( $subtot + $totiva,0,",","");
			$subtot = ($MontoTotalD*100)/119;
			$subtot = number_format( $subtot, 0,",","" );
			$totiva = $MontoTotalD - $subtot;		
			//========================================================
			$tot_doc=$subtot+$totiva+$subtot_excento;
			$sel_act = " UPDATE ncred SET totaldoc=$tot_doc, estado=0 WHERE coddoc=$coddoctmp ";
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
		}
		
		// codref==2 Corrige Texto del Documento de Referencia
		if ( $codref==2 ) { 
		
			$sel_lineas="SELECT * FROM factulinea WHERE codfactura=$cod_fac ORDER BY numlinea ASC";
			$rs_lineatexto=mysql_query($sel_lineas);
			$contador_detalle=0;
			$subtot_excento=0;
			$baseimp=0;
			while ($contador_detalle < mysql_num_rows($rs_lineatexto)) {
			
				$codfamilia=mysql_result($rs_lineatexto,$contador_detalle,"codfamilia");
				$codigo=mysql_result($rs_lineatexto,$contador_detalle,"codigo");
				$cantidad=mysql_result($rs_lineatexto,$contador_detalle,"cantidad");
				$precio=mysql_result($rs_lineatexto,$contador_detalle,"precio");
				$importe=mysql_result($rs_lineatexto,$contador_detalle,"importe");
				$baseimponible=$baseimponible+$importe;
				$dcto=mysql_result($rs_lineatexto,$contador_detalle,"dcto");
				$bodega=mysql_result($rs_lineatexto,$contador_detalle,"bodega");
				$glosa=mysql_result($rs_lineatexto,$contador_detalle,"glosa");
				$importe=$cantidad*$precio;
				
				$cod_impto=mysql_result($rs_lineatexto,$contador_detalle,"cod_impto");
				$por_impto=mysql_result($rs_lineatexto,$contador_detalle,"por_impto");
				$ret_impto=mysql_result($rs_lineatexto,$contador_detalle,"ret_impto");					

				$sel_insertar =" INSERT INTO ncred_linea ";
				$sel_insertar.=" (coddoc,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, cod_impto,por_impto,ret_impto) ";
				$sel_insertar.=" VALUES ('$coddoctmp','$numlinea','$codfamilia','$codigo','$cantidad','$precio','$importe',$dcto, $bodega, '$glosa',$cod_impto,$por_impto,$ret_impto)";
				$rs_insertar=mysql_query($sel_insertar);
				
				$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codigo ";
				$rs_articulos=mysql_query($sel_articulos);
				$excento=mysql_result($rs_articulos,0,"excento");
				if ( $excento==1 ) {
					$subtot_excento = $subtot_excento + $importe;	// Acumula el valor total sin IVA de productos excentos	
				} else {
					$baseimp = $baseimp + $importe;					// Acumula el valor total sin IVA de productos NO excentos	
				}			
				$numlinea++;
				$contador_detalle++;
				
			}

			$mondesc = $dctodoc;			
			$subtot  = $baseimp - $mondesc;
			if ( $baseimp==0 ) {
				$subtot=0;
			}
			$totiva = ( $subtot * $iva ) / 100;
			
			//========================================================
			//  AJUSTE DEL PESO
			//========================================================
			$MontoTotalD = number_format( $subtot + $totiva,0,",","");
			$subtot = ($MontoTotalD*100)/119;
			$subtot = number_format( $subtot, 0,",","" );
			$totiva = $MontoTotalD - $subtot;		
			//========================================================
			$tot_doc=$subtot+$totiva+$subtot_excento;
			$sel_act = " UPDATE ncred SET totaldoc=$tot_doc, estado=0 WHERE coddoc=$coddoctmp ";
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
		
		}
		
		// codref==3 Corrige Montos factura electronica
		if ( $codref==3 ) {
		
		
		
		}
				
		$contador++;
	}

?>
	