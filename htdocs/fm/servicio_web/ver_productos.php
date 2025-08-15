<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
if (!isset($_SESSION['datos_sesion']['username'])) {
    header("Location: login.php");
    exit;
}
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
$ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];

$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

if ( $loc_emp>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$loc_emp; } else { $tab_articulos = 'articulos_'.$rut_cli; }

$titulo_pagina = 'ARTÍCULOS';

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';
$proveedor_filter = isset($_GET['proveedor_filter']) ? (int)$_GET['proveedor_filter'] : 0;
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'codarticulo';
$order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

$registros_por_pagina = 4;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Obtener lista de proveedores para el select
$proveedores_sql = "SELECT codproveedor, nombre, nif FROM proveedores_$rut_cli WHERE 1 ORDER BY nombre";
$proveedores_result = $mysqli->query($proveedores_sql);

$total_registros_sql = "SELECT COUNT(*) as total FROM $tab_articulos WHERE 1";
if (!empty($search_text)) {
    $total_registros_sql .= " AND (
        referencia LIKE '%$search_text%' OR
        descripcion LIKE '%$search_text%' OR
        codigobarras LIKE '%$search_text%'
    )";
}
if ($proveedor_filter > 0) {
    $total_registros_sql .= " AND codproveedor1 = $proveedor_filter";
}
$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

$sql = "SELECT a.codarticulo, a.referencia, a.descripcion, a.stock, a.precio_almacen, a.codembalaje, a.unidades_caja,
               a.precio_pvp, a.precio_iva, a.precio_cataiva, a.precio_catalogo, a.codigobarras, a.precio_compra,
               p.nif as proveedor_nif, p.nombre as proveedor_nombre 
        FROM $tab_articulos a
        LEFT JOIN proveedores_$rut_cli p ON a.codproveedor1 = p.codproveedor 
        WHERE 1=1
";  
if (!empty($search_text)) {
    $sql .= " AND (
        a.referencia LIKE '%$search_text%' OR
        a.descripcion LIKE '%$search_text%' OR
        a.codigobarras LIKE '%$search_text%'
    )";
}
if ($proveedor_filter > 0) {
    $sql .= " AND a.codproveedor1 = $proveedor_filter";
}
$sql .= " ORDER BY $order_by $order_direction LIMIT $offset, $registros_por_pagina";

$result = $mysqli->query($sql);
if (!$result) {
    die("Error en la consulta: " . $mysqli->error);
}

function generate_order_url($column, $current_order_by, $current_order_direction) {
    $order_direction = ($current_order_by === $column && $current_order_direction === 'asc') ? 'desc' : 'asc';
    return "?order_by=$column&order_direction=$order_direction";
}

