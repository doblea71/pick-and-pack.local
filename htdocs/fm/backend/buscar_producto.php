<?php
    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    $query = isset($_POST['query']) ? trim($_POST['query']) : '';
    $modo_json = isset($_POST['modo']) && $_POST['modo'] == 'json'; // Detecta si viene de ENTER

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];   

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

    include ( "../servicio_web/trae_parametro.php" );
    $verpreciodetalle = paramx( "$rutempresa", $locempresa, 'verpreciodetalle', 'estado' );
    $verpreciomayor = paramx( "$rutempresa", $locempresa, 'verpreciomayor', 'estado' );
    $verprecioembalaje = paramx( "$rutempresa", $locempresa, 'verprecioembalaje', 'estado' );
    $precioenbusqueda = paramx( "$rutempresa", $locempresa, 'precioenbusqueda', 'valor' );

	if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

    $query = mysqli_real_escape_string($conn, $query);

/*
    coniva detalle  es precio_almacen
    coniva mayor    es precio_pvp
    coniva embalaje es precio_cataiva
    neto detalle    es precio_tienda
    neto mayor      es precio_iva
    neto embalaje   es precio_catalogo
*/

    $sql = "SELECT 
                codarticulo, 
                descripcion, 
                codigobarras, 
                referencia, 
                precio_almacen, 
                precio_pvp, 
                precio_cataiva,
                precio_tienda,  
                precio_iva, 
                precio_catalogo,
                unidades_caja,
                stock
            FROM $tab_articulos 
            WHERE
                referencia LIKE '$query%' 
                OR codigobarras LIKE '%$query%' 
                OR descripcion LIKE '%$query%' 
            ORDER BY referencia LIKE '$query%' DESC
            LIMIT 30
    ";
    $result = mysqli_query($conn, $sql);
    $productos = [];

    while ($row = mysqli_fetch_assoc($result)) {

        $codrefere=$row['referencia'];
        $stockpro=obtenerStockProducto( $conn, $rut_cli, $locempresa, $codrefere );

        // ARREGLO PARA PASAR LOS PRECIOS AL PUNTO DE VENTA
        $precioutilizado = $row['precio_almacen'];
        if ( $precioenbusqueda==1 ) { $precioutilizado = $row['precio_almacen']; }
        if ( $precioenbusqueda==2 ) { $precioutilizado = $row['precio_pvp']; }
        if ( $precioenbusqueda==3 ) { $precioutilizado = $row['precio_cataiva']; }

        $producto = [
            "id" => $row['codarticulo'],
            "nombre" => $row['descripcion'],
            "sku" => $row['referencia'],
            "codigo" => $row['codigobarras'],
            "precio" => $precioutilizado,              // Pasamos el precio definido  
            "precio2" => $row['precio_pvp'],           
            "precio3" => $row['precio_cataiva']
        ];

        // ARREGLO PARA MOSTRAR LOS PRECIOS POR PANTALLA
        $pantalla = [
            "id" => $row['codarticulo'],
            "nombre" => $row['descripcion'],
            "sku" => $row['referencia'],
            "codigo" => $row['codigobarras'],
            "precio" => $row['precio_almacen'],
            "precio2" => $row['precio_pvp'],
            "precio3" => $row['precio_cataiva']
        ];

        if ($modo_json) {
            // 🔹 Si la solicitud es por ENTER, solo devuelve JSON
            $productos[] = $producto;
        } else {
            // 🔹 Si es una búsqueda normal, imprime la tabla HTML

            $filaprod = "
                <tr class='producto-item' 
                    data-id='{$row['codarticulo']}'
                    data-nombre='{$row['descripcion']}'
                    data-sku='{$row['referencia']}'
                    data-codigo='{$row['codigobarras']}'
                    data-precio='{$row['precio_almacen']}'
                    data-precio2='{$row['precio_pvp']}'
                    data-precio3='{$row['precio_cataiva']}'>
                    <td>{$row['referencia']}</td>
                    <td>{$row['descripcion']}</td>
                    <td>{$stockpro}</td>
                    <td>{$row['unidades_caja']}</td> ";

                    if ( 'NOEXISTE' != $verpreciodetalle ) {  if ( $verpreciodetalle==1 ) {  $filaprod.= "<td><button class='btn btn-outline-primary btn-sm'>\$" . number_format($pantalla['precio'], 2, ',', '') . "</button></td>";  }     
                    } else {   $filaprod.= "<td><button class='btn btn-outline-primary btn-sm'>\$" . number_format($pantalla['precio'], 2, ',', '') . "</button></td>";  }
 
                    if ( 'NOEXISTE' != $verpreciomayor ) {  if ( $verpreciomayor==1 ) {  $filaprod.= "<td><button class='btn btn-outline-primary btn-sm'>\$" . number_format($pantalla['precio2'], 2, ',', '') . "</button></td>";  }     
                    } else {   $filaprod.= "<td><button class='btn btn-outline-primary btn-sm'>\$" . number_format($pantalla['precio2'], 2, ',', '') . "</button></td>";  }

                    if ( 'NOEXISTE' != $verprecioembalaje ) {  if ( $verprecioembalaje==1 ) {  $filaprod.= "<td><button class='btn btn-outline-primary btn-sm'>\$" . number_format($pantalla['precio3'], 2, ',', '') . "</button></td>";  }     
                    } else {   $filaprod.= "<td><button class='btn btn-outline-primary btn-sm'>\$" . number_format($pantalla['precio3'], 2, ',', '') . "</button></td>";  }

                    $filaprod.= "
                </tr>
            ";
            $productos[] = $filaprod;
        }
    }

    // 🔹 Si la solicitud es JSON (ENTER), devolver JSON
    if ($modo_json) {
        echo json_encode($productos, JSON_UNESCAPED_UNICODE);
    } else {
        // 🔹 Si es una búsqueda normal, imprimir la tabla con los productos sugeridos
        echo "<table class='table table-bordered'>
                <thead>
                    <tr>
                        <th>CODIGO</th>
                        <th>DESCRIPCION</th>
                        <th>STOCK</th>
                        <th>UNI</th>";

                        if ( 'NOEXISTE' != $verpreciodetalle ) { 
                            if ( $verpreciodetalle==1 ) {  
                                if ( $precioenbusqueda==1 ) { echo "<th style='background-color: #99CCFF;'>DET</th>"; } else { echo "<th>DET</th>"; }
                            }     
                        } else {  
                            if ( $precioenbusqueda==1 ) { echo "<th style='background-color: #99CCFF;'>DET</th>"; } else { echo "<th>DET</th>"; }
                        }

                        if ( 'NOEXISTE' != $verpreciomayor ) { 
                            if ( $verpreciomayor==1 ) {  
                                if ( $precioenbusqueda==2 ) { echo "<th style='background-color: #99CCFF;'>MAY</th>"; } else { echo "<th>MAY</th>"; }
                            }     
                        } else {  
                            if ( $precioenbusqueda==2 ) { echo "<th style='background-color: #99CCFF;'>MAY</th>"; } else { echo "<th>MAY</th>"; }
                        }

                        if ( 'NOEXISTE' != $verprecioembalaje ) { 
                            if ( $verprecioembalaje==1 ) {  
                                if ( $precioenbusqueda==3 ) { echo "<th style='background-color: #99CCFF;'>EMB</th>"; } else { echo "<th>EMB</th>"; }
                            }     
                        } else {  
                            if ( $precioenbusqueda==3 ) { echo "<th style='background-color: #99CCFF;'>EMB</th>"; } else { echo "<th>EMB</th>"; }
                        }

                        echo "
                    </tr>
                </thead>
                <tbody>";
        echo implode("", $productos);
        echo "</tbody></table>";
    }

    function obtenerStockProducto( $conexion, $rutEmpresa, $localEmpresa, $codigoProducto ) {
  
        // Preparar la consulta SQL
        $sql = "
            SELECT cantidad 
            FROM stock_productos_$rutEmpresa
            WHERE 
                referencia = ? AND 
                codubicacion = ? 
            LIMIT 1
        ";
        // Usar sentencias preparadas para mayor seguridad
        $stmt = $conexion->prepare($sql);
    
        // Vincular parámetros
        $stmt->bind_param("si", $codigoProducto, $localEmpresa);
        $stmt->execute();
        $resultado = $stmt->get_result();
    
        // Verificar si se encontraron resultados
        if ($resultado->num_rows === 0) {
            return 0;
        }
    
        // Obtener la cantidad
        $fila = $resultado->fetch_assoc();
        $cantidad = $fila['cantidad'];
    
        // Cerrar la sentencia
        $stmt->close();
    
        return $cantidad;

    }

?>
