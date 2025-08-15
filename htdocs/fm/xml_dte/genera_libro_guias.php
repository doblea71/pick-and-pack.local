<?php

	include( "../conectar.php" ); 
	
	function genera_libro_g( $fechainicio, $fechafin, $periodo, $tipoenvio, $tipolibro ) {
	
		require_once ("../funciones/trae_parametros.php");	
	
		$consulta = " SELECT ";
		$consulta.= " tipodocumento AS TpoDoc, count( tipodocumento ) AS TotDoc, sum( totalexento ) AS TotMntExe, ";
		$consulta.= " sum( totalneto ) AS TotMntNeto,	sum( totaliva ) AS TotMntIVA, ";
		$consulta.= " sum( total ) AS TotMntTotal ";
		$consulta.= " FROM libro_guias ";
		$consulta.= " WHERE numdoc>0 AND tipo='G' AND fecha_libro>='$fechainicio' AND fecha_libro<='$fechafin' ";
		$consulta.= " GROUP BY tipodocumento ";
		$res_envio = mysql_query($consulta);
		
		if ( mysql_num_rows($res_envio) > 0 ) {
		
			$nombre_doc='Libro_Guias_'.$periodo;
			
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
			$query_operacion = " INSERT INTO sii_envio_libro_guias ";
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
			
			$root = $xml->createElement('LibroGuia');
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
			$atributo->value = 'http://www.sii.cl/SiiDte LibroGuia_v10.xsd';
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
						
					$TipoLibro=$xml->createElement('TipoLibro', $tipolibro );
					$resultado=$Caratula->appendChild($TipoLibro);		
			
					$TipoEnvio=$xml->createElement('TipoEnvio', $tipoenvio );
					$resultado=$Caratula->appendChild($TipoEnvio);		
			
					$FolioNotificacion=$xml->createElement('FolioNotificacion', $FolioNotificacion );
					$resultado=$Caratula->appendChild($FolioNotificacion);		
			
				$ResumenPeriodo=$xml->createElement('ResumenPeriodo');
				$resultado=$EnvioLibro->appendChild($ResumenPeriodo);	
				
					//======================================================	
					//        SE CALCULA CONSULTA EL ResumenPeriodo
					//======================================================	
						
					$consulta = " SELECT ";
					$consulta.= " tipodocumento AS TpoDoc, count( anulado ) AS TotFolAnulado ";
					$consulta.= " FROM libro_guias ";
					$consulta.= " WHERE numdoc>0 ";
					$consulta.= " AND tipodocumento='52' ";
					$consulta.= " AND tipo='G' ";
					$consulta.= " AND fecha_libro>='$fechainicio' ";
					$consulta.= " AND fecha_libro<='$fechafin' ";
					$consulta.= " AND anulado=1 ";
					$consulta.= " GROUP BY tipodocumento ";		
					$res_envio = mysql_query($consulta);
					if ( mysql_num_rows($res_envio) > 0 ) {
						$TotFolAnulado = mysql_result( $res_envio, 0, "TotFolAnulado" );
					} else {
						$TotFolAnulado = 0;
					}
					
					$consulta = " SELECT ";
					$consulta.= " tipodocumento AS TpoDoc, count( anulado ) AS TotGuiaAnulada ";
					$consulta.= " FROM libro_guias ";
					$consulta.= " WHERE numdoc>0 ";
					$consulta.= " AND tipodocumento='52' ";
					$consulta.= " AND tipo='G' ";
					$consulta.= " AND fecha_libro>='$fechainicio' ";
					$consulta.= " AND fecha_libro<='$fechafin' ";
					$consulta.= " AND anulado=2 ";
					$consulta.= " GROUP BY tipodocumento ";			
					$res_envio = mysql_query($consulta);
					if ( mysql_num_rows($res_envio) > 0 ) {
						$TotGuiaAnulada = mysql_result( $res_envio, 0, "TotGuiaAnulada" );
					} else {
						$TotGuiaAnulada = 0;
					}
					
					//==================================================
					// CALCULA TOTALES DE GUIAS DE VENTA
					// tipooper==1; ( Operacion constituye venta )
					//==================================================
					$consulta = " SELECT ";
					$consulta.= " tipodocumento AS TpoDoc, count( tipooper ) AS TotGuiaVenta, sum( total ) AS TotMntGuiaVta ";
					$consulta.= " FROM libro_guias ";
					$consulta.= " WHERE numdoc>0 ";
					$consulta.= " AND tipodocumento='52' ";
					$consulta.= " AND tipo='G' ";
					$consulta.= " AND fecha_libro>='$fechainicio' ";
					$consulta.= " AND fecha_libro<='$fechafin' ";
					$consulta.= " AND tipooper=1 ";
					$consulta.= " AND anulado=0 ";
					$consulta.= " GROUP BY tipodocumento ";	
					$res_envio = mysql_query($consulta);
					if ( mysql_num_rows($res_envio) > 0 ) {
						$TotGuiaVenta = mysql_result( $res_envio, 0, "TotGuiaVenta" );
						$TotMntGuiaVta = mysql_result( $res_envio, 0, "TotMntGuiaVta" );
					} else {
						$TotGuiaVenta = 0;
						$TotMntGuiaVta = 0;
					}
					
					$consulta = " SELECT ";
					$consulta.= " tipodocumento AS TpoDoc, sum( mntmodificado ) AS TotMntModificado ";
					$consulta.= " FROM libro_guias ";
					$consulta.= " WHERE numdoc>0 ";
					$consulta.= " AND tipodocumento='52' ";
					$consulta.= " AND tipo='G' ";
					$consulta.= " AND fecha_libro>='$fechainicio' ";
					$consulta.= " AND fecha_libro<='$fechafin' ";
					$consulta.= " AND anulado=3 ";
					$consulta.= " GROUP BY tipodocumento ";			
					$res_envio = mysql_query($consulta);
					if ( mysql_num_rows($res_envio) > 0 ) {
						$TotMntModificado = mysql_result( $res_envio, 0, "TotMntModificado" );
					} else {
						$TotMntModificado = 0;
					}

					$FolAnulado=$xml->createElement('TotFolAnulado', $TotFolAnulado );
					$resultado=$ResumenPeriodo->appendChild($FolAnulado);	

					$GuiaAnulada=$xml->createElement('TotGuiaAnulada', $TotGuiaAnulada );
					$resultado=$ResumenPeriodo->appendChild($GuiaAnulada);	

					$GuiaVenta=$xml->createElement('TotGuiaVenta', $TotGuiaVenta );
					$resultado=$ResumenPeriodo->appendChild($GuiaVenta);	

					$MntGuiaVta=$xml->createElement('TotMntGuiaVta', $TotMntGuiaVta );
					$resultado=$ResumenPeriodo->appendChild($MntGuiaVta);	

					$MntModificado=$xml->createElement('TotMntModificado', $TotMntModificado );
					$resultado=$ResumenPeriodo->appendChild($MntModificado);	
					
					$contador=0;
					$consulta = " SELECT ";
					$consulta.= " tipooper AS TpoTraslado, count( tipooper ) AS CantGuia, sum( total ) AS MntGuia ";
					$consulta.= " FROM libro_guias ";
					$consulta.= " WHERE numdoc>0 ";
					$consulta.= " AND tipodocumento='52' ";
					$consulta.= " AND tipo='G' ";
					$consulta.= " AND fecha_libro>='$fechainicio' ";
					$consulta.= " AND fecha_libro<='$fechafin' ";
					$consulta.= " AND anulado=0 ";
					$consulta.= " GROUP BY tipooper ASC ";
					$res_envio = mysql_query($consulta);					
					while ( $contador < mysql_num_rows($res_envio) ) {		
						$TpoTraslado = mysql_result( $res_envio, $contador, "TpoTraslado" );
						$CantGuia = mysql_result( $res_envio, $contador, "CantGuia" );
						$MntGuia = mysql_result( $res_envio, $contador, "MntGuia" );
						//==================================================
						// Se consideran solo TpoTraslado entre 2 y 7 
						//==================================================
						if ( $TpoTraslado>1  ) {
						
							$TotTraslado=$xml->createElement('TotTraslado' );
							$resultado=$ResumenPeriodo->appendChild($TotTraslado);	
						
								$TTraslado=$xml->createElement('TpoTraslado', $TpoTraslado );
								$resultado=$TotTraslado->appendChild($TTraslado);	
						
								$CaGuia=$xml->createElement('CantGuia', $CantGuia );
								$resultado=$TotTraslado->appendChild($CaGuia);	
						
								if ( $TpoTraslado==5 ) {
									$MntGuia=0;
								}	

								$MGuia=$xml->createElement('MntGuia', $MntGuia );
								$resultado=$TotTraslado->appendChild($MGuia);	
						}
						$contador=$contador+1;
					}
					//======================================================	
					//              FIN SE GENERA EL ResumenPeriodo
					//======================================================	
			
					//======================================================	
					//              	INICIO DETALLE
					//======================================================				
					$contador=0;
					$consulta = " SELECT * ";
					$consulta.= " FROM libro_guias ";
					$consulta.= " WHERE numdoc>0 ";
					$consulta.= " AND tipodocumento='52' ";
					$consulta.= " AND tipo='G' ";
					$consulta.= " AND fecha_libro>='$fechainicio' ";
					$consulta.= " AND fecha_libro<='$fechafin' ";
					$res_envio = mysql_query($consulta);					
					while ( $contador < mysql_num_rows($res_envio) ) {		
						$tipooper = mysql_result( $res_envio, $contador, "tipooper" );
						if ( $tipooper>0  ) {
						
							$Folio = mysql_result( $res_envio, $contador, "numdoc" );
							$Operacion = mysql_result( $res_envio, $contador, "operacion" );
							$TpoOper = mysql_result( $res_envio, $contador, "tipooper" );
							$FchDoc = mysql_result( $res_envio, $contador, "fecha" );
							$RUTDoc = mysql_result( $res_envio, $contador, "rutdoc" );
							$RznSoc = mysql_result( $res_envio, $contador, "rznsoc" );
							$MntNeto = mysql_result( $res_envio, $contador, "totalneto" );
							$TasaImp = mysql_result( $res_envio, $contador, "TasaImp" );
							$IVA = mysql_result( $res_envio, $contador, "totaliva" );
							$MntTotal = mysql_result( $res_envio, $contador, "total" );
							$MntModificado = mysql_result( $res_envio, $contador, "mntmodificado" );
							$TpoDocRef = mysql_result( $res_envio, $contador, "tpodocref" );
							$FolioDocRef = mysql_result( $res_envio, $contador, "foliodocref" );
							$FchDocRef = mysql_result( $res_envio, $contador, "fchdocref" );
							$anulado = mysql_result( $res_envio, $contador, "anulado" );
							
							$Detalle_lg=$xml->createElement('Detalle' );
							$resultado=$EnvioLibro->appendChild($Detalle_lg);	
							
								$Folio_lg=$xml->createElement('Folio', $Folio );
								$resultado=$Detalle_lg->appendChild($Folio_lg);	
								
								if ( $anulado>0 ) {
									$anulado_lg=$xml->createElement('Anulado', $anulado );
									$resultado=$Detalle_lg->appendChild($anulado_lg);	
									
									$MntNeto=0;
									$IVA=0;
									$MntTotal=0;
									$MntModificado=0;									
								}		

								//============================================
								// OPERACION CORRESPONDE A:
								// 1: Indica que agrega información
								// 2: Indica que elimina información
								// 3: Indica que se modifico el monto
								//============================================
								$Operacion_lg=$xml->createElement('Operacion', $Operacion );
								$resultado=$Detalle_lg->appendChild($Operacion_lg);	

								$TpoOper_lg=$xml->createElement('TpoOper', $TpoOper );
								$resultado=$Detalle_lg->appendChild($TpoOper_lg);	
								
								if ( $TpoOper==5 ) {
									$MntNeto=0;
									$TasaImp=0;
									$IVA=0;
									$MntTotal=0;
									$MntModificado=0;
								}	

								$FchDoc_lg=$xml->createElement('FchDoc', $FchDoc );
								$resultado=$Detalle_lg->appendChild($FchDoc_lg);	

								$RUTDoc_lg=$xml->createElement('RUTDoc', str_replace( '.', '', $RUTDoc ) );
								$resultado=$Detalle_lg->appendChild($RUTDoc_lg);	

								$RznSoc_lg=$xml->createElement('RznSoc', $RznSoc );
								$resultado=$Detalle_lg->appendChild($RznSoc_lg);	

								$MntNeto_lg=$xml->createElement('MntNeto', $MntNeto );
								$resultado=$Detalle_lg->appendChild($MntNeto_lg);	

								$TasaImp_lg=$xml->createElement('TasaImp', number_format($TasaImp,2,".",",") );
								$resultado=$Detalle_lg->appendChild($TasaImp_lg);	

								$IVA_lg=$xml->createElement('IVA', $IVA );
								$resultado=$Detalle_lg->appendChild($IVA_lg);	

								$MntTotal_lg=$xml->createElement('MntTotal', $MntTotal );
								$resultado=$Detalle_lg->appendChild($MntTotal_lg);	

								$MntModificado_lg=$xml->createElement('MntModificado', $MntModificado );
								$resultado=$Detalle_lg->appendChild($MntModificado_lg);	
								
								if ( $TpoDocRef>0 ) {
									$TpoDocRef_lg=$xml->createElement('TpoDocRef', $TpoDocRef );
									$resultado=$Detalle_lg->appendChild($TpoDocRef_lg);	

									$FolioDocRef_lg=$xml->createElement('FolioDocRef', $FolioDocRef );
									$resultado=$Detalle_lg->appendChild($FolioDocRef_lg);	

									$FchDocRef_lg=$xml->createElement('FchDocRef', $FchDocRef );
									$resultado=$Detalle_lg->appendChild($FchDocRef_lg);	
								}
								
						}
						$contador=$contador+1;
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
		} else {
			?><script>
				alert( "No hay documentos para el rango de fechas ingresado..." );
			</script><?				
		}
	}
	
?> 

