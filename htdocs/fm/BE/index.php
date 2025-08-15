<?php 
    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");    

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        header("Location: ../servicio_web/login.php");
        exit;
    }
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];   

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);
    
    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) die("Error de conexión: " . $mysqli->connect_error);
    
    $descripcion_inicial = "Productos de ferreteria";
    $impresora = 1;

    include("../servicio_web/trae_parametro.php");
    $ambiente_ejecucion = paramx("$rutempresa", $locempresa,'AMBIENTE', 'valor');
    $titulo_pagina = ($ambiente_ejecucion==1) ? 'BOLETA ELECTRÓNICA (AMBIENTE DE PRUEBAS)' : 'BOLETA ELECTRÓNICA';

    $imprime_bo = isset($_POST['imprime_bo']) ? $_POST['imprime_bo'] : 'NO'; 
    $numero_boleta = isset($_POST['numero_boleta']) ? $_POST['numero_boleta'] : '0';     
    $whatsapp = isset($_POST['whatsapp']) ? $_POST['whatsapp'] : '';    

    if ($imprime_bo=='SI') {
        include("genera_folio.php"); 
        $numero_boleta = tomar_folio( 39, $ambiente_ejecucion );
        if ($numero_boleta > 0) {
            include("guardar_boleta.php");
            $retorno=guarda_boleta_rapida($numero_boleta, $_POST['detalleventa'], $_POST['totalventa'], $_POST['impresora']);
            include("../servicio_web/DteBE3.php");
            genera_xml_boleta($numero_boleta);
        } else {
            $imprime_bo='NO';
            echo "Se acavaron los folios";
        }
    }

