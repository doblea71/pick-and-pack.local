<?php

	header('Content-type: text/html; charset=utf-8');
	include(dirname($_SERVER['DOCUMENT_ROOT']) . "/conectar_ir.php");

	$mysqli = new mysqli($Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j);

	if ($mysqli->connect_error) {
		die("Error de conexión: " . $mysqli->connect_error);
	}

	$idzona = isset($_GET['id']) ? $_GET['id'] : null;
	$zona = null;
	$error = ''; // Variable para manejar errores de validación

	if ($idzona) {
		// Consultar los datos de la zona para editar
		$sql = "SELECT * FROM nombrezonas WHERE id = ?";
		$stmt = $mysqli->prepare($sql);
		$stmt->bind_param('i', $idzona);
		$stmt->execute();
		$result = $stmt->get_result();
		$zona = $result->fetch_assoc();
		
		$zidinv=$zona['idinventario'];
	}

	// Obtener lista de inventarios junto con cliente y local para el select
	$inventarios_sql = "
		SELECT inventarios.id, clientes.nombre AS nombre_cliente, locales.nombrelocal 
		FROM inventarios 
		LEFT JOIN clientes ON inventarios.codcliente = clientes.codcliente 
		LEFT JOIN locales  ON clientes.codcliente = locales.codcliente AND inventarios.codlocal = locales.codlocal
		ORDER BY inventarios.id ASC, clientes.nombre ASC 
	";
	$result_inventarios = $mysqli->query($inventarios_sql);
	$inventarios = [];
	if ($result_inventarios->num_rows > 0) {
		while ($row = $result_inventarios->fetch_assoc()) {
			$inventarios[] = $row;
		}
	}

	// Validar las zonas contra los valores en la tabla inventarios
	$validacion_sql = "SELECT zinicio, zfin FROM inventarios WHERE id = ?";
	$stmt = $mysqli->prepare($validacion_sql);
	$stmt->bind_param('i', $zidinv);
	$stmt->execute();
	$result = $stmt->get_result();
	$inventario = $result->fetch_assoc();
	$invzini=$inventario['zinicio'];
	$invzfin=$inventario['zfin'];	

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$idinventario = $_POST['idinventario'];
		$nombrezona = $_POST['nombrezona'];
		$zinicio = $_POST['zinicio'];
		$zfin = $_POST['zfin'];
		$fecha = $_POST['fecha'];

		// Validar las zonas contra los valores en la tabla inventarios
		$validacion_sql = "SELECT zinicio, zfin FROM inventarios WHERE id = ?";
		$stmt = $mysqli->prepare($validacion_sql);
		$stmt->bind_param('i', $idinventario);
		$stmt->execute();
		$result = $stmt->get_result();
		$inventario = $result->fetch_assoc();
		
		$invzini=$inventario['zinicio'];
		$invzfin=$inventario['zfin'];

		if ( $zinicio < $invzini ) {
			$error = "La Zona de Inicio no puede ser menor que " . $invzini;
		} elseif ($zfin > $invzfin) {
			$error = "La Zona de Fin no puede ser mayor que " . $invzfin;
		} else {
			// Si no hay errores, procedemos con la inserción o actualización
			if ($idzona) {
				// Actualizar zona existente
				$sql = "UPDATE nombrezonas SET idinventario = ?, nombrezona = ?, zinicio = ?, zfin = ?, fecha = ? WHERE id = ?";
				$stmt = $mysqli->prepare($sql);
				$stmt->bind_param('isiisi', $idinventario, $nombrezona, $zinicio, $zfin, $fecha, $idzona);
			} else {
				// Insertar nueva zona
				$sql = "INSERT INTO nombrezonas (idinventario, nombrezona, zinicio, zfin, fecha) VALUES (?, ?, ?, ?, ?)";
				$stmt = $mysqli->prepare($sql);
				$stmt->bind_param('isiis', $idinventario, $nombrezona, $zinicio, $zfin, $fecha);
			}

			if ($stmt->execute()) {
				// Cerrar la ventana después de crear o actualizar
				echo "<script>window.close();</script>";
				exit;
			} else {
				$error = "Error: " . $stmt->error;
			}
		}
	}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $idzona ? 'Editar Nombre de Zona' : 'Nuevo registro Nombre de Zona'; ?></title>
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
        .error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script language="javascript">

        function closeWindow() {
            window.close();
        }

        // Función para prellenar la fecha con la fecha actual
        window.onload = function() {
            const fechaInput = document.getElementById('fecha');
            if (!fechaInput.value) {
                const now = new Date();
                const day = String(now.getDate()).padStart(2, '0');
                const month = String(now.getMonth() + 1).padStart(2, '0'); // Meses empiezan desde 0
                const year = now.getFullYear();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                fechaInput.value = `${year}-${month}-${day}T${hours}:${minutes}`;
            }
        };

		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
		};
		
        function validazonaok( cualcampo ) {

			var zinicio=document.formulario_producto.zinicio.value;
			var zfin=document.formulario_producto.zfin.value;
			var idinv=document.formulario_producto.zidinv.value;
			var idreg=document.formulario_producto.idzona.value;
			
			if (idinv==0) {
				idinventario=document.formulario_producto.idinventario.value;
				if (idinventario==0) {
					alert("seleccione inventario ...");
					document.formulario_producto.zinicio.value='';
					document.formulario_producto.zfin.value='';
					return;
				} else {
					idinv=idinventario;
				}	
			} 		

			$.ajax({
				url: 'valid_rangoz.php',
				type: 'POST',
				data: {
					zinicio: zinicio,
					zfin: zfin,
					idinv: idinv,
					idreg: idreg,
					cualcampo: cualcampo
				},
				success: function(response) {
					if ( response.trim() === 'success' ) {
					} else {
						alert( 'Zona utilizada en otro rango ...' );
						
						if ( cualcampo==1 ) { 
							document.formulario_producto.zinicio.value='';
							document.formulario_producto.zinicio.focus();
						}
						if ( cualcampo==2 ) { 
							document.formulario_producto.zfin.value='';
							document.formulario_producto.zfin.focus();
						}
						
					}
				},
				error: function(xhr, status, error) {
					alert('Error en la solicitud AJAX: ' + error);
					console.error('Detalles del error:', status, xhr.responseText);
				}
			});				
		}
		
    </script>
