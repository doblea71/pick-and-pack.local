<?php

    function ObtieneToken( $tipodte, $semilla_firmada ) {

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

        $fecha = date("Y-m-d");
        $nombre_doc = $tipodte.'_'.$fecha;

        //====================================================================
        //     BUSCA REGISTROS QUE LES QUEDAN MAS DE 1 HORA DE VIGENCIA
        //====================================================================
        $parametro_horas=0;
        
        $sqltoken = " SELECT 
                id, rut_emi, tipodte, token, token_firmado,  
                fecha_generacion, fecha_expiracion,
                TIMESTAMPDIFF(HOUR, NOW(), fecha_expiracion) AS horas_restantes
            FROM tokens 
            WHERE
                tipodte = $tipodte AND 
                rut_emi = '$rutempresa' AND
                ambiente = $ambiente AND
                TIMESTAMPDIFF(HOUR, NOW(), fecha_expiracion) >= $parametro_horas
        ";
        
        $sqltoken = " 
            SELECT 
                id, 
                rut_emi, 
                tipodte, 
                token, 
                token_firmado, 
                fecha_generacion, 
                fecha_expiracion,
                TIMESTAMPDIFF(MINUTE, NOW(), fecha_expiracion) AS minutos_restantes,
                TIMESTAMPDIFF(HOUR, NOW(), fecha_expiracion) AS horas_restantes 
            FROM 
                tokens 
            WHERE 
                tipodte = $tipodte AND 
                rut_emi = '$rutempresa' AND
                ambiente = $ambiente AND
                fecha_expiracion > NOW()
        ";

        $restoken = $mysqli->query($sqltoken);
        if ( $restoken->num_rows > 0 ) {
            $tokens = $restoken->fetch_assoc();
            $token=$tokens['token'];	
            return($token);
        }   

	    //====================================================================
		//                          SE SOLICITA TOKEN
		//====================================================================		
        if ( $tipodte==39 ) {

            $directorio  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39/"; 

            $dir_servidor_desa='https://apicert.sii.cl/recursos/v1/boleta.electronica.token';
			$dir_servidor_prod='https://api.sii.cl/recursos/v1/boleta.electronica.token';
            if ( $ambiente==1 ) {
                $servidor = $dir_servidor_desa;
            } else {
                $servidor = $dir_servidor_prod;
            }
            $header = [
                'User-Agent: Mozilla/4.0 (compatible; PROG 1.0; LibreDTE)',
                'Referer: https://libredte.cl',
                'Content-type: application/xml'
                ];

            $ch = curl_init($servidor);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER,  $header);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $semilla_firmada);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);			
            
            curl_close ($ch);		
            file_put_contents( $directorio.$nombre_doc.'_token.xml', $result );

        } else {

            $directorio  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/33/"; 

            $dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
            $dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';
            if ( $ambiente==1 ) {
                $servidor = $dir_servidor_desa;
            } else {
                $servidor = $dir_servidor_prod;
            }	
               
            $client3 = new SoapClient( $servidor, array( "trace" => 1, "exception" => 0 ) );
            $result = $client3->__soapCall( 'getToken', array('pszXml' => $semilla_firmada) );
                
            file_put_contents( $directorio.$nombre_doc.'_token.xml', $result );

        }    

        $resultoken = validarRespuestaTokenSII($result);
        if ( $resultoken['valido'] ) {

            //====================================================================
            //                            SE RESCATA TOKEN
            //====================================================================		
            $fenvio = fopen( $directorio.$nombre_doc.'_token.xml', "r+" );
            $formato_ted = fread( $fenvio, filesize($directorio.$nombre_doc.'_token.xml') );
            fclose($fenvio);	
            $formato_envio_timbrado = str_replace( 'SII:', '', $formato_ted );
            $xml = simplexml_load_string($formato_envio_timbrado);
            $token=$xml->RESP_BODY->TOKEN;

            // Obtener la fecha y hora actual
            $fecha_actual = date('Y-m-d H:i:s'); // Formato: Año-Mes-Día Hora:Minuto:Segundo

            // Calcular la fecha de expiración (1 horas después)
            $fecha_expiracion_semilla = date('Y-m-d H:i:s', strtotime('+1 hours'));

            $sql = "INSERT INTO tokens
                (   
                    tipodte, 
                    rut_emi, 
                    token, 
                    fecha_generacion,
                    fecha_expiracion,
                    ambiente
                ) 
                VALUES ( ?, ?, ?, ?, ?, ? )
            ";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('issssi', $tipodte, $rutempresa, $token, $fecha_actual, $fecha_expiracion_semilla, $ambiente );
            $stmt->execute();

            return($token);
        
        } else {
        
            echo "❌ Error: " . $resultoken['error'];
            return(-1);        
        }    

    }

    function validarRespuestaTokenSII($xmlString) {
        $xml = new DOMDocument();
        if (!$xml->loadXML($xmlString)) {
            return ['valido' => false, 'error' => 'XML mal formado'];
        }
    
        $xpath = new DOMXPath($xml);
        
        // Buscar elementos ignorando namespaces (robusto)
        $estado = $xpath->evaluate('string(//*[local-name()="RESP_HDR"]/*[local-name()="ESTADO"])');
        $glosa = $xpath->evaluate('string(//*[local-name()="RESP_HDR"]/*[local-name()="GLOSA"])');
        $token = $xpath->evaluate('string(//*[local-name()="RESP_BODY"]/*[local-name()="TOKEN"])');
    
        // Validar estado
        if ($estado === '') {
            return ['valido' => false, 'error' => 'No se encontró el nodo ESTADO en RESP_HDR'];
        }
    
        if ($estado !== '00') {
            return ['valido' => false, 'error' => "Error SII (Estado $estado): " . ($glosa ?: 'Sin mensaje')];
        }
    
        // Validar token (ejemplo: alfanumérico de 8-20 caracteres)
        if (!preg_match('/^[a-zA-Z0-9]{8,20}$/', $token)) {
            return ['valido' => false, 'error' => "Formato de TOKEN inválido: $token"];
        }
    
        return [
            'valido' => true,
            'token' => $token,
            'glosa' => $glosa ?: 'Token válido'
        ];
    }

?>
