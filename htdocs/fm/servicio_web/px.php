<?php
require 'autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Crear una nueva instancia de Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', '¡PhpSpreadsheet funciona!');

// Guardar el archivo
$writer = new Xlsx($spreadsheet);
$writer->save('test.xlsx');

echo "Archivo Excel creado correctamente.";
