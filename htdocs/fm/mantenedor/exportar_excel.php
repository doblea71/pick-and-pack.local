<?php
if (isset($_POST['datos'])) {
    $datos = json_decode($_POST['datos'], true);
    $nombreCliente = $_POST['nombreCliente'];
    $nombreLocal = $_POST['nombreLocal'];
    $idInventario = $_POST['idInventario'];

    // Encabezados para la descarga del archivo Excel
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=reporte_captura.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // Encabezado del reporte
    echo "REPORTE DE CAPTURA\n";
    echo "Cliente:\t$nombreCliente\n";
    echo "Local:\t$nombreLocal\n";
    echo "Inventario:\t$idInventario\n";
    echo "\n";

    // Imprimir encabezados de columnas
    echo "SKU\tNombre SKU\tZona\tCantidad\n";

    // Imprimir datos del reporte
    foreach ($datos as $fila) {
        echo implode("\t", $fila) . "\n";
    }
}
?>