</head>
<body>
    <div class="form-container">
        <h2><?php echo $idzona ? 'Editar Nombre de Zona' : 'Nuevo registro Nombre de Zona'; ?></h2>

        <!-- Mostrar mensaje de error si hay -->
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form id="formulario_producto" name="formulario_producto" action="" method="POST">

            <label for="idinventario">Inventario (Cliente - Local - Zona):</label>
            <select id="idinventario" name="idinventario" required>
                <option value="">- Seleccione Inventario -</option>
                <?php foreach ($inventarios as $inventario): ?>
                    <option value="<?php echo $inventario['id']; ?>" <?php echo ($zona && $zona['idinventario'] == $inventario['id']) ? 'selected' : ''; ?>>
                        <?php echo $inventario['id'] . ' - ' . htmlspecialchars($inventario['nombre_cliente']) . ' - ' . htmlspecialchars($inventario['nombrelocal']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="nombrezona">Nombre de la Zona:</label>
            <input type="text" id="nombrezona" name="nombrezona" value="<?php echo $zona ? htmlspecialchars($zona['nombrezona']) : ''; ?>" required>

            <label for="zinicio">Zona Inicio: <?php echo '('.$invzini.')'; ?></label>
            <input type="number" id="zinicio" name="zinicio" onchange="validazonaok(1);" value="<?php echo $zona ? htmlspecialchars($zona['zinicio']) : ''; ?>" required>

            <label for="zfin">Zona Fin: <?php echo '('.$invzfin.')'; ?></label>
            <input type="number" id="zfin" name="zfin" onchange="validazonaok(2);" value="<?php echo $zona ? htmlspecialchars($zona['zfin']) : ''; ?>" required>

            <label for="fecha">Fecha:</label>
            <input type="datetime-local" id="fecha" name="fecha" value="<?php echo $zona ? htmlspecialchars(str_replace(' ', 'T', $zona['fecha'])) : ''; ?>" required>

            <button type="submit"><?php echo $idzona ? 'Actualizar Zona' : 'Crear Zona'; ?></button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
			
			<input id="zidinv" name="zidinv" value="<?php echo $zidinv; ?>" type="hidden" >
			<input id="idzona" name="idzona" value="<?php echo $idzona; ?>" type="hidden" >

        </form>
    </div>
</body>
</html>
