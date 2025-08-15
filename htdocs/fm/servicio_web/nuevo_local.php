<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

session_start();
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$perfil=$_SESSION['datos_sesion']['perfil'];

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Verificar si se está editando un registro
$editar = isset($_GET['id']);
$codlocal = $editar ? $_GET['id'] : null;

// Inicializar variables para el formulario
$nombre = $direccion = $ciudad = $comuna = $celular = $email = '';
$numlocal = 0; // Variable para almacenar el número de local

// Si se está editando, cargar los datos del registro
if ($editar) {
    $sql = "SELECT * FROM locales WHERE codlocal = $codlocal AND rut_emi = '$rut_emis'";
    $result = $mysqli->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nombre = $row['nombre']; // Obtener el nombre
        $direccion = $row['direccion'];
        $ciudad = $row['ciudad'];
        $comuna = $row['comuna'];
        $celular = $row['celular'];
        $email = $row['email'];
        $numlocal = $row['numlocal']; // Obtener el numlocal actual
    } else {
        die("Registro no encontrado.");
    }
}

// Procesar el formulario al enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre']; // Obtener el nombre del formulario
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $comuna = $_POST['comuna'];
    $celular = $_POST['celular'];
    $email = $_POST['email'];

    if ($editar) {
        // Actualizar registro existente
        $sql = "UPDATE locales SET 
                nombre = '$nombre', 
                direccion = '$direccion', 
                ciudad = '$ciudad', 
                comuna = '$comuna', 
                celular = '$celular', 
                email = '$email' 
                WHERE codlocal = $codlocal AND rut_emi = '$rut_emis'";
    } else {
        // Obtener el último numlocal para el rut_emi
        $sql_last_numlocal = "SELECT MAX(numlocal) as last_numlocal FROM locales WHERE rut_emi = '$rut_emis'";
        $result_last_numlocal = $mysqli->query($sql_last_numlocal);
        $row_last_numlocal = $result_last_numlocal->fetch_assoc();
        $last_numlocal = $row_last_numlocal['last_numlocal'];

        // Incrementar el último numlocal en 1
        $numlocal = $last_numlocal + 1;

        // Insertar nuevo registro
        $sql = "INSERT INTO locales (rut_emi, numlocal, nombre, direccion, ciudad, comuna, celular, email, borrado) 
                VALUES ('$rut_emis', $numlocal, '$nombre', '$direccion', '$ciudad', '$comuna', '$celular', '$email', '0')";
    }

    if ($mysqli->query($sql) === TRUE) {
        echo "<script>alert('Registro guardado correctamente.'); window.opener.location.reload(); window.close();</script>";
    } else {
        echo "<script>alert('Error al guardar el registro: " . $mysqli->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editar ? 'Editar Local' : 'Nuevo Local'; ?></title>
    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #F9F9F9; padding: 20px; }
        .form-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        .form-label { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="text-center"><?php echo $editar ? 'Editar Local' : 'Nuevo Local'; ?></h2>
            <form method="POST">
                <?php if (!$editar): ?>
                    <div class="mb-3">
                        <label for="numlocal" class="form-label">N° Local</label>
                        <input type="text" class="form-control" id="numlocal" name="numlocal" value="<?php echo $numlocal; ?>" readonly>
                    </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($direccion); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?php echo htmlspecialchars($ciudad); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="comuna" class="form-label">Comuna</label>
                    <input type="text" class="form-control" id="comuna" name="comuna" value="<?php echo htmlspecialchars($comuna); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="celular" class="form-label">Celular</label>
                    <input type="text" class="form-control" id="celular" name="celular" value="<?php echo htmlspecialchars($celular); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" onclick="window.close();">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>