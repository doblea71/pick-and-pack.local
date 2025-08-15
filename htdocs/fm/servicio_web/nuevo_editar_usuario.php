<?php
header('Content-type: text/html; charset=utf-8');
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

session_start();
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Verificar si se está editando un registro
$editar = isset($_GET['id']);
$id = $editar ? intval($_GET['id']) : null;

// Inicializar variables para el formulario
$username = $nombre = $correo = $celphone = '';
$perfil = $locEmp = $estado = 0;

// Si se está editando, cargar los datos del registro
if ($editar) {
    $sql = "
        SELECT * 
        FROM users 
        WHERE 
            id = $id AND 
            rut_emisor = '$rut_emis' AND 
            loc_emp = $loc_emp
    ";
    $result = $mysqli->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $username = $row['username'];
        $nombre = $row['nombre'];
        $alias = $row['alias'];
        $correo = $row['correo'];
        $celphone = $row['celphone'];
        $perfil = $row['perfil'];
        $locEmp = $row['loc_emp'];
        $estado = $row['estado'];
    } else {
        die("Registro no encontrado.");
    }
}

// Obtener perfiles desde la tabla perfiles
$sql_perfiles = "
    SELECT 
        id_perfil, 
        nombre_perfil 
    FROM 
        perfiles
";
$result_perfiles = $mysqli->query($sql_perfiles);
$perfiles = [];
while ($row = $result_perfiles->fetch_assoc()) {
    $perfiles[] = $row;
}

// Obtener locales desde la tabla locales
$sql_locales = "
    SELECT 
        numlocal, 
        nombre 
    FROM 
        locales 
    WHERE 
        rut_emi = '$rut_emis' 
";
$result_locales = $mysqli->query($sql_locales);
$locales = [];
while ($row = $result_locales->fetch_assoc()) {
    $locales[] = $row;
}

// Procesar el formulario al enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $nombre = $_POST['nombre'];
    $alias = $_POST['alias'];
    $correo = $_POST['correo'];
    $celphone = $_POST['celphone'];
    $perfil = intval($_POST['perfil']);
    $locEmp = intval($_POST['locEmp']);
    $estado = intval($_POST['estado']);
    $password = $_POST['password']; // Nueva contraseña (opcional)

    // Si se proporciona una nueva contraseña, generar un hash
    $password_hash = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

    if ($editar) {
        // Actualizar registro existente
        $sql = "UPDATE users SET 
                username = '$username', 
                nombre = '$nombre', 
                correo = '$correo', 
                celphone = '$celphone', 
                perfil = $perfil, 
                alias = '$alias', 
                loc_emp = $locEmp, 
                estado = $estado";

        // Si se proporcionó una nueva contraseña, actualizarla
        if ($password_hash) {
            $sql .= ", password = '$password_hash'";
        }

        $sql .= " WHERE id = $id AND rut_emisor = '$rut_emis' AND loc_emp = $loc_emp";
    } else {
        // Insertar nuevo registro (la contraseña es obligatoria)
        if (empty($password)) {
            echo "<script>alert('La contraseña es obligatoria para nuevos usuarios.');</script>";
        } else {
            $sql = "INSERT INTO users (rut_emisor, loc_emp, username, password, nombre, correo, celphone, perfil, estado, alias ) 
                    VALUES ('$rut_emis', $locEmp, '$username', '$password_hash', '$nombre', '$correo', '$celphone', $perfil, $estado, '$alias')";
        }
    }

    if ($mysqli->query($sql)) {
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
    <title><?php echo $editar ? 'Editar Usuario' : 'Nuevo Usuario'; ?></title>
    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script>
		window.onkeydown = function(event) {
			if (event.key === "Escape") {
				window.close(); 
			}
		};
	</script>		
    <style>
        body { background-color: #F9F9F9; padding: 20px; }
        .form-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        .form-label { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="text-center"><?php echo $editar ? 'Editar Usuario' : 'Nuevo Usuario'; ?></h2>
            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Nueva Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Dejar vacío para no cambiar">
                </div>
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="nombre" class="form-label">Alias</label>
                    <input type="text" class="form-control" id="alias" name="alias" value="<?php echo htmlspecialchars($alias); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" class="form-control" id="correo" name="correo" value="<?php echo htmlspecialchars($correo); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="celphone" class="form-label">Celular</label>
                    <input type="text" class="form-control" id="celphone" name="celphone" value="<?php echo htmlspecialchars($celphone); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="perfil" class="form-label">Perfil</label>
                    <select class="form-control" id="perfil" name="perfil" required>
                        <?php foreach ($perfiles as $perfil_option): ?>
                            <option value="<?php echo $perfil_option['id_perfil']; ?>" <?php echo $perfil == $perfil_option['id_perfil'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($perfil_option['nombre_perfil']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="locEmp" class="form-label">Local</label>
                    <select class="form-control" id="locEmp" name="locEmp" required>
                        <?php foreach ($locales as $local): ?>
                            <option value="<?php echo $local['numlocal']; ?>" <?php echo $locEmp == $local['numlocal'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($local['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-control" id="estado" name="estado" required>
                        <option value="1" <?php echo $estado == 1 ? 'selected' : ''; ?>>Activo</option>
                        <option value="0" <?php echo $estado == 0 ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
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