<?php
header('Content-Type: application/json');
include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión: '.$conn->connect_error]));
}

// Obtener código de pedido
$codPedido = isset($_POST['codpedido']) ? intval($_POST['codpedido']) : 0;

if ($codPedido <= 0) {
    echo json_encode(['success' => false, 'message' => 'Número de pedido inválido']);
    exit;
}

// Obtener datos del pedido
$pedido = [];
$sqlPedido = "SELECT * FROM pedidos WHERE codpedido = ? AND borrado = '0'";
$stmt = $conn->prepare($sqlPedido);
$stmt->bind_param("i", $codPedido);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Pedido no encontrado']);
    exit;
}

$pedido = $result->fetch_assoc();

// Obtener datos del cliente
$cliente = [];
$sqlCliente = "SELECT * FROM clientes WHERE codcliente = ?";
$stmt = $conn->prepare($sqlCliente);
$stmt->bind_param("i", $pedido['codcliente']);
$stmt->execute();
$result = $stmt->get_result();
$cliente = $result->fetch_assoc();

// Obtener detalle del pedido
$detalle = [];
$sqlDetalle = "SELECT * FROM pedidolinea WHERE codpedido = ? ORDER BY numlinea";
$stmt = $conn->prepare($sqlDetalle);
$stmt->bind_param("i", $codPedido);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $detalle[] = $row;
}

// Formatear respuesta
echo json_encode([
    'success' => true,
    'pedido' => $pedido,
    'cliente' => $cliente,
    'detalle' => $detalle
]);

$conn->close();
?>