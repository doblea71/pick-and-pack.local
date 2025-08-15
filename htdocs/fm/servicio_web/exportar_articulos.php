<?php

    include(dirname($_SERVER['DOCUMENT_ROOT']))."/fmas/conectar_ir.php";
    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    // Verificar conexión
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    // Iniciar sesión y obtener datos
    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $rut_cli = substr(preg_replace('/[.\-]/', '', $rut_emis), 0, -1);

  	if ( $loc_emp>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$loc_emp; } else { $tab_articulos = 'articulos_'.$rut_cli; }

    // Procesar filtros
    $where = "WHERE borrado = '0'";
    if (!empty($_POST['busqueda'])) {
        $busqueda = $mysqli->real_escape_string($_POST['busqueda']);
        $where .= " AND (referencia LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%')";
    }

    // Configurar headers para Excel
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.$tab_articulos.'_'.date('Y-m-d_H-i').'.xls"');
    header('Cache-Control: max-age=0');
    header('Pragma: public');

    // Consulta SQL optimizada
    $sql = "SELECT referencia, descripcion, codfamilia, codproveedor1, stock, stock_minimo,
            precio_pvp, precio_almacen, precio_cataiva, codsubfamilia, subfamilia3,
            precio_compra, fechacompra, codembalaje, unidades_caja, imagen, codarticulo,
            codproveedor1, codubicacion, codigobarras, excento
            FROM $tab_articulos $where ORDER BY referencia
    ";
    $result = $mysqli->query($sql);

    function obtenerNombreFamilia($codigoFamilia, $conexion) {
        // Sanitizar el input para prevenir inyección SQL
        $codigoFamilia = mysqli_real_escape_string($conexion, $codigoFamilia);
        
        // Consulta SQL para buscar la familia
        $sql = "SELECT nombre FROM familias WHERE codfamilia = '$codigoFamilia' AND borrado = '0'";
        $resultado = mysqli_query($conexion, $sql);
        
        // Verificar si se encontraron resultados
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $fila = mysqli_fetch_assoc($resultado);
            return $fila['nombre'];
        } else {
            return '';
        }
    }

    function obtenerNombreEmbalaje( $codigoe, $conexion ) {
        // Sanitizar el input para prevenir inyección SQL
        $codigoe = mysqli_real_escape_string($conexion, $codigoe);
        
        // Consulta SQL para buscar la familia
        $sql = "SELECT nombre FROM embalajes WHERE codembalaje = '$codigoe' AND borrado = '0'";
        $resultado = mysqli_query($conexion, $sql);
        
        // Verificar si se encontraron resultados
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $fila = mysqli_fetch_assoc($resultado);
            return $fila['nombre'];
        } else {
            return '';
        }
    }

   function obtenerNombreProveedor( $codigoProveedor, $conexion, $rutempresa, $nr ) {
		if ( $codigoProveedor>0 && trim($codigoProveedor)!='' ) { 
			$stmt = $conexion->prepare("
				SELECT nombre, nif FROM proveedores_$rutempresa 
				WHERE 
					codproveedor = ? AND 
					borrado = '0'
			");
			$stmt->bind_param("i", $codigoProveedor);
			$stmt->execute();
			$resultado = $stmt->get_result();
			$datosalida='';
			if ( $resultado->num_rows > 0 ) {
				if ( $nr== 1 ) {
					$datosalida = $resultado->fetch_assoc()['nif'];
				} else {    
					$datosalida = $resultado->fetch_assoc()['nombre'];
				}
			}	
			return ( $datosalida );
		} else {
			return ( '' );
		}
    }

?>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        .texto { mso-number-format:\@; text-align:left; }
        .numero { mso-number-format:#,##0.00; text-align:right; }
        .entero { mso-number-format:#,##0; text-align:right; }
        .cabecera { background:#4472C4; color:white; font-weight:bold; text-align:center; }
        .fila-par { background-color: #f2f2f2; }  /* Color tenue para filas pares */
        .fila-impar { background-color: #ffffff; } /* Color blanco para filas impares */
    </style>
    <!--[if gte mso 9]>
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Artículos</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                        <x:FreezePanes/>
                        <x:FrozenNoSplit/>
                        <x:SplitHorizontal>1</x:SplitHorizontal>
                        <x:TopRowBottomPane>1</x:TopRowBottomPane>
                        <x:ActivePane>2</x:ActivePane>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    <![endif]-->
</head>
<body>
    <table border="1" style="width:100%">
        <tr class="cabecera">
            <td>Codigo</td>
            <td>Descripción</td>
            <td>Familia</td>
            <td>Proveedor</td>
            <td>Stock</td>
            <td>Stock Mínimo</td>
            <td>Precio Mayor</td>
            <td>Precio Detalle</td>
            <td>Precio Embalaje</td>
            <td>Subfamilia</td>
            <td>Subfamilia 3</td>
            <td>Precio Compra</td>
            <td>Fecha Compra</td>
            <td>Embalaje</td>
            <td>Unidades/Caja</td>
            <td>Imagen</td>
            <td>Id</td>
            <td>Rut Proveedor</td>
            <td>Local</td>
            <td>EAN13</td>
            <td>Exento</td>
        </tr>
        <?php 
        $contador = 0;
        while ($row = $result->fetch_assoc()): 
            $clase_fila = ($contador % 2 == 0) ? 'fila-par' : 'fila-impar';
            $contador++;
        ?>
        <tr class="<?= $clase_fila ?>">
            <td class="texto"><?= htmlspecialchars($row['referencia']) ?></td>
            <td class="texto"><?= htmlspecialchars($row['descripcion']) ?></td>
            <td class="entero"><?= obtenerNombreFamilia( $row['codfamilia'], $mysqli ) ?></td>
            <td class="entero"><?= obtenerNombreProveedor( $row['codproveedor1'], $mysqli, $rut_cli, 0 ) ?></td>
            <td class="entero"><?= $row['stock'] ?></td>
            <td class="entero"><?= $row['stock_minimo'] ?></td>
            <td class="numero"><?= number_format($row['precio_pvp'], 2, ',', '.') ?></td>
            <td class="numero"><?= number_format($row['precio_almacen'], 2, ',', '.') ?></td>
            <td class="numero"><?= number_format($row['precio_cataiva'], 2, ',', '.') ?></td>
            <td class="entero"><?= '' ?></td>
            <td class="entero"><?= '' ?></td>
            <td class="numero"><?= number_format($row['precio_compra'], 2, ',', '.') ?></td>
            <td class="texto"><?= $row['fechacompra'] ?></td>
            <td class="entero"><?= obtenerNombreEmbalaje( $row['codembalaje'], $mysqli ) ?></td>
            <td class="entero"><?= $row['unidades_caja'] ?></td>
            <td class="texto"><?= htmlspecialchars($row['imagen']) ?></td>
            <td class="entero"><?= $row['codarticulo'] ?></td>
            <td class="entero"><?= obtenerNombreProveedor( $row['codproveedor1'], $mysqli, $rut_cli, 1 ) ?></td>
            <td class="entero"><?= $loc_emp ?></td>
            <td class="texto"><?= htmlspecialchars($row['codigobarras']) ?></td>
            <td class="entero"><?= $row['excento'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body> 
</html>
<?php
    exit;
?>