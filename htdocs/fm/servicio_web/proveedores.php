<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

session_start();
if (!isset($_SESSION['datos_sesion']['username'])) {
    header("Location: login.php");
    exit;
}
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
$ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];

$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

$titulo_pagina = 'PROVEEDORES';

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'codproveedor';
$order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

$registros_por_pagina = 9;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$total_registros_sql = "SELECT COUNT(*) as total FROM proveedores_$rut_cli WHERE borrado = '0'";

$nif_limpio = str_replace(['.', '-', ' '], '', $search_text);

if (!empty($search_text)) {
    $total_registros_sql .= " AND (
        nombre LIKE '%$search_text%' OR
        nif LIKE '%$search_text%' OR
        direccion LIKE '%$search_text%' OR
        localidad LIKE '%$search_text%' OR
        email LIKE '%$search_text%'
    )";
}
$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

$sql = "SELECT * FROM proveedores_$rut_cli WHERE borrado = '0'";
if (!empty($search_text)) {
    $sql .= " AND (
        nombre LIKE '%$search_text%' OR
        nif LIKE '%$search_text%' OR
        direccion LIKE '%$search_text%' OR
        localidad LIKE '%$search_text%' OR
        email LIKE '%$search_text%'
    )";
}
$sql .= " ORDER BY $order_by $order_direction LIMIT $offset, $registros_por_pagina";
$result = $mysqli->query($sql);

function generate_order_url($column, $current_order_by, $current_order_direction) {
    $order_direction = ($current_order_by === $column && $current_order_direction === 'asc') ? 'desc' : 'asc';
    return "?order_by=$column&order_direction=$order_direction";
}

// Función para obtener el nombre de la provincia
function getNombreProvincia($codprovincia, $mysqli) {
    $sql = "SELECT nombre FROM provincias WHERE codigo = '$codprovincia'";
    $result = $mysqli->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['nombre'];
    }
    return 'Desconocido';
}

// Función para obtener el nombre del país
function getNombrePais($codpais, $mysqli) {
    $sql = "SELECT nombre FROM paises WHERE codigo = $codpais";
    $result = $mysqli->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['nombre'];
    }
    return 'Desconocido';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Proveedores</title>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
        body { background-color: #F9F9F9; color: black; }
        .container-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        .table-hover tbody tr:hover { background-color: #e6f2ff; }
        .btn-primary { background-color: #0A74DA; border-color: #0A74DA; }
        .btn-warning { background-color: #FF8C00; border-color: #FF8C00; color: white; }
        .btn-danger { background-color: #DC3545; border-color: #DC3545; color: white; }
        th, td { text-align: left; vertical-align: middle; }

        .table tbody tr td {
            padding-top: 4px;
            padding-bottom: 4px;
        }
        .pagination {
            margin-top: 6 !important;
            padding-top: 4px !important;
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

        // Función para eliminar un proveedor (marcar como borrado)
        function eliminarProveedor(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este proveedor?")) {
                fetch(`eliminar_proveedor.php?id=${id}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Proveedor eliminado correctamente.");
                        window.location.reload();
                    } else {
                        alert("Error al eliminar el proveedor: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Error al eliminar el proveedor.");
                });
            }
        }
    </script>
</head>
<body onLoad="inicio();">

<div class="container mt-2">
    <div class="container-box">
        <h2 id="titulo-pvnta" class="text-center">PROVEEDORES</h2>
        <form method="GET" class="row g-3">
            <div class="col-md-9">
                <label for="search_text" class="form-label"></label>
                <input type="text" id="search_text" name="search_text" class="form-control" placeholder="Buscar por nombre, NIF, dirección, localidad o email" value="<?php echo htmlspecialchars($search_text); ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-50 me-2">Buscar</button>
                <button type="button" class="btn btn-success w-50" onclick="openPopup('nuevo_editar_proveedor.php');">Nuevo</button>
            </div>
        </form>
    </div>

    <div class="table-responsive container-box mt-1">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>RUT</th>
                    <th>Dirección</th>
                    <th>Localidad</th>
                    <th>Provincia</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['codproveedor']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($row['nif']); ?></td>
                        <td><?php echo htmlspecialchars($row['direccion']); ?></td>
                        <td><?php echo htmlspecialchars($row['localidad']); ?></td>
                        <td><?php echo $row['codprovincia']; ?></td>
                        <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>
                            <button class="btn btn-warning" onclick="openPopup('nuevo_editar_proveedor.php?id=<?php echo $row['codproveedor']; ?>');">Editar</button>
                        </td>
                        <td>
                            <button class="btn btn-danger" onclick="eliminarProveedor(<?php echo $row['codproveedor']; ?>);">Eliminar</button>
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
                <a class="page-link" href="?pagina=<?php echo max(1, $pagina_actual - 1); ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>">Anterior</a>
            </li>

            <!-- Números de páginas -->
            <?php
            $pagina_inicio = max(1, $pagina_actual - 4);
            $pagina_fin = min($total_paginas, $pagina_inicio + 9);

            // Ajustar si el rango es menor a 10
            if ($pagina_fin - $pagina_inicio < 9) {
                $pagina_inicio = max(1, $pagina_fin - 9);
            }

            for ($i = $pagina_inicio; $i <= $pagina_fin; $i++): ?>
                <li class="page-item <?php echo ($pagina_actual == $i) ? 'active' : ''; ?>">
                    <a class="page-link" href="?pagina=<?php echo $i; ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <!-- Botón "Siguiente" -->
            <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?pagina=<?php echo min($total_paginas, $pagina_actual + 1); ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>">Siguiente</a>
            </li>
        </ul>
    </nav>
</div>

</body>
</html>