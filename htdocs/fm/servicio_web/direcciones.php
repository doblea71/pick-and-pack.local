<?php
    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        header("Location: login.php");
        exit;
    }
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);

    include ( "trae_parametro.php" );
    $ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

    $titulo_pagina='DIRECCIONES';

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    $search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';
    $order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'coddireccion';
    $order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

    $registros_por_pagina = 10;
    $pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $offset = ($pagina_actual - 1) * $registros_por_pagina;

    // Consulta para contar el total de registros
    $total_registros_sql = "
            SELECT COUNT(*) as total 
            FROM 
                direcciones_$rut_cli 
            WHERE 
                borrado = '0' 
    ";
    $rut_limpio = str_replace(['.', '-', ' '], '', $search_text);
    if (!empty($search_text)) {
        $total_registros_sql .= " AND (
            direccion LIKE '%$search_text%' OR
            dirlocalidad LIKE '%$search_text%' OR
            dircodpostal LIKE '%$search_text%' OR
            dirtelefono LIKE '%$search_text%' OR
            diremail LIKE '%$search_text%' OR
            REPLACE(REPLACE(REPLACE(rut, '.', ''), '-', ''), ' ', '') LIKE '%$rut_limpio%'
        )";
    }
    $result_total = $mysqli->query($total_registros_sql);
    $row_total = $result_total->fetch_assoc();
    $total_registros = $row_total['total'];
    $total_paginas = ceil($total_registros / $registros_por_pagina);

    // Consulta para obtener los registros paginados
    $sql = " 
        SELECT * 
        FROM 
            direcciones_$rut_cli 
        WHERE 
            borrado = '0' 
    ";
    if (!empty($search_text)) {
        $sql .= " AND (
            direccion LIKE '%$search_text%' OR
            dirlocalidad LIKE '%$search_text%' OR
            dircodpostal LIKE '%$search_text%' OR
            dirtelefono LIKE '%$search_text%' OR
            diremail LIKE '%$search_text%' OR
            REPLACE(REPLACE(REPLACE(rut, '.', ''), '-', ''), ' ', '') LIKE '%$rut_limpio%'
        )";
    }
    $sql .= " ORDER BY $order_by $order_direction LIMIT $offset, $registros_por_pagina";
    $result = $mysqli->query($sql);

    function generate_order_url($column, $current_order_by, $current_order_direction) {
        $order_direction = ($current_order_by === $column && $current_order_direction === 'asc') ? 'desc' : 'asc';
        return "?order_by=$column&order_direction=$order_direction";
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direcciones</title>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
        body { background-color: #F9F9F9; color: black; }
        .container-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        .table-hover tbody tr:hover { background-color: #e6f2ff; }
        .btn-primary { background-color: #0A74DA; border-color: #0A74DA; }
        .btn-warning { background-color: #FF8C00; border-color: #FF8C00; color: white; }
        th, td { text-align: left; vertical-align: middle; }
        .table tbody tr td { padding-top: 4px; padding-bottom: 4px; }

        /* Ajustar el ancho de la columna "Nombre" */
        th:nth-child(3), td:nth-child(3) {
            width: 300px;  /* Ancho aumentado */
            word-break: break-word; /* Evitar que el texto se desborde */
        }

        /* Ajustar el ancho de la columna "RUT" */
        th:nth-child(2), td:nth-child(2) {
            width: 130px;  /* Ancho aumentado */
            word-break: break-word; /* Evitar que el texto se desborde */
        }

        .pagination {
            margin-top: 6 !important;
            padding-top: 4px !important;
        }
    </style>

    <script>
        function inicio() {
            document.getElementById("search_text").focus();
            document.getElementById("titulo-pvnta").innerText=document.getElementById("titulo_pagina").value;
        }   
        function openPopup(url) {
            window.open(url, 'popupWindow', 'width=900,height=650,scrollbars=yes');
        }
        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                document.getElementById("search_text").value = "";
                window.location.href = window.location.pathname;
            }
        });
        document.addEventListener("keydown", function(event) {
            const searchText = encodeURIComponent(document.getElementById("search_text").value);
            const orderBy = "<?php echo $order_by; ?>";
            const orderDirection = "<?php echo $order_direction; ?>";
            const totalPaginas = <?php echo $total_paginas; ?>;
            let paginaActual = <?php echo $pagina_actual; ?>;

            if (event.key === "ArrowRight") {
                if (paginaActual < totalPaginas) {
                    window.location.href = `?pagina=${paginaActual + 1}&order_by=${orderBy}&order_direction=${orderDirection}&search_text=${searchText}`;
                }
            }

            if (event.key === "ArrowLeft") {
                if (paginaActual > 1) {
                    window.location.href = `?pagina=${paginaActual - 1}&order_by=${orderBy}&order_direction=${orderDirection}&search_text=${searchText}`;
                }
            }
        });
    </script>
</head>
<body onLoad="inicio();">

<div class="container mt-2">
    <div class="container-box">
        <h2 id="titulo-pvnta" class="text-center">DIRECCIONES</h2>
        <form method="GET" class="row g-3">
            <div class="col-md-9">
                <label for="search_text" class="form-label"></label>
                <input type="text" id="search_text" name="search_text" class="form-control" placeholder="Ingrese RUT, Dirección, Localidad, Código Postal, Teléfono o Email" value="<?php echo htmlspecialchars($search_text); ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-50 me-2">Buscar</button>
                <button type="button" class="btn btn-success w-50" onclick="openPopup('modifica_direccion.php');">Nuevo</button>
            </div>
        </form>
    </div>

    <div class="table-responsive container-box mt-1">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>RUT</th>
                    <th>Dirección</th>
                    <th>Localidad</th>
                    <th>Código Postal</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Editar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['coddireccion']; ?></td>
                        <td><?php echo htmlspecialchars($row['rut']); ?></td>
                        <td><?php echo htmlspecialchars($row['direccion']); ?></td>
                        <td><?php echo htmlspecialchars($row['dirlocalidad']); ?></td>
                        <td><?php echo htmlspecialchars($row['dircodpostal']); ?></td>
                        <td><?php echo htmlspecialchars($row['dirtelefono']); ?></td>
                        <td><?php echo htmlspecialchars($row['diremail']); ?></td>
                        <td>
                            <button class="btn btn-warning" onclick="openPopup('modifica_direccion.php?id=<?php echo $row['coddireccion']; ?>');">Editar</button>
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