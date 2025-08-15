<?php

// Conectar a la base de datos
	$user="tuinvent_opc";  
	$password="Mp52523232!";
	$host="www.tuinventario360.cl"; 
	$database="tuinvent_inventario";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Obtener el id de inventario desde la solicitud GET
$idinventario = isset($_GET['idinventario']) ? (int)$_GET['idinventario'] : 0;

if ($idinventario > 0) {
    // Consulta para obtener los usuarios que no están en auditores para el inventario seleccionado
    $usuarios_sql = "SELECT u.id, u.nombre 
                     FROM users u 
                     WHERE u.id NOT IN (SELECT a.idusuario FROM auditores a WHERE a.idinventario = ?)";
    $stmt = $mysqli->prepare($usuarios_sql);
    $stmt->bind_param('i', $idinventario);
    $stmt->execute();
    $result_usuarios = $stmt->get_result();

    // Generar las opciones del select
    if ($result_usuarios->num_rows > 0) {
        while ($row = $result_usuarios->fetch_assoc()) {
            echo '<option value="' . $row['id'] . '">' . $row['id'] . ' - ' . htmlspecialchars($row['nombre']) . '</option>';
        }
    } else {
        echo '<option value="">No hay usuarios disponibles</option>';
    }
} else {
    echo '<option value="">Inventario no válido</option>';
}

$mysqli->close();
?>
