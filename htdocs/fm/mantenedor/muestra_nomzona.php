<?php

    header('Content-type: text/html; charset=utf-8');
    include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

    $mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

    // Verificar la conexión
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    // Manejo de eliminación de registro
    if (isset($_GET['delete_id'])) {
        $delete_id = $_GET['delete_id'];
        $delete_sql = "DELETE FROM nombrezonas WHERE id = ?";
        $stmt = $mysqli->prepare($delete_sql);
        $stmt->bind_param('i', $delete_id);

        if ($stmt->execute()) {
            echo "<script>alert('Registro eliminado exitosamente');</script>";
        } else {
            echo "<script>alert('Error al eliminar el registro');</script>";
        }
    }

    // Obtener lista de inventarios junto con cliente y local para el select
    $inventarios_sql = "
        SELECT inventarios.id, clientes.nombre AS nombre_cliente, locales.nombrelocal, inventarios.zinicio, inventarios.zfin 
        FROM inventarios 
        LEFT JOIN clientes ON inventarios.codcliente = clientes.codcliente 
        LEFT JOIN locales  ON clientes.codcliente = locales.codcliente and inventarios.codlocal = locales.codlocal
        ORDER By inventarios.id ASC, nombre_cliente ASC 
    ";
    $result_inventarios = $mysqli->query($inventarios_sql);
    $inventarios = [];
    if ($result_inventarios->num_rows > 0) {
        while ($row = $result_inventarios->fetch_assoc()) {
            $inventarios[] = $row;
        }
    }

    // Variables de búsqueda
    $search_idinventario = isset($_GET['idinventario']) ? $_GET['idinventario'] : '';
    $search_nombrezona = isset($_GET['nombrezona']) ? $_GET['nombrezona'] : '';

    // Configuración de paginación
    $registros_por_pagina = 15; // Número de registros por página
    $pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $offset = ($pagina_actual - 1) * $registros_por_pagina;

    // Consulta para contar el número total de registros con búsqueda en la tabla nombrezonas
    $total_registros_sql = "SELECT COUNT(*) as total FROM nombrezonas WHERE 1";
    if ($search_idinventario || $search_nombrezona) {
        $total_registros_sql .= " AND idinventario LIKE '%$search_idinventario%' AND nombrezona LIKE '%$search_nombrezona%'";
    }
    $result_total = $mysqli->query($total_registros_sql);
    $row_total = $result_total->fetch_assoc();
    $total_registros = $row_total['total'];
    $total_paginas = ceil($total_registros / $registros_por_pagina);

    // Consulta para obtener los registros de la página actual con búsqueda en la tabla nombrezonas
    $sql = "SELECT nombrezonas.*, inventarios.nombrezona AS nombre_inventario FROM nombrezonas 
            LEFT JOIN inventarios ON nombrezonas.idinventario = inventarios.id WHERE 1";
    if ($search_idinventario || $search_nombrezona) {
        $sql .= " AND nombrezonas.idinventario LIKE '%$search_idinventario%' AND nombrezonas.nombrezona LIKE '%$search_nombrezona%'";
    }
    $sql .= " ORDER BY idinventario ASC, zinicio ASC ";
    $sql .= " LIMIT $offset, $registros_por_pagina";
    $result = $mysqli->query($sql);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Nombre de Zonas</title>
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
        .edit-icon img, .delete-icon img {
            width: 20px;
            height: 20px;
        }
        .delete-icon {
            text-align: center;
        }
    </style>
    <script>
        // Función para abrir el popup
        function openPopup(url) {
            const popup = window.open(url, 'popupWindow', 'width=600,height=600,scrollbars=yes');
        }

        // Función para confirmar la eliminación
        function confirmDelete(id) {
            const confirmation = confirm('¿Estás seguro de que deseas eliminar este registro?');
            if (confirmation) {
                window.location.href = 'muestra_nomzona.php?delete_id=' + id;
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
        <h1>TABLA DE NOMBRE DE ZONAS</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form action="muestra_nomzona.php" method="GET">
            <label for="idinventario">Buscar por Inventario:</label>
            <select id="idinventario" name="idinventario">
                <option value="">- Seleccione Inventario -</option>
                <?php foreach ($inventarios as $inventario): ?>
                    <option value="<?php echo $inventario['id']; ?>" <?php echo ($search_idinventario == $inventario['id']) ? 'selected' : ''; ?>>
                        <?php echo $inventario['id'] . ' - ' . $inventario['nombre_cliente'] . ' - ' . $inventario['nombrelocal']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="nombrezona">Buscar por Nombre de Zona:</label>
            <input type="text" id="nombrezona" name="nombrezona" value="<?php echo htmlspecialchars($search_nombrezona); ?>">

            <button type="submit">Buscar</button>
            <button type="button" class="clear-button" onclick="window.location.href='muestra_nomzona.php';">Refrescar</button>
            <button type="button" class="add-button" onclick="openPopup('editar_nomzonas.php');">Crear Nuevo Registro</button>
        </form>
    </div>

    <!-- Tabla de resultados -->
    <table>
        <thead>
            <tr>
                <th>Inventario</th>
                <th>Nombre Zona</th>
                <th>Zona Inicio</th>
                <th>Zona Fin</th>
                <th>Fecha</th>
                <th style="text-align: center;" >Editar</th>
                <th style="text-align: center;" >Eliminar</th> <!-- Nueva columna para eliminar -->
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <select disabled id="idinventario" name="idinventario">    
                                <?php foreach ($inventarios as $inventario): ?>
                                    <option value="<?php echo $inventario['id']; ?>" <?php if ( $row['idinventario'] == $inventario['id'] ) { echo 'selected'; } ?> >
                                        <?php echo $inventario['id'] . ' - ' . $inventario['nombre_cliente'] . ' - ' . $inventario['nombrelocal']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><?php echo htmlspecialchars($row['nombrezona']); ?></td>
                        <td><?php echo $row['zinicio']; ?></td>
                        <td><?php echo $row['zfin']; ?></td>
                        <td><?php echo $row['fecha']; ?></td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('editar_nomzonas.php?id=<?php echo $row['id']; ?>');">
                                <img src="Edit.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;" >
                            </a>
                        </td>
                        <td class="delete-icon"> <!-- Nueva columna con icono para eliminar -->
                            <a href="javascript:void(0);" onclick="confirmDelete(<?php echo $row['id']; ?>);">
                                <img src="Eliminar.webp" alt="Eliminar" style="width: 30px; height: 30px; vertical-align: middle;" >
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
            <a href="muestra_nomzona.php?pagina=1&idinventario=<?php echo urlencode($search_idinventario); ?>&nombrezona=<?php echo urlencode($search_nombrezona); ?>">Primera</a>
            <a href="muestra_nomzona.php?pagina=<?php echo $pagina_actual - 1; ?>&idinventario=<?php echo urlencode($search_idinventario); ?>&nombrezona=<?php echo urlencode($search_nombrezona); ?>">← Anterior</a>
        <?php else: ?>
            <a class="disabled">Primera</a>
            <a class="disabled">← Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="muestra_nomzona.php?pagina=<?php echo $pagina_actual + 1; ?>&idinventario=<?php echo urlencode($search_idinventario); ?>&nombrezona=<?php echo urlencode($search_nombrezona); ?>">Siguiente →</a>
            <a href="muestra_nomzona.php?pagina=<?php echo $total_paginas; ?>&idinventario=<?php echo urlencode($search_idinventario); ?>&nombrezona=<?php echo urlencode($search_nombrezona); ?>">Última</a>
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
