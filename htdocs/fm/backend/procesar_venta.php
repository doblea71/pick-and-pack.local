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

        // Crea el pedido en la tabla `pedidos`
        $query_pedido = "INSERT INTO pedidos_$rut_cli ( rut_emi, loc_emi, fecha, iva, codcliente, coddir, codvendedor, estado, totalfactura, codformapagof, descuentototal, observacion, local, impresora) VALUES 
        ( '$rutempresa', '$locempresa', '$fecha_formateada', 19, '$cliente', '$coddir', $idusuario, '0', 0, 1, '$descuento', 'Pedido generado', '$locempresa', 1)";

        if (!mysqli_query($conn, $query_pedido)) {
            die(json_encode(["status" => "error", "message" => "Error al insertar en pedidos: " . mysqli_error($conn)]));
        }
        $pedido_id = mysqli_insert_id($conn);

        if (!$pedido_id) {
            die(json_encode(["status" => "error", "message" => "No se pudo obtener el ID del pedido"]));
        }

        // Agrega productos al pedido en la tabla `pedidolinea`
        $total = 0;

        foreach ($productos as $producto) {
            $cantidad=$producto['cantidad'];
            $subtotal = $producto['cantidad'] * $producto['precio'];
            $total += $subtotal;

            error_log("Codigo recibido: " . $producto['id']);

            $codigo_producto = trim($producto['id']); // Asegurar que no haya espacios en blanco
            if (strpos($codigo_producto, "-") !== false) {
                $codigo_producto = explode("-", $codigo_producto)[0]; // Extrae solo la parte antes del guion
            }

            error_log("C贸digo procesado: " . $codigo_producto);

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
                    )";

            if (!mysqli_query($conn, $query_pedido_linea)) {
                die(json_encode(["status" => "error", "message" => "Error en pedidolinea: " . mysqli_error($conn)]));
            }

        }

        $query_update = "UPDATE pedidos_$rut_cli SET totalfactura = '$total' WHERE codpedido = '$pedido_id'";
        if (!mysqli_query($conn, $query_update)) {
            die(json_encode(["status" => "error", "message" => "Error al actualizar total en pedidos: " . mysqli_error($conn)]));
        }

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

            $formapago=1;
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

            }

            $sel_act="UPDATE facturas_$rut_cli SET totalfactura=$totalconiva, tipodte=39, observacion='boleta', boleta=$numero_boleta, numfacturaimpresa=0, estado=0  WHERE codfactura=$codfactura";
            $rs_act=$conn->query($sel_act);

            //==========================================================================
            //====  FIN GUARDA LA BOLETA ===============================================
            //==========================================================================

            include ( "../servicio_web/DteBE3.php" );
     //     include ( "../servicio_web/trae_parametro.php" );
            
            genera_xml_boleta( $numero_boleta );

            ob_clean();
            echo json_encode(["status" => "success", "factura_id" => $numero_boleta]);
            exit;

        }   
 
    }

    if ( $tipodoc==33 ) {

        include ("../BE/genera_folio.php"); 
        $numero_factura = tomar_folio( 33, $ambiente_ejecucion );

        if ( $numero_factura >0 ) {

            //==========================================================================
            //====  GUARDA LA factura ===================================================
            //==========================================================================

            $formapago=1;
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

            }

            $sel_act="UPDATE facturas_$rut_cli SET totalfactura=$totalconiva, tipodte=33, observacion='boleta', boleta='', numfacturaimpresa=$numero_factura, estado=0  WHERE codfactura=$codfactura";
            $rs_act=$conn->query($sel_act);

            //==========================================================================
            //====  FIN GUARDA LA FACTURA ==============================================
            //==========================================================================

            include ( "../servicio_web/genera_factura.php" );
            genera_xml_factura( $numero_factura );

            ob_clean();
            echo json_encode(["status" => "success", "factura_id" => $numero_factura]);
            exit;

        }   
    }   

    if ($tipodoc == 61) {
        include("../BE/genera_folio.php");
        $numero_ncredito = tomar_folio( $tipodoc, $ambiente_ejecucion );
    
        if ($numero_ncredito > 0) {

            $foliodte = $_POST['foliodte'];
            $codreferencia = $_POST['codreferencia'];
            $referencia = $_POST['referencia'];
    
            // Obtener el codfactura de la factura relacionada
            $sel_cod = "SELECT codfactura FROM facturas_$rut_cli WHERE numfacturaimpresa = $foliodte";
            $rs_cod = $conn->query($sel_cod);
            $row_cod = $rs_cod->fetch_assoc();
            $codfactura = $row_cod['codfactura'];
            
            // Parámetros para la nota de crédito
            $formapago = 1;
            $fecha = date("Y-m-d");
            $iva = 19;
            $codvendedor = $idusuario;
            $observacion = $referencia;
            $cuotas = 1;
            $local = 1;
            $contacto = 'Vendedor';
            $comentario = 'NCredito PTO';
            $cod_impto = 1; 
            $por_impto = 0; 
            $ret_impto = 1; 
            $tipodte = '61'; // Tipo DTE para Nota de Crédito
            
            // INSERT para nueva nota de crédito (coddoc se incluye como NULL para autoincremento)
            $query_operacion = "INSERT INTO ncred_$rut_cli ";
            $query_operacion .= "(coddoc, rut_emi, loc_emi, codfactura, fecha, iva, codcliente, coddir, estado, borrado, codvendedor, ";
            $query_operacion .= " codref, codformapago, descuentototal, numdocimpreso, observacion, cuotas, local, tipodte)";
            $query_operacion .= " VALUES ";
            $query_operacion .= "( '', '$rutempresa', $locempresa, $codfactura, '$fecha', '$iva', '$cliente', '$coddir', '0', '0', $codvendedor, ";
            $query_operacion .= " '$codreferencia', '$formapago', '$descvalor', '$numero_ncredito', '$observacion', '$cuotas', $local, '$tipodte')";
            
            $rs_operacion = $conn->query($query_operacion);
            $coddoc = $conn->insert_id; // Obtenemos el ID autoincremental generado
            
            // Insertar los detalles de la nota de crédito
            $codfamilia = 1;
            $total = 0;
            $totalconiva = 0;
            $numlinea = 1; // Contador para el número de línea
            
            foreach ($productos as $producto) {
                $codarticulo = $producto['id'];
                $cantidad = $producto['cantidad'];
                $precio = $producto['precio'];
                $dcto = 0;
                $bodega = 1;
                $glosa = isset($producto['glosa']) ? $producto['glosa'] : '';
                
                $subtotal = number_format($cantidad * $precio, 3, '.', '');
                $total += $subtotal;
                $totalconiva += number_format($cantidad * $producto['precio_iva'], 0, '.', '');
                
                $sel_insertar = "INSERT INTO ncred_linea_$rut_cli 
                                (coddoc, numlinea, codfamilia, codigo, cantidad, precio, 
                                 importe, dcto, bodega, glosa, cod_impto, por_impto, ret_impto) 
                                 VALUES 
                                ($coddoc, $numlinea, '$codfamilia', '$codarticulo', '$cantidad', '$precio', 
                                 '$subtotal', '$dcto', $bodega, '$glosa', $cod_impto, $por_impto, $ret_impto)";
                
                $rs_insertar = $conn->query($sel_insertar);
                $numlinea++;
            }
            
            // Actualizar totales de la nota de crédito
            $sel_act = "UPDATE ncred_$rut_cli 
                        SET totaldoc = $totalconiva 
                        WHERE coddoc = $coddoc";
            $rs_act = $conn->query($sel_act);
           
            include ( "../servicio_web/genera_ncredito.php" );
            genera_xml_ncredito( $numero_ncredito );

            // Respuesta JSON
            ob_clean();
            echo json_encode(["status" => "success", "nota_credito_id" => $numero_ncredito, "coddoc" => $coddoc]);
            exit;
        } else {
            $mensaje = [
                -1 => "Se acabaron los folios disponibles",
                -2 => "No hay folios definidos",
                -3 => "Error al actualizar folios"
            ][$numero_ncredito] ?? "Error desconocido en folios";
            echo json_encode([
                "status" => "error",
                "nota_credito_id" => $numero_ncredito,
                "message" => $mensaje
            ]);
            exit;
        }
    }

?>
