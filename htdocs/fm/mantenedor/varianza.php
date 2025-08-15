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
		//echo "No se encontraron resultados.";
	}


    // Obtener categorías para el filtro
    $categoriasResult = $mysqli->query("SELECT DISTINCT i.categoria FROM informedet i ORDER BY i.categoria");
    $categorias = [];
    while ($row = $categoriasResult->fetch_assoc()) {
        $categorias[] = $row['categoria'];
    }

    // Determinar categoría seleccionada
    $categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';

    // Consulta para obtener los datos con JOIN
    $query = "
        SELECT i.categoria, i.skau, i.nombre, i.zona, i.captura, i.teorico, i.difcant, i.capturav, i.teoricov, i.difvalor, m.EAN as codigobarra
        FROM informedet i
        LEFT JOIN maestros m ON i.skau=m.sku and m.idcliente=$codcliente 
    ";
    if ($categoriaSeleccionada !== '') {
        $query .= " WHERE i.categoria = '" . $mysqli->real_escape_string($categoriaSeleccionada) . "'";
    }
    $query .= " ORDER BY i.categoria, i.skau";
    $result = $mysqli->query($query);

    // Agrupar filas por categoría
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[$row['categoria']][] = $row;
    }

 ?>
    <html>
        <head>
            <title>Reporte de diferencias por Categoria</title>
            <style>
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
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
            <BR>
            <h2 style='text-align: center;' >DIFERENCIAS POR CATEGORIAS <?php echo "INV. ".$titnuminventario.": ".$titcliente.", local ".$titnombrelocal; ?></h2>

            <form method='get' style='margin-bottom: 20px; text-align: center;'>
                <label for='categoria'>Seleccione una categoría:</label>
                <select name='categoria' id='categoria'>
                    <option value=''>Todas</option>
                    <?php foreach ($categorias as $categoria) {
                            $selected = $categoria === $categoriaSeleccionada ? "selected" : "";
                            echo "<option value='" . htmlspecialchars($categoria) . "' $selected>" . htmlspecialchars($categoria) . "</option>";
                    } ?>
                </select>
                <button type='submit'>Filtrar</button>
            </form>

            <table>
                <tr>
                    <th>Categoria</th>
                    <th>Sku</th>
                    <th>Barcode</th>
                    <th>Description</th>
                    <th>Zona</th>
                    <th>Cant.</th>
                    <th>Stock</th>
                    <th>Dif.</th>
                    <th>Dif.Val.</th>
                </tr>
                <?php foreach ($data as $categoria => $rows) {
                    $rowspan = count($rows);
                    $firstRow = true;
                    foreach ($rows as $row) {
                        echo "            <tr>";
                        if ($firstRow) {
                            echo "<td rowspan='" . $rowspan . "'>" . htmlspecialchars($categoria) . "</td>";
                            $firstRow = false;
                        }
                        echo "<td>" . htmlspecialchars($row['skau']) . "</td>
                            <td>" . htmlspecialchars($row['codigobarra']) . "</td>
                            <td>" . htmlspecialchars($row['nombre']) . "</td>
                            <td>" . htmlspecialchars($row['zona']) . "</td>
                            <td>" . htmlspecialchars($row['captura']) . "</td>
                            <td>" . htmlspecialchars($row['teorico']) . "</td>
                            <td>" . htmlspecialchars($row['difcant']) . "</td>
                            <td>" . htmlspecialchars($row['difvalor']) . "</td>
                        </tr>";
                    }
                } ?>
           </table>
        </body>
    </html>
