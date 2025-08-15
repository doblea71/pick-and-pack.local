<?php

header('Content-type: text/html; charset=utf-8');
include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 

// Conexión a la base de datos
$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

if (isset($_POST["hayhabil"])) { $hayhabil=$_POST["hayhabil"]; }	

if (!isset($hayhabil)) { $hayhabil=0; }

// Obtener la lista de inventarios para el select de ID Inventario y nombre del cliente
$inventarios_sql = "SELECT inventarios.id, clientes.codcliente, clientes.nombre AS nombre_cliente, locales.codlocal, locales.nombrelocal 
                    FROM inventarios 
                    LEFT JOIN clientes ON inventarios.codcliente = clientes.codcliente 
                    LEFT JOIN locales ON inventarios.codlocal = locales.codlocal AND inventarios.codcliente = locales.codcliente
                    WHERE inventarios.estado = 1";
$result_inventarios = $mysqli->query($inventarios_sql);
$inventarios = [];
if ($result_inventarios->num_rows > 0) {
    while ($row = $result_inventarios->fetch_assoc()) {
        $inventarios[] = $row;
    }
}

$idauditor = isset($_GET['idauditor']) ? $_GET['idauditor'] : null;
$auditor = null;

// Si es una actualización, obtener los datos del auditor
if ($idauditor) {
    $sql = "SELECT a.*, c.nombre AS nombre_cliente, l.nombrelocal 
            FROM auditores a
            LEFT JOIN clientes c ON a.codcliente = c.codcliente
            LEFT JOIN locales l ON a.codlocal = l.codlocal AND a.codcliente = l.codcliente
            WHERE a.id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $idauditor);
    $stmt->execute();
    $result = $stmt->get_result();
    $auditor = $result->fetch_assoc();
}

// Obtener la fecha actual para pre-cargar el campo de fecha
$fecha_actual = date('Y-m-d');

