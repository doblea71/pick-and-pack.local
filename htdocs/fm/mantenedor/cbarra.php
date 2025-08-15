<?php
// Incluir la librería TCPDF
require_once('../tcpdf/tcpdf_barcodes_1d.php');

// Código EAN-13 que se generará
$codigo = '6973020679751'; // Código completo de 13 dígitos
$codigo = '3323797210016'; // Código completo de 13 dígitos

// Crear una instancia de TCPDF para el código de barras
$barcodeObj = new TCPDFBarcode($codigo, 'EAN13');

// Generar la imagen del código de barras en formato PNG
$barcodePng = $barcodeObj->getBarcodePngData(2, 50, array(0, 0, 0));

// Crear una nueva imagen con el código de barras
$barcodeImage = imagecreatefromstring($barcodePng);
$width = imagesx($barcodeImage);
$height = imagesy($barcodeImage);

// Crear una imagen con espacio adicional para los dígitos
$newImageHeight = $height + 10; // Añadir un poco de espacio adicional para los números
$newImage = imagecreatetruecolor($width, $newImageHeight);

// Establecer el fondo blanco y copiar el código de barras
$white = imagecolorallocate($newImage, 255, 255, 255);
imagefill($newImage, 0, 0, $white);
imagecopy($newImage, $barcodeImage, 0, 0, 0, 0, $width, $height);

// Dibujar los dígitos sobre la parte inferior del código de barras con fondo blanco donde están los números
$black = imagecolorallocate($newImage, 0, 0, 0);
$digitBackgroundColor = imagecolorallocate($newImage, 255, 255, 255); // Fondo blanco para los dígitos

// Verificar la ruta de la fuente TrueType
$fontPath = __DIR__ . '/arial.ttf'; // Asegúrate de tener esta fuente en el directorio actual
if (!file_exists($fontPath)) {
    die('La fuente arial.ttf no se encontró en el directorio actual.');
}

$fontSize = 10;
$digitWidth = 15; // Ancho de cada dígito (ajustable)

// Posicionar los dígitos alineados con el límite inferior de las barras

// Colocar el primer dígito a la izquierda, ligeramente elevado para que quede alineado con las barras
imagefilledrectangle($newImage, 5, $height - 18, 5 + $digitWidth, $height + 2, $digitBackgroundColor); // Fondo blanco para el primer dígito
imagettftext($newImage, $fontSize, 0, 10, $height - 2, $black, $fontPath, $codigo[0]);

// Colocar los siguientes 6 dígitos en la parte izquierda del código de barras
imagefilledrectangle($newImage, 35, $height - 18, 35 + ($digitWidth * 6), $height + 2, $digitBackgroundColor); // Fondo blanco para los siguientes dígitos
imagettftext($newImage, $fontSize, 0, 40, $height - 2, $black, $fontPath, substr($codigo, 1, 6));

// Colocar los últimos 6 dígitos en la parte derecha del código de barras
imagefilledrectangle($newImage, 105, $height - 18, 105 + ($digitWidth * 6), $height + 2, $digitBackgroundColor); // Fondo blanco para los últimos dígitos
imagettftext($newImage, $fontSize, 0, 110, $height - 2, $black, $fontPath, substr($codigo, 7, 6));

// Guardar la imagen en una variable para mostrarla en HTML
ob_start();
imagepng($newImage);
$imageData = ob_get_clean();

// Limpiar memoria
imagedestroy($newImage);
imagedestroy($barcodeImage);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Código de Barras EAN-13</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .barcode img {
            width: 250px;  /* Ajustar el ancho de la imagen */
            height: auto;  /* Mantener la proporción de altura */
        }
    </style>
</head>
<body>
    <div class="barcode">
        <!-- Mostrar la imagen del código de barras con los dígitos incluidos -->
        <img src="data:image/png;base64,<?php echo base64_encode($imageData); ?>" alt="Código de Barras EAN-13">
    </div>
</body>
</html>
