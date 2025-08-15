<?php

	function genera_setenvio_boleta( $numero_boleta, $tipodte ) {	
	
		require_once( "../funciones/trae_parametros.php" );	
		include( "../conectar.php" ); 

		$consulta = "Select * from facturas, clientes where facturas.boleta=$numero_boleta and tipodte=$tipodte and facturas.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
		$RUTReceptor=$lafila["nif"];
		
		//====================================================================
		//                          Datos del Emisor
		//====================================================================
		//$RUTdelEmisor = '76175824-1';			// Rut del emisor con guion y digito verificador
		//$RutEnvia = '9123910-8';
		//$FchResol='2014-08-21';		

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
		
		//====================================================================
		//               SE LLENAN LAS VARIABLES DEL DOCUMENTO
		//====================================================================
		$FechaEmision = $lafila["fecha"];			// Fecha de emision contable del documento AAAA-MM-DD
		//$tipodte = $lafila["tipodte"];
		$nombre_doc_envio  = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'_envio.xml';
		$nombre_doc_caratula  = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'_caratula.xml';
		$nombre_doc_firmado  = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'_firmado.xml';
		
		//====================================================================
		//                          Calcula Totales
		//====================================================================
		$consulta2 = "Select * from factulinea where codfactura=".$lafila["codfactura"]." order by numlinea ASC";
		$resultado2 = mysql_query($consulta2);
		$contador=0;
		while ( $contador < mysql_num_rows($resultado2) ) {
			$codarticulo=mysql_result($resultado2,$contador,"codigo");
			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
			$rs_articulos=mysql_query($sel_articulos);
				
			$excento=mysql_result($rs_articulos,0,"excento");
			if ( $contador==0 ) {
				$descripcion_articulo = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
			}		

			$importe=mysql_result($resultado2,$contador,"importe");
			if ( $excento==1 ) {
				$subtot_excento = $subtot_excento + $importe;				// Acumula el valor total sin IVA de productos excentos	
			} else {
				$subtot_noexcento = $subtot_noexcento + $importe;			// Acumula el valor total sin IVA de productos NO excentos	
			}
			$contador++;
		}		
		$ivai=$lafila["iva"];		
		$dcto=$lafila["descuentototal"];

		if ( $subtot_noexcento>0 ) {
			$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
		}
		$totiva = $subtot_noexcento_dcto*($ivai/100);
		$MontoNeto = $subtot_noexcento_dcto;	
		$MontoTotal = $subtot_noexcento_dcto+$totiva+$subtot_excento;	
		$MontoTotal = number_format($MontoTotal,0,",","");	
		$ValorIVA = number_format($totiva,0,",","");	
		$camoMntExe = $subtot_excento;
		
		$Tipo_de_DTE = '39';		
	
		$contador_xml = 0;
		while( $contador_xml < 2 ) {
			
			$empacado = "empacado_c";
			if($contador_xml == 1){
				$RUTReceptor='60803000-K';
				$empacado = "empacado";
			}
			$RUTReceptor=str_replace( ".", "", $RUTReceptor ) ;
	
			//=======================================================
			//             PREPARA DTE PARA EL ENVIO
			//=======================================================
			$firmado = new DOMDocument();
			$xml = new DomDocument( '1.0', 'ISO-8859-1');

			$root = $xml->createElement('EnvioBOLETA');
			$atributo=$xml->createAttribute('xmlns');
			$atributo->value = 'http://www.sii.cl/SiiDte';
			$resultado=$root->appendChild($atributo);

			$atributo=$xml->createAttribute('xmlns:xsi');
			$atributo->value = 'http://www.w3.org/2001/XMLSchema-instance';
			$resultado=$root->appendChild($atributo);
			
			$atributo=$xml->createAttribute('xsi:schemaLocation');
			$atributo->value = 'http://www.sii.cl/SiiDte EnvioBOLETA_v11.xsd';
			$resultado=$root->appendChild($atributo);
			
			$atributo=$xml->createAttribute('version');
			$atributo->value = '1.0';
			$resultado=$root->appendChild($atributo);
			
//			$atributo=$xml->createAttribute('xmlns:envio');
//			$atributo->value = 'http://www.sii.cl/SiiDte';
//			$resultado=$root->appendChild($atributo);
			
//			$atributo=$xml->createAttribute('xmlns:dsig');
//			$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
//			$resultado=$root->appendChild($atributo);
			
			$root = $xml->appendChild($root);

				$SetDTE=$xml->createElement('SetDTE');
				$atributo=$xml->createAttribute('ID');
				$atributo->value = 'SetDoc';
				$resultado=$SetDTE->appendChild($atributo);	
				$resultado=$root->appendChild($SetDTE);
				
					$caratula=$xml->createElement('Caratula');
					$atributo=$xml->createAttribute('version');
					$atributo->value = '1.0';
					$resultado=$caratula->appendChild($atributo);	
					$resultado=$SetDTE->appendChild($caratula);
			
						$nom=$xml->createElement('RutEmisor',$RUTdelEmisor);
						$resultado=$caratula->appendChild($nom);

						$apellido=$xml->createElement('RutEnvia',$RutEnvia);
						$resultado=$caratula->appendChild($apellido);

						$nom=$xml->createElement('RutReceptor',$RUTReceptor);
						$resultado =$caratula->appendChild($nom);

						$apellido=$xml->createElement('FchResol',$FchResol);
						$resultado =$caratula->appendChild($apellido);

						$web_favorita=$xml->createElement('NroResol', $NumResol);
						$resultado=$caratula->appendChild($web_favorita);
					
						$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
						$web_favorita=$xml->createElement( 'TmstFirmaEnv', $timestamp );
						$resultado=$caratula->appendChild($web_favorita);
						
						$SubTotDTE=$xml->createElement('SubTotDTE');
						$resultado=$caratula->appendChild($SubTotDTE);
						
							$TpoDTE=$xml->createElement('TpoDTE', $Tipo_de_DTE);
							$resultado=$SubTotDTE->appendChild($TpoDTE);
						
							$NroDTE=$xml->createElement('NroDTE', '1');
							$resultado=$SubTotDTE->appendChild($NroDTE);
				
					$ELDTE=$xml->createElement('ELDTE');
					$resultado=$SetDTE->appendChild($ELDTE);
				
	/*				//====================================================================
					//        SE AGREGA LA CARATULA GENERADA EN GENERA_DTE.PHP
					//====================================================================
					$firmado->load( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_caratula );
					$temporal = $firmado->getElementsByTagName("Caratula")->item(0);
					$agregar = $xml->importNode($temporal, true);
					$resultado=$SetDTE->appendChild($agregar);					
	*/						
					//====================================================================
					//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
					//====================================================================
//					$Signature=$xml->createElement('dsig:Signature');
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
							$atributo->value = '#SetDoc';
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
			$xml->save( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_envio );
		
			//====================================================================
			//                     SE LEE ARCHIVO A ENVAR
			//====================================================================		
			$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_envio, "r+" );
			$formato_envio = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_envio) );
			fclose($fenvio);	

			//====================================================================
			//                            SE LEE DTE FIRMADO
			//====================================================================		
			$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_firmado, "r+" );
			$formato_firmado = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_firmado) );
			fclose($fenvio);	
			$formato_firmado = str_replace( '<?xml version="1.0" encoding="ISO-8859-1"?>', '', $formato_firmado );
			
			//====================================================================
			//            ESTO SE DEBE REEMPLAZAR AL MOMENTO DEL ENVIO
			//====================================================================
			$formato_envio = str_replace( '<ELDTE/>', $formato_firmado, $formato_envio );
			$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_envio, "w" );
			fwrite( $fenvio, $formato_envio );
			fclose($fenvio);		
			
			
