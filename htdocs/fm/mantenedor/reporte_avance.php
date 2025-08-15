<?php

header('Content-type: text/html; charset=UTF-8');
include (dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php"); 

// Habilitar la visualización de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir la librería SimpleXLSXGen
require '/home/tuinvent/public_html/fm/mantenedor/SimpleXLSXGen.php';
use Shuchkin\SimpleXLSXGen;

$conn = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$codidinv = $_GET['id'];

// Obtener los datos de inventario para las variables $zinicio y $zfin
$sql = "SELECT * FROM inventarios WHERE id = $codidinv";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $inventarios = $result->fetch_assoc();
    $codcliente = $inventarios['codcliente'];
    $codlocal = $inventarios['codlocal'];
    $zinicio = $inventarios['zinicio'];
    $zfin = $inventarios['zfin'];
}

$sql = "SELECT * FROM clientes WHERE codcliente = $codcliente";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $clientes = $result->fetch_assoc();
    $nombrecliente = $clientes['nombre'];

    $sql = "SELECT * FROM locales WHERE codcliente = $codcliente and codlocal=$codlocal";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $locales = $result->fetch_assoc();
        $nombrelocal = $locales['nombrelocal'];
    }
}

// Consulta para obtener los datos de la tabla zonas en orden ascendente por idzona
$sql = "SELECT idzona, totalzona FROM zonas WHERE idinventario = $codidinv ORDER BY idzona ASC";
$result = $conn->query($sql);

// Inicializar variables para el informe
$zonas = [];
$zonasCapturaSi = 0;
$zonasCapturaNo = 0;
$totalZonas = 0;
$zonasLeidas = [];

// Procesar los resultados
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $totalZonas++;
        $idzona = $row['idzona'];
        $totalzona = $row['totalzona'];
        $zonasLeidas[] = $idzona; // Guardamos las zonas que ya han sido leídas

        if ($totalzona > 0) {
            $zonas[] = [$idzona, $totalzona, 'Si'];
            $zonasCapturaSi++;
        } else {
            $zonas[] = [$idzona, '', 'No'];
            $zonasCapturaNo++;
        }
    }
}

// Calcular el porcentaje de zonas con captura
$porcentajeCaptura = ($totalZonas > 0) ? round(($zonasCapturaSi / $totalZonas) * 100, 2) : 0;

// Agregar el resumen final
$zonas[] = ['Contar', $totalZonas, $zonasCapturaSi, $porcentajeCaptura . '%'];

// Determinar las zonas pendientes de captura
$zonasPendientes = [];
for ($zona = $zinicio; $zona <= $zfin; $zona++) {
    if (!in_array($zona, $zonasLeidas)) {
        $zonasPendientes[] = [$zona]; // Zonas pendientes de captura
    }
}

// Crear los datos para el archivo Excel con título en las primeras 4 columnas
$nombrecliente = strtoupper($nombrecliente);
$nombrelocal = strtoupper($nombrelocal);

$datos = array_merge(
    [['']], // Fila vacía para saltar línea
    [[$nombrecliente . ', LOCAL ' . $nombrelocal, '', '', '']], // Título del informe ocupando 4 columnas
    [['']], // Fila vacía para saltar línea
    [['Zonas', 'Captura und', 'Con captura']], // Encabezado de columnas
    $zonas, // Datos de las zonas
    [['']], // Fila vacía
    [['Zonas pendientes de captura']], // Encabezado de zonas pendientes
    $zonasPendientes // Zonas pendientes de captura
);

// Crear el archivo Excel
$xlsx = SimpleXLSXGen::fromArray($datos);

// Guardar el archivo en el servidor
$archivoExcel = '/home/tuinvent/public_html/fm/mantenedor/informe_de_avance.xlsx';
$xlsx->saveAs($archivoExcel);

// Estilo de la página
echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Informe Generado</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                background-color: #f0f0f0;
            }
            .container {
                background-color: #fff;
                border: 1px solid #ccc;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                text-align: center;
            }
            h1 {
                color: #4CAF50;
            }
            a {
                text-decoration: none;
                color: #fff;
                background-color: #4CAF50;
                padding: 10px 20px;
                border-radius: 5px;
                font-size: 16px;
                display: inline-block;
                margin-top: 10px;
            }
            a:hover {
                background-color: #45a049;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>Informe de Avance generado correctamente</h1>
            <p>El archivo Excel ha sido generado exitosamente.</p>
            <a href='/fm/mantenedor/informe_de_avance.xlsx'>Descargar Informe de Avance</a>
        </div>
    </body>
    </html>
";

// Cerrar la conexión a la base de datos
$conn->close();

?>
