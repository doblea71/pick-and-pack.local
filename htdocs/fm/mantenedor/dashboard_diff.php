<?php
	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

	$mysqli = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	$id_inventario = isset($_GET['id']) ? (int)$_GET['id'] : 0;
	
	$titnuminventario='';
	$titcliente='';
	$titnombrelocal='';
	$zonas_sql.= " SELECT i.id, i.codcliente, i.codlocal, c.nombre, l.nombrelocal FROM inventarios AS i ";
	$zonas_sql.= " LEFT JOIN clientes AS c ON i.codcliente = c.codcliente "; 
	$zonas_sql.= " LEFT JOIN locales AS l ON i.codcliente = l.codcliente and i.codlocal = l.codlocal ";   
	$zonas_sql.= " WHERE i.id=$id_inventario ";	
	$result_zonas = $mysqli->query($zonas_sql);
	if ( $result_zonas->num_rows > 0) {
		$row = $result_zonas->fetch_assoc();
		$titnuminventario=$row["id"];
		$titcliente=$row["nombre"];
		$titnombrelocal=$row["nombrelocal"];
		$codcliente=$row["codcliente"];
	}	

	$zonas_sql = " UPDATE captura AS c  ";
	$zonas_sql.= " LEFT JOIN maestros AS m ON trim(c.sku) = trim(m.sku) and c.idcliente=m.idcliente ";
	$zonas_sql.= " SET c.categoria = m.categoria  ";
	$zonas_sql.= " WHERE trim(c.sku)<>'' and trim(m.sku)<>'' and c.idinventario=$id_inventario and c.idcliente=$codcliente ";	
	$result_zonas = $mysqli->query($zonas_sql);

	$zonas_sql = " UPDATE captura AS c  ";
	$zonas_sql.= " LEFT JOIN teorico AS t ON trim(c.sku) = trim(t.sku) and c.idcliente=t.idcliente ";
	$zonas_sql.= " SET c.costo=t.costo, c.valor=c.cantidad*t.costo  ";
	$zonas_sql.= " WHERE c.idinventario=$id_inventario and c.idcliente=$codcliente ";
	$result_zonas = $mysqli->query($zonas_sql);

	$zonas_sql = " UPDATE teorico AS t  ";
	$zonas_sql.= " LEFT JOIN maestros AS m ON trim(t.sku)=trim(m.sku) and t.idcliente=m.idcliente ";
	$zonas_sql.= " SET t.categoria = m.categoria  ";
	$zonas_sql.= " WHERE t.idcliente=$codcliente ";
	$result_zonas = $mysqli->query($zonas_sql);
	
