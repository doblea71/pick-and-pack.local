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

            //==================================================================
            //                 SE LIMPIA  LA TABLA DE TRABAJO
            //==================================================================
            $sel_insertar =" TRUNCATE carga_articulos_$rut_cli ";
            $rs_insertar = $mysqli->query($sel_insertar);

            $mensajes = []; // Para almacenar mensajes de estado
            while (($fila = fgetcsv($manejador, 0, ';')) !== false) {
                // Verificar que la fila tenga al menos 2 columnas
                if (count($fila) >= 2) {

                    // Mapear las columnas del CSV
                    $referencia = isset($fila[0]) ? $fila[0] : '';          // CODIGO
                    $descripcion = isset($fila[1]) ? $fila[1] : '';         // DESCRIPCION
                    $familia = isset($fila[2]) ? $fila[2] : '';             // FAMILIA
                    $proveedor = isset($fila[3]) ? $fila[3] : '';           // PROVEEDOR
                    $stock = isset($fila[4]) ? $fila[4] : 0;                // STOCK
                    $stockminimo = isset($fila[5]) ? $fila[5] : 0;          // STOCK MINIMO

                    $mayor = isset($fila[6]) ? convertirNumeroEuropeo($fila[6]) : 0;            // MAYOR
                    $detalle = isset($fila[7]) ? convertirNumeroEuropeo($fila[7]) : 0;          // DETALLE
                    $precioembalaje = isset($fila[8]) ? convertirNumeroEuropeo($fila[8]) : 0;   // EMBALAJE                    

                    $subfamilia = isset($fila[9]) ? $fila[9] : '';          // SUBFAMILIA
                    $subfamilia3 = isset($fila[10]) ? $fila[10] : '';       // SUBFAMILIA3
                    $preciocompra = isset($fila[11]) ? $fila[11] : 0;       // PRECIOCOMPRA
                    if (isset($fila[12]) && !empty(trim($fila[12]))) {      // FECHA COMPRA
                        try {
                            $date = new DateTime(trim($fila[12]));
                            $fechacompra = $date->format('Y-m-d');
                        } catch (Exception $e) {
                            $fechacompra = '0000-00-00'; 
                        }
                    } else {
                        $fechacompra = '0000-00-00'; 
                    }
                    $embalaje = isset($fila[13]) ? $fila[13] : '';          // EMBALAJE
                    $unidades = isset($fila[14]) ? $fila[14] : 0;           // UNIDADES
                    $imagen = isset($fila[15]) ? $fila[15] : '';            // IMAGEN
                    $codigo = isset($fila[16]) ? $fila[16] : '';            // IDCODIGO
                    $rut_proveedor = isset($fila[17]) ? $fila[17] : '';     // Rut Propveedor
                    $localbodega = isset($fila[18]) ? $fila[18] : '';       // LOCAL
                    $ean = isset($fila[19]) ? $fila[19] : '';               // ean
                    $ean = str_replace('_', '', $ean);                      // ean
                    $pexcento = isset($fila[20]) ? $fila[20] : 0;           // Excento

                    $referencia     = filtrarYDesacentuar($referencia    );
                    $descripcion    = filtrarYDesacentuar($descripcion   );
                    $familia        = filtrarYDesacentuar($familia       );
                    $proveedor      = filtrarYDesacentuar($proveedor     );
                    $stock          = filtrarYDesacentuar($stock         );
                    $stockminimo    = filtrarYDesacentuar($stockminimo   );
                    $mayor          = filtrarYDesacentuar($mayor         );
                    $detalle        = filtrarYDesacentuar($detalle       );
                    $precioembalaje = filtrarYDesacentuar($precioembalaje);
                    $subfamilia     = filtrarYDesacentuar($subfamilia    );
                    $subfamilia3    = filtrarYDesacentuar($subfamilia3   );
                    $preciocompra   = filtrarYDesacentuar($preciocompra  );
                    $fechacompra    = filtrarYDesacentuar($fechacompra   );
                    $embalaje       = filtrarYDesacentuar($embalaje      );
                    $unidades       = filtrarYDesacentuar($unidades      );
                    $imagen         = filtrarYDesacentuar($imagen        );
                    $codigo         = filtrarYDesacentuar($codigo        );
                    $rut_proveedor  = filtrarYDesacentuar($rut_proveedor );
                    $localbodega    = filtrarYDesacentuar($localbodega   );
                    $ean            = filtrarYDesacentuar($ean           );
                    $pexcento       = filtrarYDesacentuar($pexcento      );

                    if ( trim($referencia)!='' && trim($descripcion)!='' ) {
                        $stmt_insert = "
                            INSERT INTO carga_articulos_$rut_cli 
                                ( id, codprod, descrip, familia, prov1, stock, stockmin, precio_bodega, precio_tienda, precio3,
                                  subfamilia1, subfamilia2, preciocompra, fechacompra, embalaje, unidadescaja, imagen, folio, 
                                  rutproveedor1, bodega, codigobarras, excento 
                                )
                                VALUES 
                                ( '', '$referencia', '$descripcion', UPPER('$familia'), UPPER('$proveedor'), '$stock', '$stockminimo', '$mayor', '$detalle', '$precioembalaje',
                                  UPPER('$subfamilia'), UPPER('$subfamilia3'), '$preciocompra', '$fechacompra', '$embalaje', '$unidades', '$imagen', '$codigo',
                                  '$rut_proveedor', '$localbodega', '$ean', $pexcento
                                ) 
                        ";
                        $rs_insertar = $mysqli->query($stmt_insert);
                    }

                    $lineasProcesadas++;

                } else {
                    // Ignorar filas incompletas
                    $mensajes[] = ['estado' => 'advertencia', 'mensaje' => 'Fila incompleta ignorada: ' . implode(';', $fila)];
                    continue; // Continuar con la siguiente fila
                }
            }

            fclose($manejador); // Cerrar el archivo

            // Respuesta JSON final
            echo json_encode([
                'estado' => 'completado',
                'mensaje' => 'Archivo procesado correctamente.',
                'tabla' => '', 
                'mensajes' => $mensajes, // Mensajes de estado
            ]);
        } else {
            echo json_encode(['estado' => 'error', 'mensaje' => 'No se pudo abrir el archivo.']);
        }
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se ha subido ningún archivo.']);
    }

    function convertirNumeroEuropeo($valor) {
        // Si está vacío o no es string, retorna 0
        if (!isset($valor) || !is_string($valor)) {
            return 0;
        }
        
        // Elimina todos los puntos (separadores de miles)
        $sinPuntos = str_replace('.', '', $valor);
        
        // Reemplaza la coma decimal por punto
        $puntoDecimal = str_replace(',', '.', $sinPuntos);
        
        // Convierte a float y luego a int (elimina decimales)
        return (int) round(floatval($puntoDecimal));
    }

    function filtrarYDesacentuar($input) {
        if (!is_string($input)) {
            $input = strval($input); // Convertir cualquier tipo a string
        }
    
        // Mapeo de caracteres acentuados a sus equivalentes
        $acentuados = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
            'Ä' => 'A', 'Ë' => 'E', 'Ï' => 'I', 'Ö' => 'O', 'Ü' => 'U',
            'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u',
            'Â' => 'A', 'Ê' => 'E', 'Î' => 'I', 'Ô' => 'O', 'Û' => 'U',
            'ñ' => 'n', 'Ñ' => 'N',
            '¿' => '', '¡' => '', '´' => '', '`' => '', '¨' => '', '^' => '', '~' => ''
        ];
        
        // Caracteres permitidos (explícitos, sin regex)
        $permitidos = [
            'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm',
            'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z',
            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
            'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            '0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
            ' ', '.', '+', '@', '-'
        ];
        
        $resultado = '';
        $length = mb_strlen($input, 'UTF-8');
        
        for ($i = 0; $i < $length; $i++) {
            $caracter = mb_substr($input, $i, 1, 'UTF-8');
            
            // Reemplazar acentos primero
            if (isset($acentuados[$caracter])) {
                $caracter = $acentuados[$caracter];
            }
            
            // Verificar si el caracter está permitido
            if (in_array($caracter, $permitidos)) {
                $resultado .= $caracter;
            }
        }
        
        return $resultado;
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