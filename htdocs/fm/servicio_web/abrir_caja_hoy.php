<?php
header('Content-Type: application/json');
include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

// Obtener y validar parámetros
$montoInicial = filter_input(INPUT_POST, 'montoInicial', FILTER_VALIDATE_FLOAT);
$codloc = filter_input(INPUT_POST, 'codloc', FILTER_VALIDATE_INT);
$ambiente = filter_input(INPUT_POST, 'ambiente', FILTER_VALIDATE_INT);

if($montoInicial === false || $montoInicial <= 0) {
    echo json_encode(['success' => false, 'message' => 'Monto inicial inválido']);
    exit;
}

if($codloc === false || $codloc <= 0) {
    echo json_encode(['success' => false, 'message' => 'Localización inválida']);
    exit;
}

// Obtener usuario actual (debes implementar tu sistema de autenticación)
session_start();
$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
$locempresa = $_SESSION['datos_sesion']['loc_emp'];
$coduser = $_SESSION['datos_sesion']['idusuario'];
$RznSocialEmisor=$_SESSION['datos_sesion']['RznSocialEmisor'];

$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
$rut_cli = substr($rut_cli, 0, -1);

try {
    // Verificar si la caja ya está abierta
    $hoy = date('Y-m-d');
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM caja_$rut_cli 
                          WHERE tipodoc = '98' 
                          AND codloc = ? 
                          AND ambiente = ? 
                          AND DATE(fecha) = ?");
    $stmt->bind_param( "iis", $codloc, $ambiente, $hoy );
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if($row['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'La caja ya fue abierta hoy...']);
        exit;
    }
    
    // Insertar apertura de caja
    $fechaActual = date('Y-m-d H:i:s');
    $insertStmt = $conn->prepare("INSERT INTO caja_$rut_cli 
                                (fecha, codloc, codforp, totciva, tipodoc, numdoc, rutdoc, rznsoc, coduser, ambiente) 
                                VALUES (?, ?, 1, ?, '98', 0, ?, ?, ?, ?)");
    $insertStmt->bind_param("siisssi", $fechaActual, $codloc, $montoInicial, $rutempresa, $RznSocialEmisor, $coduser, $ambiente);
    
    if($insertStmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Caja abierta correctamente...']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al abrir la caja: '.$conn->error]);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: '.$e->getMessage()]);
}