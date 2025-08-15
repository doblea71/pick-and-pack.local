<?php

header('Content-type: text/html; charset=utf-8');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/conectar_ir.php");

$mysqli = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Variables de búsqueda
$search_username = isset($_GET['username']) ? $_GET['username'] : '';
$search_nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';

// Configuración de paginación
$registros_por_pagina = 12; // Número de registros por página
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Consulta para contar el número total de registros con búsqueda
$total_registros_sql = "SELECT COUNT(*) as total FROM users";
if ($search_username || $search_nombre) {
    $total_registros_sql .= " WHERE username LIKE '%$search_username%' AND nombre LIKE '%$search_nombre%'";
}
$result_total = $mysqli->query($total_registros_sql);
$row_total = $result_total->fetch_assoc();
$total_registros = $row_total['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Consulta para obtener los registros de la página actual con búsqueda
$sql = "SELECT * FROM users";
if ($search_username || $search_nombre) {
    $sql .= " WHERE username LIKE '%$search_username%' AND nombre LIKE '%$search_nombre%'";
}
$sql .= " LIMIT $offset, $registros_por_pagina";
$result = $mysqli->query($sql);

// Función para formatear el RUT chileno
function formatearRUT($rut) {
    $rut = preg_replace('/[^kK0-9]/', '', $rut); // Eliminar cualquier carácter no numérico ni 'k'
    $digitoVerificador = substr($rut, -1); // Último dígito
    $numero = substr($rut, 0, -1); // Todos los números excepto el último

    // Agregar puntos cada tres dígitos y el guion antes del dígito verificador
    return number_format($numero, 0, '', '.') . '-' . strtoupper($digitoVerificador);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Usuarios</title>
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
        <h1>TABLA DE USUARIOS</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form action="mostrar_usuarios.php" method="GET">
            <label for="username">Buscar por RUT :</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($search_username); ?>">
            
            <label for="nombre">Buscar por Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($search_nombre); ?>">

            <button type="submit">Buscar</button>
            <button type="button" class="clear-button" onclick="window.location.href='mostrar_usuarios.php';">Refrescar</button>
            <button class="add-button" onclick="openPopup('editar_usuario.php');">Nuevo Usuario</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>RUT</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Celular</th>
                <th>Tipo de Usuario</th>
                <th>Editar</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo formatearRUT($row['username']); ?></td> <!-- Mostrar el username como RUT formateado -->
                        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($row['correo']); ?></td>
                        <td><?php echo htmlspecialchars($row['celphone']); ?></td>
                        <td><?php echo htmlspecialchars($row['tipouser']); ?></td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('editar_usuario.php?id=<?php echo $row['id']; ?>');">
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
        <?php if ($pagina_actual > 1): ?>
            <a href="mostrar_usuarios.php?pagina=1&username=<?php echo urlencode($search_username); ?>&nombre=<?php echo urlencode($search_nombre); ?>">Primera</a>
            <a href="mostrar_usuarios.php?pagina=<?php echo $pagina_actual - 1; ?>&username=<?php echo urlencode($search_username); ?>&nombre=<?php echo urlencode($search_nombre); ?>">← Anterior</a>
        <?php else: ?>
            <a class="disabled">Primera</a>
            <a class="disabled">← Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="mostrar_usuarios.php?pagina=<?php echo $pagina_actual + 1; ?>&username=<?php echo urlencode($search_username); ?>&nombre=<?php echo urlencode($search_nombre); ?>">Siguiente →</a>
            <a href="mostrar_usuarios.php?pagina=<?php echo $total_paginas; ?>&username=<?php echo urlencode($search_username); ?>&nombre=<?php echo urlencode($search_nombre); ?>">Última</a>
        <?php else: ?>
            <a class="disabled">Siguiente →</a>
            <a class="disabled">Última</a>
        <?php endif; ?>
    </div>
</body>
</html>
