<?php

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

	$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}
	
	$idinventario=0;
	if ( isset($_GET['idinventario']) ) { $idinventario=$_GET['idinventario']; }

	// Obtener lista de clientes para el select
	$clientes_sql = "SELECT codcliente, nombre FROM clientes WHERE borrado = '0'";
	$result_clientes = $mysqli->query($clientes_sql);
	$clientes = [];
	if ($result_clientes->num_rows > 0) {
		while ($row = $result_clientes->fetch_assoc()) {
			$clientes[] = $row;
		}
	}

	// Obtener lista de inventarios para el select
	$clientes_sql = "SELECT * FROM inventarios Order by fecha DESC ";
	$result_inventarios = $mysqli->query($clientes_sql);
	$inventarios = [];
	if ($result_inventarios->num_rows > 0) {
		while ($rowinventarios = $result_inventarios->fetch_assoc()) {
			$inventarios[] = $rowinventarios;
		}
	}

	// Variables de búsqueda
	$search_codcliente = isset($_GET['codcliente']) ? $_GET['codcliente'] : '';
	$search_estado = isset($_GET['estado']) ? $_GET['estado'] : '';

	echo $search_estado;

	// Configuración de paginación
	$registros_por_pagina = 16; // Número de registros por página
	$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
	$offset = ($pagina_actual - 1) * $registros_por_pagina;

	// Consulta para contar el número total de registros con búsqueda
	$total_registros_sql = "SELECT COUNT(*) as total FROM auditores WHERE 1";
	if ($search_codcliente || $search_estado) {
		$total_registros_sql .= " AND codcliente LIKE '%$search_codcliente%' AND idinventario LIKE '%$search_estado%'";
	}
	$result_total = $mysqli->query($total_registros_sql);
	$row_total = $result_total->fetch_assoc();
	$total_registros = $row_total['total'];
	$total_paginas = ceil($total_registros / $registros_por_pagina);

	// Consulta para obtener los registros de la página actual con búsqueda
	if ( $idinventario>0 ) {
		$sql = "SELECT auditores.*, clientes.nombre AS nombre_cliente, 
				users.nombre AS nombre_usuario, 
				locales.nombrelocal AS nombre_local 
				FROM auditores 
				LEFT JOIN clientes ON auditores.codcliente = clientes.codcliente
				LEFT JOIN users ON auditores.idusuario = users.id
				LEFT JOIN locales ON auditores.codlocal = locales.codlocal and auditores.codcliente = locales.codcliente
				LEFT JOIN inventarios ON auditores.idinventario = inventarios.id
				WHERE auditores.idinventario=$idinventario ";
	} else {
		$sql = "SELECT auditores.*, clientes.nombre AS nombre_cliente, 
				users.nombre AS nombre_usuario, 
				locales.nombrelocal AS nombre_local 
				FROM auditores 
				LEFT JOIN clientes ON auditores.codcliente = clientes.codcliente
				LEFT JOIN users ON auditores.idusuario = users.id
				LEFT JOIN locales ON auditores.codlocal = locales.codlocal and auditores.codcliente = locales.codcliente
				LEFT JOIN inventarios ON auditores.idinventario = inventarios.id
				WHERE 1 ";
	}

	if ($search_codcliente || $search_estado) {
		$sql .= " AND auditores.codcliente LIKE '%$search_codcliente%' AND auditores.idinventario LIKE '%$search_estado%' ";
	}
	$sql .= " order by idusuario ASC ";
	$sql .= " LIMIT $offset, $registros_por_pagina";
	
