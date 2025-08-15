<?php
header('Content-type: application/json; charset=utf-8');
include(dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php");

$sector = isset($_GET['sector']) ? (int)$_GET['sector'] : null;
$id_inventario = isset($_GET['idinventario']) ? (int)$_GET['idinventario'] : null;
$codcliente = isset($_GET['codcliente']) ? (int)$_GET['codcliente'] : null;
$codlocal = isset($_GET['codlocal']) ? (int)$_GET['codlocal'] : null;
$idusuario = isset($_GET['idusuario']) ? (int)$_GET['idusuario'] : null;

if ($sector && $id_inventario && $codcliente && $codlocal) {
    // Conexión a la base de datos
    $conn_local = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

    if ($conn_local->connect_error) {
        die(json_encode(["disponible" => false, "error" => "Error de conexión a la base de datos"]));
    }

    // Verificar si la zona ya está registrada en la tabla `zonas`
    $consulta = "SELECT COUNT(*) as total FROM zonas WHERE idzona = ? AND idinventario = ? AND codcliente = ? AND codlocal = ? AND idusuario <> ?";
    $stmt = $conn_local->prepare($consulta);
    $stmt->bind_param('iiiii', $sector, $id_inventario, $codcliente, $codlocal, $idusuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $fila = $resultado->fetch_assoc();

    if ($fila['total'] == 0) {
        // Si no hay registros, la zona está disponible
        echo json_encode(["disponible" => true]);
    } else {
        // Si ya hay un registro, la zona está ocupada
        echo json_encode(["disponible" => false]);
    }

    $stmt->close();
    $conn_local->close();
} else {
    // Parámetros faltantes
    echo json_encode(["disponible" => false, "error" => "Parámetros faltantes"]);
}
?>
