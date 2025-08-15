<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');

	$Usuario_l="tuinvent_fmas";  
	$Password_l="Mp52523232!";
	$Servidor_l="www.tuinventario360.cl"; 
	$BaseDeDatos_l="tuinvent_fmas";
	
	// Conexión a la base de datos
	$mysqli = new mysqli($Servidor_l, $Usuario_l, $Password_l, $BaseDeDatos_l);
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

// Variables de búsqueda y ordenamiento
$search_codcliente = isset($_GET['codcliente']) ? $_GET['codcliente'] : '';
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'codfactura';
$order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'desc';

// Configuración de paginación
$registros_por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Contar el número total de registros
$total_registros_sql = "SELECT COUNT(*) as total FROM facturas WHERE borrado = '0'";
if ($search_codcliente) {
    $total_registros_sql .= " AND codcliente = '$search_codcliente'";
}
$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Consulta principal
$sql = "SELECT f.*, c.nombre AS nombre_cliente, c.nif AS rut_cliente
        FROM facturas f
        LEFT JOIN clientes c ON f.codcliente = c.codcliente
        WHERE f.borrado = '0'";
if ($search_codcliente) {
    $sql .= " AND f.codcliente = '$search_codcliente'";
}
$sql .= " ORDER BY $order_by $order_direction LIMIT $offset, $registros_por_pagina";
$result = $mysqli->query($sql);

// Generar URL de ordenamiento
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
    <title>Listado de Facturas</title>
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
</head>
<body>
    <div class="header-container">
        <h1>Listado de Facturas</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form method="GET">
            <label for="codcliente">Filtrar por Cliente:</label>
            <select id="codcliente" name="codcliente">
                <option value="">- Seleccione Cliente -</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($search_codcliente == $cliente['codcliente']) ? 'selected' : ''; ?>>
                        <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Buscar</button>
        </form>
    </div>

    <!-- Tabla de resultados -->
    <table>
        <thead>
            <tr>
                <th><a href="<?php echo generate_order_url('codfactura', $order_by, $order_direction); ?>">ID Factura</a></th>
                <th><a href="<?php echo generate_order_url('nombre_cliente', $order_by, $order_direction); ?>">Cliente</a></th>
                <th><a href="<?php echo generate_order_url('rut_cliente', $order_by, $order_direction); ?>">RUT</a></th>
                <th><a href="<?php echo generate_order_url('tipodte', $order_by, $order_direction); ?>">Tipo DTE</a></th>
                <th><a href="<?php echo generate_order_url('fecha', $order_by, $order_direction); ?>">Fecha</a></th>
                <th><a href="<?php echo generate_order_url('totalfactura', $order_by, $order_direction); ?>">Total</a></th>
                <th><a href="<?php echo generate_order_url('totalfactura', $order_by, $order_direction); ?>">Genera</a></th>
                <th><a href="<?php echo generate_order_url('totalfactura', $order_by, $order_direction); ?>">Envia</a></th>
                <th><a href="<?php echo generate_order_url('totalfactura', $order_by, $order_direction); ?>">Consulta</a></th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['codfactura']; ?></td>
                    <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                    <td><?php echo htmlspecialchars($row['rut_cliente']); ?></td>
                    <td><?php echo $row['tipodte'] == '39' ? 'Boleta' : ($row['tipodte'] == '33' ? 'Factura' : 'Otro'); ?></td>
                    <td><?php echo $row['fecha']; ?></td>
                    <td><?php echo number_format($row['totalfactura'], 0, ',', '.'); ?></td>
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
                    <td class="edit-icon">
                        <a href="javascript:void(0);" onclick="openPopupDiff('dashboard_diff.php?id=<?php echo $row['id']; ?>');" >
                            <img src="Resumen.png" alt="Editar" style="width: 30px; height: 30px; vertical-align: middle;">
                        </a>
                    </td>

                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="pagination">
        <?php if ($pagina_actual > 1): ?>
            <a href="?pagina=1&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>">Primera</a>
            <a href="?pagina=<?php echo $pagina_actual - 1; ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>">Anterior</a>
        <?php else: ?>
            <span class="disabled">Primera</span>
            <span class="disabled">Anterior</span>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="?pagina=<?php echo $pagina_actual + 1; ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>">Siguiente</a>
            <a href="?pagina=<?php echo $total_paginas; ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>">Última</a>
        <?php else: ?>
            <span class="disabled">Siguiente</span>
            <span class="disabled">Última</span>
        <?php endif; ?>
    </div>
</body>
</html>


