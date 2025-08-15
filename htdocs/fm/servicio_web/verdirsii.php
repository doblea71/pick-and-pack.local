<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

session_start();
if (!isset($_SESSION['datos_sesion']['username'])) {
    header("Location: login.php");
    exit;
}
$rut_emis  = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp   = $_SESSION['datos_sesion']['loc_emp'];
$idusuario = $_SESSION['datos_sesion']['idusuario'];

include ( "trae_parametro.php" );
$ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

$titulo_pagina='DIRECCIONES SII';

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';

$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'dir_id';
$order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

$registros_por_pagina = 11;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Consulta optimizada con índices
$total_registros_sql = "SELECT COUNT(dir_id) as total 
                        FROM dir_sii
                        WHERE 1=1";

if (!empty($search_text)) {
    $total_registros_sql .= " AND ( 
        dir_rut LIKE '$search_text%' OR
        dir_cal LIKE '$search_text%' )
    ";
}

$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Consulta principal optimizada
$sql = "
    SELECT dir_id, dir_rut, dir_dv, dir_vig, dir_fec, dir_tip, dir_cal, dir_num, dir_blq, dir_dep, dir_pob, dir_ciu, dir_com, dir_reg
    FROM dir_sii
    WHERE 1=1
";

if (!empty($search_text)) {
    $sql .= " AND ( 
        dir_rut LIKE '$search_text%' OR
        dir_cal LIKE '$search_text%' )
    ";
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
    <title>Direcciones SII</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #F9F9F9;
            color: black;
        }
        .container-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .table-hover tbody tr:hover {
            background-color: #e6f2ff;
        }
        .btn-primary { background-color: #0A74DA; border-color: #0A74DA; }

        th, td {
            text-align: center; /* Centra los títulos y el texto en las celdas */
            vertical-align: middle; /* Centra verticalmente el contenido */
        }

        td img {
            display: block;
            margin: 0 auto; /* Centra horizontalmente las imágenes */
        }

        .text-left {
            text-align: left !important;
        }

        .pagination {
            margin-top: 6 !important;
            padding-top: 4px !important;
        }
    </style>

    <script>
        function openPopup(url) {
            window.open(url, 'popupWindow', 'width=900,height=650,scrollbars=yes');
        }

        function inicio() {
            document.getElementById("search_text").focus();
            document.getElementById("titulo-pvnta").innerText=document.getElementById("titulo_pagina").value;
        }

        // Evento para limpiar búsqueda al presionar "Esc"
        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                document.getElementById("search_text").value = ""; 
                window.location.href = window.location.pathname;
            }
        });

        // Navegación con flechas izquierda y derecha
        document.addEventListener("keydown", function(event) {
            if (event.key === "ArrowRight") {
                let nextPage = <?php echo min($total_paginas, $pagina_actual + 1); ?>;
                if (nextPage > <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + nextPage + "&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=" + encodeURIComponent(document.getElementById("search_text").value);
                }
            }
            if (event.key === "ArrowLeft") {
                let prevPage = <?php echo max(1, $pagina_actual - 1); ?>;
                if (prevPage < <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + prevPage + "&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=" + encodeURIComponent(document.getElementById("search_text").value);
                }
            }
        });

    </script>

</head>
<body onLoad="inicio();">

    <div class="container mt-2">
        <div class="container-box">
            <h2 id="titulo-pvnta" class="text-center">DIRECCIONES SII</h2>

            <form method="GET" class="row g-3">
                <div class="col-md-9">
                    <label for="search_text" class="form-label"></label>
                    <input type="text" id="search_text" name="search_text" class="form-control" placeholder="Ingrese RUT o Calle" value="<?php echo isset($search_text) ? htmlspecialchars($search_text) : ''; ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                </div>
            </form>
        </div>

        <div class="table-responsive container-box mt-1">
            <table class="table table-hover">
                <thead class="table-primary">
                    <tr>
                        <th><a href="<?php echo generate_order_url('dir_id', $order_by, $order_direction); ?>">#ID</a></th>
                        <th><a href="<?php echo generate_order_url('dir_rut', $order_by, $order_direction); ?>">RUT</a></th>
                        <th><a href="<?php echo generate_order_url('dir_cal', $order_by, $order_direction); ?>">Calle</a></th>
                        <th><a href="<?php echo generate_order_url('dir_num', $order_by, $order_direction); ?>">Número</a></th>
                        <th><a href="<?php echo generate_order_url('dir_ciu', $order_by, $order_direction); ?>">Ciudad</a></th>
                        <th><a href="<?php echo generate_order_url('dir_com', $order_by, $order_direction); ?>">Comuna</a></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['dir_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['dir_rut'] . '-' . $row['dir_dv']); ?></td>
                            <td class="text-left"><?php echo htmlspecialchars($row['dir_cal']); ?></td>
                            <td><?php echo htmlspecialchars($row['dir_num']); ?></td>
                            <td><?php echo htmlspecialchars($row['dir_ciu']); ?></td>
                            <td><?php echo htmlspecialchars($row['dir_com']); ?></td>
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