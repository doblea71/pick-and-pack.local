<?php

	include( "../conectar.php" ); 
	
	function genera_consumo_f( $fechainicio, $fechafin, $tipodte ) {
		
		require_once ("../funciones/trae_parametros.php");	
		
		$tipodte_origen=$tipodte;
		
		/*
		=========FOLIO INICIAL
		
		SELECT numdoc FROM librodiario
		WHERE tipodocumento=39
		AND numdoc >0
		AND fecha>='2016-03-06'
		AND fecha<='2016-03-06'
		ORDER BY numdoc ASC		
		
		=========FOLIO FINAL
		
		SELECT numdoc FROM librodiario
		WHERE tipodocumento=39
		AND numdoc >0
		AND fecha>='2016-03-06'
		AND fecha<='2016-03-06'
		ORDER BY numdoc DESC		
		
		SELECT tipodocumento AS TipoDocumento, sum( totalneto ) AS MntNeto, 
		sum( totaliva ) AS MntIva, 19, sum( totalexento ) AS MntExento, 
		sum( total ) AS MntTotal, count( tipodocumento ) AS FoliosEmitidos,
		0, count( tipodocumento ) AS FoliosUtilizados
		FROM librodiario
		WHERE tipodocumento =39
		AND numdoc >0
		AND fecha>='2016-03-06'
		AND fecha<='2016-03-06'
		GROUP BY tipodocumento
		
	
		
		SELECT tipodocumento AS TipoDocumento, sum( totalneto ) AS MntNeto, 
		sum( totaliva ) AS MntIva, 19, sum( totalexento ) AS MntExento, 
		sum( total ) AS MntTotal, count( tipodocumento ) AS FoliosEmitidos,  
		0, count( tipodocumento ) AS FoliosUtilizados 
		FROM librodiario 
		WHERE tipodocumento=39 
		AND numdoc > 0 
		AND fecha>='2017-10-26' 
		AND fecha<='2017-10-26' 
		GROUP BY tipodocumento ;		
		*/	

		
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
				$query_operacion = " INSERT INTO sii_envio_folios ";
				$query_operacion.= " ( id, fecha_envio,	estado, trackid, tipodte, fecha_inicio, fecha_fin, archivo ) ";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ( '', '$fecha', 0, '', $tipodte_origen, '$fechainicio', '$fechafin', '$nombre_doc' )";
				$rs_operacion=mysql_query($query_operacion);
				$FolioNotificacion=mysql_insert_id();
				
				//$FolioNotificacion=3;				
			
				$LSecEnvio=$xml->createElement('SecEnvio', $FolioNotificacion );
				$resultado=$Caratula->appendChild($LSecEnvio);	
				
				$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
				$LTmstFirmaEnv=$xml->createElement('TmstFirmaEnv', $timestamp );
				$resultado=$Caratula->appendChild($LTmstFirmaEnv);	
				
		$contador=0;
		$res_distintos = mysql_query( " SELECT distinct tipodocumento FROM librodiario WHERE numdoc>0 AND fecha>='$fechainicio' AND fecha<='$fechafin' ");
		while ( $contador < mysql_num_rows($res_distintos) ) {		
				
			$tipodte=mysql_result($res_distintos,$contador,"tipodocumento");	
				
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
			
			$Fanulado_inicial=0;
			$Fanulado_final=0;				
			$Fanulado_final=0;				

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
			
				$LFoliosEmitidos=$xml->createElement('FoliosEmitidos', $FoliosEmitidos );
				$resultado=$Resumen->appendChild($LFoliosEmitidos);		
			
				$FoliosAnulados=0;
				$LFoliosAnulados=$xml->createElement('FoliosAnulados', $FoliosAnulados );
				$resultado=$Resumen->appendChild($LFoliosAnulados);	
				
				$LFoliosUtilizados=$xml->createElement('FoliosUtilizados', $FoliosUtilizados );
				$resultado=$Resumen->appendChild($LFoliosUtilizados);	

				$LRangoUtilizados=$xml->createElement('RangoUtilizados', $RangoUtilizados );
				$resultado=$Resumen->appendChild($LRangoUtilizados);	

					$LInicial=$xml->createElement('Inicial', $folio_inicio );
					$resultado=$LRangoUtilizados->appendChild($LInicial);	
				
					$LFinal=$xml->createElement('Final', $folio_fin );
					$resultado=$LRangoUtilizados->appendChild($LFinal);	

					if ( $Fanulado_inicial>0 OR $Fanulado_final>0 ) {
						$LRangoAnulados=$xml->createElement('RangoAnulados', $RangoAnulados );
						$resultado=$Resumen->appendChild($LRangoAnulados);	

							$LInicial=$xml->createElement('Inicial', $Fanulado_inicial );
							$resultado=$LRangoAnulados->appendChild($LInicial);	
						
							$LFinal=$xml->createElement('Final', $Fanulado_final );
							$resultado=$LRangoAnulados->appendChild($LFinal);	
					}
			

			$contador++;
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

