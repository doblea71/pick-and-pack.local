<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Recibir parámetros
    $tabla = $_GET['tabla'] ?? '';
    $rutempresa = $_GET['rut'] ?? '';

    // Leer datos
    $input = file_get_contents("php://input");
    if (!$input) {
        http_response_code(400);
        die("No se recibieron datos.");
    }

    $data = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        die("JSON inválido: " . json_last_error_msg());
    }

    // Conectar a la BD del hosting
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    $tabla_ped = "pedidos_$rutempresa";
    $tabla_lin = "pedidolinea_$rutempresa";

    $map_codpedido = []; // codpedido_local => codpedido_hosting

    // Insertar pedidos (sin codpedido, usar autoincremental)
    foreach ($data['pedidos'] as $pedido) {
        $codpedido_local = $pedido['codpedido'];
        unset($pedido['codpedido']); // dejar que MySQL lo genere

        $cols = implode(",", array_keys($pedido));
        $vals = implode(",", array_map(function($v) use ($conn) {
            return "'" . $conn->real_escape_string($v) . "'";
        }, array_values($pedido)));

        $sql = "INSERT INTO $tabla_ped ($cols) VALUES ($vals)";
        if ($conn->query($sql)) {
            $codpedido_nuevo = $conn->insert_id;
            $map_codpedido[$codpedido_local] = $codpedido_nuevo;
            echo "✅ Pedido local $codpedido_local insertado con nuevo codpedido $codpedido_nuevo<br>";
        } else {
            echo "❌ Error al insertar pedido local $codpedido_local: " . $conn->error . "<br>";
        }
    }

    // Insertar líneas (ajustando codpedido)
    foreach ($data['lineas'] as $linea) {
        $codpedido_local = $linea['codpedido'];
        
        if (!isset($map_codpedido[$codpedido_local])) {
            echo "⚠️ No se encontró codpedido mapeado para línea del pedido $codpedido_local<br>";
            continue;
        }

        $linea['codpedido'] = $map_codpedido[$codpedido_local]; // reemplazar por el nuevo
        unset($linea['numlinea']); // dejar que MySQL lo genere también

        $cols = implode(",", array_keys($linea));
        $vals = implode(",", array_map(function($v) use ($conn) {
            return "'" . $conn->real_escape_string($v) . "'";
        }, array_values($linea)));

        $sql = "INSERT INTO $tabla_lin ($cols) VALUES ($vals)";
        if ($conn->query($sql)) {
            echo "✅ Línea insertada para pedido nuevo " . $linea['codpedido'] . "<br>";
        } else {
            echo "❌ Error al insertar línea para pedido $codpedido_local: " . $conn->error . "<br>";
        }
    }

    $conn->close();
    echo "<br>🟢 Sincronización completada.";

?>
