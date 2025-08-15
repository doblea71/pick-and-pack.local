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

$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

include ( "trae_parametro.php" );
$ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

if ( $ambiente_ejecucion==1 ) {
    $titulo_pagina='FACTURAS ELECTRÓNICAS (AMBIENTE DE PRUEBAS)';
} else {
    $titulo_pagina='FACTURAS ELECTRÓNICAS';
}

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$clientes_sql = "SELECT codcliente, nombre FROM clientes_$rut_cli WHERE borrado = '0'";
$result_clientes = $mysqli->query($clientes_sql);
$clientes = [];
if ($result_clientes->num_rows > 0) {
    while ($row = $result_clientes->fetch_assoc()) {
        $clientes[] = $row;
    }
}

$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'codfactura';
$order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

$registros_por_pagina = 12;

$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$total_registros_sql = "
    SELECT COUNT(*) as total 
    FROM facturas_$rut_cli f
    LEFT JOIN 
        clientes_$rut_cli c 
        ON f.codcliente = c.codcliente  
    WHERE 
        f.borrado = '0' AND 
        f.rut_emi = '$rut_emis' AND 
        f.loc_emi = $loc_emp and
        f.tipodte = 33 
";

$nif_limpio = str_replace(['.', '-', ' '], '', $search_text);

if (!empty($search_text)) {
    $total_registros_sql .= " AND ( 
        c.nombre LIKE '%$search_text%' OR
        REPLACE(REPLACE(REPLACE(c.nif, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%' OR
        f.trackid LIKE '%$search_text%' OR
        f.numfacturaimpresa LIKE '%$search_text%'
    )";
}

$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

$sql = "
    SELECT f.*, 
        c.nombre AS nombre_cliente, c.nif AS rut_cliente, 
        f.estado, e.imagen, e.descripcion, f.tipodte,
        nc.numdocimpreso as notac
    FROM facturas_$rut_cli f
    LEFT JOIN clientes_$rut_cli c ON f.codcliente = c.codcliente  
    LEFT JOIN estado_facturas e ON e.codestado = f.estado  
    LEFT JOIN ncred_$rut_cli nc ON f.codfactura = nc.codfactura and ( nc.estado = 1 or nc.estado = 4 ) 
    WHERE 
    f.borrado = '0' AND
    f.rut_emi = '$rut_emis' AND 
    f.loc_emi = $loc_emp AND
    f.tipodte = 33
";

if (!empty($search_text)) {
    $sql .= " AND ( 
        c.nombre LIKE '%$search_text%' OR
        REPLACE(REPLACE(REPLACE(c.nif, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%' OR
        f.trackid LIKE '%$search_text%' OR
        f.numfacturaimpresa LIKE '%$search_text%'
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
    <title>Facturas Electrónicas</title>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
        
        body {
            background-color: #F9F9F9;
            color: black;
            font-size: 16px; /* Fuente más pequeña */
        }
        
        .container-box {
            background: white;
            padding: 18px; /* Reducir padding */
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .table-hover tbody tr:hover {
            background-color: #e6f2ff;
        }

        /* Ajustes en la tabla para reducir altura */
        .table {
            font-size: 14px; /* Reducir fuente */
            margin-bottom: 0;  /* Eliminar margen inferior de la tabla */
        }

        th, td {
            padding: 4px 6px; /* Reducir padding vertical */
            text-align: center;
            vertical-align: middle;
        }

        /* Ajustes en los inputs */
        .form-control {
            font-size: 17px;
            padding: 4px 6px;
            height: 32px; /* Reducir la altura */
        }

        /* Botones más compactos */
        .btn {
            font-size: 16px;
            padding: 4px 8px;
            height: 32px;
        }

        .btn-primary { background-color: #0A74DA; border-color: #0A74DA; }
        .btn-warning { background-color: #FF8C00; border-color: #FF8C00; color: white; }
        .btn-success { background-color: #34C759; border-color: #34C759; }
        .btn-danger { background-color: #DC3545; border-color: #DC3545; }

        td img {
            width: 19px; /* Reducir tamaño de los iconos */
            height: 19px;
        }

        /* Asegurar una búsqueda más compacta */
        .search-container {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .pagination .page-link {
            font-size: 14px;
            padding: 4px 4px;
        }

        .pagination {
            margin-top: 6 !important;
            padding-top: 4px !important;
        }

        .table-responsive.container-box {
            margin-bottom: 0px !important;
            padding-bottom: 0px !important;
        }

    </style>

    <script>

        function EnviaFactura( folio, trackid ) {
            tipodte=33;
            var iframe = document.getElementById('phpIframe');
            iframe.src = `validar_estado_factura.php?folio=${folio}&tipodte=${tipodte}`;
            iframe.onload = function () {
                var estado = iframe.contentDocument.body.textContent;
                if ( estado==0 || ( estado==2 && trackid=='' ) ) {
                    openPopup( 'envia_dte.php?id='+folio, 'popupWindow', 'width=900, height=650, scrollbars=yes' );
                } else {
                    alert( 'Factura ya fue enviada a SII, estado : ' + estado );
                }
            }
        }

        function ModificaDTE( folio, trackid ) {
            tipodte=33;
            var iframe = document.getElementById('phpIframe');
            iframe.src = `validar_estado_factura.php?folio=${folio}&tipodte=${tipodte}`;
            iframe.onload = function () {
                var estado = iframe.contentDocument.body.textContent;
                if ( estado==0 || ( estado==2 && trackid=='' ) ) {
                    window.location.href = "modifica_dte.php?folio=" + folio + "&tipodte=" + tipodte;
                } else {
                    alert( 'No podemos modificar la factura, ya fue enviada a SII, estado : ' + estado );
                }
            }
        }

        function eliminarRegistro33(folio) {
            tipodte = 33;
            var iframe = document.getElementById('phpIframe');

            iframe.src = `validar_estado_factura.php?folio=${folio}&tipodte=${tipodte}`;
            iframe.onload = function() {
                var estado = iframe.contentDocument.body.textContent;
                if (estado == 0) {
                    if (!confirm(`¿Seguro que desea eliminar la factura con folio ${folio}?\nEsta acción no se puede deshacer.`)) {
                        return false;
                    }
/*                    fetch(`elimina_dte33.php?id=${folio}`)
                        .then(response => response.text())
                        .then(resultado => {
                            alert(resultado); 
                            location.reload(); 
                        })
                        .catch(error => {
                            alert('Error al eliminar: ' + error);
                        });
*/                        
                } else {
                    alert('Factura ya fue enviada a SII, estado: ' + estado);
                }
            }
        } 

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
				document.getElementById("search_text").value = ""; // Limpia el input de búsqueda
				window.location.href = window.location.pathname; // Recarga la página sin parámetros
			}
		});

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

        function imprimirFactura(idfactura) {
            window.open( 'imprime_factura.php?idfactura=' + idfactura, "frame_datos","width=0,height=0,scrollbars=yes" );
        }

        function enviawhatsapp( folio, tipodte ) {
            window.open( 'ultramsg.php?tipodte=' + tipodte + '&folio=' + folio , "","width=550,height=380,scrollbars=yes" );
        }
        
        function imprime_pdf( folio ) {
            window.open( 'imprime_factura_pdf.php?folio=' + folio, "","width=550,height=380,scrollbars=yes" );
        }
        
    </script>

</head>
<body onLoad="inicio();">

	<div class="container mt-2">
		<div class="container-box">
			<h2 id="titulo-pvnta" class="text-center">FACTURAS ELECTRÓNICAS</h2>

			<form method="GET" class="row g-3">
				<div class="col-md-9">
					<label for="search_text" class="form-label"></label>
					<input type="text" id="search_text" name="search_text" class="form-control" placeholder="Ingrese Cliente, RUT, TrackID o Factura" value="<?php echo isset($search_text) ? htmlspecialchars($search_text) : ''; ?>">
				</div>
	            <div class="col-md-3 d-flex align-items-end">
    	            <button type="submit" class="btn btn-primary w-100">Buscar</button>
       		    </div>

                <!-- Input oculto para almacenar el estado de la factura -->
                <input type="hidden" id="estadoFacturaInput" value="">

                <!-- Iframe oculto para cargar el PHP -->
                <iframe id="phpIframe" name="phpIframe" style="display:none;"></iframe>

        	</form>
    </div>

    <div class="table-responsive container-box mt-1 mb-0 pb-1">
        <table class="table table-hover">
            <thead class="table-primary text-center">
                <tr>
                    <th><a href="?pagina=<?php echo $pagina_actual; ?>&order_by=codfactura&order_direction=<?php echo ($order_by == 'codfactura' && $order_direction == 'asc') ? 'desc' : 'asc'; ?>&search_text=<?php echo urlencode($search_text); ?>">ID</a></th>
                    <th><a href="?pagina=<?php echo $pagina_actual; ?>&order_by=numfacturaimpresa&order_direction=<?php echo ($order_by == 'numfacturaimpresa' && $order_direction == 'asc') ? 'desc' : 'asc'; ?>&search_text=<?php echo urlencode($search_text); ?>">Factura</a></th>
                    <th>NC</th>
                    <th>TrackID</th>
                    <th><a href="?pagina=<?php echo $pagina_actual; ?>&order_by=fecha&order_direction=<?php echo ($order_by == 'fecha' && $order_direction == 'asc') ? 'desc' : 'asc'; ?>&search_text=<?php echo urlencode($search_text); ?>">Fecha</a></th>
                    <th>Total</th>
                    <th>Cliente</th>
                    <th>RUT</th>
                    <th><a href="?pagina=<?php echo $pagina_actual; ?>&order_by=estado&order_direction=<?php echo ($order_by == 'estado' && $order_direction == 'asc') ? 'desc' : 'asc'; ?>&search_text=<?php echo urlencode($search_text); ?>">Estado</a></th>
                    <th>SII</th>
                    <th>EDITA</th>
                    <th>Imprimir</th>
                    <th>Wapp</th>
                    <th>PDF</th>
                    <th>X</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): 
                    $anchoicono=22;
                    $descuentofac = $row['descuentototal'];
                    $totfactura   = $row['totalfactura'];
                    if ( $descuentofac>0 ) {
                        $totneto = ( $totfactura / ( 1 + (19/100) ) );
                        $totneto = ( $totneto - $descuentofac );
                        $totfacturaciva = ( $totneto * ( 1 + (19/100) ) );
                        $totfacturaciva = '$'.number_format( $totfacturaciva, 0, ',', '.' );
                    } else {
                        $totfacturaciva = '$'.number_format( $totfactura, 0, ',', '.' );  
                    }
                    ?>
                    <tr>
                        <td><?php echo $row['codfactura']; ?></td>
                        <td><?php echo htmlspecialchars($row['numfacturaimpresa']); ?></td>
                        <td><?php echo htmlspecialchars($row['notac']); ?></td>
                        <td><?php echo htmlspecialchars($row['trackid']); ?></td>
                        <td><?php echo $row['fecha']; ?></td>
                        <td><?php echo $totfacturaciva; ?></td>
                        <td class="text-left" ><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['rut_cliente']); ?></td>

                        <td>
                            <a href="javascript:void(0);" onclick="openPopup('consulta_factura.php?id=<?php echo $row['numfacturaimpresa']; ?>');" >
                                <img src="<?php echo htmlspecialchars($row['imagen']); ?>" width="<?php echo $anchoicono; ?>" height="<?php echo $anchoicono; ?>">
                            </a>
                        </td>  
                        <td>
                            <a href="javascript:void(0);" onclick="EnviaFactura( '<?php echo $row['numfacturaimpresa']; ?>', '<?php echo $row['trackid']; ?>' );" >
                                <img src="envio3.png" width="<?php echo $anchoicono; ?>" height="<?php echo $anchoicono; ?>">
                            </a>
                        </td>
                        <td>
                            <a href="javascript:void(0);" onclick="ModificaDTE( '<?php echo $row['numfacturaimpresa']; ?>', '<?php echo $row['trackid']; ?>' );" >
                                <img src="marcador.png" width="<?php echo $anchoicono; ?>" height="<?php echo $anchoicono; ?>">
                            </a>
                        </td>
                        <td>
                            <a href="javascript:void(0);" onclick="imprimirFactura(<?php echo $row['numfacturaimpresa']; ?>);">
                                <img src="imprime1.png" width="<?php echo $anchoicono; ?>" height="<?php echo $anchoicono; ?>">
                            </a>
                        </td>
                        <td>
                            <a href="javascript:void(0);" onclick="enviawhatsapp(<?php echo $row['numfacturaimpresa']; ?>, 33 );">
                                <img src="WhatsappOk.png" width="<?php echo $anchoicono; ?>" height="<?php echo $anchoicono; ?>">
                            </a>
                        </td>
                        <td>
                            <a href="javascript:void(0);" onclick="imprime_pdf(<?php echo $row['numfacturaimpresa']; ?>, 33 );">
                                <img src="PDFok.JPG" width="<?php echo $anchoicono; ?>" height="<?php echo $anchoicono; ?>">
                            </a>
                        </td>
                        <td>
                            <button class="btn btn-danger" 
                                    onclick="eliminarRegistro33(<?php echo $row['numfacturaimpresa']; ?>);"
                                    style="width: 22px; height: 22px; padding: 0; font-size: 12px;">
                                    X
                            </button>
                        </td>

                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div id="bottom">
            <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
                <ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
            </iframe>
        </div>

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
