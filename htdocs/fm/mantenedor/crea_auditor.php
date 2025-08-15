<?php
// Credenciales de conexión a la base de datos
	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

// Conexión a la base de datos
$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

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

// Obtener la fecha actual para pre-cargar el campo de fecha
$fecha_actual = date('Y-m-d');

// Al seleccionar un inventario, obtener los usuarios que no están en la tabla auditores para ese inventario
$idinventario = isset($_POST['idinventario']) ? $_POST['idinventario'] : null;
$usuarios = [];
if ($idinventario) {
    // Consulta para obtener los usuarios que no están en auditores para el inventario seleccionado
    $usuarios_sql = "SELECT u.id, u.nombre 
                     FROM users u 
                     WHERE u.id NOT IN (SELECT a.idusuario FROM auditores a WHERE a.idinventario = ?)";
    $stmt_usuarios = $mysqli->prepare($usuarios_sql);
    $stmt_usuarios->bind_param('i', $idinventario);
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
    $idinventario = isset($_POST['idinventario']) ? $_POST['idinventario'] : null;
    $idusuario = isset($_POST['idusuario']) ? $_POST['idusuario'] : null;
    $codcliente = isset($_POST['codcliente']) ? $_POST['codcliente'] : null;
    $codlocal = isset($_POST['codlocal']) ? $_POST['codlocal'] : null;
    $estado = isset($_POST['estado']) ? $_POST['estado'] : null;
    $fecha = isset($_POST['fecha']) ? $_POST['fecha'] : null;

    // Verificar que todos los parámetros están presentes
    if ($idinventario && $idusuario && $codcliente && $codlocal && $estado && $fecha) {
        // Insertar nuevo auditor
        $sql = "INSERT INTO auditores (idinventario, idusuario, codcliente, codlocal, estado, fecha) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('iiiiis', $idinventario, $idusuario, $codcliente, $codlocal, $estado, $fecha);

        if ($stmt && $stmt->execute()) {
            // Mostrar mensaje de éxito y cerrar ventana con JavaScript
            echo "<script>
                    alert('Auditor creado con éxito.');
                    window.close();
                  </script>";
        } else {
            echo "Error: " . ($stmt ? $stmt->error : "No se pudo preparar la declaración.");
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
    <title>Nuevo Auditor</title>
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
        function obtenerDatosInventario() {
            var idinventario = document.getElementById('idinventario').value;
            if (idinventario) {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'obtener_inventario.php?idinventario=' + idinventario, true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var datos = JSON.parse(xhr.responseText);
                        document.getElementById('codcliente').innerHTML = `<option value="${datos.codcliente}" selected>${datos.codcliente} - ${datos.nombre_cliente}</option>`;
                        document.getElementById('hidden_codcliente').value = datos.codcliente;

                        document.getElementById('codlocal').innerHTML = `<option value="${datos.codlocal}" selected>${datos.codlocal} - ${datos.nombrelocal}</option>`;
                        document.getElementById('hidden_codlocal').value = datos.codlocal;

                        // Recargar los usuarios disponibles
                        var xhrUsuarios = new XMLHttpRequest();
                        xhrUsuarios.open('GET', 'obtener_usuarios.php?idinventario=' + idinventario, true);
                        xhrUsuarios.onreadystatechange = function() {
                            if (xhrUsuarios.readyState == 4 && xhrUsuarios.status == 200) {
                                document.getElementById('idusuario').innerHTML = xhrUsuarios.responseText;
                            }
                        };
                        xhrUsuarios.send();
                    }
                };
                xhr.send();
            }
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h2>Nuevo Auditor</h2>

        <form action="" method="POST">
            <label for="idinventario">ID Inventario (Cliente):</label>
            <select id="idinventario" name="idinventario" onchange="obtenerDatosInventario()" required>
                <option value="">- Seleccione Inventario -</option>
                <?php foreach ($inventarios as $inventario): ?>
                    <option value="<?php echo $inventario['id']; ?>">
                        <?php echo $inventario['id'] . ' - ' . $inventario['nombre_cliente']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="idusuario">ID Auditor:</label>
            <select id="idusuario" name="idusuario" required>
                <option value="">- Seleccione Auditor -</option>
                <?php foreach ($usuarios as $usuario): ?>
                    <option value="<?php echo $usuario['id']; ?>">
                        <?php echo $usuario['id'] . ' - ' . $usuario['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="codcliente">Cliente:</label>
            <select id="codcliente" name="codcliente_display" disabled></select>
            <input type="hidden" id="hidden_codcliente" name="codcliente" />

            <label for="codlocal">Local:</label>
            <select id="codlocal" name="codlocal_display" disabled></select>
            <input type="hidden" id="hidden_codlocal" name="codlocal" />

            <label for="fecha">Fecha Inventario:</label>
            <input type="date" id="fecha" name="fecha" value="<?php echo $fecha_actual; ?>" required>
            
            <button type="submit">Crear Auditor</button>
			
			<input type="hidden" id="estado" name="estado" value=2 >
			
        </form>
    </div>
</body>
</html>

<?php
$mysqli->close();
?>
