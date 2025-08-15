
<?php

    header('Content-Type: application/json');
    date_default_timezone_set('America/Santiago');
    include( dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php" );
    include( "stock_prod.php" );

	set_time_limit(600); // Tiempo en segundos (600 = 10 minutos)

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $locempresa = $_SESSION['datos_sesion']['loc_emp'];

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

	if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    // Obtener el parámetro (para POST)
    $operacion = $_POST['operacion'] ?? 'SUMA';

    //==========================================================================
    //     ACTUALIZA STOCK, CODIGO DE BARRAS, PRECIO Y FAMILIA
    //     SE ACTUALIZAN ARTICULOS SOLO SI EXISTE EL LOCAL QUE SE INDICA
    //==========================================================================		
    $consulta = " 
        SELECT * 
        FROM carga_articulos_$rut_cli 
        WHERE 
            trim(codprod)<>'' 
    ";
    $rs_tabla = $mysqli->query($consulta);
    $fechacarga=date("Y-m-d");

    $contador=0; 
    $ivaimp=19;
    $nuevoarticulo=0; 
    $actualizaarticulo=0; 
    $articulo_otra_bodega=0; 
    $bodega_no_existe=0; 
    $codsubfamilia=1; 
    $cod_familia_n3=1;
    $codembalaje=1; 
    $numproductos=$rs_tabla->num_rows; 

    $codubicacion= $locempresa; 
	
    while ( $contador < $numproductos ) { 
        $row = $rs_tabla->fetch_assoc();

        $codprod=$row['codprod']; 
        $codprod=strtoupper(trim($codprod)); 
        $prov1=$row['prov1']; 
        $prov1=strtoupper(trim($prov1)); 
        $familia=$row['familia']; 
        $familia=strtoupper(trim($familia)); 

        $descrip=$row['descrip']; 
        $subfamilia1=strtoupper(trim($row['subfamilia1'])); 
        $subfamilia2=strtoupper(trim($row['subfamilia2'])); 
        $codigobarras=trim($row['codigobarras']); 
        $preciocompra=$row['preciocompra']; 
        $fechacompra=$row['fechacompra']; 
        $embalaje=strtoupper(trim($row['embalaje'])); 
        $unidadescaja=$row['unidadescaja']; 
        $rutproveedor1=strtoupper(trim($row['rutproveedor1'])); 
        $stock=$row['stock']; 
        $stockmin=$row['stockmin']; 
        $imagen=$row['imagen']; 
        $folio=$row['folio']; 
        $excento=$row['excento']; 
        $precio_bodega=$row['precio_bodega']; 
        $precio_bodega_siva=($precio_bodega*1)/(1+($ivaimp/100));
        $precio_bodega_siva=number_format($precio_bodega_siva,0,"","");	
        $precio_tienda=$row['precio_tienda']; 
        $precio_tienda_siva=($precio_tienda*1)/(1+($ivaimp/100));					
        $precio_tienda_siva=number_format($precio_tienda_siva,0,"","");	
        $precio_cataiva=$row['precio3']; 
        $precio_cataiva_siva=($precio_cataiva*1)/(1+($ivaimp/100));					
        $precio_cataiva_siva=number_format($precio_cataiva_siva,0,"","");	
                
        $act_fam= " 
            SELECT * 
            FROM familias 
            WHERE 
                upper(trim(nombre))='$familia' and 
                borrado=0
        ";
        $rs_fam=$mysqli->query($act_fam);
        if ( $rs_fam->num_rows > 0 ) { 
            $row_fam = $rs_fam->fetch_assoc();
            $codfamilia= $row_fam['codfamilia']; 
        } else {
            $codfamilia = 1; 
        }	
                
        $act_prov= " 
            SELECT * 
            FROM proveedores_$rut_cli 
            WHERE 
                upper(trim(nombre))='$prov1' and 
                borrado=0
        ";
        $rs_prov=$mysqli->query($act_prov);
        if ( $rs_prov->num_rows > 0 ) { 
            $row_prov = $rs_prov->fetch_assoc();
            $codproveedor= $row_prov['codproveedor']; 
        } else {
            $codproveedor = 1; 
        }			
                        
        //============================================================================================
        //                    ACTUALIZA EL ARTICULO O LO INGRESA SI ES NUEVO
        //============================================================================================	
        $act_fac_art = " 
            SELECT * 
            FROM $tab_articulos 
            WHERE 
                upper(referencia) = '$codprod' and 
                codubicacion = '$codubicacion' 
        ";
		
        $rs_ta_art=$mysqli->query($act_fac_art);
            
        if ( $rs_ta_art->num_rows > 0 ) { 
        
            $agrega = " 
                UPDATE $tab_articulos 
                SET 
                    codigobarras='$codigobarras', 
                    codubicacion=$codubicacion, 
                    fechallegada='$fechacarga', 
                    xllegar=1, 
                    descripcion='$descrip', 
                    codfamilia=$codfamilia, 
                    codsubfamilia=$codsubfamilia, 
                    subfamilia3=$cod_familia_n3, 
                    stock=$stock, 
                    stock_minimo=$stockmin, 
                    
                    precio_almacen=$precio_tienda, 
                    precio_tienda=$precio_tienda_siva, 
                    precio_pvp=$precio_bodega, 
                    precio_iva=$precio_bodega_siva, 
                    precio_catalogo=$precio_cataiva_siva, 
                    precio_cataiva=$precio_cataiva, 

                    fechacompra='$fechacompra', 
                    precio_compra=$preciocompra, 
                    codembalaje=$codembalaje, 
                    unidades_caja=$unidadescaja, 
                    imagen='$imagen', 
                    codproveedor1=$codproveedor, 
                    excento=$excento 
            ";
            $agrega.= " WHERE upper(referencia) = '$codprod' and codubicacion = '$codubicacion' ";

            actualizarStock( $mysqli, $rut_cli, $locempresa, $codprod, $stock, $operacion );

			// file_put_contents('log_provee.txt', $agrega."\n", FILE_APPEND);

            $actualizaarticulo=$actualizaarticulo+1; 

        } else {

            $agrega = " 
                INSERT INTO $tab_articulos 
                VALUES (
                        '', $codfamilia, $codsubfamilia, '$codprod', '$descrip', 0, $codproveedor, 0, 
                        '$codprod', $codubicacion, $stock, $stockmin, 1, '$codprod', '$fechacarga', $codembalaje, 
                         $unidadescaja, 0, 0, '$codprod',  $preciocompra, $precio_tienda, $precio_tienda_siva, 
                         $precio_bodega, $precio_bodega_siva, '$codigobarras', '$imagen', 0, 7, 1, '$fechacarga', 
                        '$fechacompra', $precio_cataiva, $precio_cataiva_siva, $cod_familia_n3, 0, 30, 20, 15, 
                         $excento 
                        )
            ";
			// file_put_contents('log_provee.txt', $agrega."\n", FILE_APPEND);
	
            actualizarStock( $mysqli, $rut_cli, $locempresa, $codprod, $stock, 'ACTUALIZA' );

            $nuevoarticulo=$nuevoarticulo+1; 

        }			
        $rs_agrega=$mysqli->query($agrega);
        $contador++;
    }	

    //==============================
    //	   BORRA TABLA DE CARGA
    //==============================
    $consulta = " TRUNCATE carga_articulos_$rut_cli ";
    $rs_tabla = $mysqli->query($consulta);

//  echo "<br><br>";
//  if ( $actualizaarticulo>0 ) { echo "Se actualizaron ".$actualizaarticulo."/".$numproductos." productos ... <br>"; }
//  if ( $nuevoarticulo>0 ) { echo "Se ingresaron ".$nuevoarticulo."/".$numproductos." nuevos productos ... <br>"; }
//  echo "<br>";
//  echo "Fin de actualizacion de productos ... <br>";

?>