?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boleta Electrónica</title>
    <link href="../estilos/estilosfmlinea.css" type="text/css" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; color: #212529; }
        .container-custom { max-width: 500px; margin: auto; padding: 16px; background: white; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        .form-control { font-size: 1.4rem; padding: 10px; text-align: center; height: 45px; }
        .btn-action { font-size: 2rem; font-weight: bold; height: 60px; width: 30%; }
        .btn-print { font-size: 1.5rem; font-weight: bold; height: 60px; width: 40%; }
        .header-title { font-size: 1.5rem; font-weight: bold; color: #ffffff; background: #343a40; padding: 10px; text-align: center; border-radius: 10px 10px 0 0; }
        .footer { text-align: center; font-size: 0.9rem; color: #6c757d; margin-top: 5px; }
        .footer p { margin: 0; padding: 0; line-height: 1.2; }
        .btn-success:hover { background-color: #0a5d16 !important; border-color: #0a5d16 !important; transform: scale(1.05); box-shadow: 0 0 15px rgba(0, 128, 0, 0.5); }
        .btn-danger:hover { background-color: #b30000 !important; border-color: #b30000 !important; transform: scale(1.05); box-shadow: 0 0 15px rgba(255, 0, 0, 0.5); }
        .btn-primary:hover { background-color: #004aad !important; border-color: #004aad !important; transform: scale(1.05); box-shadow: 0 0 15px rgba(0, 74, 173, 0.5); }    
    </style>
    <script>
        function inicio() {
            document.formulario.totalproducto.value = '0';
            document.formulario.totalventa.value = '0';
            document.formulario.totalproducto.select();
            document.formulario.totalproducto.focus();
            imprime_bo=document.formulario.imprime_bo.value;
            document.getElementById("titulo-pvnta").innerText=document.getElementById("titulo_pagina").value;
            if (imprime_bo=='SI') {
                document.formulario.imprime_bo.value='NO';
                numero_boleta=document.formulario.numero_boleta.value;
                window.open('../servicio_web/imprime_boleta.php?idboleta=' + numero_boleta, "frame_datos","width=0,height=0,scrollbars=yes");
            }
        }
        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                document.getElementById("formulario").reset();
                inicio();
            }
        });
        function formatoNumero(valor) {
            valor = parseInt(valor, 10) || 0;
            return valor.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        function limpiarNumero(valor) {
            return parseInt(valor.toString().replace(/\./g, '')) || 0;
        }
        function suma_valor() {
            let totalventa = limpiarNumero(document.formulario.totalventa.value);
            let totalproducto = limpiarNumero(document.formulario.totalproducto.value);
            let nuevoTotal = totalventa + totalproducto;
            document.formulario.totalventa.value = formatoNumero(nuevoTotal);
            document.formulario.totalproducto.value = "";
            document.formulario.totalproducto.focus();
        }
        function resta_valor() {
            let totalventa = limpiarNumero(document.formulario.totalventa.value);
            let totalproducto = limpiarNumero(document.formulario.totalproducto.value);
            let nuevoTotal = Math.max(0, totalventa - totalproducto);
            document.formulario.totalventa.value = formatoNumero(nuevoTotal);
            document.formulario.totalproducto.value = "";
            document.formulario.totalproducto.focus();
        }
        function imprimirBoleta() {
            if (document.formulario.detalleventa.value !== '') {
                let totalventa = limpiarNumero(document.formulario.totalventa.value);
                document.formulario.totalventa.value=totalventa;
                if (totalventa > 0) {
                    document.formulario.imprime_bo.value='SI';
                    document.getElementById("formulario").submit();
                } else {
                    document.formulario.totalventa.select();
                    document.formulario.totalventa.focus();
                }
            } else {
                document.formulario.detalleventa.select();
                document.formulario.detalleventa.focus();
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            document.addEventListener("keydown", function(event) {
                if (event.key === "+" || event.key === "Add") {
                    event.preventDefault();
                    document.getElementById("btn-suma").click();
                } else if (event.key === "-" || event.key === "Subtract") {
                    event.preventDefault();
                    document.getElementById("btn-resta").click();
                } else if (event.key === "Enter") {
                    event.preventDefault();
                    document.getElementById("btn-imprimir").click();
                }
            });
            let totalventaInput = document.getElementById("totalventa");
            totalventaInput.value = formatoNumero(limpiarNumero(totalventaInput.value));
        });
    </script>
</head>
<body onload=inicio();>
    <div class="container mt-2">
        <div class="container-custom">
            <div id="titulo-pvnta" class="header-title">BOLETA ELECTRÓNICA</div>
            <form id="formulario" name="formulario" method="post" action="index.php">
                <div class="mb-2">
                    <label for="impresora" class="form-label"></label>
                    <select class="form-select" id="impresora" name="impresora">
                        <?php 
                        $impresora_seleccionada = isset($_POST['impresora']) ? $_POST['impresora'] : $impresora;
                        $busca_fp = "SELECT * FROM impr_ticket WHERE estado=1 ORDER BY id ASC";
                        $rs_fp = $mysqli->query($busca_fp);
                        if ($rs_fp->num_rows > 0) {
                            while ($lafila = $rs_fp->fetch_assoc()) { ?>
                                <option value="<?php echo $lafila["id"]; ?>" <?php if ($lafila["id"] == $impresora_seleccionada) echo "selected"; ?>>
                                    <?php echo $lafila["impresora"]; ?>
                                </option>
                            <?php }
                        } ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label for="whatsapp" class="form-label">Celular para envio por Whatsapp</label>
                    <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="<?php echo $whatsapp; ?>" >
                </div>
                <div class="mb-2">
                    <label for="detalleventa" class="form-label">Detalle</label>
                    <input type="text" class="form-control" id="detalleventa" name="detalleventa" value="<?php echo $descripcion_inicial; ?>" required>
                </div>
                <div class="mb-2">
                    <label for="totalventa" class="form-label">Total Venta</label>
                    <input type="text" class="form-control" id="totalventa" name="totalventa" value="0" required oninput="this.value = formatoNumero(limpiarNumero(this.value))">
                </div>
                <div class="mb-2">
                    <label for="totalproducto" class="form-label">Valor Producto</label>
                    <input type="text" class="form-control" id="totalproducto" name="totalproducto" value="0" required oninput="this.value = formatoNumero(limpiarNumero(this.value))">
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success btn-action" id="btn-suma" onclick="suma_valor()">+</button>
                    <button type="button" class="btn btn-danger btn-action" id="btn-resta" onclick="resta_valor()">-</button>
                    <button type="button" class="btn btn-primary btn-print" id="btn-imprimir" onclick="imprimirBoleta()">OK</button>
                </div>
                <input id="imprime_bo" name="imprime_bo" value="<?php echo $imprime_bo ?>" type="hidden">							
                <input id="numero_boleta" name="numero_boleta" value="<?php echo $numero_boleta ?>" type="hidden">							
                <input id="titulo_pagina" name="titulo_pagina" value="<?php echo $titulo_pagina ?>" type="hidden">							
            </form>
            <div class="footer">
                <p>&copy; <?php echo date("Y"); ?> <a href="http://www.FactureMas.cl" class="text-dark">https://www.FactureMas.cl</a></p>
                <p>OscarPizarroCruz@gmail.com</p>
                <p>Consultas y Ventas: +56 9 9359 0764</p>
            </div>
            <div class="bottom">
                <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
                    <ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
                </iframe>
            </div>
        </div>
    </div>
</body>
</html>