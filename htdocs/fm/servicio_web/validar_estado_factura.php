<?php

header('Content-type: text/plain'); // Retornar texto plano
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

// Conexión a la base de datos usando MySQLi
$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error); // Retornar error en texto plano
}

try {
    // Obtener el folio y el tipo de factura desde la solicitud GET
    $folio = $_GET['folio'];
    $tipodte = $_GET['tipodte'];

    // Validar que $tipodte tenga un valor esperado
    if ($tipodte != 33 && $tipodte != 39) {
        die("Tipo de factura no válido"); // Retornar error en texto plano
    }

    // Construir la consulta SQL según el tipo de factura
    if ($tipodte == 33) {
        $sql = "SELECT estado FROM facturas_$rut_cli WHERE numfacturaimpresa = ? AND tipodte = ? AND loc_emi=$loc_emp ";
    } elseif ($tipodte == 39) {
        $sql = "SELECT estado FROM facturas_$rut_cli WHERE boleta = ? AND tipodte = ? AND loc_emi=$loc_emp ";
    }

    // Verificar que la consulta SQL se haya asignado correctamente
    if (empty($sql)) {
        die("Error: Consulta SQL no válida"); // Retornar error en texto plano
    }

    // Preparar la consulta
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error en la preparación de la consulta: " . $conn->error); // Retornar error en texto plano
    }

    // Vincular parámetros
    $stmt->bind_param('ii', $folio, $tipodte);

    // Ejecutar la consulta
    $stmt->execute();

    // Obtener el resultado
    $result = $stmt->get_result();
    $resultado = $result->fetch_assoc();

    if ($resultado) {
        // Retornar el estado de la factura como texto plano
        echo $resultado['estado'];
    } else {
        // Si no se encuentra la factura
        die("Factura no encontrada"); // Retornar error en texto plano
    }
} catch (Exception $e) {
    // Manejo de errores
    die("Error en la base de datos: " . $e->getMessage()); // Retornar error en texto plano
} finally {
    // Cerrar la conexión
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}

?>