<?php

    header('Content-Type: application/json; charset=utf-8');
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ob_start(); // Captura cualquier salida inesperada

    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    session_start();
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];
    $idusuario = $_SESSION['datos_sesion']['idusuario'];

    include ( "../servicio_web/trae_parametro.php" );
    $ambiente_ejecucion = paramx( "$rutempresa", $locempresa,'AMBIENTE', 'valor');

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

    $pedido = $_POST['pedido'];
    $cliente = $_POST['cliente'];
    $metodo_pago = $_POST['metodo_pago'];
    $tipodoc = $_POST['tipodoc'];
    $descuento = $_POST['descuento'];

    $descvalor = $_POST['descvalor'];
    $sin_puntos = str_replace('.', '', $descvalor);
    $formato_php = str_replace(',', '.', $sin_puntos);
    $valor_redondeado = round(floatval($formato_php));
    $resultado_final = str_replace(['.', ','], '', (string)$valor_redondeado);
    $descvalor = number_format($resultado_final, 0, '', '');
    
    $productos = json_decode($_POST['productos'], true);

    // Datos del cliente editados
    $razon_social = $_POST['razon_social'];
    $giro = $_POST['giro'];
    $direccion = $_POST['direccion'];
    $comuna = $_POST['comuna'];
    $ciudad = $_POST['ciudad'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $fecha_documento = $_POST['fecha_documento'];

    $fecha_formateada = date("Y/m/d", strtotime($fecha_documento));

    // Captura cualquier salida inesperada
    $buffered_output = ob_get_clean();
    if (!empty($buffered_output)) {
        echo json_encode(["status" => "error", "message" => "Salida inesperada en el servidor", "output" => $buffered_output]);
        exit;
    }

    // Verifica que los datos obligatorios no est茅n vac铆os
    if (empty($cliente) || empty($metodo_pago) || empty($tipodoc) || empty($productos)) {
        echo json_encode(["status" => "error", "message" => "Faltan datos obligatorios"]);
        exit;
    }

    // Verifica si el cliente existe
    $checkCliente = mysqli_query($conn, "SELECT codcliente FROM clientes_$rut_cli WHERE codcliente = '$cliente'");
    if (mysqli_num_rows($checkCliente) > 0) {
    
        $checkdir = mysqli_query($conn, "SELECT coddireccion FROM direcciones_$rut_cli WHERE codcliente = '$cliente' ");
        if (mysqli_num_rows($checkdir) > 0) {
            $rowdir = mysqli_fetch_assoc($checkdir);
            $coddir = $rowdir['coddireccion'];
        }  
    
    }

    if ( $tipodoc==99 ) {

        if ($pedido > 0) {
            // ACTUALIZAR PEDIDO EXISTENTE
            
            // 1. Eliminar las líneas existentes del pedido
            $query_delete_lines = "DELETE FROM pedidolinea_$rut_cli WHERE codpedido = '$pedido'";
            if (!mysqli_query($conn, $query_delete_lines)) {
                die(json_encode(["status" => "error", "message" => "Error al eliminar líneas del pedido: " . mysqli_error($conn)]));
            }
            
            // 2. Actualizar cabecera del pedido
            $query_update_pedido = "UPDATE pedidos_$rut_cli SET 
                fecha = '$fecha_formateada',
                codcliente = '$cliente',
                coddir = '$coddir',
                descuentototal = '$descuento',
                observacion = 'Pedido actualizado'
                WHERE codpedido = '$pedido'";
            
            if (!mysqli_query($conn, $query_update_pedido)) {
                die(json_encode(["status" => "error", "message" => "Error al actualizar pedido: " . mysqli_error($conn)]));
            }
        } else {
            // CREAR NUEVO PEDIDO
            
            $query_pedido = "INSERT INTO pedidos_$rut_cli (
                rut_emi, loc_emi, fecha, iva, codcliente, coddir, codvendedor, 
                estado, totalfactura, codformapagof, descuentototal, observacion, local, impresora
            ) VALUES (
                '$rutempresa', '$locempresa', '$fecha_formateada', 19, '$cliente', '$coddir', $idusuario, 
                '0', 0, 1, '$descuento', 'Pedido generado', '$locempresa', 1
            )";

            if (!mysqli_query($conn, $query_pedido)) {
                die(json_encode(["status" => "error", "message" => "Error al insertar en pedidos: " . mysqli_error($conn)]));
            }
            
            $pedido = mysqli_insert_id($conn);
            if (!$pedido) {
                die(json_encode(["status" => "error", "message" => "No se pudo obtener el ID del pedido"]));
            }
        }

        // Procesar productos (común para ambos casos)
        $total = 0;
        foreach ($productos as $producto) {

            $cantidad = $producto['cantidad'];
            $subtotal = $producto['cantidad'] * $producto['precio'];
            $total += $subtotal;

            $codigo_producto = trim($producto['id']);
            if (strpos($codigo_producto, "-") !== false) {
                $codigo_producto = explode("-", $codigo_producto)[0];
            }

            if (empty($codigo_producto)) {
                $codigo_producto = "SIN-CODIGO";
            }

            $precio_con_iva = $producto['precio'] * 1.19;
            $subtotal_con_iva = $precio_con_iva * $producto['cantidad'];
            
            $query_pedido_linea = "
                INSERT INTO pedidolinea_$rut_cli (
                    codpedido, codfamilia, codigo, cantidad, precio, importe, 
                    dcto, bodega, glosa, pre_iva, importe_iva, cod_impto, por_impto, ret_impto
                ) VALUES (
                    '$pedido', 1, '$codigo_producto', '{$producto['cantidad']}', '{$producto['precio']}', 
                    '$subtotal', 0, 0, '', '$precio_con_iva', '$subtotal_con_iva', 0, 0.000, 0
                )";

            if (!mysqli_query($conn, $query_pedido_linea)) {
                die(json_encode(["status" => "error", "message" => "Error en pedidolinea: " . mysqli_error($conn)]));
            }
        }

        // Actualizar el total del pedido
        $query_update = "UPDATE pedidos_$rut_cli SET totalfactura = '$total' WHERE codpedido = '$pedido'";
        if (!mysqli_query($conn, $query_update)) {
            die(json_encode(["status" => "error", "message" => "Error al actualizar total en pedidos: " . mysqli_error($conn)]));
        }

        ob_clean();
        echo json_encode(["status" => "success", "factura_id" => $pedido]);
        exit;

    }    

?>
