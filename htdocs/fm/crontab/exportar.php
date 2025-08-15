<?php
    $fecha = date('Ymd');
    $tabla = $_GET['tabla'] ?? '';
    $rutempresa = $_GET['rut'] ?? '';

    $archivo = dirname($_SERVER['DOCUMENT_ROOT']).'/fmas/'.$rutempresa.'/sync/'.$tabla.'_'.$fecha.'.csv'; 

    if (!file_exists($archivo)) {
        http_response_code(404);
//      echo "Archivo no encontrado: $archivo";
        exit;
    }

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
    readfile($archivo);
    exit;
?>