<?php

	function genera_dte_pdf( $codigo_factura, $separa_paginas, $tipo_dte ) {	
	
		require_once('..\tcpdf\tcpdf_include.php');
		include ("../conectar.php");	
		require_once ("../funciones/fechas.php"); 
		require_once ("../funciones/trae_parametros.php");	
		
		$direccionempresa=$direccion;

		$ancho_lin=4; $ancho_car=4;	$lcampo_numero=11; 
	
		//======================================
		//   	SE BUSCA LA FACTURA
		//======================================
				
		if ( $codigo_factura > 0 ) {
			
			$query_xml="SELECT * FROM facturas_compra WHERE codfactura='$codigo_factura' ";  
			$res_xml=mysql_query($query_xml);
			if ( mysql_num_rows($res_xml) > 0 ) {

				$tipodte=mysql_result($res_xml,0,"tipodte");
				$numerofactura=mysql_result($res_xml,0,"folio");
				$fecha=implota(mysql_result($res_xml,0,"fechaemision"));
				$fechapdf=mysql_result($res_xml,0,"fechaemision");
					
				$razon_emp=mysql_result($res_xml,0,"rznsoc");
				$giro_emp=mysql_result($res_xml,0,"giroemis");
				$direc_emp=mysql_result($res_xml,0,"dirorigen");
				$ciudad_emp=mysql_result($res_xml,0,"ciudadorigen");
				$comuna_emp=mysql_result($res_xml,0,"cmnaorigen");
				$rut_emp=mysql_result($res_xml,0,"rutemisor");
				$codfactura=mysql_result($res_xml,0,"codfactura");
				$numero_folio=mysql_result($res_xml,0,"folio");
					
				$razon2_emp='';
				$giro2_emp='';				
				$fonos_emp='';			
				$web_emp='';			
				$dvrut_emp='';			
				$nombresucsii_emp='S.I.I '.$comuna_emp;
				$casamatriz='';	
				
				//$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
				//$caf_sii = fwrite( $logfm, "genera_pdf417.php ---> ...\r" );
				//$caf_sii = fwrite( $logfm, "numero_folio : $numero_folio ...\r" );				
				//$caf_sii = fwrite( $logfm, "codfactura : $codfactura ...\r" );				
				//$caf_sii = fwrite( $logfm, "...\r" );
				//fclose($logfm);					
					
			}			

			$numera=$_GET["numera"];	
			$dia1=substr($fecha,0,2);
			$mes1=substr($fecha,3,2);
			$mes1=mes($mes1);
			$ano1=substr($fecha,6,4);	

			$letra_factura_elec=param( 'letra_factura_elec', 'valor' );
			if ( $letra_factura_elec=='' ) {
				$letra_factura_elec=9;			
			}		
			$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

			// remove default header/footer
			$pdf->setPrintHeader(false);
			$pdf->setPrintFooter(false);
			
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			// set margins
			$pdf->SetMargins( 10, 10, 10 );
			$pdf->SetHeaderMargin(10);
			$pdf->SetFooterMargin(10);
			$pdf->SetAutoPageBreak(False, PDF_MARGIN_BOTTOM);
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			$importe=0;
			$totpreciosconiva=0; $totsubtotal = 0; $totiva = 0; $totimpto_ben = 0;		
			$ivai=19;
			$subtot_excento = 0;
			$subtot_noexcento = 0;
			$paginas=1;
			$contador=0;
			$columna_x_emisor=param( 'columna_x_datosfactura', 'valor' );
			$fila_y_emisor=param( 'fila_y_datosfactura', 'valor' );			
			while ( true )  {
			
				$pdf->AddPage('P', 'LETTER');
				$pdf->SetFont('helvetica', 'B', 10);
				
				$pdf->SetFillColor(255, 255, 255);
				$columna_x = 10; $pdf->SetY( 10 );

				$pdf->SetLineWidth(0.4);
				$pdf->SetFillColor(255, 255, 255);
				
				//==================================================
				//   RECUADROS NEGROS
				//==================================================
				$pdf->SetY( 10 );
				$pdf->Cell( 0, 260, '', 1, 0, 'C', false);
				$pdf->SetY( 56 ); $pdf->Cell( 5 );
				$pdf->Cell( 186, 33, '', 1, 0, 'L', false);
				//==================================================				
				$pdf->SetLineWidth(1);
				
				//==================================================
				//   LEYENDA BORRADOR
				//==================================================
				$pdf->SetY( 210 );
				$pdf->StartTransform();
				$pdf->Rotate(+45);
				$pdf->SetTextColor(255, 0, 0);
				$pdf->SetFont('helvetica', 'B', 26);
				$pdf->Cell(50,100,'BORRADOR - NO VALIDO PARA SII',0,0,'L',false);
				$pdf->SetTextColor(0, 0, 0);
				$pdf->SetFont('helvetica', '', 10);
				$pdf->StopTransform();
				//==================================================

				$provincia=$comuna_emp;				
				$columna_x = 8; 
				$pdf->SetY( 15 );
				$pdf->Cell( 5 );
				$pdf->SetFillColor(255, 255, 255);
				$pdf->SetTextColor(255, 0, 0);
				$pdf->SetDrawColor(255, 0, 0);
				$pdf->SetLineWidth(1);
				//==================================================
				//   RECUADRO ROJO
				//==================================================
				$pdf->Cell( 186, 38, '', 1, 0, 'L', false);
				//==================================================

				$pdf->SetDrawColor(0, 0, 0);
				
				$pdf->SetY( 17 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 10, 10, 'R.U.T.: '.number_format( substr ( $rut_emp, 0 , -1 ) , 0, "", ".") . '-' . substr ( $rut_emp, strlen($rut_emp) -1 , 1 ), 0, 0, 'L', false);
				$pdf->SetY( 21 ); $pdf->Cell( $columna_x );

				if ( $tipodte==33 ) {
					$pdf->Cell( 10, 10, 'BORRADOR FACTURA ELECTRÓNICA - NO VALIDO PARA SII', 0, 0, 'L', false);
					$pdf->SetY( 25 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 10, 10, 'FACTURA N° '.number_format( $numerofactura, 0, "", "." ), 0, 0, 'L', false);
				} 	
				if ( $tipodte==34 ) {
					$pdf->Cell( 10, 10, 'BORRADOR FACTURA EXCENTA - NO VALIDO PARA SII', 0, 0, 'L', false);
					$pdf->SetY( 25 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 10, 10, 'FACTURA EXCENTA N° '.number_format( $numerofactura, 0, "", "." ), 0, 0, 'L', false);
				} 	
				if ( $tipodte==52 ) {
					$pdf->Cell( 10, 10, 'BORRADOR GUIA DE DESPACHO ELECTRÓNICA - NO VALIDO PARA SII', 0, 0, 'L', false);
					$pdf->SetY( 25 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 10, 10, 'GUIA DE DESPACHO N° '.number_format( $numerofactura, 0, "", "." ), 0, 0, 'L', false);
				} 	

				$pdf->SetY( 30 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 60, 8, $nombresucsii_emp, 0, 0, 'L', false);
				
				$pdf->SetTextColor(0, 0, 0);
				$pdf->SetLineWidth(0.5);					
				$pdf->SetFont('helvetica', '', 10);		
				
				$pdf->SetY( 34 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 60, 10, $razon_emp, 0, 0, 'L', false);
				
				$pdf->SetY( 38 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 60, 10, $giro_emp, 0, 0, 'L', false);
				
				$pdf->SetY( 42 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 60, 10, $direc_emp.', '.$comuna_emp, 0, 0, 'L', false);
				
				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->SetY( 18 ); $pdf->Cell( 119 );
				$ciudadrecep=mysql_result($res_xml,0,"ciudadrecep");
				$pdf->Cell( 70, 8, utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($ciudadrecep) ) ).', '.$dia1.' de '.$mes1.' de '.$ano1, 0, 0, 'C', false);
					
				//===========================================
				//      IMPRIME NOMBRE DEL CLIENTE
				//===========================================	
				$pdf->SetY( 58 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Señor(es)', 0, 0, 'L', false);
				$rznsocrecep=mysql_result($res_xml,0,"rznsocrecep");
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($rznsocrecep) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME DIRECCION
				//===========================================	
				$pdf->SetY( 62 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Dirección', 0, 0, 'L', false);
				$dirrecep=mysql_result($res_xml,0,"dirrecep");
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($dirrecep) ) ), 0, 0, 'L', false);
			
				//======================================
				//   	IMPRIME GIRO CLIENTE
				//======================================	
				$pdf->SetY( 66 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Giro', 0, 0, 'L', false);
				$girorecep=mysql_result($res_xml,0,"girorecep");
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( mb_substr($girorecep,0,55,'UTF-8')) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME RUT
				//===========================================	
				$pdf->SetY( 70 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'RUT', 0, 0, 'L', false);
				$rutrecep=mysql_result($res_xml,0,"rutrecep");
				$pdf->Cell( 30, 8, ': '.number_format( substr ( $rutrecep, 0 , -1 ) , 0, "", ".") . '-' . substr ( $rutrecep, strlen($rutrecep) -1 , 1 ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME COMUNA
				//===========================================	
				$pdf->SetY( 74 ); $pdf->Cell( 8 );
				$cmnarecep=mysql_result($res_xml,0,"cmnarecep");
				$pdf->Cell( 18, 8, 'Comuna', 0, 0, 'L', false);
				$pdf->Cell( 40, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($cmnarecep) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->SetY( 78 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Ciudad', 0, 0, 'L', false);
				$ciudadrecep=mysql_result($res_xml,0,"ciudadrecep");
				$pdf->Cell( 40, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($ciudadrecep) ) ), 0, 0, 'L', false);
				
				//====================================================
				//           BUSCA DETALLE DE LA FACTURA
				//====================================================
				$consulta2 = "Select * from facturas_compra_linea where codfactura='$codfactura' order by numlinea";
				$resultado2 = mysql_query($consulta2);
		
				$pdf->SetY(95);		
				$ancho_margen=5;
				$ancho_item=7;
				$ancho_codigo=30;
			    $ancho_descri=79;
				$ancho_cant=17;
				$ancho_precio=21;
				$ancho_dcto=11;
				$ancho_total=21;
				$alto_linea=10;
				
				$pdf->SetLineWidth(0.1);
				
				$pdf->SetFillColor(224, 224, 224);
				$pdf->MultiCell($ancho_margen, $alto_linea, '', 0, 'L', false, 0, '', '', true );
				$pdf->MultiCell($ancho_item, $alto_linea, 'N°', 1, 'L', true, 0, '', '', true );
				$pdf->MultiCell($ancho_codigo, $alto_linea, 'Código', 1, 'L', true, 0, '', '', true );				
				$pdf->MultiCell($ancho_descri, $alto_linea, 'Descripción', 1, 'L', true, 0, '', '', true );				
				$pdf->MultiCell($ancho_cant, $alto_linea, 'Cantidad', 1, 'R', true, 0, '', '', true);				
				$pdf->MultiCell($ancho_precio, $alto_linea, 'Precio', 1, 'R', true, 0, '', '', true);				
				$pdf->MultiCell($ancho_dcto, $alto_linea, 'Dcto.', 1, 'R', true, 0, '', '', true);
				$pdf->MultiCell($ancho_total, $alto_linea, 'Total', 1, 'R', true, 0, '', '', true);
				$pdf->SetFillColor(255, 255, 255);

				$cantidadi_y=97+$ancho_lin;
				$pdf->SetFontSize($letra_factura_elec);				
				$contador_fila=0;
				$num_registros=mysql_num_rows($resultado2);
				while ( $contador < $num_registros and $contador_fila<=35 )
				{
					$linea = $cantidadi_y + ( $contador_fila * $ancho_lin ); 
					
					$codigo=mysql_result($resultado2,$contador,"codigo");
					$codfamilia=mysql_result($resultado2,$contador,"codfamilia");
					$acotado=mysql_result($resultado2,$contador,"glosa");
					$precio=mysql_result($resultado2,$contador,"precio");	
					$importe=mysql_result($resultado2,$contador,"importe");

					//===========================================
					//  IMPRIME ITEM
					//===========================================	
					$pdf->SetY($linea);	
					$pdf->MultiCell($ancho_margen, 5, '', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell($ancho_item, 5, $contador+1, 1, 'L', 1, 0, '', '', true);
				
					//===========================================
					//  IMPRIME REFERENCIA
					//===========================================		
					$pdf->MultiCell($ancho_codigo, 5, $codigo, 1, 'L', 1, 0, '', '', true );				
					
					//===========================================
					//  IMPRIME DESCRIPCION
					//===========================================		
					$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", mb_substr($acotado,0,36,'UTF-8') ) );
					$pdf->MultiCell($ancho_descri, 5, $descri, 1, 'L', 1, 0, '', '', true );				
					
					//===========================================
					//  IMPRIME CANTIDAD
					//===========================================	
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {		
						$cant_item=mysql_result($resultado2,$contador,"cantidad");
						$pdf->MultiCell($ancho_cant, 5, number_format($cant_item,3,",","."), 1, 'R', 1, 0, '', '', true);				
					} else {
						$pdf->MultiCell($ancho_cant, 5, '', 1, 'R', 1, 0, '', '', true);				
					}
					
					//======================================
					//   CALCULAMOS VALORES DEL PRODUCTO
					//======================================
					$subtot_prod = ( $importe * 100 ) / 119;					
					$baseiva_prod = ( $subtot_prod * $ivai ) / 100;

					//===============================================
					//    SI EL PRODUCTO TIENE DEFINIDO IMPUESTO 
					//    CALCULAMOS VALOR DEL IMP COMBUSTIBLE
					//===============================================
					if ( $imptobencina>0 ) {
						$precio=mysql_result($rs_articulos,0,"precio_pvp");	
						$monto_impuesto_bencina = ( $importe/$precio ) * $imptobencina;
						$monto_impuesto_bencina = round( $monto_impuesto_bencina, 0 );
						$subtot_prod = (( $importe-$monto_impuesto_bencina ) * 100 ) / 119;
						$baseiva_prod = ( $subtot_prod * $ivai ) / 100;
						$baseiva_prod = round( $baseiva_prod, 0 );
					}
					
					//===========================================
					//  IMPRIME PRECIO
					//===========================================		
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
						$pdf->MultiCell($ancho_precio, 5, number_format($precio,2,",","."), 1, 'R', 1, 0, '', '', true);				
					} else {
						$pdf->MultiCell($ancho_precio, 5, '', 1, 'R', 1, 0, '', '', true);				
					}
					
					//===========================================
					//  IMPRIME DESCUENTO
					//===========================================		
					if ( mysql_result($resultado2,$contador,"dcto")==0 ) {
						$pdf->MultiCell($ancho_dcto, 5, '', 1, 'R', 1, 0, '', '', true); 
					} else { 
						$pdf->MultiCell($ancho_dcto, 5, mysql_result($resultado2,$contador,"dcto") . ' %', 1, 'R', 1, 0, '', '', true); 
					}
					
					//===========================================
					//  IMPRIME TOTAL
					//===========================================	
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
						$pdf->MultiCell($ancho_total, 5, number_format($importe,0,",","."), 1, 'R', 1, 0, '', '', true);
					} else {	
						$pdf->MultiCell($ancho_total, 5, '', 1, 'R', 1, 0, '', '', true);
					}
					
					if ( $excento==1 ) {
						$subtot_excento = $subtot_excento + $importe;				// Acumula el valor total sin IVA de productos excentos	
					} else {
						$subtot_noexcento = $subtot_noexcento + $importe;			// Acumula el valor total sin IVA de productos NO excentos	
					}
					$contador++;
					$contador_fila++;
				}
				$dcto=0;
				
				$subtot_noexcento_dcto = 0;
				$subtot_excento_dcto = 0;
		
				if ( $subtot_noexcento>0 ) {
					$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
					$MontoNeto = number_format( $subtot_noexcento_dcto,0,",","");		
				}
				$totiva = $MontoNeto * ($ivai/100);
				$totiva = number_format($totiva,0,"","");			

				if ( $subtot_excento>0 ) {
					$subtot_excento_dcto = $subtot_excento;
				}	
				
				$MontoTotal = $MontoNeto+$totiva+$subtot_excento_dcto;	
				$ValorIVA = number_format($totiva,0,",",".");	

				$paginas=$paginas+1;
				
				if ( $separa_paginas==1 ) { 
					$cedente='_cedente'; 
					$paginas=99;
				} else {
					$cedente='';
				}
				
				if ( $contador == $num_registros )
				{ 
					break; 
				}
				
			}	
			
			//===========================================
			//            IMPRIME SUB TOTAL
			//===========================================
			if ( $dcto>0 ) {
				$pdf->Ln(8);
				$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 27, 5, 'Sub Total', 1, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( $ancho_total, 5, number_format($subtot_noexcento,0,",","."), 1, 'R', 1, 0, '', '', true);
				$pdf->Ln(5);
			} else {
				$pdf->Ln(8);
			}
				
			//===========================================
			//     IMPRIME % DESCUENTO y MONTO DCTO.
			//===========================================
			if ( $totpreciosconiva>0 ) {
				$porc_desc = ( $dcto * 100 ) / $totpreciosconiva;
			} else {	
				$porc_desc = 0;
			}
			if ( $dcto>0 ) {
				//$totsubtotal = (($totpreciosconiva-$dcto)*100)/119;		
				//$totiva=$totsubtotal*($ivai/100);	
				$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 27, 5, 'Descuento', 1, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( $ancho_total, 5, number_format($dcto,0,",","."), 1, 'R', 1, 0, '', '', true);
				$pdf->Ln(5);
			}	
			
			//===========================================
			//      		IMPRIME NETO
			//===========================================
			if ( $MontoNeto>0 ) {
				$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 27, 5, 'Monto Neto', 1, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( $ancho_total, 5, number_format($MontoNeto,0,",","."), 1, 'R', 1, 0, '', '', true);
			}			

			//===========================================
			//        IMPRIME MONTO EXCENTO SI > 0
			//===========================================
			if ( $subtot_excento>0 ) {
				$pdf->Ln(5);
				$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 27, 5, 'Monto Excento', 1, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( $ancho_total, 5, number_format($subtot_excento,0,",","."), 1, 'R', 1, 0, '', '', true);
			}			
			
			//===========================================
			//      		IMPRIME IVA 
			//===========================================
			if ( $ivai>0 and $MontoNeto>0 ) {
				$pdf->Ln(5);
				$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 27, 5, 'IVA(19%)', 1, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( $ancho_total, 5, number_format($totiva,0,",","."), 1, 'R', 1, 0, '', '', true);
			}
			
			//===========================================
			//              IMPRIME TOTAL 
			//===========================================
			$pdf->Ln(5);
			$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
			$pdf->MultiCell( 27, 5, 'Monto Total', 1, 'R', 1, 0, '', '', true);
			$pdf->MultiCell( $ancho_total, 5, number_format($MontoTotal,0,",","."), 1, 'R', 1, 0, '', '', true);
			
			//===========================================
			//   IMPRIME ORDEN DE COMPRA / OBSERVACION 
			//===========================================
			//$oc_observacion=$lafila["comentario"];				
			$oc_observacion='';				
			if ( $oc_observacion<>'' ) {
				$pdf->Ln(-7);
				$pdf->MultiCell( $ancho_margen-1, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 60, 5, 'Orden de Compra / Observación :', 0, 'L', 1, 0, '', '', true);
				$pdf->Ln(4);
				$pdf->MultiCell( $ancho_margen, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 70, 10, $oc_observacion, 1, 'J', 1, 0, '', '', true);
			} else {
				//$oc_observacion=$lafila["observacion"];				
				$oc_observacion='';				
				if ( $oc_observacion<>'' ) {
					$pdf->Ln(-7);
					$pdf->MultiCell( $ancho_margen-1, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 60, 5, 'Orden de Compra / Observación :', 0, 'L', 1, 0, '', '', true);
					$pdf->Ln(4);
					$pdf->MultiCell( $ancho_margen, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 70, 10, $oc_observacion, 1, 'J', 1, 0, '', '', true);
				}
			}					
			$pdf->Output( 'C:\xampplite\htdocs\fm\xml_dte\dte\DTE_'.$tipo_dte.'_'.$numero_folio.'_'.$fechapdf.$cedente.'.pdf', 'F' );
		}	
	}	
	
?>