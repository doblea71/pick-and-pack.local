<?php

    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
		header("Location: login.php");
		exit;
	}
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];
    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

    // Conexión a la base de datos usando MySQLi
    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    //==================================================================
    //                 SE LIMPIA  LA TABLA DE TRABAJO
    //==================================================================
    $sel_insertar =" TRUNCATE carga_articulos_$rut_cli ";
    $rs_insertar = $mysqli->query($sel_insertar);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Archivo CSV de Artículos</title>
    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script>

        function subirArchivo() {
            const archivoInput = document.getElementById('archivo_csv');
            const barraProgreso = document.getElementById('barraProgreso');
            const mensajeEstado = document.getElementById('mensajeEstado');

            if (archivoInput.files.length === 0) {
                alert("Por favor, selecciona un archivo CSV.");
                return;
            }

            const formData = new FormData();
            formData.append('archivo_csv', archivoInput.files[0]);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'carga_articulos_tabcarga.php', true);

            // Actualizar el progreso de la subida
            xhr.upload.onprogress = function (event) {
                if (event.lengthComputable) {
                    const porcentaje = (event.loaded / event.total) * 100;
                    barraProgreso.style.width = porcentaje + '%';
                    barraProgreso.innerText = Math.round(porcentaje) + '%';
                    mensajeEstado.innerText = `Subiendo: ${Math.round(porcentaje)}%`;
                }
            };

            // Cuando se complete la subida y el procesamiento
            xhr.onload = function () {
                if (xhr.status === 200) {
                    const respuesta = JSON.parse(xhr.responseText);
                    if (respuesta.estado === 'completado') {
                        mensajeEstado.innerText = 'Carga de tabla de trabajo actualizada correctamente...';
                        barraProgreso.classList.remove('progress-bar-animated');
                        // Mostrar el contenido del CSV
                        document.getElementById('contenidoCSV').innerHTML = respuesta.tabla;
                    } else {
                        mensajeEstado.innerText = 'Error: ' + respuesta.mensaje;
                    }
                } else {
                    mensajeEstado.innerText = 'Error en la subida del archivo.';
                }
            };

            // Enviar el archivo
            xhr.send(formData);
            mensajeEstado.innerText = 'Subiendo archivo...';
        }

        function actualizarFamilias() {
            // Selección de elementos
            const boton = document.getElementById('btn-actualizar-familias') || 
                          document.querySelector('[onclick*="actualizarFamilias"]');
            
            const resultadoDiv = document.getElementById('resultado-actualizacion-familias') || 
                            document.querySelector('#resultado-actualizacion') || 
                            document.createElement('div');
            
            if (!resultadoDiv.id) {
                document.body.appendChild(resultadoDiv);
                resultadoDiv.id = 'resultado-actualizacion-dinamico';
                resultadoDiv.className = 'alert alert-info mt-3';
            }
            
            // Configuración inicial
            boton.disabled = true;
            const textoOriginal = boton.textContent;
            boton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...';
            
            resultadoDiv.textContent = '';
            resultadoDiv.className = 'alert alert-info mt-3';
            
            // Petición AJAX
            fetch('actualizar_familias.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'accion=actualizar_familias'
            })
            .then(response => {
                if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
                return response.json(); // Cambiado a .json() para parsear la respuesta
            })
            .then(data => {
                if (data.success) {
                    resultadoDiv.innerHTML = data.message;
                    resultadoDiv.className = 'alert alert-success mt-3';
                    
                    // Puedes acceder a los datos adicionales si los necesitas
                    console.log('Familias nuevas:', data.data.nuevas_familias);
                    console.log('Total familias:', data.data.total_familias);
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                resultadoDiv.innerHTML = `<strong>Error:</strong> ${error.message}`;
                resultadoDiv.className = 'alert alert-danger mt-3';
                console.error('Error en actualizarFamilias:', error);
            })
            .finally(() => {
                boton.disabled = false;
                boton.textContent = textoOriginal;
            });
        }     

        function actualizarProveedores() {
            const resultadoDiv = document.getElementById('resultado-proveedores');
            if (resultadoDiv) {
                resultadoDiv.innerHTML = 'Procesando...';
            }
            fetch('actualizar_proveedores.php')
                .then(response => response.json())
                .then(data => {
                    if (resultadoDiv) {
                        resultadoDiv.className = 'alert alert-success mt-3';
                        resultadoDiv.innerHTML = `
                            ${data.message}<br>
                            Nuevos: ${data.stats.nuevos}<br>
                            Actualizados: ${data.stats.actualizados}<br>
                            Total: ${data.stats.total}
                        `;
                    }
                })
                .catch(error => {
                    if (resultadoDiv) {
                        resultadoDiv.className = 'alert alert-danger mt-3';
                        resultadoDiv.innerHTML = 'Error al actualizar';
                    }
                    console.error(error);
                });
        }

        function actualizarArticulos() {

            // Obtener el tipo de operación seleccionada
            const operacion = document.querySelector('input[name="tipoOperacion"]:checked').value;

            // Mostrar mensaje de carga
            const btn = document.querySelector('.btn-warning.ms-2');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...';
            btn.disabled = true;

            // Crear objeto FormData para enviar los datos
            const formData = new FormData();
            formData.append('operacion', operacion);

            // Hacer la petición AJAX con el parámetro
            fetch('actualiza_articulos.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(`Actualización completada (${operacion}):\n${data}`);
                btn.innerHTML = 'Actualizar Artículos';
                btn.disabled = false;
            })
            .catch(error => {
                alert(`Error al actualizar (${operacion}): ${error}`);
                btn.innerHTML = 'Actualizar Artículos';
                btn.disabled = false;
            });
            
        }

    </script>
    <style>
        #mensaje-exito {
            color: darkgreen;
            font-weight: bold;
            font-size: 18px;
            animation: parpadeo 1s infinite;
        }

        @keyframes parpadeo {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h4>Subir Archivo de Articulos al Sistema (Formato CSV)</h4>
            </div>
            <div class="card-body">
                <form onsubmit="event.preventDefault(); subirArchivo();">
                    <div class="mb-3">
                        <label for="archivo_csv" class="form-label">Selecciona un archivo CSV de Artículos</label>
                        <input type="file" class="form-control" id="archivo_csv" name="archivo_csv" accept=".csv" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">Subir a Tabla de trabajo</button>
                        <button type="button" id="btn-actualizar-familias" class="btn btn-primary ms-2" onclick="actualizarFamilias()">Actualizar Familias</button>
                        <button type="button" id="btn-actualizar" class="btn btn-info ms-2" onclick="actualizarProveedores()">Actualizar Proveedores</button>
                        <button type="button" class="btn btn-warning ms-2" onclick="actualizarArticulos()">Actualizar Articulos</button>

                        <!-- Añadido ms-3 para mayor separación -->
                        <span class="ms-3"></span>
                        
                        <div class="form-check form-check-inline ms-2">
                            <input class="form-check-input" type="radio" name="tipoOperacion" id="opcionSuma" value="SUMA" checked>
                            <label class="form-check-label" for="opcionSuma">SUMA</label>
                        </div>
                        <div class="form-check form-check-inline ms-2">
                            <input class="form-check-input" type="radio" name="tipoOperacion" id="opcionResta" value="RESTA">
                            <label class="form-check-label" for="opcionResta">RESTA</label>
                        </div>
                        <div class="form-check form-check-inline ms-2">
                            <input class="form-check-input" type="radio" name="tipoOperacion" id="opcionActualiza" value="ACTUALIZA">
                            <label class="form-check-label" for="opcionActualiza">ACTUALIZA</label>
                        </div>
                    </div>
                    <div id="resultado-actualizacion-familias" class="mt-3"></div>
                    <div id="resultado-proveedores" class="mt-3"></div>                
                    </form>
                <!-- Barra de progreso -->
                <div class="progress mt-3" style="height: 30px;">
                    <div id="barraProgreso" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                </div>
                <!-- Mensaje de estado -->
                <div id="mensajeEstado" class="mt-3"></div>
                <!-- Contenido del CSV -->
                <div id="contenidoCSV" class="mt-3"></div>
            </div>
        </div>
    </div>
</body>
</html>