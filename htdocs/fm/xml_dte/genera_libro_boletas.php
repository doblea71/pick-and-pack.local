<?php

	include( "../conectar.php" ); 
	
	function genera_libro_bo( $fechainicio, $fechafin, $periodo, $tipoenvio, $tipolibro ) {
	
		require_once ("../funciones/trae_parametros.php");	
		
		//=============================================================
		//         
		//=============================================================
		$consulta_tc = " SELECT ";
		$consulta_tc.= " tipodocumento AS TpoDoc, count( tipo ) AS TotDoc, ";
		$consulta_tc.= " sum( totalneto ) AS TotMntNeto, sum( totaliva ) AS TotMntIVA, sum( total ) AS TotMntTotal, sum( totalexento ) AS TotMntExe "; 
		$consulta_tc.= " FROM librodiario ";
		$consulta_tc.= " WHERE id_libro=0 AND numdoc>0 AND upper(tipo)='V' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
		$consulta_tc.= " GROUP BY tipodocumento ";
		$res_envio_tc = mysql_query($consulta_tc);
		if ( mysql_num_rows($res_envio_tc) > 0 ) {			
			$sumaboletas_tc = mysql_result( $res_envio_tc, 0, "TotDoc" );
			$TotMntNeto_tc = mysql_result( $res_envio_tc, 0, "TotMntNeto" );
			$TotMntIVA_tc = mysql_result( $res_envio_tc, 0, "TotMntIVA" );
			$TotMntTotal_tc = mysql_result( $res_envio_tc, 0, "TotMntTotal" );
			$TotMntExe_tc = mysql_result( $res_envio_tc, 0, "TotMntExe" );
			$rango_boleta=1;
		} else {
			$rango_boleta=0;
			$sumaboletas_tc = 0;
			$TotMntNeto_tc = 0;
			$TotMntIVA_tc = 0;
			$TotMntTotal_tc = 0;
			$TotMntExe_tc = 0;
		}
		
		$nombre_doc='Libro_Boletas_'.$periodo;
			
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
		$query_operacion = " INSERT INTO sii_envio_boletas ";
		$query_operacion.= " ( id, fecha_envio,	periodo, nombre, estado, tipolibro, tipoenvio ) ";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '', '$fecha', '$periodo', '$nombre_doc', '0', '$tipolibro', '$tipoenvio' )";
		$rs_operacion=mysql_query($query_operacion);
		$FolioNotificacion=mysql_insert_id();
						
		//echo $consulta;
			
		//====================================================================
		//                            INICIO LIBRO
		//====================================================================
		$xml = new DomDocument('1.0', 'ISO-8859-1');
			
		$root = $xml->createElement('LibroBoleta');
		$atributo=$xml->createAttribute('xmlns');
		$atributo->value = 'http://www.sii.cl/SiiDte';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xmlns:xsi');
		$atributo->value = 'http://www.w3.org/2001/XMLSchema-instance';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xsi:schemaLocation');
		$atributo->value = 'http://www.sii.cl/SiiDte LibroBOLETA_v10.xsd';
		$resultado=$root->appendChild($atributo);
		$root = $xml->appendChild($root);
			
		$atributo=$xml->createAttribute('version');
		$atributo->value = '1.0';
		$resultado=$root->appendChild($atributo);
		
		$EnvioLibro=$xml->createElement('EnvioLibro');
		$atributo=$xml->createAttribute('ID');
		$atributo->value = 'ID'.$FolioNotificacion;
		$resultado=$EnvioLibro->appendChild($atributo);	
		$resultado=$root->appendChild($EnvioLibro);					
								
			$Caratula=$xml->createElement('Caratula');
			$resultado=$EnvioLibro->appendChild($Caratula);		

				$RutEmisorLibro=$xml->createElement('RutEmisorLibro', $RUTdelEmisor );
				$resultado=$Caratula->appendChild($RutEmisorLibro);		
			
				$lRutEnvia=$xml->createElement('RutEnvia', $RutEnvia );
				$resultado=$Caratula->appendChild($lRutEnvia);		
			
				$PeriodoTributario=$xml->createElement('PeriodoTributario', $periodo );
				$resultado=$Caratula->appendChild($PeriodoTributario);		
			
				$lFchResol=$xml->createElement('FchResol', $FchResol );
				$resultado=$Caratula->appendChild($lFchResol);		
			
				$NroResol=$xml->createElement('NroResol', $NumResol );
				$resultado=$Caratula->appendChild($NroResol);		
			
				$lTipoLibro=$xml->createElement('TipoLibro', $tipolibro );
				$resultado=$Caratula->appendChild($lTipoLibro);		
			
				$lTipoEnvio=$xml->createElement('TipoEnvio', $tipoenvio );
				$resultado=$Caratula->appendChild($lTipoEnvio);	
				
				if ( $tipolibro=='ESPECIAL' ) {
					$Folio_Notificacion=$xml->createElement('FolioNotificacion', $FolioNotificacion );
					$resultado=$Caratula->appendChild($Folio_Notificacion);		
				}				
				
		if ( mysql_num_rows($res_envio_tc) > 0 ) {			
			
			$ResumenPeriodo=$xml->createElement('ResumenPeriodo');
			$resultado=$EnvioLibro->appendChild($ResumenPeriodo);	
				
			$contador=0; $ok_boletas=0;
			while ( $contador < mysql_num_rows($res_envio_tc) ) {		

				$TpoDoc = trim(mysql_result( $res_envio_tc, $contador, "TpoDoc" ));
				$TotDoc = mysql_result( $res_envio_tc, $contador, "TotDoc" );
				$TotMntExe = mysql_result( $res_envio_tc, $contador, "TotMntExe" );
				$TotMntNeto = mysql_result( $res_envio_tc, $contador, "TotMntNeto" );
				$TotMntIVA = mysql_result( $res_envio_tc, $contador, "TotMntIVA" );
				$TotMntTotal = mysql_result( $res_envio_tc, $contador, "TotMntTotal" );
				
				if ( $TpoDoc==39 OR $TpoDoc==41 ) {
				
					$TotalesPeriodo=$xml->createElement('TotalesPeriodo');
					$resultado=$ResumenPeriodo->appendChild($TotalesPeriodo);		
						
						$LTpoDoc=$xml->createElement('TpoDoc', $TpoDoc );
						$resultado=$TotalesPeriodo->appendChild($LTpoDoc);
							
						//$LTotAnulado=$xml->createElement('TotAnulado', 0 );
						//$resultado=$TotalesPeriodo->appendChild($LTotAnulado);
							
						$LTotalesServicio=$xml->createElement('TotalesServicio' );
						$resultado=$TotalesPeriodo->appendChild($LTotalesServicio);
							
							$LTpoServ=$xml->createElement('TpoServ', 3 );
							$resultado=$LTotalesServicio->appendChild($LTpoServ);
							
							$LTotDoc=$xml->createElement('TotDoc', $TotDoc );
							$resultado=$LTotalesServicio->appendChild($LTotDoc);
							
							$LTotMntExe=$xml->createElement('TotMntExe', $TotMntExe );
							$resultado=$LTotalesServicio->appendChild($LTotMntExe);
								
							$LTotMntNeto=$xml->createElement('TotMntNeto', $TotMntNeto );
							$resultado=$LTotalesServicio->appendChild($LTotMntNeto);
								
							$LTasaIVA=$xml->createElement('TasaIVA', 19 );
							$resultado=$LTotalesServicio->appendChild($LTasaIVA);
								
							$LTotMntIVA=$xml->createElement('TotMntIVA', $TotMntIVA );
							$resultado=$LTotalesServicio->appendChild($LTotMntIVA);
								
							$LTotMntTotal=$xml->createElement('TotMntTotal', $TotMntTotal );
							$resultado=$LTotalesServicio->appendChild($LTotMntTotal);
				
				}
				
				$contador=$contador+1;
			}
			
			//======================================================================
			//   SI HAY REGISTROS SE MARCAN CON EL ID DEL LIBRO EN EL LIBRODIARIO
			//======================================================================
			$act_libro = " UPDATE librodiario ";
			$act_libro.= " SET id_libro=$FolioNotificacion ";
			$act_libro.= " WHERE numdoc>0 AND tipo='V' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
			$res_act_libro = mysql_query($act_libro);

			//======================================================================
			//   								DETALLE
			//======================================================================
			$consulta_tc = " SELECT * FROM librodiario WHERE id_libro=$FolioNotificacion ";
			$res_envio_tc = mysql_query($consulta_tc);
			if ( mysql_num_rows($res_envio_tc) > 0 ) {	

				$contador=0; 
				while ( $contador < mysql_num_rows($res_envio_tc) ) {		
				
					$TpoDoc = mysql_result( $res_envio_tc, $contador, "tipodocumento" );
					$FolioDoc = mysql_result( $res_envio_tc, $contador, "numdoc" );
					$FchEmiDoc = mysql_result( $res_envio_tc, $contador, "fecha" );
					$MntTotal = mysql_result( $res_envio_tc, $contador, "total" );
					$MntExe = mysql_result( $res_envio_tc, $contador, "totalexento" );
					$estado_boleta = mysql_result( $res_envio_tc, $contador, "enviada" );

					if ( $TpoDoc==39 OR $TpoDoc==41 ) {
					
						$LDetalle=$xml->createElement('Detalle');
						$resultado=$EnvioLibro->appendChild($LDetalle);	
						
						$LTpoDoc=$xml->createElement('TpoDoc', $TpoDoc );
						$resultado=$LDetalle->appendChild($LTpoDoc);
				
						$LFolioDoc=$xml->createElement('FolioDoc', $FolioDoc );
						$resultado=$LDetalle->appendChild($LFolioDoc);
				
						if ( $estado_boleta==8 ) {  // Es una Boleta ANULADA
						
							$LAnulado=$xml->createElement('Anulado', 'A' );
							$resultado=$LDetalle->appendChild($LAnulado);

							$LTpoServ=$xml->createElement('TpoServ', 3 );
							$resultado=$LDetalle->appendChild($LTpoServ);
					
							$LFchEmiDoc=$xml->createElement('FchEmiDoc', $FchEmiDoc );
							$resultado=$LDetalle->appendChild($LFchEmiDoc);
					
							//$LRUTCliente=$xml->createElement('RUTCliente', '9123910-8' );
							//$resultado=$LDetalle->appendChild($LRUTCliente);
					
							$LMntExe=$xml->createElement('MntExe', 0 );
							$resultado=$LDetalle->appendChild($LMntExe);
					
							$LMntTotal=$xml->createElement('MntTotal', 0 );
							$resultado=$LDetalle->appendChild($LMntTotal);
					
							//$LMntPeriodo=$xml->createElement('MntPeriodo', $MntTotal );
							//$resultado=$LDetalle->appendChild($LMntPeriodo);

						} else {
						
							$LTpoServ=$xml->createElement('TpoServ', 3 );
							$resultado=$LDetalle->appendChild($LTpoServ);
					
							$LFchEmiDoc=$xml->createElement('FchEmiDoc', $FchEmiDoc );
							$resultado=$LDetalle->appendChild($LFchEmiDoc);
					
							//$LRUTCliente=$xml->createElement('RUTCliente', '9123910-8' );
							//$resultado=$LDetalle->appendChild($LRUTCliente);
					
							$LMntExe=$xml->createElement('MntExe', $MntExe );
							$resultado=$LDetalle->appendChild($LMntExe);
					
							$LMntTotal=$xml->createElement('MntTotal', $MntTotal );
							$resultado=$LDetalle->appendChild($LMntTotal);
					
							//$LMntPeriodo=$xml->createElement('MntPeriodo', $MntTotal );
							//$resultado=$LDetalle->appendChild($LMntPeriodo);
						}
						
					}
					
					$contador=$contador+1;
				}
			
			}
			
		}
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
				$atributo->value = '#ID'.$FolioNotificacion;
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

