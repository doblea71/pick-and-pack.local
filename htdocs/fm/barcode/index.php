<?php
	require 'vendor/autoload.php';

	use Picqer\Barcode\BarcodeGeneratorHTML;

	$generator = new BarcodeGeneratorHTML();

	$barcodeWidth = 2;  			// Ancho de las barras
	$barcodeHeight = 40;  			// Altura de las barras
	$barcodeColor = '#FF5733';  	// Color en formato hexadecimal (naranja)

	$barcode = $generator->getBarcode( '123456789', $generator::TYPE_EAN_13, $barcodeWidth, $barcodeHeight, $barcodeColor );

?>


<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Código de Barras EAN-13 Personalizado</title>
	</head>
	<body>
		<h1>Ejemplo de Código de Barras EAN-13 con PHP</h1>

		<?php echo $barcode; ?>

	</body>
</html>