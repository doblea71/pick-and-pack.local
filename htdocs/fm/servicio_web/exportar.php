<?php
    // Debug
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    header('Content-Type: application/json');

	//session_start();
    //$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	//$locempresa = $_SESSION['datos_sesion']['loc_emp'];	

    //$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    //$rut_cli = substr($rut_cli, 0, -1);

    // 1. Validar tabla
    $tablas_permitidas = ['articulos', 'clientes', 'direcciones'];
    $tabla = $_GET['tabla'] ?? '';

    if (!in_array($tabla, $tablas_permitidas)) {
//     die(json_encode(['error' => 'Tabla no permitida', 'tablas_validas' => $tablas_permitidas]));
    }

    // 2. Conexión (debug)
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");
    if (!isset($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f)) {
        die(json_encode(['error' => 'Configuración incompleta en conectar_ir.php']));
    }

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($conn->connect_error) {
        die(json_encode([
            'error' => 'Conexión fallida',
            'detalle' => $conn->connect_error,
            'credenciales' => [
                'servidor' => $Servidor_f,
                'usuario' => $Usuario_f,
                'bd' => $BaseDeDatos_f
            ]
        ]));
    }

    // 3. Test básico
    $test = $conn->query("SELECT 1 FROM $tabla LIMIT 1");
    if (!$test) {
        die(json_encode([
            'error' => 'La tabla no existe o hay error SQL',
            'detalle' => $conn->error
        ]));
    }

    // 4. Consulta real
//  $result = $conn->query("SELECT * FROM $tabla LIMIT 5"); // Prueba con 5 registros primero
    $result = $conn->query("SELECT * FROM $tabla "); // Prueba con 5 registros primero
    if (!$result) {
        die(json_encode(['error' => 'Error en consulta completa: '.$conn->error]));
    }

    $datos = [];
    while ($row = $result->fetch_assoc()) {
        $datos[] = $row;
    }

    if (empty($datos)) {
        die(json_encode([
            'warning' => 'La tabla está vacía',
            'estructura' => $conn->query("DESCRIBE $tabla")->fetch_all()
        ]));
    }

    echo json_encode([
        'status' => 'success',
        'count' => count($datos),
        'sample' => $datos
    ], JSON_PRETTY_PRINT);
    $conn->close();
?>