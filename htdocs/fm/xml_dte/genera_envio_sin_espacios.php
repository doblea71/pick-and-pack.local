<?php
	function genera_setenvio( $numero_factura, $tipodte ) {	
	
		require_once( "../funciones/trae_parametros.php" );	
	
		$consulta = "Select * from facturas, clientes where facturas.numfacturaimpresa=$numero_factura and tipodte=$tipodte and facturas.codcliente=clientes.codcliente";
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
		$nombre_doc_envio  = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_envio.xml';
		$nombre_doc_caratula  = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_caratula.xml';
		$nombre_doc_firmado  = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_firmado.xml';
		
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
		
		if ( $subtot_noexcento>0 ) {
			$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito,   
		} else {
			$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito,   
		}
	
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
			
			$string_xml ='<?xml version="1.0" encoding="ISO-8859-1"?>';
			$string_xml.='<EnvioDTE xmlns="http://www.sii.cl/SiiDte" xmlns:envio="http://www.sii.cl/SiiDte" xmlns:dsig="http://www.w3.org/2000/09/xmldsig#" xsi:schemaLocation="http://www.sii.cl/SiiDte EnvioDTE_v10.xsd" version="1.0">';
			
			//$firmado = new DOMDocument();
			//$xml = new DomDocument( '1.0', 'ISO-8859-1');

			//$root = $xml->createElement('EnvioDTE');
			//$atributo=$xml->createAttribute('xmlns');
			//$atributo->value = 'http://www.sii.cl/SiiDte';
			//$resultado=$root->appendChild($atributo);

			//$atributo=$xml->createAttribute('xmlns:envio');
			//$atributo->value = 'http://www.sii.cl/SiiDte';
			//$resultado=$root->appendChild($atributo);
			
			//$atributo=$xml->createAttribute('xmlns:dsig');
			//$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
			//$resultado=$root->appendChild($atributo);
			
			//$atributo=$xml->createAttribute('xsi:schemaLocation');
			//$atributo->value = 'http://www.sii.cl/SiiDte EnvioDTE_v10.xsd';
			//$resultado=$root->appendChild($atributo);

			//$atributo=$xml->createAttribute('version');
			//$atributo->value = '1.0';
			//$resultado=$root->appendChild($atributo);
			//$root = $xml->appendChild($root);

			$string_xml.='<SetDTE ID="SetDoc">';

			//$SetDTE=$xml->createElement('SetDTE');
				//$atributo=$xml->createAttribute('ID');
				//$atributo->value = 'SetDoc';
				//$resultado=$SetDTE->appendChild($atributo);	
				//$resultado=$root->appendChild($SetDTE);
				
			$string_xml.='<Caratula version="1.0">';

					//$caratula=$xml->createElement('Caratula');
					//$atributo=$xml->createAttribute('version');
					//$atributo->value = '1.0';
					//$resultado=$caratula->appendChild($atributo);	
					//$resultado=$SetDTE->appendChild($caratula);
			
			$string_xml.='<RutEmisor>'.$RUTdelEmisor.'</RutEmisor>';
						//$nom=$xml->createElement('RutEmisor',$RUTdelEmisor);
						//$resultado=$caratula->appendChild($nom);

			$string_xml.='<RutEnvia>'.$RutEnvia.'</RutEnvia>';
						//$apellido=$xml->createElement('RutEnvia',$RutEnvia);
						//$resultado=$caratula->appendChild($apellido);

			$string_xml.='<RutReceptor>'.$RUTReceptor.'</RutReceptor>';
						//$nom=$xml->createElement('RutReceptor',$RUTReceptor);
						//$resultado =$caratula->appendChild($nom);

			$string_xml.='<FchResol>'.$FchResol.'</FchResol>';
						//$apellido=$xml->createElement('FchResol',$FchResol);
						//$resultado =$caratula->appendChild($apellido);

			$string_xml.='<NroResol>'.$NumResol.'</NroResol>';
						//$web_favorita=$xml->createElement('NroResol', $NumResol);
						//$resultado=$caratula->appendChild($web_favorita);
					
						$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
			$string_xml.='<TmstFirmaEnv>'.$timestamp.'</TmstFirmaEnv>';
						
						//$web_favorita=$xml->createElement( 'TmstFirmaEnv', $timestamp );
						//$resultado=$caratula->appendChild($web_favorita);
						
			$string_xml.='<SubTotDTE>';
						//$SubTotDTE=$xml->createElement('SubTotDTE');
						//$resultado=$caratula->appendChild($SubTotDTE);
						
			$string_xml.='<TpoDTE>'.$Tipo_de_DTE.'</TpoDTE>';
							//$TpoDTE=$xml->createElement('TpoDTE', $Tipo_de_DTE);
							//$resultado=$SubTotDTE->appendChild($TpoDTE);
						
			$string_xml.='<NroDTE>1</NroDTE>';
							//$NroDTE=$xml->createElement('NroDTE', '1');
							//$resultado=$SubTotDTE->appendChild($NroDTE);
				
			$string_xml.='</SubTotDTE>';
			$string_xml.='</Caratula>';
				
			//====================================================================
			//                            SE LEE DTE FIRMADO
			//====================================================================		
			$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_firmado, "r+" );
			$formato_firmado = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_firmado) );
			fclose($fenvio);

			$formato_firmado = str_replace( '<?xml version="1.0" encoding="ISO-8859-1"?>', '', $formato_firmado );
			
			$string_xml.=$formato_firmado;
			$string_xml.='</SetDTE>';
				
			//$string_xml.='<SubTotDTE>'.$SubTotDTE.'</SubTotDTE>';
					//$ELDTE=$xml->createElement('ELDTE');
					//$resultado=$SetDTE->appendChild($ELDTE);
				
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
					
			$string_xml.='<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">';
					
					//$Signature=$xml->createElement('dsig:Signature');
					//$atributo=$xml->createAttribute('xmlns');
					//$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
					//$resultado=$Signature->appendChild($atributo);	
					//$resultado=$root->appendChild($Signature);
						
			$string_xml.='<SignedInfo>';
					
						//$SignedInfo=$xml->createElement('SignedInfo');
						//$resultado=$Signature->appendChild($SignedInfo);
									
			$string_xml.='<CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>';
			
							//$CanonicalizationMethod=$xml->createElement('CanonicalizationMethod');
						//	$atributo=$xml->createAttribute('Algorithm');
							//$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
							//$resultado=$CanonicalizationMethod->appendChild($atributo);	
							//$resultado=$SignedInfo->appendChild($CanonicalizationMethod);

			$string_xml.='<SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"/>';
							
							//$SignatureMethod=$xml->createElement('SignatureMethod');
							//$atributo=$xml->createAttribute('Algorithm');
							//$atributo->value = 'http://www.w3.org/2000/09/xmldsig#rsa-sha1';
							//$resultado=$SignatureMethod->appendChild($atributo);	
							//$resultado=$SignedInfo->appendChild($SignatureMethod);

			$string_xml.='<Reference URI="#SetDoc">';
							//$Reference=$xml->createElement('Reference');
							//$atributo=$xml->createAttribute('URI');
							//$atributo->value = '#SetDoc';
							//$resultado=$Reference->appendChild($atributo);	
							//$resultado=$SignedInfo->appendChild($Reference);

			$string_xml.='<Transforms>';
								//$Transforms=$xml->createElement('Transforms');
								//$resultado=$Reference->appendChild($Transforms);

			$string_xml.='<Transform Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>';
			$string_xml.='</Transforms>';
			
									//$Transform=$xml->createElement('Transform');
									//$atributo=$xml->createAttribute('Algorithm');
									//$atributo->value = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
									//$resultado=$Transform->appendChild($atributo);	
									//$resultado=$Transforms->appendChild($Transform);

			$string_xml.='<DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>';
			$string_xml.='<DigestValue/>';
			$string_xml.='</Reference>';
			$string_xml.='</SignedInfo>';
			$string_xml.='<SignatureValue/>';
			$string_xml.='<KeyInfo>';
			$string_xml.='<KeyValue/>';
			$string_xml.='<X509Data>';
			$string_xml.='<X509Certificate/>';
			$string_xml.='</X509Data>';
			$string_xml.='</KeyInfo>';
			$string_xml.='</Signature>';
			$string_xml.='</EnvioDTE>';
			
			
								//$DigestMethod=$xml->createElement('DigestMethod');
								//$atributo=$xml->createAttribute('Algorithm');
								//$atributo->value = 'http://www.w3.org/2000/09/xmldsig#sha1';
								//$resultado=$DigestMethod->appendChild($atributo);	
								//$resultado=$Reference->appendChild($DigestMethod);

								//$DigestValue=$xml->createElement('DigestValue');
								//$resultado=$Reference->appendChild($DigestValue);

						//$SignatureValue=$xml->createElement('SignatureValue');
						//$resultado=$Signature->appendChild($SignatureValue);

						//$KeyInfo=$xml->createElement('KeyInfo');
						//$resultado=$Signature->appendChild($KeyInfo);
								
							//$KeyValue=$xml->createElement('KeyValue');
							//$resultado=$KeyInfo->appendChild($KeyValue);
								
							//$X509Data=$xml->createElement('X509Data'); 
							//$resultado=$KeyInfo->appendChild($X509Data);
											
								//$X509Certificate=$xml->createElement('X509Certificate');
								//$resultado=$X509Data->appendChild($X509Certificate);
										
					//====================================================================
					//       FIN ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
					//====================================================================				
					
			//$xml->formatOutput = true;
			//$strings_xml = $xml->saveXML();
			//$xml->save( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio );

			file_put_contents( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio, $string_xml );

			
			//====================================================================
			//                     SE LEE ARCHIVO A ENVAR
			//====================================================================		
			//$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio, "r+" );
			//$formato_envio = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio) );
			//fclose($fenvio);	

			//====================================================================
			//                            SE LEE DTE FIRMADO
			//====================================================================		
			//$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_firmado, "r+" );
			//$formato_firmado = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_firmado) );
			//fclose($fenvio);	
			
			//====================================================================
			//            ESTO SE DEBE REEMPLAZAR AL MOMENTO DEL ENVIO
			//====================================================================
			//$formato_envio = str_replace( '<ELDTE/>', $formato_firmado, $formato_envio );
			//$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio, "w" );
			//fwrite( $fenvio, $formato_envio );
			//fclose($fenvio);		
			
			//====================================================================
			//         FIRMA DTE PARA ENVIO CON CERTIFICADO DIGITAL
			//====================================================================
			if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio ) ) {
				$nombre_cert=param( 'certificado', 'valor' );
				$nombre_cert_clave=param( 'certificadolla', 'valor' );
				$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_'.$empacado.'.xml';
				$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --node-xpath /envio:EnvioDTE/dsig:Signature --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\dteopc4.dtd --id-attr:ID SetDoc --output C:\xampplite\htdocs\fm\xml_dte\dte\\';
				$comando.= $nombre_doc_empacado;
				$comando.= ' C:\xampplite\htdocs\fm\xml_dte\dte\\';
				$comando.= $nombre_doc_envio;
				exec($comando);  
			}
			
			$contador_xml++;
		}
		
	}	
	
?> 

