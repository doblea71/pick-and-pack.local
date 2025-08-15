<?php
header('Content-type: text/html; charset=utf-8');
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

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'alta';
$id = isset($_GET["id"]) ? $_GET["id"] : null;

if ( $loc_emp>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$loc_emp; } else { $tab_articulos = 'articulos_'.$rut_cli; }

// Inicializar todas las variables
$imagen = 'default_product.png';
$Areferencia = $descripcion = $cadena_busqueda = $referencia = '';
$codarticulo = 0;
$precio_almacen = $precio_tienda = $precio_pvp = $precio_iva = 0;
$precio_cataiva = $precio_catalogo = $margen_detalle = $margen_mayor = $margen_embalaje = 0;
$precio_compra = 0; // Nuevo campo
$unidades_caja = 0; // Nuevo campo

// Obtener proveedores para el select
$proveedores = [];
$query_proveedores = "
    SELECT 
        codproveedor, nombre 
    FROM proveedores_$rut_cli 
    WHERE borrado = '0' 
    ORDER BY nombre
";
$result_proveedores = $mysqli->query($query_proveedores);
if ($result_proveedores) {
    while ($row_prov = $result_proveedores->fetch_assoc()) {
        $proveedores[] = $row_prov;
    }
}

// Obtener embalajes para el select
$embalajes = [];
$query_embalajes = "SELECT codembalaje, nombre FROM embalajes WHERE borrado = '0' ORDER BY nombre";
$result_embalajes = $mysqli->query($query_embalajes);
if ($result_embalajes) {
    while ($row_emb = $result_embalajes->fetch_assoc()) {
        $embalajes[] = $row_emb;
    }
}

// Cargar datos existentes si hay ID
if ($id && ($accion == 'modificar' || $accion == 'ver')) {
    $query = "
        SELECT * 
        FROM $tab_articulos 
        WHERE codarticulo = ?
    ";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $codarticulo = $row['codarticulo'];
        $Areferencia = trim($row['referencia']);
        $descripcion = $row['descripcion'];
        $imagen = $row['imagen'] ?: 'default_product.png';
        $precio_almacen = $row['precio_almacen'];
        $precio_tienda = $row['precio_tienda'];
        $precio_pvp = $row['precio_pvp'];
        $precio_iva = $row['precio_iva'];
        $precio_cataiva = $row['precio_cataiva'];
        $precio_catalogo = $row['precio_catalogo'];
        $margen_detalle = $row['margen_detalle'];
        $margen_mayor = $row['margen_mayor'];
        $margen_embalaje = $row['margen_embalaje'];

        $codigobarras = $row['codigobarras'] ?? '';
        $stock = $row['stock'] ?? 0;
        $codproveedor1 = $row['codproveedor1'] ?? '';
        $codembalaje = $row['codembalaje'] ?? '';

        $precio_compra = $row['precio_compra']; // Nuevo campo
        $unidades_caja = $row['unidades_caja']; // Nuevo campo

        $stock=obtenerStockProducto( $mysqli, $rut_cli, $loc_emp, $Areferencia );

    }
    $stmt->close();
}

// Verificar si existe la imagen física
$ruta_fotos = dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/fotos/";
$imagen_path = $ruta_fotos . $Areferencia . '.jpg';
if ($Areferencia && !file_exists($imagen_path)) {
    $imagen = 'default_product.png';
}

