<?php

	include( "../conectar.php" ); 
	ini_set( 'soap.wsdl_cache_enabled', '0' ); 
	require_once('../../nusoap/lib/nusoap.php');
	include ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	//==========================================
	//  DEFINE AMBIENTE DE TRABAJO
	//==========================================
	$desa=param( 'AMBIENTE', 'valor' );

	$servidor_desa=param( 'servidor_desa', 'valor' );
	$servidor_prod=param( 'servidor_prod', 'valor' );	
	
	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from sii_envio_libro_guias where id=$registro ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	
	$FechaEmision = $lafila["fecha"];
	$FechaEm = substr($FechaEmision, 8, 2)."-".substr($FechaEmision, 5, 2)."-".substr($FechaEmision, 0, 4); 
	$FechaEm2 = substr($FechaEmision, 8, 2).substr($FechaEmision, 5, 2).substr($FechaEmision, 0, 4); 
	
	$numero_factura = $lafila["numfacturaimpresa"];
	$tipodte = $lafila["tipodte"];
	$trackid = $lafila["trackid"];
	$nombre = $lafila["nombre"];
	$estado = $lafila["estado"];
	
	if ( $estado<>7 ) {
		
		$nombre_doc=$nombre;
		if ( $tipoDte=99 ) { $dir_file = 'C:\xampplite\htdocs\fm\xml_dte\libros\\'; }
		$nombre_doc_empacado = $nombre.'_firmado.xml';
		
		$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
		$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
		if ( $desa==1 ) {
			$client = new nusoap_client( $dir_servidor_desa, false);
		} else {
			$client = new nusoap_client( $dir_servidor_prod, false);
		}	
		$result = $client->call( 'getSeed' );
		file_put_contents( $dir_file.'Consulta_'.$nombre_doc.'_semilla.xml', $result );
		
		//====================================================================
		//                            INICIO XML SEMILLA
		//====================================================================
		$xml = new DomDocument('1.0', 'ISO-8859-1');
		$getToken=$xml->createElement('getToken');
		$resultado=$xml->appendChild($getToken);					
								
			$item=$xml->createElement('item');
			$resultado=$getToken->appendChild($item);

				$firmado = new DOMDocument();
				$firmado->load( $dir_file.'Consulta_'.$nombre_doc.'_semilla.xml' );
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
		//                            FIN 
		//====================================================================
		$xml->formatOutput = true;
		$strings_xml = $xml->saveXML();
		$xml->save( $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma.xml' );
		
		$fenvio = fopen( $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma.xml', "r+" );
		$formato_semilla = fread( $fenvio, filesize($dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma.xml') );
		fclose($fenvio);	
		$formato_semilla = str_replace( 'SEMILLA', 'Semilla', $formato_semilla );
		$fenvio = fopen( $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma.xml', "w" );
		fwrite( $fenvio, $formato_semilla );
		fclose($fenvio);	
			
		//====================================================================
		//        SE FIRMA SEMILLA CON CERTIFICADO DIGITAL
		//====================================================================
		$nombre_doc_timbrado = $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma.xml';
		$nombre_doc_firmado  = $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma_certificado.xml';
		if ( file_exists( $nombre_doc_timbrado ) ) {
			$nombre_cert=param( 'certificado', 'valor' );
			$nombre_cert_clave=param( 'certificadolla', 'valor' );
			$comando = 'C:\xampplite\xmlsec\bin\xmlsec --sign --pkcs12 C:\xampplite\xmlsec\bin\\'.$nombre_cert.' --pwd '.$nombre_cert_clave.' --output ';
			$comando.= $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma_certificado.xml ';
			$comando.= $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma.xml ';
			exec($comando); 
		} else { 
			echo "No existe: ".$nombre_doc_timbrado; 
		}
		
		//====================================================================
		//                     SE GENERA TOKEN
		//====================================================================		
		$fenvio = fopen( $dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma_certificado.xml', "r+" );
		$formato_ted = fread( $fenvio, filesize($dir_file.'Consulta_'.$nombre_doc.'_Semilla_firma_certificado.xml') );
		fclose($fenvio);	
		
		$dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
		$dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
		if ( $desa==1 ) {
			$client2 = new nusoap_client( $dir_servidor_desa, false);
		} else {
			$client2 = new nusoap_client( $dir_servidor_prod, false);
		}			
		$result = $client2->call( 'getToken', array('pszXml' => $formato_ted) );
		file_put_contents( $dir_file.'Consulta_'.$nombre_doc.'_token.xml', $result );
		
		//====================================================================
		//                     SE LEE TOKEN
		//====================================================================		
		$fenvio = fopen( $dir_file.'Consulta_'.$nombre_doc.'_token.xml', "r+" );
		$formato_ted = fread( $fenvio, filesize($dir_file.'Consulta_'.$nombre_doc.'_token.xml') );
		fclose($fenvio);	
		$formato_envio_timbrado = str_replace( 'SII:', '', $formato_ted );
		$xml = simplexml_load_string($formato_envio_timbrado);
		$token=$xml->RESP_BODY->TOKEN;

		$RUTdelEmisor=param( 'RUT', 'valor' );
		$DVRUTdelEmisor=param( 'DVRUT', 'valor' );		
		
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
				array(	'RutCompania' => $RUTdelEmisor,
						'DvCompania' => $DVRUTdelEmisor,
						'TrackId' => "$trackid",
						'Token' => "$token" ) );
		file_put_contents( $dir_file.'Consulta_'.$nombre_doc.'_estado_envio_dte.xml', $result );
		
		//====================================================================
		//                     SE LEE ESTADO DEL PROCESO
		//====================================================================		
		//$fenvio = fopen( $dir_file.$nombre_doc.'_estado_envio_dte.xml', "r+" );
		//$formato_ted = fread( $fenvio, filesize($dir_file.$nombre_doc.'_estado_envio_dte.xml') );
		//fclose($fenvio);	

		$result_sin = str_replace( 'SII:', '', $result );
		$xml2 = simplexml_load_string($result_sin);
		$ESTADO=$xml2->RESP_HDR->ESTADO;
		$GLOSA=$xml2->RESP_HDR->GLOSA;
		$NUM_ATENCION=$xml2->RESP_HDR->NUM_ATENCION;
		
		echo "<BR>"
		. "<BR>"  
		. "<BR> Estado       :" . $ESTADO 
		. "<BR> GLOSA        :" . $GLOSA 
		. "<BR> NUM_ATENCION :" . $NUM_ATENCION 
		. "<BR> Token        :" . $token; 
		
		// Factura aceptada
		if ( $ESTADO=='LOK' ) { 
			$nom_imagen = "sem_ok.png";  
		}
		
		// Factura enviada
		if ( $ESTADO==2 ) { $nom_imagen = "sem_pro.png"; }		// Coneparos del SII
		// Factura rechazada
		if ( $ESTADO=='LNC' ) { $nom_imagen = "sem_err.png"; }		// Rechazada por SII
		// Factura aceptada con reparos
		if ( $ESTADO==4 ) { $nom_imagen = "error2.png";  }		// Anulada
		
		$estado_fact=0;
		if ( $ESTADO=='LOK' ) { ?>
			<script>
				opener.document.getElementById("<? echo $idtabla.$registro.'1' ?>").src="../img/sem_ok.png";
			</script> <?
			$estado_fact=1;	
		}
		if ( $ESTADO==2 ) {	?>
			<script>
				opener.document.getElementById("<? echo $idtabla.$registro.'1' ?>").src="../img/error2.png";
			</script> <?	
			$estado_fact=4;	
		}
		if ( $ESTADO=='LNC' or $ESTADO=='LRC' or $ESTADO=='LRS' or $ESTADO=='LRH' ) {	?>
			<script>
				opener.document.getElementById("<? echo $idtabla.$registro.'1' ?>").src="../img/sem_err.png";
			</script> <?	
			$estado_fact=3;	
		}
		if ( $estado_fact<>0 ) {	
			//=============================================================
			//              ACTUALIZA ESTADO EN LA FACTURA
			//=============================================================
			$consulta_fac = "UPDATE sii_envio_libro_guias SET estado=$estado_fact where id=$registro ";
			$resultado_fac = mysql_query($consulta_fac);
		}
		
	} else { ?>
		<script>
			alert( "Este libro de guias ya fue enviado al SII ... " );
			window.close();
		</script> <?	
	}
	
?>

