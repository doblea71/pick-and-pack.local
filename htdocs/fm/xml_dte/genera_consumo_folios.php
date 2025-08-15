<?php

	include( "../conectar.php" ); 
	
	function genera_consumo_f( $fechainicio, $fechafin, $tipodte ) {
		
		require_once ("../funciones/trae_parametros.php");	
		
		$tipodte_origen=$tipodte;
		
		//====================================================================
		//                            INICIO LIBRO
		//====================================================================
		$xml = new DomDocument('1.0', 'ISO-8859-1');
			
		$root = $xml->createElement('ConsumoFolios');
		$atributo=$xml->createAttribute('xmlns');
		$atributo->value = 'http://www.sii.cl/SiiDte';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xmlns:xsi');
		$atributo->value = 'http://www.w3.org/2001/XMLSchema-instance';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xsi:schemaLocation');
		$atributo->value = 'http://www.sii.cl/SiiDte ConsumoFolio_v10.xsd';
		$resultado=$root->appendChild($atributo);
		$root = $xml->appendChild($root);

		$atributo=$xml->createAttribute('version');
		$atributo->value = '1.0';
		$resultado=$root->appendChild($atributo);
		
		$DocumentoConsumoFolios=$xml->createElement('DocumentoConsumoFolios');
		$atributo=$xml->createAttribute('ID');
		$atributo->value = 'ID'.$periodo;
		$resultado=$DocumentoConsumoFolios->appendChild($atributo);	
		$resultado=$root->appendChild($DocumentoConsumoFolios);					
								
			$Caratula=$xml->createElement('Caratula');
			$resultado=$DocumentoConsumoFolios->appendChild($Caratula);		
			
			$atributo=$xml->createAttribute('version');
			$atributo->value = '1.0';
			$resultado=$Caratula->appendChild($atributo);
			
				$RUTdelEmisor=param( 'RUT', 'valor' )."-".param( 'DVRUT', 'valor' );
				$RutEmisorLibro=$xml->createElement('RutEmisor', $RUTdelEmisor );
				$resultado=$Caratula->appendChild($RutEmisorLibro);		
			
				$RutEnvia=param( 'RUTENVIA', 'valor' )."-".param( 'DVRUTENVIA', 'valor' );
				$RutEnvia=$xml->createElement('RutEnvia', $RutEnvia );
				$resultado=$Caratula->appendChild($RutEnvia);		

				$desa=param( 'AMBIENTE', 'valor' );
				if ( $desa==1 ) {
					$NumResol=0;
					$FchResol=param( 'FECHARESCERTIFICACION', 'valor' );
				} else {		
					$NumResol=param( 'resolucion', 'valor' );			
					$FchResol=param( 'FECHARESOLUCION', 'valor' );
				}			
				$FchResol=$xml->createElement('FchResol', $FchResol );
				$resultado=$Caratula->appendChild($FchResol);		

				$NroResol=$xml->createElement('NroResol', $NumResol );
				$resultado=$Caratula->appendChild($NroResol);	
			
				$LFchInicio=$xml->createElement('FchInicio', $fechainicio );
				$resultado=$Caratula->appendChild($LFchInicio);		
			
				$LFchFinal=$xml->createElement('FchFinal', $fechafin );
				$resultado=$Caratula->appendChild($LFchFinal);		
			
				//$LCorrelativo=$xml->createElement('Correlativo', $FolioNotificacion );
				//$resultado=$Caratula->appendChild($LCorrelativo);		
				
		//=============================================================
		//                INGRESA REGISTRO PARA EL ENVIO
		//=============================================================
		$nombre_doc='ConsumoFolios_'.$tipodte_origen.'_'.$fechainicio.'_'.$fechafin.'_firmado';
		$fecha=date("Y-m-d");
		
		
		//=============================================================
		//           SE OBTIENE SECUENCIA DEL AÑO EN CURSO
		//=============================================================
		$elano = 0;
		$query_operacion = " SELECT max(year(fecha_inicio)) as elano FROM sii_envio_folios "; 
		$rs_operacion=mysql_query($query_operacion);
		$elano = mysql_result($rs_operacion,0,"elano");		
		
		$ano_fecha_inicio = substr($fechainicio,0,4);
		if ( $ano_fecha_inicio > $elano  ) {
			$elano = $ano_fecha_inicio;
		}
		
		$secu = 0;
		$query_operacion = " SELECT max(secuencia) as secu FROM sii_envio_folios where year(fecha_inicio)=$elano "; 
		$rs_operacion=mysql_query($query_operacion);
		$secu = mysql_result($rs_operacion,0,"secu");
		
		if ( $secu+1 < 999 ) {
			$secu = $secu + 1;
		} else {
			$secu = 1;
		}	
		
		$query_operacion = " INSERT INTO sii_envio_folios ";
		$query_operacion.= " ( id, secuencia, fecha_envio,	estado, trackid, tipodte, fecha_inicio, fecha_fin, archivo ) ";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '', $secu, '$fecha', 0, '', $tipodte_origen, '$fechainicio', '$fechafin', '$nombre_doc' )";
		$rs_operacion=mysql_query($query_operacion);
		$FolioNotificacion=mysql_insert_id();

		$LSecEnvio=$xml->createElement('SecEnvio', $secu );
		$resultado=$Caratula->appendChild($LSecEnvio);	
				
		$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
		$LTmstFirmaEnv=$xml->createElement('TmstFirmaEnv', $timestamp );
		$resultado=$Caratula->appendChild($LTmstFirmaEnv);	
				
		$contador=0;
		$dtetn='nok';
		$dtesu='nok';
		$dtecu='nok';
		$res_distintos = mysql_query( " SELECT distinct tipodocumento FROM librodiario WHERE numdoc>0 AND fecha>='$fechainicio' AND fecha<='$fechafin' ");
		while ( $contador < mysql_num_rows($res_distintos) ) {		
				
			$tipodte=mysql_result($res_distintos,$contador,"tipodocumento");	
				
			if ( $tipodte==39 OR $tipodte==61 OR $tipodte==41 ) {
				
				if ( $tipodte==39 ) { $dtetn='ok'; }
				if ( $tipodte==41 ) { $dtecu='ok'; }
				if ( $tipodte==61 ) { $dtesu='ok'; }
			
				//=============================================================
				//         RECUPERA LOS RANGOS DE BOLETAS Y LOS SUMA
				//=============================================================
				$consulta_tc = " SELECT tipodocumento AS TipoDocumento, sum( totalneto ) AS MntNeto, ";
				$consulta_tc.= " sum( totaliva ) AS MntIva, 19, sum( totalexento ) AS MntExento, ";
				$consulta_tc.= " sum( total ) AS MntTotal, count( tipodocumento ) AS FoliosEmitidos,  ";
				$consulta_tc.= " 0, count( tipodocumento ) AS FoliosUtilizados ";
				$consulta_tc.= " FROM librodiario ";
				$consulta_tc.= " WHERE tipodocumento=$tipodte ";
				$consulta_tc.= " AND numdoc >0 ";
				$consulta_tc.= " AND fecha>='$fechainicio' ";
				$consulta_tc.= " AND fecha<='$fechafin' ";
				$consulta_tc.= " GROUP BY tipodocumento ";
				
/*				
				SELECT tipodocumento AS TipoDocumento, sum( totalneto ) AS MntNeto, 
				sum( totaliva ) AS MntIva, 19, sum( totalexento ) AS MntExento, 
				sum( total ) AS MntTotal, count( tipodocumento ) AS FoliosEmitidos, 
				0, count( tipodocumento ) AS FoliosUtilizados 
				FROM librodiario 
				WHERE tipodocumento=39 
				AND numdoc >0 
				AND fecha>='2021-01-10' 
				AND fecha<='2021-01-10' 
				GROUP BY tipodocumento;
*/				
				
				$res_envio_tc = mysql_query($consulta_tc);
				if ( mysql_num_rows($res_envio_tc) > 0 ) {			
					$MntNeto = mysql_result( $res_envio_tc, 0, "MntNeto" );
					$MntIva = mysql_result( $res_envio_tc, 0, "MntIva" );
					$MntExento = mysql_result( $res_envio_tc, 0, "MntExento" );
					$MntTotal = mysql_result( $res_envio_tc, 0, "MntTotal" );
					$FoliosEmitidos = mysql_result( $res_envio_tc, 0, "FoliosEmitidos" );
					$FoliosUtilizados = mysql_result( $res_envio_tc, 0, "FoliosUtilizados" );

				} else {
					$MntNeto = 0;
					$MntIva = 0;
					$MntExento = 0;
					$MntTotal = 0;
					$FoliosEmitidos = 0;
					$FoliosUtilizados = 0;
				}
				
				$MntNeto = number_format( $MntNeto, 0, "", "" );
				$MntIva = number_format( $MntIva, 0, "", "" );
				
				//================================================================================
				// OBTIENE EL FOLIO INICIO Y FIN
				//================================================================================
				$consulta = " SELECT numdoc FROM librodiario ";
				$consulta.= " WHERE tipodocumento=$tipodte ";
				$consulta.= " AND numdoc >0 ";
				$consulta.= " AND fecha>='$fechainicio' ";
				$consulta.= " AND fecha<='$fechafin' ";
				$consulta.= " ORDER BY numdoc ASC ";
				$res_folio_ini = mysql_query($consulta);
				if ( mysql_num_rows($res_folio_ini) > 0 ) {			
					$folio_inicio = mysql_result( $res_folio_ini, 0, "numdoc" );
				} else {
					$folio_inicio = 0;
				}
				
				$consulta = " SELECT numdoc FROM librodiario ";
				$consulta.= " WHERE tipodocumento=$tipodte ";
				$consulta.= " AND numdoc >0 ";
				$consulta.= " AND fecha>='$fechainicio' ";
				$consulta.= " AND fecha<='$fechafin' ";
				$consulta.= " ORDER BY numdoc DESC ";
				$res_folio_ini = mysql_query($consulta);
				if ( mysql_num_rows($res_folio_ini) > 0 ) {			
					$folio_fin = mysql_result( $res_folio_ini, 0, "numdoc" );
				} else {
					$folio_fin = 0;
				}

				//================================================================================
				// SE SUMAN LOS TOTALES DE LOCALES
				//================================================================================
				if ( $tipodte==41 ) { 
					$consulta_loc = " SELECT ";
					$consulta_loc.= " sum(netocu) as ntcu, sum(mntivacu) as itcu, sum(mntoexentocu) as xtcu, sum(mnttotalcu) as ttcu, sum(emitidoscu) as etcu,";
					$consulta_loc.= " sum(anuladoscu) as atcu, sum(utilizadoscu) as utcu, inicialcu, finalcu ";
					$consulta_loc.= " FROM sii_envio_folios ";
					$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
					$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
					$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
					$consulta_loc.= " GROUP BY fecha_inicio ";			

/*
					SELECT 
					sum(netocu) as ntcu, sum(mntivacu) as itcu, sum(mntoexentocu) as xtcu, sum(mnttotalcu) as ttcu, sum(emitidoscu) as etcu,
					sum(anuladoscu) as atcu, sum(utilizadoscu) as utcu 
					FROM sii_envio_folios 
					WHERE trackid='FOLIOS DE LOCAL' 
					AND fecha_inicio>='2021-01-10' 
					AND fecha_inicio<='2021-01-10' 
					GROUP BY fecha_inicio ;

*/
					$res_locales_tc = mysql_query($consulta_loc);
					if ( mysql_num_rows($res_locales_tc) > 0 ) {			
						$loc_ntcu = mysql_result( $res_locales_tc, 0, "ntcu" );
						$loc_itcu = mysql_result( $res_locales_tc, 0, "itcu" );
						$loc_xtcu = mysql_result( $res_locales_tc, 0, "xtcu" );
						$loc_ttcu = mysql_result( $res_locales_tc, 0, "ttcu" );
						$loc_etcu = mysql_result( $res_locales_tc, 0, "etcu" );
						$loc_atcu = mysql_result( $res_locales_tc, 0, "atcu" );
						$loc_utcu = mysql_result( $res_locales_tc, 0, "utcu" );
						$loc_incu = mysql_result( $res_locales_tc, 0, "inicialcu" );
						$loc_ficu = mysql_result( $res_locales_tc, 0, "finalcu" );

					} else {
						$loc_ntcu = 0;
						$loc_itcu = 0;
						$loc_xtcu = 0;
						$loc_ttcu = 0;
						$loc_etcu = 0;
						$loc_atcu = 0;
						$loc_utcu = 0;
						$loc_incu = 0;
						$loc_ficu = 0;
					}
					$MntNeto = $MntNeto + $loc_ntcu;
					$MntIva = $MntIva + $loc_itcu;
					$MntExento = $MntExento + $loc_xtcu;
					$MntTotal = $MntTotal + $loc_ttcu;
					$FoliosEmitidos = $FoliosEmitidos + $loc_etcu;
					$FoliosUtilizados = $FoliosUtilizados + $loc_utcu;
				}				
				if ( $tipodte==39 ) { 
					$consulta_loc = " SELECT ";
					$consulta_loc.= " sum(netotn) as nttn, sum(mntivatn) as ittn, sum(mntoexentotn) as xttn, sum(mnttotaltn) as tttn, sum(emitidostn) as ettn,";
					$consulta_loc.= " sum(anuladostn) as attn, sum(utilizadostn) as uttn, inicialtn, finaltn ";
					$consulta_loc.= " FROM sii_envio_folios ";
					$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
					$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
					$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
					$consulta_loc.= " GROUP BY fecha_inicio ";			
					$res_locales_tc = mysql_query($consulta_loc);
					if ( mysql_num_rows($res_locales_tc) > 0 ) {			
						$loc_nttn = mysql_result( $res_locales_tc, 0, "nttn" );
						$loc_ittn = mysql_result( $res_locales_tc, 0, "ittn" );
						$loc_xttn = mysql_result( $res_locales_tc, 0, "xttn" );
						$loc_tttn = mysql_result( $res_locales_tc, 0, "tttn" );
						$loc_ettn = mysql_result( $res_locales_tc, 0, "ettn" );
						$loc_attn = mysql_result( $res_locales_tc, 0, "attn" );
						$loc_uttn = mysql_result( $res_locales_tc, 0, "uttn" );
						$loc_intn = mysql_result( $res_locales_tc, 0, "inicialtn" );
						$loc_fitn = mysql_result( $res_locales_tc, 0, "finaltn" );
					} else {
						$loc_nttn = 0;
						$loc_ittn = 0;
						$loc_xttn = 0;
						$loc_tttn = 0;
						$loc_ettn = 0;
						$loc_attn = 0;
						$loc_uttn = 0;
						$loc_intn = 0;
						$loc_fitn = 0;
					}
					$MntNeto = $MntNeto + $loc_nttn;
					$MntIva = $MntIva + $loc_ittn;
					$MntExento = $MntExento + $loc_xttn;
					$MntTotal = $MntTotal + $loc_tttn;
					$FoliosEmitidos = $FoliosEmitidos + $loc_ettn;
					$FoliosUtilizados = $FoliosUtilizados + $loc_uttn;
				}
				if ( $tipodte==61 ) { 
					$consulta_loc = " SELECT ";
					$consulta_loc.= " sum(netosu) as ntsu, sum(mntivasu) as itsu, sum(mntoexentosu) as xtsu, sum(mnttotalsu) as ttsu, sum(emitidossu) as etsu,";
					$consulta_loc.= " sum(anuladossu) as atsu, sum(utilizadossu) as utsu, inicialsu, finalsu ";
					$consulta_loc.= " FROM sii_envio_folios ";
					$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
					$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
					$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
					$consulta_loc.= " GROUP BY fecha_inicio ";				
					$res_locales_tc = mysql_query($consulta_loc);
					if ( mysql_num_rows($res_locales_tc) > 0 ) {			
						$loc_ntsu = mysql_result( $res_locales_tc, 0, "ntsu" );
						$loc_itsu = mysql_result( $res_locales_tc, 0, "itsu" );
						$loc_xtsu = mysql_result( $res_locales_tc, 0, "xtsu" );
						$loc_ttsu = mysql_result( $res_locales_tc, 0, "ttsu" );
						$loc_etsu = mysql_result( $res_locales_tc, 0, "etsu" );
						$loc_atsu = mysql_result( $res_locales_tc, 0, "atsu" );
						$loc_utsu = mysql_result( $res_locales_tc, 0, "utsu" );
						$loc_insu = mysql_result( $res_locales_tc, 0, "inicialsu" );
						$loc_fisu = mysql_result( $res_locales_tc, 0, "finalsu" );
					} else {
						$loc_ntsu = 0;
						$loc_itsu = 0;
						$loc_xtsu = 0;
						$loc_ttsu = 0;
						$loc_etsu = 0;
						$loc_atsu = 0;
						$loc_utsu = 0;
						$loc_insu = 0;
						$loc_fisu = 0;
					}
					$MntNeto = $MntNeto + $loc_ntsu;
					$MntIva = $MntIva + $loc_itsu;
					$MntExento = $MntExento + $loc_xtsu;
					$MntTotal = $MntTotal + $loc_ttsu;
					$FoliosEmitidos = $FoliosEmitidos + $loc_etsu;
					$FoliosUtilizados = $FoliosUtilizados + $loc_utsu;
				}
				
				$Fanulado_inicial=0;
				$Fanulado_final=0;				
				$Fanulado_final=0;		

				$cons_upd = " UPDATE sii_envio_folios SET ";
				if ( $tipodte==41 ) {
					$cons_upd.= " netocu='$MntNeto', mntivacu='$MntIva', mntoexentocu='$MntExento', mnttotalcu='$MntTotal', emitidoscu='$FoliosUtilizados',  ";
					$cons_upd.= " anuladoscu='$FoliosAnulados', utilizadoscu='$FoliosUtilizados', inicialcu='$folio_inicio', finalcu='$folio_fin' ";
				}	
				if ( $tipodte==39 ) {
					$cons_upd.= " netotn='$MntNeto', mntivatn='$MntIva', mntoexentotn='$MntExento', mnttotaltn='$MntTotal', emitidostn='$FoliosUtilizados',  ";
					$cons_upd.= " anuladostn='$FoliosAnulados', utilizadostn='$FoliosUtilizados', inicialtn='$folio_inicio', finaltn='$folio_fin' ";
				}	
				if ( $tipodte==61 ) {
					$cons_upd.= " netosu='$MntNeto', mntivasu='$MntIva', mntoexentosu='$MntExento', mnttotalsu='$MntTotal', emitidossu='$FoliosUtilizados',  ";
					$cons_upd.= " anuladossu='$FoliosAnulados', utilizadossu='$FoliosUtilizados', inicialsu='$folio_inicio', finalsu='$folio_fin' ";
				}	
				$cons_upd.= " WHERE id=$FolioNotificacion ";				
				$rs_de_folios = mysql_query($cons_upd);
				
				$Resumen=$xml->createElement('Resumen');
				$resultado=$DocumentoConsumoFolios->appendChild($Resumen);		
					$LTipoDocumento=$xml->createElement('TipoDocumento', $tipodte );
					$resultado=$Resumen->appendChild($LTipoDocumento);		
					$LMntNeto=$xml->createElement('MntNeto', $MntNeto );
					$resultado=$Resumen->appendChild($LMntNeto);		
					$LMntIva=$xml->createElement('MntIva', $MntIva );
					$resultado=$Resumen->appendChild($LMntIva);		
					$TasaIVA=param( 'ivaimp', 'valor' );
					$LTasaIVA=$xml->createElement('TasaIVA', $TasaIVA );
					$resultado=$Resumen->appendChild($LTasaIVA);		
					$LMntExento=$xml->createElement('MntExento', $MntExento );
					$resultado=$Resumen->appendChild($LMntExento);		
					$LMntTotal=$xml->createElement('MntTotal', $MntTotal );
					$resultado=$Resumen->appendChild($LMntTotal);		
					$LFoliosEmitidos=$xml->createElement('FoliosEmitidos', $FoliosUtilizados );
					$resultado=$Resumen->appendChild($LFoliosEmitidos);		
					$FoliosAnulados=0;
					$LFoliosAnulados=$xml->createElement('FoliosAnulados', $FoliosAnulados );
					$resultado=$Resumen->appendChild($LFoliosAnulados);	
					$LFoliosUtilizados=$xml->createElement('FoliosUtilizados', $FoliosUtilizados );
					$resultado=$Resumen->appendChild($LFoliosUtilizados);	
				
					//================================================================================
					// SE AGREGA RANGO DE LOCALES
					//================================================================================
					if ( $tipodte==39 ) { 
						$consulta_loc = " SELECT * FROM sii_envio_folios ";
						$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
						$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
						$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
						$consulta_loc.= " ORDER BY inicialtn ASC ";
						$res_locales_tc = mysql_query($consulta_loc);
						
						if ( 0 < mysql_num_rows($res_locales_tc) ) {		
				
							$inicialtn = mysql_result( $res_locales_tc, 0, "inicialtn" );
							$finaltn = mysql_result( $res_locales_tc, 0, "finaltn" );

							if ( $folio_inicio<$inicialtn ) {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
									
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);
								
									$LInicial=$xml->createElement('Inicial', $inicialtn );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $finaltn );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							} else {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $inicialtn );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $finaltn );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
									
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);
								
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							}			
								
						}	else {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);								
						}	
							
					}
					if ( $tipodte==41 ) { 
						$consulta_loc = " SELECT * FROM sii_envio_folios ";
						$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
						$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
						$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
						$res_locales_tc = mysql_query($consulta_loc);
						
						if ( 0 < mysql_num_rows($res_locales_tc) ) {		
				
							$inicialcu = mysql_result( $res_locales_tc, 0, "inicialcu" );
							$finalcu = mysql_result( $res_locales_tc, 0, "finalcu" );

							if ( $folio_inicio<$inicialcu ) {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);							
									$LInicial=$xml->createElement('Inicial', $inicialcu );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $finalcu );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							} else {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $inicialcu );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $finalcu );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
									
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);									
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							}			
						}	else {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);								
						}				
					}
					if ( $tipodte==61 ) { 
						$consulta_loc = " SELECT * FROM sii_envio_folios ";
						$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
						$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
						$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
						$res_locales_tc = mysql_query($consulta_loc);
						
						if ( 0 < mysql_num_rows($res_locales_tc) ) {		
				
							$inicialsu = mysql_result( $res_locales_tc, 0, "inicialsu" );
							$finalsu = mysql_result( $res_locales_tc, 0, "finalsu" );

							if ( $folio_inicio<$inicialsu ) {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);							
									$LInicial=$xml->createElement('Inicial', $inicialsu );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $finalsu );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							} else {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $inicialsu );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $finalsu );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
									
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);									
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);	
							}			

						}	else {
								$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
								$resultado=$Resumen->appendChild($LRangoUtilizados);	
							
									$LInicial=$xml->createElement('Inicial', $folio_inicio );
									$resultado=$LRangoUtilizados->appendChild($LInicial);	
									$LFinal=$xml->createElement('Final', $folio_fin );
									$resultado=$LRangoUtilizados->appendChild($LFinal);								
						}						}
						
					if ( $Fanulado_inicial>0 OR $Fanulado_final>0 ) {
						$LRangoAnulados=$xml->createElement('RangoAnulados', $RangoAnulados );
						$resultado=$Resumen->appendChild($LRangoAnulados);	
							$LInicial=$xml->createElement('Inicial', $Fanulado_inicial );
							$resultado=$LRangoAnulados->appendChild($LInicial);	
							$LFinal=$xml->createElement('Final', $Fanulado_final );
							$resultado=$LRangoAnulados->appendChild($LFinal);	
					}
					
			}
			$contador++;
		}	
			
		if ( $dtesu=='nok' ) {
			$MntNeto = 0;
			$MntIva = 0;
			$MntExento = 0;
			$MntTotal = 0;
			$FoliosEmitidos = 0;
			$FoliosUtilizados = 0;			
			$folio_inicio = 0;
			$folio_fin = 0;
			$Fanulado_inicial=0;
			$Fanulado_final=0;			

			$consulta_loc = " SELECT ";
			$consulta_loc.= " sum(netosu) as ntsu, sum(mntivasu) as itsu, sum(mntoexentosu) as xtsu, sum(mnttotalsu) as ttsu, sum(emitidossu) as etsu,";
			$consulta_loc.= " sum(anuladossu) as atsu, sum(utilizadossu) as utsu, inicialsu, finalsu ";
			$consulta_loc.= " FROM sii_envio_folios ";
			$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
			$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
			$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
			$consulta_loc.= " GROUP BY fecha_inicio ";				
			$res_locales_tc = mysql_query($consulta_loc);
			if ( mysql_num_rows($res_locales_tc) > 0 ) {			
				$loc_ntsu = mysql_result( $res_locales_tc, 0, "ntsu" );
				$loc_itsu = mysql_result( $res_locales_tc, 0, "itsu" );
				$loc_xtsu = mysql_result( $res_locales_tc, 0, "xtsu" );
				$loc_ttsu = mysql_result( $res_locales_tc, 0, "ttsu" );
				$loc_etsu = mysql_result( $res_locales_tc, 0, "etsu" );
				$loc_atsu = mysql_result( $res_locales_tc, 0, "atsu" );
				$loc_utsu = mysql_result( $res_locales_tc, 0, "utsu" );
				$loc_insu = mysql_result( $res_locales_tc, 0, "inicialsu" );
				$loc_fisu = mysql_result( $res_locales_tc, 0, "finalsu" );
			} else {
				$loc_ntsu = 0;
				$loc_itsu = 0;
				$loc_xtsu = 0;
				$loc_ttsu = 0;
				$loc_etsu = 0;
				$loc_atsu = 0;
				$loc_utsu = 0;
				$loc_insu = 0;
				$loc_fisu = 0;
			}
			$MntNeto = $MntNeto + $loc_ntsu;
			$MntIva = $MntIva + $loc_itsu;
			$MntExento = $MntExento + $loc_xtsu;
			$MntTotal = $MntTotal + $loc_ttsu;
			$FoliosEmitidos = $FoliosEmitidos + $loc_etsu;
			$FoliosUtilizados = $FoliosUtilizados + $loc_utsu;
			
			$cons_upd = " UPDATE sii_envio_folios SET ";
			$cons_upd.= " netosu='$MntNeto', mntivasu='$MntIva', mntoexentosu='$MntExento', mnttotalsu='$MntTotal', emitidossu='$FoliosUtilizados',  ";
			$cons_upd.= " anuladossu='$FoliosAnulados', utilizadossu='$FoliosUtilizados', inicialsu='$loc_insu', finalsu='$loc_fisu' ";
			$cons_upd.= " WHERE id=$FolioNotificacion ";				
			$rs_de_folios = mysql_query($cons_upd);
			
			$Resumen=$xml->createElement('Resumen');
			$resultado=$DocumentoConsumoFolios->appendChild($Resumen);		
				$LTipoDocumento=$xml->createElement('TipoDocumento', 61 );
				$resultado=$Resumen->appendChild($LTipoDocumento);		
				$LMntNeto=$xml->createElement('MntNeto', $MntNeto );
				$resultado=$Resumen->appendChild($LMntNeto);		
				$LMntIva=$xml->createElement('MntIva', $MntIva );
				$resultado=$Resumen->appendChild($LMntIva);		
				$TasaIVA=param( 'ivaimp', 'valor' );
				$LTasaIVA=$xml->createElement('TasaIVA', $TasaIVA );
				$resultado=$Resumen->appendChild($LTasaIVA);	
				$LMntExento=$xml->createElement('MntExento', $MntExento );
				$resultado=$Resumen->appendChild($LMntExento);		
				$LMntTotal=$xml->createElement('MntTotal', $MntTotal );
				$resultado=$Resumen->appendChild($LMntTotal);		
				$LFoliosEmitidos=$xml->createElement('FoliosEmitidos', $FoliosUtilizados );
				$resultado=$Resumen->appendChild($LFoliosEmitidos);		
				$FoliosAnulados=0;
				$LFoliosAnulados=$xml->createElement('FoliosAnulados', $FoliosAnulados );
				$resultado=$Resumen->appendChild($LFoliosAnulados);	
				$LFoliosUtilizados=$xml->createElement('FoliosUtilizados', $FoliosUtilizados );
				$resultado=$Resumen->appendChild($LFoliosUtilizados);	
				
				$consulta_loc = " SELECT * FROM sii_envio_folios ";
				$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
				$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
				$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
				$res_locales_tc = mysql_query($consulta_loc);
						
				$contador_rango=0;
				while ( ($contador_rango < mysql_num_rows($res_locales_tc)) and ($MntNeto>0) ) {		
				
					$inicialsu = mysql_result( $res_locales_tc, $contador_rango, "inicialsu" );
					$finalsu = mysql_result( $res_locales_tc, $contador_rango, "finalsu" );

					$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
					$resultado=$Resumen->appendChild($LRangoUtilizados);	

						$LInicial=$xml->createElement('Inicial', $inicialsu );
						$resultado=$LRangoUtilizados->appendChild($LInicial);	
						$LFinal=$xml->createElement('Final', $finalsu );
						$resultado=$LRangoUtilizados->appendChild($LFinal);	

					$contador_rango = $contador_rango + 1;
				}	
		}
		
		if ( $dtecu=='nok' ) {
			$MntNeto = 0;
			$MntIva = 0;
			$MntExento = 0;
			$MntTotal = 0;
			$FoliosEmitidos = 0;
			$FoliosUtilizados = 0;			
			$folio_inicio = 0;
			$folio_fin = 0;
			$Fanulado_inicial=0;
			$Fanulado_final=0;				
			
			$consulta_loc = " SELECT ";
			$consulta_loc.= " sum(netocu) as ntcu, sum(mntivacu) as itcu, sum(mntoexentocu) as xtcu, sum(mnttotalcu) as ttcu, sum(emitidoscu) as etcu,";
			$consulta_loc.= " sum(anuladoscu) as atcu, sum(utilizadoscu) as utcu, inicialcu, finalcu ";
			$consulta_loc.= " FROM sii_envio_folios ";
			$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
			$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
			$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
			$consulta_loc.= " GROUP BY fecha_inicio ";				
			$res_locales_tc = mysql_query($consulta_loc);
			if ( mysql_num_rows($res_locales_tc) > 0 ) {			
				$loc_ntcu = mysql_result( $res_locales_tc, 0, "ntcu" );
				$loc_itcu = mysql_result( $res_locales_tc, 0, "itcu" );
				$loc_xtcu = mysql_result( $res_locales_tc, 0, "xtcu" );
				$loc_ttcu = mysql_result( $res_locales_tc, 0, "ttcu" );
				$loc_etcu = mysql_result( $res_locales_tc, 0, "etcu" );
				$loc_atcu = mysql_result( $res_locales_tc, 0, "atcu" );
				$loc_utcu = mysql_result( $res_locales_tc, 0, "utcu" );
				$loc_incu = mysql_result( $res_locales_tc, 0, "inicialcu" );
				$loc_ficu = mysql_result( $res_locales_tc, 0, "finalcu" );
			} else {
				$loc_ntcu = 0;
				$loc_itcu = 0;
				$loc_xtcu = 0;
				$loc_ttcu = 0;
				$loc_etcu = 0;
				$loc_atcu = 0;
				$loc_utcu = 0;
				$loc_incu = 0;
				$loc_ficu = 0;
			}
			$MntNeto = $MntNeto + $loc_ntcu;
			$MntIva = $MntIva + $loc_itcu;
			$MntExento = $MntExento + $loc_xtcu;
			$MntTotal = $MntTotal + $loc_ttcu;
			$FoliosEmitidos = $FoliosEmitidos + $loc_etcu;
			$FoliosUtilizados = $FoliosUtilizados + $loc_utcu;
				
			$cons_upd = " UPDATE sii_envio_folios SET ";
			$cons_upd.= " netocu='$MntNeto', mntivacu='$MntIva', mntoexentocu='$MntExento', mnttotalcu='$MntTotal', emitidoscu='$FoliosUtilizados',  ";
			$cons_upd.= " anuladoscu='$FoliosAnulados', utilizadoscu='$FoliosUtilizados', inicialcu='$loc_incu', finalcu='$loc_ficu' ";
			$cons_upd.= " WHERE id=$FolioNotificacion ";				
			$rs_de_folios = mysql_query($cons_upd);
			
			$Resumen=$xml->createElement('Resumen');
			$resultado=$DocumentoConsumoFolios->appendChild($Resumen);		
				$LTipoDocumento=$xml->createElement('TipoDocumento', 41 );
				$resultado=$Resumen->appendChild($LTipoDocumento);		
				$LMntNeto=$xml->createElement('MntNeto', $MntNeto );
				$resultado=$Resumen->appendChild($LMntNeto);		
				$LMntIva=$xml->createElement('MntIva', $MntIva );
				$resultado=$Resumen->appendChild($LMntIva);		
				$TasaIVA=param( 'ivaimp', 'valor' );
				$LTasaIVA=$xml->createElement('TasaIVA', $TasaIVA );
				$resultado=$Resumen->appendChild($LTasaIVA);		
				$LMntExento=$xml->createElement('MntExento', $MntExento );
				$resultado=$Resumen->appendChild($LMntExento);		
				$LMntTotal=$xml->createElement('MntTotal', $MntTotal );
				$resultado=$Resumen->appendChild($LMntTotal);		
				$LFoliosEmitidos=$xml->createElement('FoliosEmitidos', $FoliosUtilizados );
				$resultado=$Resumen->appendChild($LFoliosEmitidos);		
				$FoliosAnulados=0;
				$LFoliosAnulados=$xml->createElement('FoliosAnulados', $FoliosAnulados );
				$resultado=$Resumen->appendChild($LFoliosAnulados);	
				$LFoliosUtilizados=$xml->createElement('FoliosUtilizados', $FoliosUtilizados );
				$resultado=$Resumen->appendChild($LFoliosUtilizados);	
				
				$consulta_loc = " SELECT * FROM sii_envio_folios ";
				$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
				$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
				$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
				$res_locales_tc = mysql_query($consulta_loc);
						
				$contador_rango=0;
				while ( ($contador_rango < mysql_num_rows($res_locales_tc)) and ($MntNeto>0) ) {		
				
					$inicialcu = mysql_result( $res_locales_tc, $contador_rango, "inicialcu" );
					$finalcu = mysql_result( $res_locales_tc, $contador_rango, "finalcu" );

					$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
					$resultado=$Resumen->appendChild($LRangoUtilizados);	

						$LInicial=$xml->createElement('Inicial', $inicialcu );
						$resultado=$LRangoUtilizados->appendChild($LInicial);	
						$LFinal=$xml->createElement('Final', $finalcu );
						$resultado=$LRangoUtilizados->appendChild($LFinal);	

					$contador_rango = $contador_rango + 1;
				}	
				
		}
		
		if ( $dtetn=='nok' ) {
			$MntNeto = 0;
			$MntIva = 0;
			$MntExento = 0;
			$MntTotal = 0;
			$FoliosEmitidos = 0;
			$FoliosUtilizados = 0;			
			$folio_inicio = 0;
			$folio_fin = 0;
			$Fanulado_inicial=0;
			$Fanulado_final=0;				
			
			$consulta_loc = " SELECT ";
			$consulta_loc.= " sum(netotn) as nttn, sum(mntivatn) as ittn, sum(mntoexentotn) as xttn, sum(mnttotaltn) as tttn, sum(emitidostn) as ettn,";
			$consulta_loc.= " sum(anuladostn) as attn, sum(utilizadostn) as uttn, inicialtn, finaltn ";
			$consulta_loc.= " FROM sii_envio_folios ";
			$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
			$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
			$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
			$consulta_loc.= " GROUP BY fecha_inicio ";			
			$res_locales_tc = mysql_query($consulta_loc);
			if ( mysql_num_rows($res_locales_tc) > 0 ) {			
				$loc_nttn = mysql_result( $res_locales_tc, 0, "nttn" );
				$loc_ittn = mysql_result( $res_locales_tc, 0, "ittn" );
				$loc_xttn = mysql_result( $res_locales_tc, 0, "xttn" );
				$loc_tttn = mysql_result( $res_locales_tc, 0, "tttn" );
				$loc_ettn = mysql_result( $res_locales_tc, 0, "ettn" );
				$loc_attn = mysql_result( $res_locales_tc, 0, "attn" );
				$loc_uttn = mysql_result( $res_locales_tc, 0, "uttn" );
				$loc_intn = mysql_result( $res_locales_tc, 0, "inicialtn" );
				$loc_fitn = mysql_result( $res_locales_tc, 0, "finaltn" );
			} else {
				$loc_nttn = 0;
				$loc_ittn = 0;
				$loc_xttn = 0;
				$loc_tttn = 0;
				$loc_ettn = 0;
				$loc_attn = 0;
				$loc_uttn = 0;
				$loc_intn = 0;
				$loc_fitn = 0;
			}
			$MntNeto = $MntNeto + $loc_nttn;
			$MntIva = $MntIva + $loc_ittn;
			$MntExento = $MntExento + $loc_xttn;
			$MntTotal = $MntTotal + $loc_tttn;
			$FoliosEmitidos = $FoliosEmitidos + $loc_ettn;
			$FoliosUtilizados = $FoliosUtilizados + $loc_uttn;
				
			$cons_upd = " UPDATE sii_envio_folios SET ";
			$cons_upd.= " netotn='$MntNeto', mntivatn='$MntIva', mntoexentotn='$MntExento', mnttotaltn='$MntTotal', emitidostn='$FoliosUtilizados',  ";
			$cons_upd.= " anuladostn='$FoliosAnulados', utilizadostn='$FoliosUtilizados', inicialtn='$loc_intn', finaltn='$loc_fitn' ";
			$cons_upd.= " WHERE id=$FolioNotificacion ";				
			$rs_de_folios = mysql_query($cons_upd);
			
			$Resumen=$xml->createElement('Resumen');
			$resultado=$DocumentoConsumoFolios->appendChild($Resumen);		
				$LTipoDocumento=$xml->createElement('TipoDocumento', 39 );
				$resultado=$Resumen->appendChild($LTipoDocumento);		
				$LMntNeto=$xml->createElement('MntNeto', $MntNeto );
				$resultado=$Resumen->appendChild($LMntNeto);		
				$LMntIva=$xml->createElement('MntIva', $MntIva );
				$resultado=$Resumen->appendChild($LMntIva);		
				$TasaIVA=param( 'ivaimp', 'valor' );
				$LTasaIVA=$xml->createElement('TasaIVA', $TasaIVA );
				$resultado=$Resumen->appendChild($LTasaIVA);		
				$LMntExento=$xml->createElement('MntExento', $MntExento );
				$resultado=$Resumen->appendChild($LMntExento);		
				$LMntTotal=$xml->createElement('MntTotal', $MntTotal );
				$resultado=$Resumen->appendChild($LMntTotal);		
				$LFoliosEmitidos=$xml->createElement('FoliosEmitidos', $FoliosUtilizados );
				$resultado=$Resumen->appendChild($LFoliosEmitidos);		
				$FoliosAnulados=0;
				$LFoliosAnulados=$xml->createElement('FoliosAnulados', $FoliosAnulados );
				$resultado=$Resumen->appendChild($LFoliosAnulados);	
				$LFoliosUtilizados=$xml->createElement('FoliosUtilizados', $FoliosUtilizados );
				$resultado=$Resumen->appendChild($LFoliosUtilizados);	
				
				$consulta_loc = " SELECT * FROM sii_envio_folios ";
				$consulta_loc.= " WHERE trackid='FOLIOS DE LOCAL' ";
				$consulta_loc.= " AND fecha_inicio>='$fechainicio' ";
				$consulta_loc.= " AND fecha_inicio<='$fechafin' ";
				$res_locales_tc = mysql_query($consulta_loc);
						
				$contador_rango=0;
				while ( ($contador_rango < mysql_num_rows($res_locales_tc)) and ($MntNeto>0) ) {		
				
					$inicialtn = mysql_result( $res_locales_tc, $contador_rango, "inicialtn" );
					$finaltn = mysql_result( $res_locales_tc, $contador_rango, "finaltn" );

					$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
					$resultado=$Resumen->appendChild($LRangoUtilizados);	

						$LInicial=$xml->createElement('Inicial', $inicialtn );
						$resultado=$LRangoUtilizados->appendChild($LInicial);	
						$LFinal=$xml->createElement('Final', $finaltn );
						$resultado=$LRangoUtilizados->appendChild($LFinal);	

					$contador_rango = $contador_rango + 1;
				}	
		}	
			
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
		$nombre_doc='ConsumoFolios_'.$tipodte_origen.'_'.$fechainicio.'_'.$fechafin;
					
		$xml->formatOutput = true;
		$strings_xml = $xml->saveXML();
		$xml->save( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc.'.xml' );
			
		//=======================================================
		//        SE FIRMA CONSUMO DE FOLIOS CON CERTIFICADO DIGITAL
		//=======================================================
		$nombre_doc_firmado  = $nombre_doc.'_firmado.xml';
		if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc.'.xml' ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\consumof.dtd --id-attr:ID ID'.date(Ym).' --output C:\xampplite\htdocs\fm\xml_dte\boletas\\';
			$comando.= $nombre_doc_firmado;
			$comando.= ' C:\xampplite\htdocs\fm\xml_dte\boletas\\';
			$comando.= $nombre_doc.'.xml';
			exec($comando); 
		} else { 
			echo "No existe: ".'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc.'.xml'; 
		}
		
		return($FolioNotificacion);
	}
	
?> 

