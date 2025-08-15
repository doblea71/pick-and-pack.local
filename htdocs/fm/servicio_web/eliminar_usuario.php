<?php
header('Content-type: application/json; charset=utf-8');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

session_start();
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de usuario no proporcionado.']);
    exit;
}

$id = intval($_GET['id']);

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
    exit;
}

// Eliminar el registro
$sql = "DELETE FROM users WHERE id = $id AND rut_emisor = '$rut_emis' AND loc_emp = $loc_emp";
if ($mysqli->query($sql) ){
    echo json_encode(['success' => true, 'message' => 'Usuario eliminado correctamente.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar el usuario: ' . $mysqli->error]);
}

$mysqli->close();
?>