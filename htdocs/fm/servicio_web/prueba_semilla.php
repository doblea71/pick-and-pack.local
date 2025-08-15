<?php

	include ( "trae_parametro.php" );
	include ( "semilla.php" );
	include ( "token.php" );

	session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        header("Location: login.php");
        exit;
    }

    $semilla_fir = ObtieneSemilla( 33 );
    if ( $semilla_fir != '-1' ) {
        echo "SEMILLA FACTURA : ".$semilla_fir."<BR>";
        echo "<BR>";
        echo "<BR>";
        $tokenok = ObtieneToken( 33, $semilla_fir );
        if ( $tokenok != '-1' ) {
            echo "TOKEN FACTURA: ".$tokenok."<BR>";
            echo "<BR>";
            echo "<BR>";
        } else {
            echo ": ".$tokenok."<BR>";
        }	
    } else {
        echo ": ".$semilla_fir."<BR>";
    }	

    $semilla_fir = ObtieneSemilla( 39 );
    if ( $semilla_fir != '-1' ) {
        echo "SEMILLA BOLETA : ".$semilla_fir."<BR>";
        echo "<BR>";
        echo "<BR>";
        $tokenok = ObtieneToken( 39, $semilla_fir );
        if ( $tokenok != '-1' ) {
            echo "TOKEN BOLETA: ".$tokenok."<BR>";
            echo "<BR>";
            echo "<BR>";
        } else {
            echo ": ".$tokenok."<BR>";
        }	
    } else {
        echo ": ".$semilla_fir."<BR>";
    }	
    
    echo "<BR>";
    verificarEstadoSII();

    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 

    $NombreFirma = paramx( "$rutempresa", $locempresa, 'certificado', 'valor');
    $ContrasenaFirma = paramx( "$rutempresa", $locempresa,'certificadolla', 'valor');
    $certPath = $directorio_pfx.$NombreFirma;

    if (file_exists($certPath)) {
        try {
            // Lectura segura del certificado
            $certContent = file_get_contents($certPath);
            if ($certContent === false) {
                throw new Exception("No se pudo leer el archivo del certificado");
            }
    
            $certData = [];
            $password = paramx( "$rutempresa", $locempresa,'certificadolla', 'valor'); 
            
            // Validación del certificado
            if (!openssl_pkcs12_read($certContent, $certData, $password)) {
                throw new Exception("Error al leer el certificado PKCS12: " . openssl_error_string());
            }
    
            if (!isset($certData['cert'])) {
                throw new Exception("El certificado no contiene datos válidos");
            }
    
            // Parseo y fechas
            $certInfo = openssl_x509_parse($certData['cert']);
            if ($certInfo === false) {
                throw new Exception("Error al parsear el certificado: " . openssl_error_string());
            }
    
            // Validación de fechas
            $currentTime = time();
            
            $validFrom = (new DateTime())->setTimestamp($certInfo['validFrom_time_t'])->format('Y-m-d H:i:s');
            $validTo = (new DateTime())->setTimestamp($certInfo['validTo_time_t'])->format('Y-m-d');
            
            // Verificación de vigencia
            $isValid = ($currentTime >= $certInfo['validFrom_time_t']) && 
                       ($currentTime <= $certInfo['validTo_time_t']);
    
            // Resultados
            $certificateDetails = [
                'habilitado' => $validFrom,
                'vence' => $validTo,
                'valido' => $isValid,
                'emisor' => $certInfo['issuer']['O'] ?? 'Desconocido',
                'sujeto' => $certInfo['subject']['CN'] ?? 'Desconocido'
            ];
            
            echo "<BR>";
            echo "<BR>";
            echo "VALIDO DESDE : ".$validFrom."<BR>";
            echo "VALIDO HASTA : ".$validTo."<BR>";
            echo "ES VALIDO    : ".$isValid."<BR>";
            echo "EMITIDO POR  : ".$certInfo['issuer']['O']."<BR>";
            echo "A NOMBRE DE  : ".$certInfo['subject']['CN']."<BR>";
    
        } catch (Exception $e) {
            error_log("Error procesando certificado: " . $e->getMessage());
            $vence = "Error en certificado";
        }
    } else {
        $vence = "No hay certificado";
        error_log("Certificado no encontrado en: $certPath");
    }
   
    function verificarEstadoSII() {
        $status = file_get_contents("https://palena.sii.cl/cgi_UTT/estado_servicios.cgi");
        if (strpos($status, 'DTE') !== false && strpos($status, 'OPERATIVO') === false) {
            throw new Exception("Servicio DTE no operativo según SII");
        } else {
            echo "Servicio DTE Operativo...";
        }
    }

?>
