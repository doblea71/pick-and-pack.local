<?php
	
	// Cabeceras para respuesta JSON
	header('Content-Type: application/json');

	set_time_limit(0); // sin límite de tiempo

	session_start();
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);

	$directorio_bku = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/bku/"; 

	// Leer el grupo recibido por POST
	$grupo = $_POST['grupo'] ?? '';

	// Definir tablas por grupo (simulado)
	$grupos = [
		'grupo1' => ['articulos', 'stock_productos', 'clientes', 'direcciones', 'parametros_fm'],
		'grupo2' => ['factulinea', 'facturas', 'guias', 'guias_linea'],
		'grupo3' => ['ncred', 'ncred_linea', 'proveedores', 'caja', 'users']
	];

	// Verificar si el grupo es válido
	if (!isset($grupos[$grupo])) {
		echo json_encode(['error' => 'Grupo no válido']);
		exit;
	}

//  =================================================
//    SINCRONIZA ARTICULOS DE TODOS LOS LOCALES
//  =================================================
	include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");
	$conex = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

	$sql = "SELECT numlocal FROM locales WHERE rut_emi = ? AND borrado = '0' ";
	$stmt = $conex->prepare($sql);
	$stmt->bind_param("s", $rutempresa);
	// Ejecutar y obtener resultados
	$stmt->execute();
	$resultado = $stmt->get_result();
	// Verificar si hay resultados
	if ($resultado->num_rows > 0) {
		while ($fila = $resultado->fetch_assoc()) {
			$numerodelocal = $fila['numlocal'];
			if ( $numerodelocal>1 ) {
	            $tablaCompleta = 'articulos_' . $rut_cli .'_'. $numerodelocal;
				$ok = sincronizarTabla($tablaCompleta, $rutempresa, $directorio_bku);
			}
		}
	}
//  =================================================
//    FIN SINCRONIZA ARTICULOS DE TODOS LOS LOCALES
//  =================================================

	$resultado = [];
	foreach ($grupos[$grupo] as $tabla) {
	
		if ( $tabla=='parametros_fm' or $tabla=='users' ) {
            $tablaCompleta = $tabla;
        } else {
            $tablaCompleta = $tabla . '_' . $rut_cli;
        }

		$ok = sincronizarTabla($tablaCompleta, $rutempresa, $directorio_bku);
		$resultado[$tabla] = $ok ? 'ok' : 'error';
		sleep(1);
	}

	echo json_encode($resultado);
	
	function sincronizarTabla( $tablaCompleta, $rutempresa, $directorio_bku): bool {
	
		$url = 'https://www.facturemas.cl/fm/crontab/exportar.php?tabla='.$tablaCompleta.'&rut='.$rutempresa;
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		$csv_data = curl_exec($ch);
		curl_close($ch);

		if (!$csv_data || strpos($csv_data, ',') === false) {
			return false;
		}
		
		if (!is_dir($directorio_bku)) {
			if (!mkdir($directorio_bku, 0777, true)) {
				die("No se pudo crear la carpeta destino: $directorio_bku");
			}
		}
		
		$fecha=date('Y-m-d');
		file_put_contents( $directorio_bku.$tablaCompleta.'_'.$fecha.'.csv', $csv_data );
		
		return importarCSVTabla( $tablaCompleta, $csv_data );
	
	}

	
	function importarCSVTabla( $tabla, $csv_data ) {
	
		include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");
		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

		if ($mysqli->connect_error) return false;

		$lines = preg_split("/\r\n|\n|\r/", $csv_data);
		$lines = array_filter($lines, fn($l) => trim($l) !== '');
		if (count($lines) < 2) return false;

		$headers = str_getcsv(array_shift($lines));
		$mysqli->query("TRUNCATE TABLE `$tabla`");

		$campos = implode(',', array_map(fn($h) => "`$h`", $headers));
		$placeholders = implode(',', array_fill(0, count($headers), '?'));
		$stmt = $mysqli->prepare("INSERT INTO `$tabla` ($campos) VALUES ($placeholders)");
		if (!$stmt) return false;

		foreach ($lines as $line) {
			$valores = str_getcsv($line);
			$tipos = str_repeat('s', count($valores));
			$stmt->bind_param($tipos, ...$valores);
			if (!$stmt->execute()) {
				echo "Error al insertar fila: " . $stmt->error . "\n";
			}
		}

		$stmt->close();
		$mysqli->close();
		return true;
	}
	
?>
