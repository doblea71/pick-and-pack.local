<?php

header('Content-type: text/html; charset=utf-8');
include ( dirname($_SERVER['DOCUMENT_ROOT'])."/conectar_ir.php" );

$mysqli = new mysqli( $Servidor_j, $Usuario_j, $Password_j, $BaseDeDatos_j );

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$idzona = isset($_GET['id']) ? $_GET['id'] : null;
$zona = null;

if ($idzona) {
    // Consultar los datos de la zona para editar
    $sql = "SELECT * FROM zonas WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $idzona);
    $stmt->execute();
    $result = $stmt->get_result();
    $zona = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idusuario = $_POST['idusuarioint'];
    $idinventario = $_POST['idinventario'];
    $codcliente = $_POST['cdclientes'];
    $codlocal = $_POST['cdlocal'];
    $totalzona = $_POST['totalzona'];
    $fecha = $_POST['fecha'];
    $estado = $_POST['estado'];

    if ($idzona) {
        // Actualizar zona existente
        $sql = "UPDATE zonas SET idusuario = ?, idinventario = ?, codcliente = ?, codlocal = ?, totalzona = ?, fecha = ?, estado = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('iiiiisii', $idusuario, $idinventario, $codcliente, $codlocal, $totalzona, $fecha, $estado, $idzona);
    } else {
        // Insertar nueva zona
        $sql = "INSERT INTO zonas (idusuario, idinventario, codcliente, codlocal, totalzona, fecha, estado) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('iiiiisi', $idusuario, $idinventario, $codcliente, $codlocal, $totalzona, $fecha, $estado);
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
    <title><?php echo $idzona ? 'Editar Zona' : 'Nueva Zona'; ?></title>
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
        <h2><?php echo $idzona ? 'Editar Zona' : 'Nueva Zona'; ?></h2>

        <form action="" method="POST">
			<?php
				$idusuarioint=$zona['idusuario'];
				$clientes_sql = " SELECT * FROM users WHERE id=$idusuarioint ";
				$result_clientes = $mysqli->query($clientes_sql);
				if ($result_clientes->num_rows > 0) {
					$rowa = $result_clientes->fetch_assoc();
					$username=$rowa['username'];
				} else {
					$username='Sin usuario';
				}
			?>
            <label for="idusuario">Usuario:</label>
            <input readonly type="text" id="idusuario" name="idusuario" value="<?php echo $username; ?>" >

            <label for="idinventario">ID Inventario:</label>
            <input readonly type="number" id="idinventario" name="idinventario" value="<?php echo $zona ? htmlspecialchars($zona['idinventario']) : ''; ?>" required>

			<?php
				$cdclientes=$zona['codcliente'];
				$codlocal=$zona['codlocal'];
				$clientes_sql = " SELECT * FROM clientes WHERE codcliente=$cdclientes ";
				$result_clientes = $mysqli->query($clientes_sql);
				if ($result_clientes->num_rows > 0) {
					$rowa = $result_clientes->fetch_assoc();
					$nomcliente=$rowa['nombre'];
				} else {
					$nomcliente='Sin cliente';
				}
			?>

            <label for="codcliente">Cliente:</label>
            <input readonly type="text" id="codcliente" name="codcliente" value="<?php echo $nomcliente; ?>" required>

			<?php
				$cdclientes=$zona['codcliente'];
				$codlocal=$zona['codlocal'];
				$clientes_sql = " SELECT * FROM locales WHERE codcliente=$cdclientes and codlocal=$codlocal ";
				$result_clientes = $mysqli->query($clientes_sql);
				if ($result_clientes->num_rows > 0) {
					$rowa = $result_clientes->fetch_assoc();
					$local=$rowa['nombrelocal'];
				} else {
					$local='Sin local';
				}
			?>
            <label for="codlocal">Local:</label>
            <input readonly type="text" id="codlocal" name="codlocal" value="<?php echo $local; ?>" required>

            <label for="totalzona">Total Zonas:</label>
            <input readonly type="number" id="totalzona" name="totalzona" value="<?php echo $zona ? htmlspecialchars($zona['totalzona']) : ''; ?>" required>

            <label for="fecha">Fecha:</label>
            <input readonly type="date" id="fecha" name="fecha" value="<?php echo $zona ? htmlspecialchars($zona['fecha']) : ''; ?>" required>

            <label for="estado">Estado:</label>
            <select id="estado" name="estado" required>
                <option value="1" <?php echo ($zona && $zona['estado'] == 1) ? 'selected' : ''; ?>>Abierta</option>
                <option value="2" <?php echo ($zona && $zona['estado'] == 2) ? 'selected' : ''; ?>>Cerrada</option>
            </select>
            <input type="hidden" id="idusuarioint" name="idusuarioint" value="<?php echo $idusuarioint; ?>" >
            <input type="hidden" id="cdclientes" name="cdclientes" value="<?php echo $cdclientes; ?>" >
            <input type="hidden" id="cdlocal" name="cdlocal" value="<?php echo $codlocal; ?>" >
	</div>
	<div class="form-container">
            <button type="submit"><?php echo $idzona ? 'Actualizar Zona' : 'Crear Zona'; ?></button>
            <button type="button" class="cancel-button" onclick="closeWindow()">Cancelar</button>
    </div>
		</form>
</body>
</html>
