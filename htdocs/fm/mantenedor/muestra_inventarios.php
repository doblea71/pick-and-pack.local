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
        .search-form select, .search-form input {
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
        const popup = window.open(url, 'popupWindow', 'width=900,height=650,scrollbars=yes');
    }

    function openPopupDiff(url) {
        const popup = window.open(url, 'popupWindow', 'width=1100,height=450,scrollbars=yes');
    }

    function openPopupdetDiff(url) {
        const popup = window.open(url, 'popupWindow', 'width=1100,height=650,scrollbars=yes');
    }

    // Función para cerrar el popup desde el popup mismo
    function closePopup() {
        if (window.popupWindow && !window.popupWindow.closed) {
            window.popupWindow.close();
        }
    }
    function openPopup(url) {
        const popup = window.open(url, 'popupWindow', 'width=600,height=600,scrollbars=yes');
    }	
	
    </script>
</head>
<body>
    <div class="header-container">
        <h1>TABLA DE INVENTARIOS</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form action="muestra_inventarios.php" method="GET">
            <label for="codcliente">Buscar por Cliente:</label>
            <select id="codcliente" name="codcliente">
                <option value="">- Seleccione Cliente -</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($search_codcliente == $cliente['codcliente']) ? 'selected' : ''; ?>>
                        <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label for="codlocal">Buscar por Código Local:</label>
            <input type="text" id="codlocal" name="codlocal" value="<?php echo htmlspecialchars($search_codlocal); ?>">

            <button type="submit">Buscar</button>
            <button type="button" class="clear-button" onclick="window.location.href='muestra_inventarios.php';">Refrescar</button>
            <!-- Nuevo botón para agregar un inventario -->
            <button type="button" class="add-button" onclick="openPopup('editar_inventario.php');">Crear Nuevo Inventario</button>
        </form>
    </div>

    <table>
        <thead>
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
                <th style="text-align: center;" >Editar</th>
                <th style="text-align: center;" >Avance</th>
                <th style="text-align: center;" >Resumen</th>
                <th style="text-align: center;" >Detalle</th>
                <th style="text-align: center;" >Variance</th>
                <th style="text-align: center;" >Sin Exhibir</th>
                <th style="text-align: center;" >Cierre</th>
                <th style="text-align: center;" >InfCarga</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_local']); ?></td>
                        <td><?php echo $row['zinicio']; ?></td>
                        <td><?php echo $row['zfin']; ?></td>
						
                        <td><?php echo $row['totalzonas']; ?></td>
						
                        <td><?php echo obtenerNombreEstado($row['estado']); ?></td>
                        <td><?php echo $row['fecha']; ?></td>
                        <td><?php echo date("H:i",strtotime($row['horai'])); ?></td>
                        <td><?php echo date("H:i",strtotime($row['horaf'])); ?></td>
                        <td>
						<?php
							$mensmaestr="SIN MAESTRO";
							$idcli=$row['codcliente'];
							$clientes_eninv = " SELECT * FROM maestros WHERE idcliente = $idcli ";
							$result_cliinv = $mysqli->query($clientes_eninv);
							if ($result_cliinv->num_rows > 0) {
								$mensmaestr="OK";
							}						
							echo "<a href=\"javascript:void(0);\" onclick=\"openPopup('upload_csv.php');\">$mensmaestr</a>";
						?>
						</td>
                        <td>
                        <?php
							$mensmateor="SIN TEORICO";
							$idcli=$row['codcliente'];
							$idlocal=$row['codlocal'];
							$clientes_eninv = " SELECT * FROM teorico WHERE idcliente=$idcli AND almacen=$idlocal ";
							$result_cliinv = $mysqli->query($clientes_eninv);
							if ($result_cliinv->num_rows > 0) {
								$mensmateor="OK";
							}						
							echo "<a href=\"javascript:void(0);\" onclick=\"openPopup('upload_teorico.php');\">$mensmateor</a>";
						?>
						</td>
                        <td>
                        <?php
							$mensmadir="SIN AUDITORES";
							$idcli=$row['codcliente'];
							$idinv=$row['id'];
							$clientes_eninv = " SELECT * FROM auditores WHERE codcliente = $idcli AND idinventario = $idinv ";
							$result_cliinv = $mysqli->query($clientes_eninv);
							if ($result_cliinv->num_rows > 0) {
								$mensmadir="OK";
							}						
							echo "<a href=\"mostrar_auditores.php?idinventario={$row['id']}\">$mensmadir</a>";
						?>
						</td>
                        <td>
                        <?php
							$mensnomzo="SIN NOMBRESZ";
							$idinv=$row['id'];
							$clientes_eninv = " SELECT * FROM nombrezonas WHERE idinventario = $idinv ";
							$result_cliinv = $mysqli->query($clientes_eninv);
							if ($result_cliinv->num_rows > 0) {
								$mensnomzo="OK";
							}						
							echo "<a href=\"muestra_nomzona.php?idinventario={$row['id']}\">$mensnomzo</a>";
						?>
						</td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('editar_inventario.php?id=<?php echo $row['id']; ?>');">
                                <img src="Edit.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                            </a>
                        </td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('dashboard_avance.php?id=<?php echo $row['id']; ?>');" >
                                <img src="avance8.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                            </a>
                        </td>
                        <td class="edit-icon" style="white-space: nowrap;">
                            <a href="javascript:void(0);" onclick="openPopupDiff('dashboard_diff.php?id=<?php echo $row['id']; ?>');" style="display: inline-block;">
                                <img src="Resumen.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                            </a>
                            <a href="dash_diff_exc.php?id=<?php echo $row['id']; ?>" style="display: inline-block;">
                                <img src="excel4.png" alt="Editar" style="width: 47px; height: 47px; vertical-align: middle;">
                            </a>
                        </td>

                        <td class="edit-icon" style="white-space: nowrap;">
                            <a href="javascript:void(0);" onclick="openPopupDiff('dashboard_detdiff.php?id=<?php echo $row['id']; ?>');" style="display: inline-block;">
                                <img src="Resumen.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                            </a>
                            <a href="dash_diffdet_exc.php?id=<?php echo $row['id']; ?>" style="display: inline-block;">
                                <img src="excel4.png" alt="Editar" style="width: 47px; height: 47px; vertical-align: middle;">
                            </a>
                        </td>

                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopupdetDiff('varianza.php?id=<?php echo $row['id']; ?>');" >
                                <img src="varianza.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                            </a>
                        </td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopupDiff('Prod_ocultos.php?id=<?php echo $row['id']; ?>');" >
                                <img src="Noexhibidos.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                            </a>
                        </td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('informe_cierre.php?id=<?php echo $row['id']; ?>');" >
                                <img src="cierreok.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                            </a>
                        </td>
                        <td class="edit-icon">
							<a href="descargar_captura.php?idinventario=<?php echo $row['id']; ?>" >
                                <img src="cierreok.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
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
            <a href="muestra_inventarios.php?pagina=1&codcliente=<?php echo urlencode($search_codcliente); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">Primera</a>
            <a href="muestra_inventarios.php?pagina=<?php echo $pagina_actual - 1; ?>&codcliente=<?php echo urlencode($search_codcliente); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">← Anterior</a>
        <?php else: ?>
            <a class="disabled">Primera</a>
            <a class="disabled">← Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="muestra_inventarios.php?pagina=<?php echo $pagina_actual + 1; ?>&codcliente=<?php echo urlencode($search_codcliente); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">Siguiente →</a>
            <a href="muestra_inventarios.php?pagina=<?php echo $total_paginas; ?>&codcliente=<?php echo urlencode($search_codcliente); ?>&codlocal=<?php echo urlencode($search_codlocal); ?>">Última</a>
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