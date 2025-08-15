<?php

	if (isset($_GET["factura"])) { $factura=$_GET["factura"]; }	

	// Ruta del archivo Excel que deseas descargar
	$ruta_excel = 'ruta/al/archivo/archivo.xlsx';
	$ruta_excel = 'C:/xampp/htdocs/fm/facturas/'.$factura.".xlsx";
	
	//echo $ruta_excel;

	// Nombre que se mostrará al descargar el archivo
	$nombre_descarga = $factura.'.xlsx';

	if (file_exists($ruta_excel)) {

		// Establece las cabeceras para indicar que se está descargando un archivo Excel
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $nombre_descarga . '"');
		header('Expires: 0');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		header('Content-Length: ' . filesize($ruta_excel));

		// Lee el archivo Excel y envíalo al navegador
		readfile($ruta_excel);

	} else {
		echo "Invoice no existe.";
	}
	
?>

