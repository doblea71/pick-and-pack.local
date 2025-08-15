<?php
header('Content-type: text/html; charset=utf-8');
include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

session_start();
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
$ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
$RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];

$rut_cli=limpiarRut($rut_emis);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $nif = $_POST['nif'];
    $direccion = $_POST['direccion'];
    $localidad = $_POST['localidad'];
    $giro = $_POST['giro'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    
    mysqli_query($conn, "INSERT INTO clientes_$rut_cli (nombre, nif, direccion, localidad, girocliente, email, telefono) VALUES ('$nombre', '$nif', '$direccion', '$localidad', '$giro', '$email', '$telefono')");
    echo "<script>window.close();</script>";
}

function limpiarRut($rut) {
    // Eliminar puntos y guion
    $rut = preg_replace('/[.\-]/', '', $rut);
    // Eliminar el último carácter (dígito verificador)
    return substr($rut, 0, -1);
}
?>