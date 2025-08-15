<?php

header('Content-type: text/html; charset=utf-8');
include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" ); 

// Conexión a la base de datos
$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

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

// Obtener los perfiles desde la base de datos
$perfiles_sql = "SELECT id_perfil, nombre_perfil FROM perfiles WHERE estado_perfil = 1";
$result_perfiles = $mysqli->query($perfiles_sql);
$perfiles = [];
while ($row = $result_perfiles->fetch_assoc()) {
    $perfiles[] = $row;
}

// Obtener las empresas (rut_emisor) desde la base de datos
$empresas_sql = "SELECT DISTINCT rutemisor FROM parametros_fm WHERE estado = 1";
$result_empresas = $mysqli->query($empresas_sql);
$empresas = [];
while ($row = $result_empresas->fetch_assoc()) {
    $empresas[] = $row;
}

// Obtener los locales (codlocal) desde la base de datos
$locales_sql = "SELECT DISTINCT codlocal FROM parametros_fm WHERE estado = 1";
$result_locales = $mysqli->query($locales_sql);
$locales = [];
while ($row = $result_locales->fetch_assoc()) {
    $locales[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rut = $_POST['username'];  // Ahora el campo username se usa para el RUT
    $password = $_POST['password'];
    $tipouser = $_POST['tipouser'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $celphone = $_POST['celphone'];
    $rut_emisor = $_POST['rut_emisor'];
    $loc_emp = $_POST['loc_emp'];
    $estado = $_POST['estado'];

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
                $sql = "UPDATE users SET username = ?, password = ?, perfil = ?, nombre = ?, correo = ?, celphone = ?, rut_emisor = ?, loc_emp = ?, estado = ? WHERE id = ?";
                $hashed_password = password_hash($password, PASSWORD_BCRYPT); // Aplicar hash a la contraseña
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param('ssssssssii', $rut, $hashed_password, $tipouser, $nombre, $correo, $celphone, $rut_emisor, $loc_emp, $estado, $id);
            } else {
                // Crear nuevo usuario con hash de contraseña
                crearUsuario($rut, $password, $tipouser, $nombre, $correo, $celphone, $rut_emisor, $loc_emp, $estado);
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
function crearUsuario($rut, $password, $tipouser, $nombre, $correo, $celphone, $rut_emisor, $loc_emp, $estado)
{
    global $mysqli;
    $hashed_password = password_hash($password, PASSWORD_BCRYPT); // Aplicar hash a la contraseña
    $stmt = $mysqli->prepare("INSERT INTO users (username, password, tipouser, nombre, correo, celphone, rut_emisor, loc_emp, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssi", $rut, $hashed_password, $tipouser, $nombre, $correo, $celphone, $rut_emisor, $loc_emp, $estado);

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

            <label for="tipouser">Perfil:</label>
            <select id="tipouser" name="tipouser" required>
                <option value="">Seleccione un perfil</option>
                <?php foreach ($perfiles as $perfil): ?>
                    <option value="<?php echo $perfil['id_perfil']; ?>" <?php echo (isset($usuario['perfil']) && $usuario['perfil'] == $perfil['id_perfil']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($perfil['nombre_perfil']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>" required>

            <label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario['correo'] ?? ''); ?>" required>

            <label for="celphone">Celular:</label>
            <input type="text" id="celphone" name="celphone" value="<?php echo htmlspecialchars($usuario['celphone'] ?? ''); ?>" required>

            <label for="estado">Estado:</label>
            <select id="estado" name="estado" required>
                <option value="">Seleccione un estado</option>
                <option value="1" <?php if ( $usuario['estado']==1 ) { echo 'selected'; } ?> > <?php echo "Activo"; ?> </option>
                <option value="0" <?php if ( $usuario['estado']==0 ) { echo 'selected'; } ?> > <?php echo "Inactivo"; ?> </option>
            </select>            

            <label for="rut_emisor">Empresa:</label>
            <select id="rut_emisor" name="rut_emisor" required>
                <option value="">Seleccione una empresa</option>
                <?php foreach ($empresas as $empresa): ?>
                    <option value="<?php echo $empresa['rutemisor']; ?>" <?php echo (isset($usuario['rut_emisor']) && $usuario['rut_emisor'] == $empresa['rutemisor']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($empresa['rutemisor']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="loc_emp">Local:</label>
            <select id="loc_emp" name="loc_emp" required>
                <option value="">Seleccione un local</option>
                <?php foreach ($locales as $local): ?>
                    <option value="<?php echo $local['codlocal']; ?>" <?php echo (isset($usuario['loc_emp']) && $usuario['loc_emp'] == $local['codlocal']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($local['codlocal']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit"><?php echo $id ? 'Actualizar' : 'Crear'; ?></button>
            <button type="button" class="cancel-button" onclick="window.close();">Cancelar</button>
        </form>
    </div>
</body>
</html>