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
	$zonas_sql.= " SELECT i.id, i.codcliente as codclientei, i.codlocal, c.nombre, l.nombrelocal FROM inventarios AS i ";
	$zonas_sql.= " LEFT JOIN clientes AS c ON i.codcliente = c.codcliente "; 
	$zonas_sql.= " LEFT JOIN locales AS l ON i.codcliente = l.codcliente and i.codlocal = l.codlocal ";   
	$zonas_sql.= " WHERE i.id=$id_inventario ";	
	$result_zonas = $mysqli->query($zonas_sql);
	if ( $result_zonas->num_rows > 0) {
		$row = $result_zonas->fetch_assoc();
		$titnuminventario=$row["id"];
		$titcliente=$row["nombre"];
		$titnombrelocal=$row["nombrelocal"];
		$codclientei=$row["codclientei"];
	}	

	// ACTUALIZA LA CATEGORIA EN CAPTURA
	$zonas_sql = " UPDATE captura AS c  ";
	$zonas_sql.= " LEFT JOIN maestros AS m ON trim(c.sku) = trim(m.sku)  ";
	$zonas_sql.= " SET c.categoria = m.categoria  ";
	$zonas_sql.= " WHERE trim(c.sku)<>'' and trim(m.sku)<>'' and c.idinventario=$id_inventario ";	
	$result_zonas = $mysqli->query($zonas_sql);

	// ACTUALIZA LOS VALORES EN CAPTURA
	$zonas_sql = " UPDATE captura AS c  ";
	$zonas_sql.= " LEFT JOIN teorico AS t ON trim(c.sku) = trim(t.sku)  ";
	$zonas_sql.= " SET c.costo=t.costo, c.valor=c.cantidad*t.costo  ";
	$zonas_sql.= " WHERE c.idinventario=$id_inventario ";
	$result_zonas = $mysqli->query($zonas_sql);

	// ACTUALIZA LA CATEGORIA EN TEORICO
	$zonas_sql = " UPDATE teorico AS t  ";
	$zonas_sql.= " LEFT JOIN maestros AS m ON trim(t.sku)=trim(m.sku)  ";
	$zonas_sql.= " SET t.categoria = m.categoria  ";
	$zonas_sql.= " WHERE 1 ";
	$result_zonas = $mysqli->query($zonas_sql);

	// ACTUALIZA LOS VALORES EN CAPTURA
	$zonas_sql = " SELECT c.categoria as Categoria, sum(t.cant) as Teoricoc, sum(c.cantidad) as Capturac, ";  
	$zonas_sql.= "        sum(t.valor) as Teoricov, sum(c.valor) as Capturav  ";
	$zonas_sql.= " FROM captura AS c  ";
	$zonas_sql.= " LEFT JOIN teorico AS t  "; 
	$zonas_sql.= " ON trim(c.sku) = trim(t.sku)  "; 
