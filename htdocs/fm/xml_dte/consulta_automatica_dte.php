<?php

	include( "../conectar.php" ); 
	include ("../funciones/enviar_mail.php"); 	
	ini_set( 'soap.wsdl_cache_enabled', '0' ); 
	require_once('../../nusoap/lib/nusoap.php');
	include ("../funciones/trae_parametros.php");		
	
	//=======================================================
	//   Este script automatico se configura en las tareas
	//   programadas de Windows o en el crontab de linux.
	//   Este script actualiza el estado de aceptación de SII
	//   de las facturas en estado enviado (2).
	//
	//            RECUPERA FECHA DE EMISION
	//=======================================================

	//==========================================
	//  DEFINE AMBIENTE DE TRABAJO
	//==========================================
	$desa=param( 'AMBIENTE', 'valor' );

	$servidor_desa=param( 'servidor_desa', 'valor' );
	$servidor_prod=param( 'servidor_prod', 'valor' );
	
	$contador=0;
	$consulta_fac = " Select * from facturas ";
	$consulta_fac.= " where (estado=2 or estado=1) and borrado=0 and ( tipodte=33 or tipodte=34 ) ";
	$consulta_fac.= " and trim(trackid)<>'' and trim(tipodte)<>'' ";
	$consulta_fac.= " Order by codfactura DESC ";
	$resultado_fac = mysql_query($consulta_fac);	
	$registros=mysql_num_rows($resultado_fac);
	while ( $contador < $registros ) {

		$FechaEmision=mysql_result($resultado_fac,$contador,"fecha");		
		$codigo_factura=mysql_result($resultado_fac,$contador,"codfactura");		
		$FechaEm = substr($FechaEmision, 8, 2)."-".substr($FechaEmision, 5, 2)."-".substr($FechaEmision, 0, 4); 
		$FechaEm2 = substr($FechaEmision, 8, 2).substr($FechaEmision, 5, 2).substr($FechaEmision, 0, 4); 
		
		$numero_factura=mysql_result($resultado_fac,$contador,"numfacturaimpresa");		
		$tipodte=mysql_result($resultado_fac,$contador,"tipodte");		
		$trackid=mysql_result($resultado_fac,$contador,"trackid");		
		$totalfactura=mysql_result($resultado_fac,$contador,"totalfactura");		
		$codcliente=mysql_result($resultado_fac,$contador,"codcliente");		
		
		if ( $tipoDte=33 ) { $dir_file = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'; }
		if ( $tipoDte=34 ) { $dir_file = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'; }
		if ( $tipodte<>34 ) {
			$totalfactura = number_format($totalfactura * ( 119 / 100 ),0,",","");
		}
		$nombre_doc = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision;
		$nombre_doc_empacado = $dir_file.$nombre_doc.'_empacado.xml';

		if ( file_exists( $nombre_doc_empacado ) ) {
		
			//======================================================
			//    SE BUSCA NOMBRE Y MAIL DEL CLIENTE
			//======================================================
			$email_cliente='';
			$busca_cli = " SELECT * FROM clientes WHERE codcliente=$codcliente ";
			$rs_busca_cli=mysql_query($busca_cli);	
			if ( mysql_num_rows($rs_busca_cli) > 0 ) {	
				$email_cliente=mysql_result($rs_busca_cli,0,"email");		
				$rut_cliente=mysql_result($rs_busca_cli,0,"nif");		
				$rut_cliente=str_replace( '.', '', $rut_cliente );
			}
			$mail_intercambio='';
			$busqueda_param = " SELECT * FROM sii_empresas WHERE rut='$rut_cliente' ";
			$rs_comprobar=mysql_query($busqueda_param);	
			if ( mysql_num_rows($rs_comprobar) > 0 ) {						
				$nombre=mysql_result($rs_comprobar,0,"RAZON_SOCIAL");			
				$mail_intercambio=mysql_result($rs_comprobar,0,"MAIL_INTERCAMBIO");			
			}		
			//======================================================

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
			//                            FIN 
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
			$xml = simplexml_load_string($formato_envio_timbrado);
			$token=$xml->RESP_BODY->TOKEN;
				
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
			$RUTdelEmisor=param( 'RUT', 'valor' );
			$DVRUTdelEmisor=param( 'DVRUT', 'valor' );
			$result = $client2->call( 'getEstDteAv',
					array(	'RutCompania' => $RUTdelEmisor,
							'DvCompania' => $DVRUTdelEmisor,
							'RutReceptor' => '60803000',
							'DvReceptor' => 'K',
							'TipoDte' => "$tipodte",
							'FolioDte' => "$numero_factura",
							'FechaEmisionDte' => "$FechaEm",
							'MontoDte' => "$totalfactura",
							'FirmaDte' => "$FirmaDte",
							'Token' => "$token" ) );
								
			/*
				
			$client2 = new nusoap_client('https://maullin.sii.cl/DTEWS/QueryEstDte.jws?WSDL', false);
			$result = $client2->call( 'getEstDte', 
					array(	'RutConsultante' => '9123910',
							'DvConsultante' => '8',
							'RutCompania' => '76175824',
							'DvCompania' => '1',
							'RutReceptor' => '60803000',
							'DvReceptor' => 'K',
							'TipoDte' => "$tipodte",
							'FolioDte' => "$numero_factura",
							'FechaEmisionDte' => "$FechaEm",
							'MontoDte' => "$totalfactura",
							'Token' => "$token" ) );
			*/
				
			//====================================================================
			//      Informa el estado del envio del DTE
			//====================================================================
			file_put_contents( $dir_file.$nombre_doc.'_estado_dte.xml', $result );
				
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
			file_put_contents( $dir_file.$nombre_doc.'_estado_envio_dte.xml', $result );
			
			//====================================================================
			//                     SE LEE ESTADO DEL PROCESO
			//====================================================================		
			//$fenvio = fopen( $dir_file.$nombre_doc.'_estado_envio_dte.xml', "r+" );
			//$formato_ted = fread( $fenvio, filesize($dir_file.$nombre_doc.'_estado_envio_dte.xml') );
			//fclose($fenvio);	

			$Reparos=0; $Rechazados=0;
			$result_sin = str_replace( 'SII:', '', $result );
			$xml2 = simplexml_load_string($result_sin);
			$Informados=$xml2->RESP_BODY->INFORMADOS;
			$Aceptados=$xml2->RESP_BODY->ACEPTADOS;
			$Rechazados=$xml2->RESP_BODY->RECHAZADOS;
			$Reparos=$xml2->RESP_BODY->REPAROS;
			
			if ( $desa==1 ) {								
				$mail_intercambio='oscarpizarrocruz@gmail.com';
			}	
			echo "<BR>"
			. "mail_intercambio ".$mail_intercambio . "<BR>" 
			. "nombre_doc_empacado ".$nombre_doc_empacado . "<BR>" 
			. "tipodte ".$tipodte . "<BR>" 
			. "numero_factura ".$numero_factura   . "<BR>" 
			. "FechaEm ".$FechaEm . "<BR>" 
			. "totalfactura ".$totalfactura . "<BR>" 
			. "token ".$token . "<BR>" 
			. "Informados " . $Informados . "<BR>" 
			. "Aceptados  " . $Aceptados . "<BR>"
			. "Rechazados " . $Rechazados . "<BR>"
			. "Reparos    " . $Reparos . "<BR>";
				
			$estado_fact=0;
			if ( $Aceptados>0 and $Reparos==0 and $Rechazados==0 ) { $estado_fact=1; }
			if ( $Reparos==1 ) { $estado_fact=4; }
			if ( $Rechazados==1 ) {	$estado_fact=3; }
				
			if ( $estado_fact<>0 ) {	
				//=============================================================
				//              ACTUALIZA ESTADO EN LA FACTURA
				//=============================================================
				$update_fac = "UPDATE facturas SET estado=$estado_fact where codfactura=$codigo_factura ";
				$resultado_update_fac = mysql_query($update_fac);

				//=======================================================
				//                ACTUALIZA LIBRODIARIO
				//=======================================================
				$sel_act="UPDATE librodiario SET enviada=$estado_fact WHERE coddocumento=$codigo_factura ";
				$rs_act=mysql_query($sel_act);
				
				echo "Update factura    " . "<BR>";
					
				//=============================================================
				//   SI LA FACTURA ESTA APROBADA SE ENVIA CORREO AL CLIENTE
				//=============================================================
				if ( $estado_fact==1 ) {	
				
					if ( $mail_intercambio<>'' ) {	
					
						$copia_correo=param( 'copia_correo', 'valor' );
						$host_correo=param( 'host_correo', 'valor' );
						$user_correo=param( 'user_correo', 'valor' );
						$pass_correo=param( 'pass_correo', 'valor' );
						$correo_desde_correo=param( 'correo_desde_correo', 'valor' );
						$nombre_desde_correo=param( 'nombre_desde_correo', 'valor' );
					
						$texto_mail = "<BR>";
						$texto_mail.= "AT. Señor(es) ".strtoupper($nombre).',';
						$texto_mail.= "<BR><BR>Adjunto enviamos factura número $numero_factura para su gestión.";
						$texto_mail.= "<BR><BR>Favor acusar recibo conforme del documento...";
						$texto_mail.= '<BR><BR>';
						$texto_mail.= 'Saludos cordiales,';
						$texto_mail.= '<BR>';
						$texto_mail.= '<BR>';
						$texto_mail.= 'Oscar Pizarro Cruz';
						$texto_mail.= '<BR>oscar.pizarro@facturemas.com';
						$texto_mail.= '<BR>Fono +56 9 9906 8908';
						$texto_mail.= '<BR>www.facturemas.com';
						$texto_mail.= '<BR><BR><BR><BR><BR>';
								
						//$copia_correo='oscar.pizarro@facturemas.com';
						if ( $email_cliente<>'' ) {
							$copia_correo=$copia_correo.';'.$email_cliente;
						}
						$salida=false;
						if ( file_exists( $nombre_doc_empacado ) ) {
								
							$salida=envia_mail( $host_correo, $user_correo, $pass_correo, $correo_desde_correo, $nombre_desde_correo, $mail_intercambio, 'Envio factura '.$numero_factura, $texto_mail, $nombre_doc_empacado, $copia_correo );
							//envia_mail(              $host,    $usermail,    $userpass,               $desde,         $nombredesde,          $destino,                          $asunto,      $texto,             $adjunto, $copia        );
							echo "Envio Mail    " . "<BR>";
						} else {
							echo "No exixte XML  ". $nombre_doc_empacado . "<BR>";
						}
						
						if ( $salida==true ) {
							//====================================================================
							// Si el correo se envio corectamente se actuaiza estado en factura
							//====================================================================
							$update_fac = "UPDATE facturas SET estado=7 where codfactura=$codigo_factura ";
							$resultado_update_fac = mysql_query($update_fac);				
							echo "Update envio mail " . "<BR>";
						}	
					} else {
						echo "Sin mail definido para el envio..." . "<BR>";
					}	
				} else {
					echo "DTE no aceptado ..." . "<BR>";
				}
			}
		} else {
			echo "No esta generado el XML..." . $nombre_doc_empacado . "<BR>";
		}	
		$contador=$contador+1;	
	}
	
?>

