<?php
	
	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );	

	// Conexión a la base de datos
	$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );
	
	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	// Obtener el ID de inventario (puedes pasar este dato por GET o POST)
	$id_inventario = $_GET['id'] ?? 1;

	// Consultar datos del supervisor
	$sql_supervisor = "
		SELECT * FROM users
		WHERE tipouser = 'Supervisor'
	";
	$result_supervisor = $mysqli->query($sql_supervisor);
	$supervisor = $result_supervisor->fetch_assoc();


	// Consultar datos de Auditores
	$sql_auditores = "
		SELECT COUNT(*) AS numauditor
		FROM auditores a
		JOIN users u ON a.idusuario = u.id
		WHERE a.idinventario = $id_inventario;		
	";
	$result_auditores = $mysqli->query($sql_auditores);
	$auditores = $result_auditores->fetch_assoc();
	

	// Consultar datos del inventario
	$sql_inventario = "
		SELECT i.*, c.nombre AS nombre_cliente, l.nombrelocal, l.id AS tienda_id, l.codlocal, l.direccion,
			   u.nombrezona AS nombre_supervisor, i.codcliente
		FROM inventarios i
		JOIN clientes c ON i.codcliente = c.codcliente
		JOIN locales l ON i.codlocal = l.codlocal and i.codcliente = l.codcliente  
		JOIN nombrezonas u ON u.idinventario = i.id
		WHERE i.id = $id_inventario
	";
	$result_inventario = $mysqli->query($sql_inventario);
	$inventario = $result_inventario->fetch_assoc();
	$codigolocal=$inventario['codlocal'];
	$codigocliente=$inventario['codcliente'];


	// Consultar datos de captura
	$sql_captura = "
		SELECT 
			nz.nombrezona AS Zona, SUM(c.cantidad) AS TotalCantidad, sum(valor) as totvalcapt
		FROM nombrezonas nz
		JOIN captura c ON nz.zinicio <= c.zona AND nz.zfin >= c.zona
		WHERE nz.idinventario = $id_inventario AND c.idinventario = $id_inventario
		GROUP BY nz.nombrezona;
	";
	$result_captura = $mysqli->query($sql_captura);

	
	// Consultar datos de teorico
	$sql_teorico = "
		SELECT sku, SUM(Cant) AS TCantidad, SUM(Valor) AS Tvalor 
		FROM teorico
		WHERE idcliente=$codigocliente  AND Almacen=$codigolocal 
	";
	
//	echo $sql_teorico."<BR>";
	
	$result_teorico = $mysqli->query($sql_teorico);
	$teorico = $result_teorico->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
	<head>
	<meta charset="UTF-8">
	<title>Reporte de Inventario</title>
		<style>
			body {
				font-family: Arial, sans-serif;
				margin: 20px;
			}
			table {
				width: 100%;
				border-collapse: collapse;
			}
			th, td {
				padding: 10px;
				text-align: left;
				border-bottom: 1px solid #ddd;
			}
			th {
				background-color: #f2f2f2;
			}
			.right {
				text-align: right;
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
		<h2 style="text-align: center;" >Reporte de CIERRE</h2>
		<table>
			<tr><th>Items</th><th>Valores</th></tr>
			<tr><td>Nombre Supervisor</td><td><?= $supervisor['nombre'] ?></td></tr>
			<tr><td>Nombre Cliente</td><td><?= $inventario['nombre_cliente'] ?></td></tr>
			<tr><td>Tienda</td><td><?= $inventario['codlocal'] ?> - <?= $inventario['nombrelocal'] ?></td></tr>
			<tr><td>Fecha</td><td><?= $inventario['fecha'] ?></td></tr>
			<tr><td>Hora Inicio</td><td><?= date("H:i",strtotime($inventario['horai'])) ?></td></tr>
			<tr><td>Hora Termino</td><td><?= date("H:i",strtotime($inventario['horaf'])) ?></td></tr>
			<tr><td>Total Auditores</td><td><?= $auditores['numauditor'] ?></td></tr>
			<tr><th colspan="2">UNIDADES</th></tr>
			
			<?php	
				$sumatotal=0;
				if ( $result_captura->num_rows > 0 ) {
					while ($captura = $result_captura->fetch_assoc()) { ?>
						<tr>
							<td><?php echo "Und. ".$captura['Zona']; ?></td>
							<td class="right"><?= number_format($captura['TotalCantidad']) ?></td>
						</tr>
						<?php $sumatotal=$sumatotal+$captura['TotalCantidad'];
					}
				}			
				
				// Calcular diferencias y porcentajes
				$und_diferencia = $sumatotal - $teorico['TCantidad'];
				$porc_dif_und = round(($und_diferencia / $teorico['TCantidad']) * 100, 1);
				
				$val_diferencia = $captura['totvalcapt'] - $teorico['Tvalor'];
				$porc_dif_val = round(($val_diferencia / $teorico['Tvalor']) * 100, 1);
				
			?>
			<tr><td>Und. Total</td><td class="right"><?= number_format($sumatotal) ?></td></tr>
			<tr><td>Und. Teorico</td><td class="right"><?= number_format($teorico['TCantidad']) ?></td></tr>
			<tr><td>Und. Diferencia</td><td class="right"><?= number_format($und_diferencia) ?></td></tr>
			<tr><td>% Dif. Und</td><td class="right"><?= $porc_dif_und ?>%</td></tr>

			<tr><th colspan="2">MONTOS $</th></tr>
			
			<?php
			
				// Consultar datos de captura en valores
				$sql_captura = "
					SELECT 
						nz.nombrezona AS Zona, SUM(c.cantidad) AS TotalCantidad, sum(valor) as totvalcapt
					FROM nombrezonas nz
					JOIN captura c ON nz.zinicio <= c.zona AND nz.zfin >= c.zona
					WHERE nz.idinventario = $id_inventario AND c.idinventario = $id_inventario
					GROUP BY nz.nombrezona;
				";
				$result_captura = $mysqli->query($sql_captura);		
				
				$sumatotal=0;
				if ( $result_captura->num_rows > 0 ) {
					while ($captura = $result_captura->fetch_assoc()) { ?>
						<tr>
							<td><?php echo "Val. ".$captura['Zona']; ?></td>
							<td class="right"><?= "$ ".number_format($captura['totvalcapt']) ?></td>
						</tr>
						<?php $sumatotal=$sumatotal+$captura['totvalcapt'];
					}
				}			
				
				// Calcular diferencias y porcentajes
				$val_diferencia = $sumatotal - $teorico['Tvalor'];
				$porc_dif_val = round(($val_diferencia / $teorico['Tvalor']) * 100, 1);
			?>
			<tr><td>Val.$ Total</td><td class="right"><?= "$ ".number_format($sumatotal) ?></td></tr>
			<tr><td>Val. $ teorico</td><td class="right"><?= "$ ".number_format($teorico['Tvalor']) ?></td></tr>
			
			<tr><td>Val. $ Diferencia</td><td class="right"><?= "$ ".number_format($val_diferencia) ?></td></tr>
			<tr><td>% Dif. Valor$</td><td class="right"><?= $porc_dif_val ?>%</td></tr>
		</table>
	</body>
</html>

<?php
	$mysqli->close();
?>
