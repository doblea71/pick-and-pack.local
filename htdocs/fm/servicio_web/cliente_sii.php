<?php

	ini_set( 'soap.wsdl_cache_enabled', '0' ); 
	require_once('../nusoap/lib/nusoap.php');
	require_once('EdreamsHelperUploadSII.php');	

	function param( $nombre_paramero, $campo ) {	
	
/*
		$Usuario="root";  
		$Password="mp5252";
		$Servidor="localhost"; 
		$BaseDeDatos="joomla";
	*/	
		
		$Usuario="xianzhuc_root";  
		$Password="xianzhu2018";
		$Servidor="localhost"; 
		$BaseDeDatos="xianzhuc_joomla";		
		
		$conexion=mysql_connect($Servidor,$Usuario,$Password) or die("Error: El servidor no puede conectar con la base de datos");
		$descriptor=mysql_select_db($BaseDeDatos,$conexion);
	
		$query_param =" SELECT * FROM parametros_fm WHERE nombre='$nombre_paramero' ";
		$rs_query_pa=mysql_query($query_param);
		if ( mysql_num_rows($rs_query_pa) > 0 ) {
			$valor_parametro = mysql_result($rs_query_pa,0,$campo);
		} else {
			$valor_parametro = 'NOEXISTE';
		} 
		return $valor_parametro;	
	}	
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	
	$file_url2=$_GET["file_url"];
	$tipodte=$_GET["tipodte"];
	$numero_factura=$_GET["numero_factura"];
	$FechaEmision=$_GET["FechaEmision"];
	$totalfactura=$_GET["totalfactura"];
	
	//==========================================
	//  DEFINE AMBIENTE DE TRABAJO
	//==========================================
	$desa=param( 'AMBIENTE', 'valor' );		

	$servidor_desa=param( 'servidor_desa', 'valor' );
	$servidor_prod=param( 'servidor_prod', 'valor' );
	
	$dir_doc=$_SERVER['DOCUMENT_ROOT'];		
	//$dir_doc='c:/xampplite/htdocs';		
	
	$nombre_doc = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision;
	if ( $tipodte==33 ) { $dir_file = $dir_doc.'/fm/xml_dte/dte/'; }
	if ( $tipodte==34 ) { $dir_file = $dir_doc.'/fm/xml_dte/dte/'; }
	if ( $tipodte==39 OR $tipodte==41 OR $tipodte==610 ) { 
		$dir_file = $dir_doc.'/fm/xml_dte/boletas/'; 
		$nombre_doc = substr($file_url2,0,strlen($file_url2)-4);
	}	
	if ( $tipodte==96 ) { 
		$dir_file = $dir_doc.'/fm/xml_dte/libros/'; 
		$nombre_doc = 'Envio_Libro_Boletas_'.$tipodte.'_'.$FechaEmision;
	}	
	if ( $tipodte==52 ) { $dir_file = $dir_doc.'/fm/xml_dte/guias/'; }
	if ( $tipodte==61 ) { $dir_file = $dir_doc.'/fm/xml_dte/ncredito/'; }
	if ( $tipodte==56 ) { $dir_file = $dir_doc.'/fm/xml_dte/ndebito/'; }
	if ( $tipodte==97 ) { 
		$dir_file = $dir_doc.'/fm/xml_dte/libros/'; 
		$nombre_doc = 'Envio_Libro_Compras_'.$tipodte.'_'.$FechaEmision;
	}
	if ( $tipodte==99 ) { 
		$dir_file = $dir_doc.'/fm/xml_dte/libros/'; 
		$nombre_doc = 'Envio_Libro_Ventas_'.$tipodte.'_'.$FechaEmision;
	}
	if ( $tipodte==98 ) { 
		$dir_file = $dir_doc.'/fm/xml_dte/libros/'; 
		$nombre_doc = 'Envio_Libro_Guias_'.$tipodte.'_'.$FechaEmision;
	}
	
	//====================================================================
	//                     SE SOLICITA SEMILLA AL SII
	//====================================================================
	$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
	$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
	if ( $desa==1 ) {
		$client = new nusoap_client( $dir_servidor_desa, false);
	} else {
		$client = new nusoap_client( $dir_servidor_prod, false);
	}
	$result = $client->call( 'getSeed' );
	
	echo $dir_file.$nombre_doc;
	echo "<BR>";
	echo $result;
	echo "<BR>";
	
