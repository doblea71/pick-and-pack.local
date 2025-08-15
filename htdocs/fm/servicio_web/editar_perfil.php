<?php

header('Content-type: text/html; charset=utf-8');
include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" ); 

// Conexión a la base de datos
$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
$perfil = null;
$error = ''; // Variable para manejar errores

if ($id) {
    // Consultar los datos del perfil para editar
    $sql = "SELECT * FROM perfiles WHERE id_perfil = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $perfil = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_perfil = $_POST['nombre_perfil'];
    $estado_perfil = $_POST['estado_perfil'];

    if ($id) {
        // Actualizar perfil existente
        $sql = "UPDATE perfiles SET nombre_perfil = ?, estado_perfil = ? WHERE id_perfil = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sii', $nombre_perfil, $estado_perfil, $id);
    } else {
        // Crear nuevo perfil
        $sql = "INSERT INTO perfiles (nombre_perfil, estado_perfil) VALUES (?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('si', $nombre_perfil, $estado_perfil);
    }

    if ($stmt->execute()) {
        // Mostrar mensaje de éxito y cerrar ventana
        echo "<script>
                alert('Perfil " . ($id ? "actualizado" : "creado") . " con éxito.');
                window.close();
              </script>";
        exit;
    } else {
        $error = "Error al " . ($id ? "actualizar" : "crear") . " perfil: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Editar Perfil' : 'Nuevo Perfil'; ?></title>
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
</head>
<body>
    <div class="form-container">
        <h2><?php echo $id ? 'Editar Perfil' : 'Nuevo Perfil'; ?></h2>

        <!-- Mostrar mensaje de error si hay -->
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="nombre_perfil">Nombre del Perfil:</label>
            <input type="text" id="nombre_perfil" name="nombre_perfil" value="<?php echo htmlspecialchars(isset($perfil['nombre_perfil']) ? $perfil['nombre_perfil'] : ''); ?>" required>

            <label for="estado_perfil">Estado del Perfil:</label>
            <select id="estado_perfil" name="estado_perfil" required>
                <option value="1" <?php echo (isset($perfil['estado_perfil']) && $perfil['estado_perfil'] == 1) ? 'selected' : ''; ?>>Activo</option>
                <option value="0" <?php echo (isset($perfil['estado_perfil']) && $perfil['estado_perfil'] == 0) ? 'selected' : ''; ?>>Inactivo</option>
            </select>

            <button type="submit"><?php echo $id ? 'Actualizar' : 'Crear'; ?></button>
            <button type="button" class="cancel-button" onclick="window.close();">Cancelar</button>
        </form>
    </div>
</body>
</html>
