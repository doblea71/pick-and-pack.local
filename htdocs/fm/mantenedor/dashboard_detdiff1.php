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
	}	

	$zonas_sql = " UPDATE captura AS c  ";
	$zonas_sql.= " LEFT JOIN maestros AS m ON trim(c.sku) = trim(m.sku)  ";
	$zonas_sql.= " SET c.categoria = m.categoria  ";
	$zonas_sql.= " WHERE trim(c.sku)<>'' and trim(m.sku)<>'' and c.idinventario=$id_inventario ";	
	$result_zonas = $mysqli->query($zonas_sql);

	$zonas_sql = " UPDATE captura AS c  ";
	$zonas_sql.= " LEFT JOIN teorico AS t ON trim(c.sku) = trim(t.sku)  ";
	$zonas_sql.= " SET c.costo=t.costo, c.valor=c.cantidad*t.costo  ";
	$zonas_sql.= " WHERE c.idinventario=$id_inventario ";
	$result_zonas = $mysqli->query($zonas_sql);

	$zonas_sql = " UPDATE teorico AS t  ";
	$zonas_sql.= " LEFT JOIN maestros AS m ON trim(t.sku)=trim(m.sku)  ";
	$zonas_sql.= " SET t.categoria = m.categoria  ";
	$zonas_sql.= " WHERE 1 ";
	$result_zonas = $mysqli->query($zonas_sql);
	
	$zonas_sql = " 	 
			SELECT 
				c.sku as cskau, 
				m.nombre, 
				c.zona, sum(c.cantidad) as capturac, 
				t.cant as teoricoc, 
				sum(c.valor) as capturav, 
				t.valor as teoricov   
			FROM 
				captura AS c  
			LEFT JOIN 
				teorico AS t 
				ON trim(c.sku)=trim(t.sku) and t.sku<>'' 
			LEFT JOIN 
				maestros AS m 
				ON trim(c.sku) = trim(m.sku)  
			WHERE 
				c.sku<>'' 
				and c.zona<>'' 
				and c.idinventario=$id_inventario   
			GROUP BY 
				c.sku, c.zona 
			ORDER BY 
				c.sku ASC 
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
		
		$sku = $diferencia['cskau'];
		$nombre = $diferencia['nombre'];
		$zona = $diferencia['zona'];
		$capturac = $diferencia['capturac'];
		$teoricoc = $diferencia['teoricoc'];
		$capturav = $diferencia['capturav'];
		$teoricov = $diferencia['teoricov'];
		
		$dashboard_data[] = [
			'SKU' => $sku,
			'DESCRIPCION' => $nombre,
			'ZONA' => $zona,
			'CAPTURAC' => $capturac,
			'TEORICOC' => $teoricoc,
			'CAPTURAV' => $capturav,
			'TEORICOV' => $teoricov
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
        <h2>DETALLE DIFERENCIAS <?php echo "INV. ".$titnuminventario.": ".$titcliente.", local ".$titnombrelocal; ?></h2>

        <table class="table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>NOMBRE</th>
                    <th>UNIDADES TEORICO</th>
                    <th>UNIDADES CAPTURA</th>
                    <th>DIF.UNI.</th>
                    <th>VALOR TEORICO</th>
                    <th>VALOR CAPTURA</th>
                    <th>DIF.VALOR</th>
                    <th>DIFERENCIA UNIDADES (ABS)</th>
                    <th>DIFERENCIA VALOR (ABS)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
				$primersku='opc';
				$primerdesc='';
				$sumaccaptura=0;
				$sumacteo=0;
				$sumacapturav=0;
				$sumateov=0;
				$sumadiferenciac=0;
				$sumadiferenciav=0;
				foreach ($dashboard_data as $data): 
				
					$SKU=$data['SKU']; 
					$DESCRIPCION=$data['DESCRIPCION']; 
					$ZONA=$data['ZONA']; 
					$CAPTURAC=$data['CAPTURAC']; 
					$TEORICOC=$data['TEORICOC']; 
					$CAPTURAV=$data['CAPTURAV']; 
					$TEORICOV=$data['TEORICOV']; 

					if ( $primersku<>$SKU ) { 
						if ( $primersku<>'opc' ) {  

							$sumadiferenciac = $sumaccaptura - $sumacteo;
							$sumadiferenciav = $sumacapturav - $sumateov;
							
							if ( $sumadiferenciac<0 ) { $sumadiferenciac=$sumadiferenciac*-1; }  
							if ( $sumadiferenciav<0 ) { $sumadiferenciav=$sumadiferenciav*-1; }  
						
							$results[] = [
								'SKU'          => $primersku,
								'DESCRIPCION'  => $primerdesc,
								'SUMACAPTURA'  => $sumaccaptura,
								'SUMATEO'      => $sumacteo,
								'SUMACAPTURAV' => $sumacapturav,
								'SUMATEOV'     => $sumateov,
								'DIFFERENCIAC' => $sumadiferenciac,
								'DIFFERENCIAV' => $sumadiferenciav,
							];						
						}
						$primersku=$SKU;
						$primerdesc=$DESCRIPCION;
						$sumaccaptura=0;
						$sumacteo=0;
						$sumacapturav=0;
						$sumateov=0;
						$sumadiferenciac=0;
						$sumadiferenciav=0;
					}
					$sumaccaptura=$sumaccaptura+$CAPTURAC;
					$sumacteo=$TEORICOC;
					$sumacapturav=$sumacapturav+$CAPTURAV;
					$sumateov=$TEORICOV;
					$sumadiferenciac=$sumaccaptura-$sumacteo;
					$sumadiferenciav=$sumacapturav-$sumateov;
					
/*
					$results[] = [
						'SKU'          => $data['SKU'],
						'DESCRIPCION'  => $data['DESCRIPCION'],
						'SUMACAPTURA'  => $data['CAPTURAC'],
						'SUMATEO'      => '',
						'SUMACAPTURAV' => '$',
						'SUMATEOV'     => '',
						'DIFFERENCIAC' => '',
						'DIFFERENCIAV' => '',
					];		
*/					
				endforeach; 
				
				// Al realizar la última agregación
				if ( $primersku <> 'opc') {  
					$sumadiferenciac = $sumaccaptura - $sumacteo;
					$sumadiferenciav = $sumacapturav - $sumateov;

					if ( $sumadiferenciac<0 ) { $sumadiferenciac=$sumadiferenciac*-1; }  
					if ( $sumadiferenciav<0 ) { $sumadiferenciav=$sumadiferenciav*-1; }  

					$results[] = [
						'SKU'          => $primersku,
						'DESCRIPCION'  => $primerdesc,
						'SUMACAPTURA'  => $sumaccaptura,
						'SUMATEO'      => $sumacteo,
						'SUMACAPTURAV' => $sumacapturav,
						'SUMATEOV'     => $sumateov,
						'DIFFERENCIAC' => $sumadiferenciac,
						'DIFFERENCIAV' => $sumadiferenciav,
					];
				} ?>

				<?php if (count($results) > 0):
				
//					usort($results, function ($a, $b) {
//					return $b['DIFFERENCIAV'] <=> $a['DIFFERENCIAV']; // Ordena de mayor a menor
//					});
					
					usort($results, function ($a, $b) {
						// Primero ordena por DIFFERENCIAV
						$diff = $b['DIFFERENCIAV'] <=> $a['DIFFERENCIAV'];
						
						// Si DIFFERENCIAV es igual, ordena por DIFFERENCIAC
						if ($diff === 0) {
							return $b['DIFFERENCIAC'] <=> $a['DIFFERENCIAC'];
						}

						return $diff;
					});
					
					
					?>
					<?php 
						$totuniteo=0;
						$totunicap=0;
						$totvalteo=0;
						$totvalcap=0;
						$totdifuni=0;
						$totdifval=0;
						$totdiff_unid=0;
						$totdiff_valor=0;

						foreach ($results as $result): 
						
							$diff_unid=$result['SUMACAPTURA']-$result['SUMATEO'];
							$diff_valor=$result['SUMACAPTURAV']-$result['SUMATEOV'];
						
							?>
							<tr>
								<td><?php echo $result['SKU']; ?></td>
								<td><?php echo $result['DESCRIPCION']; ?></td>
								<td><?php echo number_format($result['SUMATEO'], 0, ',', '.'); ?></td>
								<td><?php echo number_format($result['SUMACAPTURA'], 0, ',', '.'); ?></td>
								
								<?php if ( $diff_unid < 0 ) { ?>
									<td style="color: red; font-weight: bold;" ><?php echo number_format($diff_unid, 0, ',', '.'); ?></td>
								<?php } else { ?>
									<td><?php echo number_format($diff_unid, 0, ',', '.'); ?></td>
								<?php } ?>
								
								<td><?php echo '$' . number_format($result['SUMATEOV'], 0, ',', '.'); ?></td>
								<td><?php echo '$' . number_format($result['SUMACAPTURAV'], 0, ',', '.'); ?></td>
								
								<?php if ( $diff_valor < 0 ) { ?>
									<td style="color: red; font-weight: bold;" ><?php echo '$' . number_format($diff_valor, 0, ',', '.'); ?></td>
								<?php } else { ?>
									<td><?php echo '$' . number_format($diff_valor, 0, ',', '.'); ?></td>
								<?php } ?>
								
								<td><?php echo number_format($result['DIFFERENCIAC'], 0, ',', '.'); ?></td>
								<td><?php echo '$' . number_format($result['DIFFERENCIAV'], 0, ',', '.'); ?></td>
							</tr>
							<?php 
							$totuniteo=$totuniteo+$result['SUMATEO'];
							$totunicap=$totunicap+$result['SUMACAPTURA'];
							$totvalteo=$totvalteo+$result['SUMATEOV'];
							$totvalcap=$totvalcap+$result['SUMACAPTURAV'];
							$totdifuni=$totdifuni+$result['DIFFERENCIAC'];
							$totdifval=$totdifval+$result['DIFFERENCIAV'];
							
							$totdiff_unid=$totdiff_unid+$diff_unid;
							$totdiff_valor=$totdiff_valor+$diff_valor;
						
						endforeach; ?>
					
						<tr>
							<td><?php echo 'TOTALES'; ?></td>
							<td><?php echo ''; ?></td>
							<td><?php echo number_format($totuniteo, 0, ',', '.'); ?></td>
							<td><?php echo number_format($totunicap, 0, ',', '.'); ?></td>
							
							<?php if ( $totdiff_unid < 0 ) { ?>
								<td style="color: red; font-weight: bold;" ><?php echo number_format($totdiff_unid, 0, ',', '.'); ?></td>
							<?php } else { ?>
								<td><?php echo number_format($totdiff_unid, 0, ',', '.'); ?></td>
							<?php } ?>							

							<td><?php echo '$' . number_format($totvalteo, 0, ',', '.'); ?></td>
							<td><?php echo '$' . number_format($totvalcap, 0, ',', '.'); ?></td>
							
							<?php if ( $totdiff_valor < 0 ) { ?>
								<td style="color: red; font-weight: bold;" ><?php echo '$' .number_format($totdiff_valor, 0, ',', '.'); ?></td>
							<?php } else { ?>
								<td><?php echo '$' .number_format($totdiff_valor, 0, ',', '.'); ?></td>
							<?php } ?>							
							
							<td><?php echo number_format($totdifuni, 0, ',', '.'); ?></td>
							<td><?php echo '$' . number_format($totdifval, 0, ',', '.'); ?></td>
						</tr>
					
				<?php else: ?>
					<tr>
						<td colspan="9">No hay resultados para mostrar en la tabla.</td>
					</tr>
				<?php endif; ?>
				
            </tbody>
        </table>

        <!-- Botón para refrescar el dashboard -->
        <button class="refresh-button" onclick="location.reload();">Refrescar información</button>
    </div>
</body>
</html>
