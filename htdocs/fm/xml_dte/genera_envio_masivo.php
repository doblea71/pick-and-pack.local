<?php

	include( "../conectar.php" ); 
	include( "../funciones/trae_parametros.php" );	

	$numset=1;

	//====================================================================
	//               CARGA TABLA DE ENVIO CON FACTURAS PROCESADAS
	//====================================================================
	$query_operacion = " TRUNCATE TABLE sii_envio ";
	$rs_operacion=mysql_query($query_operacion);

	$consulta = "SELECT * FROM facturas WHERE ( tipodte=33 OR tipodte=34 ) and estado=5 and borrado=0 and numfacturaimpresa > 0 order by fecha asc ";
	$res_envio = mysql_query($consulta);
	$cantidaddte = mysql_num_rows($res_envio);

	if ( $cantidaddte > 0 ) {

		$contador=0;
		$maxenvio=50;
		while ( $contador < $cantidaddte AND $contador < $maxenvio ) {
			
			$tipodte=mysql_result($res_envio,$contador,"tipodte");
			$folio=mysql_result($res_envio,$contador,"numfacturaimpresa");
		
			$query_operacion = " INSERT INTO sii_envio ";
			$query_operacion.= " ( id,  tipodte,  folio,  contador, setdte )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ( '', $tipodte, $folio,  1,        1      )";					
			$rs_operacion=mysql_query($query_operacion);
			
			$contador=$contador+1;
		}	
		
		//====================================================================
		//               Datos del Emisor
		//====================================================================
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
		//               Datos del Receptor
		//====================================================================
		$consulta = "SELECT * FROM sii_envio WHERE setdte=$numset ORDER BY id ASC, folio ASC";
		$res_envio = mysql_query($consulta);
		if ( 0 < mysql_num_rows($res_envio) ) {		
			
			$Tipo_de_DTE=mysql_result($res_envio,0,"tipodte");
			$folio=mysql_result($res_envio,0,"folio");
		
			if ( $Tipo_de_DTE==33 OR $Tipo_de_DTE==34 ) {
				$busca_dte = " SELECT * FROM facturas f";
				$busca_dte.= " LEFT JOIN clientes c ON f.codcliente=c.codcliente";
				$busca_dte.= " WHERE f.numfacturaimpresa=$folio AND f.tipodte=$Tipo_de_DTE ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$RUTReceptor = mysql_result($res_dte,0,"nif");
				$RUTReceptor = str_replace( ".", "", $RUTReceptor );
			}
			if ( $Tipo_de_DTE==52 ) {
				$busca_dte = " SELECT * FROM guias g";
				$busca_dte.= " LEFT JOIN clientes c ON g.codcliente=c.codcliente";
				$busca_dte.= " WHERE g.numdocimpreso=$folio ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$RUTReceptor = mysql_result($res_dte,0,"nif");
				$RUTReceptor = str_replace( ".", "", $RUTReceptor );
			}
			if ( $Tipo_de_DTE==61 ) {
				$busca_dte = " SELECT * FROM ncred nc";
				$busca_dte.= " LEFT JOIN clientes c ON nc.codcliente=c.codcliente";
				$busca_dte.= " WHERE nc.numdocimpreso=$folio ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$RUTReceptor = mysql_result($res_dte,0,"nif");
				$RUTReceptor = str_replace( ".", "", $RUTReceptor );
			}
			if ( $Tipo_de_DTE==56 ) {
				$busca_dte = " SELECT * FROM ndebito nc";
				$busca_dte.= " LEFT JOIN clientes c ON nc.codcliente=c.codcliente";
				$busca_dte.= " WHERE nc.numdocimpreso=$folio ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$RUTReceptor = mysql_result($res_dte,0,"nif");
				$RUTReceptor = str_replace( ".", "", $RUTReceptor );
			}
			$nombre_doc_envio  = 'Envio_masivo_'.$Tipo_de_DTE.'_'.$folio.'_'.$fecha.'.xml';
			$nombre_doc_empacado  = 'Envio_masivo_'.$Tipo_de_DTE.'_'.$folio.'_'.$fecha.'_empacado.xml';
		}		
		
		if ( $desa==1 ) {
			$RUTReceptor=param( 'rut_receptor', 'valor' );
		}	
		$RUTReceptor='60803000-K';
			
		//====================================================================
		//               PREPARA DTE PARA EL ENVIO
		//====================================================================
		$firmado = new DOMDocument();
		$xml = new DomDocument( '1.0', 'ISO-8859-1');

		$root = $xml->createElement('EnvioDTE');
		$atributo=$xml->createAttribute('xmlns');
		$atributo->value = 'http://www.sii.cl/SiiDte';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xmlns:envio');
		$atributo->value = 'http://www.sii.cl/SiiDte';
		$resultado=$root->appendChild($atributo);
			
		$atributo=$xml->createAttribute('xmlns:dsig');
		$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
		$resultado=$root->appendChild($atributo);
			
		$atributo=$xml->createAttribute('xmlns:xsi');
		$atributo->value = 'http://www.w3.org/2001/XMLSchema-instance';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('xsi:schemaLocation');
		$atributo->value = 'http://www.sii.cl/SiiDte EnvioDTE_v10.xsd';
		$resultado=$root->appendChild($atributo);

		$atributo=$xml->createAttribute('version');
		$atributo->value = '1.0';
		$resultado=$root->appendChild($atributo);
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

					$nom=$xml->createElement('RutReceptor', $RUTReceptor);
					$resultado =$caratula->appendChild($nom);

					$apellido=$xml->createElement('FchResol',$FchResol);
					$resultado =$caratula->appendChild($apellido);

					$web_favorita=$xml->createElement('NroResol',$NumResol);
					$resultado=$caratula->appendChild($web_favorita);
					
					$timestamp = date( "Y-m-d" ).'T'.date( "H:i:s" );
					$web_favorita=$xml->createElement( 'TmstFirmaEnv', $timestamp );
					$resultado=$caratula->appendChild($web_favorita);
		
		$consulta = "SELECT DISTINCT tipodte, sum( contador ) AS total FROM sii_envio WHERE setdte=$numset GROUP BY tipodte";
		$res_envio = mysql_query($consulta);

		$contador=0;
		while ( $contador < mysql_num_rows($res_envio) ) {		
			
			$Tipo_de_DTE=mysql_result($res_envio,$contador,"tipodte");
			$total=mysql_result($res_envio,$contador,"total");
							
			$SubTotDTE=$xml->createElement('SubTotDTE');
			$resultado=$caratula->appendChild($SubTotDTE);
						
				$TpoDTE=$xml->createElement( 'TpoDTE', $Tipo_de_DTE );
				$resultado=$SubTotDTE->appendChild($TpoDTE);
						
				$NroDTE=$xml->createElement( 'NroDTE', $total );
				$resultado=$SubTotDTE->appendChild($NroDTE);
				
			$contador=$contador+1;
				
		}		

		$consulta = "SELECT * FROM sii_envio WHERE setdte=$numset ORDER BY tipodte ASC, folio ASC";
		$res_envio = mysql_query($consulta);
		$contador=0;
		while ( $contador < mysql_num_rows($res_envio) ) {		

			$ELDTE=$xml->createElement('ELDTE'.$contador);
			$resultado=$SetDTE->appendChild($ELDTE);
		
			$contador=$contador+1;
		}		
				
		//====================================================================
		//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
		//====================================================================
		$Signature=$xml->createElement('dsig:Signature');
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
		$xml->save( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio );			
		
		//====================================================================
		//                     SE LEEN TODOS LOS ARCHIVOS A ENVAR
		//====================================================================		
		$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio, "r+" );
		$formato_envio = fread( $fenvio, filesize('C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio) );
		fclose($fenvio);	
			
		$consulta = "SELECT * FROM sii_envio WHERE setdte=$numset ORDER BY id ASC";
		$res_envio = mysql_query($consulta);
		$contador=0;
		while ( $contador < mysql_num_rows($res_envio) ) {		
			
			$acambiar='<ELDTE'.$contador.'/>';
			$Tipo_de_DTE=mysql_result($res_envio,$contador,"tipodte");
			$folio=mysql_result($res_envio,$contador,"folio");
		
			if ( $Tipo_de_DTE==33 OR $Tipo_de_DTE==34 ) {
				$busca_dte = " SELECT * FROM facturas WHERE numfacturaimpresa=$folio AND tipodte=$Tipo_de_DTE ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$directorio_dte='C:\xampplite\htdocs\fm\xml_dte\dte\\';
			}
			if ( $Tipo_de_DTE==52 ) {
				$busca_dte = " SELECT * FROM guias WHERE numdocimpreso=$folio ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$directorio_dte='C:\xampplite\htdocs\fm\xml_dte\guias\\';
			}
			if ( $Tipo_de_DTE==61 ) {
				$busca_dte = " SELECT * FROM ncred WHERE numdocimpreso=$folio ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$directorio_dte='C:\xampplite\htdocs\fm\xml_dte\ncredito\\';
			}
			if ( $Tipo_de_DTE==56 ) {
				$busca_dte = " SELECT * FROM ndebito WHERE numdocimpreso=$folio ";
				$res_dte = mysql_query($busca_dte);
				$fecha = mysql_result($res_dte,0,"fecha");
				$directorio_dte='C:\xampplite\htdocs\fm\xml_dte\ndebito\\';
			}
			$nombre_dte  = 'DTE_'.$Tipo_de_DTE.'_'.$folio.'_'.$fecha.'_firmado.xml';
		
			//====================================================================
			//                            SE LEE DTE FIRMADO
			//====================================================================		
			if ( file_exists( $directorio_dte.$nombre_dte ) ) {
			
				$fenvio = fopen( $directorio_dte.$nombre_dte, "r+" );
				$formato_firmado = fread( $fenvio, filesize($directorio_dte.$nombre_dte) );
				fclose($fenvio);	
				$formato_firmado = str_replace( '<?xml version="1.0" encoding="ISO-8859-1"?>', '', $formato_firmado );
				
				//====================================================================
				//                            SE AGREGA
				//====================================================================		
				$formato_envio = str_replace( $acambiar, trim($formato_firmado), $formato_envio );
				$fenvio = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio, "w" );
				fwrite( $fenvio, $formato_envio );
				fclose($fenvio);		
			}	
			
			$contador=$contador+1;
				
		}			
			
		//====================================================================
		//         FIRMA DTE PARA ENVIO CON CERTIFICADO DIGITAL
		//====================================================================
		if ( file_exists( 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --node-xpath /envio:EnvioDTE/dsig:Signature --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --dtd-file C:\xampplite\xmlsec\bin\dteopc4.dtd --id-attr:ID SetDoc --output C:\xampplite\htdocs\fm\xml_dte\dte\\';
			$comando.= $nombre_doc_empacado;
			$comando.= ' C:\xampplite\htdocs\fm\xml_dte\dte\\';
			$comando.= $nombre_doc_envio;
			exec($comando);  
		}	
		
		//=================================================================
		//       SE ENVIA DTE A SII EN EL OTRO APACHE PUERTO 8080
		//=================================================================
		$servidor_envios=param( 'servidor_envios', 'valor' );
		?><script>
			miPopup = window.open( "http://<? echo $servidor_envios; ?>:8080/fm/servicio_web/cliente_sii_masivo.php?file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $Tipo_de_DTE; ?>&numero_factura=<? echo $folio; ?>&FechaEmision=<? echo $fecha; ?>", "miwin", "scrollbars=yes" );
		</script><?		 
	
	} else {
		
		?><script>
			alert( "No hay facturas procesadas para enviar ..." );
			window.close();
		</script><?		 
		
	}
	
?> 

