<?php
header('Content-type: application/json; charset=utf-8');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

// Establecer conexión MySQLi con manejo de errores
$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die(json_encode(['success' => false, 'message' => "Error de conexión: " . $mysqli->connect_error]));
}

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

if ( $loc_emp>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$loc_emp; } else { $tab_articulos = 'articulos_'.$rut_cli; }

// Obtener datos del formulario
$accion = $_POST['accion'] ?? '';
$codarticulo = $_POST['codarticulo'] ?? 0;
$Areferencia = trim($_POST['Areferencia'] ?? '');
$Adescripcion = trim($_POST['Adescripcion'] ?? '');
$remove_image = $_POST['remove_image'] ?? 0;

$codarticulo = filtrarYDesacentuar($codarticulo);
$Areferencia = filtrarYDesacentuar($Areferencia);
$Adescripcion = filtrarYDesacentuar($Adescripcion);

// Obtener nuevos datos del formulario
$codigobarras = $_POST['codigobarras'] ?? '';

$codigobarras = filtrarYDesacentuar($codigobarras);

$stock = $_POST['stock'] ?? 0;
$codproveedor1 = $_POST['codproveedor1'] ?? null;
$codembalaje = $_POST['codembalaje'] ?? null;

$precio_compra  = $_POST['precio_compra'] ?? 0;
$unidades_caja  = $_POST['unidades_caja'] ?? 0;

// Validar los nuevos campos
$precio_compra = max(0, (float)$precio_compra);
$unidades_caja = max(0, (int)$unidades_caja);

// Validar campos obligatorios
if (empty($Areferencia) || empty($Adescripcion)) {
    echo json_encode(['success' => false, 'message' => 'Código y descripción son campos obligatorios']);
    exit;
}

// Validar código de barras EAN13 (opcional)
if (!empty($codigobarras) && (strlen($codigobarras) != 13 || !ctype_digit($codigobarras))) {
 //   echo json_encode(['success' => false, 'message' => 'El código de barras debe tener exactamente 13 dígitos']);
 //   exit;
}

// Validar stock
$stock = max(0, (int)$stock);

// Configurar directorio de imágenes (relativo al directorio actual)
$ruta_fotos = dirname(__DIR__) . '/fotos/';
$nombre_imagen = $Areferencia . '.jpg';
$imagen_actual = $_POST['imagen'] ?? 'default_product.png';

// Verificar y crear directorio si no existe
if (!file_exists($ruta_fotos)) {
    if (!mkdir($ruta_fotos, 0755, true)) {
        echo json_encode(['success' => false, 'message' => 'No se pudo crear el directorio de fotos']);
        exit;
    }
}

// Procesar imagen
if ($accion != 'ver') {
    if ($remove_image == '1') {
        // Eliminar imagen existente si existe
        if (file_exists($ruta_fotos . $nombre_imagen)) {
            if (!unlink($ruta_fotos . $nombre_imagen)) {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar la imagen anterior']);
                exit;
            }
        }
        $imagen_actual = 'default_product.png';
    } elseif (isset($_FILES['Aimagen']) && $_FILES['Aimagen']['error'] == UPLOAD_ERR_OK) {
        // Validar tipo de archivo
        $file_type = $_FILES['Aimagen']['type'];
        $valid_types = ['image/jpeg', 'image/png', 'image/jpg'];
        
        if (!in_array($file_type, $valid_types)) {
            echo json_encode(['success' => false, 'message' => 'Solo se permiten imágenes JPG o PNG']);
            exit;
        }
        
        // Validar tamaño de archivo (max 2MB)
        if ($_FILES['Aimagen']['size'] > 2097152) {
            echo json_encode(['success' => false, 'message' => 'El tamaño de la imagen no debe exceder 2MB']);
            exit;
        }
        
        // Eliminar imagen anterior si existe
        if (file_exists($ruta_fotos . $nombre_imagen)) {
            if (!unlink($ruta_fotos . $nombre_imagen)) {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar la imagen anterior']);
                exit;
            }
        }
        
        // Mover el archivo subido al directorio de fotos con el nuevo nombre
        $temp_file = $_FILES['Aimagen']['tmp_name'];
        
        // Intentar mover el archivo directamente primero
        if (move_uploaded_file($temp_file, $ruta_fotos . $nombre_imagen)) {
            $imagen_actual = $nombre_imagen;
        } else {
            // Si falla, intentar con GD
            if ($file_type == 'image/png') {
                $image = imagecreatefrompng($temp_file);
            } else {
                $image = imagecreatefromjpeg($temp_file);
            }
            
            if ($image === false) {
                echo json_encode(['success' => false, 'message' => 'Error al procesar la imagen']);
                exit;
            }
            
            // Guardar como JPG con calidad del 80%
            if (!imagejpeg($image, $ruta_fotos . $nombre_imagen, 80)) {
                echo json_encode(['success' => false, 'message' => 'Error al guardar la imagen']);
                exit;
            }
            
            imagedestroy($image);
            $imagen_actual = $nombre_imagen;
        }
    }
}

// Resto del código para guardar en la base de datos...
// [Mantener el mismo código para insertar/actualizar en la base de datos]

