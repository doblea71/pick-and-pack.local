<?php

    header('Content-Type: application/json');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    // Validaciones de seguridad
    session_start();
    $rutemisor = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_actual = $_SESSION['datos_sesion']['loc_emp'];

    $conn = new mysqli( $Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f );

    // Configuración de ejemplo - verifica que estos nombres coincidan con tu JavaScript
    $config = [
        'restaFactura' => buscarParametro($conn, $rutemisor, $loc_actual, 'emitefactura', 2) == 1,
        'restaBoleta' => buscarParametro($conn, $rutemisor, $loc_actual, 'emiteboleta', 2) == 1,
        'restaGuia' => buscarParametro($conn, $rutemisor, $loc_actual, 'emiteguia', 2) == 1,
        'restaPedido' => buscarParametro($conn, $rutemisor, $loc_actual, 'emitepedido', 2) == 1,
        'sumaNotaCredito' => buscarParametro($conn, $rutemisor, $loc_actual, 'notacredito', 2) == 1
    ];

    echo json_encode($config);
    exit;

    function buscarParametro( $conn, $rutemisor, $local, $parametro, $cual ) {
        $sql = "
            SELECT * 
            FROM parametros_fm 
            WHERE 
                rutemisor = ? AND 
                codlocal = ? AND 
                nombre = ?
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param( "sis", $rutemisor, $local, $parametro );
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ( $cual == 1 ) {
            return $row['valor'];
        }
        if ( $cual == 2 ) {
            return $row['estado'];
        }

    }

?>