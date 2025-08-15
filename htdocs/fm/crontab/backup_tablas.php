<?php

    $rut='76411911-8';
    $rut='78115104-1';
    $rut_cli = preg_replace('/[.\-]/', '', $rut);
	$rut_cli = substr($rut_cli, 0, -1);

    $destino = '/home/facture1/fmas/'.$rut.'/sync'; 

    // Lista de tablas para backup 
    $tablas = [ 'articulos', 
                'caja', 
                'clientes', 
                'direcciones', 
                'factulinea', 
                'facturas', 
                'guias', 
                'guias_linea', 
                'ncred', 
                'ncred_linea', 
                'parametros_fm', 
                'proveedores', 
                'stock_productos',
                'users' 
    ];

    // Exportar cada tabla
    foreach ($tablas as $nombreTabla) {
        if ( $nombreTabla=='parametros_fm' or $nombreTabla=='users' ) {
            $tablaCompleta = $nombreTabla;
        } else {
            $tablaCompleta = $nombreTabla . '_' . $rut_cli;
        }
        $archivo = exportarTablaACSV($tablaCompleta, $destino);
        echo "Exportado: $archivo"."\n";
    }

//  =================================================
//    RESPALDA ARTICULOS DE TODOS LOS LOCALES
//  =================================================
    include("/home/facture1/fmas/conectar_ir.php");
	$conex = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

	$sql = "SELECT numlocal FROM locales WHERE rut_emi = ? AND borrado = '0' ";
	$stmt = $conex->prepare($sql);
	$stmt->bind_param("s", $rut);
	// Ejecutar y obtener resultados
	$stmt->execute();
	$resultado = $stmt->get_result();
	// Verificar si hay resultados
	if ($resultado->num_rows > 0) {
		while ($fila = $resultado->fetch_assoc()) {
			$numerodelocal = $fila['numlocal'];
			if ( $numerodelocal>1 ) {
	            $tablaCompleta = 'articulos_' . $rut_cli .'_'. $numerodelocal;
                $archivo = exportarTablaACSV($tablaCompleta, $destino);
			}
		}
	}
//  =================================================
//    FIN RESPALDA ARTICULOS DE TODOS LOS LOCALES
//  =================================================

    echo "Exportación completada."."\n";  

    function exportarTablaACSV($tabla, $rutaDestino) {

        include("/home/facture1/fmas/conectar_ir.php");
        $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
        if ($mysqli->connect_error) {
            die("Error de conexión: " . $mysqli->connect_error);
        }

        // Asegurar que la carpeta existe
        if (!is_dir($rutaDestino)) {
            if (!mkdir($rutaDestino, 0777, true)) {
               die("No se pudo crear la carpeta destino: $rutaDestino"."\n");
            }
        }

        // Eliminar archivos CSV previos de la misma tabla
        $pattern = rtrim($rutaDestino, '/') . '/' . $tabla . '_*.csv';
        foreach (glob($pattern) as $archivoExistente) {
            unlink($archivoExistente);
        }        

        // Ruta completa del archivo
        $archivo = rtrim($rutaDestino, '/') . '/' . $tabla . '_' . date('Ymd') . '.csv';

        $result = $mysqli->query("SELECT * FROM `$tabla`");
        if (!$result) {
            die("Error en la consulta: " . $mysqli->error."\n");
        }

        $fp = fopen($archivo, 'w');
        if (!$fp) {
            die("No se pudo abrir el archivo para escritura: $archivo"."\n");
        }

        // Escribir encabezados
        $headers = array();
        while ($fieldinfo = $result->fetch_field()) {
            $headers[] = $fieldinfo->name;
        }
        fputcsv($fp, $headers);

        // Escribir filas
        while ($fila = $result->fetch_assoc()) {
            if ( $tabla=='users' or $tabla=='parametros_fm' ) {
                $fila_limpia = $fila; 
            } else {
                $fila_limpia = array_map('filtrarYDesacentuar', $fila); // 👈 Limpieza aquí
            }
            fputcsv($fp, $fila_limpia);
        }

        fclose($fp);
        $mysqli->close();

        return $archivo;
    }

    function filtrarYDesacentuar($input) {
        if (!is_string($input)) {
            $input = strval($input); // Convertir cualquier tipo a string
        }
    
        // Mapeo de caracteres acentuados a sus equivalentes
        $acentuados = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
            'Ä' => 'A', 'Ë' => 'E', 'Ï' => 'I', 'Ö' => 'O', 'Ü' => 'U',
            'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u',
            'Â' => 'A', 'Ê' => 'E', 'Î' => 'I', 'Ô' => 'O', 'Û' => 'U',
            'ñ' => 'n', 'Ñ' => 'N',
            '¿' => '', '¡' => '', '´' => '', '`' => '', '¨' => '', '^' => '', '~' => ''
        ];
        
        // Caracteres permitidos (explícitos, sin regex)
        $permitidos = [
            'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm',
            'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z',
            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
            'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            '0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
            ' ', '.', '+', '@', '-'
        ];
        
        $resultado = '';
        $length = mb_strlen($input, 'UTF-8');
        
        for ($i = 0; $i < $length; $i++) {
            $caracter = mb_substr($input, $i, 1, 'UTF-8');
            
            // Reemplazar acentos primero
            if (isset($acentuados[$caracter])) {
                $caracter = $acentuados[$caracter];
            }
            
            // Verificar si el caracter está permitido
            if (in_array($caracter, $permitidos)) {
                $resultado .= $caracter;
            }
        }
        
        return $resultado;
    }

?>