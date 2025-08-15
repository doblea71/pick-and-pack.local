<?php
// Incluir la librería de código de barras
require 'barcode.php';

// Obtener el código EAN de la solicitud
$codigo = $_GET['codigo'] ?? '';

// Verificar si el código EAN está presente
if (!empty($codigo)) {
    // Generar el código de barras
    header('Content-Type: image/png');
    barcode('', $codigo, 2, 50, 'png');
}
?>