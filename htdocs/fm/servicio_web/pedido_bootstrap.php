<?php

function imprime_ticket_bootstrap($codpedido) {

    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");    
    session_start();
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];    
    $nombreusuario = $_SESSION['datos_sesion']['nombreusuario']; 
    
    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);        
        
    // Conexión a la base de datos
    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }
    
    // Obtener datos del pedido y cliente
    $sel_facturas = "
        SELECT pe.descuentototal, pe.impresora, cl.nombre, cl.nif 
        FROM pedidos_$rut_cli pe 
        LEFT JOIN clientes_$rut_cli cl ON pe.codcliente=cl.codcliente     
        WHERE pe.codpedido='$codpedido'
    ";
    $rs_factura = $mysqli->query($sel_facturas);
    if ($rs_factura->num_rows > 0) {
        $row = $rs_factura->fetch_assoc();
        $nombre_clie = strtoupper(trim(mb_substr($row["nombre"], 0, 43, 'UTF-8')));
        $rut_clie = $row["nif"];
        $descuentototal = $row["descuentototal"];
    } else {
        $rut_clie = '';
        $descuentototal = 0;
    }
    
    // Obtener parámetros de la empresa
    $razon_emp = paramx3("$rutempresa", $locempresa, 'RAZONS_PDF', 'valor');            
    $razon2_emp = paramx3("$rutempresa", $locempresa, 'RAZONS_PDF2', 'valor');            
    $giro_emp = paramx3("$rutempresa", $locempresa, 'GIROE_PDF', 'valor');            
    $giro2_emp = paramx3("$rutempresa", $locempresa, 'GIROE_PDF2', 'valor');                
    $direc_emp = paramx3("$rutempresa", $locempresa, 'DIRECCION', 'valor');            
    $comuna_emp = paramx3("$rutempresa", $locempresa, 'COMUNAORIGEN', 'valor');            
    $fonos_emp = paramx3("$rutempresa", $locempresa, 'TELEFONOS', 'valor');            
    $web_emp = paramx3("$rutempresa", $locempresa, 'WEB', 'valor');
    $simbolomoneda = '$';
    
    // Verificar datos de sucursal
    $query_sucursal = "SELECT * FROM locales WHERE rut_emi='$rutempresa' AND numlocal=$locempresa";
    $res_local = mysqli_query($mysqli, $query_sucursal);
    if (mysqli_num_rows($res_local) > 0) {
        $row_locales = mysqli_fetch_assoc($res_local);
        $direc_emp = $row_locales["direccion"] ?? $direc_emp;
        $comuna_emp = $row_locales["comuna"] ?? $comuna_emp;
        $fonos_emp = $row_locales["celular"] ?? $fonos_emp;
        $web_emp = $row_locales["email"] ?? $web_emp;
    }
    
    // Obtener productos del pedido
    $sel_lineas = "SELECT p.*, a.* FROM pedidolinea_$rut_cli as p, articulos_$rut_cli as a 
                  WHERE p.codpedido='$codpedido' AND p.codigo=a.codarticulo ORDER BY a.descripcion ASC";
    $rs_lineas = $mysqli->query($sel_lineas);
    $preciototal = 0;
    $productos = array();
    
    while ($row_lineas = $rs_lineas->fetch_assoc()) {
        $referencia = mb_substr($row_lineas["referencia"], 0, 15, 'UTF-8');
        $descripcion = mb_substr($row_lineas["descripcion"], 0, 40, 'UTF-8');
        $cantidad = $row_lineas["cantidad"];
        $pre_iva = $row_lineas["pre_iva"];
        $importe_iva = $row_lineas["importe_iva"];
        $preciototal += $importe_iva;
        
        $productos[] = array(
            'referencia' => $referencia,
            'descripcion' => $descripcion,
            'cantidad' => $cantidad,
            'pre_iva' => $pre_iva,
            'importe_iva' => $importe_iva
        );
    }
    
    // Calcular totales
    $mondesc = ($preciototal * ($descuentototal / 100));
    $subtotal = $preciototal - $mondesc;
    
    // Generar HTML con Bootstrap
    $html = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cotización '.$codpedido.'</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                font-size: 14px;
            }
            .empresa-header {
                background-color: #f8f9fa;
                border-bottom: 1px solid #dee2e6;
                padding: 10px 0;
                margin-bottom: 15px;
            }
            .producto-row {
                border-bottom: 1px dashed #dee2e6;
                padding: 5px 0;
            }
            .total-row {
                font-weight: bold;
                background-color: #f8f9fa;
                padding: 8px 0;
            }
            .divider {
                border-top: 1px solid #dee2e6;
                margin: 10px 0;
            }
            @media print {
                .no-print {
                    display: none;
                }
                body {
                    font-size: 12px;
                    padding: 0;
                    margin: 0;
                }
                .container {
                    width: 100%;
                    max-width: 100%;
                    padding: 0;
                }
            }
            @media (max-width: 576px) {
                .d-sm-block {
                    display: block !important;
                }
                .text-sm-end {
                    text-align: end !important;
                }
                .text-sm-center {
                    text-align: center !important;
                }
                .fs-sm-6 {
                    font-size: 0.8rem !important;
                }
            }
        </style>
    </head>
    <body>
        <div class="container mt-3 mb-5">
            
            <!-- Encabezado de la empresa -->
            <div class="row empresa-header text-center">
                <div class="col-12">
                    <h6 class="mb-1 fw-bold">RUT: '.$rutempresa.'</h6>
                    <h5 class="mb-1 fw-bold">'.$razon_emp.'</h5>
                    <h6 class="mb-1">'.$razon2_emp.'</h6>
                    <p class="mb-1">'.$giro_emp.' '.$giro2_emp.'</p>
                    <p class="mb-1">'.trim($direc_emp).', '.$comuna_emp.'</p>
                    <p class="mb-1">Cel: '.$fonos_emp.'</p>
                    <p class="mb-0">Mail: '.$web_emp.'</p>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="divider"></div>
            
            <!-- Información del pedido -->
            <div class="row mb-2">
                <div class="col-12">
                    <p class="mb-1"><strong>COTIZACIÓN:</strong> '.$codpedido.'</p>
                    <p class="mb-1"><strong>FECHA:</strong> '.Date("d-m-Y H:i:s").'</p>
                    <p class="mb-1"><strong>VENDEDOR:</strong> '.substr($nombreusuario, 0, 20).'</p>
                </div>
            </div>
            
            <!-- Información del cliente -->
            <div class="row mb-2">
                <div class="col-12">
                    <p class="mb-1"><strong>CLIENTE:</strong> '.$rut_clie.'</p>
                    <p class="mb-0">'.$nombre_clie.'</p>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="divider"></div>
            
            <!-- Cabecera de productos -->
            <div class="row fw-bold">
                <div class="col-3 col-sm-5">PRODUCTO</div>
                <div class="col-3 text-end">CANTIDAD</div>
                <div class="col-3 text-end">PRECIO</div>
                <div class="col-2 text-end">TOTAL</div>
            </div>
            <div class="divider"></div>
            
            <!-- Lista de productos -->
            ';
            
            $numlinea = 1;
            foreach ($productos as $producto) {
                $html .= '
                <div class="row producto-row">
                    <div class="col-12 col-sm-5 d-sm-block fs-sm-6">
                        <strong>('.$numlinea.')</strong> '.trim($producto['referencia']).' - '.$producto['descripcion'].'
                    </div>
                    <div class="col-4 col-sm-2 text-sm-end">
                        '.number_format($producto['cantidad'], 2, ",", ".").'
                    </div>
                    <div class="col-4 col-sm-2 text-sm-end">
                        '.$simbolomoneda.' '.number_format($producto['pre_iva'], 0, ",", ".").'
                    </div>
                    <div class="col-4 col-sm-2 text-sm-end">
                        '.$simbolomoneda.' '.number_format($producto['importe_iva'], 0, ",", ".").'
                    </div>
                </div>
                ';
                $numlinea++;
            }
            
            $html .= '
            <!-- Divider -->
            <div class="divider"></div>
            
            <!-- Totales -->
            <div class="row total-row">
                <div class="col-8 text-end fw-bold">TOTAL C/IVA:</div>
                <div class="col-4 text-end fw-bold">'.$simbolomoneda.' '.number_format($preciototal, 0, ",", ".").'</div>
            </div>
            
            <!-- Divider -->
            <div class="divider"></div>
            
            <!-- Pie de página -->
            <div class="row text-center mt-3">
                <div class="col-12">
                    <p class="mb-1">Gracias por su preferencia</p>
                    <p class="mb-0">Desarrollado por www.facturemas.cl</p>
                </div>
            </div>
        </div>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    ';
    
    // Generar HTML
    $directorio_ws = dirname($_SERVER['DOCUMENT_ROOT'])."/public_html/dte/"; 
    file_put_contents( $directorio_ws.'Cotizacion_'.$rut_cli.'_'.$codpedido.'_.html', $html );

    echo $html;
    
    //return $directorio_ws.'Cotizacion_'.$rut_cli.'_'.$codpedido.'_.html';

    $mysqli->close();
    
}

// Función paramx3 (se mantiene igual que en el código original)
function paramx3($empresa, $local, $nombre_parametro, $campo) {
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    $mysqli->set_charset("utf8");
    $res = $mysqli->query("SELECT * FROM parametros_fm WHERE rutemisor='$empresa' and codlocal='$local' and nombre='$nombre_parametro'");

    if ($res->num_rows > 0) {
        $valores = $res->fetch_assoc();
        $valor_parametro = $valores[$campo];
    } else {
        $valor_parametro = 'NOEXISTE';
    }
    return $valor_parametro;
}
?>