/****************
	
Explicación de la solución
Primera parte (captura):

Genera los datos agrupados por categoría desde la tabla captura, con teoricoc y teoricov como 0 (porque no son relevantes aquí).
Segunda parte (teorico):

Genera los datos agrupados por categoría desde la tabla teorico, con capturac y capturav como 0 (porque no son relevantes aquí).
Combina ambos resultados:

Usa UNION ALL para unir ambas partes.
Si una categoría está en ambas tablas, las sumas se consolidarán en la parte externa de la consulta.
Agrupa y ordena:

Agrupa por categoría para consolidar los datos.
Ordena por categoría en orden ascendente.
Ventaja
Este enfoque asegura que todas las categorías, tanto de captura como de teorico, se incluyan en los resultados, incluso si están en una tabla pero no en la otra.	
	
****************/	
	
	$zonas_sql = " 	 
		SELECT 
			c.categoria,
			c.sku AS cskau, 
			m.nombre, 
			c.zona, 
			SUM(CAST(c.cantidad AS DECIMAL)) AS capturac, 
			t.cant AS teoricoc, 
			SUM(CAST(c.valor AS DECIMAL)) AS capturav, 
			t.valor AS teoricov 
		FROM 
			captura AS c  
		LEFT JOIN 
			teorico AS t 
			ON TRIM(c.sku) = TRIM(t.sku) 
			AND t.sku <> '' 
			AND c.idcliente = t.idcliente
		LEFT JOIN 
			maestros AS m 
			ON TRIM(c.sku) = TRIM(m.sku) 
			AND c.idcliente = m.idcliente 
		WHERE 
			c.sku <> '' 
			AND c.idinventario = $id_inventario  
			AND c.idcliente = $codcliente
		GROUP BY 
			c.sku
		UNION ALL	
		SELECT 
			t.categoria,
			t.sku AS cskau,
			t.descripcion AS nombre,
			NULL AS zona,
			0 AS capturac,
			t.cant AS teoricoc,
			0 AS capturav,
			t.valor AS teoricov
		FROM 
			teorico AS t
		LEFT JOIN 
			captura AS c 
			ON TRIM(t.sku) = TRIM(c.sku) 
			AND c.idinventario = $id_inventario 
			AND c.idcliente = t.idcliente
		WHERE 
			t.sku <> '' 
			AND c.sku IS NULL
			AND t.idcliente = $codcliente
		ORDER BY capturac DESC;			
	";	
	$result_zonas = $mysqli->query($zonas_sql);

	if ($result_zonas->num_rows > 0) {

		$res_sql = " 	 
			DELETE FROM informedet
		";	
		$result_res = $mysqli->query($res_sql);

		// Preparar la consulta de inserción
		$insert_sql = $mysqli->prepare("
			INSERT INTO informedet (
				categoria, skau, nombre, zona, captura, teorico, difcant, capturav, teoricov, difvalor, unidadesabs, valorabs
			) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
		");
	
		// Vincular parámetros
		$insert_sql->bind_param("sssiiiiiiiii", $categoria, $skau, $nombre, $zona, $captura, $teorico, $difcant, $capturav, $teoricov, $difvalor, $unidadesabs, $valorabs);
	
		// Iterar sobre los resultados y realizar la inserción
		while ($row = $result_zonas->fetch_assoc()) {
			$categoria = $row['categoria'];
			$skau = $row['cskau'];
			$nombre = $row['nombre'];
			$zona = $row['zona'];
			$captura = $row['capturac'];
			$teorico = $row['teoricoc'];
			$difcant = $captura - $teorico;
			$capturav = $row['capturav'];
			$teoricov = $row['teoricov'];
			$difvalor = $capturav - $teoricov;
			$unidadesabs = abs($difcant);
			$valorabs = abs($difvalor);
	
			// Ejecutar la consulta de inserción
			$insert_sql->execute();
		}
	
		// Cerrar la consulta de inserción
		$insert_sql->close();
	} else {
		echo "No se encontraron resultados.";
	}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard de Avance de Inventario</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; color: #333; }
        h2 { text-align: center; color: #34495e; margin-bottom: 0; font-size: 24px; }
        
        .dashboard-container { 
            max-width: 1020; 
            margin: auto; 
            background: #ffffff; 
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); 
            padding: 20px; 
            border-radius: 8px;
        }

        .table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        .table th, .table td { padding: 12px 15px; text-align: center; border-bottom: 1px solid #ddd; }
        .table th { background-color: #4CAF50; color: white; }
        .table tr:nth-child(even) { background-color: #f2f2f2; }

        .totales { margin-top: 20px; text-align: center; font-size: 18px; }
        .totales p { margin: 5px 0; }
        .highlight { font-weight: bold; color: #2e86de; }

        .totales h3 { font-size: 16px; color: #333; margin-bottom: 10px; }
        .zonas-container { 
            border: 1px solid #ddd; 
            padding: 10px; 
            border-radius: 4px; 
            display: inline-block; 
            background-color: #f8f9fa; 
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
        <h2>RESUMEN DIFERENCIAS <?php echo "INV. ".$titnuminventario.": ".$titcliente.", local ".$titnombrelocal; ?></h2>

        <table class="table">
            <thead>
                <tr>
                    <th>CATEGORIA</th>
                    <th>TEORICO</th>
                    <th>CAPTURA</th>
                    <th>DIFERENCIA</th>
                    <th>TEORICO</th>
                    <th>CAPTURA</th>
                    <th>DIFERENCIA</th>
                    <th>UNIDADES (ABS)</th>
                    <th>VALOR (ABS)</th>
                </tr>
            </thead>
            <tbody>
				<?php
					$res_sql = " 	 
						SELECT 
							t.categoria,
							SUM(t.teorico) AS teo,
							SUM(t.captura) AS captura,
							SUM(t.difcant) AS difcant,
							SUM(t.teoricov) AS valor_teorico,
							SUM(t.capturav) AS valor_captura,
							SUM(t.difvalor) AS dif_valor,
							SUM(t.unidadesabs) AS unidadesabs,
							SUM(t.valorabs) AS valorabs
						FROM 
							informedet AS t
						WHERE 
							1=1
						GROUP BY 
							t.categoria
						UNION ALL
						SELECT 
							'Total' AS categoria,
							SUM(t.teorico) AS teo,
							SUM(t.captura) AS captura,
							SUM(t.difcant) AS difcant,
							SUM(t.teoricov) AS valor_teorico,
							SUM(t.capturav) AS valor_captura,
							SUM(t.difvalor) AS dif_valor,
							SUM(t.unidadesabs) AS unidadesabs,
							SUM(t.valorabs) AS valorabs
						FROM 
							informedet AS t
						ORDER BY 
							captura DESC
					";	
					$result_res = $mysqli->query($res_sql);

					$totals = [
						'teo' => 0,
						'captura' => 0,
						'valor_teorico' => 0,
						'difcant' => 0,
						'valor_captura' => 0,
						'dif_valor' => 0,
						'unidadesabs' => 0,
						'valorabs' => 0
					];

					while ($row = $result_res->fetch_assoc()) {

						if ($row['categoria'] === 'Total') {
							$totals['teo'] = $row['teo'];
							$totals['captura'] = $row['captura'];
							$totals['valor_teorico'] = $row['valor_teorico'];
							$totals['difcant'] = $row['difcant'];
							$totals['valor_captura'] = $row['valor_captura'];
							$totals['dif_valor'] = $row['dif_valor'];
							$totals['unidadesabs'] = $row['unidadesabs'];
							$totals['valorabs'] = $row['valorabs'];
						} else { ?>

							<tr>
								<td><?php echo $row['categoria']; ?></td>
								<td><?php echo number_format($row['teo'], 0, ',', '.'); ?></td>
								<td><?php echo number_format($row['captura'], 0, ',', '.'); ?></td>
										
								<?php if ( $row['difcant'] < 0 ) { ?>
									<td style="color: red; font-weight: bold;" ><?php echo number_format($row['difcant'], 0, ',', '.'); ?></td>
								<?php } else { ?>
									<td><?php echo number_format($row['difcant'], 0, ',', '.'); ?></td>
								<?php } ?>
										
								<td><?php echo '$' . number_format($row['valor_teorico'], 0, ',', '.'); ?></td>
								<td><?php echo '$' . number_format($row['valor_captura'], 0, ',', '.'); ?></td>
										
								<?php if ( $row['dif_valor'] < 0 ) { ?>
									<td style="color: red; font-weight: bold;" ><?php echo '$' . number_format($row['dif_valor'], 0, ',', '.'); ?></td>
								<?php } else { ?>
									<td><?php echo '$' . number_format($row['dif_valor'], 0, ',', '.'); ?></td>
								<?php } ?>
										
								<td><?php echo number_format($row['unidadesabs'], 0, ',', '.'); ?></td>
								<td><?php echo '$' . number_format($row['valorabs'], 0, ',', '.'); ?></td>
							</tr>

			  	<?php   }  
					}     ?>

			 	<tr>
					<td><?php echo 'TOTALES'; ?></td>
					<td><?php echo number_format($totals['teo'], 0, ',', '.'); ?></td>
					<td><?php echo number_format($totals['captura'], 0, ',', '.'); ?></td>
							
					<?php if ( $totals['difcant'] < 0 ) { ?>
						<td style="color: red; font-weight: bold;" ><?php echo number_format($totals['difcant'], 0, ',', '.'); ?></td>
					<?php } else { ?>
						<td><?php echo number_format($totals['difcant'], 0, ',', '.'); ?></td>
					<?php } ?>							

					<td><?php echo '$' . number_format($totals['valor_teorico'], 0, ',', '.'); ?></td>
					<td><?php echo '$' . number_format($totals['valor_captura'], 0, ',', '.'); ?></td>
							
					<?php if ( $totals['dif_valor'] < 0 ) { ?>
						<td style="color: red; font-weight: bold;" ><?php echo '$' .number_format($totals['dif_valor'], 0, ',', '.'); ?></td>
					<?php } else { ?>
						<td><?php echo '$' .number_format($totals['dif_valor'], 0, ',', '.'); ?></td>
					<?php } ?>							
					
					<td><?php echo number_format($totals['unidadesabs'], 0, ',', '.'); ?></td>
					<td><?php echo '$' . number_format($totals['valorabs'], 0, ',', '.'); ?></td>
				</tr>
				
            </tbody>
        </table>

        <!-- Botón para refrescar el dashboard -->
        <button class="refresh-button" onclick="location.reload();">Refrescar información</button>
    </div>
</body>
</html>
