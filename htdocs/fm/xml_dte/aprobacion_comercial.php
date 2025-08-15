<?php

	include( "../conectar.php" ); 
	ini_set( 'soap.wsdl_cache_enabled', '0' ); 
	require_once('../../nusoap/lib/nusoap.php');
	include ("../funciones/trae_parametros.php");		

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
	$consulta_reg = "Select * from sii_recepcion where id=$registro";
	$res_reg = mysql_query($consulta_reg);
	if ( 0 < mysql_num_rows($res_reg) ) {

		$nombre_doc = mysql_result($res_reg,0,"nombre_archivo");		
					
		//==========================================
		//  DEFINE AMBIENTE DE TRABAJO
		//==========================================
		$desa=param( 'AMBIENTE', 'valor' );
		
		$servidor_desa=param( 'servidor_desa', 'valor' );
		$servidor_prod=param( 'servidor_prod', 'valor' );		
		//======================================
		//          SE LEE EL DTE
		//======================================
		$dir_file = 'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'; 
		//$nombre_doc = 'Envio_E970040005F18258668T33.xml'; 
		//$nombre_doc = 'ENVIO_DTE_412833.xml'; 	
		//$nombre_doc = 'ENVIO_DTE_432523.xml';   //
		//$nombre_doc = 'Envio_masivo_33_265_2015-06-01_empacado.xml'; 

		$xmlWriter = new XMLWriter();
		$xmlWriter->openMemory();
		$xmlWriter->setIndent(true);	
		$xmlWriter->startDocument('1.0', 'ISO-8859-1');	
		$xmlWriter->startElement('RespuestaDTE');

		$xmlWriter->writeAttribute('xmlns', 'http://www.sii.cl/SiiDte' );
		$xmlWriter->writeAttribute('xmlns:xsi', 'http://www.w3.org/2001/XMLSchema-instance' );
		$xmlWriter->writeAttribute('xsi:schemaLocation', 'http://www.sii.cl/SiiDte RespuestaEnvioDTE_v10.xsd' );
		$xmlWriter->writeAttribute('version', '1.0' );
		
		$xmlWriter->startElement('Resultado');
		$xmlWriter->writeAttribute('ID', 'RESP7' );
		$xmlWriter->startElement('Caratula');
		$xmlWriter->writeAttribute('version', '1.0' );
		
		$num_dte=0;
		$IdRespuesta=32;
		if ( file_exists( $dir_file.$nombre_doc )) {

			echo "CARATULA : <br>";
			$xml = XMLReader::open( $dir_file.$nombre_doc );
			while ($xml->read()) {
			
				if ( $xml->name == 'SetDTE' and $xml->nodeType == XMLREADER::ELEMENT ) {
					$EnvioDTEID=$xml->getAttribute('ID');
					echo "EnvioDTEID: ".$EnvioDTEID."<br>";
				}
				if ( $xml->name == 'RutReceptor' and $xml->nodeType == XMLREADER::ELEMENT ) {
					$RutReceptor=$xml->readString();
					echo "RutReceptor: ".$RutReceptor."<br>";
				}
				if ( $xml->name == 'RutEmisor' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$RutRecibe=$xml->readString();
					echo "RutRecibe: ".$RutRecibe."<br>";
				}
				if ( $xml->name == 'NroDTE' and $xml->nodeType == XMLREADER::ELEMENT ) {
					$num_dte=$num_dte+$xml->readString();
				}
				if ( $xml->name == 'Caratula' and $xml->nodeType == XMLREADER::END_ELEMENT ) {
					break;
				}
			}		
			echo "num_dte: ".$num_dte."<br>";
			echo "IdRespuesta: ".$IdRespuesta."<br><br>";
			
			$NmbContacto='Oscar Pizarro Cruz';
			$FonoContacto='99068908';
			$MailContacto='oscar.pizarro@facturemas.com';
		
			$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );	
			
			//=====================================================
			//                      CARATULA
			//=====================================================
			$xmlWriter->writeElement('RutResponde', $RutReceptor );				
			$xmlWriter->writeElement('RutRecibe', $RutRecibe );				
			$xmlWriter->writeElement('IdRespuesta', $IdRespuesta );	
			$xmlWriter->writeElement('NroDetalles', $num_dte );				
			$xmlWriter->writeElement('NmbContacto', $NmbContacto );				
			$xmlWriter->writeElement('FonoContacto', $FonoContacto );				
			$xmlWriter->writeElement('MailContacto', $MailContacto );				
			$xmlWriter->writeElement('TmstFirmaResp', $timestamp );	
			$xmlWriter->endElement();	
			
			//$xmlWriter->startElement('ResultadoDTE');
			//$xmlWriter->writeElement('NmbEnvio', $nombre_doc);
			//$xmlWriter->writeElement('FchRecep', $timestamp );	
			//$xmlWriter->writeElement('CodEnvio', $IdRespuesta );
			//$xmlWriter->writeElement('EnvioDTEID', $EnvioDTEID );
			
			//======================================================
			//            VALIDACION DE LOS DTE RECIBIDOS
			//======================================================
			//
			//  VALIDACION DE LOS DTEs
			//
			//  0: Envío Recibido Conforme. 
			//  1: Envío Rechazado – Error de Schema 
			//  2: Envío Rechazado - Error de Firma 
			//  3: Envío Rechazado - RUT Receptor No Corresponde 
			// 90: Envío Rechazado - Archivo Repetido 
			// 91: Envío Rechazado - Archivo Ilegible 
			// 99: Envío Rechazado – Otros 
			//
			
			//$xmlWriter->writeElement('EstadoRecepEnv', 'ESTADO_FINAL' );
			//$xmlWriter->writeElement('RecepEnvGlosa', 'GLOSA_ESTADO_FINAL' );
			//$xmlWriter->writeElement('NroDTE', $num_dte );	

			$contador=0; 
			while ( $contador<$num_dte and $xml->read() ) {
				
				if ( $xml->name == 'DTE' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$xmlWriter->startElement('ResultadoDTE');
				}
				if ( $xml->name == 'TipoDTE' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$TipoDTE=$xml->readString();
					$xmlWriter->writeElement('TipoDTE', $TipoDTE );
				}
				if ( $xml->name == 'Folio' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$Folio=$xml->readString();
					$xmlWriter->writeElement('Folio', $Folio );
				}
				if ( $xml->name == 'FchEmis' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$FchEmis=$xml->readString();
					$xmlWriter->writeElement('FchEmis', $FchEmis );
				}
				if ( $xml->name == 'RUTEmisor' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$RUTEmisor=$xml->readString();
					$xmlWriter->writeElement('RUTEmisor', $RUTEmisor );
				}
				if ( $xml->name == 'RUTRecep' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$RUTRecep=$xml->readString();
					$xmlWriter->writeElement('RUTRecep', $RUTRecep );
				}
				if ( $xml->name == 'MntTotal' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$MntTotal=$xml->readString();
					$xmlWriter->writeElement('MntTotal', $MntTotal );
					$xmlWriter->writeElement('CodEnvio', $IdRespuesta );
				}
				if ( $xml->name == 'D' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$Desde=$xml->readString();
				}
				if ( $xml->name == 'H' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$Hasta=$xml->readString();
				}
				if ( $xml->name == 'SignatureValue' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$SignatureValue=$xml->readString();
					echo "SignatureValue: "."<br>".$SignatureValue."<br><br>";
				}
				if ( $xml->name == 'DTE' and $xml->nodeType == XMLREADER::END_ELEMENT ) { 

					$EstadoDTE=0;
					$contador=$contador+1;
					$GlosaEstadoDTE='DTE Aceptado OK';
					
					//========================================================
					//========================================================
					//    CUANDO FINALIZA DE LEER EL DTE SE VALIDA A SII
					//========================================================
					//========================================================
					
						//$nombre_doc = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision;
						$nombre_doc_empacado = $nombre_doc.'_empacado.xml';

						$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
						$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
						if ( $desa==1 ) {
							$client = new nusoap_client( $dir_servidor_desa, false);
						} else {
							$client = new nusoap_client( $dir_servidor_prod, false);
						}	
						$result = $client->call( 'getSeed' );
						file_put_contents( $dir_file.$nombre_doc.'_semilla.xml', $result );
						
						//====================================================================
						//                            INICIO XML SEMILLA
						//====================================================================
						$xml_semilla = new DomDocument('1.0', 'ISO-8859-1');
						$getToken=$xml_semilla->createElement('getToken');
						$resultado=$xml_semilla->appendChild($getToken);					
												
							$item=$xml_semilla->createElement('item');
							$resultado=$getToken->appendChild($item);

								$firmado = new DOMDocument();
								$firmado->load( $dir_file.$nombre_doc.'_semilla.xml' );
								$temporal = $firmado->getElementsByTagName("SEMILLA")->item(0);
								$agregar = $xml_semilla->importNode($temporal, true);
								$resultado=$item->appendChild($agregar);					

							//====================================================================
							//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
							//====================================================================
							$Signature=$xml_semilla->createElement('Signature');
							$atributo=$xml_semilla->createAttribute('xmlns');
							$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
							$resultado=$Signature->appendChild($atributo);	
							$resultado=$getToken->appendChild($Signature);
												
								$SignedInfo=$xml_semilla->createElement('SignedInfo');
								$resultado=$Signature->appendChild($SignedInfo);
												
									$CanonicalizationMethod=$xml_semilla->createElement('CanonicalizationMethod');
									$atributo=$xml_semilla->createAttribute('Algorithm');
									$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
									$resultado=$CanonicalizationMethod->appendChild($atributo);	
									$resultado=$SignedInfo->appendChild($CanonicalizationMethod);

									$SignatureMethod=$xml_semilla->createElement('SignatureMethod');
									$atributo=$xml_semilla->createAttribute('Algorithm');
									$atributo->value = 'http://www.w3.org/2000/09/xmldsig#rsa-sha1';
									$resultado=$SignatureMethod->appendChild($atributo);	
									$resultado=$SignedInfo->appendChild($SignatureMethod);

									$Reference=$xml_semilla->createElement('Reference');
									$atributo=$xml_semilla->createAttribute('URI');
									$atributo->value = '';
									$resultado=$Reference->appendChild($atributo);	
									$resultado=$SignedInfo->appendChild($Reference);

										$Transforms=$xml_semilla->createElement('Transforms');
										$resultado=$Reference->appendChild($Transforms);

											$Transform=$xml_semilla->createElement('Transform');
											$atributo=$xml_semilla->createAttribute('Algorithm');
											$atributo->value = 'http://www.w3.org/2000/09/xmldsig#enveloped-signature';
											$resultado=$Transform->appendChild($atributo);	
											$resultado=$Transforms->appendChild($Transform);

										$DigestMethod=$xml_semilla->createElement('DigestMethod');
										$atributo=$xml_semilla->createAttribute('Algorithm');
										$atributo->value = 'http://www.w3.org/2000/09/xmldsig#sha1';
										$resultado=$DigestMethod->appendChild($atributo);	
										$resultado=$Reference->appendChild($DigestMethod);

										$DigestValue=$xml_semilla->createElement('DigestValue');
										$resultado=$Reference->appendChild($DigestValue);

								$SignatureValue=$xml_semilla->createElement('SignatureValue');
								$resultado=$Signature->appendChild($SignatureValue);

									$KeyInfo=$xml_semilla->createElement('KeyInfo');
									$resultado=$Signature->appendChild($KeyInfo);
											
										$KeyValue=$xml_semilla->createElement('KeyValue');
										$resultado=$KeyInfo->appendChild($KeyValue);
											
										$X509Data=$xml_semilla->createElement('X509Data');
										$resultado=$KeyInfo->appendChild($X509Data);
														
											$X509Certificate=$xml_semilla->createElement('X509Certificate');
											$resultado=$X509Data->appendChild($X509Certificate);
													
						//====================================================================
						//                            FIN 
						//====================================================================
						$xml_semilla->formatOutput = true;
						$strings_xml = $xml_semilla->saveXML();
						$xml_semilla->save( $dir_file.$nombre_doc.'_Semilla_firma.xml' );
						
						$fenvio = fopen( $dir_file.$nombre_doc.'_Semilla_firma.xml', "r+" );
						$formato_semilla = fread( $fenvio, filesize($dir_file.$nombre_doc.'_Semilla_firma.xml') );
						fclose($fenvio);	
						$formato_semilla = str_replace( 'SEMILLA', 'Semilla', $formato_semilla );
						$fenvio = fopen( $dir_file.$nombre_doc.'_Semilla_firma.xml', "w" );
						fwrite( $fenvio, $formato_semilla );
						fclose($fenvio);	
							
						//====================================================================
						//        SE FIRMA SEMILLA CON CERTIFICADO DIGITAL
						//====================================================================
						$nombre_doc_timbrado = $dir_file.$nombre_doc.'_Semilla_firma.xml';
						$nombre_doc_firmado  = $dir_file.$nombre_doc.'_Semilla_firma_certificado.xml';
						if ( file_exists( $nombre_doc_timbrado ) ) {
							$nombre_cert=param( 'certificado', 'valor' );
							$nombre_cert_clave=param( 'certificadolla', 'valor' );
							$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --output ';
							$comando.= $dir_file.$nombre_doc.'_Semilla_firma_certificado.xml ';
							$comando.= $dir_file.$nombre_doc.'_Semilla_firma.xml ';
							exec($comando); 
						} else { 
							echo "No existe: ".$nombre_doc_timbrado; 
						}
						
						//====================================================================
						//                     SE GENERA TOKEN
						//====================================================================		
						$fenvio = fopen( $dir_file.$nombre_doc.'_Semilla_firma_certificado.xml', "r+" );
						$formato_ted = fread( $fenvio, filesize($dir_file.$nombre_doc.'_Semilla_firma_certificado.xml') );
						fclose($fenvio);	
						
						$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
						$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
						if ( $desa==1 ) {
							$client2 = new nusoap_client( $dir_servidor_desa, false);
						} else {
							$client2 = new nusoap_client( $dir_servidor_prod, false);
						}
						$result = $client2->call( 'getToken', array('pszXml' => $formato_ted) );
						file_put_contents( $dir_file.$nombre_doc.'_token.xml', $result );
						
						//====================================================================
						//                     SE LEE TOKEN
						//====================================================================		
						$fenvio = fopen( $dir_file.$nombre_doc.'_token.xml', "r+" );
						$formato_ted = fread( $fenvio, filesize($dir_file.$nombre_doc.'_token.xml') );
						fclose($fenvio);	
						$formato_envio_timbrado = str_replace( 'SII:', '', $formato_ted );
						$xml_semilla = simplexml_load_string($formato_envio_timbrado);
						$token=$xml_semilla->RESP_BODY->TOKEN;
						
						echo "TOKEN :".$token."<br>"; 
						$FechaEmision = substr($FchEmis, 8, 2)."-".substr($FchEmis, 5, 2)."-".substr($FchEmis, 0, 4); 
						echo "FechaEmision: ".$FechaEmision."<br>"; 
						
						$DVRUTEmisor=substr($RUTEmisor,-1);
						$RUTEmisor=substr($RUTEmisor,0, strlen(RUTEmisor)-1 );
						$DVRUTRecep=substr($RUTRecep,-1);
						$RUTRecep=substr($RUTRecep,0, strlen(RUTRecep) );

						echo "RUTEmisor: ".$RUTEmisor."<br>"; 
						echo "DV-RUTEmisor: ".$DVRUTEmisor."<br>";
						echo "RUTRecep: ".$RUTRecep."<br>"; 
						echo "DVRUTRecep: ".$DVRUTRecep."<br>";

						//====================================================================
						//                     CONSULTA ESTADO ENVIO DTE
						//====================================================================	

						$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/services/QueryEstDteAv?wsdl';
						$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/services/QueryEstDteAv?wsdl';
						if ( $desa==1 ) {
							$client2 = new nusoap_client( $dir_servidor_desa, false);
						} else {
							$client2 = new nusoap_client( $dir_servidor_prod, false);
						}
						$result = $client2->call( 'getEstDteAv',
								array(	'RutCompania' => "$RUTEmisor",
										'DvCompania' => "$DVRUTEmisor",
										'RutReceptor' => "$RUTRecep",
										'DvReceptor' => "$DVRUTRecep",
										'TipoDte' => "$TipoDTE",
										'FolioDte' => "$Folio",
										'FechaEmisionDte' => "$FechaEmision",
										'MontoDte' => "$MntTotal",
										'FirmaDte' => $SignatureValue,
										'Token' => "$token" ) );
								
						/*
							
						$client2 = new nusoap_client('https://maullin.sii.cl/DTEWS/QueryEstDte.jws?WSDL', false);
						$result = $client2->call( 'getEstDte', 
								array(	'RutConsultante' => '9123910',
										'DvConsultante' => '8',
										'RutCompania' => $RUTEmisor,
										'DvCompania' => $DVRUTEmisor,
										'RutReceptor' => $RUTRecep,
										'DvReceptor' => $DVRUTRecep,
										'TipoDte' => "$TipoDTE",
										'FolioDte' => "$Folio",
										'FechaEmisionDte' => "$FechaEmision",
										'MontoDte' => "$MntTotal",
										'Token' => "$token" ) );
						
						*/		
						//====================================================================
						//      Informa el estado del envio del DTE
						//====================================================================
						file_put_contents( $dir_file.$nombre_doc.'_estado_dte.xml', $result );

						$result_sin = str_replace( 'SII:', '', $result );
						$xml22 = simplexml_load_string($result_sin);
						$trackid=$xml22->RESP_BODY->TRACKID;
						$estado_dte_envio=$xml22->RESP_BODY->ESTADO;
						$estado_recibido=$xml22->RESP_BODY->RECIBIDO;
						$glosa_estado_envio=$xml22->RESP_BODY->GLOSA;
						
						echo "Resultado estado Envio: "."<br>".$result."<BR>" ;
						echo "estado_dte_envio : ".$estado_dte_envio."<BR>" ;
						echo "estado_recibido : ".$estado_recibido."<BR>" ;
						echo "glosa_estado_envio : ".$glosa_estado_envio."<BR>" ;
						
						//====================================================================
						//                     CONSULTA ESTADO DEL PROCESO DTE
						//====================================================================		
						$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/QueryEstUp.jws?WSDL';
						$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/QueryEstUp.jws?WSDL';
						if ( $desa==1 ) {
							$client2 = new nusoap_client( $dir_servidor_desa, false);
						} else {
							$client2 = new nusoap_client( $dir_servidor_prod, false);
						}
						$result = $client2->call( 'getEstUp', 
								array(	'RutCompania' => $RUTEmisor,
										'DvCompania' => substr($RUTEmisor,-1),
										'TrackId' => "$trackid",
										'Token' => "$token" ) );
						file_put_contents( $dir_file.$nombre_doc.'_estado_envio_dte.xml', $result );
						
						//====================================================================
						//                     SE LEE ESTADO DEL PROCESO
						//====================================================================		
						$result_sin = str_replace( 'SII:', '', $result );
						$xml2 = simplexml_load_string($result_sin);
						$Informados=$xml2->RESP_BODY->INFORMADOS;
						$Aceptados=$xml2->RESP_BODY->ACEPTADOS;
						$Rechazados=$xml2->RESP_BODY->RECHAZADOS;
						$Reparos=$xml2->RESP_BODY->REPAROS;
						
						echo "<BR> Informados " . $Informados 
						. "<BR> Aceptados  " . $Aceptados 
						. "<BR> Rechazados " . $Rechazados 
						. "<BR> Reparos    " . $Reparos
						. "<BR><BR>";
					
						//	  Se indica un   
						// 0: DTE Aceptado OK 
						// 1: DTE Aceptado con Discrepancia
						// 2: DTE Rechazado  
					
					if ( $estado_dte_envio=='FNA' ) {
						if ( $EstadoDTE==0 ) { $EstadoDTE=2; }
						$GlosaEstadoDTE='Documento No Autorizado por SII';
					}				
					if ( $Folio<$Desde or $Folio>$Hasta ) {
						if ( $EstadoDTE==0 ) { $EstadoDTE=2; }
						$GlosaEstadoDTE='Folio no corresponde al CAF utilizado';
					}
					if ( $RUTRecep<>'76175824' ) {
						$EstadoDTE=2;
						$GlosaEstadoDTE='RUT Receptor No Corresponde';
					}
					
					//========================================================	
					//             SE REGISTRA EL ESTADO DEL DTE 
					//========================================================	
					
					//	  Se indica un   
					// 0: DTE Aceptado OK 
					// 1: DTE Aceptado con Discrepancia
					// 2: DTE Rechazado  
					$xmlWriter->writeElement('EstadoDTE', $EstadoDTE );
					$xmlWriter->writeElement('EstadoDTEGlosa', "$GlosaEstadoDTE" ); // 256 de largo
			//		$xmlWriter->writeElement('CodRchDsc', "$CodRchDsc" );
					$xmlWriter->endElement();
				}
				
			}
			$xmlWriter->endElement();

			//====================================================================
			//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
			//====================================================================
			$xmlWriter->startElement('Signature');
			$xmlWriter->writeAttribute('xmlns', 'http://www.w3.org/2000/09/xmldsig#' );
				$xmlWriter->startElement('SignedInfo');
					$xmlWriter->startElement('CanonicalizationMethod');
					$xmlWriter->writeAttribute('Algorithm', 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315' );
					$xmlWriter->endElement();				
					$xmlWriter->startElement('SignatureMethod');
					$xmlWriter->writeAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#rsa-sha1' );
					$xmlWriter->endElement();		
					$xmlWriter->startElement('Reference');
					$xmlWriter->writeAttribute('URI', '#RESP7' );
						$xmlWriter->startElement('Transforms');
							$xmlWriter->startElement('Transform');
							$xmlWriter->writeAttribute('Algorithm', 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315' );
							$xmlWriter->endElement();
						$xmlWriter->endElement();
						$xmlWriter->startElement('DigestMethod');
						$xmlWriter->writeAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#sha1' );
						$xmlWriter->endElement();
						$xmlWriter->startElement('DigestValue');
						$xmlWriter->endElement();		
					$xmlWriter->endElement();		
				$xmlWriter->endElement();		
				$xmlWriter->startElement('SignatureValue');
				$xmlWriter->endElement();		
				$xmlWriter->startElement('KeyInfo');
				$xmlWriter->startElement('KeyValue');
				$xmlWriter->endElement();		
				$xmlWriter->startElement('X509Data');
				$xmlWriter->startElement('X509Certificate');
				$xmlWriter->endElement();
				
			$xmlWriter->endDocument();
			//file_put_contents( 'example.xml', $xmlWriter->flush(true), FILE_APPEND );	
			$file = $xmlWriter->outputMemory();
			file_put_contents( $dir_file.'aprob_comercial.xml',$file);
			
			//=================================================
			//       SE REGISTRA EL ESTADO DEL ENVIO
			//=================================================

			$fenvio = fopen( $dir_file.'aprob_comercial.xml', "r+" );
			$formato_semilla = fread( $fenvio, filesize( $dir_file.'aprob_comercial.xml' ) );
			fclose($fenvio);	
			
			//$formato_semilla = str_replace( 'GLOSA_ESTADO_FINAL', $GlosaEstadoENVIO, $formato_semilla );
			//$formato_semilla = str_replace( 'ESTADO_FINAL', $EstadoENVIO, $formato_semilla );
			$formato_semilla = str_replace( 'GLOSA_ESTADO_FINAL', '0: Envío Recibido Conforme', $formato_semilla );
			$formato_semilla = str_replace( 'ESTADO_FINAL', '0', $formato_semilla );
			$fenvio = fopen( $dir_file.'aprob_comercial.xml', "w" );
			fwrite( $fenvio, $formato_semilla );
			fclose($fenvio);
		
			$xml->close();	
			
			//=======================================================
			//        SE FIRMA DTE CON CERTIFICADO DIGITAL
			//=======================================================
			$nombre_doc_timbrado = 'aprob_comercial.xml';
			$nombre_doc_firmado  = 'aprob_com_'.$nombre_doc;
			if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.$nombre_doc_timbrado ) ) {
				$nombre_cert=param( 'certificado', 'valor' );
				$nombre_cert_clave=param( 'certificadolla', 'valor' );
				$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\uri_respuesta.dtd --output C:\xampplite\htdocs\fm\xml_dte\recepcion\\';
				$comando.= $nombre_doc_firmado;
				$comando.= ' C:\xampplite\htdocs\fm\xml_dte\recepcion\\';
				$comando.= $nombre_doc_timbrado;
				exec($comando); 
				
				$consulta_reg = "Update sii_recepcion set estado_comercial='$nombre_doc_firmado' where id=$registro";
				$res_reg = mysql_query($consulta_reg);
				
				//===============================================================
				//		SE ELIMINAN ARCHIVOS TEMPORALES	
				//===============================================================
				$comando='del '.$dir_file.$nombre_doc.'_semilla.xml';
				exec($comando); 
				$comando='del '.$dir_file.$nombre_doc.'_Semilla_firma.xml';
				exec($comando); 
				$comando='del '.$dir_file.$nombre_doc.'_Semilla_firma_certificado.xml';
				exec($comando); 
				$comando='del '.$dir_file.$nombre_doc.'_token.xml';
				exec($comando); 
				$comando='del '.$dir_file.$nombre_doc.'_estado_envio_dte.xml';
				exec($comando); 
				$comando='del '.$dir_file.'aprob_comercial.xml';
				exec($comando); 
				
			} else { 
				echo "No existe: ".'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.$nombre_doc_timbrado; 
			}		
		} else {
			?><script>
				alert( "No existe archivo <? echo $dir_file.$nombre_doc ?>..." );
			</script><?			
		}
	}
	
?>

