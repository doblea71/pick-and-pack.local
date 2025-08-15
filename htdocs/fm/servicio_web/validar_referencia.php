<?php
header('Content-type: application/json; charset=utf-8');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

// Establecer conexión MySQLi con manejo de errores
$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die(json_encode(['existe' => true, 'message' => "Error de conexión"]));
}

session_start();
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

if ( $loc_emp>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$loc_emp; } else { $tab_articulos = 'articulos_'.$rut_cli; }

$referencia = $_POST['referencia'] ?? '';

if (empty($referencia)) {
    echo json_encode(['existe' => false]);
    exit;
}

// Consulta mejorada con manejo de errores
$query = "SELECT codarticulo FROM $tab_articulos WHERE UPPER(referencia) = UPPER(?) LIMIT 1";
$stmt = $mysqli->prepare($query);

if (!$stmt) {
    die(json_encode(['existe' => true, 'message' => "Error en preparación de consulta"]));
}

$stmt->bind_param("s", $referencia);
$stmt->execute();
$result = $stmt->get_result();

// Verificación más robusta
$existe = $result->num_rows > 0;

echo json_encode([
    'existe' => $existe,
    'referencia' => $referencia // Para depuración
]);

$stmt->close();
$mysqli->close();
?>