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

$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

include ( "trae_parametro.php" );
$ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

if ( $ambiente_ejecucion==1 ) {
    $titulo_pagina='PEDIDOS (AMBIENTE DE PRUEBAS)';
} else {
    $titulo_pagina='PEDIDOS';
}

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';

$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'codpedido';
$order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

$registros_por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$total_registros_sql = "SELECT COUNT(*) as total 
                        FROM pedidos_$rut_cli p
                        LEFT JOIN clientes_$rut_cli c ON p.codcliente = c.codcliente  
                        LEFT JOIN users u ON p.codvendedor = u.id
                        WHERE p.borrado = '0' 
                        AND p.rut_emi='$rut_emis' AND p.loc_emi='$loc_emp' 
                    ";

if (!empty($search_text)) {
    $total_registros_sql .= " AND ( 
        p.codpedido = '$search_text' OR
        c.nombre LIKE '%$search_text%' OR
        c.nif LIKE '%$search_text%' OR
        u.nombre LIKE '%$search_text%' )
    ";
}

$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

$sql = "
    SELECT p.*, 
           c.nombre AS nombre_cliente, 
           c.nif AS rut_cliente, 
           u.nombre AS nombre_vendedor  
    FROM pedidos_$rut_cli p
    LEFT JOIN clientes_$rut_cli c ON p.codcliente = c.codcliente  
    LEFT JOIN users u ON p.codvendedor = u.id
    WHERE p.borrado = '0' 
    AND p.rut_emi='$rut_emis' AND p.loc_emi='$loc_emp' 
";

if (!empty($search_text)) {
    $sql .= " AND ( 
        p.codpedido = '$search_text' OR
        c.nombre LIKE '%$search_text%' OR
        c.nif LIKE '%$search_text%' OR
        u.nombre LIKE '%$search_text%'  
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
    <title>Pedidos por Internet</title>

    <!-- Bootstrap 5 -->
<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
-->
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

        function imprimirTicket(idticket) {
            window.open( 'imprime_ticket.php?idticket=' + idticket + '&copias=1', '_blank' );
        }

        function editarPedido(codpedido) {
            // Esto cargará la página en el mismo contexto del iframe actual
            window.location.href = 'punto_atencion.php?codpedido=' + codpedido;
        }

        function imprime_pdf( codpedido, copias ) {
            window.open( 'genera_ticket_pdf.php?codpedido=' + codpedido , "","width=550,height=800,scrollbars=yes" );
        }

        function enviawhatsapp( folio, tipodte ) {
            window.open( 'ultramsg.php?tipodte=' + tipodte + '&folio=' + folio , "","width=550,height=380,scrollbars=yes" );
        }

    </script>

</head>
<body onLoad="inicio();">

    <div class="container mt-2">
        <div class="container-box">
            <h2 id="titulo-pvnta" class="text-center">PEDIDOS</h2>

            <form method="GET" class="row g-3">
                <div class="col-md-9">
                    <label for="search_text" class="form-label"></label>
                    <input type="text" id="search_text" name="search_text" class="form-control" placeholder="Ingrese Pedido, RUT, Cliente o Vendedor" value="<?php echo isset($search_text) ? htmlspecialchars($search_text) : ''; ?>">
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
                        <th><a href="<?php echo generate_order_url('codpedido', $order_by, $order_direction); ?>">#Pedido</a></th>
                        <th><a href="<?php echo generate_order_url('fecha', $order_by, $order_direction); ?>">Fecha</a></th>
                        <th>Total</th>
                        <th>Cliente</th>
                        <th>RUT</th>
                        <th>Vendedor</th>
                        <th>Imprimir</th>
                        <th>PDF</th>
                        <th>Wapp</th>
                        <th>Acción</th> <!-- Nueva columna para el botón de edición -->
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): 
                        $totalneto = $row['totalfactura'];
                        $totpedidociva = ( $totalneto * ( 1 + (19/100) ) );
                        $totpedidociva = '$ '.number_format( $totpedidociva, 0, ',', '.' );
                        ?>
                        <tr>
                            <td><?php echo $row['codpedido']; ?></td>
                            <td><?php echo $row['fecha']; ?></td>
                            <td><?php echo $totpedidociva; ?></td>
                            <td class="text-left"><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($row['rut_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_vendedor']); ?></td>
                            <td>
                                <a href="javascript:void(0);" onclick="imprimirTicket(<?php echo $row['codpedido']; ?>);">
                                    <img src="imprime1.png" width="25" height="25">
                                </a>
                            </td>
                            <td>
                                <a href="javascript:void(0);" onclick="imprime_pdf( <?php echo $row['codpedido']; ?>, 1 );" >
                                    <img src="PDFok.JPG" width="20" height="20" >
                                </a>
                            </td>
                            <td>
                                <a href="javascript:void(0);" onclick="enviawhatsapp(<?php echo $row['codpedido']; ?>, 99 );">
                                    <img src="WhatsappOk.png" width="20" height="20" >
                                </a>
                            </td>
                            <!-- Botón de edición agregado -->
                            <td>
                                <button class="btn btn-sm btn-warning" 
                                        onclick="editarPedido(<?php echo $row['codpedido']; ?>)">
                                    Editar
                                </button>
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