function obtenerStockProducto( $conexion, $rutEmpresa, $localEmpresa, $codigoProducto ) {
 
    // Construir el nombre de la tabla dinámicamente
    $nombreTabla = 'stock_productos_' . $rutEmpresa;

    // Preparar la consulta SQL
    $sql = "
        SELECT cantidad 
        FROM stock_productos_$rutEmpresa
        WHERE 
            referencia = ? AND 
            codubicacion = ? 
        LIMIT 1
    ";
    // Usar sentencias preparadas para mayor seguridad
    $stmt = $conexion->prepare($sql);

    // Vincular parámetros
    $stmt->bind_param("si", $codigoProducto, $localEmpresa);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Verificar si se encontraron resultados
    if ($resultado->num_rows === 0) {
        return 0;
    }

    // Obtener la cantidad
    $fila = $resultado->fetch_assoc();
    $cantidad = $fila['cantidad'];

    // Cerrar la sentencia
    $stmt->close();

    return $cantidad;
}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($accion) ?> Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .required-field::after { content: " *"; color: red; }
        .form-section { margin-bottom: 25px; border: 1px solid #dee2e6; border-radius: 5px; padding: 20px; }
        .form-header { 
            background-color: #f8f9fa; 
            padding: 10px 15px;
            margin: -20px -20px 20px -20px;
            border-radius: 5px 5px 0 0;
            border-left: 4px solid #0d6efd;
        }
        .input-group-text { min-width: 40px; justify-content: center; }
        .form-control[type="number"] { text-align: right; }
        .is-invalid { border-color: #dc3545; }
        .invalid-feedback { color: #dc3545; font-size: 0.875em; }
        .image-preview { 
            max-width: 200px; 
            max-height: 200px;
            margin-top: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .image-container {
            text-align: center;
            margin-bottom: 15px;
        }
        .btn-remove-image {
            margin-top: 10px;
        }

        /* Estilo adicional para el código de barras */
        .barcode-container {
            margin: 15px 0;
            text-align: center;
        }
        #barcode {
            height: 60px;
            margin-top: 10px;
        }

        .sin-flechas::-webkit-inner-spin-button,
        .sin-flechas::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .sin-flechas {
            appearance: textfield;
        }

    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">
                            <i class="bi bi-box-seam"></i> <?php echo strtoupper($accion) ?> PRODUCTO
                        </h3>
                    </div>
                    
                    <div class="card-body">
                        <form id="formulario" name="formulario" method="post" action="guardar_productos.php" enctype="multipart/form-data">
                            <!-- Grupo 1: Propiedades Generales -->
                            <div class="form-section">
                                <h5 class="form-header text-primary">
                                    <i class="bi bi-box-seam"></i> Propiedades Generales
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="Areferencia" class="form-label required-field">Código del Producto</label>
                                        <input 
                                            type="text"
                                            maxlength="10" 
                                            class="form-control" 
                                            id="Areferencia" 
                                            name="Areferencia" 
                                            value="<?= htmlspecialchars($Areferencia) ?>" 
                                            <?= ($accion != "alta") ? "readonly" : "" ?> 
                                            required >
                                    </div>
                                    <div class="col-md-6">
                                        <label for="Adescripcion" class="form-label required-field">Descripción</label>
                                        <textarea class="form-control" id="Adescripcion" name="Adescripcion" rows="2"
                                                  <?= ($accion == "ver") ? "readonly" : "" ?> required><?= htmlspecialchars($descripcion) ?></textarea>
                                    </div>
                                    
                                    <!-- Campo para subir imagen -->
                                    <div class="col-md-12">
                                        <label for="Aimagen" class="form-label">Imagen del Producto</label>
                                        <?php if ($accion != "alta" && $imagen != 'default_product.png'): ?>
                                            <div class="image-container">
                                                <img src="../fotos/<?= htmlspecialchars($Areferencia) ?>.jpg?<?= time() ?>" 
                                                     alt="Imagen actual del producto" 
                                                     class="image-preview img-thumbnail"
                                                     id="imagePreview">
                                                <?php if ($accion != "ver"): ?>
                                                    <div>
                                                        <button type="button" class="btn btn-danger btn-sm btn-remove-image" 
                                                                id="btnRemoveImage">
                                                            <i class="bi bi-trash"></i> Eliminar Imagen
                                                        </button>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($accion != "ver"): ?>
                                            <input type="file" class="form-control" id="Aimagen" name="Aimagen" 
                                                   accept="image/jpeg, image/png">
                                            <div class="form-text">Formatos aceptados: JPG, PNG. Tamaño máximo: 2MB</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="codigobarras" class="form-label">Código de Barras (EAN13)</label>
                                        <input type="text" class="form-control" id="codigobarras" name="codigobarras" 
                                            value="<?= htmlspecialchars($codigobarras) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>
                                            maxlength="13" > 
                                        <div class="barcode-container">
                                            <svg id="barcode"></svg>
                                        </div>
                                    </div>
                                    
                                    <!-- Nuevo campo: Stock -->
                                    <div class="col-md-6">
                                        <label for="stock" class="form-label">Stock</label>
                                        <input type="number" step="1" class="form-control sin-flechas" id="stock" name="stock" 
                                            value="<?= htmlspecialchars($stock) ?>" <?= ($accion == "ver") ? "readonly" : "" ?> min="0">
                                    </div>

                                </div>
                            </div>

                            <div class="form-section">
                                <h5 class="form-header text-primary">
                                    <i class="bi bi-diagram-3"></i> Relaciones
                                </h5>
                                <div class="row g-3">
                                    <!-- Select de Proveedor -->
                                    <div class="col-md-6">
                                        <label for="codproveedor1" class="form-label">Proveedor Principal</label>
                                        <select class="form-select" id="codproveedor1" name="codproveedor1" <?= ($accion == "ver") ? "disabled" : "" ?>>
                                            <option value="">-- Seleccione un proveedor --</option>
                                            <?php foreach ($proveedores as $proveedor): ?>
                                                <option value="<?= $proveedor['codproveedor'] ?>" 
                                                    <?= (isset($codproveedor1) && $codproveedor1 == $proveedor['codproveedor']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($proveedor['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Select de Embalaje -->
                                    <div class="col-md-6">
                                        <label for="codembalaje" class="form-label">Tipo de Embalaje</label>
                                        <select class="form-select" id="codembalaje" name="codembalaje" <?= ($accion == "ver") ? "disabled" : "" ?>>
                                            <option value="">-- Seleccione un embalaje --</option>
                                            <?php foreach ($embalajes as $embalaje): ?>
                                                <option value="<?= $embalaje['codembalaje'] ?>" 
                                                    <?= (isset($codembalaje) && $codembalaje == $embalaje['codembalaje']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($embalaje['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Grupo 5: Precio de Compra -->
                            <div class="form-section">
                                <h5 class="form-header text-primary">
                                    <i class="bi bi-cash-coin"></i> Precio de Compra
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="precio_compra" class="form-label">Precio de Compra</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="precio_compra" name="precio_compra" 
                                                value="<?= htmlspecialchars($precio_compra) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="unidades_caja" class="form-label">Unidades por Caja</label>
                                        <input type="number" step="1" class="form-control sin-flechas" id="unidades_caja" name="unidades_caja" 
                                            value="<?= htmlspecialchars($unidades_caja) ?>" <?= ($accion == "ver") ? "readonly" : "" ?> min="0">
                                    </div>
                                </div>
                            </div>

                            <!-- Grupo 2: Precios al Detalle -->
                            <div class="form-section">
                                <h5 class="form-header text-primary">
                                    <i class="bi bi-tag"></i> Precios al Detalle
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="precio_almacen" class="form-label">Precio Detalle (con IVA)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="precio_almacen" name="precio_almacen" 
                                                   value="<?= htmlspecialchars($precio_almacen) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="precio_tienda" class="form-label">Neto al Detalle (sin IVA)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="precio_tienda" name="precio_tienda" 
                                                   value="<?= htmlspecialchars($precio_tienda) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="margen_detalle" class="form-label">Margen Detalle (%)</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="margen_detalle" name="margen_detalle" 
                                                   value="<?= htmlspecialchars($margen_detalle) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Grupo 3: Precios al por Mayor -->
                            <div class="form-section">
                                <h5 class="form-header text-primary">
                                    <i class="bi bi-tags"></i> Precios al por Mayor
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="precio_pvp" class="form-label">Precio Mayorista (con IVA)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="precio_pvp" name="precio_pvp" 
                                                   value="<?= htmlspecialchars($precio_pvp) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="precio_iva" class="form-label">Neto al Mayor (sin IVA)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="precio_iva" name="precio_iva" 
                                                   value="<?= htmlspecialchars($precio_iva) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="margen_mayor" class="form-label">Margen Mayorista (%)</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="margen_mayor" name="margen_mayor" 
                                                   value="<?= htmlspecialchars($margen_mayor) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Grupo 4: Precios por Embalaje -->
                            <div class="form-section">
                                <h5 class="form-header text-primary">
                                    <i class="bi bi-boxes"></i> Precios por Embalaje
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="precio_cataiva" class="form-label">Precio Embalaje (con IVA)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="precio_cataiva" name="precio_cataiva" 
                                                   value="<?= htmlspecialchars($precio_cataiva) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="precio_catalogo" class="form-label">Neto Embalaje (sin IVA)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="precio_catalogo" name="precio_catalogo" 
                                                   value="<?= htmlspecialchars($precio_catalogo) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="margen_embalaje" class="form-label">Margen Embalaje (%)</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control sin-flechas" id="margen_embalaje" name="margen_embalaje" 
                                                   value="<?= htmlspecialchars($margen_embalaje) ?>" <?= ($accion == "ver") ? "readonly" : "" ?>>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Botones y campos ocultos -->
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary" onclick="cerrarVentana()">
                                    <i class="bi bi-arrow-left"></i> Volver
                                </button>
                                
                                <?php if ($accion != "ver") : ?>
                                    <div>
                                        <button type="button" class="btn btn-danger me-2" onclick="limpiarFormulario()">
                                            <i class="bi bi-eraser"></i> Limpiar
                                        </button>
                                        <button type="submit" class="btn btn-primary" id="btnGuardar">
                                            <i class="bi bi-save"></i> Guardar
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <input type="hidden" id="codarticulo" name="codarticulo" value="<?= $codarticulo ?>">
                            <input type="hidden" id="imagen" name="imagen" value="<?= $imagen ?>">
                            <input type="hidden" id="accion" name="accion" value="<?= $accion ?>">
                            <input type="hidden" id="id" name="id" value="<?= $id ?>">
                            <input type="hidden" id="remove_image" name="remove_image" value="0">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            // Generar código de barras inicial

            if (document.getElementById('codigobarras').value) {

                const codigoBarras = document.getElementById('codigobarras').value;
                const longitud = codigoBarras.length; // Devuelve el número de caracteres
                if ( longitud==13 ) {

                    JsBarcode("#barcode", document.getElementById('codigobarras').value, {
                    format: "EAN13",
                    lineColor: "#000",
                    width: 2,
                    height: 60,
                    displayValue: true
                    });

                }

            }

            document.getElementById('Areferencia').addEventListener('blur', async function() {
                if (document.getElementById('accion').value === 'alta') {
                    const codigo = this.value.trim();
                    
                    if (codigo) {
                        try {
                            const response = await fetch('validar_referencia.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: 'referencia=' + encodeURIComponent(codigo)
                            });
                            
                            const data = await response.json();
                            console.log('Respuesta del servidor:', data); // Para depuración
                            
                            if (data.existe) {
                                alert(`El código "${codigo.toUpperCase()}" ya está registrado en el sistema`);
                                //this.focus();
                                //this.select();
                            }
                        } catch (error) {
                            console.error('Error en validación:', error);
                            alert('Error al verificar el código. Intente nuevamente.');
                        }
                    }
                }
            });

            // Actualizar código de barras al cambiar el valor
            document.getElementById('codigobarras').addEventListener('input', function() {
                if (this.value.length === 13 && /^\d+$/.test(this.value)) {
                    JsBarcode("#barcode", this.value, {
                        format: "EAN13",
                        lineColor: "#000",
                        width: 2,
                        height: 60,
                        displayValue: true
                    });
                } else {
                    document.getElementById('barcode').innerHTML = '';
                }
            });

            document.getElementById('precio_compra').addEventListener('input', calcularPreciosDesdeCompra);
            document.getElementById('margen_detalle').addEventListener('input', calcularPreciosDesdeCompra);
            document.getElementById('margen_mayor').addEventListener('input', calcularPreciosDesdeCompra);
            document.getElementById('margen_embalaje').addEventListener('input', calcularPreciosDesdeCompra);

            // Mantener estos listeners para cuando se editen los precios directamente
            precio_tienda.addEventListener('input', function() {
                const neto = parseFloat(this.value) || 0;
                if (neto > 0) {
                    const precioCompra = parseFloat(document.getElementById('precio_compra').value) || 0;
                    if (precioCompra > 0) {
                        const nuevoMargen = ((neto / precioCompra) - 1) * 100;
                        document.getElementById('margen_detalle').value = nuevoMargen.toFixed(2);
                    }
                    precioAlmacen.value = calcularPrecioConIva(neto).toFixed(2);
                } else {
                    precioAlmacen.value = '';
                }
            });

            precio_iva.addEventListener('input', function() {
                const neto = parseFloat(this.value) || 0;
                if (neto > 0) {
                    const precioCompra = parseFloat(document.getElementById('precio_compra').value) || 0;
                    if (precioCompra > 0) {
                        const nuevoMargen = ((neto / precioCompra) - 1) * 100;
                        document.getElementById('margen_mayor').value = nuevoMargen.toFixed(2);
                    }
                    precioPvp.value = calcularPrecioConIva(neto).toFixed(2);
                } else {
                    precioPvp.value = '';
                }
            });

            precio_catalogo.addEventListener('input', function() {
                const neto = parseFloat(this.value) || 0;
                if (neto > 0) {
                    const precioCompra = parseFloat(document.getElementById('precio_compra').value) || 0;
                    if (precioCompra > 0) {
                        const nuevoMargen = ((neto / precioCompra) - 1) * 100;
                        document.getElementById('margen_embalaje').value = nuevoMargen.toFixed(2);
                    }
                    precioCataIva.value = calcularPrecioConIva(neto).toFixed(2);
                } else {
                    precioCataIva.value = '';
                }
            });


        });

        function calcularPreciosDesdeCompra() {
            const precioCompra = parseFloat(document.getElementById('precio_compra').value) || 0;
            
            if (precioCompra > 0) {
                // Obtener márgenes
                const margenDetalle = parseFloat(document.getElementById('margen_detalle').value) || 0;
                const margenMayor = parseFloat(document.getElementById('margen_mayor').value) || 0;
                const margenEmbalaje = parseFloat(document.getElementById('margen_embalaje').value) || 0;
                
                // Calcular precios netos (sin IVA)
                const precioNetoDetalle = precioCompra * (1 + margenDetalle/100);
                const precioNetoMayor = precioCompra * (1 + margenMayor/100);
                const precioNetoEmbalaje = precioCompra * (1 + margenEmbalaje/100);
                
                // Actualizar campos netos
                document.getElementById('precio_tienda').value = precioNetoDetalle.toFixed(2);
                document.getElementById('precio_iva').value = precioNetoMayor.toFixed(2);
                document.getElementById('precio_catalogo').value = precioNetoEmbalaje.toFixed(2);
                
                // Calcular precios con IVA
                document.getElementById('precio_almacen').value = (precioNetoDetalle * 1.19).toFixed(2);
                document.getElementById('precio_pvp').value = (precioNetoMayor * 1.19).toFixed(2);
                document.getElementById('precio_cataiva').value = (precioNetoEmbalaje * 1.19).toFixed(2);
            }
        }

        // Función para cerrar la ventana
        function cerrarVentana() {
            if (window.opener && !window.opener.closed) {
                window.opener.location.reload();
            }
            window.close();
        }

        // Función para limpiar el formulario
        function limpiarFormulario() {
            if (confirm('¿Está seguro que desea limpiar todos los campos?')) {
                document.getElementById('formulario').reset();
                limpiarErrores();
                
                // Restablecer la imagen a default si hay vista previa
                const imagePreview = document.getElementById('imagePreview');
                if (imagePreview) {
                    imagePreview.src = 'default_product.png';
                }
                
                // Restablecer el campo de archivo
                const fileInput = document.getElementById('Aimagen');
                if (fileInput) {
                    fileInput.value = '';
                }
                
                // Restablecer bandera de eliminación
                document.getElementById('remove_image').value = '0';
            }
        }

        // Función para validar campos obligatorios
        function validarFormulario() {
            limpiarErrores();
            let valido = true;
            const codigo = document.getElementById('Areferencia').value.trim();
            const descripcion = document.getElementById('Adescripcion').value.trim();

            if (codigo === '') {
                mostrarError('Areferencia', 'Por favor ingrese el código del producto');
                valido = false;
            }

            if (descripcion === '') {
                mostrarError('Adescripcion', 'Por favor ingrese la descripción del producto');
                valido = false;
            }

            return valido;
        }

        // Función para validar referencia única
        async function validarReferenciaUnica(referencia) {
            try {
                const response = await fetch('validar_referencia.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `referencia=${encodeURIComponent(referencia)}`
                });
                return await response.json();
            } catch (error) {
                console.error('Error validando referencia:', error);
                return { existe: false };
            }
        }

        // Función para mostrar errores
        function mostrarError(campoId, mensaje) {
            const campo = document.getElementById(campoId);
            campo.classList.add('is-invalid');
            
            let errorMsg = campo.parentNode.querySelector('.invalid-feedback');
            if (!errorMsg) {
                errorMsg = document.createElement('div');
                errorMsg.className = 'invalid-feedback';
                campo.parentNode.appendChild(errorMsg);
            }
            errorMsg.textContent = mensaje;
        }

        // Función para limpiar errores
        function limpiarErrores() {
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            document.querySelectorAll('.invalid-feedback').forEach(el => {
                el.textContent = '';
            });
        }

        // Función para mostrar vista previa de la imagen seleccionada
        function mostrarVistaPrevia(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                const imagePreview = document.getElementById('imagePreview');
                
                reader.onload = function(e) {
                    if (!imagePreview) {
                        // Crear elemento de imagen si no existe
                        const container = input.closest('.col-md-12');
                        const previewContainer = document.createElement('div');
                        previewContainer.className = 'image-container';
                        
                        const img = document.createElement('img');
                        img.id = 'imagePreview';
                        img.className = 'image-preview img-thumbnail';
                        img.src = e.target.result;
                        img.alt = 'Vista previa de la imagen';
                        
                        previewContainer.appendChild(img);
                        container.appendChild(previewContainer);
                    } else {
                        imagePreview.src = e.target.result;
                    }
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Evento para eliminar imagen
        document.addEventListener('DOMContentLoaded', function() {
            const btnRemoveImage = document.getElementById('btnRemoveImage');
            if (btnRemoveImage) {
                btnRemoveImage.addEventListener('click', function() {
                    if (confirm('¿Está seguro que desea eliminar la imagen actual?')) {
                        document.getElementById('remove_image').value = '1';
                        const imagePreview = document.getElementById('imagePreview');
                        if (imagePreview) {
                            imagePreview.src = 'default_product.png';
                        }
                        const fileInput = document.getElementById('Aimagen');
                        if (fileInput) {
                            fileInput.value = '';
                        }
                    }
                });
            }
            
            // Evento para vista previa de imagen
            const fileInput = document.getElementById('Aimagen');
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    // Validar tipo y tamaño de archivo
                    const file = this.files[0];
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    const validTypes = ['image/jpeg', 'image/png'];
                    
                    if (file && validTypes.indexOf(file.type) === -1) {
                        alert('Por favor seleccione un archivo de imagen válido (JPG o PNG).');
                        this.value = '';
                        return;
                    }
                    
                    if (file && file.size > maxSize) {
                        alert('El tamaño de la imagen no debe exceder los 2MB.');
                        this.value = '';
                        return;
                    }
                    
                    mostrarVistaPrevia(this);
                    document.getElementById('remove_image').value = '0';
                });
            }

            // Event listeners para campos de texto
            document.getElementById('Areferencia').addEventListener('input', function() {
                this.classList.remove('is-invalid');
                const errorMsg = this.parentNode.querySelector('.invalid-feedback');
                if (errorMsg) errorMsg.textContent = '';
            });

            // Constante de IVA (ajusta según tu país)
            const IVA_PORCENTAJE = 19; // 19% de IVA como ejemplo

            // Funciones de cálculo
            function calcularNeto(precioConIva) {
                return precioConIva / (1 + (IVA_PORCENTAJE / 100));
            }

            function calcularPrecioConIva(neto) {
                return neto * (1 + (IVA_PORCENTAJE / 100));
            }

            // Actualización bidireccional para DETALLE
            const precioAlmacen = document.getElementById('precio_almacen');
            const precioTienda = document.getElementById('precio_tienda');
            
            if (precioAlmacen && precioTienda) {
                precioAlmacen.addEventListener('input', function() {
                    const conIva = parseFloat(this.value) || 0;
                    if (conIva > 0) {
                        precioTienda.value = calcularNeto(conIva).toFixed(2);
                    } else {
                        precioTienda.value = '';
                    }
                });
                
                precioTienda.addEventListener('input', function() {
                    const neto = parseFloat(this.value) || 0;
                    if (neto > 0) {
                        precioAlmacen.value = calcularPrecioConIva(neto).toFixed(2);
                    } else {
                        precioAlmacen.value = '';
                    }
                });
            }

            // Actualización bidireccional para MAYORISTA
            const precioPvp = document.getElementById('precio_pvp');
            const precioIva = document.getElementById('precio_iva');
            
            if (precioPvp && precioIva) {
                precioPvp.addEventListener('input', function() {
                    const conIva = parseFloat(this.value) || 0;
                    if (conIva > 0) {
                        precioIva.value = calcularNeto(conIva).toFixed(2);
                    } else {
                        precioIva.value = '';
                    }
                });
                
                precioIva.addEventListener('input', function() {
                    const neto = parseFloat(this.value) || 0;
                    if (neto > 0) {
                        precioPvp.value = calcularPrecioConIva(neto).toFixed(2);
                    } else {
                        precioPvp.value = '';
                    }
                });
            }

            // Actualización bidireccional para EMBALAJE
            const precioCataIva = document.getElementById('precio_cataiva');
            const precioCatalogo = document.getElementById('precio_catalogo');
            
            if (precioCataIva && precioCatalogo) {
                precioCataIva.addEventListener('input', function() {
                    const conIva = parseFloat(this.value) || 0;
                    if (conIva > 0) {
                        precioCatalogo.value = calcularNeto(conIva).toFixed(2);
                    } else {
                        precioCatalogo.value = '';
                    }
                });
                
                precioCatalogo.addEventListener('input', function() {
                    const neto = parseFloat(this.value) || 0;
                    if (neto > 0) {
                        precioCataIva.value = calcularPrecioConIva(neto).toFixed(2);
                    } else {
                        precioCataIva.value = '';
                    }
                });
            }

            // Validación para números negativos
            document.querySelectorAll('input[type="number"]').forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value < 0) {
                        this.value = '';
                        mostrarError(this.id, 'El valor no puede ser negativo');
                    }
                });
            });
        });

        // Manejo del envío del formulario
        document.getElementById('formulario').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!validarFormulario()) return;
            
            if (document.getElementById('accion').value === 'alta') {
                const referencia = document.getElementById('Areferencia').value.trim();
                const validacion = await validarReferenciaUnica(referencia);
                
                if (validacion.existe) {
                    alert("Este codigo ya existe, por favor ingrese un código nuevo...");
                    return;
                }
            }

            const btnGuardar = document.getElementById('btnGuardar');
            btnGuardar.disabled = true;
            btnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';
            
            try {
                const formData = new FormData(this);
                const response = await fetch('guardar_productos.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert(data.message);
                    cerrarVentana();
                } else {
                    if (data.field) {
                        mostrarError(data.field, data.message);
                        document.getElementById(data.field).focus();
                    } else {
                        throw new Error(data.message || 'Error al guardar');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al guardar: ' + error.message);
            } finally {
                btnGuardar.disabled = false;
                btnGuardar.innerHTML = '<i class="bi bi-save"></i> Guardar';
            }
        });

    </script>
</body>
</html>