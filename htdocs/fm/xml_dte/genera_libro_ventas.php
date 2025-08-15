<?php

	include( "../conectar.php" ); 
	
	function genera_libro_v( $fechainicio, $fechafin, $periodo, $tipoenvio, $tipolibro, $rectifica ) {
	
		require_once ("../funciones/trae_parametros.php");	
		
		//=============================================================
		//         RECUPERA LOS RANGOS DE BOLETAS Y LOS SUMA
		//=============================================================
		$consulta_tc = " SELECT ";
		$consulta_tc.= " tipodocumento AS TpoDoc, sum( numdoc ) AS TotDoc, ";
		$consulta_tc.= " sum( totalneto ) AS TotMntNeto,	sum( totaliva ) AS TotMntIVA, sum( total ) AS TotMntTotal  ";
		$consulta_tc.= " FROM librodiario ";
		$consulta_tc.= " WHERE tipodocumento=350 AND id_libro=0 AND numdoc>0 AND upper(tipo)='V' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
		$consulta_tc.= " GROUP BY tipodocumento ";
		$res_envio_tc = mysql_query($consulta_tc);
		if ( mysql_num_rows($res_envio_tc) > 0 ) {			
			$sumaboletas_tc = mysql_result( $res_envio_tc, 0, "TotDoc" );
			$TotMntNeto_tc = mysql_result( $res_envio_tc, 0, "TotMntNeto" );
			$TotMntIVA_tc = mysql_result( $res_envio_tc, 0, "TotMntIVA" );
			$TotMntTotal_tc = mysql_result( $res_envio_tc, 0, "TotMntTotal" );
			$rango_boleta=1;
		} else {
			$rango_boleta=0;
			$sumaboletas_tc = 0;
			$TotMntNeto_tc = 0;
			$TotMntIVA_tc = 0;
			$TotMntTotal_tc = 0;
		}
		
		//==================================================================
		//         RECUPERA LOS DTE Y LOS AGRUPA POR TIPO ( 33, 61 y 56 )
		//==================================================================
		$consulta = " SELECT ";
		$consulta.= " tipodocumento AS TpoDoc, count( tipodocumento ) AS TotDoc, sum( totalexento ) AS TotMntExe, ";
		$consulta.= " sum( totalneto ) AS TotMntNeto,	sum( totaliva ) AS TotMntIVA, sum( `ivafueraplazo` ) AS TotIVAFueraPlazo, ";
		$consulta.= " sum( total ) AS TotMntTotal ";
		$consulta.= " FROM librodiario ";
		$consulta.= " WHERE id_libro=0 AND numdoc>0 AND upper(tipo)='V' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
		$consulta.= " GROUP BY tipodocumento ";
		
		/*
		SELECT 
		tipodocumento AS TpoDoc, count( tipodocumento ) AS TotDoc, sum( totalexento ) AS TotMntExe, 
		sum( totalneto ) AS TotMntNeto,	sum( totaliva ) AS TotMntIVA, sum( `ivafueraplazo` ) AS TotIVAFueraPlazo, 
		sum( total ) AS TotMntTotal 
		FROM librodiario 
		WHERE id_libro=0 AND numdoc>0 AND upper(tipo)='V' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' 
		GROUP BY tipodocumento;		
		*/
		
		$res_envio = mysql_query($consulta);
		
		$nombre_doc='Libro_Ventas_'.$periodo;
			
		$RutEnvia=param( 'RUTENVIA', 'valor' )."-".param( 'DVRUTENVIA', 'valor' );
		$RUTdelEmisor=param( 'RUT', 'valor' )."-".param( 'DVRUT', 'valor' );
		$desa=param( 'AMBIENTE', 'valor' );
		if ( $desa==1 ) {
			$NumResol=0;
			$FchResol=param( 'FECHARESCERTIFICACION', 'valor' );
		} else {		
			$NumResol=param( 'resolucion', 'valor' );			
			$FchResol=param( 'FECHARESOLUCION', 'valor' );
		}			
		
		//=============================================================
		//                INGRESA REGISTRO PARA EL ENVIO
		//=============================================================
		$fecha=date("Y-m-d");
		$numerodelocal=param( 'numerodelocal', 'valor' );
		$query_operacion = " INSERT INTO sii_envio_ventas ";
		$query_operacion.= " ( id, fecha_envio,	periodo, nombre, estado, tipolibro, tipoenvio, local_libro ) ";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '', '$fecha', '$periodo', '$nombre_doc', '0', '$tipolibro', '$tipoenvio', $numerodelocal )";
		$rs_operacion=mysql_query($query_operacion);
		$FolioNotificacion=mysql_insert_id();
						
		//echo $consulta;
			
		//====================================================================
		//                            INICIO LIBRO
		//====================================================================
		$xml = new DomDocument('1.0', 'ISO-8859-1');
			
		$root = $xml->createElement('LibroCompraVenta');
		$atributo=$xml->createAttribute('xmlns');
		$atributo->value = 'http://www.sii.cl/SiiDte';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xmlns:xsi');
		$atributo->value = 'http://www.w3.org/2001/XMLSchema-instance';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('version');
		$atributo->value = '1.0';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xsi:schemaLocation');
		$atributo->value = 'http://www.sii.cl/SiiDte LibroCV_v10.xsd';
		$resultado=$root->appendChild($atributo);
		$root = $xml->appendChild($root);
			
		$EnvioLibro=$xml->createElement('EnvioLibro');
		$atributo=$xml->createAttribute('ID');
		$atributo->value = 'ID'.$periodo;
		$resultado=$EnvioLibro->appendChild($atributo);	
		$resultado=$root->appendChild($EnvioLibro);					
								
			$Caratula=$xml->createElement('Caratula');
			$resultado=$EnvioLibro->appendChild($Caratula);		

				$RutEmisorLibro=$xml->createElement('RutEmisorLibro', $RUTdelEmisor );
				$resultado=$Caratula->appendChild($RutEmisorLibro);		
			
				$RutEnvia=$xml->createElement('RutEnvia', $RutEnvia );
				$resultado=$Caratula->appendChild($RutEnvia);		
			
				$PeriodoTributario=$xml->createElement('PeriodoTributario', $periodo );
				$resultado=$Caratula->appendChild($PeriodoTributario);		
			
				$FchResol=$xml->createElement('FchResol', $FchResol );
				$resultado=$Caratula->appendChild($FchResol);		
			
				$NroResol=$xml->createElement('NroResol', $NumResol );
				$resultado=$Caratula->appendChild($NroResol);		
			
				$TipoOperacion=$xml->createElement('TipoOperacion', 'VENTA' );
				$resultado=$Caratula->appendChild($TipoOperacion);		
			
				$TipoLibro=$xml->createElement('TipoLibro', $tipolibro );
				$resultado=$Caratula->appendChild($TipoLibro);		
			
				$TipoEnvio=$xml->createElement('TipoEnvio', $tipoenvio );
				$resultado=$Caratula->appendChild($TipoEnvio);	
				
				if ( $rectifica<>'' ) {
					$CodAutRec=$xml->createElement('CodAutRec', $rectifica );
					$resultado=$Caratula->appendChild($CodAutRec);		
				}
				
				//==================================================================
				//   SI EL TIPO ENVIO ES PARCIAL SE UTILIZA NUMERO DE SEGMENTO
				//==================================================================
				
				//if ( $TipoEnvio=='PARCIAL' ) {			

				//	$NroSegmento=$xml->createElement('NroSegmento', $tipoenvio );
				//	$resultado=$Caratula->appendChild($NroSegmento);	
				//}
				
		if ( mysql_num_rows($res_envio) > 0 ) {			
		
			if ( $tipolibro=='ESPECIAL' ) {
				$Folio_Notificacion=$xml->createElement('FolioNotificacion', $FolioNotificacion );
				$resultado=$Caratula->appendChild($Folio_Notificacion);		
			}
			
			$ResumenPeriodo=$xml->createElement('ResumenPeriodo');
			$resultado=$EnvioLibro->appendChild($ResumenPeriodo);	
				
			$contador=0; $ok_boletas=0;
			while ( $contador < mysql_num_rows($res_envio) ) {		

				$TpoDoc = trim(mysql_result( $res_envio, $contador, "TpoDoc" ));
				$TotDoc = mysql_result( $res_envio, $contador, "TotDoc" );
				$TotMntExe = mysql_result( $res_envio, $contador, "TotMntExe" );
				$TotMntNeto = mysql_result( $res_envio, $contador, "TotMntNeto" );
				$TotMntIVA = mysql_result( $res_envio, $contador, "TotMntIVA" );
				$TotIVAFueraPlazo = mysql_result( $res_envio, $contador, "TotIVAFueraPlazo" );
				$TotMntTotal = mysql_result( $res_envio, $contador, "TotMntTotal" );
				
				if ( $TpoDoc<>'350' ) {

					$TotalesPeriodo=$xml->createElement('TotalesPeriodo');
					$resultado=$ResumenPeriodo->appendChild($TotalesPeriodo);		

						if ( $TpoDoc=='35' ) {
							$TotDoc=$TotDoc+$sumaboletas_tc;
							$TotMntNeto=$TotMntNeto+$TotMntNeto_tc;
							$TotMntIVA=$TotMntIVA+$TotMntIVA_tc;
							$TotMntTotal=$TotMntTotal+$TotMntTotal_tc;
							$ok_boletas=1;
						}
					
						$LTpoDoc=$xml->createElement('TpoDoc', $TpoDoc );
						$resultado=$TotalesPeriodo->appendChild($LTpoDoc);
						
						$LTotDoc=$xml->createElement('TotDoc', $TotDoc );
						$resultado=$TotalesPeriodo->appendChild($LTotDoc);
						
						$LTotMntExe=$xml->createElement('TotMntExe', $TotMntExe );
						$resultado=$TotalesPeriodo->appendChild($LTotMntExe);
							
						$LTotMntNeto=$xml->createElement('TotMntNeto', $TotMntNeto );
						$resultado=$TotalesPeriodo->appendChild($LTotMntNeto);
							
						$LTotMntIVA=$xml->createElement('TotMntIVA', $TotMntIVA );
						$resultado=$TotalesPeriodo->appendChild($LTotMntIVA);
						
/*						
Linea:29 cvc-complex-type.2.4.a: 
Invalid content was found starting with element 'TotIVAFueraPlazo'. One of '

{"http://www.sii.cl/SiiDte":TotOtrosImp, 
"http://www.sii.cl/SiiDte":TotImpSinCredito, 
"http://www.sii.cl/SiiDte":TotOpIVARetTotal, 
"http://www.sii.cl/SiiDte":TotIVARetTotal, 
"http://www.sii.cl/SiiDte":TotOpIVARetParcial, 
"http://www.sii.cl/SiiDte":TotIVARetParcial, 
"http://www.sii.cl/SiiDte":TotCredEC, 
"http://www.sii.cl/SiiDte":TotDepEnvase, 
"http://www.sii.cl/SiiDte":TotLiquidaciones, 
"http://www.sii.cl/SiiDte":TotMntTotal}' is expected.						

*/
						
						$LTotIVAFueraPlazo=$xml->createElement('TotIVAFueraPlazo', $TotIVAFueraPlazo );
						$resultado=$TotalesPeriodo->appendChild($LTotIVAFueraPlazo);
						
						//===========================================================================
						// SE SUMAN LOS IMPUESTOS ADICIONALES DE FACTURAS
						//===========================================================================
						if ( $TpoDoc=='33' ) {						
							$query_imptos = " SELECT ld.tipodocumento, count( tipodocumento ) AS TotDoc, fl.cod_impto as CodImp,  ";
							$query_imptos.= " sum( fl.precio * fl.cantidad ) AS importe, sum( importe * ai.porcentaje /100 ) as TotMntImp ";
							$query_imptos.= " FROM librodiario AS ld ";
							$query_imptos.= " LEFT JOIN factulinea AS fl ON ld.coddocumento = fl.codfactura ";
							$query_imptos.= " LEFT JOIN articulos_imptos AS ai ON ai.cod_sii = fl.cod_impto ";
							$query_imptos.= " WHERE fl.cod_impto >0 ";
							$query_imptos.= " AND ld.tipodocumento=$TpoDoc";
							$query_imptos.= " AND ld.fecha_libro >= '$fechainicio' ";
							$query_imptos.= " AND ld.fecha_libro <= '$fechafin' ";
							$query_imptos.= " GROUP BY ld.tipodocumento, fl.cod_impto ";
						}		
						
						//===========================================================================
						// SE SUMAN LOS IMPUESTOS ADICIONALES DE NOTAS DE CREDITO
						//===========================================================================
						if ( $TpoDoc=='61' ) {						
							$query_imptos = " SELECT ld.tipodocumento, count( tipodocumento ) AS TotDoc, fl.cod_impto as CodImp,  ";
							$query_imptos.= " sum( fl.precio * fl.cantidad ) AS importe, sum( importe * ai.porcentaje /100 ) as TotMntImp ";
							$query_imptos.= " FROM librodiario AS ld ";
							$query_imptos.= " LEFT JOIN ncred_linea AS fl ON ld.coddocumento = fl.coddoc ";
							$query_imptos.= " LEFT JOIN articulos_imptos AS ai ON ai.cod_sii = fl.cod_impto ";
							$query_imptos.= " WHERE fl.cod_impto >0 ";
							$query_imptos.= " AND ld.tipodocumento=$TpoDoc";
							$query_imptos.= " AND ld.fecha_libro >= '$fechainicio' ";
							$query_imptos.= " AND ld.fecha_libro <= '$fechafin' ";
							$query_imptos.= " GROUP BY ld.tipodocumento, fl.cod_impto ";
						}		
						
						//===========================================================================
						// SE SUMAN LOS IMPUESTOS ADICIONALES DE NOTAS DE DEBITO
						//===========================================================================
						if ( $TpoDoc=='56' ) {						
							$query_imptos = " SELECT ld.tipodocumento, count( tipodocumento ) AS TotDoc, fl.cod_impto as CodImp,  ";
							$query_imptos.= " sum( fl.precio * fl.cantidad ) AS importe, sum( importe * ai.porcentaje /100 ) as TotMntImp ";
							$query_imptos.= " FROM librodiario AS ld ";
							$query_imptos.= " LEFT JOIN ndebito_linea AS fl ON ld.coddocumento = fl.coddoc ";
							$query_imptos.= " LEFT JOIN articulos_imptos AS ai ON ai.cod_sii = fl.cod_impto ";
							$query_imptos.= " WHERE fl.cod_impto >0 ";
							$query_imptos.= " AND ld.tipodocumento=$TpoDoc";
							$query_imptos.= " AND ld.fecha_libro >= '$fechainicio' ";
							$query_imptos.= " AND ld.fecha_libro <= '$fechafin' ";
							$query_imptos.= " GROUP BY ld.tipodocumento, fl.cod_impto ";
						}		
						
						$rs_imptos=mysql_query($query_imptos);
						$contador_imptos=0;
						while ( $contador_imptos < mysql_num_rows($rs_imptos) ) {		
						
							$CodImp = number_format( mysql_result( $rs_imptos, $contador_imptos, "CodImp" ), 0,"","");
							$TotMntImp = number_format( mysql_result( $rs_imptos, $contador_imptos, "TotMntImp" ), 0,"","");
						
							$TotOtrosImp=$xml->createElement( 'TotOtrosImp' );
							$resultado=$TotalesPeriodo->appendChild($TotOtrosImp);
							
								$CodImpa=$xml->createElement('CodImp', $CodImp );
								$resultado=$TotOtrosImp->appendChild($CodImpa);
							
								$TotMntImpa=$xml->createElement('TotMntImp', $TotMntImp );
								$resultado=$TotOtrosImp->appendChild($TotMntImpa);
						
							$contador_imptos++;
						
						}
						//===========================================================================
						//===========================================================================
						
						$LTotMntTotal=$xml->createElement('TotMntTotal', $TotMntTotal );
						$resultado=$TotalesPeriodo->appendChild($LTotMntTotal);
				}
				
				$contador=$contador+1;
			}
			//===========================================================
			//    SE AGREGAN LAS BOLETAS SUMADAS ANTERIORMENTE
			//===========================================================
			if ( $ok_boletas==0 and $rango_boleta==1 ) {
			
				$TotalesPeriodo=$xml->createElement('TotalesPeriodo');
				$resultado=$ResumenPeriodo->appendChild($TotalesPeriodo);		

					$TpoDoc=35;
					$TotDoc=$sumaboletas_tc;
					$TotMntNeto=$TotMntNeto_tc;
					$TotMntIVA=$TotMntIVA_tc;
					$TotMntTotal=$TotMntTotal_tc;
					
					$LTpoDoc=$xml->createElement('TpoDoc', $TpoDoc );
					$resultado=$TotalesPeriodo->appendChild($LTpoDoc);
						
					$LTotDoc=$xml->createElement('TotDoc', $TotDoc );
					$resultado=$TotalesPeriodo->appendChild($LTotDoc);
						
					$LTotMntExe=$xml->createElement('TotMntExe', $TotMntExe );
					$resultado=$TotalesPeriodo->appendChild($LTotMntExe);
							
					$LTotMntNeto=$xml->createElement('TotMntNeto', $TotMntNeto );
					$resultado=$TotalesPeriodo->appendChild($LTotMntNeto);
							
					$LTotMntIVA=$xml->createElement('TotMntIVA', $TotMntIVA );
					$resultado=$TotalesPeriodo->appendChild($LTotMntIVA);
							
					$LTotIVAFueraPlazo=$xml->createElement('TotIVAFueraPlazo', $TotIVAFueraPlazo );
					$resultado=$TotalesPeriodo->appendChild($LTotIVAFueraPlazo);
							
					$LTotMntTotal=$xml->createElement('TotMntTotal', $TotMntTotal );
					$resultado=$TotalesPeriodo->appendChild($LTotMntTotal);
			}

			//===========================================================
			//===========================================================
			//   SE AGREGA DETALLE DE VENTAS, SOLO DTES NO ELECTRONICOS
			//   NO SE AGREGA DETALLE DE BOLETAS, SOLO TOTALES EN 
			//   RESUMEN PERIODO
			//
			//	 SI NO HAY VENTAS O COMPRAS SE ENVIA SOLO LA CARATULA
			//
			//   EN EL LIBRO DE COMPRAS SI SE DEBE AGREGAR DETALLE
			//   DE DTE ELECTRONICOS Y NO ELECTRONICOS
			//===========================================================
			//===========================================================
			$cons_detalle = " SELECT * ";
			$cons_detalle.= " FROM librodiario ";
			$cons_detalle.= " WHERE  ";
			$cons_detalle.= " id_libro=0 AND ";
			$cons_detalle.= " numdoc>0 AND  ";
			$cons_detalle.= " tipo='V' AND  ";
			$cons_detalle.= " fecha_libro>='$fechainicio' AND ";
			$cons_detalle.= " fecha_libro<='$fechafin' ";
			$res_det_envio = mysql_query($cons_detalle);			
			$cont_det=0;
			while ( $cont_det < mysql_num_rows($res_det_envio) ) {		
			
				$tipodocumento = mysql_result( $res_det_envio, $cont_det, "tipodocumento" );

				if ( $tipodocumento==30 OR $tipodocumento==60 ) {
			
					$LDetalle=$xml->createElement('Detalle');
					$resultado=$EnvioLibro->appendChild($LDetalle);	
				
						$LTpoDoc=$xml->createElement('TpoDoc', $tipodocumento );
						$resultado=$LDetalle->appendChild($LTpoDoc);	
				
						$numdoc = mysql_result( $res_det_envio, $cont_det, "numdoc" );
						$Lnumdoc=$xml->createElement('NroDoc', $numdoc );
						$resultado=$LDetalle->appendChild($Lnumdoc);	
				
						//$LTpoImp=$xml->createElement('TpoImp', '1' );
						//$resultado=$LDetalle->appendChild($LTpoImp);	
				
						$LTasaImp=$xml->createElement('TasaImp', '19.00' );
						$resultado=$LDetalle->appendChild($LTasaImp);	
				
						$fecha = mysql_result( $res_det_envio, $cont_det, "fecha" );
						$LFchDoc=$xml->createElement('FchDoc', $fecha );
						$resultado=$LDetalle->appendChild($LFchDoc);	
				
						$rutdoc = mysql_result( $res_det_envio, $cont_det, "rutdoc" );
						$LRUTDoc=$xml->createElement('RUTDoc', str_replace( '.', '', $rutdoc ) );
						$resultado=$LDetalle->appendChild($LRUTDoc);	
				
						$rznsoc = mysql_result( $res_det_envio, $cont_det, "rznsoc" );
						$LRznSoc=$xml->createElement('RznSoc', $rznsoc );
						$resultado=$LDetalle->appendChild($LRznSoc);	
				
						$totalexento = mysql_result( $res_det_envio, $cont_det, "totalexento" );
						$LMntExe=$xml->createElement('MntExe', $totalexento );
						$resultado=$LDetalle->appendChild($LMntExe);	
				
						$totalneto = mysql_result( $res_det_envio, $cont_det, "totalneto" );
						$LMntNeto=$xml->createElement('MntNeto', $totalneto );
						$resultado=$LDetalle->appendChild($LMntNeto);	
						
						$totaliva = mysql_result( $res_det_envio, $cont_det, "totaliva" );
						$LMntIVA=$xml->createElement('MntIVA', $totaliva );
						$resultado=$LDetalle->appendChild($LMntIVA);	
						
						/*
						//=================================================================
						//   SE AGREGA LOS IMPUESTOS ADICIONALES SI CORRESPONDE
						//   AGRUPADA PARA LA FACTURA Y POR CODIGO DE IMPUESTO
						//=================================================================

						$query_imptos = " SELECT fa.codfactura, fl.cod_impto as CodImp, sum(fl.importe) as TotMntImp ";
						$query_imptos.= " FROM facturas AS fa ";
						$query_imptos.= " LEFT JOIN factulinea AS fl ON fa.codfactura=fl.codfactura ";
						$query_imptos.= " WHERE fl.cod_impto>0 ";
						$query_imptos.= " GROUP BY fl.cod_impto ";
						$query_imptos.= " ORDER BY fa.codfactura DESC ";
						//$rs_imptos=mysql_query($query_imptos);
						
						$contador_imptos=0;
						while ( $contador_imptos < mysql_num_rows($rs_imptos) ) {		
						
							$CodImp = mysql_result( $rs_imptos, $contador_imptos, "CodImp" );
							$TasaImp = mysql_result( $rs_imptos, $contador_imptos, "TasaImp" );
							$MntImp = mysql_result( $rs_imptos, $contador_imptos, "MntImp" );
						
							$OtrosImp=$xml->createElement( 'OtrosImp' );
							$resultado=$LDetalle->appendChild($OtrosImp);
							
								$CodImpa=$xml->createElement('CodImp', $CodImp );
								$resultado=$OtrosImp->appendChild($CodImpa);
							
								$TasaImpa=$xml->createElement('TasaImp', $TasaImp );
								$resultado=$OtrosImp->appendChild($TasaImpa);
						
								$MntImpa=$xml->createElement('MntImp', $MntImp );
								$resultado=$OtrosImp->appendChild($MntImpa);
						
							$contador_imptos++;
						
						}
						//=================================================================
						//=================================================================
						*/
				
						$total = mysql_result( $res_det_envio, $cont_det, "total" );
						$LMntTotal=$xml->createElement('MntTotal', $total );
						$resultado=$LDetalle->appendChild($LMntTotal);	
				}
				$cont_det=$cont_det+1;
			}
			
			//======================================================================
			//   SI HAY REGISTROS SE MARCAN CON EL ID DEL LIBRO EN EL LIBRODIARIO
			//======================================================================
			$act_libro = " UPDATE librodiario ";
			$act_libro.= " SET id_libro=$FolioNotificacion ";
			$act_libro.= " WHERE numdoc>0 AND tipo='V' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
			$res_act_libro = mysql_query($act_libro);
			
		}
			
		///echo "<BR>".$contador;
			
		$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
		$TmstFirma=$xml->createElement('TmstFirma', $timestamp );
		$resultado=$EnvioLibro->appendChild($TmstFirma);

		//====================================================================
		//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
		//====================================================================
		$Signature=$xml->createElement('Signature');
		$atributo=$xml->createAttribute('xmlns');
		$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
		$resultado=$Signature->appendChild($atributo);	
		$resultado=$root->appendChild($Signature);
									
			$SignedInfo=$xml->createElement('SignedInfo');
			$resultado=$Signature->appendChild($SignedInfo);
									
				$CanonicalizationMethod=$xml->createElement('CanonicalizationMethod');
				$atributo=$xml->createAttribute('Algorithm');
				$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
				$resultado=$CanonicalizationMethod->appendChild($atributo);	
				$resultado=$SignedInfo->appendChild($CanonicalizationMethod);

				$SignatureMethod=$xml->createElement('SignatureMethod');
				$atributo=$xml->createAttribute('Algorithm');
				$atributo->value = 'http://www.w3.org/2000/09/xmldsig#rsa-sha1';
				$resultado=$SignatureMethod->appendChild($atributo);	
				$resultado=$SignedInfo->appendChild($SignatureMethod);

				$Reference=$xml->createElement('Reference');
				$atributo=$xml->createAttribute('URI');
				$atributo->value = '#ID'.$periodo;
				$resultado=$Reference->appendChild($atributo);	
				$resultado=$SignedInfo->appendChild($Reference);

					$Transforms=$xml->createElement('Transforms');
					$resultado=$Reference->appendChild($Transforms);

						$Transform=$xml->createElement('Transform');
						$atributo=$xml->createAttribute('Algorithm');
						$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
						$resultado=$Transform->appendChild($atributo);	
						$resultado=$Transforms->appendChild($Transform);

					$DigestMethod=$xml->createElement('DigestMethod');
					$atributo=$xml->createAttribute('Algorithm');
					$atributo->value = 'http://www.w3.org/2000/09/xmldsig#sha1';
					$resultado=$DigestMethod->appendChild($atributo);	
					$resultado=$Reference->appendChild($DigestMethod);

					$DigestValue=$xml->createElement('DigestValue');
					$resultado=$Reference->appendChild($DigestValue);

			$SignatureValue=$xml->createElement('SignatureValue');
			$resultado=$Signature->appendChild($SignatureValue);

			$KeyInfo=$xml->createElement('KeyInfo');
			$resultado=$Signature->appendChild($KeyInfo);
								
				$KeyValue=$xml->createElement('KeyValue');
				$resultado=$KeyInfo->appendChild($KeyValue);
						
				$X509Data=$xml->createElement('X509Data');
				$resultado=$KeyInfo->appendChild($X509Data);
											
					$X509Certificate=$xml->createElement('X509Certificate');
					$resultado=$X509Data->appendChild($X509Certificate);
										
		//====================================================================
		//       FIN ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
		//====================================================================
					
		$xml->formatOutput = true;
		$strings_xml = $xml->saveXML();
		$xml->save( 'C:\xampplite\htdocs\fm\xml_dte\libros\\'.$nombre_doc.'.xml' );
			
		//=======================================================
		//        SE FIRMA LIBRO CON CERTIFICADO DIGITAL
		//=======================================================
		$nombre_doc_firmado  = $nombre_doc.'_firmado.xml';
		if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\libros\\'.$nombre_doc.'.xml' ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\libro.dtd --id-attr:ID ID'.date(Ym).' --output C:\xampplite\htdocs\fm\xml_dte\libros\\';
			$comando.= $nombre_doc_firmado;
			$comando.= ' C:\xampplite\htdocs\fm\xml_dte\libros\\';
			$comando.= $nombre_doc.'.xml';
			exec($comando); 
		} else { 
			echo "No existe: ".'C:\xampplite\htdocs\fm\xml_dte\libros\\'.$nombre_doc.'.xml'; 
		}
		
		return($FolioNotificacion);
	}
	
?> 