$xmlDTE = $formato_firmado;
$xmlDTE2 = $formato_firmado;			

$RutReceptor = "60803000-K";
$resolucion=param( 'resolucion', 'valor' );

$SetDTE = '<SetDTE xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" ID="EnlaceFactura_SetDoc">'."\n\t";
$SetDTE .= '<Caratula version="1.0">'."\n\t\t";
$SetDTE .= '<RutEmisor>'.$RUTdelEmisor.'</RutEmisor>'."\n\t\t";
$SetDTE .= '<RutEnvia>'.$RutEnvia.'</RutEnvia>'."\n\t\t";
$SetDTE .= '<RutReceptor>'.$RutReceptor.'</RutReceptor>'."\n\t\t";
$SetDTE .= '<FchResol>'.$FchResol.'</FchResol>'."\n\t\t";
$SetDTE .= '<NroResol>'.$resolucion.'</NroResol>'."\n\t\t";
$SetDTE .= '<TmstFirmaEnv>'.$timestamp.'</TmstFirmaEnv>'."\n\t\t";
$SetDTE .= '<SubTotDTE>'."\n\t\t\t";
$SetDTE .= '<TpoDTE>'.$tipodte.'</TpoDTE>'."\n\t\t\t";
$SetDTE .= '<NroDTE>1</NroDTE>'."\n\t\t";
$SetDTE .= '</SubTotDTE>'."\n\t";
$SetDTE .= '</Caratula>'."\n\t";
//$SetDTE .= '<DTE version="1.0">'."\n";
$SetDTE .= $xmlDTE."\n\t";
$SetDTE .= '</SetDTE>';


$SetDTE2 = '<SetDTE ID="EnlaceFactura_SetDoc">'."\n\t";
$SetDTE2 .= '<Caratula version="1.0">'."\n\t\t";
$SetDTE2 .= '<RutEmisor>'.$RUTdelEmisor.'</RutEmisor>'."\n\t\t";
$SetDTE2 .= '<RutEnvia>'.$RutEnvia.'</RutEnvia>'."\n\t\t";
$SetDTE2 .= '<RutReceptor>'.$RutReceptor.'</RutReceptor>'."\n\t\t";
$SetDTE2 .= '<FchResol>'.$FchResol.'</FchResol>'."\n\t\t";
$SetDTE2 .= '<NroResol>'.$resolucion.'</NroResol>'."\n\t\t";
$SetDTE2 .= '<TmstFirmaEnv>'.$timestamp.'</TmstFirmaEnv>'."\n\t\t";
$SetDTE2 .= '<SubTotDTE>'."\n\t\t\t";
$SetDTE2 .= '<TpoDTE>'.$tipodte.'</TpoDTE>'."\n\t\t\t";
$SetDTE2 .= '<NroDTE>1</NroDTE>'."\n\t\t";
$SetDTE2 .= '</SubTotDTE>'."\n\t";
$SetDTE2 .= '</Caratula>'."\n\t";
//$SetDTE2 .= '<DTE version="1.0">'."\n";
$SetDTE2 .= $xmlDTE2."\n\t";
$SetDTE2 .= '</SetDTE>';


