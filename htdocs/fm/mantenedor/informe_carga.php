<?php
	// Conexión a la base de datos
	header('Content-type: text/html; charset=utf-8');
	include(dirname($_SERVER['DOCUMENT_ROOT']) . "/conectar_ir.php");

	date_default_timezone_set('America/Santiago');

	$mysqli = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

	// Verificar conexión
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	// Obtener parámetros de cliente e inventario
	$idCliente = 1;
	$idInventario = $_GET['id'];

	// Obtener cliente y local
	$clientes_sql = "
		SELECT i.codcliente as codigocliente, i.codlocal as codigolocal, c.nombre as nombrecliente, l.nombrelocal as nlocal
		FROM inventarios i
		LEFT JOIN clientes c ON i.codcliente = c.codcliente
		LEFT JOIN locales l ON i.codcliente = l.codcliente AND i.codlocal = l.codlocal
		WHERE i.id = $idInventario
	";
	$result_clientes = $mysqli->query($clientes_sql);
	$row_cliente = $result_clientes->fetch_assoc();
	$nombreCliente = $row_cliente['nombrecliente'];
	$nlocal = $row_cliente['nlocal'];
	$idCliente = $row_cliente['codigocliente'];
	$codigolocal = $row_cliente['codigolocal'];

	// Encabezado del reporte
	echo "<h2 style='text-align: center;'>REPORTE DE CAPTURA</h2>";
	echo "<p>Inventario: $idInventario</p>";
	echo "<p>Cliente: $nombreCliente</p>";
	echo "<p>Local: $nlocal</p>";

	// Consulta para obtener el reporte agrupado por SKU y zona
	$sql = "
		SELECT 
			c.sku,
			m.Nombre AS nom_sku,
			c.zona,
			SUM(c.cantidad) AS total_cantidad
		FROM captura c
		LEFT JOIN maestros m ON c.sku = m.SKU AND c.idcliente = m.idcliente
		WHERE c.idcliente = ? AND c.idinventario = ?
		GROUP BY c.sku, c.zona
		ORDER BY c.sku, c.zona
	";

	$stmt = $mysqli->prepare($sql);
	$stmt->bind_param("ii", $idCliente, $idInventario);
	$stmt->execute();
	$result = $stmt->get_result();

	$lastSku = null;
	$totalPorSku = 0;
	$totalGeneral = 0;

	echo "<table border='1' cellpadding='5'>";
	echo "<tr><th>SKU</th><th>Nombre SKU</th><th>Zona</th><th>Cantidad</th></tr>";

	$datosExcel = []; // Array para almacenar datos para el Excel

	// Procesar resultados
	while ($row = $result->fetch_assoc()) {
		$sku = $row['sku'];
		$nomSku = $row['nom_sku'];
		$zona = $row['zona'];
		$cantidad = $row['total_cantidad'];

		// Si cambiamos de SKU, mostrar el total del SKU anterior
		if ($lastSku !== null && $lastSku !== $sku) {
			echo "<tr style='font-weight: bold;'><td colspan='3'>Total por SKU $lastSku</td><td>$totalPorSku</td></tr>";
			$datosExcel[] = ["Total por SKU $lastSku", "", "", $totalPorSku];
			$totalPorSku = 0;
		}

		// Mostrar registro del SKU y zona
		echo "<tr><td>$sku</td><td>$nomSku</td><td>$zona</td><td>$cantidad</td></tr>";

		// Agregar datos al array para Excel
		$datosExcel[] = [$sku, $nomSku, $zona, $cantidad];

		// Acumular totales
		$totalPorSku += $cantidad;
		$totalGeneral += $cantidad;
		$lastSku = $sku;
	}

	// Mostrar el último total por SKU
	if ($lastSku !== null) {
		echo "<tr style='font-weight: bold;'><td colspan='3'>Total por SKU $lastSku</td><td>$totalPorSku</td></tr>";
		$datosExcel[] = ["Total por SKU $lastSku", "", "", $totalPorSku];
	}

	// Mostrar el total general
	echo "<tr style='font-weight: bold;'><td colspan='3'>Total General</td><td>$totalGeneral</td></tr>";
	$datosExcel[] = ["Total General", "", "", $totalGeneral];
	echo "</table>";

	// Cerrar conexión
	$stmt->close();
	$mysqli->close();
?>
	<script>
		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
		};
	</script>	
<!-- Formulario para descargar Excel -->
<form action="exportar_excel.php" method="post">
    <input type="hidden" name="datos" value="<?= htmlspecialchars(json_encode($datosExcel)) ?>">
    <input type="hidden" name="nombreCliente" value="<?= $nombreCliente ?>">
    <input type="hidden" name="nombreLocal" value="<?= $nlocal ?>">
    <input type="hidden" name="idInventario" value="<?= $idInventario ?>">
    <button type="submit">Descargar Excel</button>
</form>
