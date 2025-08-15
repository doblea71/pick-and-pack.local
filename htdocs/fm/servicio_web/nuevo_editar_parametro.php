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
$id_parametro = $editar ? intval($_GET['id']) : null;

// Inicializar variables para el formulario
$nombre = $descripcion = $valor = $tipo = '';
$estado = 0;

// Si se está editando, cargar los datos del registro
if ($editar) {
    $sql = "SELECT * FROM parametros_fm WHERE id_parametro = $id_parametro AND rutemisor = '$rut_emis' AND codlocal = $loc_emp";
    $result = $mysqli->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nombre = $row['nombre'];
        $descripcion = $row['descripcion'];
        $valor = $row['valor'];
        $tipo = $row['tipo'];
        $estado = $row['estado'];
    } else {
        die("Registro no encontrado.");
    }
}

// Procesar el formulario al enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $descripcion = htmlspecialchars($_POST['descripcion']);
    $valor = htmlspecialchars($_POST['valor']);
    $tipo = htmlspecialchars($_POST['tipo']);
    $estado = intval($_POST['estado']);

    if ($editar) {
        // Actualizar registro existente
        $sql = "UPDATE parametros_fm SET 
                nombre = '$nombre', 
                descripcion = '$descripcion', 
                valor = '$valor', 
                tipo = '$tipo', 
                estado = $estado 
                WHERE id_parametro = $id_parametro AND rutemisor = '$rut_emis' AND codlocal = $loc_emp";
    } else {
        // Insertar nuevo registro
        $sql = "INSERT INTO parametros_fm (rutemisor, codlocal, nombre, descripcion, valor, tipo, estado) 
                VALUES ('$rut_emis', $loc_emp, '$nombre', '$descripcion', '$valor', '$tipo', $estado)";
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
    <title><?php echo $editar ? 'Editar Parámetro' : 'Nuevo Parámetro'; ?></title>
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
            <h2 class="text-center"><?php echo $editar ? 'Editar Parámetro' : 'Nuevo Parámetro'; ?></h2>
            <form method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?php echo htmlspecialchars($descripcion); ?>">
                </div>
                <div class="mb-3">
                    <label for="valor" class="form-label">Valor</label>
                    <input type="text" class="form-control" id="valor" name="valor" value="<?php echo htmlspecialchars($valor); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <input type="text" class="form-control" id="tipo" name="tipo" value="<?php echo htmlspecialchars($tipo); ?>" required>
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