$nombre_cert=param( 'certificado', 'valor' );
$nombre_cert_clave=param( 'certificadolla', 'valor' );
 
$almacen_cert = file_get_contents('C:/xampplite/xmlsec/bin/'.$nombre_cert); 

$limpia_cert = array("-----BEGIN CERTIFICATE-----", "-----END CERTIFICATE-----"); 
 
if ( openssl_pkcs12_read( $almacen_cert, $info_cert, $nombre_cert_clave) ) 
{
    $Certificado = trim( str_replace( $limpia_cert, '', $info_cert['cert'] ) );
	
}

$details = openssl_pkey_get_details(openssl_pkey_get_private($info_cert['pkey']));
$Modulo = wordwrap(base64_encode($details['rsa']['n']),64,"\n", true);

$details = openssl_pkey_get_details(openssl_pkey_get_private($info_cert['pkey']));
$Exponente = wordwrap(base64_encode($details['rsa']['e']), 64, "\n", true);

file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\Certificado.xml', $info_cert['cert'] );	
file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\pkey.xml', $info_cert['pkey'] );	
file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\modulo.xml', $Modulo );	
file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\Exponente.xml', $Exponente );	
file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\details.xml', $details['rsa']['n'] );	





$digestSetDTE = base64_encode(sha1($SetDTE, true));   
 
$digestinfoSetDTE = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"></CanonicalizationMethod><SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"></SignatureMethod><Reference URI="#EnlaceFactura_SetDoc"><Transforms><Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"></Transform></Transforms><DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"></DigestMethod><DigestValue>'.$digestSetDTE.'</DigestValue></Reference></SignedInfo>';

if (!openssl_sign($digestinfoSetDTE, $firmaDOCSetDTE, $info_cert['pkey'], OPENSSL_ALGO_SHA1))
{
  echo openssl_error_string(); //en el caso que la función anterior de openssl arrojará algun error, este sería visualizado gracias a esta línea
  exit;
}

$firmaDOCSetDTE = base64_encode($firmaDOCSetDTE);  
$signatureSetDTE = wordwrap($firmaDOCSetDTE, 64, "\n", true);

$FirmaPHPSetDTE = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">'.$digestinfoSetDTE.'<SignatureValue>'.$signatureSetDTE.'</SignatureValue><KeyInfo><KeyValue><RSAKeyValue><Modulus>'.$Modulo.'</Modulus><Exponent>'.$Exponente.'</Exponent></RSAKeyValue></KeyValue><X509Data><X509Certificate>'.$Certificado.'</X509Certificate></X509Data></KeyInfo></Signature>';

$SetDTE2 .= $FirmaPHPSetDTE;

$xmlFinal = '<?xml version="1.0" encoding="ISO-8859-1"?>'."\n";
$xmlFinal .= '<EnvioBOLETA xmlns="http://www.sii.cl/SiiDte" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sii.cl/SiiDte EnvioBOLETA_v11.xsd" version="1.0">'."\n";
$xmlFinal .= utf8_decode($SetDTE2).'</EnvioBOLETA>';


//		file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\certificado.txt', $Certificado );	
//		file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\info_certificado.txt', $info_cert['cert'] );	
	
//		file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\xmlDTE.xml', $xmlDTE );	
		
		$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'_'.$empacado.'.xml';
		
		file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_empacado, $xmlFinal );	
			
			
/*			
			
			
			//====================================================================
			//         FIRMA DTE PARA ENVIO CON CERTIFICADO DIGITAL
			//====================================================================
			if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_envio ) ) {
				$nombre_cert=param( 'certificado', 'valor' );
				$nombre_cert_clave=param( 'certificadolla', 'valor' );
				$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'_'.$empacado.'.xml';

//				$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --node-xpath /envio:EnvioBOLETA/dsig:Signature --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\dteopc4.dtd --id-attr:ID SetDoc --output C:\xampplite\htdocs\fm\xml_dte\boletas\\';

				$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\dteopc4.dtd --id-attr:ID SetDoc --output C:\xampplite\htdocs\fm\xml_dte\boletas\\';

				$comando.= $nombre_doc_empacado;
				$comando.= ' C:\xampplite\htdocs\fm\xml_dte\boletas\\';
				$comando.= $nombre_doc_envio;
				exec($comando);  
			}
		*/	
			$contador_xml++;
		}
		
	}	
	
?> 