//	$result = simplexml_load_string($result);
	
	file_put_contents( $dir_file.$nombre_doc.'_semilla.xml', $result );
	
	$tamano_semilla=filesize($dir_file.$nombre_doc.'_semilla.xml');
	if ( $tamano_semilla>0 ) {
	
		//====================================================================
		//                            INICIO XML SEMILLA
		//====================================================================
		$xml = new DomDocument('1.0', 'ISO-8859-1');
		$getToken=$xml->createElement('getToken');
		$resultado=$xml->appendChild($getToken);					
								
			$item=$xml->createElement('item');
			$resultado=$getToken->appendChild($item);

				$firmado = new DOMDocument();
				$firmado->load( $dir_file.$nombre_doc.'_semilla.xml' );
				$temporal = $firmado->getElementsByTagName("SEMILLA")->item(0);
				$agregar = $xml->importNode($temporal, true);
				$resultado=$item->appendChild($agregar);					

			//====================================================================
			//   SE AGREGA ESTRUCTURA PARA LA FIRMA CON CERTIFICADO DIGITAL
			//====================================================================
			$Signature=$xml->createElement('Signature');
			$atributo=$xml->createAttribute('xmlns');
			$atributo->value = 'http://www.w3.org/2000/09/xmldsig#';
			$resultado=$Signature->appendChild($atributo);	
			$resultado=$getToken->appendChild($Signature);
								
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
					$atributo->value = '';
					$resultado=$Reference->appendChild($atributo);	
					$resultado=$SignedInfo->appendChild($Reference);

						$Transforms=$xml->createElement('Transforms');
						$resultado=$Reference->appendChild($Transforms);

							$Transform=$xml->createElement('Transform');
							$atributo=$xml->createAttribute('Algorithm');
							$atributo->value = 'http://www.w3.org/2000/09/xmldsig#enveloped-signature';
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
		//                              FIN 
		//====================================================================
		$xml->formatOutput = true;
		$strings_xml = $xml->saveXML();
		$xml->save( $dir_file.$nombre_doc.'_Semilla_firma.xml' );
		
		$fenvio = fopen( $dir_file.$nombre_doc.'_Semilla_firma.xml', "r+" );
		$formato_semilla = fread( $fenvio, filesize($dir_file.$nombre_doc.'_Semilla_firma.xml') );
		fclose($fenvio);	
		$formato_semilla = str_replace( 'SEMILLA', 'Semilla', $formato_semilla );
		$fenvio = fopen( $dir_file.$nombre_doc.'_Semilla_firma.xml', "w" );
		fwrite( $fenvio, $formato_semilla );
		fclose($fenvio);	
			
		//====================================================================
		//              SE FIRMA SEMILLA CON CERTIFICADO DIGITAL
		//====================================================================
		$nombre_doc_timbrado = $dir_file.$nombre_doc.'_Semilla_firma.xml';
		$nombre_doc_firmado  = $dir_file.$nombre_doc.'_Semilla_firma_certificado.xml';
		
		if ( file_exists( $nombre_doc_timbrado ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --output ';
			$comando.= $dir_file.$nombre_doc.'_Semilla_firma_certificado.xml ';
			$comando.= $dir_file.$nombre_doc.'_Semilla_firma.xml ';
			echo "comando: ".$comando; 
			exec($comando); 
		} else { 
			echo "No existe: ".$nombre_doc_timbrado; 
		}

		//====================================================================
		//                          SE GENERA TOKEN
		//====================================================================		
		$fenvio = fopen( $dir_file.$nombre_doc.'_Semilla_firma_certificado.xml', "r+" );
		$formato_ted = fread( $fenvio, filesize($dir_file.$nombre_doc.'_Semilla_firma_certificado.xml') );
		fclose($fenvio);	
		
		$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
		$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
		if ( $desa==1 ) {
			$client3 = new nusoap_client( $dir_servidor_desa, false);
		} else {
			$client3 = new nusoap_client( $dir_servidor_prod, false);
		}	
		$result = $client3->call( 'getToken', array('pszXml' => $formato_ted) );
		file_put_contents( $dir_file.$nombre_doc.'_token.xml', $result );
		
	echo $dir_file.$nombre_doc;
	echo "<BR>";
	echo $result;
	echo "<BR>";		
		
		//====================================================================
		//                            SE LEE TOKEN
		//====================================================================		
		$fenvio = fopen( $dir_file.$nombre_doc.'_token.xml', "r+" );
		$formato_ted = fread( $fenvio, filesize($dir_file.$nombre_doc.'_token.xml') );
		fclose($fenvio);	
		$formato_envio_timbrado = str_replace( 'SII:', '', $formato_ted );
		$xml = simplexml_load_string($formato_envio_timbrado);
		$token=$xml->RESP_BODY->TOKEN;
		
		//====================================================================
		//                               ENVIO
		//====================================================================		
		$dir_url_desa='https://'.$servidor_desa.'.sii.cl/cgi_dte/UPL/DTEUpload';
		$dir_url_prod='https://'.$servidor_prod.'.sii.cl/cgi_dte/UPL/DTEUpload';

		if ( $desa==1 ) {
			$url2 = $dir_url_desa;
		} else {
			$url2 = $dir_url_prod;
		}	
		$rutSender2=param( 'RUTENVIA', 'valor' );
		$dvSender2=param( 'DVRUTENVIA', 'valor' );
		$rutCompany2=param( 'RUT', 'valor' );
		$dvCompany2=param( 'DVRUT', 'valor' );	
		
		$helper = new EdreamsHelperUploadSII( $url2, $file_url2, $token, $rutSender2, $dvSender2, $rutCompany2, $dvCompany2, $tipodte );
		$result = $helper->uploadFileSII();

		$pos = strpos( $result, 'Identificador' ); $parabuscar = substr( $result, $pos, 200 );
		$pos = strpos( $parabuscar, '>' ); $parabuscar2 = substr( $parabuscar, $pos, 200 );
		$pos = strpos( $parabuscar2, '<' ); $trackid = substr( $parabuscar2, 1, $pos-1 );
		
		$resultado=substr($trackid,0,3);
		if ( $resultado<>'TTP' ) {
/*		
			$Usuario="root";  
			$Password="mp5252";
			$Servidor="localhost"; 
			$BaseDeDatos="joomla";
	*/		
			$Usuario="xianzhuc_root";  
			$Password="xianzhu2018";
			$Servidor="localhost"; 
			$BaseDeDatos="xianzhuc_joomla";		
		
			$conexion=mysql_connect($Servidor,$Usuario,$Password) or die("Error: El servidor no puede conectar con la base de datos");
			$descriptor=mysql_select_db($BaseDeDatos,$conexion);
			
			if ( $tipodte==33 or $tipodte==34 ) { 
				$query_tmp = " UPDATE facturas SET trackid='$trackid', estado=2 WHERE numfacturaimpresa=$numero_factura ";
				$rs_tmp=mysql_query($query_tmp);		
				$query_libro =" UPDATE librodiario SET enviada=2 WHERE numdoc=$numero_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=9;
			}
			if ( $tipodte==52 ) { 
				$query_tmp = " UPDATE guias    SET trackid='$trackid', estado=2 WHERE numdocimpreso=$numero_factura ";
				$rs_tmp=mysql_query($query_tmp);		
				$query_libro =" UPDATE librodiario SET enviada=2 WHERE numdoc=$numero_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=6;
			}
			if ( $tipodte==61 ) { 
				$query_tmp = " UPDATE ncred    SET trackid='$trackid', estado=2 WHERE numdocimpreso=$numero_factura ";
				$rs_tmp=mysql_query($query_tmp);		
				$query_libro =" UPDATE librodiario SET enviada=2 WHERE numdoc=$numero_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=6;
			}
			if ( $tipodte==56 ) { 
				$query_tmp = " UPDATE ndebito  SET trackid='$trackid', estado=2 WHERE numdocimpreso=$numero_factura ";
				$rs_tmp=mysql_query($query_tmp);		
				$query_libro =" UPDATE librodiario SET enviada=2 WHERE numdoc=$numero_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=5;
			}
			if ( $tipodte==99 ) { 
				$query_libro = " UPDATE sii_envio_ventas  SET trackid='$trackid', estado=2 WHERE id=$codigo_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=3;
			}
			if ( $tipodte==98 ) { 
				$query_libro = " UPDATE sii_envio_libro_guias  SET trackid='$trackid', estado=2 WHERE id=$codigo_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=3;
			}
			if ( $tipodte==97 ) { 
				$query_libro = " UPDATE sii_envio_compras  SET trackid='$trackid', estado=2 WHERE id=$codigo_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=3;
			}
			if ( $tipodte==96 ) { 
				$query_libro = " UPDATE sii_envio_boletas  SET trackid='$trackid', estado=2 WHERE id=$codigo_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=3;
			}
			if ( $tipodte==39 OR $tipodte==41 OR $tipodte==610 ) { 
				$query_libro = " UPDATE sii_envio_folios SET trackid='$trackid', estado=2 WHERE id=$codigo_factura ";
				$rs_query=mysql_query($query_libro);
				$posicion_boton=3;
			}
		
		}
		
		//file_put_contents( 'salida_envio_dte.xml', $result."trackid:".$trackid."resultado".$resultado );
		print_r($result);
	
	} else {
		echo "<br>";
		echo "<br>";
		echo "<br>";
		echo "<br>";
		echo "NO HAY SEMILLA, SII NO ENTREGA SEMILLA PARA HACER EL ENVIO ...";
		echo "<br>";
		echo "<br>";
		echo "<br>";
		echo "FAVOR COMUNICARSE CON LA MESA DE AYUDA DEL SII ...";
	}
	
	
?>

