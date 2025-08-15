<?php

	include( "../conectar.php" ); 
	ini_set( 'soap.wsdl_cache_enabled', '0' ); 
	require_once('../../nusoap/lib/nusoap.php');
	include ("../funciones/trae_parametros.php");		

	//==========================================
	//  DEFINE AMBIENTE DE TRABAJO
	//==========================================
	$desa=param( 'AMBIENTE', 'valor' );	
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
	$consulta_reg = "Select * from sii_recepcion where id=$registro";
	$res_reg = mysql_query($consulta_reg);
	if ( 0 < mysql_num_rows($res_reg) ) {

		$nombre_doc = mysql_result($res_reg,0,"nombre_archivo");			
	
		//======================================
		//          SE LEE EL DTE
		//======================================
		$dir_file = 'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'; 
		//$nombre_doc = 'ENVIO_DTE_390735.xml'; 
		//$nombre_doc = 'ENVIO_DTE_412833.xml'; 
		//$nombre_doc = 'ENVIO_DTE_414505.xml';   // fernando m.
		//$nombre_doc = 'ENVIO_DTE_418201_v2.xml';   // fernando m.
		//$nombre_doc = 'ENVIO_DTE_432523.xml';   // fernando m.
		//$nombre_doc = 'Envio_masivo_33_265_2015-06-01_empacado.xml'; 
		
		$xmlWriter = new XMLWriter();
		$xmlWriter->openMemory();
		$xmlWriter->setIndent(true);	
		$xmlWriter->startDocument('1.0', 'ISO-8859-1');	
		$xmlWriter->startElement('EnvioRecibos');

		$xmlWriter->writeAttribute('xmlns', 'http://www.sii.cl/SiiDte' );
		$xmlWriter->writeAttribute('xmlns:envio', 'http://www.sii.cl/SiiDte' );
		$xmlWriter->writeAttribute('xmlns:dsig', 'http://www.w3.org/2000/09/xmldsig#' );
		$xmlWriter->writeAttribute('xmlns:xsi', 'http://www.w3.org/2001/XMLSchema-instance' );
		$xmlWriter->writeAttribute('xsi:schemaLocation', 'http://www.sii.cl/SiiDte EnvioRecibos_v10.xsd' );
		$xmlWriter->writeAttribute('version', '1.0' );
		
		$xmlWriter->startElement('SetRecibos');
		$xmlWriter->writeAttribute('ID', 'RESP7' );
		$xmlWriter->startElement('Caratula');
		$xmlWriter->writeAttribute('version', '1.0' );
		
		$num_dte=0;
		$IdRespuesta=32;
		if (file_exists( $dir_file.$nombre_doc )) {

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
			
			$Recinto='San Alfonso 46';
			$RutFirma='9123910-8';
			$Declaracion='El acuse de recibo que se declara en este acto, de acuerdo a lo dispuesto en la letra b) del Art. 4, y la letra c) del Art. 5 de la Ley 19.983, acredita que la entrega de mercaderias o servicio(s) prestado(s) ha(n) sido recibido(s).';
		
			$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );	
			
			//=====================================================
			//                      CARATULA
			//=====================================================
			$xmlWriter->writeElement('RutResponde', $RutReceptor );				
			$xmlWriter->writeElement('RutRecibe', $RutRecibe );				
			$xmlWriter->writeElement('NmbContacto', $NmbContacto );				
			$xmlWriter->writeElement('FonoContacto', $FonoContacto );				
			$xmlWriter->writeElement('MailContacto', $MailContacto );				
			$xmlWriter->writeElement('TmstFirmaEnv', $timestamp );	
			$xmlWriter->endElement();	

			$contador=0; 
			while ( $contador<$num_dte and $xml->read() ) {
				
				if ( $xml->name == 'DTE' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$numero=$contador+1;
					$atributo='ELDTE'.$numero;
					$xmlWriter->writeElement('SiiDte:Recibo', $atributo );				
					
					//============================================
					//               SE CREA EL DTE	
					//============================================
					$DTEfirma = new XMLWriter();
					$DTEfirma->openMemory();
					$DTEfirma->setIndent(true);	
					$DTEfirma->startDocument('1.0', 'ISO-8859-1');	
					$DTEfirma->startElement('Recibo');
					$DTEfirma->writeAttribute('version', '1.0' );
					$DTEfirma->startElement('DocumentoRecibo');
					$DTEfirma->writeAttribute('ID', 'DTE'.($contador+1) );
					
				}
				if ( $xml->name == 'TipoDTE' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$TipoDTE=$xml->readString();
					$DTEfirma->writeElement('TipoDoc', $TipoDTE );
				}
				if ( $xml->name == 'Folio' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$Folio=$xml->readString();
					$DTEfirma->writeElement('Folio', $Folio );
				}
				if ( $xml->name == 'FchEmis' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$FchEmis=$xml->readString();
					$DTEfirma->writeElement('FchEmis', $FchEmis );
				}
				if ( $xml->name == 'RUTEmisor' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$RUTEmisor=$xml->readString();
					$DTEfirma->writeElement('RUTEmisor', $RUTEmisor );
				}
				if ( $xml->name == 'RUTRecep' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$RUTRecep=$xml->readString();
					$DTEfirma->writeElement('RUTRecep', $RUTRecep );
				}
				if ( $xml->name == 'MntTotal' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$MntTotal=$xml->readString();
					$DTEfirma->writeElement('MntTotal', $MntTotal );
					$DTEfirma->writeElement('Recinto', $Recinto );
					$DTEfirma->writeElement('RutFirma', $RutFirma );
					$DTEfirma->writeElement('Declaracion', $Declaracion );
					$DTEfirma->writeElement('TmstFirmaRecibo', $timestamp );
					$DTEfirma->endElement();
				}
			
				if ( $xml->name == 'DTE' and $xml->nodeType == XMLREADER::END_ELEMENT ) { 
					$contador=$contador+1;
					
					//====================================================================
					//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
					//====================================================================
					$DTEfirma->startElement('Signature');
					$DTEfirma->writeAttribute('xmlns', 'http://www.w3.org/2000/09/xmldsig#' );
						$DTEfirma->startElement('SignedInfo');
							$DTEfirma->startElement('CanonicalizationMethod');
							$DTEfirma->writeAttribute('Algorithm', 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315' );
							$DTEfirma->endElement();				
							$DTEfirma->startElement('SignatureMethod');
							$DTEfirma->writeAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#rsa-sha1' );
							$DTEfirma->endElement();		
							$DTEfirma->startElement('Reference');
							$DTEfirma->writeAttribute('URI', '#'.'DTE'.$contador );
								$DTEfirma->startElement('Transforms');
									$DTEfirma->startElement('Transform');
									$DTEfirma->writeAttribute('Algorithm', 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315' );
									$DTEfirma->endElement();
								$DTEfirma->endElement();
								$DTEfirma->startElement('DigestMethod');
								$DTEfirma->writeAttribute('Algorithm', 'http://www.w3.org/2000/09/xmldsig#sha1' );
								$DTEfirma->endElement();
								$DTEfirma->startElement('DigestValue');
								$DTEfirma->endElement();		
							$DTEfirma->endElement();		
						$DTEfirma->endElement();		
						$DTEfirma->startElement('SignatureValue');
						$DTEfirma->endElement();		
						$DTEfirma->startElement('KeyInfo');
						$DTEfirma->startElement('KeyValue');
						$DTEfirma->endElement();		
						$DTEfirma->startElement('X509Data');
						$DTEfirma->startElement('X509Certificate');
						$DTEfirma->endElement();				
						$DTEfirma->endElement();				
						$DTEfirma->endElement();				
						$DTEfirma->endElement();				
						$DTEfirma->endElement();				
						
					$DTEfirma->endDocument();
					$file = $DTEfirma->outputMemory();
					file_put_contents('C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.'example_'.$atributo.'.xml',$file);
						
					//=======================================================
					//        SE FIRMA CADA DTE CON CERTIFICADO DIGITAL
					//=======================================================
					$nombre_doc_timbrado = 'example_'.$atributo.'.xml';
					$nombre_doc_firmado  = 'example_'.$atributo.'_firmado.xml';
					if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.$nombre_doc_timbrado ) ) {
						$nombre_cert=param( 'certificado', 'valor' );
						$nombre_cert_clave=param( 'certificadolla', 'valor' );
						$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\uri_recibo2.dtd --id-attr:ID DTE2 --output C:\xampplite\htdocs\fm\xml_dte\recepcion\\';
						$comando.= $nombre_doc_firmado;
						$comando.= ' C:\xampplite\htdocs\fm\xml_dte\recepcion\\';
						$comando.= $nombre_doc_timbrado;
						exec($comando); 
					} else { 
						echo "No existe: ".'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.$nombre_doc_timbrado; 
					}		
						
				}
				
			}
			$xmlWriter->endElement();
			
			//====================================================================
			//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
			//====================================================================
			$xmlWriter->startElement('dsig:Signature');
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
			$file = $xmlWriter->outputMemory();
			file_put_contents('C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.'recepcion_mercaderia_'.$nombre_doc,$file);
			$xml->close();	
			
			//=======================================================
			//          SE COMPLETA EL ARCHIVO A FIRMAR
			//=======================================================
			$contador=0; 
			while ( $contador<$num_dte ) {
			
				$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.'recepcion_mercaderia_'.$nombre_doc, "r+" );
				$formato_envio = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.'recepcion_mercaderia_'.$nombre_doc) );
				fclose($fenvio);		
			
				$directorio_dte='C:\xampplite\htdocs\fm\xml_dte\recepcion\\';
				$acambiar='ELDTE'.($contador+1);
				$acambiar2='<SiiDte:Recibo>'.$acambiar.'</SiiDte:Recibo>';
				$nombre_dte_firmado = 'example_'.$acambiar.'_firmado.xml';
			
				//====================================================================
				//                            SE LEE DTE FIRMADO
				//====================================================================		
				$fenvio = fopen( $directorio_dte.$nombre_dte_firmado, "r+" );
				$formato_firmado = fread( $fenvio, filesize($directorio_dte.$nombre_dte_firmado) );
				fclose($fenvio);	
				$formato_firmado = str_replace( '<?xml version="1.0" encoding="ISO-8859-1"?>', '', $formato_firmado );
				
				//====================================================================
				//                            SE AGREGA
				//====================================================================		
				$formato_envio = str_replace( $acambiar2, trim($formato_firmado), $formato_envio );
				$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.'recepcion_mercaderia_'.$nombre_doc, "w" );
				fwrite( $fenvio, $formato_envio );
				fclose($fenvio);		
				
				$contador=$contador+1;
			}		

			//=======================================================
			//        SE FIRMA DTE CON CERTIFICADO DIGITAL
			//=======================================================
			$nombre_doc_timbrado = 'recepcion_mercaderia_'.$nombre_doc;
			$nombre_doc_firmado  = 'rec_merc_'.$nombre_doc;
			if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.$nombre_doc_timbrado ) ) {
				$nombre_cert=param( 'certificado', 'valor' );
				$nombre_cert_clave=param( 'certificadolla', 'valor' );
				$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --node-xpath /envio:EnvioRecibos/dsig:Signature --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\uri_recibo.dtd --id-attr:ID RESP7 --output C:\xampplite\htdocs\fm\xml_dte\recepcion\\';
				$comando.= $nombre_doc_firmado;
				$comando.= ' C:\xampplite\htdocs\fm\xml_dte\recepcion\\';
				$comando.= $nombre_doc_timbrado;
				exec($comando); 
				
				$consulta_reg = "Update sii_recepcion set mercaderia='$nombre_doc_firmado' where id=$registro";
				$res_reg = mysql_query($consulta_reg);
				
				//===============================================================
				//		SE ELIMINAN ARCHIVOS TEMPORALES	
				//===============================================================
				$comando='del '.'C:\xampplite\htdocs\fm\xml_dte\recepcion\\'.'example_ELDTE*.*';
				exec($comando); 
				$comando='del '.$dir_file.$nombre_doc_timbrado;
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

