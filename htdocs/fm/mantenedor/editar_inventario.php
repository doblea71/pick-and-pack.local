<?php

	header('Content-type: text/html; charset=utf-8');
	include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

	$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	$id = isset($_GET['id']) ? $_GET['id'] : null;
	$inventario = null;

	// Obtener lista de clientes para el select
	$clientes_sql = "SELECT codcliente, nombre FROM clientes WHERE borrado = '0'";
	$result_clientes = $mysqli->query($clientes_sql);
	$clientes = [];
	if ($result_clientes->num_rows > 0) {
		while ($row = $result_clientes->fetch_assoc()) {
			$clientes[] = $row;
		}
	}

	if ($id) {
		// Consultar los datos del inventario para editar
		$sql = "SELECT * FROM inventarios WHERE id = ?";
		$stmt = $mysqli->prepare($sql);
		$stmt->bind_param('i', $id);
		$stmt->execute();
		$result = $stmt->get_result();
		$inventario = $result->fetch_assoc();

		// Obtener los locales correspondientes al cliente seleccionado para la edición
		$locales_sql = "SELECT codlocal, nombrelocal FROM locales WHERE codcliente = ?";
		$stmt_locales = $mysqli->prepare($locales_sql);
		$stmt_locales->bind_param('i', $inventario['codcliente']);
		$stmt_locales->execute();
		$result_locales = $stmt_locales->get_result();
		$locales = [];
		while ($row = $result_locales->fetch_assoc()) {
			$locales[] = $row;
		}
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codcliente'])) {
		$codcliente = $_POST['codcliente'];
		$codlocal = $_POST['codlocal'];
		$estado = $_POST['estado'];
		$fecha = $_POST['fecha'];
		$zonasleidas = $_POST['zonasleidas'];
		$zinicio = $_POST['zinicio'];
		$zfin = $_POST['zfin'];
		$hfin = $_POST['hfin'];
		$hinicio = $_POST['hinicio'];
		$totzona = $zfin-$zinicio+1;
	//    $nombrezona = $_POST['nombrezona'];  // Nuevo campo

		if ($id) {
			// Actualizar inventario existente
			$sql = "UPDATE inventarios SET codcliente = ?, codlocal = ?, estado = ?, fecha = ?, totalzonas = ?, zonasleidas = ?, zinicio = ?, zfin = ? , horai = ? , horaf = ? WHERE id = ?";
			$stmt = $mysqli->prepare($sql);
			$stmt->bind_param('iissiiisiss', $codcliente, $codlocal, $estado, $fecha, $totzona, $zonasleidas, $zinicio, $zfin, $id, $hinicio, $hfin);
		} else {
			// Insertar nuevo inventario
			$sql = "INSERT INTO inventarios (codcliente, codlocal, estado, fecha, totalzonas, zonasleidas, zinicio, zfin, horai, horaf ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";
			$stmt = $mysqli->prepare($sql);
			$stmt->bind_param('iissiiiiss', $codcliente, $codlocal, $estado, $fecha, $totzona, $zonasleidas, $zinicio, $zfin, $hinicio, $hfin );
		}

		if ($stmt->execute()) {
			// Cerrar la ventana después de crear o actualizar
			echo "<script>window.close();</script>";
			exit;
		} else {
			echo "Error: " . $stmt->error;
		}
	}

	if (!isset($zonasleidas)) {
		$zonasleidas = 0;
	}

	// Obtener la fecha actual para pre-cargar el campo de fecha
	$fecha_actual = date('Y-m-d');

	// Si se recibe un cliente vía AJAX, devolver los locales en formato JSON
	if (isset($_GET['codcliente']) && !empty($_GET['codcliente'])) {
		$codcliente = $_GET['codcliente'];
		$locales_sql = "SELECT codlocal, nombrelocal FROM locales WHERE codcliente = ?";
		$stmt_locales = $mysqli->prepare($locales_sql);
		$stmt_locales->bind_param('i', $codcliente);
		$stmt_locales->execute();
		$result_locales = $stmt_locales->get_result();
		$locales = [];
		while ($row = $result_locales->fetch_assoc()) {
			$locales[] = $row;
		}
		echo json_encode($locales);
		exit;
	}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Editar Inventario' : 'Nuevo Inventario'; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            margin: 20px;
        }
        .form-container input, .form-container select {
            display: block;
            margin-bottom: 10px;
            padding: 5px;
            width: 100%;
        }
        .form-container button {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .cancel-button {
            background-color: #ff3333;
        }
    </style>
    <script>
        // Función para obtener locales mediante AJAX
        function cargarLocales(codcliente) {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', '?codcliente=' + codcliente, true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    const locales = JSON.parse(xhr.responseText);
                    const codlocalSelect = document.getElementById('codlocal');
                    codlocalSelect.innerHTML = '<option value="">- Seleccione Local -</option>';
                    locales.forEach(function (local) {
                        const option = document.createElement('option');
                        option.value = local.codlocal;
                        option.textContent = local.codlocal + ' - ' + local.nombrelocal;
                        codlocalSelect.appendChild(option);
                    });
                }
            };
            xhr.send();
        }

        function closeWindow() {
            window.close(); 
        }
		
		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
		};

	</script>
