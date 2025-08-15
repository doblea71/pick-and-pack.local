<?php
    function imprime_ticket_pdf( $codpedido, $copias = 1 ) {

        include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");    
        session_start();
        
        // Obtener datos de sesión
        $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
        $locempresa = $_SESSION['datos_sesion']['loc_emp'];    
        $nombreusuario = $_SESSION['datos_sesion']['nombreusuario']; 
        $directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
        $directorio_33  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/33/"; 
        $directorio_ws  = dirname($_SERVER['DOCUMENT_ROOT'])."/public_html/dte/"; 
        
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
            $impresora = $row["impresora"];
            $nombre_clie = strtoupper(trim(mb_substr($row["nombre"], 0, 43, 'UTF-8')));
            $rut_clie = $row["nif"];
        } else {
            $rut_clie = '';
        }
        
        // Obtener parámetros de la empresa
        $razon_emp = paramx("$rutempresa", $locempresa, 'RAZONS_PDF', 'valor');            
        $razon2_emp = paramx("$rutempresa", $locempresa, 'RAZONS_PDF2', 'valor');            
        $giro_emp = paramx("$rutempresa", $locempresa, 'GIROE_PDF', 'valor');            
        $giro2_emp = paramx("$rutempresa", $locempresa, 'GIROE_PDF2', 'valor');                
        $direc_emp = paramx("$rutempresa", $locempresa, 'DIRECCION', 'valor');            
        $ciudad_emp = paramx("$rutempresa", $locempresa, 'CIUDADORIGEN', 'valor');            
        $comuna_emp = paramx("$rutempresa", $locempresa, 'COMUNAORIGEN', 'valor');            
        $fonos_emp = paramx("$rutempresa", $locempresa, 'TELEFONOS', 'valor');            
        $web_emp = paramx("$rutempresa", $locempresa, 'WEB', 'valor');            
        $rut_emp = paramx("$rutempresa", $locempresa, 'RUT_PDF', 'valor');            
        $dvrut_emp = paramx("$rutempresa", $locempresa, 'DVRUT', 'valor');            
        $nombresucsii_emp = paramx("$rutempresa", $locempresa, 'NOMBRE_SUCSII', 'valor');    
        $simbolomoneda = paramx("$rutempresa", $locempresa, 'SIMBOLO_MONEDA', 'valor');
        $numero_decimales = paramx("$rutempresa", $locempresa, 'NUMERO_DECIMALES_PDF', 'valor');
        
        // Verificar datos de sucursal
        $query_sucursal = "
            SELECT * 
            FROM locales 
            WHERE 
                rut_emi='$rutempresa' AND
                numlocal=$locempresa
        ";
        $res_local = mysqli_query($mysqli, $query_sucursal);
        if (mysqli_num_rows($res_local) > 0) {
            $row_locales = mysqli_fetch_assoc($res_local);
            $direc_emp = $row_locales["direccion"];
            $comuna_emp = $row_locales["comuna"];
            $ciudad_emp = $row_locales["ciudad"];
            $web_emp = $row_locales["email"];
            $fonos_emp = $row_locales["celular"];
        }
        
        // Incluir TCPDF
        require_once(dirname($_SERVER['DOCUMENT_ROOT']).'/fmas/tcpdf/tcpdf.php');
        
        // Crear nuevo documento PDF
        $pdf = new TCPDF('P', 'mm', array(80, 200), true, 'UTF-8', false);
        
        // Configuración del documento
        $pdf->SetCreator('FactureMas.cl');
        $pdf->SetAuthor('FactureMas.cl');
        $pdf->SetTitle('Ticket de Venta - ' . $codpedido);
        $pdf->SetSubject('Ticket de Venta');
        $pdf->SetKeywords('Ticket, Venta, FactureMas');
        
        // Eliminar márgenes
        $pdf->SetMargins(5, 5, 5);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(0);
        
        // Eliminar cabecera y pie de página
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Auto salto de página
        $pdf->SetAutoPageBreak(TRUE, 5);
        
        // Agregar página
        $pdf->AddPage();
        
        // Estilos CSS para el PDF
        $style = '
            <style>
                .header {
                    text-align: center;
                    margin-bottom: 5px;
                }
                .header h1 {
                    font-size: 12px;
                    font-weight: bold;
                    margin: 2px 0;
                }
                .header h2 {
                    font-size: 10px;
                    margin: 2px 0;
                }
                .header p {
                    font-size: 8px;
                    margin: 2px 0;
                }
                .info-venta {
                    font-size: 9px;
                    margin: 5px 0;
                }
                .info-cliente {
                    font-size: 9px;
                    margin: 5px 0;
                    font-weight: bold;
                }
                .tabla-productos {
                    width: 100%;
                    font-size: 8px;
                    border-collapse: collapse;
                    margin: 5px 0;
                }
                .tabla-productos th {
                    border-bottom: 1px solid #000;
                    text-align: left;
                    padding: 2px;
                    font-weight: bold;
                }
                .tabla-productos td {
                    padding: 2px;
                }
                .total {
                    font-size: 9px;
                    font-weight: bold;
                    text-align: right;
                    margin: 5px 0;
                }
                .footer {
                    text-align: center;
                    font-size: 8px;
                    margin-top: 10px;
                }
                .barcode {
                    text-align: center;
                    margin: 5px 0;
                }
                .divider {
                    border-top: 1px dashed #000;
                    margin: 5px 0;
                }
                .text-center {
                    text-align: center;
                }
                .text-right {
                    text-align: right;
                }
                .text-bold {
                    font-weight: bold;
                }
            </style>
        ';
        
        // Generar código de barras
        $codsalida = genera_ean13($codpedido);
        $barcode = $pdf->serializeTCPDFtagParameters(array($codsalida, 'C39', '', '', 50, 10, 0.4, array('position'=>'C', 'border'=>false, 'padding'=>0, 'fgcolor'=>array(0,0,0), 'bgcolor'=>array(255,255,255), 'text'=>false, 'font'=>'helvetica', 'fontsize'=>8, 'stretchtext'=>4), 'N'));
        
        // Contenido HTML del PDF
        $html = $style . '
            <div class="header">
                <h1>' . htmlspecialchars($razon_emp) . '</h1>
                <h2>' . htmlspecialchars($razon2_emp) . '</h2>
                <p>' . htmlspecialchars($giro_emp) . '</p>
                <p>' . htmlspecialchars($giro2_emp) . '</p>
                <p>' . htmlspecialchars(trim($direc_emp)) . ', ' . htmlspecialchars($comuna_emp) . '</p>
                <p>Teléfono: ' . htmlspecialchars($fonos_emp) . '</p>
                <p>' . htmlspecialchars($web_emp) . '</p>
            </div>
            
            <div class="barcode">
                <tcpdf method="write1DBarcode" params="'.$barcode.'" />
            </div>
            
            <div class="divider"></div>
            
            <div class="info-venta">
                <p><span class="text-bold">COTIZACIÓN:</span> ' . htmlspecialchars($codpedido) . ' <span class="text-right">Fecha: ' . Date("d/m/y") . '</span></p>
                <p><span class="text-bold">Vendedor:</span> ' . htmlspecialchars(substr($nombreusuario, 0, 13)) . ' <span class="text-right">Hora: ' . Date("H:i:s a") . '</span></p>
            </div>
            
            <div class="info-cliente">
                <p>RUT: ' . htmlspecialchars($rut_clie) . '</p>
                <p>' . htmlspecialchars($nombre_clie) . '</p>
            </div>
            
            <table class="tabla-productos">
                <tr>
                    <th>ARTÍCULO</th>
                    <th>CANT</th>
                    <th>VALOR UNIT.</th>
                    <th>VALOR TOTAL</th>
                </tr>
        ';
        
        // Obtener detalles del pedido
        $sel_lineas = " SELECT p.*, a.* ";
        $sel_lineas .= " FROM pedidolinea_$rut_cli as p, articulos_$rut_cli as a";
        $sel_lineas .= " WHERE ";
        $sel_lineas .= " p.codpedido='$codpedido' AND p.codigo=a.codarticulo ORDER BY a.descripcion ASC";
        $rs_lineas = $mysqli->query($sel_lineas);
        $preciototal = 0;
        $iva = 0;
        $preciofinal = 0;
        
        while ($row_lineas = $rs_lineas->fetch_assoc()) {
            $referencia = mb_substr($row_lineas["referencia"], 0, 15, 'UTF-8');
            $descripcion = $row_lineas["descripcion"];
            $cantidad = $row_lineas["cantidad"];
            $pre_iva = $row_lineas["pre_iva"];
            $importe_iva = $row_lineas["importe_iva"];
            $preciototal += $importe_iva;
            
            $html .= '
                <tr>
                    <td>' . htmlspecialchars($referencia . " " . mb_substr($descripcion, 0, 25, 'UTF-8')) . '</td>
                    <td>' . htmlspecialchars(number_format($cantidad, 0, ",", ".")) . '</td>
                    <td>' . htmlspecialchars($simbolomoneda . " " . number_format($pre_iva, 0, ",", ".")) . '</td>
                    <td>' . htmlspecialchars($simbolomoneda . " " . number_format($importe_iva, 0, ",", ".")) . '</td>
                </tr>
            ';
        }
        
        // Calcular totales
        $rs_factura->data_seek(0);
        $row_factura = $rs_factura->fetch_assoc();
        $descuentototal = $row_factura["descuentototal"];
        $mondesc = ($preciototal * (number_format($descuentototal, 0, ",", ".") / 100));
        $subtotal = $preciototal - $mondesc;
        
        $html .= '
            </table>
            
            <div class="divider"></div>
            
            <div class="total">
                <p>TOTAL: ' . htmlspecialchars($simbolomoneda . " " . number_format($preciototal, 0, ",", ".")) . '</p>
            </div>
            
            <div class="divider"></div>
            
            <div class="footer">
                <p>Gracias por su visita</p>
                <p>Desarrollado por FactureMas.cl</p>
            </div>
        ';
        
        // Escribir el contenido HTML en el PDF
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Generar el PDF
//      $pdf->Output('ticket_' . $codpedido . '.pdf', 'I');

		$pdf->Output( $directorio_ws . 'Cotizacion_' . $codpedido . '.pdf', 'F' );
		return( $directorio_ws . 'Cotizacion_' . $codpedido . '.pdf' );
        
        // Cerrar conexión a la base de datos
        $mysqli->close();
    }

    // Función para generar código EAN13 (se mantiene igual que en el código original)
    function genera_ean13($codigoin) {
        $codaux = $codigoin;
        while (strlen($codaux) < 6) {
            $codaux = "0" . $codaux;
        }

        $codigoean13 = "780000" . $codaux;
        $pares = $codigoean13[0] + $codigoean13[2] + $codigoean13[4] + $codigoean13[6] + $codigoean13[8] + $codigoean13[10];
        $impares = $codigoean13[1] + $codigoean13[3] + $codigoean13[5] + $codigoean13[7] + $codigoean13[9] + $codigoean13[11];
        $impares = $impares * 3;
        $total = $impares + $pares;
        $resto = $total % 10;
        if ($resto == 0) {
            $valor = 0;
        } else {
            $valor = 10 - $resto;
        }
        $codigoean13 = $codigoean13 . "" . $valor;

        return $codigoean13;
    }

    // Función paramx (se mantiene igual que en el código original)
    function paramx($empresa, $local, $nombre_parametro, $campo) {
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