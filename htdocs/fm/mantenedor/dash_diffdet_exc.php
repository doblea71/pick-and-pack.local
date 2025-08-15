<?php
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename="detalle_diferencias.xls"');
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

	$res_sql = "SELECT * FROM informedet WHERE 1 ORDER BY unidadesabs DESC";
	$result_res = $mysqli->query($res_sql);

	echo "<table border='1'>";
	echo "<thead><tr>";
	echo "<th>SKU</th><th>CATEGORIA</th><th>TEORICO</th><th>CAPTURA</th><th>DIFERENCIA</th>";
	echo "<th>TEORICO ($)</th><th>CAPTURA ($)</th><th>DIFERENCIA ($)</th>";
	echo "<th>UNIDADES (ABS)</th><th>VALOR (ABS)</th>";
	echo "</tr></thead><tbody>";

	$tot_teorico = 0;
	$tot_captura = 0;
	$tot_difcant = 0;
	$tot_teoval = 0;
	$tot_capval = 0;
	$tot_difval = 0;
	$tot_uniabs = 0;
	$tot_valabs = 0;

	while ($row = $result_res->fetch_assoc()) {
		$categoria = $row['categoria'];
		$skau = $row['skau'];
		$teorico = $row['teorico'];
		$captura = $row['captura'];
		$difcant = $row['difcant'];
		$teoricov = $row['teoricov'];
		$capturav = $row['capturav'];
		$difvalor = $row['difvalor'];
		$unidadesabs = $row['unidadesabs'];
		$valorabs = $row['valorabs'];

		$tot_teorico += $teorico;
		$tot_captura += $captura;
		$tot_difcant += $difcant;
		$tot_teoval += $teoricov;
		$tot_capval += $capturav;
		$tot_difval += $difvalor;
		$tot_uniabs += $unidadesabs;
		$tot_valabs += $valorabs;

		echo "<tr>";
		echo "<td>$skau</td>";
		echo "<td>$categoria</td>";
		echo "<td>" . number_format($teorico, 0, ',', '.') . "</td>";
		echo "<td>" . number_format($captura, 0, ',', '.') . "</td>";
		echo "<td style='color:" . ($difcant < 0 ? "red;font-weight:bold;" : "") . "'>" . number_format($difcant, 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($teoricov, 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($capturav, 0, ',', '.') . "</td>";
		echo "<td style='color:" . ($difvalor < 0 ? "red;font-weight:bold;" : "") . "'>" . number_format($difvalor, 0, ',', '.') . "</td>";
		echo "<td>" . number_format($unidadesabs, 0, ',', '.') . "</td>";
		echo "<td>$" . number_format($valorabs, 0, ',', '.') . "</td>";
		echo "</tr>";
	}

	echo "<tr style='font-weight:bold;'>";
	echo "<td>TOTALES</td><td></td>";
	echo "<td>" . number_format($tot_teorico, 0, ',', '.') . "</td>";
	echo "<td>" . number_format($tot_captura, 0, ',', '.') . "</td>";
	echo "<td>" . number_format($tot_difcant, 0, ',', '.') . "</td>";
	echo "<td>$" . number_format($tot_teoval, 0, ',', '.') . "</td>";
	echo "<td>$" . number_format($tot_capval, 0, ',', '.') . "</td>";
	echo "<td>" . number_format($tot_difval, 0, ',', '.') . "</td>";
	echo "<td>" . number_format($tot_uniabs, 0, ',', '.') . "</td>";
	echo "<td>$" . number_format($tot_valabs, 0, ',', '.') . "</td>";
	echo "</tr>";

	echo "</tbody></table>";

	$mysqli->close();
?>
