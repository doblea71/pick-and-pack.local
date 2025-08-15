<?php
    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");    

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die(json_encode(['success' => false, 'message' => "Error de conexión: " . $mysqli->connect_error]));
    }

    $tipodte = 39;     
    $folio = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    session_start();
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];    

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

    $mysqli->begin_transaction();

    try {
        // 1. Obtener codfactura
        $sql_buscar = "SELECT codfactura FROM facturas_$rut_cli WHERE boleta = ? LIMIT 1";
        $stmt_buscar = $mysqli->prepare($sql_buscar);
        $stmt_buscar->bind_param("i", $folio);
        $stmt_buscar->execute();
        $resultado = $stmt_buscar->get_result();
        
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $codfactura = $fila['codfactura'];
            
            // 2. Eliminar líneas de detalle
            $sql_detalle = "DELETE FROM factulinea_$rut_cli WHERE codfactura = ?";
            $stmt_detalle = $mysqli->prepare($sql_detalle);
            $stmt_detalle->bind_param("i", $codfactura);
            $stmt_detalle->execute();
            
            // 3. Eliminar factura principal
            $sql_factura = "DELETE FROM facturas_$rut_cli WHERE codfactura = ?";
            $stmt_factura = $mysqli->prepare($sql_factura);
            $stmt_factura->bind_param("i", $codfactura);
            $stmt_factura->execute();
            
            $mysqli->commit();
            echo "Boleta folio $folio eliminada correctamente";
        } else {
            $mysqli->rollback();
            echo "No se encontró boleta con folio $folio";
        }
    } catch (Exception $e) {
        $mysqli->rollback();
        echo "Error al eliminar boleta: " . $e->getMessage();
    }
?>