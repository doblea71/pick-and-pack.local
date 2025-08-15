<?php
	
	header('Content-type: text/html; charset=utf-8');
	date_default_timezone_set('America/Santiago');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	 
	include ( "semilla.php" );
	include ( "token.php" );

	$folio = isset($_GET['id']) ? (int)$_GET['id'] : 0;	

	$tipodte = 39; 	
	
	session_start();
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
	
	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);
	
	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_39  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39/"; 
	
	$desa=paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');
	
	$dir_file = $directorio_39;

	$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}
	
	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	// Consultar datos de la factura
	$sqlFactura = " 
		SELECT * FROM 
			facturas_$rut_cli 
		WHERE 
			boleta=$folio AND 
			tipodte=$tipodte and 
			rut_emi='$rutempresa' and  
			loc_emi='$locempresa' and 
			borrado=0 
	";
	$resultFactura = $mysqli->query($sqlFactura);
	if ($resultFactura->num_rows == 0) {
		die("No se encontró la factura.");
	}
	$lafila = $resultFactura->fetch_assoc();
	$FechaEmision = $lafila["fecha"];

	$nombre_doc = 'DTE_'.$tipodte.'_'.$folio.'_'.$FechaEmision;

	$FechaEm = substr($FechaEmision, 8, 2)."-".substr($FechaEmision, 5, 2)."-".substr($FechaEmision, 0, 4); 
	$FechaEm2 = substr($FechaEmision, 8, 2).substr($FechaEmision, 5, 2).substr($FechaEmision, 0, 4); 

	$boleta = $lafila["boleta"];
	$tipodte = $lafila["tipodte"];
	$trackid = $lafila["trackid"];
	$totalfactura = $lafila["totalfactura"];
	$estado_def = $lafila["estado"];
	$codcliente = $lafila["codcliente"];	
	$totalboleta = $lafila["totalfactura"];	
	$codfactura = $lafila["codfactura"];	
	
	//====================================================================
	//                  SE OBTIENE SEMILLA Y TOKEN
	//====================================================================		
    $semilla_fir = ObtieneSemilla( $tipodte );
    $token = ObtieneToken( $tipodte, $semilla_fir );
		
	//====================================================================
	//                 CONSULTA ESTADO DEL ENVIO DEL DOCUMENTO A SII
	//====================================================================		
	$rutCompany2=paramx( "$rutempresa", $locempresa,'RUT', 'valor');
	$dvCompany2=paramx( "$rutempresa", $locempresa,'DVRUT', 'valor');
			
	$dir_servidor_desa='https://apicert.sii.cl/recursos/v1/boleta.electronica';
	$dir_servidor_prod='https://api.sii.cl/recursos/v1/boleta.electronica';			
	if ( $desa==1 ) {
		$servidor_sii = $dir_servidor_desa;
	} else {
		$servidor_sii = $dir_servidor_prod;
	}

	$servidor_sii_envio = $servidor_sii.'/'.$rutempresa.'-39-'.$boleta.'/estado?rut_receptor='.$rutCompany2.'&dv_receptor='.$dvCompany2.'&monto='.$totalboleta.'&fechaEmision='.$FechaEm;	

    $header = [
        'User-Agent: Mozilla/4.0 ( compatible; PROG 1.0; Windows NT)',
        'Referer: https://utus.cl',
        'Cookie: TOKEN='.$token,
        'accept: application/json',
    ];
				
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HTTPHEADER, $header );
	curl_setopt($ch, CURLOPT_URL, $servidor_sii_envio );
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$result = curl_exec($ch);		
			
	curl_close ($ch);	
		
	echo "<BR>";
	echo "==================================="."<BR>";
	echo "           ESTADO DEL ENVIO        "."<BR>";
	echo "==================================="."<BR>";
	echo "<BR>";
		
	file_put_contents('salida_envio_dte.xml', $result."\n", FILE_APPEND);

	// 2. Parsear la respuesta
	$estadoDTE = json_decode($result);

	// 3. Verificar errores de JSON
	if ($result === false || $result === null) {
		echo "Error: La respuesta está vacía o no es válida";
	} elseif (json_last_error() !== JSON_ERROR_NONE) {
		echo "Error al parsear JSON: " . json_last_error_msg();
		echo "<br>Contenido recibido: " . htmlspecialchars($result);
	} else {
		// 4. Verificar estructura del objeto 
		if (!isset($estadoDTE->codigo) ) {
			echo "Error: La respuesta no contiene el campo 'codigo'";
			echo "<br>Estructura recibida: ";
			print_r($estadoDTE);
		} else {
			// 5. Mostrar resultados
			echo "Estado DTE  : " . $estadoDTE->codigo . "<BR>";
			echo "Descripcion : " . $estadoDTE->descripcion . "<BR>";
		}
	}

	//====================================================================
	//                  CONSULTA ESTADO DEL DOCUEMNTO
	//====================================================================		
	echo "<BR>";
	echo "<BR>";

	$servidor_sii_docum = $servidor_sii.'.envio/'.$rutempresa.'-'.$trackid;
			
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HTTPHEADER, $header );
	curl_setopt($ch, CURLOPT_URL, $servidor_sii_docum );
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$result = curl_exec($ch);	

	file_put_contents('salida_envio_dte.xml', $result."\n", FILE_APPEND);

	// Parsear la respuesta JSON
	$estadoDTE = json_decode($result);

	// Verificar errores en el JSON
	if (json_last_error() !== JSON_ERROR_NONE) {
		die("Error al parsear JSON: " . json_last_error_msg());
	}

	// Extraer datos principales
	$datos = [
		'rut_emisor' => $estadoDTE->rut_emisor,
		'rut_envia' => $estadoDTE->rut_envia,
		'trackid' => $estadoDTE->trackid,
		'fecha_recepcion' => $estadoDTE->fecha_recepcion,
		'estado' => $estadoDTE->estado,
		'tipo_dte' => $estadoDTE->estadistica[0]->tipo,
		'informados' => $estadoDTE->estadistica[0]->informados,
		'aceptados' => $estadoDTE->estadistica[0]->aceptados,
		'rechazados' => $estadoDTE->estadistica[0]->rechazados,
		'reparos' => $estadoDTE->estadistica[0]->reparos,
		'detalle_rep_rech' => $estadoDTE->detalle_rep_rech
	];

	// Mapeo de códigos de estado a descripciones (opcional)
	$descripcionesEstado = [
		'EPR' => 'En Proceso de Recepción',
		'RCD' => 'Recepción Conforme a Derecho',
		'RFR' => 'Rechazado por Forma de Recepción',
	];

	// Añadir descripción del estado si existe
	$datos['estado_descripcion'] = $descripcionesEstado[$datos['estado']] ?? 'Desconocido';

	$aceptados = $datos['aceptados'];
	$rechazados = $datos['rechazados'];
	$informados = $datos['informados'];
	$reparos = $datos['reparos'];
	$trackid = $datos['trackid'];

	// Mostrar datos formateados
	echo "==================================="."<BR>";
	echo "      DETALLE ESTADO DEL DTE       "."<BR>";
	echo "==================================="."<BR>";
	foreach ($datos as $clave => $valor) {
		echo "$clave: $valor\n"."<BR>";
	}
	echo "<BR>";

	// Mostrar detalles de rechazos/reparos si existen
	if (!empty($estadoDTE->detalle_rep_rech)) {
		echo "\nDetalles de Rechazos/Reparos:\n"."<BR>";
		echo "============================\n"."<BR>";
		foreach ($estadoDTE->detalle_rep_rech as $detalle) {
			echo "Código: {$detalle->codigo}, Glosa: {$detalle->glosa}\n"."<BR>";
		}
	} else {
		echo "\nNo hay rechazos ni reparos para este documento.\n"."<BR>";
	}
				
	curl_close ($ch);		

	if ( $aceptados==1 ) {
		$query_tmp = "
			UPDATE facturas_$rut_cli 
			SET 
				estado=1,
				trackid='$trackid'  
			WHERE 
				boleta=$folio AND
				borrado=0
			";
		$rs_tmp = $mysqli->query($query_tmp);
	}

	if ( $reparos==1 ) {
		$query_tmp = "
			UPDATE facturas_$rut_cli 
			SET 
				estado=4,
				trackid='$trackid'  
			WHERE 
				boleta=$folio AND
				borrado=0
			";
		$rs_tmp = $mysqli->query($query_tmp);
	}
	
	if ( $rechazados==1 ) {
		$query_tmp = "
			UPDATE facturas_$rut_cli 
			SET 
				estado=3,
				trackid='$trackid'  
			WHERE 
				boleta=$folio AND
				borrado=0
			";
		$rs_tmp = $mysqli->query($query_tmp);
	}
	
	// Función para obtener parámetros desde la tabla parametros_fm
	function paramx($empresa, $local, $nombre_parametro, $campo) {	
		include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		$mysqli->set_charset("utf8");
		$res = $mysqli->query("SELECT * FROM parametros_fm WHERE rutemisor='$empresa' and codlocal='$local' and nombre='$nombre_parametro'");

		if ($res->num_rows > 0) {
			$valores = $res->fetch_assoc();
			$valor_parametro = $valores[$campo];
		} else {
			$valor_parametro = 'NOEXISTE';
		} 
		return $valor_parametro;	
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
