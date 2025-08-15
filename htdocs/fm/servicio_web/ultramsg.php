<?php

    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");
    include("trae_parametro.php");
    include("envia_wsapp.php");

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
    $RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];

    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);    

    $celular=paramx( "$rut_emis", $loc_emp, 'TELEFONOS', 'valor');

    if (strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false) {
        $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: /home/usuario/public_html
    } else {
        $directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: C:\xampp\htdocs
    }
    $directorio_99 = $directorio_base . "/dte/";

	$directorio_39 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rut_emis/39/"; 
    $directorio_33 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rut_emis/33/"; 
    $directorio_61 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rut_emis/61/"; 
    $directorio_52 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rut_emis/52/"; 

    $folio = isset($_GET['folio']) ? $_GET['folio'] : null;
    $tipodte = isset($_GET['tipodte']) ? $_GET['tipodte'] : null;
    $whatsapp = isset($_GET['whatsapp']) ? $_GET['whatsapp'] : null;

    $fechaFiltro = isset($_GET['fechaFiltro']) ? $_GET['fechaFiltro'] : '';
    $CelEnvio = isset($_GET['CelEnvio']) ? $_GET['CelEnvio'] : '';

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    //======================================
	//   	     SE BUSCA EL DTE
	//======================================
    if ( $tipodte==88 ) {
        $directorioa=$directorio_99; 
    }

    if ( $tipodte==39 ) {
        $consulta = "SELECT *  
            FROM facturas_$rut_cli 
            WHERE tipodte = $tipodte 
            AND boleta = $folio
            AND rut_emi = '$rut_emis' 
            AND loc_emi = $loc_emp
        ";         
        $directorioa=$directorio_39; 
        $resultado = $conn->query($consulta);
        if ($resultado->num_rows > 0) {
            $lafila = $resultado->fetch_assoc();
            $tipodte = $lafila["tipodte"];
            $fecha = $lafila["fecha"];
            $codfactura = $lafila["codfactura"];
            $codcliente = $lafila["codcliente"];
        }
    }

    if ( $tipodte==99 ) {
        $consulta = "SELECT *  
            FROM pedidos_$rut_cli 
            WHERE 
                codpedido = $folio AND
                rut_emi = '$rut_emis' AND
                loc_emi = $loc_emp
        ";         
        $directorioa=$directorio_99; 
        $resultado = $conn->query($consulta);
        if ($resultado->num_rows > 0) {
            $lafila = $resultado->fetch_assoc();
            $tipodte = 99;
            $fecha = $lafila["fecha"];
            $codfactura = $lafila["codpedido"];
            $codcliente = $lafila["codcliente"];
        }
    }

    if ( $tipodte==33 ) {
        $consulta = "SELECT *  
            FROM facturas_$rut_cli 
            WHERE tipodte = $tipodte 
            AND numfacturaimpresa = $folio
            AND rut_emi = '$rut_emis' 
            AND loc_emi = '$loc_emp'
        ";         
        $directorioa=$directorio_33; 
        $resultado = $conn->query($consulta);
        if ($resultado->num_rows > 0) {
            $lafila = $resultado->fetch_assoc();
            $tipodte = $lafila["tipodte"];
            $fecha = $lafila["fecha"];
            $codfactura = $lafila["codfactura"];
            $codcliente = $lafila["codcliente"];
        }
    }

    if ( $tipodte==61 ) {
        $consulta = "
            SELECT *  
            FROM ncred_$rut_cli 
            WHERE 
                tipodte = $tipodte AND 
                numdocimpreso = $folio AND
				loc_emi = '$loc_emp'
        ";         
        $directorioa=$directorio_61; 
        $resultado = $conn->query($consulta);
        if ($resultado->num_rows > 0) {
            $lafila = $resultado->fetch_assoc();
            $tipodte = $lafila["tipodte"];
            $fecha = $lafila["fecha"];
            $codfactura = $lafila["codfactura"];
            $codcliente = $lafila["codcliente"];
        }
    }

    if ( $tipodte==52 ) {
        $consulta = "
            SELECT *  
            FROM guias_$rut_cli 
            WHERE 
                tipodte = $tipodte AND 
                numdocimpreso = $folio AND
				loc_emi = '$loc_emp'
        ";         
        $directorioa=$directorio_52; 
        $resultado = $conn->query($consulta);
        if ($resultado->num_rows > 0) {
            $lafila = $resultado->fetch_assoc();
            $tipodte = $lafila["tipodte"];
            $fecha = $lafila["fecha"];
            $codfactura = $lafila["coddoc"];
            $codcliente = $lafila["codcliente"];
        }
    }

    $consulta = " SELECT *  
        FROM clientes_$rut_cli 
        WHERE codcliente = $codcliente 
    ";         
	$resultado = $conn->query($consulta);
	if ($resultado->num_rows > 0) {
		$lafila = $resultado->fetch_assoc();
		$telefono = $lafila["telefono"];
		$nombrecli = $lafila["nombre"];
	}

    if ( $tipodte==88 ) {

        $archivoOrigen = obtenerNombreArchivoMasReciente( $directorioa, $rut_emis );
        if ( file_exists( $directorioa.$archivoOrigen )) {
            $response = envia_whatsapp( $archivoOrigen, $RznSocialEmisor, $CelEnvio, $RznSocialEmisor, $CelEnvio );
        }

    }

    function obtenerNombreArchivoMasReciente( $directorio, $rutEmpresa ) {
        $patron = $directorio . "CAJA_{$rutEmpresa}_*.html";
        $archivos = glob($patron);
        
        if (empty($archivos)) {
            return null;
        }
        // Ordenar por nombre (que contiene la fecha y hora)
        rsort($archivos);
        // Obtener solo el nombre del archivo (sin la ruta)
        return basename($archivos[0]);
    }

    if ( $tipodte==99 ) {
        $cotiza_tipo=paramx( "$rut_emis", $loc_emp, 'cotiza_tipo', 'valor');
        if ( $cotiza_tipo == 'NOEXISTE' || $cotiza_tipo == '0' ) {
            $archivoOrigen = 'Cotizacion_'.$rut_cli.'_'.$folio.'_.pdf';
        }
        if ( $cotiza_tipo == '1' ) {
            $archivoOrigen = 'Cotizacion_'.$rut_cli.'_'.$folio.'_.html';
        }
        if ( file_exists( $directorioa.$archivoOrigen )) {
            $response = envia_whatsapp( $archivoOrigen, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        } else {
            if ( $cotiza_tipo == 'NOEXISTE' || $cotiza_tipo == '0' ) {
                include( "../tcpdf/pedido_pdf.php" );
                $archivo = imprime_ticket_pdf( $folio, 1 );		
            }
            if ( $cotiza_tipo == '1' ) {
                include( "pedido_bootstrap.php" );
                $archivo = imprime_ticket_bootstrap( $folio );	
            }
        }
        $response = envia_whatsapp( $archivoOrigen, $nombrecli, $telefono, $RznSocialEmisor, $celular );
    }

    if ( $tipodte==33 ) {
        $archivoOrigen = 'DTE_'.$tipodte.'_'.$folio.'_'.$fecha.'.xml';
        if ( file_exists( $directorioa.$archivoOrigen )) {
            $archivoDestino = $directorio_99.$archivoOrigen;
            copy( $directorioa.$archivoOrigen, $archivoDestino );
            $response = envia_whatsapp( $archivoOrigen, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        }

        $archivoOrigenPdf = $rut_cli.'_'.$tipodte.'_'.$folio.'.pdf';
        if ( file_exists( $directorio_99.$archivoOrigenPdf ) ) {
            $response = envia_whatsapp( $archivoOrigenPdf, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        } else {
            include( "../tcpdf/genera_pdf417.php" );
            $archivo = genera_dte_pdf( $folio, $ambiente_ejecucion );
            $response = envia_whatsapp( $archivoOrigenPdf, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        }
    }

    if ( $tipodte==39 ) {
        $archivoOrigen = 'DTE_'.$tipodte.'_'.$folio.'_'.$fecha.'.xml';
        if ( file_exists( $directorioa.$archivoOrigen )) {
            $archivoDestino = $directorio_99.$archivoOrigen;
            copy( $directorioa.$archivoOrigen, $archivoDestino );
            $response = envia_whatsapp( $archivoOrigen, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        }
    }

    if ( $tipodte==61 ) {
        $archivoOrigen = 'DTE_'.$tipodte.'_'.$folio.'_'.$fecha.'.xml';
        if ( file_exists( $directorioa.$archivoOrigen )) {
            $archivoDestino = $directorio_99.$archivoOrigen;
            copy( $directorioa.$archivoOrigen, $archivoDestino );
            $response = envia_whatsapp( $archivoOrigen, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        }

        $archivoOrigenPdf = $rut_cli.'_'.$tipodte.'_'.$folio.'.pdf';
        if ( file_exists( $directorio_99.$archivoOrigenPdf ) ) {
            $response = envia_whatsapp( $archivoOrigenPdf, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        } else {
            include( "../tcpdf/genera_pdf417_61.php" );
            $archivo = genera_dte_pdf61( $folio, $ambiente_ejecucion );
            $response = envia_whatsapp( $archivoOrigenPdf, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        }
    }

    if ( $tipodte==52 ) {
        $archivoOrigen = 'DTE_'.$tipodte.'_'.$folio.'_'.$fecha.'.xml';
        if ( file_exists( $directorioa.$archivoOrigen )) {
            $archivoDestino = $directorio_99.$archivoOrigen;
            copy( $directorioa.$archivoOrigen, $archivoDestino );
            $response = envia_whatsapp( $archivoOrigen, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        }

        $archivoOrigenPdf = $rut_cli.'_'.$tipodte.'_'.$folio.'.pdf';
        if ( file_exists( $directorio_52.$archivoOrigenPdf ) ) {
            $response = envia_whatsapp( $archivoOrigenPdf, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        } else {
            include( "../tcpdf/genera_pdf417_52.php" );
            $archivo = genera_dte_pdf( $folio, $ambiente_ejecucion );
            $response = envia_whatsapp( $archivoOrigenPdf, $nombrecli, $telefono, $RznSocialEmisor, $celular );
        }
    }

/*
    $paraeliminar=$directorio_99.$archivo;
    if ($err) {
        echo $err;
    } else {
        if (file_exists($paraeliminar)) {
            if (is_file($paraeliminar)) {
     //           unlink($paraeliminar);
            }
        }
    }
*/

?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Enviar DTE por Whatsapp</title>

        <!-- Bootstrap 5 -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <script src="../js/bootstrap.bundle.min.js"></script>

        <style>
            /* Colores principales */
            .alert-success {
                background-color: #0A74DA; /* Azul Eléctrico */
                color: #F9F9F9; /* Blanco */
                border-color: #0A74DA;
            }

            .alert-danger {
                background-color: #FF8C00; /* Naranja */
                color: #F9F9F9; /* Blanco */
                border-color: #FF8C00;
            }

            /* Botón de cerrar */
            .btn-secondary {
                background-color: #333333; /* Gris Oscuro */
                color: #F9F9F9; /* Blanco */
                border-color: #333333;
            }

            .btn-secondary:hover {
                background-color: #555555; /* Gris más claro */
                border-color: #555555;
            }
        </style>
    </head>
    <body>
        <!-- Modal de Bootstrap -->
        <div class="modal fade" id="respuestaModal" tabindex="-1" aria-labelledby="respuestaModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="respuestaModalLabel">Respuesta Servicio envio WhatSapp</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Aquí se mostrará la respuesta -->
                        <div id="respuestaContenido"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick='window.close();' data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function mostrarRespuesta(response) {
                // Parsear la respuesta JSON
                const respuesta = JSON.parse(response);

                // Seleccionar el contenido del modal
                const contenido = document.getElementById('respuestaContenido');

                // Verificar si la respuesta es exitosa o no
                if (respuesta.sent === "true") {
                    // Respuesta exitosa
                    contenido.innerHTML = `
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">¡Éxito!</h4>
                            <p>${respuesta.message}</p>
                            <hr>
                            <p class="mb-0">ID: ${respuesta.id}</p>
                        </div>
                    `;
                } else {
                    // Respuesta de error
                    contenido.innerHTML = `
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">¡Error!</h4>
                            <p>${respuesta.message}</p>
                        </div>
                    `;
                }

                // Mostrar el modal
                const modal = new bootstrap.Modal(document.getElementById('respuestaModal'));
                modal.show();
            }

            // Ejecutar después de que la página haya cargado
            window.onload = function() {
                <?php
                if (isset($response)) {
                    echo "mostrarRespuesta('$response');";
                }
                ?>
            };

        </script>
    </body>
</html>