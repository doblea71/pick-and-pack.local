<?php

header('Content-type: text/html; charset=utf-8');
include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 

// Conexión a la base de datos
$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );


if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$idmaestro = isset($_GET['idmaestro']) ? $_GET['idmaestro'] : null;
$maestro = null;

if ($idmaestro) {
    // Consultar los datos del maestro para editar
    $sql = "SELECT * FROM maestros WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $idmaestro);
    $stmt->execute();
    $result = $stmt->get_result();
    $maestro = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $ean = $_POST['ean'];
    $sku = $_POST['sku'];
    $categoria = $_POST['categoria'];
    $subcategoria = $_POST['subcategoria'];
    $marca = $_POST['marca'];

    if ($idmaestro) {
        // Actualizar maestro existente
        $sql = "UPDATE maestros SET Nombre = ?, EAN = ?, SKU = ?, Categoria = ?, Subcategoria = ?, Marca = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('siisssi', $nombre, $ean, $sku, $categoria, $subcategoria, $marca, $idmaestro);
    } else {
        // Insertar nuevo maestro
        $sql = "INSERT INTO maestros (Nombre, EAN, SKU, Categoria, Subcategoria, Marca) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('siisss', $nombre, $ean, $sku, $categoria, $subcategoria, $marca);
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
    <title><?php echo $idmaestro ? 'Editar Maestro' : 'Nuevo Maestro'; ?></title>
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
        <h2><?php echo $idmaestro ? 'Editar Maestro' : 'Nuevo Maestro'; ?></h2>

        <form action="" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $maestro ? htmlspecialchars($maestro['Nombre']) : ''; ?>" required>

            <label for="ean">EAN:</label>
            <input type="text" id="ean" name="ean" value="<?php echo $maestro ? htmlspecialchars($maestro['EAN']) : ''; ?>" required>

            <label for="sku">SKU:</label>
            <input type="text" id="sku" name="sku" value="<?php echo $maestro ? htmlspecialchars($maestro['SKU']) : ''; ?>" required>

            <label for="categoria">Categoría:</label>
            <input type="text" id="categoria" name="categoria" value="<?php echo $maestro ? htmlspecialchars($maestro['Categoria']) : ''; ?>" required>

            <label for="subcategoria">Subcategoría:</label>
            <input type="text" id="subcategoria" name="subcategoria" value="<?php echo $maestro ? htmlspecialchars($maestro['Subcategoria']) : ''; ?>" required>

            <label for="marca">Marca:</label>
            <input type="text" id="marca" name="marca" value="<?php echo $maestro ? htmlspecialchars($maestro['Marca']) : ''; ?>" required>

            <button type="submit"><?php echo $idmaestro ? 'Actualizar Maestro' : 'Crear Maestro'; ?></button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
        </form>
    </div>
</body>
</html>