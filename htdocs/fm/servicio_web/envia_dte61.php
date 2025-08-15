<?php
    include ( "genera_ncredito.php" );
	include ( "trae_parametro.php" );
    include ( "semilla.php" );
	include ( "token.php" );

	header('Content-type: text/html; charset=utf-8');
	date_default_timezone_set('America/Santiago');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	
	
	$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
	if ($mysqli->connect_error) {
		die( "Error de conexión: " . $mysqli->connect_error );
	}

	$tipodte = 61; 	
	$folio = isset($_GET['id']) ? (int)$_GET['id'] : 0;

	genera_xml_ncredito( $folio );
	
	session_start();
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);

	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_61  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/61/"; 

	$sqlFactura = "
		Select * 
		from ncred_$rut_cli 
		where 
			numdocimpreso=$folio and 
            tipodte='$tipodte' and 
			borrado=0 
	";
    $resultFactura = $mysqli->query($sqlFactura);
	if ($resultFactura->num_rows == 0) {
		die("No se encontró la factura.");
	}
	$factura = $resultFactura->fetch_assoc();
	$codfactura=$factura['coddoc'];	
	$fecha=$factura['fecha'];	

	$nombre_doc = 'DTE_'.$tipodte.'_'.$folio.'_'.$fecha;
	$dir_file = $directorio_61; 

    $ambiente = paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');
    $servidor_desa = paramx( "$rutempresa", $locempresa, 'servidor_desa', 'valor');
    $servidor_prod = paramx( "$rutempresa", $locempresa, 'servidor_prod', 'valor');
	
	//====================================================================
	//                  SE OBTIENE SEMILLA Y TOKEN
	//====================================================================		
    $semilla_fir = ObtieneSemilla( 33 );
    $token = ObtieneToken( $tipodte, $semilla_fir );

  // file_put_contents ( 'log_crea_nc.txt', "semilla_fir : ".$semilla_fir."\n", FILE_APPEND );
  // file_put_contents ( 'log_crea_nc.txt', "token : ".$token."\n", FILE_APPEND );
		
	//====================================================================
	//                      SE ENVIA EL DTE A SII
	//====================================================================		
	$rutSender2 = paramx( "$rutempresa", $locempresa, 'RUTENVIA', 'valor');
	$dvSender2 = paramx( "$rutempresa", $locempresa, 'DVRUTENVIA', 'valor');
	$rutCompany2 = paramx( "$rutempresa", $locempresa, 'RUT', 'valor');
	$dvCompany2 = paramx( "$rutempresa", $locempresa, 'DVRUT', 'valor');
	$rutCompany2 = str_replace(".", "", $rutCompany2);

	$NombreDTE = $dir_file.$nombre_doc.'.xml';
	$cfile = new CurlFile($NombreDTE, 'text/xml', 'archivo');

    if ( $ambiente==1 ) {
        $cabecera = array(
            "POST /cgi_dte/UPL/DTEUpload HTTP/1.0",
            "Accept: */*",
            "User-Agent: Mozilla/5.0(compatible; PROG 1.0; Linux; EnlaceFactura 1.0.1.1)",
            "Cookie: TOKEN=".$token,
            "Content-Type: multipart/form-data"
        );         
    } else {
        $cabecera = array(
            "POST /cgi_dte/UPL/DTEUpload HTTP/1.0",
            "Accept: application/json",
            "User-Agent: Mozilla/5.0",
            "Cookie: TOKEN=".$token,
            "Content-Type: multipart/form-data"
        );
    }

    $cuerpo = array(
        "rutSender" => $rutSender2,
        "dvSender" => $dvSender2,
        "rutCompany" => $rutCompany2,
        "dvCompany" => $dvCompany2,
        "filename" => $cfile
    );

    // file_put_contents ( 'log_crea_nc.txt', "rutSender2 : ".$rutSender2."\n", FILE_APPEND );
    // file_put_contents ( 'log_crea_nc.txt', "dvSender2 : ".$dvSender2."\n", FILE_APPEND );
    // file_put_contents ( 'log_crea_nc.txt', "rutCompany2 : ".$rutCompany2."\n", FILE_APPEND );
    // file_put_contents ( 'log_crea_nc.txt', "dvCompany2 : ".$dvCompany2."\n", FILE_APPEND );
    // file_put_contents ( 'log_crea_nc.txt', "NombreDTE : ".$NombreDTE."\n", FILE_APPEND );

    $dir_servidor_desa='https://'.$servidor_desa.'.sii.cl/cgi_dte/UPL/DTEUpload';
    $dir_servidor_prod='https://'.$servidor_prod.'.sii.cl/cgi_dte/UPL/DTEUpload';
    if ( $ambiente==1 ) {
        $servidor = $dir_servidor_desa;
    } else {
        $servidor = $dir_servidor_prod;
    }

    $handler = curl_init();
    curl_setopt($handler, CURLOPT_URL, $servidor );
    curl_setopt($handler, CURLOPT_PORT, 443);
    curl_setopt($handler, CURLOPT_VERBOSE, 1);
    curl_setopt($handler, CURLOPT_HTTPHEADER, $cabecera);
    curl_setopt($handler, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
    curl_setopt($handler, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($handler, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($handler, CURLOPT_TIMEOUT, 90);
    curl_setopt($handler, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($handler, CURLOPT_SSL_VERIFYPEER, 0 );
    curl_setopt($handler, CURLOPT_CAINFO, getcwd().'\ca-bundle.pem');
    curl_setopt($handler, CURLOPT_CAPATH, getcwd().'\ca-bundle.pem');
    curl_setopt($handler, CURLOPT_POSTFIELDS, $cuerpo);
    curl_setopt($handler, CURLOPT_HEADER, 1);
    $ssl_codes = parse_ini_file("ssl_codes.ini");
    $http_codes = parse_ini_file("http_codes.ini");
    $result = curl_exec ($handler);
        
    curl_close ($handler);		

    // file_put_contents ( 'log_crea_nc.txt', "result : ".$result."\n", FILE_APPEND );

    if ( $ambiente==1 ) {

        var_dump($result);

        // Separar cabecera y cuerpo
        $parts = explode("\r\n\r\n", $result, 2);
        $headers = explode("\r\n", $parts[0]);

        // Verificar si la respuesta HTTP es 200 OK
        $http_ok = false;
        foreach ($headers as $header) {
            if (stripos($header, "HTTP/1.1 200 OK") !== false) {
                $http_ok = true;
                break;
            }
        }

        // Buscar el XML en la respuesta
        $xmlStart = strpos($result, "<?xml");
        if ($xmlStart !== false) {
            $xmlContent = substr($result, $xmlStart);
            $xml = simplexml_load_string($xmlContent);

            if ($xml !== false) {
                echo "<h3>Respuesta del SII</h3>";
                echo "<ul>";

                // Variables para almacenar datos importantes
                $status = (string)$xml->STATUS;
                $trackid = (string)$xml->TRACKID;

                // Mostrar datos básicos (RUTSENDER, RUTCOMPANY, FILE, TIMESTAMP, STATUS)
                foreach ($xml->children() as $child) {
                    $name = $child->getName();
                    if (!in_array($name, ['DETAIL', 'TRACKID'])) { // Excluimos DETAIL y TRACKID (los manejamos aparte)
                        echo "<li><strong>{$name}:</strong> {$child}</li>";
                    }
                }

                // Caso 1: Envío exitoso (STATUS = 0) → Mostrar TRACKID
                if ($status == '0' && isset($xml->TRACKID)) {
                    echo "<li><strong>TRACKID:</strong> {$trackid}</li>";
                    // Aquí podrías guardar $trackid en tu base de datos o hacer lo que necesites
                } 
                // Caso 2: Hay errores (STATUS != 0) → Mostrar DETAIL con los ERRORES
                elseif (isset($xml->DETAIL)) {
                    echo "<li><strong>DETALLE DE ERRORES:</strong><ul>";
                    foreach ($xml->DETAIL->ERROR as $error) {
                        echo "<li>{$error}</li>";
                    }
                    echo "</ul></li>";
                }

                echo "</ul>";

                // Verificación final para procesamiento adicional (ej: guardar en BD)
                if ($status == '0' && $http_ok && !empty($trackid)) {
                    // ✅ Envío exitoso, puedes guardar $trackid o marcar como procesado
                    echo "<p style='color: green;'>✅ Envío correcto. TRACKID: {$trackid}</p>";
                } else {
                    // ❌ Hubo errores o la respuesta HTTP no fue 200 OK
                    echo "<p style='color: red;'>❌ Error en el envío. Verifique los detalles.</p>";
                }
            } else {
                echo "Error al parsear el XML.";
            }
        } else {
            echo "No se encontró contenido XML en la respuesta.";
        }

        if ($status == '0' && $http_ok == '1') {
            echo "✅ ENVIO EXITOSO<br>";
            $sqlFactura = "UPDATE 
                ncred_$rut_cli 
                SET 
                trackid='$trackid', 
                estado=2 
                WHERE 
                numdocimpreso=$folio AND 
                tipodte='$tipodte' AND 
                borrado=0
            ";
            $resultFactura = $mysqli->query($sqlFactura);
            if ($resultFactura) {
                echo "✅ Actualización exitosa.";
            } else {
                echo "❌ Error en la consulta: " . $mysqli->error;
            }
        } else {
            echo "❌ No se cumplió la condición para el UPDATE.";
        }

    } else {
        var_dump($result);

        $trackid='';

        $resultado = [
            'http_ok' => '',
            'trackid' => '',
            'fecha_recepcion' => '',
            'hora_recepcion' => '',
            'rut_contribuyente' => '',
            'rut_emisor' => ''
        ];
    
        if (preg_match('~HTTP/1\.1 \d+\s+([A-Z]+)~', $result, $matches)) {
            $resultado['http_ok'] = trim($matches[1]);
        }

        // Parsear trackid
        if (preg_match('/Identificador de env&iacute;o :\s*<strong>(\d+)<\/strong>/', $result, $matches)) {
            $resultado['trackid'] = $matches[1];
        }
    
        // Parsear fecha y hora de recepción
        if (preg_match('/ha recibido con fecha\s*(.*?), a las (.*?)\s*horas/', $result, $matches)) {
            $resultado['fecha_recepcion'] = trim($matches[1]);
            $resultado['hora_recepcion'] = trim($matches[2]);
        }
    
        // Parsear RUT contribuyente
        if (preg_match('/RUT N&deg\s*<strong>(.*?)<\/strong>/', $result, $matches)) {
            $resultado['rut_contribuyente'] = trim($matches[1]);
        }
    
        // Parsear RUT emisor
        if (preg_match('/C&eacute;dula de Identidad N&deg\s*<strong>(.*?)<\/strong>/', $result, $matches)) {
            $resultado['rut_emisor'] = trim($matches[1]);
        }

        $http_ok = $resultado['http_ok'];
        $http_ok=limpiarOK($http_ok);

        $trackid = $resultado['trackid'];
        $fecha_recepcion = $resultado['fecha_recepcion'];
        $hora_recepcion = $resultado['hora_recepcion'];
        $rut_contribuyente = $resultado['rut_contribuyente'];
        $rut_emisor = $resultado['rut_emisor'];

        if ( validarTrackId($trackid) && $http_ok == 'OK') {
            echo "<BR>";
            echo "<BR>";
            echo "✅ ENVIO EXITOSO"."<BR>";;
            $sqlFactura = "UPDATE 
                ncred_$rut_cli 
                SET 
                trackid='$trackid', 
                estado=2 
                WHERE 
                numdocimpreso=$folio AND 
                tipodte='$tipodte' AND 
                borrado=0
            ";
            $resultFactura = $mysqli->query($sqlFactura);
            if ($resultFactura) {
                echo "✅ Actualización exitosa."."<BR>";;
            } else {
                echo "❌ Error en la consulta: " . $mysqli->error;
            }
        } else {
            echo "❌ No se cumplió la condición para el UPDATE.";
        }
    }    

//  file_put_contents('salida_envio_dte.xml', $result, FILE_APPEND);
	
    function validarTrackId($trackid) {
        // Eliminar espacios en blanco al inicio y final
        $trackid = trim($trackid);
        
        // Validar que no esté vacío y que contenga solo dígitos
        if ( empty($trackid) ){
            return false;
        }
        
        // Usar expresión regular para verificar que sean solo números
        return preg_match('/^\d+$/', $trackid) === 1;
    }

    function limpiarOK($string) {
        // Paso 1: Eliminar TODAS las comillas dobles
        $sinComillas = str_replace('"', '', $string);
        
        // Paso 2: Eliminar espacios en blanco al inicio y final
        $limpio = trim($sinComillas);
        
        // Paso 3: Verificar que sea exactamente "OK" (case-insensitive)
        if (strtoupper($limpio) === 'OK') {
            return 'OK';  // Devuelve OK sin comillas ni espacios
        }
        
        return false;  // Si no cumple
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
	<script>
		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
		};
	</script>		
</head><body></body></html>
