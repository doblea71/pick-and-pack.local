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

$titulo_pagina = 'USUARIOS';

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'id';
$order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

$registros_por_pagina = 9;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$total_registros_sql = "SELECT COUNT(*) as total FROM users WHERE rut_emisor = '$rut_emis' ";

$nif_limpio = str_replace(['.', '-', ' '], '', $search_text);

if (!empty($search_text)) {
    $total_registros_sql .= " AND (
        username LIKE '%$search_text%' OR
        nombre LIKE '%$search_text%' OR
        REPLACE(REPLACE(REPLACE(rut_emisor, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%'
    )";
}
$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

$sql = "
    SELECT * 
    FROM users 
    WHERE 
        rut_emisor = '$rut_emis' 
";
if (!empty($search_text)) {
    $sql .= " AND (
        username LIKE '%$search_text%' OR
        nombre LIKE '%$search_text%' OR
        REPLACE(REPLACE(REPLACE(rut_emisor, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%'
    )";
}
$sql .= " ORDER BY $order_by $order_direction LIMIT $offset, $registros_por_pagina";
$result = $mysqli->query($sql);

function generate_order_url($column, $current_order_by, $current_order_direction) {
    $order_direction = ($current_order_by === $column && $current_order_direction === 'asc') ? 'desc' : 'asc';
    return "?order_by=$column&order_direction=$order_direction";
}

// Función para obtener el nombre del perfil
function getNombrePerfil($id_perfil, $mysqli) {
    $sql = "SELECT nombre_perfil FROM perfiles WHERE id_perfil = $id_perfil";
    $result = $mysqli->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['nombre_perfil'];
    }
    return 'Desconocido';
}

// Función para obtener el nombre del local
function getNombreLocal( $rut_emis, $numlocal, $mysqli ) {
    $sql = "SELECT nombre FROM locales WHERE numlocal = $numlocal AND rut_emi='$rut_emis' ";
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
    <title>Listado de Usuarios</title>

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

        // Función para eliminar un usuario
        function eliminarUsuario(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este usuario?")) {
                fetch(`eliminar_usuario.php?id=${id}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Usuario eliminado correctamente.");
                        window.location.reload(); // Recargar la página para actualizar la tabla
                    } else {
                        alert("Error al eliminar el usuario: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Error al eliminar el usuario.");
                });
            }
        }
    </script>
</head>
<body onLoad="inicio();">

<div class="container mt-2">
    <div class="container-box">
        <h2 id="titulo-pvnta" class="text-center">USUARIOS</h2>
        <form method="GET" class="row g-3">
            <div class="col-md-9">
                <label for="search_text" class="form-label"></label>
                <input type="text" id="search_text" name="search_text" class="form-control" placeholder="Ingrese Usuario, Nombre o RUT Emisor" value="<?php echo htmlspecialchars($search_text); ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-50 me-2">Buscar</button>
                <button type="button" class="btn btn-success w-50" onclick="openPopup('nuevo_editar_usuario.php');">Nuevo</button>
            </div>
        </form>
    </div>

    <div class="table-responsive container-box mt-1">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Nombre</th>
                    <th>Alias</th>
                    <th>Local</th>
                    <th>Perfil</th>
                    <th>Correo</th>
                    <th>Celular</th>
                    <th>Estado</th>
                    <th>Editar</th>
                    <th>Eliminar</th> <!-- Nueva columna para eliminar -->
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($row['alias']); ?></td>
                        <td><?php echo getNombreLocal( $rut_emis, $row['loc_emp'], $mysqli ); ?></td>
                        <td><?php echo getNombrePerfil($row['perfil'], $mysqli); ?></td>
                        <td><?php echo htmlspecialchars($row['correo']); ?></td>
                        <td><?php echo htmlspecialchars($row['celphone']); ?></td>
                        <td><?php echo $row['estado'] == 1 ? 'Activo' : 'Inactivo'; ?></td>
                        <td>
                            <button class="btn btn-warning" onclick="openPopup('nuevo_editar_usuario.php?id=<?php echo $row['id']; ?>');">Editar</button>
                        </td>
                        <td>
                            <button class="btn btn-danger" onclick="eliminarUsuario(<?php echo $row['id']; ?>);">Eliminar</button>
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