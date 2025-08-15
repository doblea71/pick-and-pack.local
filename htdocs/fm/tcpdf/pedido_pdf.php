<?php
function imprime_ticket_pdf($codpedido, $copias = 1) {
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");    
    session_start();
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];    
    $nombreusuario = $_SESSION['datos_sesion']['nombreusuario']; 

//  $directorio_ws = dirname($_SERVER['DOCUMENT_ROOT'])."/public_html/dte/"; 

    if (strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false) {
        $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: /home/usuario/public_html
    } else {
        $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: C:\xampp\htdocs
    }
    $directorio_ws = $directorio_base . "/dte/";    
    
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
    $razon_emp = paramxppdf("$rutempresa", $locempresa, 'RAZONS_PDF', 'valor');            
    $razon2_emp = paramxppdf("$rutempresa", $locempresa, 'RAZONS_PDF2', 'valor');            
    $giro_emp = paramxppdf("$rutempresa", $locempresa, 'GIROE_PDF', 'valor');            
    $giro2_emp = paramxppdf("$rutempresa", $locempresa, 'GIROE_PDF2', 'valor');                
    $direc_emp = paramxppdf("$rutempresa", $locempresa, 'DIRECCION', 'valor');            
    $comuna_emp = paramxppdf("$rutempresa", $locempresa, 'COMUNAORIGEN', 'valor');            
    $fonos_emp = paramxppdf("$rutempresa", $locempresa, 'TELEFONOS', 'valor');            
    $web_emp = paramxppdf("$rutempresa", $locempresa, 'WEB', 'valor');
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
    
    // Incluir TCPDF
    include('tcpdf.php');
    
    // PRIMERA PASADA: Calcular altura necesaria
    $pdf_temp = new TCPDF('P', 'mm', array(80, 1000), true, 'UTF-8', false);
    $pdf_temp->SetMargins(1, 5, 1);
    $pdf_temp->SetAutoPageBreak(false);
    $pdf_temp->AddPage();
    $pdf_temp->SetFont('helvetica', '', 9);
    
    // --- CONTENIDO TEMPORAL PARA CALCULAR ALTURA ---
    
    $pdf_temp->SetFont('helvetica', 'B', 11);
    $pdf_temp->Cell(0, 4, 'RUT: '.$rutempresa, 0, 1, 'C');
    $pdf_temp->Cell(0, 4, $razon_emp, 0, 1, 'C', 0, '', 0, false, 'T', 'T');
    $pdf_temp->Cell(0, 4, $razon2_emp, 0, 1, 'C');
    $pdf_temp->SetFont('helvetica', '', 9);
    $pdf_temp->Ln(1);

    $pdf_temp->Cell(0, 4, $giro_emp.' '.$giro2_emp, 0, 1, 'C');
    $pdf_temp->Cell(0, 4, trim($direc_emp).', '.$comuna_emp, 0, 1, 'C');
    $pdf_temp->Ln(2);
    $pdf_temp->Cell(0, 4, 'Cel: '.$fonos_emp, 0, 1, 'C');
    $pdf_temp->Cell(0, 4, 'Mail: '.$web_emp, 0, 1, 'C');
    
    // Línea divisoria
    $pdf_temp->Line(1, $pdf_temp->GetY(), 79, $pdf_temp->GetY());
    $pdf_temp->Ln(2);
    
    // Info venta
    $pdf_temp->SetFont('helvetica', 'B', 9);
    $pdf_temp->Cell(25, 4, 'COTIZACIÓN :', 0, 0);
    $pdf_temp->Cell(0, 4, $codpedido, 0, 1);
    $pdf_temp->SetFont('helvetica', '', 9);
    $pdf_temp->Cell(25, 4, 'FECHA      :', 0, 0);
    $pdf_temp->Cell(0, 4, Date("d-m-Y H:i:s"), 0, 1);
    $pdf_temp->Cell(25, 4, 'VENDEDOR   :', 0, 0);
    $pdf_temp->Cell(0, 4, substr($nombreusuario, 0, 20), 0, 1);
    $pdf_temp->Ln(2);
    
    // Info cliente
    $pdf_temp->SetFont('helvetica', '', 9);
    $pdf_temp->Cell(0, 4,  'CLIENTE   : '.$rut_clie, 0, 1);
    $pdf_temp->Cell(0, 4, $nombre_clie, 0, 1);
    $pdf_temp->SetFont('helvetica', '', 9);
    $pdf_temp->Ln(2);

    // Línea divisoria
    $pdf_temp->Line(1, $pdf_temp->GetY(), 79, $pdf_temp->GetY());
    $pdf_temp->Ln(2);
    
    // Cabecera tabla productos
    $pdf_temp->Cell(35, 4, 'PRODUCTO', 0, 0);
    $pdf_temp->Cell(12, 4, 'CANTIDAD', 0, 0, 'R');
    $pdf_temp->Cell(16, 4, 'PRECIO', 0, 0, 'R');
    $pdf_temp->Cell(16, 4, 'TOTAL', 0, 1, 'R');
    $pdf_temp->Ln(2);
    $pdf_temp->Line(1, $pdf_temp->GetY(), 79, $pdf_temp->GetY());
    $pdf_temp->Ln(2);

    // Productos
    $sel_lineas = "SELECT p.*, a.* FROM pedidolinea_$rut_cli as p, articulos_$rut_cli as a 
                  WHERE p.codpedido='$codpedido' AND p.codigo=a.codarticulo ORDER BY a.descripcion ASC";
    $rs_lineas = $mysqli->query($sel_lineas);
    $preciototal = 0;
    $numlinea = 1;
    
    while ($row_lineas = $rs_lineas->fetch_assoc()) {
        $referencia = mb_substr($row_lineas["referencia"], 0, 15, 'UTF-8');
        $descripcion = mb_substr($row_lineas["descripcion"], 0, 40, 'UTF-8');
        $cantidad = $row_lineas["cantidad"];
        $pre_iva = $row_lineas["pre_iva"];
        $importe_iva = $row_lineas["importe_iva"];
        $preciototal += $importe_iva;
        
        $pdf_temp->SetFont('helvetica', 'B', 8);
        $pdf_temp->Cell(70, 4, "($numlinea) ".trim($referencia).' - '.$descripcion, 0, 1);
        $pdf_temp->SetFont('helvetica', '', 8);
        $pdf_temp->Cell(30, 4, '', 0, 0);
        $pdf_temp->Cell(15, 4, number_format($cantidad, 2, ",", "."), 0, 0, 'R');
        $pdf_temp->Cell(16, 4, $simbolomoneda.' '.number_format($pre_iva, 0, ",", "."), 0, 0, 'R');
        $pdf_temp->Cell(18, 4, $simbolomoneda.' '.number_format($importe_iva, 0, ",", "."), 0, 1, 'R');
        $pdf_temp->Ln(1.5);
        $numlinea++;
    }
    
    // Calcular totales
    $mondesc = ($preciototal * ($descuentototal / 100));
    $subtotal = $preciototal - $mondesc;
    
    // Línea divisoria
    $pdf_temp->Line(1, $pdf_temp->GetY(), 79, $pdf_temp->GetY());
    $pdf_temp->Ln(2);
    
    // Totales
    $pdf_temp->SetFont('helvetica', 'B', 10);
    $pdf_temp->Cell(60, 5, 'TOTAL C/IVA:', 0, 0, 'R');
    $pdf_temp->Cell(19, 5, $simbolomoneda.' '.number_format($preciototal, 0, ",", "."), 0, 1, 'R');
    $pdf_temp->SetFont('helvetica', '', 9);
    $pdf_temp->Ln(2);
    
    // Línea divisoria
    $pdf_temp->Line(1, $pdf_temp->GetY(), 79, $pdf_temp->GetY());
    $pdf_temp->Ln(3);
    
    // Pie de página
    $pdf_temp->SetFont('helvetica', '', 7);
    $pdf_temp->Cell(0, 4, 'Gracias por su preferencia', 0, 1, 'C');
    $pdf_temp->Cell(0, 4, 'Desarrollado por www.facturemas.cl', 0, 1, 'C');
    
    // Obtener altura final
    $alto_necesario = $pdf_temp->GetY() + 10;
    unset($pdf_temp);
    
    // SEGUNDA PASADA: PDF final con tamaño exacto
    $pdf = new TCPDF('P', 'mm', array(80, $alto_necesario), true, 'UTF-8', false);
    $pdf->SetCreator('FactureMas.cl');
    $pdf->SetAuthor('FactureMas.cl');
    $pdf->SetTitle('Ticket de Venta - '.$codpedido);
    $pdf->SetMargins(1, 5, 1);
    $pdf->SetHeaderMargin(0);
    $pdf->SetFooterMargin(0);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetAutoPageBreak(false);
    $pdf->AddPage();
    
    // --- REPETIR CONTENIDO EN PDF FINAL ---
    
    // Encabezado
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 4, 'RUT: '.$rutempresa, 0, 1, 'C');
    $pdf->Cell(0, 4, $razon_emp, 0, 1, 'C', 0, '', 0, false, 'T', 'T');
    $pdf->Cell(0, 4, $razon2_emp, 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Ln(1);

    $pdf->Cell(0, 4, $giro_emp, 0, 1, 'C');
    $pdf->Cell(0, 4, $giro2_emp, 0, 1, 'C');
    $pdf->Ln(2);
    $pdf->Cell(0, 4, trim($direc_emp).', '.$comuna_emp, 0, 1, 'C');
    $pdf->Cell(0, 4, 'Cel: '.$fonos_emp, 0, 1, 'C');
    $pdf->Cell(0, 4, 'Mail: '.$web_emp, 0, 1, 'C');
    $pdf->Ln(2);
    
    // Línea divisoria
    $pdf->Line(1, $pdf->GetY(), 79, $pdf->GetY());
    $pdf->Ln(2);
    
    // Info venta
    $pdf->SetFont('helvetica', 'B', 9);
    $pdf->Cell(25, 4, 'COTIZACIÓN :', 0, 0);
    $pdf->Cell(0, 4, $codpedido, 0, 1);
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(25, 4, 'FECHA      :', 0, 0);
    $pdf->Cell(0, 4, Date("d-m-Y H:i:s"), 0, 1);
    $pdf->Cell(25, 4, 'VENDEDOR   :', 0, 0);
    $pdf->Cell(0, 4, substr($nombreusuario, 0, 20), 0, 1);
    $pdf->Ln(2);
    
    // Info cliente
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 4, 'CLIENTE     : '.$rut_clie, 0, 1);
    $pdf->Cell(0, 4, $nombre_clie, 0, 1);
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Ln(2);
    
    // Línea divisoria
    $pdf->Line(1, $pdf->GetY(), 79, $pdf->GetY());
    $pdf->Ln(2);
    
    // Cabecera tabla productos
    $pdf->Cell(35, 4, 'PRODUCTO', 0, 0);
    $pdf->Cell(12, 4, 'CANTIDAD', 0, 0, 'R');
    $pdf->Cell(16, 4, 'PRECIO', 0, 0, 'R');
    $pdf->Cell(16, 4, 'TOTAL', 0, 1, 'R');
    $pdf->Ln(2);
    $pdf->Line(1, $pdf->GetY(), 79, $pdf->GetY());
    $pdf->Ln(2);
    
    $numlinea=1;
    // Productos
    $rs_lineas->data_seek(0); // Reiniciar puntero para segunda pasada
    while ($row_lineas = $rs_lineas->fetch_assoc()) {
        $referencia = mb_substr($row_lineas["referencia"], 0, 15, 'UTF-8');
        $descripcion = mb_substr($row_lineas["descripcion"], 0, 40, 'UTF-8');
        
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(70, 4, "($numlinea) ".trim($referencia).' - '.$descripcion, 0, 1);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(30, 4, '', 0, 0);
        $pdf->Cell(15, 4, number_format($row_lineas["cantidad"], 2, ",", "."), 0, 0, 'R');
        $pdf->Cell(16, 4, $simbolomoneda.' '.number_format($row_lineas["pre_iva"], 0, ",", "."), 0, 0, 'R');
        $pdf->Cell(18, 4, $simbolomoneda.' '.number_format($row_lineas["importe_iva"], 0, ",", "."), 0, 1, 'R');
        $pdf->Ln(1.5);
        $numlinea++;
    }
    
    // Línea divisoria
    $pdf->Line(1, $pdf->GetY(), 79, $pdf->GetY());
    $pdf->Ln(2);
    
    // Totales
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(60, 5, 'TOTAL C/IVA:', 0, 0, 'R');
    $pdf->Cell(19, 5, $simbolomoneda.' '.number_format($preciototal, 0, ",", "."), 0, 1, 'R');
    $pdf->Ln(2);
    
    // Línea divisoria
    $pdf->Line(1, $pdf->GetY(), 79, $pdf->GetY());
    $pdf->Ln(3);
    
    // Pie de página
    $pdf->SetFont('helvetica', '', 7);
    $pdf->Cell(0, 4, 'Gracias por su preferencia', 0, 1, 'C');
    $pdf->Cell(0, 4, 'Desarrollado por www.facturemas.cl', 0, 1, 'C');
    
    // Generar PDF
    $pdf->Output( $directorio_ws.'Cotizacion_'.$rut_cli.'_'.$codpedido.'_.pdf', 'F' );
    return $directorio_ws.'Cotizacion_'.$rut_cli.'_'.$codpedido.'_.pdf';
    
    $mysqli->close();
}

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

// Función paramxppdf (se mantiene igual que en el código original)
function paramxppdf($empresa, $local, $nombre_parametro, $campo) {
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