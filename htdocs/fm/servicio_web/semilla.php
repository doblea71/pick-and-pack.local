<?php

    function ObtieneSemilla( $tipodte ) {

        header('Content-type: text/html; charset=utf-8');
        date_default_timezone_set('America/Santiago');
        include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	

        $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
        if ($mysqli->connect_error) {
            die( "Error de conexión: " . $mysqli->connect_error );
        }

        session_start();
        $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
        $locempresa = $_SESSION['datos_sesion']['loc_emp'];	

        $ambiente = paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');
        $servidor_desa = paramx( "$rutempresa", $locempresa, 'servidor_desa', 'valor');
        $servidor_prod = paramx( "$rutempresa", $locempresa, 'servidor_prod', 'valor');

        //====================================================================
        //              BUSCA REGISTROS QUE ESTEN VIGENTES
        //====================================================================
        $sqlsemilla = " 
            SELECT 
                id, 
                rut_emi, 
                tipodte, 
                semilla, 
                semilla_firmada, 
                fecha_generacion, 
                fecha_expiracion,
                TIMESTAMPDIFF(MINUTE, NOW(), fecha_expiracion) AS minutos_restantes,
                TIMESTAMPDIFF(HOUR, NOW(), fecha_expiracion) AS horas_restantes 
            FROM 
                semillas 
            WHERE 
                tipodte = $tipodte AND 
                rut_emi = '$rutempresa' AND
                ambiente = $ambiente AND
                fecha_expiracion > NOW()
        ";

        $ressemilla = $mysqli->query($sqlsemilla);
        if ( $ressemilla->num_rows > 0 ) {
            $semillas = $ressemilla->fetch_assoc();
            $semilla_firmada=$semillas['semilla_firmada'];	
            return($semilla_firmada);
        }    

        //====================================================================
        //                     SE SOLICITA SEMILLA AL SII
        //====================================================================
        if ( $tipodte==39 ) {
            $dir_servidor_desa='https://apicert.sii.cl/recursos/v1/boleta.electronica.semilla';
            $dir_servidor_prod='https://api.sii.cl/recursos/v1/boleta.electronica.semilla';
            if ( $ambiente==1 ) {
                $servidor = $dir_servidor_desa;
            } else {
                $servidor = $dir_servidor_prod;
            }
            $ch = curl_init($servidor);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept:application/xml') );
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result=curl_exec($ch);
            curl_close ($ch);	
            $directorio  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39/"; 
        } else {
            $dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
            $dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/CrSeed.jws?WSDL';
            if ( $ambiente==1 ) {
                $servidor = $dir_servidor_desa;
            } else {
                $servidor = $dir_servidor_prod;
            }

            $client = new SoapClient( $servidor, array("trace" => 1, "exception" => 0) );
            $result = $client->getSeed();
            $directorio  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/33/"; 
        }   

        $fecha = date("Y-m-d");
        $nombre_doc = $tipodte.'_'.$fecha;
        file_put_contents( $directorio.$nombre_doc.'_semilla.xml', $result );	

        $resulsemilla = validarRespuestaSemillaSII($result);
        if ( $resulsemilla['valido'] ) {
          
            $xml = new DomDocument('1.0', 'ISO-8859-1');
            $getToken=$xml->createElement('getToken');
            $resultado=$xml->appendChild($getToken);					
                                        
                $item=$xml->createElement('item');
                $resultado=$getToken->appendChild($item);
    
                    $firmado = new DOMDocument();
                    $firmado->load( $directorio.$nombre_doc.'_semilla.xml' );
                    $temporal = $firmado->getElementsByTagName("SEMILLA")->item(0);
                    $agregar = $xml->importNode($temporal, true);
                    $resultado=$item->appendChild($agregar);					
                                            
            $xml->formatOutput = true;
            $strings_xml = $xml->saveXML();
            $xml->save( $directorio.$nombre_doc.'_Semilla_firma.xml' );
                
            $fenvio = fopen( $directorio.$nombre_doc.'_Semilla_firma.xml', "r+" );
            $formato_semilla = fread( $fenvio, filesize($directorio.$nombre_doc.'_Semilla_firma.xml') );
            fclose($fenvio);	
            $formato_semilla = str_replace( 'SEMILLA', 'Semilla', $formato_semilla );
            $fenvio = fopen( $directorio.$nombre_doc.'_Semilla_firma.xml', "w" );
            fwrite( $fenvio, $formato_semilla );
            fclose($fenvio);	
                
            //====================================================================
            //              SE FIRMA SEMILLA CON CERTIFICADO DIGITAL
            //====================================================================
            include 'xmlsignature.php';	
                
            $fenvio = fopen( $directorio.$nombre_doc.'_Semilla_firma.xml', "r+" );
            $formato_semilla = fread( $fenvio, filesize($directorio.$nombre_doc.'_Semilla_firma.xml') );
            fclose($fenvio);	
                
            $directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
    
            $nombre_cert = $directorio_pfx.paramx( "$rutempresa", $locempresa, 'certificado', 'valor');
            $nombre_cert_clave = paramx( "$rutempresa", $locempresa,'certificadolla', 'valor');
                
            $doc = new DOMDocument();
            $doc->formatOutput = FALSE; 
            $doc->preserveWhiteSpace = TRUE;
            $doc->loadXML($formato_semilla);
    
            $objDSig = new XMLSecurityDSig(FALSE);
            $objDSig->setCanonicalMethod(XMLSecurityDSig::C14N);
            $options['prefix'] = '';
            $options['prefix_ns'] = '';
            $options['force_uri'] = TRUE;
            $options['id_name'] = 'ID';
            $objDSig->addReference($doc, XMLSecurityDSig::SHA1, array('http://www.w3.org/2000/09/xmldsig#enveloped-signature'), $options);
            $objKey = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, array('type'=>'private'));
            $pfx = file_get_contents( $nombre_cert );
            openssl_pkcs12_read($pfx, $key, $nombre_cert_clave );
    
            $objKey->loadKey($key["pkey"]);
            $objDSig->add509Cert($key["cert"]);
            $objDSig->sign($objKey, $doc->documentElement);
            $doc->save( $directorio.$nombre_doc.'_Semilla_firma_certificado.xml' );
    
            $semilla_hand = fopen( $directorio.$nombre_doc.'_Semilla_firma_certificado.xml', "r+" );
            $semilla_firmada = fread( $semilla_hand, filesize($directorio.$nombre_doc.'_Semilla_firma_certificado.xml') );
            fclose($semilla_hand);	
    
            // Obtener la fecha y hora actual
            $fecha_actual = date('Y-m-d H:i:s'); // Formato: Año-Mes-Día Hora:Minuto:Segundo
    
            // Calcular la fecha de expiración (72 horas después)
            $fecha_expiracion_semilla = date('Y-m-d H:i:s', strtotime('+48 hours'));
    
            $sql = "INSERT INTO semillas
                (   
                    tipodte, 
                    rut_emi, 
                    semilla, 
                    semilla_firmada,
                    fecha_generacion,
                    fecha_expiracion,
                    ambiente
                ) 
                VALUES ( ?, ?, ?, ?, ?, ?, ? )
            ";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('isssssi', $tipodte, $rutempresa, $result, $semilla_firmada, $fecha_actual, $fecha_expiracion_semilla, $ambiente );
            $stmt->execute();
    
            return($semilla_firmada);

        } else {
            
            echo "❌ Error: " . $resulsemilla['error'];
            return(-1);

        }
    }

    function validarRespuestaSemillaSII($xmlString) {
        // Cargar XML
        $xml = new DOMDocument();
        if (!$xml->loadXML($xmlString)) {
            return ['valido' => false, 'error' => 'XML mal formado'];
        }
    
        // Configurar XPath (clave: ignorar namespaces para evitar problemas)
        $xpath = new DOMXPath($xml);
    
        // Opción 1: Búsqueda SIN namespaces (robusta)
        $estado = $xpath->evaluate('string(//*[local-name()="RESP_HDR"]/*[local-name()="ESTADO"])');
        $semilla = $xpath->evaluate('string(//*[local-name()="RESP_BODY"]/*[local-name()="SEMILLA"])');
    
        // Opción 2: Búsqueda CON namespaces (si prefieres usarlos)
        // $xpath->registerNamespace('SII', 'http://www.sii.cl/XMLSchema');
        // $estado = $xpath->evaluate('string(/SII:RESPUESTA/SII:RESP_HDR/SII:ESTADO)');
        // $semilla = $xpath->evaluate('string(/SII:RESPUESTA/SII:RESP_BODY/SII:SEMILLA)');
    
        // Validar estado
        if ($estado === '') {
            return ['valido' => false, 'error' => 'No se encontró el nodo ESTADO en RESP_HDR'];
        }
    
        if ($estado !== '00') {
            $glosa = $xpath->evaluate('string(//*[local-name()="RESP_HDR"]/*[local-name()="GLOSA"])') ?: 'Sin mensaje';
            return ['valido' => false, 'error' => "Error SII (Estado $estado): $glosa"];
        }
    
        // Validar semilla
        if (!preg_match('/^\d{9,12}$/', $semilla)) {
            return ['valido' => false, 'error' => "Semilla inválida: $semilla"];
        }
    
        return ['valido' => true, 'semilla' => $semilla];
    }

?>
