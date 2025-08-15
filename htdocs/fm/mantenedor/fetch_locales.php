<?php
	$username = "tuinvent_opc";  
	$password = "Mp52523232!";
	$host = "www.tuinventario360.cl"; 
	$dbname = "tuinvent_inventario";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $idcliente = $_GET['idcliente'];
    $stmt = $pdo->prepare("SELECT codlocal, nombrelocal FROM locales WHERE codcliente = ? AND borrado = '0'");
    $stmt->execute([$idcliente]);
    $locales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($locales);
} catch (PDOException $e) {
    echo json_encode([]);
}
?>