//	$zonas_sql.= " WHERE c.categoria<>'' and t.categoria<>'' and c.idinventario=$id_inventario ";  
	$zonas_sql.= " WHERE c.idinventario=$id_inventario ";  
	$zonas_sql.= " GROUP BY c.categoria ";
	$zonas_sql.= " ORDER BY c.categoria ASC ";
	
	$zonas_sql = " 	
			SELECT 	t.categoria AS Categoria,  
					SUM(t.cant) AS Teoricoc,  
					SUM(c.CapturaCantidad) AS Capturac,  
					SUM(t.valor) AS Teoricov,  
					SUM(c.valor) AS Capturav  
			FROM 
					teorico AS t  
			LEFT JOIN (  
					SELECT 
						sku, 
						SUM(cantidad) AS CapturaCantidad, 
						SUM(valor) AS valor  
					FROM 
						captura as c 
					WHERE 
						c.idinventario = $id_inventario 
						and c.idcliente = $codclientei 
						and c.categoria<>'' 
					GROUP BY 
						sku 
			) AS c 
			ON TRIM(c.sku) = TRIM(t.sku) 
			WHERE 
					t.idcliente = $codclientei 
					and t.categoria<>'' 
			GROUP BY 
					t.categoria 
			ORDER BY 
					t.categoria ASC 
	";		
	$result_zonas = $mysqli->query($zonas_sql);

	$diferencias = [];
	if ($result_zonas->num_rows > 0) {
		while ($row = $result_zonas->fetch_assoc()) {
			$zonas[] = $row;
		}
	}

	$dashboard_data = [];
	foreach ($zonas as $diferencia) {
		
		$Categoria = $diferencia['Categoria'];
		$Teoricoc = $diferencia['Teoricoc'];
		$Capturac = $diferencia['Capturac'];
		$Teoricov = $diferencia['Teoricov'];
		$Capturav = $diferencia['Capturav'];
		
		$dashboard_data[] = [
			'Categoria' => $Categoria,
			'Teoricoc' => $Teoricoc,
			'Capturac' => $Capturac,
			'Teoricov' => $Teoricov,
			'Capturav' => $Capturav
		];
	}

	$mysqli->close();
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
        <h2>DIFERENCIAS <?php echo "INV. ".$titnuminventario.": ".$titcliente.", local ".$titnombrelocal; ?></h2>

        <table class="table">
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Teorico</th>
                    <th>Captura</th>
                    <th>Diferencia</th>
                    <th>Teorico</th>
                    <th>Captura</th>
                    <th>Diferencia</th>
                    <th>Unidades</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
				<?php 	$steorico=0;
						$scaptura=0;
						$sdiferencia=0;
						$steov=0;
						$scaptv=0;
						$sdiferenciav=0;
				?>
                <?php foreach ($dashboard_data as $data): ?>
                    <tr>
						<?php 	$teorico=$data['Teoricoc'];
								$captura=$data['Capturac'];
								$diferencia=$captura-$teorico;
								$teov=$data['Teoricov'];
								$captv=$data['Capturav'];
								$diferenciav=$captv-$teov;
						?>
                        <td><?php echo htmlspecialchars($data['Categoria']); ?></td>
                        <td><?php echo number_format($data['Teoricoc'], 0, ',', '.'); ?></td>
                        <td><?php echo number_format($data['Capturac'], 0, ',', '.'); ?></td>
						
						<?php if ( $diferencia < 0 ) { ?>
							<td style="color: red; font-weight: bold;" ><?php echo number_format($diferencia, 0, ',', '.'); ?></td>
						<?php } else { ?>
							<td><?php echo number_format($diferencia, 0, ',', '.'); ?></td>
						<?php } ?>
						
                        <td><?php echo '$'.number_format($data['Teoricov'], 0, ',', '.'); ?></td>
                        <td><?php echo '$'.number_format($data['Capturav'], 0, ',', '.'); ?></td>
						
						<?php if ( $diferenciav < 0 ) { ?>
							<td style="color: red; font-weight: bold;" ><?php echo '$'.number_format($diferenciav, 0, ',', '.'); ?></td>
						<?php } else { ?>
							<td><?php echo '$'.number_format($diferenciav, 0, ',', '.'); ?></td>
						<?php } ?>

						<?php if ( $diferencia < 0 ) { ?>
							<td><?php echo number_format($diferencia*-1, 0, ',', '.'); ?></td>
							<?php } else { ?>
							<td><?php echo number_format($diferencia, 0, ',', '.'); ?></td>
						<?php } ?>

						<?php if ( $diferenciav < 0 ) { ?>
							<td><?php echo '$'.number_format($diferenciav*-1, 0, ',', '.'); ?></td>
						<?php } else { ?>
							<td><?php echo '$'.number_format($diferenciav, 0, ',', '.'); ?></td>
						<?php } ?>
						
						<?php 	$steorico=$steorico+$data['Teoricoc'];
								$scaptura=$scaptura+$data['Capturac'];
								
								if ( $diferencia < 0 ) { $sdiferencia=$sdiferencia+($diferencia*-1); }
								else {    				 $sdiferencia=$sdiferencia+ $diferencia;	 }

								$steov=$steov+$data['Teoricov'];
								$scaptv=$scaptv+$data['Capturav'];
								
								if ( $diferenciav < 0 ) { $sdiferenciav=$sdiferenciav+($diferenciav*-1); }
								else {    				  $sdiferenciav=$sdiferenciav+ $diferenciav;	 }
						?>
                    </tr>
                <?php endforeach; ?>
                    <tr>
                        <td><?php echo "TOTALES" ?></td>
                        <td><?php echo number_format($steorico, 0, ',', '.'); ?></td>
                        <td><?php echo number_format($scaptura, 0, ',', '.'); ?></td>
						
						<?php if ( $sdiferencia < 0 ) { ?>
							<td style="color: red; font-weight: bold;" ><?php echo number_format($sdiferencia, 0, ',', '.'); ?></td>
						<?php } else { ?>
							<td><?php echo number_format($sdiferencia, 0, ',', '.'); ?></td>
						<?php } ?>
						
                        <td><?php echo '$'.number_format($steov, 0, ',', '.'); ?></td>
                        <td><?php echo '$'.number_format($scaptv, 0, ',', '.'); ?></td>
						
						<?php if ( $sdiferenciav < 0 ) { ?>
							<td style="color: red; font-weight: bold;" ><?php echo '$'.number_format($sdiferenciav, 0, ',', '.'); ?></td>
						<?php } else { ?>
							<td><?php echo '$'.number_format($sdiferenciav, 0, ',', '.'); ?></td>
						<?php } ?>
						
						<td><?php echo number_format($sdiferencia, 0, ',', '.'); ?></td>
						<td><?php echo '$'.number_format($sdiferenciav, 0, ',', '.'); ?></td>

					</tr>
            </tbody>
        </table>

        <!-- Botón para refrescar el dashboard -->
        <button class="refresh-button" onclick="location.reload();">Refrescar información</button>
    </div>
</body>
</html>
