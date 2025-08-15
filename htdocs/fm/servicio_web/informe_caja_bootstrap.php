<?php

    include ( "../servicio_web/trae_parametro.php" );

    $fechaFiltro = isset($_GET['fechaFiltro']) ? $_GET['fechaFiltro'] : 0;
    generar_informe_caja_html($fechaFiltro);

    function generar_informe_caja_html($fechainforme) {
        header('Content-type: text/html; charset=utf-8');
        include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

        $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

        session_start();
        $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
        $locempresa = $_SESSION['datos_sesion']['loc_emp'];    
        $nombreusuario = $_SESSION['datos_sesion']['nombreusuario'];    

        if (strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false) {
            $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: /home/usuario/public_html
        } else {
            $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: C:\xampp\htdocs
        }
        $directorio_ws = $directorio_base . "/dte/";

        $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
        $rut_cli = substr($rut_cli, 0, -1);

        // Obtener datos de la empresa
        $razon_emp = paramx($rutempresa, $locempresa, 'RAZONS_PDF', 'valor');            
        $direc_emp = paramx($rutempresa, $locempresa, 'DIRECCION', 'valor');            
        $ciudad_emp = paramx($rutempresa, $locempresa, 'CIUDADORIGEN', 'valor');            
        $fonos_emp = paramx($rutempresa, $locempresa, 'TELEFONOS', 'valor');            
        $nombresucsii_emp = paramx($rutempresa, $locempresa, 'NOMBRE_SUCSII', 'valor');                    

        // Obtener datos del local
        $consulta_loc = "SELECT * FROM locales WHERE borrado = '0' AND rut_emi = '$rutempresa' AND numlocal = $locempresa";
        $resultado_loc = $conn->query($consulta_loc);
        $direccion_loc = $comuna_loc = $celular_loc = '';
        if ($resultado_loc->num_rows > 0) {
            $datos_loc = $resultado_loc->fetch_assoc();
            $direccion_loc = $datos_loc['direccion'];
            $comuna_loc = $datos_loc['comuna'];
            $celular_loc = $datos_loc['celular'];
        }

        // Consulta para movimientos de caja
        $consulta = "SELECT * FROM caja_".$rut_cli." 
                    WHERE DATE(fecha) = '".$fechainforme."' 
                    AND codloc = ".$locempresa." 
                    ORDER BY fecha ASC";
        $resultado = $conn->query($consulta);

        // Totales
        $total_ingresos = $total_egresos = 0;
        $movimientos = [];
        
        if ($resultado->num_rows > 0) {
            while ($movimiento = $resultado->fetch_assoc()) {
                $movimientos[] = $movimiento;
                if (in_array($movimiento['tipodoc'], ['33', '39', '99', '98'])) {
                    $total_ingresos += $movimiento['totciva'];
                } else {
                    $total_egresos += $movimiento['totciva'];
                }
            }
        }

        $total_ingresos=number_format($total_ingresos, 0, '', '.');
        $total_egresos=number_format($total_egresos, 0, '', '.');

        // Calcular saldo final (corrección)
        $saldo_final = intval(str_replace('.', '', $total_ingresos)) - intval(str_replace('.', '', $total_egresos));
        $saldo_final_formatted = number_format($saldo_final, 0, '', '.');

        // Consulta para totales y conteo por forma de pago (corrección)
        $consulta_fp = "SELECT codforp, 
                        SUM(CASE WHEN tipodoc IN ('33', '39', '99', '98') THEN totciva ELSE 0 END) as ingresos,
                        SUM(CASE WHEN tipodoc NOT IN ('33', '39', '99', '98') THEN totciva ELSE 0 END) as egresos,
                        SUM(CASE WHEN tipodoc IN ('33', '39', '99', '98') THEN 1 ELSE 0 END) as cant_ingresos,
                        SUM(CASE WHEN tipodoc NOT IN ('33', '39', '99', '98') THEN 1 ELSE 0 END) as cant_egresos
                        FROM caja_".$rut_cli." 
                        WHERE DATE(fecha) = '".$fechainforme."' 
                        AND codloc = ".$locempresa." 
                        GROUP BY codforp 
                        ORDER BY codforp";
        $resultado_fp = $conn->query($consulta_fp);
        $formas_pago = [];
        $totales_fp = ['ingresos' => 0, 'egresos' => 0];
        while ($fp = $resultado_fp->fetch_assoc()) {
            $formas_pago[$fp['codforp']] = [
                'ingresos' => number_format($fp['ingresos'], 0, '', '.'),
                'egresos' => number_format($fp['egresos'], 0, '', '.'),
                'cant_ingresos' => $fp['cant_ingresos'],  // Agregar esta línea
                'cant_egresos' => $fp['cant_egresos']     // Agregar esta línea
            ];
            $totales_fp['ingresos'] += $fp['ingresos'];
            $totales_fp['egresos'] += $fp['egresos'];
        }

        // Totales generales
        $total_ingresos_count = 0;
        $total_egresos_count = 0;

        foreach ($formas_pago as $codfp => $fp) {
            $total_ingresos_count += $fp['cant_ingresos'];
            $total_egresos_count += $fp['cant_egresos'];
        }

        // Generar HTML
        $html = <<<HTML
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Informe de Caja - $fechainforme</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, sans-serif; }
            body { background: #f5f7fa; color: #333; line-height: 1.5; padding: 10px; }
            .informe { max-width: 100%; background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
            .header { background: #2c3e50; color: white; padding: 15px; text-align: center; }
            .header h1 { font-size: 20px; font-weight: 600; margin-bottom: 5px; }
            .header p { font-size: 17px; opacity: 0.9; }
            .empresa { padding: 15px; border-bottom: 1px solid #eee; text-align: center; }
            .empresa h2 { font-size: 18px; font-weight: 600; color: #2c3e50; margin-bottom: 3px; }
            .empresa p { font-size: 13px; color: #666; }
            .resumen { padding: 15px; }
            .resumen h3 { font-size: 15px; color: #2c3e50; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
            .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
            .total-row.total-final { font-weight: 600; border-top: 1px solid #eee; margin-top: 5px; }
            .movimientos { padding: 0 15px; }
            .movimiento { border-bottom: 1px solid #f0f0f0; padding: 10px 0; }
            .movimiento:last-child { border-bottom: none; }
            .mov-header { display: flex; justify-content: space-between; font-weight: 500; margin-bottom: 3px; }
            .mov-detalle { display: flex; justify-content: space-between; font-size: 13px; color: #666; }
            .fp-item { display: flex; justify-content: space-between; padding: 8px 0; }
            .footer { padding: 15px; text-align: center; font-size: 12px; color: #999; border-top: 1px solid #eee; }
            .badge { display: inline-block; padding: 2px 6px; border-radius: 4px; font-size: 12px; }
            .badge-ingreso { background: #27ae60; color: white; }
            .badge-egreso { background: #e74c3c; color: white; }
            .moneda::before { content: '$'; }

            .moneda {
                font-family: monospace;
                font-size: 1.0em; /* Tamaño aumentado */
            }
            .ingreso {
                color: #27ae60; /* Verde para ingresos */
                font-weight: 500;
            }
            .egreso {
                color: #e74c3c; /* Rojo para egresos */
                font-weight: 500;
            }

            /* Agregar al CSS existente */
            .movimiento:nth-child(odd) {
                background-color: #f9f9f9; /* Color tenue para filas impares */
                background-color:rgb(250, 247, 239); /* Color tenue para filas impares */
            }
            .movimiento:nth-child(even) {
                background-color: #ffffff; /* Color base para filas pares */
            }
            .movimiento {
                transition: background-color 0.3s ease; /* Efecto suave al pasar el mouse */
            }
            .movimiento:hover {
                background-color:rgb(151, 187, 227); /* Color al pasar el mouse */
            }

            .fp-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
                font-size: 14px;
            }

            .fp-table th {
                background-color: #2c3e50;
                color: white;
                padding: 8px;
                text-align: left;
            }

            .fp-table td {
                padding: 8px;
                border-bottom: 1px solid #eee;
            }

            .fp-table tr:nth-child(even) {
                background-color: #f9f9f9;
            }

            .fp-table .moneda {
                text-align: right;
                font-family: monospace;
            }

            .fp-table .text-center {
                text-align: center;
            }

            .fp-totals {
                font-weight: bold;
                background-color: #f0f0f0 !important;
            }
           
            .formas-pago { padding: 15px; margin-top: 10px; }

            /* Si usas Bootstrap: */
            .text-right {
                text-align: right;
            }

            /* Si usas CSS personalizado: */
            .fp-table th.text-right {
                text-align: right;
            }
            
        </style>
    </head>
    <body>
        <div class="informe">
            <div class="header">
                <h1>INFORME DE CAJA</h1>
                <p>$fechainforme • $nombreusuario</p>
            </div>
            
            <div class="empresa">
                <h2>$razon_emp</h2>
                <p>$direccion_loc, $comuna_loc</p>
                <p>$celular_loc</p>
            </div>
           
            <div class="movimientos">
                <h3>MOVIMIENTOS ({$resultado->num_rows})</h3>
    HTML;

        $contador = 0;
        foreach ($movimientos as $mov) {
            $hora = date('H:i', strtotime($mov['fecha']));
            $tipo = in_array($mov['tipodoc'], ['33', '39', '99', '98']) ? 'ingreso' : 'egreso';
            $badge = $tipo == 'ingreso' ? '<span class="badge badge-ingreso">Ingreso</span>' : '<span class="badge badge-egreso">Egreso</span>';
            
            $totoform=number_format($mov['totciva'], 0, '', '.');
            $filaClase = ($contador % 2 == 0) ? 'fila-par' : 'fila-impar';
            $contador++;

            $html .= <<<HTML
                <div class="movimiento $filaClase">
                    <div class="mov-header">
                        <span>$hora • Doc {$mov['tipodoc']}-{$mov['numdoc']}</span>
                        $badge
                    </div>
                    <div class="mov-detalle">
                        <span>{$mov['rznsoc']}</span>
                        <span class="moneda">{$totoform}</span>
                    </div>
                </div>
            HTML;
        }

        $html .= <<<HTML
            </div>

            <div class="formas-pago">
                <h3>RESUMEN GENERAL</h3>
                <div class="total-row">
                    <span>Total Ingresos:</span>
                    <span class="moneda ingreso">{$total_ingresos}</span>
                </div>
                <div class="total-row">
                    <span>Total Egresos:</span>
                    <span class="moneda egreso">{$total_egresos}</span>
                </div>
                <div class="total-row total-final">
                    <span>Saldo Final:</span>
                    <span class="moneda">{$saldo_final_formatted}</span>
                </div>
            </div>
            
            <div class="formas-pago">
                <h3>FORMAS DE PAGO</h3>
                <table class="fp-table">
                    <thead>
                        <tr>
                            <th>F. de Pago</th>
                            <th class="text-center">+</th>
                            <th class="text-center">-</th>
                            <th class="text-right">Ingresos</th>
                            <th class="text-right">Gastos</th>
                        </tr>
                    </thead>
                    <tbody>
        HTML;

        foreach ($formas_pago as $codfp => $fp) {
            $nombre_fp = obtenerNombreFormaPago($codfp);
            $html .= <<<HTML
                                <tr>
                                    <td>{$nombre_fp}</td>
                                    <td class="text-center">{$fp['cant_ingresos']}</td>
                                    <td class="text-center">{$fp['cant_egresos']}</td>
                                    <td class="moneda ingreso">{$fp['ingresos']}</td>
                                    <td class="moneda egreso">{$fp['egresos']}</td>
                                </tr>
        HTML;
        }

        $total_ingresos_count = array_sum(array_column($formas_pago, 'cant_ingresos'));
        $total_egresos_count = array_sum(array_column($formas_pago, 'cant_egresos'));

        $fechaGeneracion = date('d/m/Y H:i');
        $html .= <<<HTML
                        <tr class="fp-totals">
                            <td>TOTALES</td>
                            <td class="text-center">{$total_ingresos_count}</td>
                            <td class="text-center">{$total_egresos_count}</td>
                            <td class="moneda ingreso">{$total_ingresos}</td>
                            <td class="moneda egreso">{$total_egresos}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
    </body>
    </html>
    HTML;
    
        // Guardar como archivo HTML descargable
        $archivo_html = $directorio_ws."CAJA_".$rutempresa.'_'.date('Ymd_His').'.html';
        if ( file_exists( $archivo_html ) ) {
            unlink($archivo_html);
        }
        file_put_contents( $archivo_html, $html );
    
        // Opción 1: Mostrar en el navegador
        echo $html;

        // Opción 2: Descargar como archivo
        /*   
            header('Content-Description: File Transfer');
            header('Content-Type: text/html');
            header('Content-Disposition: attachment; filename="'.basename($archivo_html).'"');
            header('Content-Length: ' . filesize($archivo_html));
            readfile($archivo_html);
            exit;
        */ 

    }

    // Función auxiliar (la misma que en tu código original)
    function obtenerNombreFormaPago($codforp) {
        $formas_pago = [
            1 => 'EFECTIVO',
            2 => 'T.DÉBITO',
            3 => 'T.CRÉDITO',
            4 => 'TRANSFER.',
            5 => 'CHEQUE',
            6 => 'CREDITO',
        ];
        return $formas_pago[$codforp] ?? 'FORMA PAGO '.$codforp;
    }

?>