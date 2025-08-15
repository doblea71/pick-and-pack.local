<?php
// Incluir la librería TCPDF
require_once('../tcpdf/tcpdf_barcodes_1d.php');

// Array con diferentes cadenas de dígitos de longitud entre 3 y 30
$numeros = [
    '123',         // 3 dígitos
    '456789',      // 6 dígitos
    '9876543210',  // 10 dígitos
    '12345678901234567890', // 20 dígitos
    '123456789012345678901234567890' // 30 dígitos
];

// Iterar sobre cada cadena de dígitos y generar su código de barras
foreach ($numeros as $numero) {
    // Crear una instancia de TCPDFBarcode para el formato CODE 128
    $barcodeObj = new TCPDFBarcode($numero, 'C128');

    // Generar la imagen del código de barras como una imagen PNG en base64
    $barcodeImage = '<img src="data:image/png;base64,' . base64_encode($barcodeObj->getBarcodePngData(2, 30, array(0,0,0))) . '" alt="Código de Barras" />';

    // Mostrar el número y su código de barras
    echo "<h2>Código: $numero</h2>";
    echo $barcodeImage;
    echo "<hr>";
}
?>
