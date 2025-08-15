<?php
$servername = "localhost";
$username = "root";
$password = "mp5252";
$dbname = "joomla";

$username="tuinvent_opc";  
$password="Mp52523232!";
$servername="www.tuinventario360.cl"; 
$dbname="tuinvent_inventario";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>