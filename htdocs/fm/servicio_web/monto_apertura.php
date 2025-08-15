<?php
    header('Content-Type: application/json');

    // Iniciar sesión al principio del script
    session_start();

    try {

        // Incluir conexión a la base de datos
        include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");
        
        // Crear conexión
        $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
        
        if ($conn->connect_error) {
            throw new Exception('Error conectando a la base de datos: '.$conn->connect_error, 500);
        }

        // Obtener parámetros
        $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
        $codloc = (int)$_SESSION['datos_sesion']['loc_emp'];
        $ambiente = isset($_GET['ambiente']) ? (int)$_GET['ambiente'] : 1;

        // Limpiar RUT (formato: 12345678-9)
        $rut_cli = preg_replace('/[^0-9kK]/', '', $rutempresa);
        $rut_cli = substr($rut_cli, 0, -1); // Quitar dígito verificador

        // Consulta SQL segura
        $hoy = date('Y-m-d');
        $query = "SELECT totciva FROM caja_$rut_cli 
                WHERE tipodoc = '98' 
                AND codloc = ? 
                AND ambiente = ? 
                AND DATE(fecha) = ?
                ORDER BY fecha DESC LIMIT 1";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception('Error preparando consulta: '.$conn->error, 500);
        }

        $stmt->bind_param("iis", $codloc, $ambiente, $hoy);
        if (!$stmt->execute()) {
            throw new Exception('Error ejecutando consulta: '.$stmt->error, 500);
        }

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $monto = $row ? $row['totciva'] : 0;

        echo json_encode([
            'success' => true,
            'monto' => (float)$monto,
            'abierta' => ($monto > 0)
        ]);

    } catch (Exception $e) {
        http_response_code($e->getCode() ?: 500);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    } finally {
        if (isset($conn)) $conn->close();
    }
?>