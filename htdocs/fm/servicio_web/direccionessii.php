<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

ini_set('memory_limit', '512M');
ini_set('upload_max_filesize', '32M');
ini_set('post_max_size', '32M');
ini_set('max_execution_time', '300');
ini_set('max_input_time', '300');

session_start();
if (!isset($_SESSION['datos_sesion']['username'])) {
    header("Location: login.php");
    exit;
}

$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
$locempresa = $_SESSION['datos_sesion']['loc_emp'];

// Conexión a la base de datos usando MySQLi
$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

// Verificar la conexión
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Verificar si se ha subido un archivo
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['archivo_txt'])) {

    $archivoTXT = $_FILES['archivo_txt']['tmp_name'];

    // Verificar si el archivo se subió correctamente
    if ($_FILES['archivo_txt']['error'] !== UPLOAD_ERR_OK) {
        echo "<div class='alert alert-danger'>Error al subir el archivo.</div>";
    } else {
        // Verificar la extensión del archivo
        $ext = pathinfo($_FILES['archivo_txt']['name'], PATHINFO_EXTENSION);
        if ($ext != 'txt') {
            echo "<div class='alert alert-danger'>El archivo debe ser de tipo TXT.</div>";
        } else {
            // Mensaje inicial: Indicar que se está realizando el cálculo inicial
            echo "<script>parent.mostrarMensajeInicial();</script>";
            ob_flush(); // Limpiar el buffer de salida
            flush(); // Enviar la salida al navegador inmediatamente

            // Pequeño retraso para asegurar que el mensaje inicial se muestre
            sleep(1);

            // Leer el archivo línea por línea
            $filas = file($archivoTXT, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($filas) {
                // Omitir la primera línea (títulos)
                array_shift($filas);

                // Preparar la consulta SQL para insertar datos en la tabla dir_sii
                $stmt = $mysqli->prepare("INSERT INTO dir_sii (
                    dir_rut, dir_dv, dir_vig, dir_fec, dir_tip, dir_cal, dir_num, 
                    dir_blq, dir_dep, dir_pob, dir_ciu, dir_com, dir_reg
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                if (!$stmt) {
                    die("Error al preparar la consulta: " . $mysqli->error);
                }

                // Contador para el progreso
                $totalFilas = count($filas);
                $lineasProcesadas = 0;

                // Procesar cada fila
                foreach ($filas as $fila) {
                    // Separar las columnas por tabulaciones
                    $columnas = explode("\t", $fila);

                    // Verificar que la fila tenga al menos 13 columnas (ajusta según tu archivo)
                    if (count($columnas) >= 13) {
                        $dir_rut = $columnas[0]; // RUT
                        $dir_dv = $columnas[1]; // DV
                        $dir_vig = $columnas[2]; // VIGENCIA
                        $dir_fec = $columnas[3]; // FECHA
                        $dir_tip = $columnas[4]; // TIPO_DIRECCION
                        $dir_cal = $columnas[5]; // CALLE
                        $dir_num = $columnas[6]; // NUMERO
                        $dir_blq = $columnas[7]; // BLOQUE
                        $dir_dep = $columnas[8]; // DEPARTAMENTO
                        $dir_pob = $columnas[9]; // VILLA_POBLACION
                        $dir_ciu = $columnas[10]; // CIUDAD
                        $dir_com = $columnas[11]; // COMUNA
                        $dir_reg = $columnas[12]; // REGION

                        // Insertar los datos en la base de datos
                        $stmt->bind_param(
                            "sssssssssssss",
                            $dir_rut, $dir_dv, $dir_vig, $dir_fec, $dir_tip, $dir_cal, $dir_num,
                            $dir_blq, $dir_dep, $dir_pob, $dir_ciu, $dir_com, $dir_reg
                        );
                        if (!$stmt->execute()) {
                            echo "<div class='alert alert-warning'>Error al insertar: " . $stmt->error . "</div>";
                        }
                    }

                    // Incrementar el contador de líneas procesadas
                    $lineasProcesadas++;

                    // Calcular el progreso
                    $progreso = intval(($lineasProcesadas / $totalFilas) * 100);

                    // Enviar el progreso al cliente
                    echo "<script>parent.actualizarProgreso($progreso, $lineasProcesadas, $totalFilas);</script>";
                    ob_flush(); // Limpiar el buffer de salida
                    flush(); // Enviar la salida al navegador inmediatamente
                }

                echo "<script>parent.finalizarProceso();</script>";
                $stmt->close();
            } else {
                echo "<div class='alert alert-warning'>El archivo está vacío o no se pudo leer.</div>";
            }
        }
    }
}

// Cerrar la conexión
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Archivo .TXT de Direcciones del SII</title>
    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para mostrar el mensaje inicial
        function mostrarMensajeInicial() {
            document.getElementById('mensajeEstado').innerText = 
                'Realizando cálculo inicial, por favor espere...';
        }

        // Función para actualizar la barra de progreso y el mensaje de estado
        function actualizarProgreso(progreso, lineasProcesadas, totalLineas) {
            document.getElementById('barraProgreso').style.width = progreso + '%';
            document.getElementById('barraProgreso').innerText = progreso + '%';
            document.getElementById('mensajeEstado').innerText = 
                `Procesando: ${lineasProcesadas} de ${totalLineas} líneas...`;
        }

        // Función para finalizar el proceso
        function finalizarProceso() {
            document.getElementById('mensajeEstado').innerText = 
                'Proceso completado correctamente.';
            document.getElementById('barraProgreso').classList.remove('progress-bar-animated');
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h4>Subir Archivo .TXT de Direcciones del SII</h4>
            </div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data" target="iframeProgreso">
                    <div class="mb-3">
                        <label for="archivo_txt" class="form-label">Selecciona un archivo .TXT de Direcciones del SII</label>
                        <input type="file" class="form-control" id="archivo_txt" name="archivo_txt" accept=".txt" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">Subir y Procesar Direcciones del SII</button>
                    </div>
                </form>
                <!-- Barra de progreso -->
                <div class="progress mt-3" style="height: 30px;">
                    <div id="barraProgreso" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                </div>
                <!-- Mensaje de estado -->
                <div id="mensajeEstado" class="mt-3"></div>
                <!-- Iframe para manejar la subida del archivo -->
                <iframe name="iframeProgreso" style="display: none;"></iframe>
            </div>
        </div>
    </div>
</body>
</html>
