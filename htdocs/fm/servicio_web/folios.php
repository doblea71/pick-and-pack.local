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

$titulo_pagina = 'FOLIOS SII';

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$sql_empresas = "SELECT DISTINCT s.rut_emi, s.loc_emi, p.valor as nombre 
                 FROM sii_folios s
                 LEFT JOIN parametros_fm p ON s.rut_emi = p.rutemisor AND s.loc_emi = p.codlocal AND p.nombre = 'RAZONSOCIAL'
                 WHERE p.valor IS NOT NULL";
$result_empresas = $mysqli->query($sql_empresas);
$empresas = [];
while ($row_emp = $result_empresas->fetch_assoc()) {
    $nombre_empresa = !empty($row_emp['nombre']) ? $row_emp['nombre'] : 'Sin nombre';
    $empresas[$row_emp['rut_emi']] = $nombre_empresa;
}
// Ordenar empresas alfabéticamente por nombre
uasort($empresas, function($a, $b) {
    return strcmp($a, $b);
});

$rut_filtro = isset($_GET['rut_filtro']) ? $_GET['rut_filtro'] : '';
$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';
$registros_por_pagina = 9;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

$total_registros_sql = "SELECT COUNT(*) as total FROM sii_folios WHERE 1 ";
if (!empty($rut_filtro)) {
    $total_registros_sql .= " AND rut_emi = '" . $mysqli->real_escape_string($rut_filtro) . "'";
}
$nif_limpio = str_replace(['.', '-', ' '], '', $search_text);
if (!empty($search_text)) {
    $total_registros_sql .= " AND (
        tipodte LIKE '%$search_text%' OR
        caf LIKE '%$search_text%' OR
        REPLACE(REPLACE(REPLACE(rut_emi, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%'
    )";
}
$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

$sql = "SELECT * FROM sii_folios WHERE 1";
if (!empty($rut_filtro)) {
    $sql .= " AND rut_emi = '" . $mysqli->real_escape_string($rut_filtro) . "'";
}
if (!empty($search_text)) {
    $sql .= " AND (
        tipodte LIKE '%$search_text%' OR
        caf LIKE '%$search_text%' OR
        REPLACE(REPLACE(REPLACE(rut_emi, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%'
    )";
}
// Orden específico solicitado
$sql .= " ORDER BY ambiente ASC, rut_emi, tipodte ASC, correlativo ASC LIMIT $offset, $registros_por_pagina";
$result = $mysqli->query($sql);

function getNombreTipoDTE($tipodte) {
    $nomb='SINNOMBRE'; 
    if ( $tipodte==33 ) { $nomb='FAC'; }
    if ( $tipodte==39 ) { $nomb='BOL'; }
    if ( $tipodte==52 ) { $nomb='GUI'; }
    if ( $tipodte==61 ) { $nomb='NCR'; }
    return($nomb);
}

function buscarParametro( $mysqli, $rutemisor, $local, $parametro ) {
    $sql = "SELECT valor FROM parametros_fm WHERE rutemisor = ? AND codlocal = ? AND nombre = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param( "sis", $rutemisor, $local, $parametro );
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['valor'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Folios SII</title>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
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

        function eliminarFolio(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este folio?")) {
                fetch(`eliminar_folio.php?id=${id}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Folio eliminado correctamente.");
                        window.location.reload();
                    } else {
                        alert("Error al eliminar el folio: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Error al eliminar el folio.");
                });
            }
        }

        // Reemplaza esta sección del código JavaScript
        document.addEventListener("keydown", function(event) {
            if (event.key === "ArrowRight") {
                let nextPage = <?php echo min($total_paginas, $pagina_actual + 1); ?>;
                if (nextPage > <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + nextPage + 
                                        "&search_text=" + encodeURIComponent(document.getElementById("search_text").value) + 
                                        "&rut_filtro=" + encodeURIComponent(document.getElementById("rut_filtro").value);
                }
            }
            if (event.key === "ArrowLeft") {
                let prevPage = <?php echo max(1, $pagina_actual - 1); ?>;
                if (prevPage < <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + prevPage + 
                                        "&search_text=" + encodeURIComponent(document.getElementById("search_text").value) + 
                                        "&rut_filtro=" + encodeURIComponent(document.getElementById("rut_filtro").value);
                }
            }
        });

        // Función para actualizar el valor cuando cambia el input
        function actualizarActual(idFolio, inputElement) {
            const nuevoValor = inputElement.value;
            const fila = inputElement.closest('tr');
            const fin = parseInt(fila.querySelector('td:nth-child(12)').textContent);
        
            // Mostrar indicador de carga
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm ms-2';
            spinner.role = 'status';
            inputElement.parentNode.appendChild(spinner);
            
            // Enviar la actualización al servidor
            fetch('actualizar_actual.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${idFolio}&actual=${nuevoValor}`
            })
            .then(response => response.json())
            .then(data => {
                spinner.remove();
                if (!data.success) {
                    alert('Error al actualizar: ' + data.message);
                    inputElement.value = inputElement.defaultValue;
                } else {
                    // Actualización exitosa
                    inputElement.defaultValue = nuevoValor;
                    const quedan = fin - parseInt(nuevoValor);
                    fila.querySelector('td:nth-child(14)').textContent = quedan;
                    inputElement.classList.add('is-valid');
                    setTimeout(() => inputElement.classList.remove('is-valid'), 2000);
                }
            })
            .catch(error => {
                spinner.remove();
                console.error('Error:', error);
                inputElement.value = inputElement.defaultValue;
                alert('Error al conectar con el servidor');
            });
        }

        function filtrarPorRut() {
            const selectRut = document.getElementById('rut_filtro');
            const rutSeleccionado = selectRut.value;
            const url = new URL(window.location.href);
            
            if (rutSeleccionado) {
                url.searchParams.set('rut_filtro', rutSeleccionado);
            } else {
                url.searchParams.delete('rut_filtro');
            }
            
            // Mantener el texto de búsqueda si existe
            const searchText = document.getElementById('search_text').value;
            if (searchText) {
                url.searchParams.set('search_text', searchText);
            }
            
            window.location.href = url.toString();
        }

        function cargarFolios(rutEmi, locEmi) {
            const ancho = Math.min(1400, window.innerWidth * 0.7); // Máximo 1400px
            const alto = Math.min(900, window.innerHeight * 0.5); // Máximo 900px
            openPopup(`carga_folios_local.php?rut_emi=${encodeURIComponent(rutEmi)}&loc_emi=${locEmi}`, 
                    ancho, alto);
        }

        function openPopup(url, width, height) {
            const left = (screen.width - width) / 2;
            const top = (screen.height - height) / 2;
            const options = `width=${width},height=${height},left=${left},top=${top},scrollbars=yes,resizable=yes`;
            window.open(url, 'popupWindow', options);
        }

    </script>
</head>
<body onLoad="inicio();">

    <div class="container-fluid">

        <div class="container-box">
            <h2 id="titulo-pvnta" class="text-center">FOLIOS SII</h2>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="search_text" class="form-label"></label>
                    <select id="rut_filtro" name="rut_filtro" class="form-select" onchange="filtrarPorRut()">
                        <option value="">Todas las empresas</option>
                        <?php foreach ($empresas as $rut => $nombre): ?>
                            <option value="<?php echo htmlspecialchars($rut); ?>" 
                                <?php echo ($rut_filtro == $rut) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($rut . ' - ' . $nombre); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-7">
                    <label for="search_text" class="form-label"></label>
                    <input type="text" id="search_text" name="search_text" class="form-control" 
                           placeholder="Ingrese Tipo DTE, CAF o RUT Emisor" 
                           value="<?php echo htmlspecialchars($search_text); ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                </div>
            </form>
        </div>

        <div class="table-responsive container-box mt-1">
            <table class="table table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>RUT</th>
                        <th>LOCAL</th>
                        <th>Nombre</th>
                        <th>AMBIENTE</th>
                        <th>Emision</th>
                        <th>Vencen</th>
                        <th>Tipo</th>
                        <th>CORREL</th>
                        <th>Activo</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Actual</th>
                        <th>Quedan</th>
                        <th>Editar</th>
                        <th>Cargar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): 
                        $quedan=$row['fin']-$row['actual'];
                        ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['rut_emi']; ?></td>
                            <td><?php echo $row['loc_emi']; ?></td>
                            <td><?php echo substr(buscarParametro($mysqli, $row['rut_emi'], $row['loc_emi'], 'RAZONSOCIAL' ),0,30); ?></td>
                            <td>
                                <?php if ($row['ambiente'] == 0): ?>
                                    <span class="text-danger fw-bold">PROD</span>
                                <?php else: ?>
                                    DESA
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['fecha_carga']); ?></td>
                            <td>
                                <?php 
                                if ($row['tipodte'] == 33) { 
                                    $fecha_carga = new DateTime($row['fecha_carga']); 
                                    $fecha_vencimiento = clone $fecha_carga; 
                                    $fecha_vencimiento->modify('+6 months'); 
                                    $hoy = new DateTime(); // Fecha actual
                                    
                                    // Verificar si los folios están vencidos
                                    if ($hoy > $fecha_vencimiento) {
                                        // Rojo (#FF0000) y negrita (<b>) si está vencido
                                        echo '<span style="color: #FF0000; font-weight: bold;">' . $fecha_vencimiento->format('Y-m-d') . '</span>';
                                    } else {
                                        // Fecha normal si está vigente
                                        echo $fecha_vencimiento->format('Y-m-d');
                                    }
                                } else {
                                    echo '';
                                }
                                ?>
                            </td>
                            <td><?php echo getNombreTipoDTE($row['tipodte']); ?></td>
                            <td><?php echo $row['correlativo']; ?></td>
                            <td><?php echo $row['vigentes'] == 1 ? 'Sí' : 'No'; ?></td>
                            <td><?php echo htmlspecialchars($row['inicio']); ?></td>
                            <td><?php echo htmlspecialchars($row['fin']); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <input type="number" 
                                        value="<?php echo htmlspecialchars($row['actual']); ?>" 
                                        class="form-control form-control-sm actual-input" 
                                        style="width: 90px;"
                                        onchange="actualizarActual(<?php echo $row['id']; ?>, this)"
                                        onblur="actualizarActual(<?php echo $row['id']; ?>, this)"
                                        min="0" 
                                        max="<?php echo $row['fin']; ?>"
                                        defaultValue="<?php echo htmlspecialchars($row['actual']); ?>">
                                </div>
                            </td>
                            <td><?php echo $quedan; ?></td>
                            <td>
                                <button class="btn btn-warning" onclick="openPopup('nuevo_editar_folio.php?id=<?php echo $row['id']; ?>');">Editar</button>
                            </td>
                            <td>
                                <button class="btn btn-info btn-cargar" onclick="cargarFolios('<?php echo $row['rut_emi']; ?>','<?php echo $row['loc_emi']; ?>');">Cargar</button>  
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <input id="titulo_pagina" name="titulo_pagina" value="<?php echo $titulo_pagina ?>" type="hidden">
        </div>

        <nav>
            <ul class="pagination justify-content-center">
                <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?pagina=<?php echo max(1, $pagina_actual - 1); ?>&search_text=<?php echo urlencode($search_text); ?>&rut_filtro=<?php echo urlencode($rut_filtro); ?>">Anterior</a>
                </li>

                <?php
                $pagina_inicio = max(1, $pagina_actual - 4);
                $pagina_fin = min($total_paginas, $pagina_inicio + 9);

                if ($pagina_fin - $pagina_inicio < 9) {
                    $pagina_inicio = max(1, $pagina_fin - 9);
                }

                for ($i = $pagina_inicio; $i <= $pagina_fin; $i++): ?>
                    <li class="page-item <?php echo ($pagina_actual == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?pagina=<?php echo $i; ?>&search_text=<?php echo urlencode($search_text); ?>&rut_filtro=<?php echo urlencode($rut_filtro); ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?pagina=<?php echo min($total_paginas, $pagina_actual + 1); ?>&search_text=<?php echo urlencode($search_text); ?>&rut_filtro=<?php echo urlencode($rut_filtro); ?>">Siguiente</a>
                </li>
            </ul>
        </nav>
    </div>

</body>
</html>