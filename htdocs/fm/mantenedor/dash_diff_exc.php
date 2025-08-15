<?php
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename="inventario_resumen.xls"');
	header('Pragma: no-cache');
	header('Expires: 0');

	include (dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php");

	$mysqli = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	$id_inventario = isset($_GET['id']) ? (int)$_GET['id'] : 0;

	$titnuminventario = '';
	$titcliente = '';
	$titnombrelocal = '';

	$zonas_sql = "SELECT i.id, i.codcliente, i.codlocal, c.nombre, l.nombrelocal FROM inventarios AS i ";
	$zonas_sql .= "LEFT JOIN clientes AS c ON i.codcliente = c.codcliente ";
	$zonas_sql .= "LEFT JOIN locales AS l ON i.codcliente = l.codcliente AND i.codlocal = l.codlocal ";
	$zonas_sql .= "WHERE i.id=$id_inventario";
	$result_zonas = $mysqli->query($zonas_sql);

	if ($result_zonas->num_rows > 0) {
		$row = $result_zonas->fetch_assoc();
		$titnuminventario = $row['id'];
		$titcliente = $row['nombre'];
		$titnombrelocal = $row['nombrelocal'];
		$codcliente = $row['codcliente'];
	}

	$res_sql = "SELECT ";
	$res_sql .= "categoria, SUM(teorico) AS teo, SUM(captura) AS captura, ";
	$res_sql .= "SUM(difcant) AS difcant, SUM(teoricov) AS valor_teorico, ";
	$res_sql .= "SUM(capturav) AS valor_captura, SUM(difvalor) AS dif_valor, ";
	$res_sql .= "SUM(unidadesabs) AS unidadesabs, SUM(valorabs) AS valorabs ";
	$res_sql .= "FROM informedet ";
	$res_sql .= "GROUP BY categoria ";

	$totals_sql = "SELECT 'Total' AS categoria, SUM(teorico) AS teo, SUM(captura) AS captura, ";
	$totals_sql .= "SUM(difcant) AS difcant, SUM(teoricov) AS valor_teorico, ";
	$totals_sql .= "SUM(capturav) AS valor_captura, SUM(difvalor) AS dif_valor, ";
	$totals_sql .= "SUM(unidadesabs) AS unidadesabs, SUM(valorabs) AS valorabs ";
	$totals_sql .= "FROM informedet";

	$result_res = $mysqli->query($res_sql);
	$totals_res = $mysqli->query($totals_sql);

	echo "<table border='1'>";
	echo "<thead><tr>";
	echo "<th>CATEGORIA</th><th>TEORICO</th><th>CAPTURA</th><th>DIFERENCIA</th>";
	echo "<th>TEORICO ($)</th><th>CAPTURA ($)</th><th>DIFERENCIA ($)</th>";
	echo "<th>UNIDADES (ABS)</th><th>VALOR (ABS)</th>";
	echo "</tr></thead><tbody>";

	while ($row = $result_res->fetch_assoc()) {
		echo "<tr>";
		echo "<td>" . htmlspecialchars($row['categoria']) . "</td>";
		echo "<td>" . number_format($row['teo'], 0, ',', '.') . "</td>";
		echo "<td>" . number_format($row['captura'], 0, ',', '.') . "</td>";
		echo "<td style='color:" . ($row['difcant'] < 0 ? "red;font-weight:bold;" : "") . "'>" . number_format($row['difcant'], 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($row['valor_teorico'], 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($row['valor_captura'], 0, ',', '.') . "</td>";
		echo "<td style='color:" . ($row['dif_valor'] < 0 ? "red;font-weight:bold;" : "") . "'>" . number_format($row['dif_valor'], 0, ',', '.') . "</td>";
		echo "<td>" . number_format($row['unidadesabs'], 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($row['valorabs'], 0, ',', '.') . "</td>";
		echo "</tr>";
	}

	if ($totals_res->num_rows > 0) {
		$total_row = $totals_res->fetch_assoc();
		echo "<tr style='font-weight:bold;'>";
		echo "<td>Total</td>";
		echo "<td>" . number_format($total_row['teo'], 0, ',', '.') . "</td>";
		echo "<td>" . number_format($total_row['captura'], 0, ',', '.') . "</td>";
		echo "<td style='color:" . ($total_row['difcant'] < 0 ? "red;font-weight:bold;" : "") . "'>" . number_format($total_row['difcant'], 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($total_row['valor_teorico'], 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($total_row['valor_captura'], 0, ',', '.') . "</td>";
		echo "<td style='color:" . ($total_row['dif_valor'] < 0 ? "red;font-weight:bold;" : "") . "'>" . number_format($total_row['dif_valor'], 0, ',', '.') . "</td>";
		echo "<td>" . number_format($total_row['unidadesabs'], 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($total_row['valorabs'], 0, ',', '.') . "</td>";
		echo "</tr>";
	}

	echo "</tbody></table>";

	$mysqli->close();
?>
