<?php

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );	
	
	date_default_timezone_set('America/Santiago');

	$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	// Obtener lista de clientes para el select
	$clientes_sql = "SELECT codcliente, nombre FROM clientes WHERE borrado = '0'";
	$result_clientes = $mysqli->query($clientes_sql);
	$clientes = [];
	if ($result_clientes->num_rows > 0) {
		while ($row = $result_clientes->fetch_assoc()) {
			$clientes[] = $row;
		}
	}

	// Variables de búsqueda
	$search_codcliente = isset($_GET['codcliente']) ? $_GET['codcliente'] : '';
	$search_codlocal = isset($_GET['codlocal']) ? $_GET['codlocal'] : '';

	// Configuración de paginación
	$registros_por_pagina = 16; // Número de registros por página
	$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
	$offset = ($pagina_actual - 1) * $registros_por_pagina;

	// Consulta para contar el número total de registros con búsqueda
	$total_registros_sql = "SELECT COUNT(*) as total FROM inventarios WHERE 1";
	if ($search_codcliente || $search_codlocal) {
		$total_registros_sql .= " AND codcliente LIKE '%$search_codcliente%' AND codlocal LIKE '%$search_codlocal%'";
	}
	$result_total = $mysqli->query($total_registros_sql);
	$row_total = $result_total->fetch_assoc();
	$total_registros = $row_total['total'];
	$total_paginas = ceil($total_registros / $registros_por_pagina);

	// Consulta para obtener los registros de la página actual con búsqueda, incluyendo el nombre del local y del cliente
	$sql = "SELECT inventarios.*, clientes.nombre AS nombre_cliente, locales.nombrelocal AS nombre_local FROM inventarios 
			LEFT JOIN clientes ON inventarios.codcliente = clientes.codcliente 
			LEFT JOIN locales ON inventarios.codlocal = locales.codlocal AND inventarios.codcliente = locales.codcliente
			WHERE 1 ";
	if ($search_codcliente || $search_codlocal) {
		$sql .= " AND inventarios.codcliente LIKE '%$search_codcliente%' AND inventarios.codlocal LIKE '%$search_codlocal%'";
	}
	$sql .= " LIMIT $offset, $registros_por_pagina";
	$result = $mysqli->query($sql);

	// Función para obtener el nombre del estado según el código
	function obtenerNombreEstado($codigo_estado) {
		switch ($codigo_estado) {
			case 1:
				return 'Creado';
			case 2:
				return 'En Proceso';
			case 3:
				return 'Terminado';
			case 4:
				return 'Cerrado';
			default:
				return 'Desconocido';
		}
	}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Inventarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .table-hover tbody tr:hover {
            background-color: #f9f9f9;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
        }
        .pagination .page-item.active .page-link {
            background-color: #007bff;
            color: white;
        }
        .btn-icon img {
            width: 24px;
            height: 24px;
        }
        .wide-table-container {
            overflow-x: auto;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="text-center">Tabla de Inventarios</h3>
        </div>
        <div class="card-body">
            <!-- Formulario de búsqueda -->
            <form action="muestra_inventarios.php" method="GET" class="row g-3 mb-4">
                <div class="col-md-5">
                    <label for="codcliente" class="form-label">Buscar por Cliente</label>
                    <select id="codcliente" name="codcliente" class="form-select">
                        <option value="">- Seleccione Cliente -</option>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($search_codcliente == $cliente['codcliente']) ? 'selected' : ''; ?>>
                                <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="codlocal" class="form-label">Buscar por Código Local</label>
                    <input type="text" id="codlocal" name="codlocal" value="<?php echo htmlspecialchars($search_codlocal); ?>" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Buscar</button>
                    <button type="button" class="btn btn-secondary me-2" onclick="window.location.href='muestra_inventarios.php';">Refrescar</button>
                    <button type="button" class="btn btn-success" onclick="openPopup('editar_inventario.php');">Nuevo</button>
                </div>
            </form>
            <!-- Tabla de registros -->
            <div class="wide-table-container">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Local</th>
                        <th>Zona Inicio</th>
                        <th>Zona Fin</th>
                        <th>Total Zonas</th>
                        <th>Estado</th>
                        <th>Fecha Inventario</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Maestro</th>
                        <th>Teorico</th>
                        <th>Auditores</th>
                        <th>NombreZonas</th>
                        <th>Editar</th>
                        <th>Avance</th>
                        <th>Resumen</th>
                        <th>Detalle</th>
                        <th>Sin Exhibir</th>
                        <th>Cierre</th>
                        <th>InfCarga</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_local']); ?></td>
                                <td><?php echo $row['zinicio']; ?></td>
                                <td><?php echo $row['zfin']; ?></td>
                                <td><?php echo $row['totalzonas']; ?></td>
                                <td><?php echo obtenerNombreEstado($row['estado']); ?></td>
                                <td><?php echo $row['fecha']; ?></td>
                                <td><?php echo date("H:i", strtotime($row['horai'])); ?></td>
                                <td><?php echo date("H:i", strtotime($row['horaf'])); ?></td>
                                <td class="text-center btn-icon"><a href="upload_csv.php" onclick="openPopup('upload_csv.php');"><img src="Maestro.png" alt="Maestro"></a></td>
                                <td class="text-center btn-icon"><a href="upload_teorico.php" onclick="openPopup('upload_teorico.php');"><img src="Teorico.png" alt="Teorico"></a></td>
                                <td class="text-center btn-icon"><a href="mostrar_auditores.php?id=<?php echo $row['id']; ?>"><img src="Auditores.png" alt="Auditores"></a></td>
                                <td class="text-center btn-icon"><a href="muestra_nomzona.php?id=<?php echo $row['id']; ?>"><img src="NombreZonas.png" alt="NombreZonas"></a></td>
                                <td class="text-center btn-icon"><a href="editar_inventario.php?id=<?php echo $row['id']; ?>" onclick="openPopup('editar_inventario.php?id=<?php echo $row['id']; ?>');"><img src="Edit.png" alt="Editar"></a></td>
                                <td class="text-center btn-icon"><a href="dashboard_avance.php?id=<?php echo $row['id']; ?>"><img src="avance8.png" alt="Avance"></a></td>
                                <td class="text-center btn-icon"><a href="dashboard_diff.php?id=<?php echo $row['id']; ?>"><img src="Resumen.png" alt="Resumen"></a></td>
                                <td class="text-center btn-icon"><a href="dashboard_detdiff.php?id=<?php echo $row['id']; ?>"><img src="DifeOK.png" alt="Detalle"></a></td>
                                <td class="text-center btn-icon"><a href="Prod_ocultos.php?id=<?php echo $row['id']; ?>"><img src="Noexhibidos.png" alt="Sin Exhibir"></a></td>
                                <td class="text-center btn-icon"><a href="informe_cierre.php?id=<?php echo $row['id']; ?>"><img src="cierreok.png" alt="Cierre"></a></td>
                                <td class="text-center btn-icon"><a href="descargar_captura.php?idinventario=<?php echo $row['id']; ?>"><img src="cierreok.png" alt="InfCarga"></a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="21" class="text-center">No se encontraron registros.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- Paginación -->
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?pagina=1" aria-label="Primera">
                            <span aria-hidden="true">&laquo;&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?pagina=<?php echo $pagina_actual - 1; ?>" aria-label="Anterior">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item disabled">
                        <span class="page-link">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>
                    </li>
                    <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?pagina=<?php echo $pagina_actual + 1; ?>" aria-label="Siguiente">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                    <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?pagina=<?php echo $total_paginas; ?>" aria-label="Última">
                            <span aria-hidden="true">&raquo;&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<script>
    function openPopup(url) {
        window.open(url, '_blank', 'width=800,height=600,scrollbars=yes');
    }
</script>
</body>
</html>
<?php
$mysqli->close();
?>
