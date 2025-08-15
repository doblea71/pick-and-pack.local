<?php
	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

	// Incluir la librería TCPDF
	require_once('../tcpdf/tcpdf_barcodes_1d.php');

	$mysqli = new mysqli($host, $user, $password, $database);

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
	$search_idcliente = isset($_GET['idcliente']) ? $_GET['idcliente'] : '';
	$search_idzona = isset($_GET['idzona']) ? $_GET['idzona'] : ''; // Nueva variable de búsqueda para idzona
	$search_codlocal = isset($_GET['codlocal']) ? $_GET['codlocal'] : ''; // Nueva variable de búsqueda para codlocal

	// Configuración de paginación
	$registros_por_pagina = 15; // Número de registros por página
	$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
	$offset = ($pagina_actual - 1) * $registros_por_pagina;

	// Consulta para contar el número total de registros con búsqueda en la tabla zonas
	$total_registros_sql = "SELECT COUNT(*) as total FROM zonas WHERE 1";
	if ($search_idcliente || $search_idzona || $search_codlocal) {
		$total_registros_sql .= " AND codcliente LIKE '%$search_idcliente%' AND idzona LIKE '%$search_idzona%' AND codlocal LIKE '%$search_codlocal%'";
	}
	$result_total = $mysqli->query($total_registros_sql);
	$row_total = $result_total->fetch_assoc();
	$total_registros = $row_total['total'];
	$total_paginas = ceil($total_registros / $registros_por_pagina);

	// Consulta para obtener los registros de la página actual con búsqueda en la tabla zonas
	$sql = "SELECT zonas.*, clientes.nombre AS nombre_cliente FROM zonas 
			LEFT JOIN clientes ON zonas.codcliente = clientes.codcliente WHERE 1";
	if ($search_idcliente || $search_idzona || $search_codlocal) {
		$sql .= " AND zonas.codcliente LIKE '%$search_idcliente%' AND zonas.idzona LIKE '%$search_idzona%' AND zonas.codlocal LIKE '%$search_codlocal%'";
	}
	$sql .= " LIMIT $offset, $registros_por_pagina";
	$result = $mysqli->query($sql);
	
	function obtenerEstado($codigo_estado) {
		switch ($codigo_estado) {
			case 1:
				return 'Abierta';
			case 2:
				return 'Cerrada';
			default:
				return 'Creada';
		}
	}	
	
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Zonas</title>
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
    </script>
</head>
<body>
    <div class="header-container">
        <h1>TABLA DE ZONAS</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form action="mostrar_zonas.php" method="GET">
            <label for="idcliente">Buscar por Cliente:</label>
            <select id="idcliente" name="idcliente">
                <option value="">- Seleccione Cliente -</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($search_idcliente == $cliente['codcliente']) ? 'selected' : ''; ?>>
                        <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="idzona">Buscar por Zona:</label>
            <input type="text" id="idzona" name="idzona" value="<?php echo htmlspecialchars($search_idzona); ?>">

            <label for="codlocal">Buscar por Local:</label>
            <input type="text" id="codlocal" name="codlocal" value="<?php echo htmlspecialchars($search_codlocal); ?>">

            <button type="submit">Buscar</button>
            <!-- Botón para limpiar -->
            <button type="button" class="clear-button" onclick="window.location.href='mostrar_zonas.php';">Limpiar</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Local</th>
                <th>Zona</th>
                <th>Total Zona</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Auditor</th>
                <th>Editar</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
						<?php
							$cdclientes=$row['codcliente'];
							$codlocal=$row['codlocal'];
							$clientes_sql = " SELECT * FROM locales WHERE codcliente=$cdclientes and codlocal=$codlocal ";
							$result_clientes = $mysqli->query($clientes_sql);
							if ($result_clientes->num_rows > 0) {
								$rowa = $result_clientes->fetch_assoc();
								$local=$rowa['nombrelocal'];
							} else {
								$local='Sin local';
							}
						?>
						<td><?php echo "$local"; ?></td>
                        <td><?php echo $row['idzona']; ?></td>
                        <td><?php echo $row['totalzona']; ?></td>
                        <td><?php echo obtenerEstado($row['estado']); ?></td>
                        <td><?php echo $row['fecha']; ?></td>
						<?php
							$idusuario=$row['idusuario'];
							$clientes_sql = " SELECT * FROM users WHERE id=$idusuario ";
							$result_clientes = $mysqli->query($clientes_sql);
							if ($result_clientes->num_rows > 0) {
								$rowa = $result_clientes->fetch_assoc();
								$username=$rowa['username'];
							} else {
								$username='Sin usuario';
							}
						?>
                        <td><?php echo $username; ?></td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('editar_zonas.php?id=<?php echo $row['id']; ?>');">
                                <img src="Edit.png" alt="Editar" style="width: 20px; height: 20px; vertical-align: middle;">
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
            <a href="mostrar_zonas.php?pagina=1&idcliente=<?php echo urlencode($search_idcliente); ?>&idzona=<?php echo urlencode($search_idzona); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">Primera</a>
            <a href="mostrar_zonas.php?pagina=<?php echo $pagina_actual - 1; ?>&idcliente=<?php echo urlencode($search_idcliente); ?>&idzona=<?php echo urlencode($search_idzona); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">← Anterior</a>
        <?php else: ?>
            <a class="disabled">Primera</a>
            <a class="disabled">← Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="mostrar_zonas.php?pagina=<?php echo $pagina_actual + 1; ?>&idcliente=<?php echo urlencode($search_idcliente); ?>&idzona=<?php echo urlencode($search_idzona); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">Siguiente →</a>
            <a href="mostrar_zonas.php?pagina=<?php echo $total_paginas; ?>&idcliente=<?php echo urlencode($search_idcliente); ?>&idzona=<?php echo urlencode($search_idzona); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">Última</a>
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
