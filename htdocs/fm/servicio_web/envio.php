<?php

    include ( "DteBE3.php" );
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

	$tipodte = 39; 	
	$folio = isset($_GET['id']) ? (int)$_GET['id'] : 0;

	genera_xml_boleta( $folio );
	
	session_start();
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	

	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);

	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_39  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39/"; 

	$desa = paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');

	$sqlFactura = "
		SELECT * 
		FROM facturas_$rut_cli 
		WHERE 
			boleta=$folio AND 
			tipodte=$tipodte and 
			rut_emi='$rutempresa' and  
			loc_emi='$locempresa' and 
			borrado=0 
	";
	$resultFactura = $mysqli->query($sqlFactura);
	if ($resultFactura->num_rows == 0) {
		die("No se encontró la boleta.");
	}
	$factura = $resultFactura->fetch_assoc();
	$codfactura=$factura['codfactura'];	
	$fecha=$factura['fecha'];	

    //$fecha = date("Y-m-d");
	$nombre_doc = 'DTE_'.$tipodte.'_'.$folio.'_'.$fecha;
	$dir_file = $directorio_39; 
	
	//====================================================================
	//                  SE OBTIENE SEMILLA Y TOKEN
	//====================================================================		
    $semilla_fir = ObtieneSemilla( $tipodte );
    $token = ObtieneToken( $tipodte, $semilla_fir );
		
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
	$cabecera = array(
		"POST /cgi_dte/UPL/DTEUpload HTTP/1.0",
		"Accept: */*",
		"User-Agent: Mozilla/5.0(compatible; PROG 1.0; Linux; EnlaceFactura 1.0.1.1)",
		"Cookie: TOKEN=".$token,
		"Content-Type: multipart/form-data"
	);         
		
	$cuerpo = array(
		"rutSender" => $rutSender2,
		"dvSender" => $dvSender2,
		"rutCompany" => $rutCompany2,
		"dvCompany" => $dvCompany2,
		"filename" => $cfile
	);
		
	$dir_servidor_desa='https://pangal.sii.cl/recursos/v1/boleta.electronica.envio';
	$dir_servidor_prod='https://rahue.sii.cl/recursos/v1/boleta.electronica.envio';
	if ( $desa==1 ) {
		$servidor = $dir_servidor_desa;
	} else {
		$servidor = $dir_servidor_prod;
	}
		
	$handler = curl_init();
	curl_setopt($handler, CURLOPT_URL, $servidor );
	curl_setopt($handler, CURLOPT_VERBOSE, 1);
	curl_setopt($handler, CURLOPT_HTTPHEADER, $cabecera);
	curl_setopt($handler, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($handler, CURLOPT_TIMEOUT, 90);
	curl_setopt($handler, CURLOPT_POSTFIELDS, $cuerpo);
	curl_setopt($handler, CURLOPT_HEADER, 1);
	$result = curl_exec ($handler);			

	if (curl_errno($handler)) {
		echo 'cURL Error: ' . curl_error($handler);
	} else {
		$http_status = curl_getinfo($handler, CURLINFO_HTTP_CODE);
		echo htmlspecialchars($result) . "</pre>";
	}
		
	// Obtener la longitud de las cabeceras
	$header_size = curl_getinfo($handler, CURLINFO_HEADER_SIZE);

	// Separar las cabeceras del cuerpo de la respuesta
	$headers = substr($result, 0, $header_size); // Las cabeceras
	$body = substr($result, $header_size); // El cuerpo (JSON)

	// Cerrar la sesión cURL
	curl_close($handler);

	// Separar la primera línea de las cabeceras (HTTP/1.1 200 OK)
	$header_lines = explode("\r\n", $headers);
	$http_status = array_shift($header_lines); // Primer línea (ej. HTTP/1.1 200 OK)
	$header_array = [];

	// Procesar las cabeceras restantes
	foreach ($header_lines as $line) {
		if (trim($line) !== '') { // Asegurarse de que la línea no esté vacía
			$parts = explode(": ", $line, 2);
			if (count($parts) == 2) {
				$header_array[$parts[0]] = $parts[1];
			}
		}
	}

	// Ver las cabeceras para depuración
	echo "<h3>Cabeceras HTTP:</h3>";
	echo "<pre>";
	echo "HTTP Status: " . htmlspecialchars($http_status) . "\n";
	print_r($header_array);
	echo "</pre>";

	// Ahora $body contiene el JSON que queremos procesar
	// Decodificar el JSON
	$response_data = json_decode($body, true);  // 'true' convierte en array asociativo

	// Acceder a los valores específicos del cuerpo JSON
	$rut_emisor = $response_data['rut_emisor'];
	$rut_envia = $response_data['rut_envia'];
	$trackid = $response_data['trackid'];
	$fecha_recepcion = $response_data['fecha_recepcion'];
	$estado = $response_data['estado'];
	$file = $response_data['file'];

	// Mostrar los valores de la boleta electrónica
	echo "<h3>Datos de la Boleta Electrónica:</h3>";
	echo "<ul>";
	echo "<li><strong>Rut Emisor:</strong> $rut_emisor</li>";
	echo "<li><strong>Rut Envia:</strong> $rut_envia</li>";
	echo "<li><strong>Track ID:</strong> $trackid</li>";
	echo "<li><strong>Fecha Recepción:</strong> $fecha_recepcion</li>";
	echo "<li><strong>Estado:</strong> $estado</li>";
	echo "<li><strong>File:</strong> $file</li>";
	echo "</ul>";

	//	Estado "REC" (Recibido)
	//	Estado "ACE" (Aceptado)
	//	Estado "ERR" (Error)
	//	Estado "REJ" (Rechazado)

	if ( $estado == "REC" || $estado == "ACE" ) {

		echo "✅ ENVIO EXITOSO<br>";
	
		// Actualiza trackid
		$sqlFactura = " UPDATE 
			facturas_$rut_cli 
			SET 
				trackid='$trackid', 
				estado=2 
			WHERE 
				boleta=$folio AND 
				tipodte=$tipodte and 
				rut_emi='$rutempresa' and 
				loc_emi='$locempresa' and 
				borrado=0 
		";
		$resultFactura = $mysqli->query($sqlFactura);
	}	
	file_put_contents('salida_envio_dte.xml', $result, FILE_APPEND);

    function limpiarRut($rut) {
        // Eliminar puntos y guion
        $rut = preg_replace('/[.\-]/', '', $rut);
        // Eliminar el último carácter (dígito verificador)
        return substr($rut, 0, -1);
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