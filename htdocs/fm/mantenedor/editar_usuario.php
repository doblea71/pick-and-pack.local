<?php

header('Content-type: text/html; charset=utf-8');
include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" ); 

// Conexión a la base de datos
$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
$usuario = null;
$error = ''; // Variable para manejar errores

if ($id) {
    // Consultar los datos del usuario para editar
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rut = $_POST['username'];  // Ahora el campo username se usa para el RUT
    $password = $_POST['password'];
    $tipouser = $_POST['tipouser'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $celphone = $_POST['celphone'];

    // Limpiar el formato del RUT (quitar puntos y guion)
    $rut = preg_replace('/[^kK0-9]/', '', $rut); // Eliminar puntos y guion

    // Validar el RUT
    if (!validarRUT($rut)) {
        $error = "El RUT ingresado no es válido.";
    } else {
        // Verificar si el RUT ya existe en la base de datos
        if (!rutUnico($rut, $id)) {
            $error = "El RUT ya está registrado.";
        } else {
            if ($id) {
                // Actualizar usuario existente
                $sql = "UPDATE users SET username = ?, password = ?, tipouser = ?, nombre = ?, correo = ?, celphone = ? WHERE id = ?";
                $hashed_password = password_hash($password, PASSWORD_BCRYPT); // Aplicar hash a la contraseña
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param('ssssssi', $rut, $hashed_password, $tipouser, $nombre, $correo, $celphone, $id);
            } else {
                // Crear nuevo usuario con hash de contraseña
                crearUsuario($rut, $password, $tipouser, $nombre, $correo, $celphone);
            }

            if (isset($stmt) && $stmt->execute()) {
                // Mostrar mensaje de éxito y cerrar ventana
                echo "<script>
                        alert('Usuario actualizado con éxito.');
                        window.close();
                      </script>";
                exit;
            }
        }
    }
}

// Función para crear un nuevo usuario con contraseña encriptada
function crearUsuario($rut, $password, $tipouser, $nombre, $correo, $celphone)
{
    global $mysqli;
    $hashed_password = password_hash($password, PASSWORD_BCRYPT); // Aplicar hash a la contraseña
    $stmt = $mysqli->prepare("INSERT INTO users (username, password, tipouser, nombre, correo, celphone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $rut, $hashed_password, $tipouser, $nombre, $correo, $celphone);

    if ($stmt->execute()) {
        // Mostrar mensaje de éxito y cerrar ventana
        echo "<script>
                alert('Usuario creado con éxito.');
                window.close();
              </script>";
        exit;
    } else {
        echo "Error al crear usuario: " . $stmt->error;
    }
    $stmt->close();
}

// Función para validar el formato del RUT
function validarRUT($rut) {
    if (!preg_match("/^[0-9]+[kK0-9]{1}$/", $rut)) {
        return false; // Formato inválido
    }

    $numero = substr($rut, 0, -1);
    $digitoVerificador = strtolower(substr($rut, -1));

    // Calcular el dígito verificador
    $suma = 0;
    $factor = 2;
    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
        $suma += $numero[$i] * $factor;
        $factor = $factor == 7 ? 2 : $factor + 1;
    }

    $modulo = 11 - ($suma % 11);
    if ($modulo == 11) {
        $digitoCalculado = '0';
    } elseif ($modulo == 10) {
        $digitoCalculado = 'k';
    } else {
        $digitoCalculado = (string)$modulo;
    }

    return $digitoVerificador == $digitoCalculado;
}

// Función para verificar que el RUT sea único en la base de datos
function rutUnico($rut, $id = null) {
    global $mysqli;
    $sql = "SELECT id FROM users WHERE username = ?";

    // Si es una actualización, excluye el ID actual
    if ($id) {
        $sql .= " AND id != ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('si', $rut, $id);
    } else {
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('s', $rut);
    }

    $stmt->execute();
    $stmt->store_result();

    // Si hay resultados, el RUT ya está registrado
    return $stmt->num_rows === 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Editar Usuario' : 'Nuevo Usuario'; ?></title>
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
        .error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2><?php echo $id ? 'Editar Usuario' : 'Nuevo Usuario'; ?></h2>

        <!-- Mostrar mensaje de error si hay -->
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">RUT:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($usuario['username'] ?? ''); ?>" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" value="" required>

            <label for="tipouser">Tipo de Usuario:</label>
            <input type="text" id="tipouser" name="tipouser" value="<?php echo htmlspecialchars($usuario['tipouser'] ?? ''); ?>" required>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>" required>

            <label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario['correo'] ?? ''); ?>" required>

            <label for="celphone">Celular:</label>
            <input type="text" id="celphone" name="celphone" value="<?php echo htmlspecialchars($usuario['celphone'] ?? ''); ?>" required>

            <button type="submit"><?php echo $id ? 'Actualizar' : 'Crear'; ?></button>
            <button type="button" class="cancel-button" onclick="window.close();">Cancelar</button>
        </form>
    </div>
</body>
</html>
