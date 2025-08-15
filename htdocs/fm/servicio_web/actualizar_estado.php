<?php
header('Content-Type: application/json');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

session_start();
if (!isset($_SESSION['datos_sesion'])) {
    die(json_encode(['success' => false, 'message' => 'No autorizado']));
}

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión: ' . $mysqli->connect_error]));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$estado = filter_input(INPUT_GET, 'estado', FILTER_VALIDATE_INT);

if (!$id || !in_array($estado, [0, 1])) {
    echo json_encode(['success' => false, 'message' => 'Parámetros inválidos']);
    exit;
}

// Verificar permisos del usuario actual si es necesario
// if ($_SESSION['datos_sesion']['perfil'] != 1) { ... }

$stmt = $mysqli->prepare("UPDATE users SET estado = ? WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Error en preparación: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param("ii", $estado, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al ejecutar: ' . $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>