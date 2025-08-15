<?php

	include( "../conectar.php" ); 
	
	function genera_libro_c( $fechainicio, $fechafin, $periodo, $tipoenvio, $tipolibro, $rectifica ) {
	
		require_once ("../funciones/trae_parametros.php");	
		
		$consulta = " SELECT ";
		$consulta.= " tipodocumento AS TpoDoc, ";
		$consulta.= " count( tipodocumento ) AS TotDoc,  ";
		$consulta.= " sum( totalexento ) AS TotMntExe,  ";
		$consulta.= " sum( totalneto ) AS TotMntNeto,  ";
		$consulta.= " sum( totaliva ) AS TotMntIVA,  ";
		$consulta.= " sum( `ivafueraplazo` ) AS TotIVAFueraPlazo,  ";
		$consulta.= " sum( total ) AS TotMntTotal  ";
		$consulta.= " FROM librodiario ";
		$consulta.= " WHERE id_libro=0 AND numdoc>0 AND upper(tipo)='C' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
		$consulta.= " GROUP BY tipodocumento ";
		$res_envio = mysql_query($consulta);
		
		
		$nombre_doc='Libro_Compras_'.$periodo;
			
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
		$query_operacion = " INSERT INTO sii_envio_compras ";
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
			
				$TipoOperacion=$xml->createElement('TipoOperacion', 'COMPRA' );
				$resultado=$Caratula->appendChild($TipoOperacion);		
			
				$TipoLibro=$xml->createElement('TipoLibro', $tipolibro );
				$resultado=$Caratula->appendChild($TipoLibro);		
			
				$TipoEnvio=$xml->createElement('TipoEnvio', $tipoenvio );
				$resultado=$Caratula->appendChild($TipoEnvio);		
			
				if ( $rectifica<>'' ) {
					$CodAutRec=$xml->createElement('CodAutRec', $rectifica );
					$resultado=$Caratula->appendChild($CodAutRec);		
				}
				
				//$FolioNotificacion=$xml->createElement('FolioNotificacion', $FolioNotificacion );
				//$resultado=$Caratula->appendChild($FolioNotificacion);		
			
			
		if ( mysql_num_rows($res_envio) > 0 ) {
		
			$ResumenPeriodo=$xml->createElement('ResumenPeriodo');
			$resultado=$EnvioLibro->appendChild($ResumenPeriodo);	
		
			$contador=0;
			while ( $contador < mysql_num_rows($res_envio) ) {		

				$TpoDoc = mysql_result( $res_envio, $contador, "TpoDoc" );
				$TotDoc = mysql_result( $res_envio, $contador, "TotDoc" );
				$TotMntExe = mysql_result( $res_envio, $contador, "TotMntExe" );
				$TotMntNeto = mysql_result( $res_envio, $contador, "TotMntNeto" );
				$TotMntIVA = mysql_result( $res_envio, $contador, "TotMntIVA" );
				$TotIVAFueraPlazo = mysql_result( $res_envio, $contador, "TotIVAFueraPlazo" );
				$TotMntTotal = mysql_result( $res_envio, $contador, "TotMntTotal" );
			
				$TotalesPeriodo=$xml->createElement('TotalesPeriodo');
				$resultado=$ResumenPeriodo->appendChild($TotalesPeriodo);		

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
					
					//$LTotIVAFueraPlazo=$xml->createElement('TotIVAFueraPlazo', $TotIVAFueraPlazo );
					//$resultado=$TotalesPeriodo->appendChild($LTotIVAFueraPlazo);

				//========================================================
				// SE BSUCA TotIVANoRec
				//========================================================
				$cont_par=1;				
				while ( $cont_par < 10 ) {		

					$con_iva_norec = " SELECT ";
					$con_iva_norec.= " tipodocumento AS TpoDoc, ";
					$con_iva_norec.= " count( tipodocumento ) AS TotOpIVANoRec,  ";
					$con_iva_norec.= " sum( MntIVANoRec ) AS TotMntIVANoRec  ";
					$con_iva_norec.= " FROM librodiario ";
					$con_iva_norec.= " WHERE ";
					$con_iva_norec.= " id_libro=0 AND  ";
					$con_iva_norec.= " numdoc>0 AND ";
					$con_iva_norec.= " tipo='C' AND ";
					$con_iva_norec.= " fecha_libro>='$fechainicio' AND ";
					$con_iva_norec.= " fecha_libro<='$fechafin' AND ";
					$con_iva_norec.= " tipodocumento=$TpoDoc AND ";
					$con_iva_norec.= " CodIVANoRec=$cont_par ";
					$con_iva_norec.= " GROUP BY tipodocumento "; 
					$res_cons_norec = mysql_query($con_iva_norec);		
					$num_reg=mysql_num_rows($res_cons_norec);
					if ( 0 < $num_reg ) {
						$LTotIVANoRec=$xml->createElement('TotIVANoRec' );
						$resultado=$TotalesPeriodo->appendChild($LTotIVANoRec);

							$LTotIVAFueraPlazo=$xml->createElement('CodIVANoRec', $cont_par );
							$resultado=$LTotIVANoRec->appendChild($LTotIVAFueraPlazo);

							$TotOpIVANoRec = mysql_result( $res_cons_norec, 0, "TotOpIVANoRec" );
							$LTotOpIVANoRec=$xml->createElement('TotOpIVANoRec', $TotOpIVANoRec );
							$resultado=$LTotIVANoRec->appendChild($LTotOpIVANoRec);

							$TotMntIVANoRec = mysql_result( $res_cons_norec, 0, "TotMntIVANoRec" );
							$LTotMntIVANoRec=$xml->createElement('TotMntIVANoRec', $TotMntIVANoRec );
							$resultado=$LTotIVANoRec->appendChild($LTotMntIVANoRec);
					}	
					$cont_par = $cont_par + 1;
					if ( $cont_par==5 ) { $cont_par=9; }
						
				}
				
				//========================================================
				// SE BSUCA TotOpIVAUsoComun
				//========================================================
				$con_iva_norec = " SELECT ";
				$con_iva_norec.= " tipodocumento AS TpoDoc, ";
				$con_iva_norec.= " count( tipodocumento ) AS TotOpIVAUsoComun, ";
				$con_iva_norec.= " sum( TotIVAUsoComun ) AS TotIVAUsoComun, ";
				$con_iva_norec.= " sum( TotCredIVAUsoComun ) AS TotCredIVAUsoComun ";
				$con_iva_norec.= " FROM librodiario ";
				$con_iva_norec.= " WHERE ";
				$con_iva_norec.= " id_libro=0 AND ";
				$con_iva_norec.= " numdoc>0 AND ";
				$con_iva_norec.= " tipo='C' AND ";
				$con_iva_norec.= " fecha_libro>='$fechainicio' AND ";
				$con_iva_norec.= " fecha_libro<='$fechafin' AND ";
				$con_iva_norec.= " tipodocumento=$TpoDoc AND ";
				$con_iva_norec.= " FctProp>0 ";
				$con_iva_norec.= " GROUP BY tipodocumento "; 
				$res_cons_norec = mysql_query($con_iva_norec);		
				$num_reg=mysql_num_rows($res_cons_norec);
				if ( 0 < $num_reg ) {
					
					$TotOpIVAUsoComun = mysql_result( $res_cons_norec, 0, "TotOpIVAUsoComun" );
					$LTotOpIVAUsoComun=$xml->createElement('TotOpIVAUsoComun', $TotOpIVAUsoComun );
					$resultado=$TotalesPeriodo->appendChild($LTotOpIVAUsoComun);

					$TotIVAUsoComun = mysql_result( $res_cons_norec, 0, "TotIVAUsoComun" );
					$LTotIVAUsoComun=$xml->createElement('TotIVAUsoComun', $TotIVAUsoComun );
					$resultado=$TotalesPeriodo->appendChild($LTotIVAUsoComun);

					$LFctProp=$xml->createElement('FctProp', '0.6' );
					$resultado=$TotalesPeriodo->appendChild($LFctProp);

					$TotCredIVAUsoComun = mysql_result( $res_cons_norec, 0, "TotCredIVAUsoComun" );
					$LTotCredIVAUsoComun=$xml->createElement('TotCredIVAUsoComun', $TotCredIVAUsoComun );
					$resultado=$TotalesPeriodo->appendChild($LTotCredIVAUsoComun);
				}	
				
				//========================================================
				// SE BUSCA TotOtrosImp=15
				//========================================================
				$con_iva_norec = " SELECT ";
				$con_iva_norec.= " tipodocumento AS TpoDoc,  ";
				$con_iva_norec.= " sum( MntImp ) AS TotMntImp  ";
				$con_iva_norec.= " FROM librodiario ";
				$con_iva_norec.= " WHERE ";
				$con_iva_norec.= " id_libro=0 AND ";
				$con_iva_norec.= " numdoc>0 AND ";
				$con_iva_norec.= " tipo='C' AND ";
				$con_iva_norec.= " fecha_libro>='$fechainicio' AND ";
				$con_iva_norec.= " fecha_libro<='$fechafin' AND ";
				$con_iva_norec.= " tipodocumento=$TpoDoc AND ";
				$con_iva_norec.= " CodImp=15 ";
				$con_iva_norec.= " GROUP BY tipodocumento "; 
				$res_cons_norec = mysql_query($con_iva_norec);		
				$num_reg=mysql_num_rows($res_cons_norec);
				if ( 0 < $num_reg ) {
					$LTotOtrosImp=$xml->createElement('TotOtrosImp' );
					$resultado=$TotalesPeriodo->appendChild($LTotOtrosImp);

						$LTotIVAFueraPlazo=$xml->createElement('CodImp', 15 );
						$resultado=$LTotOtrosImp->appendChild($LTotIVAFueraPlazo);

						$TotMntImp = mysql_result( $res_cons_norec, 0, "TotMntImp" );
						$LTotMntImp=$xml->createElement('TotMntImp', $TotMntImp );
						$resultado=$LTotOtrosImp->appendChild($LTotMntImp);
				}						
					
				
				//===========================================================================
				//===========================================================================
				// 	SE SUMAN LOS IMPUESTOS ADICIONALES 
				//===========================================================================
				//===========================================================================
				$query_imptos = " SELECT ld.tipodocumento, count( tipodocumento ) AS TotDoc, fl.cod_impto as CodImp,  ";
				$query_imptos.= " sum( fl.precio * fl.cantidad ) AS importe, sum( importe * ai.porcentaje /100 ) as TotMntImp ";
				$query_imptos.= " FROM librodiario AS ld ";
				$query_imptos.= " LEFT JOIN factulinea AS fl ON ld.coddocumento = fl.codfactura ";
				$query_imptos.= " LEFT JOIN articulos_imptos AS ai ON ai.cod_sii = fl.cod_impto ";
				$query_imptos.= " WHERE fl.cod_impto > 0 ";
				$query_imptos.= " AND ld.tipodocumento=$TpoDoc";
				$query_imptos.= " AND ld.fecha_libro >= '$fechainicio' ";
				$query_imptos.= " AND ld.fecha_libro <= '$fechafin' ";
				$query_imptos.= " GROUP BY ld.tipodocumento, fl.cod_impto ";
				$rs_imptos=mysql_query($query_imptos);
				$contador_imptos=0;
				while ( $contador_imptos < mysql_num_rows($rs_imptos) ) {		
						
					$CodImp = number_format( mysql_result( $rs_imptos, $contador_imptos, "CodImp" ),0,"","");
					$TotMntImp = number_format( mysql_result( $rs_imptos, $contador_imptos, "TotMntImp" ),0,"","");
						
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
				
				
				if ( $TpoDoc==914 ) {
					
					//=====================================================================
					// SUMA VALORES TotMntActivoFijo y TotMntIVAActivoFijo para COD=914
					//=====================================================================
					$con_imp = " SELECT ";
					$con_imp.= " tipodocumento, ";
					$con_imp.= " sum( totaliva ) AS ttotaliva, ";
					$con_imp.= " sum( totalneto ) AS ttotalneto ";
					$con_imp.= " FROM librodiario ";
					$con_imp.= " WHERE ";
					$con_imp.= " id_libro=0 AND ";
					$con_imp.= " numdoc>0 AND ";
					$con_imp.= " tipo='C' AND ";
					$con_imp.= " fecha_libro>='$fechainicio' AND ";
					$con_imp.= " fecha_libro<='$fechafin' AND ";
					$con_imp.= " tipodocumento=$TpoDoc ";
					$con_imp.= " GROUP BY tipodocumento "; 
					$res_cons_imp = mysql_query($con_imp);		
					$num_reg=mysql_num_rows($res_cons_imp);
					if ( 0 < $num_reg ) {
						$TotMntActivoFijo = mysql_result( $res_cons_imp, 0, "ttotalneto" );
						$LTotMntActivoFijo=$xml->createElement('TotMntActivoFijo', $TotMntActivoFijo );
						$resultado=$TotalesPeriodo->appendChild($LTotMntActivoFijo);

						$TotMntIVAActivoFijo = mysql_result( $res_cons_imp, 0, "ttotaliva" );
						$LTotMntIVAActivoFijo=$xml->createElement('TotMntIVAActivoFijo', $TotMntIVAActivoFijo );
						$resultado=$TotalesPeriodo->appendChild($LTotMntIVAActivoFijo);
					}	
						
				}
						
				$LTotMntTotal=$xml->createElement('TotMntTotal', $TotMntTotal );
				$resultado=$TotalesPeriodo->appendChild($LTotMntTotal);
				
				$contador=$contador+1;
			}
			
			//=======================================
			//   SE AGREGA DETALLE	
			//=======================================
			$cons_detalle = " SELECT * ";
			$cons_detalle.= " FROM librodiario ";
			$cons_detalle.= " WHERE  ";
			$cons_detalle.= " id_libro=0 AND ";
			$cons_detalle.= " numdoc>0 AND  ";
			$cons_detalle.= " tipo='C' AND  ";
			$cons_detalle.= " fecha_libro>='$fechainicio' AND ";
			$cons_detalle.= " fecha_libro<='$fechafin' ";
			$res_det_envio = mysql_query($cons_detalle);			
			$cont_det=0;
			while ( $cont_det < mysql_num_rows($res_det_envio) ) {		
			
			
				$LDetalle=$xml->createElement('Detalle');
				$resultado=$EnvioLibro->appendChild($LDetalle);	
			
					$tipodocumento = mysql_result( $res_det_envio, $cont_det, "tipodocumento" );
					$LTpoDoc=$xml->createElement('TpoDoc', $tipodocumento );
					$resultado=$LDetalle->appendChild($LTpoDoc);	
			
					$numdoc = mysql_result( $res_det_envio, $cont_det, "numdoc" );
					$Lnumdoc=$xml->createElement('NroDoc', $numdoc );
					$resultado=$LDetalle->appendChild($Lnumdoc);	
			
					$LTpoImp=$xml->createElement('TpoImp', '1' );
					$resultado=$LDetalle->appendChild($LTpoImp);	
			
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

					//=======================================
					//        SE BUSCA IVAUsoComun
					//=======================================
					$IVAUsoComun = mysql_result( $res_det_envio, $cont_det, "TotIVAUsoComun" );
					if ( $IVAUsoComun>0 ) {
						$LIVAUsoComun=$xml->createElement( 'IVAUsoComun', $IVAUsoComun );
						$resultado=$LDetalle->appendChild($LIVAUsoComun);					
					}
					
					//=======================================
					//        SE BUSCA IVANoRec
					//=======================================
					$CodIVANoRec = mysql_result( $res_det_envio, $cont_det, "CodIVANoRec" );
					$MntIVANoRec = mysql_result( $res_det_envio, $cont_det, "MntIVANoRec" );
					if ( $MntIVANoRec>0 ) {
						$LMntNeto=$xml->createElement( 'IVANoRec' );
						$resultado=$LDetalle->appendChild($LMntNeto);					

						$LCodIVANoRec=$xml->createElement( 'CodIVANoRec', $CodIVANoRec );
						$resultado=$LMntNeto->appendChild($LCodIVANoRec);					
					
						$LMntIVANoRec=$xml->createElement( 'MntIVANoRec', $MntIVANoRec );
						$resultado=$LMntNeto->appendChild($LMntIVANoRec);					
					}
			
					if ( $IVAUsoComun==0 AND $MntIVANoRec==0 ) {
						$totaliva = mysql_result( $res_det_envio, $cont_det, "totaliva" );
						$LMntIVA=$xml->createElement('MntIVA', $totaliva );
						$resultado=$LDetalle->appendChild($LMntIVA);	
					}
					
					//=======================================
					//   CAMPOS PARA IMPORTACIONES COD=914
					//=======================================
					if ( $tipodocumento == 914 ) {
						$MntActivoFijo=$xml->createElement('MntActivoFijo', $totalneto );
						$resultado=$LDetalle->appendChild($MntActivoFijo);	
				
						$MntIVAActivoFijo=$xml->createElement('MntIVAActivoFijo', $totaliva );
						$resultado=$LDetalle->appendChild($MntIVAActivoFijo);	
					}
					
					//=======================================
					//        SE BUSCA OtrosImp
					//=======================================
					$CodImp = mysql_result( $res_det_envio, $cont_det, "CodImp" );
					$TasaImp = mysql_result( $res_det_envio, $cont_det, "TasaImp" );
					$MntImp = mysql_result( $res_det_envio, $cont_det, "MntImp" );
					if ( $CodImp>0 ) {
						$LOtrosImp=$xml->createElement( 'OtrosImp' );
						$resultado=$LDetalle->appendChild($LOtrosImp);					

						$LCodImp=$xml->createElement( 'CodImp', $CodImp );
						$resultado=$LOtrosImp->appendChild($LCodImp);					
					
						$LTasaImp=$xml->createElement( 'TasaImp', $TasaImp );
						$resultado=$LOtrosImp->appendChild($LTasaImp);					

						$LMntImp=$xml->createElement( 'MntImp', $MntImp );
						$resultado=$LOtrosImp->appendChild($LMntImp);					
					}
			
					$total = mysql_result( $res_det_envio, $cont_det, "total" );
					$LMntTotal=$xml->createElement('MntTotal', $total );
					$resultado=$LDetalle->appendChild($LMntTotal);	
			
				$cont_det=$cont_det+1;
			}
			
			//======================================================================
			//   SI HAY REGISTROS SE MARCAN CON EL ID DEL LIBRO EN EL LIBRODIARIO
			//======================================================================
			$act_libro = " UPDATE librodiario ";
			$act_libro.= " SET id_libro=$FolioNotificacion ";
			$act_libro.= " WHERE id_libro=0 AND numdoc>0 AND tipo='C' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
			$res_act_libro = mysql_query($act_libro);
			
		} 
			
		echo "<BR>".$contador;
			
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