</head>
<body>
    <div class="form-container">
        <h2><?php echo $id ? 'Editar Inventario' : 'Nuevo Inventario'; ?></h2>

        <form action="" method="POST">
            <label for="codcliente">Código Cliente:</label>
            <?php if ($id): ?>
                <select id="codcliente" name="codcliente" disabled>
                    <option value="<?php echo $inventario['codcliente']; ?>">
                        <?php echo $inventario['codcliente'] . ' - ' . $clientes[array_search($inventario['codcliente'], array_column($clientes, 'codcliente'))]['nombre']; ?>
                    </option>
                </select>
                <input type="hidden" name="codcliente" value="<?php echo $inventario['codcliente']; ?>">
            <?php else: ?>
                <select id="codcliente" name="codcliente" onchange="cargarLocales(this.value)" required>
                    <option value="">- Seleccione Cliente -</option>
                    <?php foreach ($clientes as $cliente): ?>
                        <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($inventario && $inventario['codcliente'] == $cliente['codcliente']) ? 'selected' : ''; ?>>
                            <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <label for="codlocal">Código Local:</label>
            <?php if ($id): ?>
                <select id="codlocal" name="codlocal" disabled>
                    <option value="<?php echo $inventario['codlocal']; ?>">
                        <?php echo $inventario['codlocal'] . ' - ' . $locales[array_search($inventario['codlocal'], array_column($locales, 'codlocal'))]['nombrelocal']; ?>
                    </option>
                </select>
                <input type="hidden" name="codlocal" value="<?php echo $inventario['codlocal']; ?>">
            <?php else: ?>
                <select id="codlocal" name="codlocal" required>
                    <option value="">- Seleccione Local -</option>
                </select>
            <?php endif; ?>

            <label for="estado">Estado:</label>
            <select id="estado" name="estado" required>
                <option value="1" <?php echo ($inventario && $inventario['estado'] == 1) || !$inventario ? 'selected' : ''; ?>>1 - Creado</option>
                <option value="2" <?php echo $inventario && $inventario['estado'] == 2 ? 'selected' : ''; ?>>2 - En Proceso</option>
                <option value="3" <?php echo $inventario && $inventario['estado'] == 3 ? 'selected' : ''; ?>>3 - Terminado</option>
                <option value="4" <?php echo $inventario && $inventario['estado'] == 4 ? 'selected' : ''; ?>>4 - Cerrado</option>
            </select>
            <label for="totzona">Total Zonas:</label>
            <input readonly type="number" id="totzona" name="totzona" value="<?php echo $inventario ? htmlspecialchars($inventario['totalzonas']) : $totzona; ?>" required>

            <label for="zonasleidas">Zonas Leídas:</label>
            <input readonly type="number" id="zonasleidas" name="zonasleidas" value="<?php echo $inventario ? htmlspecialchars($inventario['zonasleidas']) : $zonasleidas; ?>" required>

            <label for="zinicio">Zona Inicio:</label>
            <input type="number" id="zinicio" name="zinicio" value="<?php echo $inventario ? htmlspecialchars($inventario['zinicio']) : ''; ?>" required>

            <label for="zfin">Zona Fin:</label>
            <input type="number" id="zfin" name="zfin" value="<?php echo $inventario ? htmlspecialchars($inventario['zfin']) : ''; ?>" required>

            <label for="zinicio">Hora Inicio:</label>
            <input type="text" id="hinicio" name="hinicio" value="<?php echo $inventario ? htmlspecialchars($inventario['horai']) : ''; ?>" required>

            <label for="zfin">Hora Fin:</label>
            <input type="text" id="hfin" name="hfin" value="<?php echo $inventario ? htmlspecialchars($inventario['horaf']) : ''; ?>" required>

            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="fecha" value="<?php echo $inventario ? htmlspecialchars($inventario['fecha']) : $fecha_actual; ?>" required>

            <button type="submit"><?php echo $id ? 'Actualizar Inventario' : 'Crear Inventario'; ?></button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
        </form>
    </div>
</body>
</html>
