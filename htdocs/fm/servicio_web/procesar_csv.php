<?php
    header('Content-type: application/json; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    ini_set('memory_limit', '512M');
    ini_set('upload_max_filesize', '32M');
    ini_set('post_max_size', '32M');
    ini_set('max_execution_time', 600); // Aumentar tiempo de ejecución
    ini_set('max_input_time', 600);

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No has iniciado sesión.']);
        exit;
    }

    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

    // Conexión a la base de datos usando MySQLi
    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    // Verificar la conexión
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    // Verificar si se ha subido un archivo
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['archivo_csv'])) {

        $archivoCSV = $_FILES['archivo_csv']['tmp_name'];

        // Verificar si el archivo se subió correctamente
        if ($_FILES['archivo_csv']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['estado' => 'error', 'mensaje' => 'Error al subir el archivo.']);
            exit;
        }

        // Verificar la extensión del archivo
        $ext = pathinfo($_FILES['archivo_csv']['name'], PATHINFO_EXTENSION);
        if ($ext != 'csv') {
            echo json_encode(['estado' => 'error', 'mensaje' => 'El archivo debe ser de tipo CSV.']);
            exit;
        }

        // Abrir el archivo CSV para lectura línea por línea
        $manejador = fopen($archivoCSV, 'r');
        if ($manejador) {
            // Omitir la primera línea (títulos)
            fgetcsv($manejador, 0, ';');

            // Contadores para el progreso
            $lineasProcesadas = 0;
            $totalFilas = 0;

            // Contar el total de líneas (para el progreso)
            while (!feof($manejador)) {
                fgetcsv($manejador, 0, ';');
                $totalFilas++;
            }
            rewind($manejador); // Volver al inicio del archivo
            fgetcsv($manejador, 0, ';'); // Omitir la primera línea nuevamente

            // Procesar cada fila
            $tabla = "<h3>Contenido del archivo CSV:</h3><table border='1'>";
            $mensajes = []; // Para almacenar mensajes de estado
            while (($fila = fgetcsv($manejador, 0, ';')) !== false) {
                // Verificar que la fila tenga al menos 2 columnas
                if (count($fila) >= 2) {

                    // Mapear las columnas del CSV
                    $referencia = isset($fila[0]) ? $fila[0] : ''; // CODIGO
                    $descripcion = isset($fila[1]) ? $fila[1] : ''; // DESCRIPCION
                    $proveedor = isset($fila[3]) ? $fila[3] : ''; // PROVEEDOR
                    $stock = isset($fila[4]) ? $fila[4] : 0; // STOCK

                    $mayor = isset($fila[6]) ? $fila[6] : 0; // MAYOR
                    $detalle = isset($fila[7]) ? $fila[7] : 0; // DETALLE
                    $embalaje = isset($fila[8]) ? $fila[8] : 0; // EMBALAJE
                    
                    $rut_proveedor = isset($fila[17]) ? $fila[17] : ''; // Rut Propveedor
                    $ean = isset($fila[19]) ? $fila[19] : ''; // ean
                    $ean = str_replace('_', '', $ean);

                    // Verificar si ya existe un registro con la misma referencia
                    $stmt = $mysqli->prepare("SELECT referencia FROM articulos_$rut_cli WHERE referencia = ?");
                    if (!$stmt) {
                        $mensajes[] = ['estado' => 'error', 'mensaje' => 'Error al preparar la consulta: ' . $mysqli->error];
                        continue;
                    }
                    $stmt->bind_param("s", $referencia);
                    $stmt->execute();
                    $stmt->store_result();

                    if ($stmt->num_rows > 0) {

                        // Si existe, actualizar el registro
                        $stmt = $mysqli->prepare(" 
                            UPDATE articulos_$rut_cli 
                            SET 
                            descripcion=?, 
                            stock=?, 
                            precio_almacen=?, 
                            precio_pvp=?, 
                            precio_cataiva=?, 
                            codigobarras=? 
                            WHERE 
                            referencia = ?
                        ");
                        if (!$stmt) {
                            $mensajes[] = ['estado' => 'error', 'mensaje' => 'Error al preparar la consulta: ' . $mysqli->error];
                            continue;
                        }
                        $stmt->bind_param( "sidddss", $descripcion, $stock, $detalle, $mayor, $embalaje, $ean, $referencia );
                        if (!$stmt->execute()) {
                            $mensajes[] = ['estado' => 'error', 'mensaje' => 'Error al actualizar: ' . $stmt->error];
                            continue;
                        }

                        // Mensaje de actualización
                        $mensajes[] = ['estado' => 'info', 'mensaje' => 'Registro actualizado: ' . $referencia];

                        agregarOActualizarProveedor( $mysqli, $rut_proveedor, $proveedor, $rutempresa );

                    } else {

                        // Si no existe, insertar un nuevo registro
                        $stmt = $mysqli->prepare("
                            INSERT INTO articulos_$rut_cli 
                            ( referencia, 
                            descripcion, 
                            stock, 
                            precio_almacen, 
                            precio_pvp, 
                            precio_cataiva,
                            codigobarras 
                            ) 
                            VALUES ( ?, ?, ?, ?, ?, ?, ? )
                        ");
                        if (!$stmt) {
                            $mensajes[] = ['estado' => 'error', 'mensaje' => 'Error al preparar la consulta: ' . $mysqli->error];
                            continue;
                        }
                        $stmt->bind_param("ssiddds", $referencia, $descripcion, $stock, $detalle, $mayor, $embalaje, $ean );
                        if (!$stmt->execute()) {
                            $mensajes[] = ['estado' => 'error', 'mensaje' => 'Error al insertar: ' . $stmt->error];
                            continue;
                        }

                        // Mensaje de inserción
                        $mensajes[] = ['estado' => 'info', 'mensaje' => 'Nuevo registro insertado: ' . $referencia];

                        agregarOActualizarProveedor( $mysqli, $rut_proveedor, $proveedor, $rutempresa );
                        
                    }

                    // Imprimir la fila en la tabla HTML
                    $tabla .= "<tr>";
                    $tabla .= "<td>" . htmlspecialchars($referencia) . "</td>";
                    $tabla .= "<td>" . htmlspecialchars($descripcion) . "</td>";
                    $tabla .= "</tr>";

                    // Incrementar el contador de líneas procesadas
                    $lineasProcesadas++;
                } else {
                    // Ignorar filas incompletas
                    $mensajes[] = ['estado' => 'advertencia', 'mensaje' => 'Fila incompleta ignorada: ' . implode(';', $fila)];
                    continue; // Continuar con la siguiente fila
                }
            }
            $tabla .= "</table>";

            fclose($manejador); // Cerrar el archivo

            // Respuesta JSON final
            echo json_encode([
                'estado' => 'completado',
                'mensaje' => 'Archivo procesado correctamente.',
                'tabla' => '', //$tabla,
                'mensajes' => $mensajes, // Mensajes de estado
            ]);
        } else {
            echo json_encode(['estado' => 'error', 'mensaje' => 'No se pudo abrir el archivo.']);
        }
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se ha subido ningún archivo.']);
    }

    function agregarOActualizarProveedor( $mysqli, $rutProveedor, $nombreProveedor, $rutempresa ) {
        // Validación de parámetros
        if (!$mysqli instanceof mysqli) {
            return [
                'success' => false,
                'message' => "Conexión a la base de datos no válida"
            ];
        }

        if (empty($rutProveedor) || empty($nombreProveedor)) {
            return [
                'success' => false,
                'message' => "El RUT y nombre del proveedor son obligatorios"
            ];
        }

        // Formatear y validar RUT
        $rutFormateado = formatearRUT($rutProveedor);
        if (!$rutFormateado) {
            return [
                'success' => false,
                'message' => "El RUT proporcionado no es válido"
            ];
        }

        try {
            // Escapamos los parámetros para seguridad
            $rutFormateado = $mysqli->real_escape_string($rutFormateado);
            $nombreProveedor = $mysqli->real_escape_string($nombreProveedor);

            // Verificamos si el proveedor ya existe
            $query = "SELECT codproveedor FROM proveedores_$rutempresa WHERE nif = '$rutFormateado'";
            $result = $mysqli->query($query);

            if ($result->num_rows > 0) {
                // El proveedor existe, actualizamos solo el nombre
                $update = "UPDATE proveedores_$rutempresa SET nombre = '$nombreProveedor' WHERE nif = '$rutFormateado'";
                
                if ($mysqli->query($update)) {
                    return [
                        'success' => true,
                        'message' => "Proveedor actualizado correctamente",
                        'action' => 'update'
                    ];
                } else {
                    throw new Exception("Error al actualizar proveedor: " . $mysqli->error);
                }
            } else {
                // El proveedor no existe, lo insertamos con valores por defecto
                // Obtenemos el próximo código de proveedor
                $maxCod = $mysqli->query("SELECT MAX(codproveedor) as max_cod FROM proveedores_$rutempresa ");
                $row = $maxCod->fetch_assoc();
                $nuevoCodigo = $row['max_cod'] ? $row['max_cod'] + 1 : 1;

                // Insertamos el nuevo proveedor
                $insert = "INSERT INTO proveedores_$rutempresa (
                    codproveedor, nombre, nif, direccion, codprovincia, localidad, 
                    codentidad, cuentabancaria, codpostal, telefono, movil, email, 
                    web, factorprecio, borrado, codmoneda, swiftentidad, codintermediario, 
                    swiftintermediario, codpais, notasp, contactop, giro
                ) VALUES (
                    $nuevoCodigo, '$nombreProveedor', '$rutFormateado', '', '', '', 
                    '', '', '', '', '', '', 
                    '', NULL, '0', 0, '', 0, 
                    '', 0, NULL, '', ''
                )";

                if ($mysqli->query($insert)) {
                    return [
                        'success' => true,
                        'message' => "Nuevo proveedor agregado correctamente",
                        'action' => 'insert',
                        'codproveedor' => $nuevoCodigo
                    ];
                } else {
                    throw new Exception("Error al insertar proveedor: " . $mysqli->error);
                }
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // Función para formatear y validar RUT
    function formatearRUT($rut) {
        // Eliminar puntos, guiones y espacios
        $rut = preg_replace('/[^0-9kK]/', '', $rut);
        
        // Separar número y dígito verificador
        $cuerpo = substr($rut, 0, -1);
        $dv = strtoupper(substr($rut, -1));
        
        // Validar formato básico
        if (empty($cuerpo) || !in_array($dv, ['0','1','2','3','4','5','6','7','8','9','K'])) {
            return false;
        }
        
        // Formatear como 12345678-9
        return number_format($cuerpo, 0, '', '') . '-' . $dv;
    }

?>