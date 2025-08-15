<?php
    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    
    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $folio = $_POST['folio_factura'] ?? 0;
        $tipoDocumento = $_POST['tipo_documento'] ?? '';
        $medioPago = $_POST['medio_pago'] ?? '';
        $montoPagado = $_POST['monto_pagado'] ?? 0;
        $vuelto = $_POST['vuelto'] ?? 0;
        
        try {
            $conn = new PDO("mysql:host=$Servidor_f;dbname=$BaseDeDatos_f", $Usuario_f, $Password_f);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            /*
            // 1. Actualizar estado de la factura
            $stmt = $conn->prepare("UPDATE facturas_$rut_cli SET estado = '1' WHERE numfacturaimpresa = :folio");
            $stmt->bindParam(':folio', $folio, PDO::PARAM_INT);
            $stmt->execute();
            
            // 2. Registrar el pago (asumiendo que tienes una tabla pagos)
            $stmt = $conn->prepare("INSERT INTO pagos (folio_factura, tipo_documento, medio_pago, monto, vuelto, fecha) 
                                   VALUES (:folio, :tipo, :medio, :monto, :vuelto, NOW())");
            $stmt->bindParam(':folio', $folio, PDO::PARAM_INT);
            $stmt->bindParam(':tipo', $tipoDocumento, PDO::PARAM_STR);
            $stmt->bindParam(':medio', $medioPago, PDO::PARAM_STR);
            $stmt->bindParam(':monto', $montoPagado, PDO::PARAM_STR);
            $stmt->bindParam(':vuelto', $vuelto, PDO::PARAM_STR);
            $stmt->execute();
            */
            
            // Redirigir con mensaje de éxito
            header('Location: punto_venta.php?success=1');
            exit();
            
        } catch(PDOException $e) {
            // Redirigir con mensaje de error
            header('Location: punto_venta.php?error=' . urlencode($e->getMessage()));
            exit();
        }
    }
    
?>