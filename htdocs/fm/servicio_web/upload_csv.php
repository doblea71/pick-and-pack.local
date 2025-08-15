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

// Endpoint para consultar el progreso
if (isset($_GET['consultar_progreso'])) {
    session_start();
    echo json_encode(['progreso' => isset($_SESSION['progreso']) ? $_SESSION['progreso'] : 0]);
    exit;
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
            // Leer el archivo línea por línea
            $filas = file($archivoTXT, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($filas) {
                // Omitir la primera línea (títulos)
                array_shift($filas);

                // Preparar la consulta SQL para insertar datos
                $stmt = $mysqli->prepare("INSERT INTO clientes_sii (nombre_sii, rut_sii, dv_sii) VALUES (?, ?, ?)");
                if (!$stmt) {
                    die("Error al preparar la consulta: " . $mysqli->error);
                }

                // Contador para el progreso
                $totalFilas = count($filas);
                $progreso = 0;
                $intervaloActualizacion = 10000; // Actualizar cada 10,000 filas

                // Procesar cada fila
                foreach ($filas as $fila) {
                    // Separar las columnas por tabulaciones
                    $columnas = explode("\t", $fila);

                    // Verificar que la fila tenga al menos 4 columnas
                    if (count($columnas) >= 4) {
                        $rut = $columnas[0]; // RUT
                        $dv = $columnas[1]; // DV
                        $nombre = $columnas[3]; // Razón Social

                        // Insertar los datos en la base de datos
                        $stmt->bind_param("sss", $nombre, $rut, $dv);
                        if (!$stmt->execute()) {
                            echo "<div class='alert alert-warning'>Error al insertar: " . $stmt->error . "</div>";
                        }
                    }

                    // Actualizar el progreso cada X filas
                    $progreso++;
                    if ($progreso % $intervaloActualizacion === 0 || $progreso === $totalFilas) {
                        $_SESSION['progreso'] = intval(($progreso / $totalFilas) * 100);
                    }
                }

                echo "<div class='alert alert-success'>Datos insertados correctamente.</div>";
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
    <title>Subir Archivo .TXT de Clientes de SII</title>
    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h4>Subir Archivo .TXT de Clientes de SII</h4>
            </div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="archivo_txt" class="form-label">Selecciona un archivo .TXT de Clientes de SII</label>
                        <input type="file" class="form-control" id="archivo_txt" name="archivo_txt" accept=".txt" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">Subir y Procesar Clientes de SII</button>
                    </div>
                </form>
                <!-- Barra de progreso -->
                <div class="progress mt-3" style="height: 30px;">
                    <div id="barraProgreso" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                </div>
                <!-- Mensaje de estado -->
                <div id="mensajeEstado" class="mt-3"></div>
            </div>
        </div>
    </div>

    <!-- Script para actualizar la barra de progreso -->
    <script>
        function actualizarProgreso() {
            fetch('?consultar_progreso=1') // Consultar el progreso al servidor
                .then(response => response.json())
                .then(data => {
                    const barraProgreso = document.getElementById('barraProgreso');
                    barraProgreso.style.width = data.progreso + '%';
                    barraProgreso.textContent = data.progreso + '%';

                    if (data.progreso < 100) {
                        setTimeout(actualizarProgreso, 5000); // Actualizar cada 1 segundo
                    } else {
                        document.getElementById('mensajeEstado').innerHTML = "<p class='text-success'>Proceso completado.</p>";
                    }
                })
                .catch(error => {
                    console.log("Esperando progreso...");
                    setTimeout(actualizarProgreso, 5000); // Reintentar en 1 segundo
                });
        }

        // Iniciar la actualización del progreso al enviar el formulario
        document.querySelector('form').addEventListener('submit', function () {
            // Reiniciar la barra de progreso
            const barraProgreso = document.getElementById('barraProgreso');
            barraProgreso.style.width = '0%';
            barraProgreso.textContent = '0%';

            // Iniciar la actualización del progreso
            setTimeout(actualizarProgreso, 5000);
        });
    </script>

</body>
</html>