<?php
header('Content-type: text/html; charset=utf-8');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/conectar_ir.php");

$mysqli = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$id_inventario = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$titnuminventario = '';
$titcliente = '';
$titnombrelocal = '';
$zonas_sql = " SELECT i.id, i.codcliente, i.codlocal, c.nombre, l.nombrelocal 
               FROM inventarios AS i 
               LEFT JOIN clientes AS c ON i.codcliente = c.codcliente 
               LEFT JOIN locales AS l ON i.codcliente = l.codcliente AND i.codlocal = l.codlocal 
               WHERE i.id=$id_inventario ";
$result_zonas = $mysqli->query($zonas_sql);
if ($result_zonas->num_rows > 0) {
    $row = $result_zonas->fetch_assoc();
    $titnuminventario = $row["id"];
    $titcliente = $row["nombre"];
    $titnombrelocal = $row["nombrelocal"];
}

// Consulta SQL
$zonas_sql = "
    SELECT 
        c.sku,
        SUM(CASE WHEN nz.nombrezona = 'Sala Venta' THEN c.cantidad ELSE 0 END) AS SalaVenta,
        SUM(CASE WHEN nz.nombrezona = 'Bodega' THEN c.cantidad ELSE 0 END) AS Bodega,
        SUM(c.cantidad) AS TotalCantidad
    FROM 
        captura c
    INNER JOIN 
        nombrezonas nz
    ON 
        c.zona BETWEEN nz.zinicio AND nz.zfin
    AND 
        c.idinventario = nz.idinventario
    WHERE 
        c.idinventario = $id_inventario
    GROUP BY 
        c.sku
    ORDER BY 
        TotalCantidad DESC
";

$result_zonas = $mysqli->query($zonas_sql);

$data = [];
if ($result_zonas->num_rows > 0) {
    while ($row = $result_zonas->fetch_assoc()) {
        $data[] = $row;
    }
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte por Zona</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #34495e;
            margin-bottom: 0;
            font-size: 24px;
        }

        .dashboard-container {
            max-width: 1020px;
            margin: auto;
            background: #ffffff;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 8px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        .table th, .table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .table th {
            background-color: #4CAF50;
            color: white;
        }

        .table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .table td.red {
            color: red;
            font-weight: bold;
        }

        .totales {
            margin-top: 20px;
            text-align: center;
            font-size: 16px;
        }

        .refresh-button {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .refresh-button:hover {
            background-color: #45a049;
        }
    </style>
	<script>
		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
		};
	</script>		
</head>
<body>
<div class="dashboard-container">
    <h2>PRODUCTOS NO EXHIBIDOS</h2>
    <h2>REPORTE INVENTARIO <?php echo "INV. $titnuminventario: $titcliente, local $titnombrelocal"; ?></h2>

    <table class="table">
        <thead>
        <tr>
            <th>SKU</th>
            <th>SALA VENTA</th>
            <th>BODEGA</th>
            <th>TOTAL CANTIDAD</th>
        </tr>
        </thead>
        <tbody>
        <?php 
        $totalSKUsCero = 0; // Contador de SKUs con Sala Venta igual a cero
        if (count($data) > 0): 
            foreach ($data as $row): 
                // Incrementar el contador si Sala Venta es cero
                if ($row['SalaVenta'] == 0) {
                    $totalSKUsCero++;
                }
        ?>
            <tr>
                <td><?php echo $row['sku']; ?></td>
                <td class="<?php echo $row['SalaVenta'] == 0 ? 'red' : ''; ?>">
                    <?php echo number_format($row['SalaVenta'], 0, ',', '.'); ?>
                </td>
                <td><?php echo number_format($row['Bodega'], 0, ',', '.'); ?></td>
                <td><?php echo number_format($row['TotalCantidad'], 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No hay resultados para mostrar.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="totales">
        <p><strong>Total de SKUs con Sala Venta en cero:</strong> <?php echo $totalSKUsCero; ?></p>
    </div>

    <button class="refresh-button" onclick="location.reload();">Refrescar Información</button>
</div>
</body>
</html>
