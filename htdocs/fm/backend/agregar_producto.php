<?php
header('Content-type: text/html; charset=utf-8');
include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

$codigo = $_POST['codigo'];
$result = mysqli_query($conn, "SELECT * FROM articulos WHERE referencia = '$codigo'");
if ($row = mysqli_fetch_assoc($result)) {
    $precio = number_format($row['precio_tienda'], 0, '', '.');
    echo "<tr data-id='{$row['codarticulo']}' data-precio='{$row['precio_tienda']}'>
            <td>{$row['descripcion']}</td>
            <td><input type='number' class='form-control cantidad' value='1' min='1' step='1'></td>
            <td>\${$precio}</td>
            <td class='subtotal'>\${$precio}</td>
            <td><button type='button' class='btn btn-danger eliminar-producto'>X</button></td>
          </tr>";
}
?>