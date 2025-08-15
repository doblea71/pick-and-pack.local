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

	// Consulta para obtener los datos de las zonas
	$zonas_sql = "SELECT nombrezona, zinicio, zfin FROM nombrezonas WHERE idinventario = $id_inventario order by zinicio asc ";
	$result_zonas = $mysqli->query($zonas_sql);

	$zonas = [];
	if ($result_zonas->num_rows > 0) {
		while ($row = $result_zonas->fetch_assoc()) {
			$zonas[] = $row;
		}
	}

	// Procesar datos de captura para cada zona
	$zprimer=1;
	$zfinal=0;
	$lista_zonas = [];
	$lista_captura = [];
	$lista_abiertas = [];
	$dashboard_data = [];
	$total_zonas = $total_con_captura = $total_faltante = 0;
	foreach ($zonas as $zona) {
		
		$nombrezona = $zona['nombrezona'];
		$zinicio = $zona['zinicio'];
		$zfin = $zona['zfin'];
		$total_zona = $zfin - $zinicio + 1;

		for ($i = $zinicio; $i <= $zfin; $i++) {
			$lista_zonas[] = $i;
		}
		
		$captura_sql = " SELECT zona, COUNT(zona) as capturados FROM captura 
						WHERE idinventario = $id_inventario GROUP By zona ";
		$result_captura = $mysqli->query($captura_sql);
		
		$capturados=0;
		while ( $fila = $result_captura->fetch_assoc() ) {
			if ( $fila['zona']>=$zinicio and $fila['zona']<=$zfin ) {
				$capturados=$capturados+1;
			}	
			$lista_captura[] = $fila['zona'];
		}	
		
		$faltante = $total_zona - $capturados;
		$avance = ($capturados / $total_zona) * 100;
			
		$dashboard_data[] = [
			'nombrezona' => $nombrezona,
			'zinicio' => $zinicio,
			'zfin' => $zfin,
			'total' => $total_zona,
			'capturados' => $capturados,
			'faltante' => $faltante,
			'avance' => round($avance, 2)
		];

		$total_zonas += $total_zona;
		$total_con_captura += $capturados;
		$total_faltante += $faltante;
	}

	$no_en_lista_contenida = array_diff($lista_zonas, $lista_captura);
	
	
	$sql = "
		SELECT * 
		FROM zonas 
		WHERE idinventario=$id_inventario AND estado=1  
	";
	$rs_tabla_user=$mysqli->query($sql);
	if ( $rs_tabla_user->num_rows > 0 ) {
		while ( $fila = $rs_tabla_user->fetch_assoc() ) {
			if ( $fila['estado']==1 ) {
				$lista_abiertas[] = $fila['idzona'];
			}	
		}	
	}
	
	$total_avance = ($total_con_captura / $total_zonas) * 100;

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
            max-width: 800px; 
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
        <h2>Inventario <?php echo $titnuminventario.": ".$titcliente.", local ".$titnombrelocal; ?></h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Zona</th>
                    <th>Desde</th>
                    <th>Hasta</th>
                    <th>Total</th>
                    <th>Con Captura</th>
                    <th>Faltante</th>
                    <th>Avance (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dashboard_data as $data): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($data['nombrezona']); ?></td>
                        <td><?php echo $data['zinicio']; ?></td>
                        <td><?php echo $data['zfin']; ?></td>
                        <td><?php echo $data['total']; ?></td>
                        <td><?php echo $data['capturados']; ?></td>
                        <td><?php echo $data['faltante']; ?></td>
                        <td><span class="highlight"><?php echo $data['avance']; ?>%</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totales">
            <p>Total Zonas: <span class="highlight"><?php echo $total_zonas; ?></span> | Total Con Captura: <span class="highlight"><?php echo $total_con_captura; ?></span> | Faltante: <span class="highlight"><?php echo $total_faltante; ?></span></p>
            <p>Avance Total: <span class="highlight"><?php echo round($total_avance, 2); ?>%</span></p>
        </div>

        <div class="totales">
            <h3>Zonas Pendientes de Captura</h3>
            <div class="zonas-container">
                <?php
                    $lista_numeros = implode(", ", $no_en_lista_contenida);
                    echo $lista_numeros; 
                ?>
            </div>
            <h3>Zonas Pendientes de Cierre</h3>
            <div class="zonas-container">
                <?php
                    $lista_zonasa= implode(', ', $lista_abiertas );
                    echo $lista_zonasa; 
                ?>
            </div>
        </div>

        <!-- Botón para refrescar el dashboard -->
        <button class="refresh-button" onclick="location.reload();">Refrescar Avance</button>
    </div>
</body>
</html>