// Obtener los usuarios que no están en la tabla auditores para el inventario seleccionado
$idinventario = isset($_POST['idinventario_hidden']) ? $_POST['idinventario_hidden'] : ($auditor ? $auditor['idinventario'] : null);
$usuarios = [];
if ($idinventario) {
    // Consulta para obtener los usuarios que no están en auditores para el inventario seleccionado, incluyendo el auditor actual
    $usuarios_sql = "SELECT u.id, u.nombre 
                     FROM users u 
                     WHERE u.id NOT IN (SELECT a.idusuario FROM auditores a WHERE a.idinventario = ?) 
                     OR u.id = ?";
    $stmt_usuarios = $mysqli->prepare($usuarios_sql);
    $stmt_usuarios->bind_param('ii', $idinventario, $auditor['idusuario']);
    $stmt_usuarios->execute();
    $result_usuarios = $stmt_usuarios->get_result();
    if ($result_usuarios->num_rows > 0) {
        while ($row = $result_usuarios->fetch_assoc()) {
            $usuarios[] = $row;
        }
    }
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idinventario = isset($_POST['idinventario_hidden']) ? $_POST['idinventario_hidden'] : null;
    $idusuario = isset($_POST['idusuario']) ? $_POST['idusuario'] : null;
    $codcliente = isset($_POST['codcliente']) ? $_POST['codcliente'] : null;
    $codlocal = isset($_POST['codlocal']) ? $_POST['codlocal'] : null;
    $estado = isset($_POST['estado']) ? $_POST['estado'] : null;
    $fecha = isset($_POST['fecha']) ? $_POST['fecha'] : null;

    // Verificar que todos los parámetros están presentes
    if ($idinventario && $idusuario && $codcliente && $codlocal && $estado && $fecha) {
	
		if ( $hayhabil==1 ) {
			// Validar que este habilitado solo una vez		
			$sql = "SELECT * FROM auditores WHERE idusuario=? and idinventario<>? and estado=1 ";
			$stmt = $mysqli->prepare($sql);
			$stmt->bind_param('ii', $idusuario, $idinventario );
			$stmt->execute();
			$result_audi = $stmt->get_result();
			if ( $result_audi->num_rows > 0 ) {
				echo "<script>alert('No puede habilitar un Auditor en dos inventarios ...');</script>";
			} else {
			
				// Actualizar auditor existente
				$sql = "UPDATE auditores SET idinventario = ?, idusuario = ?, codcliente = ?, codlocal = ?, estado = ?, fecha = ? WHERE id = ?";
				$stmt = $mysqli->prepare($sql);
				$stmt->bind_param('iiiiisi', $idinventario, $idusuario, $codcliente, $codlocal, $estado, $fecha, $idauditor);

				if ($stmt && $stmt->execute()) {
					// Mostrar mensaje de éxito y cerrar ventana
					echo "<script>
							alert('Auditor actualizado con éxito.');
							window.close();
						  </script>";
				} else {
					echo "Error: " . ($stmt ? $stmt->error : "No se pudo preparar la declaración.");
				}
		
			}
			$hayhabil=0;
					
		} else {
		
			// Actualizar auditor existente
			$sql = "UPDATE auditores SET idinventario = ?, idusuario = ?, codcliente = ?, codlocal = ?, estado = ?, fecha = ? WHERE id = ?";
			$stmt = $mysqli->prepare($sql);
			$stmt->bind_param('iiiiisi', $idinventario, $idusuario, $codcliente, $codlocal, $estado, $fecha, $idauditor);

			if ($stmt && $stmt->execute()) {
				// Mostrar mensaje de éxito y cerrar ventana
				echo "<script>
						alert('Auditor actualizado con éxito.');
						window.close();
					  </script>";
			} else {
				echo "Error: " . ($stmt ? $stmt->error : "No se pudo preparar la declaración.");
			}
			
		}

	} else {
        echo "Error: Faltan parámetros obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Auditor</title>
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
        // Función para obtener los datos del inventario seleccionado y prellenar los campos de cliente y local con código y nombre
        function cambiaestado() {
			estadoaudi=document.formulario_producto.estado.value;
			if ( estadoaudi==1 ) {
				document.formulario_producto.hayhabil.value='1';
				document.formulario_producto.submit();
			}
		}
		
        function obtenerDatosInventario() {
            var idinventario = document.getElementById('idinventario').value;
            if (idinventario) {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'obtener_inventario.php?idinventario=' + idinventario, true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var datos = JSON.parse(xhr.responseText);
                        
                        // Validar si los datos tienen la estructura correcta antes de asignarlos
                        if (datos.codcliente && datos.nombre_cliente) {
                            document.getElementById('codcliente').innerHTML = `<option value="${datos.codcliente}" selected>${datos.codcliente} - ${datos.nombre_cliente}</option>`;
                            document.getElementById('hidden_codcliente').value = datos.codcliente;
                        } else {
                            document.getElementById('codcliente').innerHTML = "<option>Información no disponible</option>";
                        }

                        if (datos.codlocal && datos.nombrelocal) {
                            document.getElementById('codlocal').innerHTML = `<option value="${datos.codlocal}" selected>${datos.codlocal} - ${datos.nombrelocal}</option>`;
                            document.getElementById('hidden_codlocal').value = datos.codlocal;
                        } else {
                            document.getElementById('codlocal').innerHTML = "<option>Información no disponible</option>";
                        }
                    }
                };
                xhr.send();
            }
        }

        function closeWindow() {
            window.close(); 
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h2>Editar Auditor</h2>

		<form id="formulario_producto" name="formulario_producto" action="" method="POST" >
		
            <label for="idinventario">ID Inventario (Cliente):</label>
            <select id="idinventario" name="idinventario" onchange="obtenerDatosInventario()" required disabled>
                <option value="">- Seleccione Inventario -</option>
                <?php foreach ($inventarios as $inventario): ?>
                    <option value="<?php echo $inventario['id']; ?>" <?php echo ($auditor && $auditor['idinventario'] == $inventario['id']) ? 'selected' : ''; ?>>
                        <?php echo $inventario['id'] . ' - ' . $inventario['nombre_cliente']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="hidden" id="hidden_idinventario" name="idinventario_hidden" value="<?php echo $auditor ? $auditor['idinventario'] : ''; ?>" />

            <label for="idusuario">ID Auditor:</label>
            <select id="idusuario" name="idusuario" required>
                <option value="">- Seleccione Auditor -</option>
                <?php foreach ($usuarios as $usuario): ?>
                    <option value="<?php echo $usuario['id']; ?>" <?php echo ($auditor && $auditor['idusuario'] == $usuario['id']) ? 'selected' : ''; ?>>
                        <?php echo $usuario['id'] . ' - ' . $usuario['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="codcliente">Cliente:</label>
            <select id="codcliente" name="codcliente_display" disabled>
                <option value="<?php echo $auditor ? $auditor['codcliente'] : ''; ?>"><?php echo $auditor ? $auditor['codcliente'] . ' - ' . $auditor['nombre_cliente'] : ''; ?></option>
            </select>
            <input type="hidden" id="hidden_codcliente" name="codcliente" value="<?php echo $auditor ? $auditor['codcliente'] : ''; ?>" />

            <label for="codlocal">Local:</label>
            <select id="codlocal" name="codlocal_display" disabled>
                <option value="<?php echo $auditor ? $auditor['codlocal'] : ''; ?>"><?php echo $auditor ? $auditor['codlocal'] . ' - ' . $auditor['nombrelocal'] : ''; ?></option>
            </select>
            <input type="hidden" id="hidden_codlocal" name="codlocal" value="<?php echo $auditor ? $auditor['codlocal'] : ''; ?>" />

            <label for="estado">Estado:</label>
            <select id="estado" name="estado" onchange="cambiaestado();" required>
                <option value="1" <?php echo ($auditor && $auditor['estado'] == 1) ? 'selected' : ''; ?>>Habilitado</option>
                <option value="2" <?php echo ($auditor && $auditor['estado'] == 2) ? 'selected' : ''; ?>>Deshabilitado</option>
            </select>

            <label for="fecha">Fecha Inventario:</label>
            <input type="date" id="fecha" name="fecha" value="<?php echo $auditor ? htmlspecialchars(date('Y-m-d', strtotime($auditor['fecha']))) : $fecha_actual; ?>" required>
            
            <button type="submit">Actualizar Auditor</button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
			
			<input type="hidden" id="hayhabil" name="hayhabil" value="<?php echo $hayhabil; ?>"  >

        </form>
    </div>
</body>
</html>

<?php
$mysqli->close();
?>
