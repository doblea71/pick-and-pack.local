<?php
// Configuración de la conexión a la base de datos

	$user="tuinvent_opc";  
	$pass="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$dbname="tuinvent_inventario";

$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Crear un usuario
function crearUsuario($username, $password, $tipouser, $nombre, $correo, $celphone) {
    global $conn;
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (username, password, tipouser, nombre, correo, celphone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $hashed_password, $tipouser, $nombre, $correo, $celphone);
    
    if ($stmt->execute()) {
        echo "Usuario creado con éxito.";
    } else {
        echo "Error al crear usuario: " . $stmt->error;
    }
    $stmt->close();
}

// Buscar un usuario por ID
function buscarUsuario($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}

// Modificar un usuario
function modificarUsuario($id, $username, $password, $tipouser, $nombre, $correo, $celphone) {
    global $conn;

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET username=?, password=?, tipouser=?, nombre=?, correo=?, celphone=? WHERE id=?");
    $stmt->bind_param("ssssssi", $username, $hashed_password, $tipouser, $nombre, $correo, $celphone, $id);
    
    if ($stmt->execute()) {
        echo "Usuario modificado con éxito.";
    } else {
        echo "Error al modificar usuario: " . $stmt->error;
    }
    $stmt->close();
}

// Eliminar un usuario
function eliminarUsuario($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "Usuario eliminado con éxito.";
    } else {
        echo "Error al eliminar usuario: " . $stmt->error;
    }
    $stmt->close();
}

// Variables para almacenar los datos del usuario a buscar
$usuario = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'create') {
        crearUsuario($_POST['username'], $_POST['password'], $_POST['tipouser'], $_POST['nombre'], $_POST['correo'], $_POST['celphone']);
    } elseif ($action == 'update') {
        modificarUsuario($_POST['id'], $_POST['username'], $_POST['password'], $_POST['tipouser'], $_POST['nombre'], $_POST['correo'], $_POST['celphone']);
    } elseif ($action == 'delete') {
        eliminarUsuario($_POST['id']);
    } elseif ($action == 'search') {
        $usuario = buscarUsuario($_POST['id']);
        if (!$usuario) {
            echo "No se encontró un usuario con el ID " . $_POST['id'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Usuarios</title>
</head>
<body>
    <h1>Administración de Usuarios</h1>

    <!-- Formulario para crear un nuevo usuario -->
    <h2>Crear Usuario</h2>
    <form method="POST">
        <input type="hidden" name="action" value="create">
        <label>Username: <input type="text" name="username" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <label>Tipo de Usuario: <input type="text" name="tipouser" required></label><br>
        <label>Nombre: <input type="text" name="nombre" required></label><br>
        <label>Correo: <input type="email" name="correo" required></label><br>
        <label>Celular: <input type="text" name="celphone" required></label><br>
        <button type="submit">Crear Usuario</button>
    </form>

    <!-- Formulario para buscar y modificar un usuario -->
    <h2>Modificar Usuario</h2>
    <!-- Formulario para buscar usuario por ID -->
    <form method="POST">
        <input type="hidden" name="action" value="search">
        <label>ID: <input type="number" name="id" required></label><br>
        <button type="submit">Buscar Usuario</button>
    </form>

    <!-- Solo mostrar el formulario de modificación si el usuario fue encontrado -->
    <?php if ($usuario): ?>
        <h3>Modificar los datos del usuario</h3>
        <form method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
            <label>Username: <input type="text" name="username" value="<?php echo $usuario['username']; ?>" required></label><br>
            <label>Password: <input type="password" name="password" required></label><br>
            <label>Tipo de Usuario: <input type="text" name="tipouser" value="<?php echo $usuario['tipouser']; ?>" required></label><br>
            <label>Nombre: <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required></label><br>
            <label>Correo: <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>" required></label><br>
            <label>Celular: <input type="text" name="celphone" value="<?php echo $usuario['celphone']; ?>" required></label><br>
            <button type="submit">Modificar Usuario</button>
        </form>
    <?php endif; ?>

    <!-- Formulario para eliminar un usuario existente -->
    <h2>Eliminar Usuario</h2>
    <form method="POST">
        <input type="hidden" name="action" value="delete">
        <label>ID: <input type="number" name="id" required></label><br>
        <button type="submit">Eliminar Usuario</button>
    </form>

</body>
</html>
