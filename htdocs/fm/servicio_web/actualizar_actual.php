<?php
    header('Content-Type: application/json');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    // Validar y sanitizar los datos de entrada
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $actual = filter_input(INPUT_POST, 'actual', FILTER_VALIDATE_INT);

    if (!$id || $actual === false) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        exit;
    }

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $mysqli->connect_error]);
        exit;
    }

    // Obtener los valores de inicio y fin para validación
    $sqlVerificar = "SELECT inicio, fin FROM sii_folios WHERE id = ?";
    $stmt = $mysqli->prepare($sqlVerificar);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Validar que el nuevo valor esté dentro del rango permitido
    if ($actual < $row['inicio']) {
        echo json_encode(['success' => false, 'message' => 'El valor no puede ser menor que el inicio ('.$row['inicio'].')']);
        exit;
    }

    if ($actual > $row['fin']) {
        echo json_encode(['success' => false, 'message' => 'El valor no puede ser mayor que el fin ('.$row['fin'].')']);
        exit;
    }

    // Actualizar el valor
    $sqlActualizar = "UPDATE sii_folios SET actual = ? WHERE id = ?";
    $stmt = $mysqli->prepare($sqlActualizar);
    $stmt->bind_param("ii", $actual, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $stmt->error]);
    }

    $stmt->close();
    $mysqli->close();
?>