<?php

    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
    $RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];

    $rut_cli=limpiarRut($rut_emis);

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    $id = $_POST['id'];
    $result = mysqli_query($conn, "SELECT direccion, localidad AS comuna, localidad, girocliente, email, telefono FROM clientes_$rut_cli WHERE codcliente = '$id'");
    $cliente = mysqli_fetch_assoc($result);
    echo json_encode($cliente);

    function limpiarRut($rut) {
        // Eliminar puntos y guion
        $rut = preg_replace('/[.\-]/', '', $rut);
        // Eliminar el último carácter (dígito verificador)
        return substr($rut, 0, -1);
    }

?>