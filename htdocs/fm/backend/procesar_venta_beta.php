<?php

    header('Content-Type: application/json; charset=utf-8');
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ob_start(); // Captura cualquier salida inesperada

    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];
    $idusuario = $_SESSION['datos_sesion']['idusuario'];

    include ( "../servicio_web/trae_parametro.php" );
    $ambiente_ejecucion = paramx( "$rutempresa", $locempresa,'AMBIENTE', 'valor');

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

	if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

    $cliente = $_POST['cliente'];
    $metodo_pago = $_POST['metodo_pago'];
    $tipodoc = $_POST['tipodoc'];
    $descuento = $_POST['descuento'];

    $monto_pagado2 = isset($_POST['monto_pagado2']) ? $_POST['monto_pagado2'] : 0;
    $medio_pago2 = isset($_POST['medio_pago2']) ? $_POST['medio_pago2'] : 0;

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
    $pedidoing = $_POST['pedidoing'];

    $totalventa=0;
    $fecha_formateada = date("Y/m/d", strtotime($fecha_documento));

    // Captura cualquier salida inesperada
    $buffered_output = ob_get_clean();
    if (!empty($buffered_output)) {
        echo json_encode(["status" => "error", "message" => "Salida inesperada en el servidor", "output" => $buffered_output]);
        exit;
    }

    // Verifica que los datos obligatorios no esten vacios
    if (empty($cliente) || empty($metodo_pago) || empty($tipodoc) || empty($productos)) {
        echo json_encode(["status" => "error", "message" => "Faltan datos obligatorios"]);
        exit;
    }

    // Verifica si el cliente existe
    $checkCliente = mysqli_query($conn, "SELECT * FROM clientes_$rut_cli WHERE codcliente = '$cliente'");
    if (mysqli_num_rows($checkCliente) > 0) {

        $rowclie = mysqli_fetch_assoc($checkCliente);
        $nombreclie = $rowclie['nombre'];
        $rutclie = $rowclie['nif'];

        $checkdir = mysqli_query($conn, "SELECT * FROM direcciones_$rut_cli WHERE codcliente = '$cliente' ");
        if (mysqli_num_rows($checkdir) > 0) {
            $rowdir = mysqli_fetch_assoc($checkdir);
            $coddir = $rowdir['coddireccion'];
        }  
    
    }

    include ( "../servicio_web/stock_prod.php" );
    if ( $tipodoc==99 ) {
        
        if ( $pedidoing>0 ) {

            $pedido_id = $pedidoing;
            $query_pedido_linea = "
                DELETE FROM pedidolinea_$rut_cli  
                WHERE codpedido = $pedido_id
            ";
            mysqli_query($conn, $query_pedido_linea);

        } else {

            // Crea el pedido en la tabla `pedidos`
            $query_pedido = "
                INSERT INTO pedidos_$rut_cli 
                        ( rut_emi, loc_emi, fecha, iva, codcliente, coddir, codvendedor, estado, 
                          totalfactura, codformapagof, descuentototal, observacion, local, impresora ) 
                    VALUES 
                        ( '$rutempresa', '$locempresa', '$fecha_formateada', 19, '$cliente', '$coddir', $idusuario, '0', 
                          0, 1, '$descuento', 'Pedido generado', '$locempresa', 1)
            ";
            if (!mysqli_query($conn, $query_pedido)) {
                die(json_encode(["status" => "error", "message" => "Error al insertar en pedidos: " . mysqli_error($conn)]));
            }
            $pedido_id = mysqli_insert_id($conn);

            if (!$pedido_id) {
                die(json_encode(["status" => "error", "message" => "No se pudo obtener el ID del pedido"]));
            }

        }

        // Agrega productos al pedido en la tabla `pedidolinea`
        $total = 0;
        foreach ($productos as $producto) {

            $cantidad = $producto['cantidad'];
            $subtotal = $producto['cantidad'] * $producto['precio'];
            $total += $subtotal;

            $codigo_producto = trim($producto['id']); // Asegurar que no haya espacios en blanco
            if (strpos($codigo_producto, "-") !== false) {
                $codigo_producto = explode("-", $codigo_producto)[0]; // Extrae solo la parte antes del guion
            }

            if (empty($codigo_producto)) {
                $codigo_producto = "SIN-CODIGO"; // Opcional: manejar como "SIN-CODIGO" en caso de error
            }

            $precio_con_iva = $producto['precio'] * 1.19;
            $subtotal_con_iva = $precio_con_iva * $producto['cantidad'];    
            $query_pedido_linea = "
                INSERT INTO pedidolinea_$rut_cli 
                    ( codpedido, codfamilia, codigo, cantidad, precio, importe, 
                      dcto,      bodega,     glosa,  pre_iva,  importe_iva, cod_impto, por_impto, ret_impto 
                    ) 
                VALUES
                    ( '$pedido_id', 1, '$codigo_producto', '{$producto['cantidad']}', '{$producto['precio']}', 
                      '$subtotal',  0, 0, '', '$precio_con_iva', '$subtotal_con_iva', 0, 0.000, 0 
                    )
            ";
            if (!mysqli_query($conn, $query_pedido_linea)) {
                die(json_encode(["status" => "error", "message" => "Error en pedidolinea: " . mysqli_error($conn)]));
            }

            //==========================================================================
            //====  INVENTARIO  ========================================================
            //==========================================================================
            $mueveinventario = paramx( "$rutempresa", $locempresa,'emitepedido', 'estado' );
            if ( $mueveinventario==1 ) {
                $Areferencia='';
                $resultado_ref = $conn->query("
                    SELECT referencia 
                    FROM $tab_articulos 
                    WHERE 
                        codarticulo = '$codigo_producto' AND 
                        borrado = '0'
                ");
                if ( $resultado_ref->num_rows > 0 ) {
                    $fila_ref = $resultado_ref->fetch_assoc();
                    $Areferencia = htmlspecialchars($fila_ref['referencia']);
                }
                actualizarStock( $conn, $rut_cli, $locempresa, $Areferencia, $cantidad, 'RESTA' );
            }
            //==========================================================================
            //====  INVENTARIO  ========================================================
            //==========================================================================

        }
        $query_update = "
            UPDATE pedidos_$rut_cli 
            SET totalfactura = '$total', codcliente=$cliente 
            WHERE codpedido = '$pedido_id'
        ";
        if (!mysqli_query($conn, $query_update)) {
            die(json_encode(["status" => "error", "message" => "Error al actualizar total en pedidos: " . mysqli_error($conn)]));
        }

        //==========================================================================
        //====  GUARDA EL PAGO  ====================================================
        //==========================================================================

        $precio_con_iva = $total * 1.19;
        if ( $monto_pagado2>0 && $medio_pago2>0 ) {
            $precio_con_iva = $precio_con_iva - $monto_pagado2;
            $datosPago2 = [
                'codloc' => $locempresa,
                'codforp' => $medio_pago2,
                'totciva' => $monto_pagado2,
                'tipodoc' => $tipodoc,
                'numdoc' => $pedido_id,
                'rutdoc' => $rutclie,
                'rznsoc' => $nombreclie,
                'coduser' => $idusuario,
                'ambiente' => $ambiente_ejecucion
            ];
            if ( $medio_pago2 != 6 ) {   // Si es distinto de forma pago credito
                registrarPago( $datosPago2, $conn, $rut_cli );
            }
        }
        $datosPago = [
            'codloc' => $locempresa,
            'codforp' => $metodo_pago,
            'totciva' => $precio_con_iva,
            'tipodoc' => $tipodoc,
            'numdoc' => $pedido_id,
            'rutdoc' => $rutclie,
            'rznsoc' => $nombreclie,
            'coduser' => $idusuario,
            'ambiente' => $ambiente_ejecucion
        ];
        if ( $metodo_pago != 6 ) {   // Si es distinto de forma pago credito
            registrarPago( $datosPago, $conn, $rut_cli );
        }

        //==========================================================================
        //====  FIN GUARDA EL PAGO  ================================================
        //==========================================================================

        ob_clean();
        echo json_encode(["status" => "success", "factura_id" => $pedido_id]);
        exit;

    }    

    if ( $tipodoc==39 ) {

        include ("../BE/genera_folio.php"); 
        $numero_boleta = tomar_folio( 39, $ambiente_ejecucion );

        if ( $numero_boleta >0 ) {

            //==========================================================================
            //====  GUARDA LA BOLETA ===================================================
            //==========================================================================

            $formapago=$metodo_pago;
            $fecha=date("Y-m-d");
            $iva=19;
            $codvendedor=$idusuario;
            $observacion='Boleta electronica PTO';
            $mondesc=0;
            $cuotas=1;
            $local=1;
            $codfacturatmp=0;
            $contacto='Vendedor';
            $comentario='BOLETAPTO';			

            $query_operacion = " INSERT INTO facturas_$rut_cli ";
            $query_operacion.= " (codfactura, rut_emi, loc_emi, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas, local, codfactmp, contactof, comentario)";
            $query_operacion.= " VALUES ";
            $query_operacion.= " ('', '$rutempresa', $locempresa, '$formapago', '$fecha', '$iva', '$cliente', '$coddir', $codvendedor, '0', '0', '$observacion', $mondesc, '$cuotas', $local, $codfacturatmp, '$contacto', '$comentario' )";					
            $rs_operacion = $conn->query($query_operacion);
            $codfactura=$conn->insert_id;

            $codfamilia=1;
            $cantidad=1;
            $precio=$totalventa;
            $importe=$totalventa;
            $dcto=0;
            $bodega=1;
            $pre_iva=$totalventa;
            $importe_iva=$totalventa;
            $glosa='Producto';
            $cod_impto=0;
            $por_impto=0;
            $ret_impto=0;

            $total = 0;
            $totalconiva = 0;

            foreach ($productos as $producto) {

                $codarticulo=$producto['id'];
                $cantidad=$producto['cantidad'];
                $precio=$producto['precio'];
                $pre_iva=$producto['precio_iva'];
                $dcto=0;
                $bodega=1;

                $subtotal_con_iva = number_format($producto['cantidad'] * $producto['precio_iva'], 0, '.', '');
                $subtotal = number_format($producto['cantidad'] * $producto['precio'], 3, '.', '');
                $total += $subtotal;
                $totalconiva += $subtotal_con_iva;

                $sel_insertar =" INSERT INTO factulinea_$rut_cli ";
                $sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega, pre_iva, importe_iva, glosa,cod_impto,por_impto,ret_impto) ";
                $sel_insertar.=" VALUES "; 
                $sel_insertar.=" ('$codfactura','','$codfamilia','$codarticulo','$cantidad','$precio','$subtotal','$dcto', $bodega, '$pre_iva', $subtotal_con_iva, '$glosa',$cod_impto,$por_impto,$ret_impto)";
                $rs_insertar=$conn->query($sel_insertar); 

                //==========================================================================
                //====  INVENTARIO  ========================================================
                //==========================================================================
                $mueveinventario = paramx( "$rutempresa", $locempresa,'emiteboleta', 'estado' );
                if ( $mueveinventario==1 ) {
                    $Areferencia='';
                    $resultado_ref = $conn->query("
                        SELECT referencia 
                        FROM $tab_articulos 
                        WHERE 
                            codarticulo = '$codarticulo' AND 
                            borrado = '0'
                    ");
                    if ( $resultado_ref->num_rows > 0 ) {
                        $fila_ref = $resultado_ref->fetch_assoc();
                        $Areferencia = htmlspecialchars($fila_ref['referencia']);
                    }
                    actualizarStock( $conn, $rut_cli, $locempresa, $Areferencia, $cantidad, 'RESTA' );
                }
                //==========================================================================
                //====  INVENTARIO  ========================================================
                //==========================================================================
            }

            $sel_act="UPDATE facturas_$rut_cli SET totalfactura=$totalconiva, tipodte=39, observacion='boleta', boleta=$numero_boleta, numfacturaimpresa=0, estado=0  WHERE codfactura=$codfactura";
            $rs_act=$conn->query($sel_act);

            //==========================================================================
            //====  FIN GUARDA LA BOLETA ===============================================
            //==========================================================================

            //==========================================================================
            //====  GUARDA EL PAGO  ====================================================
            //==========================================================================

            if ( $monto_pagado2>0 && $medio_pago2>0 ) {
                $totalconiva = $totalconiva - $monto_pagado2;
                $datosPago2 = [
                    'codloc' => $locempresa,
                    'codforp' => $medio_pago2,
                    'totciva' => $monto_pagado2,
                    'tipodoc' => $tipodoc,
                    'numdoc' => $numero_boleta,
                    'rutdoc' => $rutclie,
                    'rznsoc' => $nombreclie,
                    'coduser' => $idusuario,
                    'ambiente' => $ambiente_ejecucion
                ];
                if ( $medio_pago2 != 6 ) {   // Si es distinto de forma pago credito
                    registrarPago( $datosPago2, $conn, $rut_cli );
                }
            }
            $datosPago = [
                'codloc' => $locempresa,
                'codforp' => $formapago,
                'totciva' => $totalconiva,
                'tipodoc' => $tipodoc,
                'numdoc' => $numero_boleta,
                'rutdoc' => $rutclie,
                'rznsoc' => $nombreclie,
                'coduser' => $idusuario,
                'ambiente' => $ambiente_ejecucion
            ];
            if ( $formapago != 6 ) {   // Si es distinto de forma pago credito
                registrarPago( $datosPago, $conn, $rut_cli );
            }

            //==========================================================================
            //====  FIN GUARDA EL PAGO  ================================================
            //==========================================================================

            include ( "../servicio_web/DteBE3.php" );
     //     include ( "../servicio_web/trae_parametro.php" );
            
            genera_xml_boleta( $numero_boleta );

            ob_clean();
            echo json_encode(["status" => "success", "factura_id" => $numero_boleta]);
            exit;

        }  else {

            ob_clean();
            echo json_encode(["status" => "error", "factura_id" => $numero_boleta]);
            exit;

        }
 
    }

    if ( $tipodoc==33 ) {

        include ("../BE/genera_folio.php"); 
        $numero_factura = tomar_folio( 33, $ambiente_ejecucion );

        if ( $numero_factura >0 ) {

            //==========================================================================
            //====  GUARDA LA BOLETA ===================================================
            //==========================================================================

            $formapago=$metodo_pago;
            $fecha=date("Y-m-d");
            $iva=19;
            $codvendedor=$idusuario;
            $observacion='Factura electronica PTO';
            $cuotas=1;
            $local=1;
            $codfacturatmp=0;
            $contacto='Vendedor';
            $comentario='Factura PTO';			

            $query_operacion = " INSERT INTO facturas_$rut_cli ";
            $query_operacion.= " (codfactura, rut_emi, loc_emi, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas, local, codfactmp, contactof, comentario)";
            $query_operacion.= " VALUES ";
            $query_operacion.= " ('', '$rutempresa', $locempresa, '$formapago', '$fecha', '$iva', '$cliente', '$coddir', $codvendedor, '0', '0', '$observacion', '$descvalor', '$cuotas', $local, $codfacturatmp, '$contacto', '$comentario' )";					
            $rs_operacion = $conn->query($query_operacion);
            $codfactura=$conn->insert_id;

            $codfamilia=1;
            $cantidad=1;
            $precio=$totalventa;
            $importe=$totalventa;
            $dcto=0;
            $bodega=1;
            $pre_iva=$totalventa;
            $importe_iva=$totalventa;
            $glosa='Producto';
            $cod_impto=0;
            $por_impto=0;
            $ret_impto=0;

            $total = 0;
            $totalconiva = 0;

            foreach ($productos as $producto) {

                $codarticulo=$producto['id'];
                $cantidad=$producto['cantidad'];
                $precio=$producto['precio'];
                $pre_iva=$producto['precio_iva'];
                $dcto=0;
                $bodega=1;

                $subtotal_con_iva = number_format($producto['cantidad'] * $producto['precio_iva'], 0, '.', '');
                $subtotal = number_format($producto['cantidad'] * $producto['precio'], 3, '.', '');
                $total += $subtotal;
                $totalconiva += $subtotal_con_iva;

                $sel_insertar =" INSERT INTO factulinea_$rut_cli ";
                $sel_insertar.=" (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega, pre_iva, importe_iva, glosa,cod_impto,por_impto,ret_impto) ";
                $sel_insertar.=" VALUES "; 
                $sel_insertar.=" ('$codfactura','','$codfamilia','$codarticulo','$cantidad','$precio','$subtotal','$dcto', $bodega, '$pre_iva', $subtotal_con_iva, '$glosa',$cod_impto,$por_impto,$ret_impto)";
                $rs_insertar=$conn->query($sel_insertar); 

                //==========================================================================
                //====  INVENTARIO  ========================================================
                //==========================================================================
                $mueveinventario = paramx( "$rutempresa", $locempresa,'emitefactura', 'estado' );
                if ( $mueveinventario==1 ) {
                    $Areferencia='';
                    $resultado_ref = $conn->query("
                        SELECT referencia 
                        FROM $tab_articulos 
                        WHERE 
                            codarticulo = '$codarticulo' AND 
                            borrado = '0'
                    ");
                    if ( $resultado_ref->num_rows > 0 ) {
                        $fila_ref = $resultado_ref->fetch_assoc();
                        $Areferencia = htmlspecialchars($fila_ref['referencia']);
                    }
                    actualizarStock( $conn, $rut_cli, $locempresa, $Areferencia, $cantidad, 'RESTA' );
                }
                //==========================================================================
                //====  INVENTARIO  ========================================================
                //==========================================================================

            }

            $sel_act="UPDATE facturas_$rut_cli SET totalfactura=$totalconiva, tipodte=33, observacion='boleta', boleta='', numfacturaimpresa=$numero_factura, estado=0  WHERE codfactura=$codfactura";
            $rs_act=$conn->query($sel_act);

            //==========================================================================
            //====  FIN GUARDA LA FACTURA ==============================================
            //==========================================================================

            //==========================================================================
            //====  GUARDA EL PAGO  ====================================================
            //==========================================================================

            if ( $monto_pagado2>0 && $medio_pago2>0 ) {
                $totalconiva = $totalconiva - $monto_pagado2;
                $datosPago2 = [
                    'codloc' => $locempresa,
                    'codforp' => $medio_pago2,
                    'totciva' => $monto_pagado2,
                    'tipodoc' => $tipodoc,
                    'numdoc' => $numero_factura,
                    'rutdoc' => $rutclie,
                    'rznsoc' => $nombreclie,
                    'coduser' => $idusuario,
                    'ambiente' => $ambiente_ejecucion
                ];
                if ( $medio_pago2 != 6 ) {   // Si es distinto de forma pago credito
                    registrarPago( $datosPago2, $conn, $rut_cli );
                }
            }
            $datosPago = [
                'codloc' => $locempresa,
                'codforp' => $formapago,
                'totciva' => $totalconiva,
                'tipodoc' => $tipodoc,
                'numdoc' => $numero_factura,
                'rutdoc' => $rutclie,
                'rznsoc' => $nombreclie,
                'coduser' => $idusuario,
                'ambiente' => $ambiente_ejecucion
            ];
            if ( $formapago != 6 ) {   // Si es distinto de forma pago credito
                registrarPago( $datosPago, $conn, $rut_cli );
            }

            //==========================================================================
            //====  FIN GUARDA EL PAGO  ================================================
            //==========================================================================

            include ( "../servicio_web/genera_factura.php" );
            genera_xml_factura( $numero_factura );

            ob_clean();
            echo json_encode(["status" => "success", "factura_id" => $numero_factura]);
            exit;

        }  else {

            ob_clean();
            echo json_encode(["status" => "error", "factura_id" => $numero_factura]);
            exit;

        }

    }   

    function registrarPago( $datos, $conexion, $rut_cli ) {
        // Validar conexión a BD
        if (!$conexion) {
            return false;
        }
    
        // Definir campos esperados
        $campos = [
            'fecha' => 'NOW()',  // Valor por defecto si no se especifica
            'codloc', 'codforp', 'totciva', 'tipodoc', 
            'numdoc', 'rutdoc', 'rznsoc', 'coduser', 'ambiente'
        ];
    
        // Preparar datos para la consulta
        $columnas = [];
        $valores = [];
        
        foreach ($campos as $campo => $valorDefecto) {
            if (is_numeric($campo)) { // Para campos sin valor por defecto
                $campo = $valorDefecto;
                $valorDefecto = null;
            }
            
            if (isset($datos[$campo])) {
                $columnas[] = $campo;
                $valores[] = "'" . mysqli_real_escape_string($conexion, $datos[$campo]) . "'";
            } elseif ($valorDefecto !== null) {
                $columnas[] = $campo;
                $valores[] = $valorDefecto;
            }
        }
    
        // Construir y ejecutar consulta
        $sql = "INSERT INTO caja_$rut_cli (" . implode(', ', $columnas) . ") 
                VALUES (" . implode(', ', $valores) . ")";
    
        return mysqli_query($conexion, $sql);
    }

?>
