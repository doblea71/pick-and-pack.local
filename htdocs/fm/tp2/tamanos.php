<?php 

include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
if ($mysqli->connect_error) {
    die("Error en la conexión: " . $mysqli->connect_error);
}

$consulta = "SELECT * FROM dispositivos WHERE predeterminado=1";
$result = $mysqli->query($consulta);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $ancho_boton_n = $row["ancho_boton_n"];
    $alto_boton_n = $row["alto_boton_n"];
    $tamano_letra_boton_n = $row["tamano_letra_boton_n"];
    $ancho_boton = $row["ancho_boton"];
    $alto_boton = $row["alto_boton"];
    $tamano_letra_boton = $row["tamano_letra_boton"];
    $tamano_letra_tabla = $row["tamano_letra_tabla"];
    $ancho_icono = $row["ancho_icono"];
    $alto_icono = $row["alto_icono"];
} else {
    $tamano_letra_boton_n = 30;
    $ancho_boton_n = 75;
    $alto_boton_n = 70;
    $ancho_boton = 70;
    $alto_boton = 70;
    $tamano_letra_boton = 30;
    $tamano_letra_tabla = 45;
    $ancho_icono = 40;
    $alto_icono = 40;
}

$mysqli->close();
?>
