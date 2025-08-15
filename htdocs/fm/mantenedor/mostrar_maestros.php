<?php

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

	$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

	// Incluir la librería TCPDF
	require_once('../tcpdf/tcpdf_barcodes_1d.php');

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
	$search_nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';
	$search_ean = isset($_GET['ean']) ? $_GET['ean'] : ''; // Nueva variable de búsqueda para EAN
	$search_sku = isset($_GET['sku']) ? $_GET['sku'] : ''; // Nueva variable de búsqueda para SKU

	// Configuración de paginación
	$registros_por_pagina = 10; // Número de registros por página
	$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
	$offset = ($pagina_actual - 1) * $registros_por_pagina;

	// Consulta para contar el número total de registros con búsqueda
	$total_registros_sql = "SELECT COUNT(*) as total FROM maestros WHERE 1";
	if ($search_idcliente || $search_nombre || $search_ean || $search_sku) {
		$total_registros_sql .= " AND idcliente LIKE '%$search_idcliente%' AND Nombre LIKE '%$search_nombre%' AND EAN LIKE '%$search_ean%' AND SKU LIKE '%$search_sku%'";
	}
	$result_total = $mysqli->query($total_registros_sql);
	$row_total = $result_total->fetch_assoc();
	$total_registros = $row_total['total'];
	$total_paginas = ceil($total_registros / $registros_por_pagina);

	// Consulta para obtener los registros de la página actual con búsqueda
	$sql = "SELECT maestros.*, clientes.nombre AS nombre_cliente FROM maestros 
			LEFT JOIN clientes ON maestros.idcliente = clientes.codcliente WHERE 1";
	if ($search_idcliente || $search_nombre || $search_ean || $search_sku) {
		$sql .= " AND maestros.idcliente LIKE '%$search_idcliente%' AND maestros.Nombre LIKE '%$search_nombre%' AND maestros.EAN LIKE '%$search_ean%' AND maestros.SKU LIKE '%$search_sku%'";
	}
	$sql .= " LIMIT $offset, $registros_por_pagina";
	$result = $mysqli->query($sql);

	// Función para validar EAN13
	function isValidEAN13($code) {
		if (strlen($code) !== 13 || !ctype_digit($code)) {
			return false;
		}
		$baseCode = substr($code, 0, 12);
		$calculatedCheckDigit = calculateEAN13CheckDigit($baseCode);
		return $calculatedCheckDigit == $code[12];
	}

	// Función para calcular el dígito de control EAN-13
	function calculateEAN13CheckDigit($baseCode) {
		$sum = 0;
		for ($i = 0; $i < 12; $i++) {
			$digit = (int) $baseCode[$i];
			$sum += ($i % 2 === 0) ? $digit : $digit * 3;
		}
		$remainder = $sum % 10;
		return ($remainder === 0) ? 0 : 10 - $remainder;
	}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Maestros</title>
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
        <h1>TABLA DE MAESTROS</h1>
    </div>

    <!-- Formulario de búsqueda -->
    <div class="search-form">
        <form action="mostrar_maestros.php" method="GET">
            <label for="idcliente">Buscar por Cliente:</label>
            <select id="idcliente" name="idcliente">
                <option value="">- Seleccione Cliente -</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($search_idcliente == $cliente['codcliente']) ? 'selected' : ''; ?>>
                        <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="nombre">Buscar por Descripción:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($search_nombre); ?>">

            <label for="ean">Buscar por EAN:</label>
            <input type="text" id="ean" name="ean" value="<?php echo htmlspecialchars($search_ean); ?>">

            <label for="sku">Buscar por SKU:</label> <!-- Nuevo campo de búsqueda por SKU -->
            <input type="text" id="sku" name="sku" value="<?php echo htmlspecialchars($search_sku); ?>">

            <button type="submit">Buscar</button>
            <!-- Botón para limpiar -->
            <button type="button" class="clear-button" onclick="window.location.href='mostrar_maestros.php';">Refrescar</button>
            <!-- Botón para agregar nuevo maestro -->
            <button class="add-button" onclick="openPopup('upload_csv.php');">Cargar Nuevo Maestro</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Cliente</th>
                <th>SKU</th>
                <th>EAN</th>
                <th>Código de Barras CODE128</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Subcategoría</th>
                <th>Marca</th>
                <th>Editar</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                        <td><?php echo $row['SKU']; ?></td>
                        <td><?php echo $row['EAN']; ?></td>
                        <td>
                            <div class="barcode">
                                <?php
                                    $barcodeObj = new TCPDFBarcode($row['EAN'], 'C128');
                                    $barcodeImage = '<img src="data:image/png;base64,' . base64_encode($barcodeObj->getBarcodePngData(2, 30, array(0,0,0))) . '" alt="Código de Barras" />';
                                    echo $barcodeImage;
                                ?>
                            </div>
                        </td>
                        <td><?php echo utf8_encode($row['Nombre']); ?></td>
                        <td><?php echo $row['Categoria']; ?></td>
                        <td><?php echo $row['Subcategoria']; ?></td>
                        <td><?php echo $row['Marca']; ?></td>
                        <td class="edit-icon">
                            <a href="javascript:void(0);" onclick="openPopup('editar_maestro.php?idmaestro=<?php echo $row['id']; ?>');">
                                <img src="Edit.png" alt="Editar" style="width: 20px; height: 20px; vertical-align: middle;">
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">No se encontraron registros.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="pagination">
        <?php if ($pagina_actual > 1): ?>
            <a href="mostrar_maestros.php?pagina=1&idcliente=<?php echo urlencode($search_idcliente); ?>&nombre=<?php echo urlencode($search_nombre); ?>&ean=<?php echo urlencode($search_ean); ?>&sku=<?php echo urlencode($search_sku); ?>">Primera</a>
            <a href="mostrar_maestros.php?pagina=<?php echo $pagina_actual - 1; ?>&idcliente=<?php echo urlencode($search_idcliente); ?>&nombre=<?php echo urlencode($search_nombre); ?>&ean=<?php echo urlencode($search_ean); ?>&sku=<?php echo urlencode($search_sku); ?>">← Anterior</a>
        <?php else: ?>
            <a class="disabled">Primera</a>
            <a class="disabled">← Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?></span>

        <?php if ($pagina_actual < $total_paginas): ?>
            <a href="mostrar_maestros.php?pagina=<?php echo $pagina_actual + 1; ?>&idcliente=<?php echo urlencode($search_idcliente); ?>&nombre=<?php echo urlencode($search_nombre); ?>&ean=<?php echo urlencode($search_ean); ?>&sku=<?php echo urlencode($search_sku); ?>">Siguiente →</a>
            <a href="mostrar_maestros.php?pagina=<?php echo $total_paginas; ?>&idcliente=<?php echo urlencode($search_idcliente); ?>&nombre=<?php echo urlencode($search_nombre); ?>&ean=<?php echo urlencode($search_ean); ?>&sku=<?php echo urlencode($search_sku); ?>">Última</a>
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