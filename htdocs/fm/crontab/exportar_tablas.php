<?php

    $rut='76411911';
    $destino = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/76411911-8/sync"; 
    $fecha = date('Ymd');

    // Lista de tablas que quieres exportar
    $tablas = ['articulos', 'clientes', 'direcciones', 'stock_productos' ];

    // Exportar cada tabla
    foreach ($tablas as $nombreTabla) {
        $tablaCompleta = $nombreTabla . '_' . $rut;
        $archivo = exportarTablaACSV($tablaCompleta, $destino);
        echo "Exportado: $archivo"."\n";
    }

    echo "Exportación completada."."\n";  

    function exportarTablaACSV($tabla, $rutaDestino) {

        include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");
        $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
        if ($mysqli->connect_error) {
            die("Error de conexión: " . $mysqli->connect_error);
        }

        // Asegurar que la carpeta existe
        if (!is_dir($rutaDestino)) {
            if (!mkdir($rutaDestino, 0777, true)) {
                die("No se pudo crear la carpeta destino: $rutaDestino");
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
            die("Error en la consulta: " . $mysqli->error);
        }

        $fp = fopen($archivo, 'w');
        if (!$fp) {
            die("No se pudo abrir el archivo para escritura: $archivo");
        }

        // Escribir encabezados
        $headers = array();
        while ($fieldinfo = $result->fetch_field()) {
            $headers[] = $fieldinfo->name;
        }
        fputcsv($fp, $headers);

        // Escribir filas
        while ($fila = $result->fetch_assoc()) {
            fputcsv($fp, $fila);
        }

        fclose($fp);
        $mysqli->close();

        return $archivo;
    }

?>