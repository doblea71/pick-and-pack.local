<?php

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

	$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Variables de búsqueda
$search_nif = isset($_GET['nif']) ? $_GET['nif'] : '';
$search_nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';

// Configuración de paginación
$registros_por_pagina = 12; // Número de registros por página
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Consulta para contar el número total de registros con búsqueda
$total_registros_sql = "SELECT COUNT(*) as total FROM clientes WHERE borrado = '0'";
if ($search_nif || $search_nombre) {
    $total_registros_sql .= " AND nif LIKE '%$search_nif%' AND nombre LIKE '%$search_nombre%'";
}
$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Consulta para obtener los registros de la página actual con búsqueda
$sql = "SELECT * FROM clientes WHERE borrado = '0'";
if ($search_nif || $search_nombre) {
    $sql .= " AND nif LIKE '%$search_nif%' AND nombre LIKE '%$search_nombre%'";
}
$sql .= " LIMIT $offset, $registros_por_pagina";
$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Clientes</title>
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
        .search-form input {
            padding: 5px;
            margin-right: 10px;
        }
        /* Estilos para todos los botones */
        .search-form button, .add-button {
            padding: 5px 15px;
            background-color: #4CAF50; /* Verde para todos */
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
            background-color: #d3d3d3; /* Color de fondo al pasar el cursor */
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
</script>

</head>
<body>
    <div class="header-container">
        <h1>TABLA DE CLIENTES</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form action="mostrar_clientes.php" method="GET">
            <label for="nif">Buscar por RUT : </label>
            <input type="text" id="nif" name="nif" value="<?php echo htmlspecialchars($search_nif); ?>">
            
            <label for="nombre">Buscar por Nombre : </label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($search_nombre); ?>">

            <button type="submit">Buscar</button>
            <!-- Botón para limpiar -->
            <button type="button" class="clear-button" onclick="window.location.href='mostrar_clientes.php';">Refrescar</button>
            <!-- Botón para agregar nuevo cliente -->
          
            <button class="add-button" onclick="openPopup('editar_cliente.php');">Nuevo Cliente</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>RUT</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Editar</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['codcliente']; ?></td>
                        <td><?php echo $row['nombre']; ?></td>
                        <td><?php echo $row['nif']; ?></td>
                        <td><?php echo $row['direccion']; ?></td>
                        <td><?php echo $row['telefono']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('editar_cliente.php?codcliente=<?php echo $row['codcliente']; ?>');">
                                <img src="Edit.png" alt="Editar" style="width: 16px; height: 16px; vertical-align: middle;">
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No se encontraron registros.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="pagination">
        <!-- Enlace para ir a la primera página -->
        <?php if ($pagina_actual > 1): ?>
            <a href="mostrar_clientes.php?pagina=1&nif=<?php echo urlencode($search_nif); ?>&nombre=<?php echo urlencode($search_nombre); ?>">Primera</a>
            <a href="mostrar_clientes.php?pagina=<?php echo $pagina_actual - 1; ?>&nif=<?php echo urlencode($search_nif); ?>&nombre=<?php echo urlencode($search_nombre); ?>">← Anterior</a>
        <?php else: ?>
            <a class="disabled">Primera</a>
            <a class="disabled">← Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <!-- Enlace para ir a la última página -->
        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="mostrar_clientes.php?pagina=<?php echo $pagina_actual + 1; ?>&nif=<?php echo urlencode($search_nif); ?>&nombre=<?php echo urlencode($search_nombre); ?>">Siguiente →</a>
            <a href="mostrar_clientes.php?pagina=<?php echo $total_paginas; ?>&nif=<?php echo urlencode($search_nif); ?>&nombre=<?php echo urlencode($search_nombre); ?>">Última</a>
        <?php else: ?>
            <a class="disabled">Siguiente →</a>
            <a class="disabled">Última</a>
        <?php endif; ?>
    </div>
</body>
</html>