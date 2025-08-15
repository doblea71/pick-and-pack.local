<?php

	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$id = isset($_GET['id']) ? $_GET['id'] : null; // Cambiado a 'id'
$teorico = null;

if ($id) {
    // Consultar los datos del registro para editar
    $sql = "SELECT * FROM teorico WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $teorico = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idcliente = $_POST['idcliente'];
    $sku = $_POST['sku'];
    $descripcion = $_POST['descripcion'];
    $cant = $_POST['cant'];
    $costo = $_POST['costo'];
    $Valor = $_POST['Valor'];
    $almacen = $_POST['almacen'];

    if ($id) {
        // Actualizar registro existente
        $sql = "UPDATE teorico SET idcliente = ?, sku = ?, Descripcion = ?, Cant = ?, Costo = ?, Valor = ?, Almacen = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('iisisssi', $idcliente, $sku, $descripcion, $cant, $costo, $Valor, $almacen, $id);
    } else {
        // Insertar nuevo registro
        $sql = "INSERT INTO teorico (idcliente, sku, Descripcion, Cant, Costo, Valor, Almacen) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('iisisss', $idcliente, $sku, $descripcion, $cant, $costo, $Valor, $almacen);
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
    <title><?php echo $id ? 'Editar Registro Teórico' : 'Nuevo Registro Teórico'; ?></title>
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
        <h2><?php echo $id ? 'Editar Registro Teórico' : 'Nuevo Registro Teórico'; ?></h2>

        <form action="" method="POST">
            <label for="idcliente">ID Cliente:</label>
            <input type="number" id="idcliente" name="idcliente" value="<?php echo $teorico ? htmlspecialchars($teorico['idcliente']) : ''; ?>" required>

            <label for="sku">SKU:</label>
            <input type="number" id="sku" name="sku" value="<?php echo $teorico ? htmlspecialchars($teorico['sku']) : ''; ?>" required>

            <label for="descripcion">Descripción:</label>
            <input type="text" id="descripcion" name="descripcion" value="<?php echo $teorico ? htmlspecialchars($teorico['Descripcion']) : ''; ?>" required>

            <label for="cant">Cantidad:</label>
            <input type="number" id="cant" name="cant" value="<?php echo $teorico ? htmlspecialchars($teorico['Cant']) : ''; ?>" required>

            <label for="costo">Costo:</label>
            <input type="text" id="costo" name="costo" value="<?php echo $teorico ? htmlspecialchars($teorico['Costo']) : ''; ?>" required>

            <label for="valorizado">Valorizado:</label>
            <input type="text" id="Valor" name="Valor" value="<?php echo $teorico ? htmlspecialchars($teorico['Valor']) : ''; ?>" required>

            <label for="almacen">Almacén:</label>
            <input type="text" id="almacen" name="almacen" value="<?php echo $teorico ? htmlspecialchars($teorico['Almacen']) : ''; ?>" required>

            <button type="submit"><?php echo $id ? 'Actualizar Registro' : 'Crear Registro'; ?></button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
        </form>
    </div>
</body>
</html>