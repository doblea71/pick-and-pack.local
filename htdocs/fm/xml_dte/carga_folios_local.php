<?php

    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include ( dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php" );	

	session_start();
	if (!isset($_SESSION['datos_sesion']['username'])) {
		header("Location: login.php");
		exit;
	}

	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	

	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_39  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39/"; 

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    if ( isset($_POST['submit']) ) {

		if( is_uploaded_file($_FILES['archivo']['tmp_name']) ) { // verifica haya sido cargado el archivo 

			$archivo_folios=$_FILES['archivo']['name'];
            $archivo_tmp=$archivo_folios;

            if( move_uploaded_file( $_FILES['archivo']['tmp_name'], $directorio_pfx.$archivo_folios) ) { // se mueve a su lugar final 

				$dir_file=$directorio_pfx;

                if ( file_exists( $dir_file.$archivo_folios )) {
                    //============================================
                    //                ESCRIBE CAF
                    //============================================

                    $arc = file_get_contents( $dir_file.$archivo_tmp );

                    $TD=nodo_xml( $arc, "<TD>", "</TD>" );
                    $D=nodo_xml( $arc, "<D>", "</D>" );
                    $H=nodo_xml( $arc, "<H>", "</H>" );
                    $FA=nodo_xml( $arc, "<FA>", "</FA>" );
                    
                    $caf = '<CAF version="1.0"><DA><RE>';    
                    $caf.= nodo_xml( $arc, "<RE>", "</RE>" ).'</RE><RS>';
                    $caf.= nodo_xml( $arc, "<RS>", "</RS>" ).'</RS><TD>';
                    $caf.= nodo_xml( $arc, "<TD>", "</TD>" ).'</TD><RNG><D>';
                    $caf.= nodo_xml( $arc, "<D>", "</D>" ).'</D><H>';
                    $caf.= nodo_xml( $arc, "<H>", "</H>" ).'</H></RNG><FA>';
                    $caf.= nodo_xml( $arc, "<FA>", "</FA>" ).'</FA><RSAPK><M>';
                    $caf.= nodo_xml( $arc, "<M>", "</M>" ).'</M><E>';
                    $caf.= nodo_xml( $arc, "<E>", "</E>" ).'</E></RSAPK><IDK>';
                    $caf.= nodo_xml( $arc, "<IDK>", "</IDK>" ).'</IDK></DA><FRMA algoritmo="SHA1withRSA">';
                    $caf.= nodo_xml( $arc, '<FRMA algoritmo="SHA1withRSA">', "</FRMA>" ).'</FRMA></CAF>';
                    $llave_privada = nodo_xml( $arc, '<RSASK>', "</RSASK>" );
                    
                    $agrega_folio=0;
                    $query =" SELECT * FROM sii_folios WHERE tipodte=$TD and vigentes=1 ";
                    $rs_query=$mysqli->query($query);
                    if ( $rs_query->num_rows > 0 ) {
                        $row = $rs_query->fetch_assoc();
                        $folio = $row["actual"];
                        $fin = $row["fin"];
                        $rango1 = $row["rango1"];
                        $rango2 = $row["rango2"];
                        $rango3 = $row["rango3"];

                        $query_local = " SELECT valor FROM parametros_fm WHERE nombre='numerodelocal' ";
                        $rs_query_local=$mysqli->query($query_local);
                        if ( $rs_query_local->num_rows > 0 ) { 
                            $row_local = $rs_query_local->fetch_assoc();
                            $numerodelocal = $row_local["valor"]; 
                        } else {
                            $numerodelocal = 1; 
                        }
                        $rango = 0;
                        if ( $numerodelocal == 1 ) { $rango = $rango1; }
                        if ( $numerodelocal == 2 ) { $rango = $rango2; }
                        if ( $numerodelocal == 3 ) { $rango = $rango3; }
                        if ( $rango > 0 ) { $fin = $rango; }

                        if ( $folio < $fin ) {
                            ?><script>
                                alert( "Los folios no se han terminado..." );
                                window.close();
                            </script><?php	
                        } else {
                            $agrega_folio = 1;
                        }
                    } else {
                        $agrega_folio = 1;
                    }
                    if ( $agrega_folio == 1 ) {
                        $nombre_doc = 'caf_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.xml';    
                        $caf = car_xml($caf);
                        file_put_contents( $dir_file.$nombre_doc, $caf );
                        $nombre_llave = 'llave_privada_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.pem';        
                        file_put_contents( $dir_file.$nombre_llave, $llave_privada );    
                        $query = " UPDATE sii_folios SET vigentes=0 WHERE tipodte=$TD AND vigentes=1 AND actual=fin";
                        $mysqli->query($query);

                        $query_operacion = " INSERT INTO sii_folios ";
                        $query_operacion.= " ( id, tipodte, fecha_carga, inicio, rango1, rango2, rango3, fin, actual, vigentes, caf, pem ) ";
                        $query_operacion.= " VALUES ";
                        $query_operacion.= " ( '', $TD, '$FA', $D, 0, 0, 0, $H, $D-1, 1, '$nombre_doc', '$nombre_llave' )";
                     //   $mysqli->query($query_operacion);

                        ?><script>
                            alert( "Los folios se cargaron correctamente..." );
                            window.close();
                        </script><?php    
                    }        
                }
            } 

        } else {
            ?><script>
                alert( "Seleccione el archivo de folios que descargo desde SII..." );
            </script><?php            
        }
    } 

    function car_xml( $entrada ) {
        $entrada = str_replace( '&', '&amp;', $entrada );
        return $entrada;
    }    

    function nodo_xml( $elstring, $elnodo, $finnodo ) {
        $pos = strpos($elstring, $elnodo);
        $pos2 = strpos($elstring, $finnodo);
        $slarst = strlen($elnodo);
        $eldato = substr( $elstring, $pos + $slarst, $pos2 - $pos - $slarst );
        return($eldato);
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargar Folios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h4>Seleccione el Archivo de Folios</h4>
            </div>
            <div class="card-body">
                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="archivo" class="form-label">Seleccione el archivo descargado desde SII</label>
                        <input type="file" name="archivo" id="archivo" accept=".csv" class="form-control" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" name="submit" class="btn btn-success">Cargar folios al sistema</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center mt-4">
            <p class="text-muted">Descargue el archivo de folios desde la página del SII. Luego, cargue los folios con esta opción para generar el CAF y la llave privada.</p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
