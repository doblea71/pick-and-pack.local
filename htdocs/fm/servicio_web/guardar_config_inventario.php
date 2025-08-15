<?php

    header('Content-Type: application/json');
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
		header("Location: login.php");
		exit;
	}

    $rutemisor = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_actual = $_SESSION['datos_sesion']['loc_emp'];

    $conn = new mysqli( $Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f );

    $factura = isset($_POST['restaFactura']) && $_POST['restaFactura'] === 'on' ? 1 : 0;
    $boleta = isset($_POST['restaBoleta']) && $_POST['restaBoleta'] === 'on' ? 1 : 0;
    $guia = isset($_POST['restaGuia']) && $_POST['restaGuia'] === 'on' ? 1 : 0;
    $pedido = isset($_POST['restaPedido']) && $_POST['restaPedido'] === 'on' ? 1 : 0;
    $ncredito = isset($_POST['sumaNotaCredito']) && $_POST['sumaNotaCredito'] === 'on' ? 1 : 0;

    guardarParametro($conn, $rutemisor, $loc_actual, 'emitefactura', 'RESTA inventario x factura ingresada o modificada', $factura);
    guardarParametro($conn, $rutemisor, $loc_actual, 'emiteboleta', 'RESTA inventario x boleta ingresada', $boleta);
    guardarParametro($conn, $rutemisor, $loc_actual, 'emiteguia', 'RESTA inventario x guia ingresada o modificada', $guia );
    guardarParametro($conn, $rutemisor, $loc_actual, 'emitepedido', 'RESTA inventario x pedido ingresado en Toma Pedido', $pedido);
    guardarParametro($conn, $rutemisor, $loc_actual, 'notacredito', 'SUMA inventario x Nota de credito ingresada', $ncredito);

    echo json_encode(['success' => true, 'message' => 'Configuración guardada']);

    $conn->close();

    function guardarParametro( $conn, $rutemisor, $codlocal, $nombre, $descripcion, $estado ) {

        $rutemisor = formatearRUT($rutemisor);

        $sql = "
            SELECT id_parametro 
            FROM parametros_fm 
            WHERE 
                rutemisor = '$rutemisor' AND 
                codlocal = $codlocal  AND 
                nombre = '$nombre'
        ";
        $stmt = $conn->query($sql);

        if ($stmt->num_rows > 0) {

            $sql = "
                UPDATE parametros_fm 
                SET valor = $estado, estado = $estado, descripcion = '$descripcion' 
                WHERE 
                    rutemisor = '$rutemisor' AND 
                    codlocal = $codlocal AND 
                    nombre = '$nombre' 
            ";
            $stmt = $conn->query($sql);

        } else {

            $sql = "
                INSERT INTO parametros_fm 
                ( rutemisor, codlocal, nombre, descripcion, valor, estado, tipo) 
                VALUES ( '$rutemisor', $codlocal, '$nombre', '$descripcion', $estado, $estado, 'texto' )
            ";
            $stmt = $conn->query($sql);

        }

        return 1;
    }

    function formatearRUT($rut) {
        // Eliminar puntos, comas y espacios
        $rut = str_replace(['.', ',', ' '], '', $rut);
    
        // Asegurarse de que el RUT tenga el formato correcto (99999999-9)
        if (strpos($rut, '-') === false) {
            // Si no tiene guion, agregar el guion antes del último carácter
            $rut = substr($rut, 0, -1) . '-' . substr($rut, -1);
        }
    
        return $rut;
    }

?>