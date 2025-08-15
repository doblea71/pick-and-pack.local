<?php

	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$idlocal = isset($_GET['idlocal']) ? $_GET['idlocal'] : null;
$local = null;

// Obtener la lista de clientes para el select
$clientes_sql = "SELECT codcliente, nombre FROM clientes WHERE borrado = '0'";
$result_clientes = $mysqli->query($clientes_sql);
$clientes = [];
if ($result_clientes->num_rows > 0) {
    while ($row = $result_clientes->fetch_assoc()) {
        $clientes[] = $row;
    }
}

// Si es una actualización, obtener los datos del local
if ($idlocal) {
    $sql = "SELECT * FROM locales WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $idlocal);
    $stmt->execute();
    $result = $stmt->get_result();
    $local = $result->fetch_assoc();
}

// Obtener la fecha actual para pre-cargar el campo de fecha
$fecha_actual = date('Y-m-d');

// Función para obtener el próximo código de local autoincremental
function obtenerSiguienteCodLocal($mysqli, $codcliente) {
    $sql = "SELECT MAX(codlocal) as max_codlocal FROM locales WHERE codcliente = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $codcliente);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['max_codlocal'] ? $row['max_codlocal'] + 1 : 1;  // Si no hay locales, empezar en 1
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codcliente = $_POST['codcliente'];
    $codlocal = $_POST['codlocal'];  // Este valor se genera automáticamente y no es editable
    $nombrelocal = $_POST['nombrelocal'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $contacto = $_POST['contacto'];
    $fecha = $_POST['fecha'];

    if ($idlocal) {
        // Actualizar local existente
        $sql = "UPDATE locales SET nombrelocal = ?, direccion = ?, telefono = ?, contacto = ?, fecha = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sssssi', $nombrelocal, $direccion, $telefono, $contacto, $fecha, $idlocal);
    } else {
        // Insertar nuevo local
        $sql = "INSERT INTO locales (codcliente, codlocal, nombrelocal, direccion, telefono, contacto, fecha) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('iisssss', $codcliente, $codlocal, $nombrelocal, $direccion, $telefono, $contacto, $fecha);
    }

    if ($stmt->execute()) {
        // Cerrar la ventana después de crear o actualizar
        echo "<script>window.close();</script>";
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $idlocal ? 'Editar Local' : 'Nuevo Local'; ?></title>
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
        // Función para obtener el código local automáticamente cuando se selecciona un cliente
        function obtenerCodLocal() {
            var codcliente = document.getElementById('codcliente').value;
            if (codcliente) {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'obtener_codlocal.php?codcliente=' + codcliente, true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById('codlocal').value = xhr.responseText;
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
        <h2><?php echo $idlocal ? 'Editar Local' : 'Nuevo Local'; ?></h2>

        <form action="" method="POST">
            <label for="codcliente">Código Cliente:</label>
            <select id="codcliente" name="codcliente" <?php echo $idlocal ? 'disabled' : ''; ?> onchange="obtenerCodLocal()" required>
                <option value="">- Seleccione Cliente -</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['codcliente']; ?>" <?php echo ($local && $local['codcliente'] == $cliente['codcliente']) ? 'selected' : ''; ?>>
                        <?php echo $cliente['codcliente'] . ' - ' . $cliente['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="codlocal">Código Local:</label>
            <input type="number" id="codlocal" name="codlocal" value="<?php echo $local ? htmlspecialchars($local['codlocal']) : ''; ?>" readonly required>

            <label for="nombrelocal">Nombre del Local:</label>
            <input type="text" id="nombrelocal" name="nombrelocal" value="<?php echo $local ? htmlspecialchars($local['nombrelocal']) : ''; ?>" required>

            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" value="<?php echo $local ? htmlspecialchars($local['direccion']) : ''; ?>" required>

            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" value="<?php echo $local ? htmlspecialchars($local['telefono']) : ''; ?>" required>

            <label for="contacto">Contacto:</label>
            <input type="text" id="contacto" name="contacto" value="<?php echo $local ? htmlspecialchars($local['contacto']) : ''; ?>" required>

            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="fecha" value="<?php echo $local ? htmlspecialchars($local['fecha']) : $fecha_actual; ?>" required>

            <button type="submit"><?php echo $idlocal ? 'Actualizar Local' : 'Crear Local'; ?></button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
        </form>
    </div>
</body>
</html>