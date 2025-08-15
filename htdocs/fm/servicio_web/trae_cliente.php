<?php
    header('Content-Type: application/json; charset=utf-8');
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
    $RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];
    
    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codcliente'])) {
        $codcliente = intval($_POST['codcliente']);
        $stmt = $conn->prepare( " SELECT 
            c.codcliente, 
            c.nombre AS nombre, 
            c.nif, 
            d.direccion AS direccion,
            d.dirlocalidad AS localidad,
            d.dircodprovincia AS codprovincia,
            c.email,
            c.movil,
            c.girocliente
            FROM clientes_$rut_cli c 
            LEFT JOIN direcciones_$rut_cli d ON c.codcliente = d.codcliente AND d.borrado = '0'
            WHERE c.codcliente = ?
        " );
        $stmt->bind_param("i", $codcliente);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode(["success" => true, "data" => $row]);
        } else {
            echo json_encode(["success" => false]);
        }

        $stmt->close();
        $conn->close();
    } else {
        echo json_encode(["success" => false]);
    }
?>
