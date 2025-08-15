<?php

    session_start();
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];
    $idusuario = $_SESSION['datos_sesion']['idusuario'];

    include ( "../servicio_web/trae_parametro.php" );
    $ambiente_ejecucion = paramx( "$rutempresa", $locempresa,'AMBIENTE', 'valor');

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Caja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --electric-blue: #0A74DA;
            --orange: #FF8C00;
            --white: #F9F9F9;
            --dark-gray: #333333;
            --light-gray: #DDDDDD;
        }
        
        /* Eliminar scroll horizontal global */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        /* Contenedor principal */
        .container-fluid {
            width: 100vw;
            height: 100vh;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        /* Header fijo */
        .header-caja {
            background-color: var(--light-gray);
            padding: 1rem;
            border-bottom: 2px solid var(--electric-blue);
            flex-shrink: 0;
        }
        
        /* Contenedor de tabla (scroll vertical único) */
        .contenedor-tabla {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            width: 100%;
            padding: 0 15px;
        }
        
        /* Tabla ajustada al 100% */
        .tabla-ajustada {
            width: 100% !important;
            max-width: 100% !important;
            table-layout: auto;
            margin: 0;
        }
        
        /* Celdas con texto truncado */
        .celda-truncada {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* Botones */
        .btn-primary {
            background-color: var(--electric-blue);
            border: none;
        }
        
        .btn-warning {
            background-color: var(--orange);
            border: none;
        }

        #formMontoInicial {
            transition: all 0.3s ease;
        }

        #montoInicial[readonly] {
            background-color: #f8f9fa;
            border-color: #ddd;
        }

        /* Espaciado general */
        .header-caja {
            padding: 1.2rem !important;
        }

        /* Espaciado entre elementos del grupo */
        .gap-2 {
            gap: 0.8rem;
        }

        /* Input con margen derecho */
        #montoInicial {
            margin-right: 0.5rem;
        }

        /* Responsive para móviles */
        @media (max-width: 768px) {
            .flex-wrap {
                flex-wrap: wrap !important;
            }
            
            #formMontoInicial {
                margin-top: 0.8rem;
                width: 100%;
            }
        }

    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <!-- Sección Top: Apertura/Cierre -->
        <div class="header-caja">
            <div class="row align-items-center">
                <div class="col-md-10">
                    <h4 class="mb-3">Estado de Caja: <span id="estadoCaja">Cerrada</span></h4>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <!-- Botones principales con margen derecho -->
                        <button id="abrirCajaBtn" class="btn btn-primary me-3" >Abrir Caja</button>
                        <button id="btnCerrarCaja" class="btn btn-warning me-3" >Cerrar Caja</button>
                        
                        <!-- Grupo de monto inicial con espacios internos -->
                        <div id="formMontoInicial" class="d-flex align-items-center gap-3" style="display: none;">
                            <div class="d-flex align-items-center">
                                <span class="fw-medium me-2">Monto Inicial :</span>
                                <input type="number" id="montoInicial" class="form-control" style="width: 200px;">
                                <input type="number" id="locempresa" class="form-control" hidden value="<?php echo $locempresa; ?>" >
                                <input type="number" id="ambiente_ejecucion" class="form-control" hidden value="<?php echo $ambiente_ejecucion; ?>" >
                            </div>
                        </div>
                        <button id="imprimeInforme" class="btn btn-primary me-3" >Imprimir</button>
                        <span class="fw-medium me-2">Celular : </span>
                        <input type="text" id="CelEnvio" class="form-control" style="width: 250px;">
                        <button id="enviarInformen"  onclick="enviawhatsapp();"  class="btn btn-primary me-3" >Enviar Informe</button>
                        <button id="consultaInforme"  onclick="informe_caja_boot();" class="btn btn-primary me-3" >Ver Informe</button>
                    </div>
                </div>
                <div class="col-md-2 mt-md-0 mt-3">
                    <div class="input-group">
                        <input type="date" id="fechaFiltro" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        <button id="btnBuscar" class="btn btn-primary">Buscar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección Central: Registros -->
        <div class="contenedor-tabla">
            <table class="table table-striped tabla-ajustada">
                <thead>
                    <tr>
                        <th class="celda-truncada">ID</th>
                        <th class="celda-truncada">Fecha</th>
                        <th class="celda-truncada">Tipo Doc</th>
                        <th class="celda-truncada">FP</th>
                        <th class="celda-truncada">Número Doc</th>
                        <th class="celda-truncada">Total</th>
                        <th class="celda-truncada">RUT</th>
                        <th class="celda-truncada">Razón Social</th>
                        <th class="celda-truncada">Usuario</th>
                    </tr>
                </thead>
                <tbody id="tablaMovimientos">
                    <!-- Datos cargados via AJAX -->
                </tbody>
            </table>
            <div id="paginacion" class="mt-3 d-flex justify-content-center"></div>
        </div>
    </div>
    <div id="bottom">
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
            <ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
        </iframe>
    </div>
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="app.js"></script>
    <script>

/*        function informe_caja_boot() {
            const fechaFiltro = document.getElementById('fechaFiltro').value;
            window.open('informe_caja_bootstrap.php?fechaFiltro=' + encodeURIComponent(fechaFiltro));
        }
*/
        function informe_caja_boot() {
            const fechaFiltro = document.getElementById('fechaFiltro').value;
            window.open( 'informe_caja_bootstrap.php?fechaFiltro=' + encodeURIComponent(fechaFiltro) , "","width=550,height=800,scrollbars=yes" );
        }

        function enviawhatsapp() {
            const CelEnvio = document.getElementById('CelEnvio').value;
            const fechaFiltro = document.getElementById('fechaFiltro').value;
            window.open( 'ultramsg.php?tipodte=88'+'&folio=0'+'&fechaFiltro='+fechaFiltro+'&CelEnvio='+CelEnvio, "","width=550,height=380,scrollbars=yes" );
        }

    </script>
</body>
</html>