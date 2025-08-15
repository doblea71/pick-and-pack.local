<?php

	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$codcliente = isset($_GET['codcliente']) ? $_GET['codcliente'] : null;
$cliente = null;

if ($codcliente) {
    // Consultar los datos del cliente para editar
    $sql = "SELECT * FROM clientes WHERE codcliente = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $codcliente);
    $stmt->execute();
    $result = $stmt->get_result();
    $cliente = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $nif = $_POST['nif'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    if ($codcliente) {
        // Actualizar cliente existente
        $sql = "UPDATE clientes SET nombre = ?, nif = ?, direccion = ?, telefono = ?, email = ? WHERE codcliente = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sssssi', $nombre, $nif, $direccion, $telefono, $email, $codcliente);
    } else {
        // Insertar nuevo cliente
        $sql = "INSERT INTO clientes (nombre, nif, direccion, telefono, email) VALUES (?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sssss', $nombre, $nif, $direccion, $telefono, $email);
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
    <title><?php echo $codcliente ? 'Editar Cliente' : 'Nuevo Cliente'; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            margin: 20px;
        }
        .form-container input {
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
        function closeWindow() {
            window.close(); 
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h2><?php echo $codcliente ? 'Editar Cliente' : 'Nuevo Cliente'; ?></h2>

        <form action="" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $cliente ? htmlspecialchars($cliente['nombre']) : ''; ?>" required>

            <label for="nif">NIF:</label>
            <input type="text" id="nif" name="nif" value="<?php echo $cliente ? htmlspecialchars($cliente['nif']) : ''; ?>" required>

            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" value="<?php echo $cliente ? htmlspecialchars($cliente['direccion']) : ''; ?>" required>

            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" value="<?php echo $cliente ? htmlspecialchars($cliente['telefono']) : ''; ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $cliente ? htmlspecialchars($cliente['email']) : ''; ?>" required>

            <button type="submit"><?php echo $codcliente ? 'Actualizar Cliente' : 'Crear Cliente'; ?></button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
        </form>
    </div>
</body>
</html>