//	echo $sql;
	
	$result = $mysqli->query($sql);

	// Función para obtener el nombre del estado
	function obtenerNombreEstado($codigo_estado) {
		switch ($codigo_estado) {
			case 1:
				return 'Habilitado';
			case 2:
				return 'Deshabilitado';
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
    <title>Tabla de Auditores</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .header-container {
            border: 2px solid #000;
            padding: 10px;
            margin-bottom: 20px;
            background-color: #f1f1f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-container h1 {
            margin: 0;
        }
        .search-form {
            padding: 10px;
            border: 2px solid #000;
            background-color: #fafafa;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-form form {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
        .search-form label {
            font-weight: bold;
        }
        .search-form input, .search-form select {
            padding: 5px;
            margin-right: 10px;
        }
        .search-form button, .add-button {
            padding: 5px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            margin-left: 10px;
        }
        .search-form button:hover, .add-button:hover {
            background-color: #45a049;
        }
        .clear-button {
            background-color: #ff3333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        tbody tr {
            background-color: #f9f9f9;
        }
        tbody tr:nth-child(even) {
            background-color: #e9e9e9;
        }
        tbody tr:hover {
            background-color: #d3d3d3;
        }
        .pagination {
            margin-top: 20px;
            text-align: center;
        }
        .pagination a {
            margin: 0 5px;
            text-decoration: none;
            padding: 8px 12px;
            background-color: #f1f1f1;
            border: 1px solid #ddd;
            color: #000;
        }
        .pagination a:hover {
            background-color: #ddd;
        }
        .pagination .disabled {
            pointer-events: none;
            color: #ccc;
        }
        .pagination .page-info {
            display: inline-block;
            margin: 0 10px;
        }
        .edit-icon {
            text-align: center;
        }
        .edit-icon a {
            text-decoration: none;
        }
        .edit-icon img {
            width: 20px;
            height: 20px;
        }
    </style>
    <script>
		// Función para abrir el popup
		function openPopup(url) {
			const popup = window.open(url, 'popupWindow', 'width=600,height=600,scrollbars=yes');
		}

		// Función para cerrar el popup desde el popup mismo
		function closePopup() {
			if (window.popupWindow && !window.popupWindow.closed) {
				window.popupWindow.close();
			}
		}
		
		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.location.href = 'muestra_inventarios.php';		
			}
		};
    </script>
</head>
<body>
    <div class="header-container">
        <h1>TABLA DE AUDITORES</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form action="mostrar_auditores.php" method="GET">
            <label for="codcliente">Buscar por Cliente:</label>
            <select id="codcliente" name="codcliente">
                <option value="">- Seleccione Cliente -</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($search_codcliente == $cliente['codcliente']) ? 'selected' : ''; ?>>
                        <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="estado">Buscar por Inventario:</label>
            <select id="estado" name="estado">
                <option value="">- Seleccione Inventario -</option>
                <?php foreach ($inventarios as $invtario): ?>
                    <option value="<?php echo $invtario['id']; ?>" <?php echo ($search_estado == $invtario['id']) ? 'selected' : ''; ?>>
                        <?php echo $invtario['id']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Buscar</button>
            <!-- Botón para limpiar -->
            <button type="button" class="clear-button" onclick="window.location.href='mostrar_auditores.php';">Refrescar</button>
            <!-- Botón para agregar nuevo auditor -->
            <button class="add-button" onclick="openPopup('crea_auditor.php');">Agregar nuevo Auditor</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Auditor</th>
                <th>Estado</th>
                <th>Asociado a Inventario</th>
                <th>Cliente</th>
                <th>Local</th>
                <th>Fecha Inventario</th>
                <th>Editar</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['idusuario'] . ' - ' . htmlspecialchars($row['nombre_usuario']); ?></td>
                        <td><?php echo $row['estado'] . ' - ' . obtenerNombreEstado($row['estado']); ?></td>
                        <td><?php echo $row['idinventario']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                        <td><?php echo $row['codlocal'] . ' - ' . htmlspecialchars($row['nombre_local']); ?></td>
                        <td><?php echo $row['fecha']; ?></td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('editar_auditores.php?idauditor=<?php echo $row['id']; ?>');">
                                <img src="Edit.png" alt="Editar" style="width: 16px; height: 16px; vertical-align: middle;">
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">No se encontraron registros.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="pagination">
        <?php if ($pagina_actual > 1): ?>
            <a href="mostrar_auditores.php?pagina=1&codcliente=<?php echo urlencode($search_codcliente); ?>&estado=<?php echo urlencode($search_estado); ?>">Primera</a>
            <a href="mostrar_auditores.php?pagina=<?php echo $pagina_actual - 1; ?>&codcliente=<?php echo urlencode($search_codcliente); ?>&estado=<?php echo urlencode($search_estado); ?>">← Anterior</a>
        <?php else: ?>
            <a class="disabled">Primera</a>
            <a class="disabled">← Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="mostrar_auditores.php?pagina=<?php echo $pagina_actual + 1; ?>&codcliente=<?php echo urlencode($search_codcliente); ?>&estado=<?php echo urlencode($search_estado); ?>">Siguiente →</a>
            <a href="mostrar_auditores.php?pagina=<?php echo $total_paginas; ?>&codcliente=<?php echo urlencode($search_codcliente); ?>&estado=<?php echo urlencode($search_estado); ?>">Última</a>
        <?php else: ?>
            <a class="disabled">Siguiente →</a>
            <a class="disabled">Última</a>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$mysqli->close();
?>
