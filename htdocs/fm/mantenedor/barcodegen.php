<?php
// Función para calcular el dígito de control EAN-13
function calculateEAN13CheckDigit($baseCode) {
    $sum = 0;

    // Calcular la suma ponderada
    for ($i = 0; $i < 12; $i++) {
        $digit = (int) $baseCode[$i];
        $sum += ($i % 2 === 0) ? $digit : $digit * 3;
    }

    // Calcular el dígito de control
    $remainder = $sum % 10;
    return ($remainder === 0) ? 0 : 10 - $remainder;
}

// Función para generar la imagen EAN-13
function generateEAN13Barcode($code, $scale = 2, $height = 50) {
    if (strlen($code) !== 13) {
        throw new Exception("El código EAN-13 debe tener exactamente 13 dígitos.");
    }

    // Codificar el código EAN-13
    $bars = encodeEAN13($code);
    $totalWidth = strlen($bars) * $scale;
    $image = imagecreatetruecolor($totalWidth, $height + 20);  // Añadir espacio para los números
    $white = imagecolorallocate($image, 255, 255, 255);  // Fondo blanco
    $black = imagecolorallocate($image, 0, 0, 0);  // Color negro para las barras
    imagefill($image, 0, 0, $white);

    // Dibujar las barras
    for ($i = 0; $i < strlen($bars); $i++) {
        $color = ($bars[$i] == '1') ? $black : $white;
        imagefilledrectangle($image, $i * $scale, 0, ($i + 1) * $scale - 1, $height, $color);
    }

    // Dibujar los dígitos debajo del código de barras
    imagestring($image, 5, 5, $height + 2, $code[0], $black); // Primer dígito
    imagestring($image, 5, 30, $height + 2, substr($code, 1, 6), $black); // Siguientes 6 dígitos
    imagestring($image, 5, 90, $height + 2, substr($code, 7, 6), $black); // Últimos 6 dígitos

    // Devolver la imagen en formato PNG
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    imagedestroy($image);

    return $imageData;
}

// Función para codificar el EAN-13
function encodeEAN13($code) {
    $leftPatterns = [
        '0' => '0001101', '1' => '0011001', '2' => '0010011', '3' => '0111101',
        '4' => '0100011', '5' => '0110001', '6' => '0101111', '7' => '0111011',
        '8' => '0110111', '9' => '0001011'
    ];
    $rightPatterns = [
        '0' => '1110010', '1' => '1100110', '2' => '1101100', '3' => '1000010',
        '4' => '1011100', '5' => '1001110', '6' => '1010000', '7' => '1000100',
        '8' => '1001000', '9' => '1110100'
    ];

    // Iniciar con el patrón de inicio "101"
    $bars = '101';

    // Primera mitad (6 dígitos a la izquierda)
    for ($i = 1; $i <= 6; $i++) {
        $bars .= $leftPatterns[$code[$i]];
    }

    // Patrón central "01010"
    $bars .= '01010';

    // Segunda mitad (6 dígitos a la derecha)
    for ($i = 7; $i < 13; $i++) {
        $bars .= $rightPatterns[$code[$i]];
    }

    // Patrón de fin "101"
    $bars .= '101';

    return $bars;
}

// Código EAN-13 a generar
$baseCode = '332379689001';  // Los primeros 12 dígitos
$checkDigit = calculateEAN13CheckDigit($baseCode);  // Calcula el dígito de control
$codigoEAN13 = $baseCode . $checkDigit;  // Concatenar los 12 dígitos con el dígito de control

// Generar la imagen del código de barras con los dígitos
$imageData = generateEAN13Barcode($codigoEAN13);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Código de Barras EAN-13</title>
</head>
<body>
    <h1>Código de Barras EAN-13</h1>
    <p>Código: <?php echo $codigoEAN13; ?></p>
    <div class="barcode">
        <img src="data:image/png;base64,<?php echo base64_encode($imageData); ?>" alt="Código de Barras EAN-13">
    </div>
</body>
</html>