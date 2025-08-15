<?php
    header('Content-Type: application/json');
    include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);

	if ( $loc_emp>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$loc_emp; } else { $tab_articulos = 'articulos_'.$rut_cli; }

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    // Verificar conexión
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Error de conexión: '.$conn->connect_error]));
		}

    // Obtener código de pedido
    $codPedido = isset($_POST['codpedido']) ? intval($_POST['codpedido']) : 0;

    if ($codPedido <= 0) {
        echo json_encode(['success' => false, 'message' => 'Número de pedido inválido']);
        exit;
    }

    // Obtener datos del pedido
    $pedido = [];
    $sqlPedido = "SELECT * FROM pedidos_$rut_cli WHERE codpedido = ? AND borrado = '0'";
    $stmt = $conn->prepare($sqlPedido);
    $stmt->bind_param("i", $codPedido);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Pedido no encontrado']);
        exit;
    }

    $pedido = $result->fetch_assoc();

    // Obtener datos COMPLETOS del cliente
    $sqlCliente = "SELECT 
        c.codcliente, 
        c.nif AS rut, 
        c.nombre AS razon_social, 
        c.girocliente AS giro,
        c.direccion,
        c.localidad AS comuna,
        c.codprovincia AS ciudad,
        c.email,
        c.movil AS celular
        FROM clientes_$rut_cli c 
        WHERE c.codcliente = ?
    ";

    $sqlCliente = "SELECT 
        c.codcliente, 
        c.nif AS rut, 
        c.nombre AS razon_social, 
        c.girocliente AS giro,
        d.direccion AS direccion,
        d.dirlocalidad AS ciudad,
        d.dircodprovincia AS comuna,
        c.email,
        c.movil AS celular
        FROM clientes_$rut_cli c 
        LEFT JOIN direcciones_$rut_cli d ON c.codcliente = d.codcliente AND d.borrado = '0'
        WHERE c.codcliente = ?
    ";
    $stmt = $conn->prepare($sqlCliente);
    $stmt->bind_param("i", $pedido['codcliente']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Cliente no encontrado']);
        exit;
    }
    $cliente = $result->fetch_assoc();

    $sql = "SELECT pl.*, 
                   a.referencia, 
                   a.descripcion, 
                   a.codigobarras,
                   a.precio_almacen,
                   a.precio_pvp,
                   a.precio_cataiva,
                   pl.cantidad as cantidad,
                   pl.pre_iva as precio_iva,
                   pl.precio as precio
            FROM pedidolinea_$rut_cli pl
            LEFT JOIN $tab_articulos a ON pl.codigo = a.codarticulo
            WHERE pl.codpedido = ?
    ";
    $detalle = [];
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $codPedido);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $detalle[] = [                                      
            "id" => $row['codigo'],                         
            "nombre" => $row['descripcion'],
            "sku" => $row['referencia'],
            "codigo" => $row['codigobarras'],
            "precio" => $row['precio_iva'],
            "precio2" => $row['precio_iva'],
            "precio3" => $row['precio_iva'],
            "cantidad" => $row['cantidad']
        ];
    }    

    // Formatear respuesta
    echo json_encode([
        'success' => true,
        'pedido' => $pedido,
        'cliente' => $cliente,
        'detalle' => $detalle
    ]);

    $conn->close();
?>