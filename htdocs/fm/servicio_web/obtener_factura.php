<?php

    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    
    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);

    $folio = $_GET['folio'] ?? 0;
    
    try {
        $conn = new PDO("mysql:host=$Servidor_f;dbname=$BaseDeDatos_f", $Usuario_f, $Password_f);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $conn->prepare("SELECT totalfactura, boleta FROM facturas_$rut_cli WHERE numfacturaimpresa = :folio");
        $stmt->bindParam(':folio', $folio, PDO::PARAM_INT);
        $stmt->execute();
        
        $factura = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($factura) {
            echo json_encode([
                'success' => true,
                'totalfactura' => $factura['totalfactura'],
                'boleta' => $factura['boleta']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Factura no encontrada'
            ]);
        }
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error en la base de datos: ' . $e->getMessage()
        ]);
    }
    
?>