function obtenerImagenProducto($referencia) {
    $ruta_fotos = dirname(__DIR__) . '/fotos/';
    $imagen_path = $ruta_fotos . $referencia . '.jpg';
    
    if (file_exists($imagen_path)) {
        return '../fotos/' . $referencia . '.jpg?' . filemtime($imagen_path);
    } else {
        return "../fotos/nuevaimagen.jpg";
    }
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

function obtenerEmbalajeProducto( $conexion, $codembalaje ) {
 
    // Preparar la consulta SQL
    $sql = "
        SELECT * 
        FROM embalajes
        WHERE 
            codembalaje = ? AND 
            borrado = '0' 
        LIMIT 1
    ";
    // Usar sentencias preparadas para mayor seguridad
    $stmt = $conexion->prepare($sql);

    // Vincular parámetros
    $stmt->bind_param( "i", $codembalaje );
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Verificar si se encontraron resultados
    if ($resultado->num_rows === 0) {
        return 0;
    }

    // Obtener la cantidad
    $fila = $resultado->fetch_assoc();
    $nombre = $fila['nombre'];

    // Cerrar la sentencia
    $stmt->close();

    return $nombre;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Artículos</title>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <style>
         .imagen-producto {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 5px;
        }

        body { 
            background-color: #F9F9F9; 
            color: black; 
            padding: 0;
            margin: 0;
        }
        .container-fluid {
            max-width: 98%;
            padding: 0 15px;
        }
        .container-box { 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); 
            margin-top: 15px;
        }
        .table-hover tbody tr:hover { 
            background-color: #e6f2ff; 
        }
        .btn-primary { 
            background-color: #0A74DA; 
            border-color: #0A74DA; 
        }
        .btn-warning { 
            background-color: #FF8C00; 
            border-color: #FF8C00; 
            color: white; 
        }
        .btn-danger { 
            background-color: #DC3545; 
            border-color: #DC3545; 
            color: white; 
        }
        th, td { 
            text-align: left; 
            vertical-align: middle; 
            white-space: nowrap;
        }
        .table tbody tr td {
            padding-top: 8px;
            padding-bottom: 8px;
        }
        .pagination {
            margin-top: 20px !important;
            padding-top: 10px !important;
        }
        .search-container {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        .search-container .form-control {
            flex-grow: 1;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .action-buttons .btn {
            padding: 0.25rem 0.5rem !important;
            font-size: 0.75rem !important;
            line-height: 1.3 !important;
            height: 28px !important;
        }
        .table .btn-warning,
        .table .btn-danger {
            min-width: 60px;
        }

        /* Botones específicos de acciones */
        .table .btn-warning,
        .table .btn-danger {
            padding: 0.25rem 0.5rem !important;
            font-size: 0.75rem !important;
            line-height: 1.3 !important;
            height: 28px !important;
        }

        .actual-input {
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .actual-input.is-valid {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .btn-cargar {
            padding: 0.25rem 0.5rem !important;
            font-size: 0.75rem !important;
            line-height: 1.3 !important;
            height: 28px !important;
        }
        
        .barcode-small {
            height: 70px;
            width: 100%;
            max-width: 180px;
            display: block;
            margin: 0 auto;
        }

        .barcode-container {
            padding: 5px;
            background: white;
            border: 1px solid #eee;
            border-radius: 4px;
            display: inline-block;
        }

    </style>

    <script>
        function openPopup(url) {
            window.open(url, 'popupWindow', 'width=900,height=750,scrollbars=yes');
        }
        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                document.getElementById("search_text").value = "";
                window.location.href = window.location.pathname;
            }
        });
        function inicio() {
            document.getElementById("search_text").focus();
            document.getElementById("titulo-pvnta").innerText = document.getElementById("titulo_pagina").value;
        }

        function eliminarArticulo(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este artículo?")) {
                fetch(`eliminar_articulo.php?id=${id}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Artículo eliminado correctamente.");
                        window.location.reload();
                    } else {
                        alert("Error al eliminar el artículo: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Error al eliminar el artículo.");
                });
            }
        }
        document.addEventListener("keydown", function(event) {
            if (event.key === "ArrowRight") {
                let nextPage = <?php echo min($total_paginas, $pagina_actual + 1); ?>;
                if (nextPage > <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + nextPage + "&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=" + encodeURIComponent(document.getElementById("search_text").value) + "&proveedor_filter=" + document.getElementById("proveedor_filter").value;
                }
            }
            if (event.key === "ArrowLeft") {
                let prevPage = <?php echo max(1, $pagina_actual - 1); ?>;
                if (prevPage < <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + prevPage + "&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=" + encodeURIComponent(document.getElementById("search_text").value) + "&proveedor_filter=" + document.getElementById("proveedor_filter").value;
                }
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Seleccionar solo los elementos SVG que existen realmente
            document.querySelectorAll('.barcode-small').forEach(svgElement => {
                const barcodeValue = svgElement.getAttribute('jsbarcode-value');
                if (barcodeValue && barcodeValue.length === 13) {
                    JsBarcode(svgElement, barcodeValue, {
                        format: "EAN13",
                        lineColor: "#000",
                        width: 2,
                        height: 50,
                        displayValue: true,
                        fontSize: 12,
                        textMargin: 5,
                        margin: 10
                    });
                }
            });
        });

        function exportarArticulos() {
            // Crear un formulario temporal para enviar los parámetros de búsqueda
            const form = document.createElement('form');
            form.method = 'post';
            form.action = 'exportar_articulos.php';
                
            // Agregar campos ocultos con los parámetros de búsqueda actuales
            const searchParams = document.querySelector('form').elements;
            for (let i = 0; i < searchParams.length; i++) {
                if (searchParams[i].name) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = searchParams[i].name;
                    input.value = searchParams[i].value;
                    form.appendChild(input);
                }
            }
                
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }        
        
    </script>
</head>
<body onLoad="inicio();">

<div class="container-fluid">
    <div class="container-box">
        <h2 id="titulo-pvnta" class="text-center">ARTÍCULOS</h2>
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <label for="search_text" class="form-label"></label>
                <input type="text" id="search_text" name="search_text" class="form-control" placeholder="Ingrese Referencia, Descripción o Código de Barras" value="<?php echo htmlspecialchars($search_text); ?>">
            </div>
            <div class="col-md-3">
                <label for="proveedor_filter" class="form-label"></label>
                <select id="proveedor_filter" name="proveedor_filter" class="form-select">
                    <option value="0">Todos los proveedores</option>
                    <?php while ($proveedor = $proveedores_result->fetch_assoc()): ?>
                        <option value="<?php echo $proveedor['codproveedor']; ?>" <?php echo $proveedor_filter == $proveedor['codproveedor'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($proveedor['nombre']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <!-- Nuevo botón de exportación -->
                <button type="button" class="btn btn-info w-50 me-2" onclick="exportarArticulos()">
                    <i class="fas fa-file-excel"></i> Exportar
                </button>
                <button type="submit" class="btn btn-primary w-50 me-2">Buscar</button>
                <button type="button" class="btn btn-success w-50" onclick="openPopup('nuevo_editar_articulo.php?accion=alta');">Nuevo</button>
            </div>
        </form>
    </div>

    <div class="table-responsive container-box mt-1">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Foto</th>
                    <th><a href="<?php echo generate_order_url('referencia', $order_by, $order_direction); ?>">SKU</a></th>
                    <th><a href="<?php echo generate_order_url('descripcion', $order_by, $order_direction); ?>">Nombre</a></th>
                    <th><a href="<?php echo generate_order_url('descripcion', $order_by, $order_direction); ?>">EAN</a></th>

                    <th><a>Embalaje</a></th>
                    <th><a>Unidades</a></th>
                    
                    <th><a href="<?php echo generate_order_url('stock', $order_by, $order_direction); ?>">Stock</a></th>
                    <th><a>Compra</a></th>
                    <th><a href="<?php echo generate_order_url('precio_almacen', $order_by, $order_direction); ?>">Detalle</a></th>
                    <th><a href="<?php echo generate_order_url('precio_pvp', $order_by, $order_direction); ?>">Mayor</a></th>
                    <th><a href="<?php echo generate_order_url('precio_cataiva', $order_by, $order_direction); ?>">Embalaje</a></th>
                    <th>Proveedor</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="<?php echo obtenerImagenProducto($row['referencia']); ?>" 
                                alt="Imagen del producto" 
                                class="imagen-producto"
                                style="max-width: 80px; max-height: 80px;">
                        </td>
                        <td><?php echo htmlspecialchars($row['referencia']); ?></td>
                        <td><?php echo htmlspecialchars($row['descripcion']); ?></td>

                        <td>
                            <?php if (!empty($row['codigobarras']) && strlen($row['codigobarras']) == 13): ?>
                                <div class="barcode-container">
                                    <svg class="barcode-small"
                                        jsbarcode-value="<?= htmlspecialchars($row['codigobarras']) ?>"
                                        jsbarcode-format="EAN13"
                                        jsbarcode-lineColor="var(--bs-primary)"
                                        jsbarcode-width="2"
                                        jsbarcode-height="50"
                                        jsbarcode-displayValue="true"
                                        jsbarcode-fontSize="12"
                                        jsbarcode-textMargin="5">
                                    </svg>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">Sin código</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php 
                                $codembalaje=$row['codembalaje'];
                                $nomembalaje = obtenerEmbalajeProducto( $mysqli, $codembalaje );
                                echo $nomembalaje; 
                            ?>
                        </td>

                        <td><?php echo $row['unidades_caja']; ?></td>

                        <td>
                            <?php 
                                $skuprod=$row['referencia'];
                                $ccantidadsku = obtenerStockProducto( $mysqli, $rut_cli, $loc_emp, $skuprod );
                                echo $ccantidadsku; 
                            ?>
                        </td>

                        <td><?php echo number_format($row['precio_compra'], 2, ',', '.'); ?></td>
                        <td><?php echo number_format($row['precio_almacen'], 2, ',', '.'); ?></td>
                        <td><?php echo number_format($row['precio_pvp'], 2, ',', '.'); ?></td>
                        <td><?php echo number_format($row['precio_cataiva'], 2, ',', '.'); ?></td>
                        <td>
                            <?php 
                            if (!empty($row['proveedor_nif']) && !empty($row['proveedor_nombre'])) {
                                echo htmlspecialchars($row['proveedor_nif'] . ' - ' . $row['proveedor_nombre']);
                            } else {
                                echo 'Sin proveedor';
                            }
                            ?>
                        </td>
                        <td>
                            <button class="btn btn-warning" onclick="openPopup('nuevo_editar_articulo.php?id=<?php echo $row['codarticulo'] ?>'+'&accion=modificar');">Editar</button>
                        </td>
                        <td>
                            <button class="btn btn-danger" onclick="eliminarArticulo(<?php echo $row['codarticulo']; ?>);">Eliminar</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <input id="titulo_pagina" name="titulo_pagina" value="<?php echo $titulo_pagina ?>" type="hidden">
    </div>

    <nav>
        <ul class="pagination justify-content-center">
            <!-- Botón "Anterior" -->
            <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?pagina=<?php echo max(1, $pagina_actual - 1); ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>&proveedor_filter=<?php echo $proveedor_filter; ?>">Anterior</a>
            </li>

            <!-- Números de páginas -->
            <?php
            $pagina_inicio = max(1, $pagina_actual - 4);
            $pagina_fin = min($total_paginas, $pagina_inicio + 9);

            if ($pagina_fin - $pagina_inicio < 9) {
                $pagina_inicio = max(1, $pagina_fin - 9);
            }

            for ($i = $pagina_inicio; $i <= $pagina_fin; $i++): ?>
                <li class="page-item <?php echo ($pagina_actual == $i) ? 'active' : ''; ?>">
                    <a class="page-link" href="?pagina=<?php echo $i; ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>&proveedor_filter=<?php echo $proveedor_filter; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <!-- Botón "Siguiente" -->
            <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?pagina=<?php echo min($total_paginas, $pagina_actual + 1); ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>&proveedor_filter=<?php echo $proveedor_filter; ?>">Siguiente</a>
            </li>
        </ul>
    </nav>
</div>

</body>
</html>