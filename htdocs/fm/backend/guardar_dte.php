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
    $foliodte = $_POST['foliodte'];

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

    //  GUARDA LAS MODIFICACIONES DE FACTURAS

    if ( $tipodoc == 33 ) {

        if ($foliodte == 0) {
            include("../BE/genera_folio.php");
            $numero_factura = tomar_folio(33, $ambiente_ejecucion);
        } else {
            $numero_factura = $foliodte;
        }
    
        if ($numero_factura > 0) {
            //==========================================================================
            //====  GUARDAR/ACTUALIZAR LA FACTURA =====================================
            //==========================================================================
            
            $formapago = 1;
            $fecha = date("Y-m-d");
            $iva = 19;
            $codvendedor = $idusuario;
            $observacion = 'Factura electronica PTO';
            $cuotas = 1;
            $local = 1;
            $codfacturatmp = 0;
            $contacto = 'Vendedor';
            $comentario = 'Factura PTO';
            $cod_impto=1; 
            $por_impto=0; 
            $ret_impto=1; 
            
            if ($foliodte == 0) {
                // INSERT para nueva factura
                $query_operacion = "INSERT INTO facturas_$rut_cli ";
                $query_operacion .= "(codfactura, rut_emi, loc_emi, codformapagof, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, cuotas, local, codfactmp, contactof, comentario)";
                $query_operacion .= " VALUES ";
                $query_operacion .= "('', '$rutempresa', $locempresa, '$formapago', '$fecha', '$iva', '$cliente', '$coddir', $codvendedor, '0', '0', '$observacion', '$descvalor', '$cuotas', $local, $codfacturatmp, '$contacto', '$comentario')";
            } else {
                // UPDATE para factura existente
                $query_operacion = "UPDATE facturas_$rut_cli SET ";
                $query_operacion .= "rut_emi = '$rutempresa', ";
                $query_operacion .= "loc_emi = $locempresa, ";
                $query_operacion .= "codformapagof = '$formapago', ";
                $query_operacion .= "fecha = '$fecha', ";
                $query_operacion .= "iva = '$iva', ";
                $query_operacion .= "codcliente = '$cliente', ";
                $query_operacion .= "coddir = '$coddir', ";
                $query_operacion .= "codvendedor = $codvendedor, ";
                $query_operacion .= "observacion = '$observacion', ";
                $query_operacion .= "descuentototal = '$descvalor', ";
                $query_operacion .= "contactof = '$contacto', ";
                $query_operacion .= "comentario = '$comentario' ";
                $query_operacion .= "WHERE numfacturaimpresa = $numero_factura";
            }
            $rs_operacion = $conn->query($query_operacion);
            
            if ($foliodte == 0) {
                $codfactura = $conn->insert_id;
            } else {
                // Obtener el codfactura existente
                $sel_cod = "SELECT codfactura FROM facturas_$rut_cli WHERE numfacturaimpresa = $numero_factura";
                $rs_cod = $conn->query($sel_cod);
                $row_cod = $rs_cod->fetch_assoc();
                $codfactura = $row_cod['codfactura'];
                
                // Eliminar detalles antiguos antes de insertar los nuevos
                $del_detalles = "DELETE FROM factulinea_$rut_cli WHERE codfactura = $codfactura";
                $conn->query($del_detalles);
            }
            
            // Insertar los detalles de la factura (igual para nuevo o actualización)
            $codfamilia = 1;
            $total = 0;
            $totalconiva = 0;
            
            foreach ($productos as $producto) {

                $codarticulo = $producto['id'];
                $cantidad = $producto['cantidad'];
                $precio = $producto['precio'];
                $pre_iva = $producto['precio_iva'];
                $dcto = 0;
                $bodega = 1;
                
                $subtotal_con_iva = number_format($producto['cantidad'] * $producto['precio_iva'], 0, '.', '');
                $subtotal = number_format($producto['cantidad'] * $producto['precio'], 3, '.', '');
                $total += $subtotal;
                $totalconiva += $subtotal_con_iva;
                
                $sel_insertar = " 
                    INSERT INTO factulinea_$rut_cli 
                      ( codfactura, 
                        numlinea, 
                        codfamilia, 
                        codigo, 
                        cantidad, 
                        precio, 
                        importe, 
                        dcto, 
                        bodega, 
                        pre_iva, 
                        importe_iva, 
                        glosa, 
                        cod_impto, 
                        por_impto, 
                        ret_impto ) 
                    VALUES  
                      ( '$codfactura', 
                        '', 
                        '$codfamilia', 
                        '$codarticulo', 
                        '$cantidad', 
                        '$precio', 
                        '$subtotal', 
                        '$dcto', 
                         $bodega, 
                        '$pre_iva', 
                         $subtotal_con_iva, 
                        '$glosa', 
                         $cod_impto, 
                         $por_impto, 
                         $ret_impto 
                      )
                ";
                $rs_insertar = $conn->query($sel_insertar);
            }
            
            // Actualizar totales de la factura
            $sel_act = " 
                UPDATE facturas_$rut_cli 
                SET 
                    totalfactura = $totalconiva 
                WHERE   
                    codfactura = $codfactura
            ";
            $rs_act = $conn->query($sel_act);
            
            //==========================================================================
            //====  FIN GUARDAR/ACTUALIZAR FACTURA =====================================
            //==========================================================================
            include("../servicio_web/genera_factura.php");
            genera_xml_factura($numero_factura);
            
            ob_clean();
            echo json_encode(["status" => "success", "factura_id" => $numero_factura]);
            exit;
        }
    }

?>
