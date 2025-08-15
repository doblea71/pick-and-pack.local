<?php

	include( "../conectar.php" ); 

	$nombre_doc='Libro_de_Compras_opc';	
	
	/*
	$consulta = " SELECT ";
	$consulta.= " tipodocumento AS TpoDoc, count( tipodocumento ) AS TotDoc, sum( totalexento ) AS TotMntExe, ";
	$consulta.= " sum( totalneto ) AS TotMntNeto,	sum( totaliva ) AS TotMntIVA, sum( `ivafueraplazo` ) AS TotIVAFueraPlazo, ";
	$consulta.= " sum( total ) AS TotMntTotal ";
	$consulta.= " FROM librodiario ";
	$consulta.= " WHERE numdoc>0 and tipo='C'";
	$consulta.= " GROUP BY tipodocumento ";
	$res_envio = mysql_query($consulta);
	
	//====================================================================
	//                            INICIO DTE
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
	$atributo->value = 'ID'.date(Ym);
	$resultado=$EnvioLibro->appendChild($atributo);	
	$resultado=$root->appendChild($EnvioLibro);					
						
		$Caratula=$xml->createElement('Caratula');
		$resultado=$EnvioLibro->appendChild($Caratula);		

			$RutEmisorLibro=$xml->createElement('RutEmisorLibro', '76175824-1' );
			$resultado=$Caratula->appendChild($RutEmisorLibro);		
	
			$RutEnvia=$xml->createElement('RutEnvia', '9123910-8' );
			$resultado=$Caratula->appendChild($RutEnvia);		
	
			$PeriodoTributario=$xml->createElement('PeriodoTributario', '1980-02' );
			$resultado=$Caratula->appendChild($PeriodoTributario);		
	
			$FchResol=$xml->createElement('FchResol', '2014-08-21' );
			$resultado=$Caratula->appendChild($FchResol);		
	
			$NroResol=$xml->createElement('NroResol', '0' );
			$resultado=$Caratula->appendChild($NroResol);		
	
			$TipoOperacion=$xml->createElement('TipoOperacion', 'VENTA' );
			$resultado=$Caratula->appendChild($TipoOperacion);		
	
			$TipoLibro=$xml->createElement('TipoLibro', 'ESPECIAL' );
			$resultado=$Caratula->appendChild($TipoLibro);		
	
			$TipoEnvio=$xml->createElement('TipoEnvio', 'TOTAL' );
			$resultado=$Caratula->appendChild($TipoEnvio);		
	
			$FolioNotificacion=$xml->createElement('FolioNotificacion', '1' );
			$resultado=$Caratula->appendChild($FolioNotificacion);		
	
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
			
			$LTotIVAFueraPlazo=$xml->createElement('TotIVAFueraPlazo', $TotIVAFueraPlazo );
			$resultado=$TotalesPeriodo->appendChild($LTotIVAFueraPlazo);
			
			$LTotMntTotal=$xml->createElement('TotMntTotal', $TotMntTotal );
			$resultado=$TotalesPeriodo->appendChild($LTotMntTotal);
		
		$contador=$contador+1;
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
			$atributo->value = '#ID'.date(Ym);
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
	$xml->save( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc.'.xml' );
	*/		
	
	//====================================================================
	//                     SE LEE LIBRO COMPRAS
	//====================================================================		
	$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc.'.xml', "r+" );
	$libro = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc.'.xml') );
	fclose($fenvio);	
	
	$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.'firma_libro.xml', "r+" );
	$firma_libro = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\dte\\'.'firma_libro.xml') );
	fclose($fenvio);	
	
	$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
	
	$libro = str_replace( 'ELTED', $timestamp, $libro );
	$libro = str_replace( 'FIRMA', $firma_libro, $libro );
	$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc.'.xml', "w" );
	fwrite( $fenvio, $libro );
	fclose($fenvio);		
	
	//=======================================================
	//        SE FIRMA LIBRO CON CERTIFICADO DIGITAL
	//=======================================================
	$nombre_doc_firmado  = $nombre_doc.'_firmado.xml';
	if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc.'.xml' ) ) {
		$nombre_cert=param( 'certificado', 'valor' );
		$nombre_cert_clave=param( 'certificadolla', 'valor' );
		$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\libro.dtd --id-attr:ID ID'.date(Ym).' --output C:\xampplite\htdocs\fm\xml_dte\dte\\';
		$comando.= $nombre_doc_firmado;
		$comando.= ' C:\xampplite\htdocs\fm\xml_dte\dte\\';
		$comando.= $nombre_doc.'.xml';
		exec($comando); 
	} else { 
		echo "No existe: ".'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc.'.xml'; 
	}

?> 