// Procesar según la acción
if ($accion == 'alta') {
    // Insertar nuevo producto
    $query = "INSERT INTO $tab_articulos (
        referencia, descripcion, imagen, codigobarras, stock,
        codproveedor1, codembalaje, precio_almacen, precio_tienda,
        precio_pvp, precio_iva, precio_cataiva, precio_catalogo,
        margen_detalle, margen_mayor, margen_embalaje,
        precio_compra, unidades_caja
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssssiisddddddddddi", 
        $Areferencia, 
        $Adescripcion, 
        $imagen_actual,
        $codigobarras,
        $stock,
        $codproveedor1,
        $codembalaje,
        $_POST['precio_almacen'],
        $_POST['precio_tienda'],
        $_POST['precio_pvp'],
        $_POST['precio_iva'],
        $_POST['precio_cataiva'],
        $_POST['precio_catalogo'],
        $_POST['margen_detalle'],
        $_POST['margen_mayor'],
        $_POST['margen_embalaje'],
        $precio_compra,
        $unidades_caja
    );
    
    if ($stmt->execute()) {
        actualizarStock( $mysqli, $rut_cli, $loc_emp, $Areferencia, $stock, 'ACTUALIZA' );
        echo json_encode(['success' => true, 'message' => 'Producto creado correctamente']);
    } else {
        // Si falla, eliminar la imagen recién subida
        if ($imagen_actual != 'default_product.png' && file_exists($ruta_fotos . $nombre_imagen)) {
            unlink($ruta_fotos . $nombre_imagen);
        }
        echo json_encode(['success' => false, 'message' => 'Error al crear producto: ' . $stmt->error]);
    }
    $stmt->close();

} elseif ($accion == 'modificar') {
    
    // Actualizar producto existente
    $query = "UPDATE $tab_articulos SET 
    referencia = ?, 
    descripcion = ?, 
    imagen = ?,
    codigobarras = ?,
    stock = ?,
    codproveedor1 = ?,
    codembalaje = ?,
    precio_almacen = ?,
    precio_tienda = ?,
    precio_pvp = ?,
    precio_iva = ?,
    precio_cataiva = ?,
    precio_catalogo = ?,
    margen_detalle = ?,
    margen_mayor = ?,
    margen_embalaje = ?,
    precio_compra = ?,
    unidades_caja = ?
    WHERE codarticulo = ?";
      
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssssiisddddddddddii", 
        $Areferencia, 
        $Adescripcion, 
        $imagen_actual,
        $codigobarras,
        $stock,
        $codproveedor1,
        $codembalaje,
        $_POST['precio_almacen'],
        $_POST['precio_tienda'],
        $_POST['precio_pvp'],
        $_POST['precio_iva'],
        $_POST['precio_cataiva'],
        $_POST['precio_catalogo'],
        $_POST['margen_detalle'],
        $_POST['margen_mayor'],
        $_POST['margen_embalaje'],
        $precio_compra,
        $unidades_caja,
        $codarticulo
    );
   
    if ($stmt->execute()) {
        actualizarStock( $mysqli, $rut_cli, $loc_emp, $Areferencia, $stock, 'ACTUALIZA' );
        echo json_encode(['success' => true, 'message' => ' Producto actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar producto: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}

$mysqli->close();

function actualizarStock( $conexion, $rutEmpresa, $codLocal, $codProducto, $cantidad, $operacion ) {
    // Validar operación
    if (!in_array($operacion, ['SUMA', 'RESTA', 'ACTUALIZA'])) {
        throw new Exception("Operación no válida");
    }

    // Nombre de la tabla dinámica
    $tabla = 'stock_productos_' . $rutEmpresa;

    // Verificar si el producto existe en el local
    $query = "SELECT cantidad FROM $tabla WHERE referencia = ? AND codubicacion = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("si", $codProducto, $codLocal);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $existe = false;
    } else {
        $existe = true;
    }
    $stockActual = $existe ? $result->fetch_assoc()['cantidad'] : 0;

/*  $debugQuery = $query;
    $debugQuery = str_replace('?', "'%s'", $debugQuery); 
    $params = [$codProducto, $codLocal];
    $debugQuery = vsprintf($debugQuery, $params);
    file_put_contents( 'log_stock.txt', $debugQuery."\n", FILE_APPEND );

    file_put_contents( 'log_stock.txt', $existe."\n", FILE_APPEND );
*/

    // Calcular nuevo valor
    if ( $existe==false ) {
        // Si no existe, insertar nuevo registro con cantidad positiva (o 0 si es RESTA)
        $nuevoStock = ($operacion === 'RESTA') ? 0 : $cantidad;
        
        $query = "INSERT INTO $tabla (
            referencia, codubicacion, cantidad
            ) VALUES ( ?, ?, ? )
        ";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param(
            "sid", 
            $codProducto, 
            $codLocal, 
            $nuevoStock
        );

/*      $debugQuery = $query;
        $debugQuery = str_replace('?', "'%s'", $debugQuery); 
        $params = [$codProducto, $codLocal, $nuevoStock];
        $debugQuery = vsprintf($debugQuery, $params);
        file_put_contents( 'log_stock.txt', $debugQuery."\n", FILE_APPEND );
*/

    } else {
        // Si existe, actualizar según operación
        switch ($operacion) {
            case 'SUMA':
                $nuevoStock = $stockActual + $cantidad;
                break;
            case 'RESTA':
                $nuevoStock = max(0, $stockActual - $cantidad); // No menor que 0
                break;
            case 'ACTUALIZA':
                $nuevoStock = $cantidad;
                break;
        }
        
        $query = "UPDATE $tabla SET 
            cantidad = ?
            WHERE referencia = ? AND codubicacion = ?
        ";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param(
            "dsi",
            $nuevoStock,
            $codProducto,
            $codLocal
        );

/*      $debugQuery = $query;
        $debugQuery = str_replace('?', "'%s'", $debugQuery); 
        $params = [$nuevoStock,
        $codProducto,
        $codLocal ];
        $debugQuery = vsprintf($debugQuery, $params);
        file_put_contents( 'log_stock.txt', $debugQuery."\n", FILE_APPEND );
*/

    }
    
    $stmt->execute();

    return 1;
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

?>