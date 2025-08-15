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
    $pedidoing = $_POST['pedidoing'];

    $traslado = $_POST['traslado'];
    $despacho = $_POST['despacho'];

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
    if ( $tipodoc==52 ) {

        include ("../BE/genera_folio.php"); 
        $numero_guia = tomar_folio( 52, $ambiente_ejecucion );
//      $numero_guia = 32;

        if ( $numero_guia > 0 ) {

            //==========================================================================
            //====  GUARDA LA GUIA   ===================================================
            //==========================================================================

            $formapago=$metodo_pago;
            $fecha=date("Y-m-d");
            $iva=19;
            $codvendedor=$idusuario;
            $observacion='Guia electronica PTO';
            $cuotas=1;
            $local=1;
            $codfacturatmp=0;
            $contacto='Vendedor';
            $comentario='Guia PTO';			

            $query_operacion = " 
                    INSERT INTO guias_$rut_cli 
                        ( coddoc, 
                          rut_emi, 
                          loc_emi, 
                          fecha, 
                          iva, 
                          codcliente, 
                          coddir, 
                          codvendedor, 
                          estado, 
                          borrado, 
                          observacion, 
                          descuentototal, 
                          cuotas, 
                          local,
                          codtraslado,
                          tipodespacho 
                        )
                    VALUES 
                        ( '', 
                          '$rutempresa', 
                           $locempresa, 
                          '$fecha', 
                          '$iva', 
                          '$cliente', 
                          '$coddir', 
                           $codvendedor, 
                          '0', 
                          '0', 
                          '$observacion', 
                          '$descvalor', 
                          '$cuotas', 
                           $local, 
                           $traslado, 
                           $despacho 
                        )
            ";					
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

                $sel_insertar =" INSERT INTO guias_linea_$rut_cli ";
                $sel_insertar.=" (coddoc,numlinea,codfamilia,codigo,cantidad,precio,importe, dcto, bodega, glosa,cod_impto,por_impto,ret_impto) ";
                $sel_insertar.=" VALUES "; 
                $sel_insertar.=" ('$codfactura','','$codfamilia','$codarticulo','$cantidad','$precio','$subtotal','$dcto', $bodega, '$glosa',$cod_impto,$por_impto,$ret_impto)";
                $rs_insertar=$conn->query($sel_insertar); 

                //==========================================================================
                //====  INVENTARIO  ========================================================
                //==========================================================================
                if ( $rut_cli=='76411911' ) {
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
//                        actualizarStock( $conn, $rut_cli, $locempresa, $Areferencia, $cantidad, 'RESTA' );
                    }
                }

            }

            $sel_act="  
                    UPDATE 
                        guias_$rut_cli 
                    SET 
                        totaldoc=$totalconiva, 
                        tipodte='52', 
                        observacion='Guia', 
                        numdocimpreso=$numero_guia, 
                        estado='0'
                    WHERE 
                        coddoc=$codfactura
            ";
            $rs_act=$conn->query($sel_act);

            //==========================================================================
            //====  FIN GUARDA LA GUIA    ==============================================
            //==========================================================================

            include ( "../servicio_web/genera_guia.php" );
            genera_xml_guia( $numero_guia );

            ob_clean();
            echo json_encode(["status" => "success", "factura_id" => $numero_guia]);
            exit;

        }  else {

            ob_clean();
            echo json_encode(["status" => "error", "factura_id" => $numero_guia]);
            exit;

        }

    }   

?>
