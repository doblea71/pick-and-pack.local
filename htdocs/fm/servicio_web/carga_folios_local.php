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

    if ( isset($_GET['rut_emi']) ) {
        $rutempresa = $_GET['rut_emi'];
    }
    if ( isset($_GET['loc_emi']) ) {
        $locempresa = $_GET['loc_emi'];
    }

    include ( "trae_parametro.php" );
    $ambiente = paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor');
    $razonsocial = paramx( "$rutempresa", $locempresa, 'RAZONSOCIAL', 'valor');

	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    if ( isset($_POST['submit']) ) {

		if( is_uploaded_file($_FILES['archivo']['tmp_name']) ) {  

			$archivo_folios=$_FILES['archivo']['name'];
            $extension = pathinfo($archivo_folios, PATHINFO_EXTENSION);
            $archivo_tmp=$archivo_folios;

            $estaok=false;
            if( strtoupper($extension)=='XML'or strtoupper($extension)=='PFX' ) { $estaok=true; }    
            if( $estaok==false ) {
                ?><script>
                    alert( "Puede subir archivos XML o PFX solamente ..." );
                    window.close();
                </script><?php    
            }

            if( strtoupper($extension)=='XML' ) {  

                if( move_uploaded_file( $_FILES['archivo']['tmp_name'], $directorio_pfx.$archivo_folios) ) {  

                    $dir_file=$directorio_pfx;

                    if ( file_exists( $dir_file.$archivo_folios )) {

                        $arc = file_get_contents( $dir_file.$archivo_tmp );

                        if ( strpos( $arc, $rutempresa ) == true ) {

                            $TD=nodo_xml( $arc, "<TD>", "</TD>" );
                            $D=nodo_xml( $arc, "<D>", "</D>" );
                            $H=nodo_xml( $arc, "<H>", "</H>" );
                            $FA=nodo_xml( $arc, "<FA>", "</FA>" );
                            
                            //============================================
                            //                GENERA CAF
                            //============================================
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
                            
                            $query =" SELECT * 
                                FROM sii_folios 
                                WHERE 
                                    archivofolios='$archivo_folios' AND 
                                    rut_emi='$rutempresa' AND 
                                    ambiente=$ambiente 
                            ";
                            $rs_query=$mysqli->query($query);
                            if ( $rs_query->num_rows > 0 ) {
                                ?><script>
                                    alert( "Estos folios ya fueron cargados anteriormente..." );
                                    window.close();
                                </script><?php    
                            } else {

                                $query =" SELECT * 
                                    FROM sii_folios 
                                    WHERE 
                                        tipodte=$TD and 
                                        vigentes=1 AND 
                                        rut_emi='$rutempresa' AND 
                                        ambiente=$ambiente
                                ";
                                $rs_query=$mysqli->query($query);
                                if ( $rs_query->num_rows > 0 ) {

                                    $vigente=0;
                                    $row = $rs_query->fetch_assoc();
                                    $fin = $row["fin"];
                                    $folio = $row["actual"];
                                    $correlativo = $row["correlativo"];

                                    //===============================================================================
                                    //                SI HAY FOLIOS VIGENTES SE INHABILITAN LOS ACTUALES
                                    //===============================================================================
                                    if ( $folio==$fin ) {
                                        $query = " UPDATE sii_folios 
                                            SET 
                                                vigentes=0 
                                            WHERE 
                                                tipodte=$TD AND 
                                                vigentes=1 AND 
                                                actual=fin AND 
                                                rut_emi='$rutempresa' AND 
                                                ambiente=$ambiente
                                        ";
                                        $mysqli->query($query);
                                        $vigente=1;
                                        $correlativo=0;
                                    } 
                                    
                                } else {
                                    $vigente=1;
                                    $correlativo=0;
                                }    
    
                                $nombre_doc = 'caf_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.xml';    
                                $caf = car_xml($caf);
                                file_put_contents( $dir_file.$nombre_doc, $caf );
                                        
                                $nombre_llave = 'llave_privada_'.$TD.'_'.$D.'_'.$H.'_'.$FA.'_.pem';        
                                file_put_contents( $dir_file.$nombre_llave, $llave_privada );    
        
                                $D=$D*1;
                                $actual=$D-1;
                                $query_operacion = " INSERT INTO sii_folios
                                        (   id, 
                                            rut_emi, 
                                            loc_emi, 
                                            tipodte, 
                                            fecha_carga, 
                                            inicio, 
                                            rango1, 
                                            rango2, 
                                            rango3, 
                                            fin, 
                                            actual, 
                                            vigentes, 
                                            caf, 
                                            pem, 
                                            archivofolios, 
                                            correlativo,
                                            ambiente
                                        ) 
                                    VALUES 
                                        (   '', 
                                            '$rutempresa', 
                                            $locempresa, 
                                            $TD, 
                                            '$FA', 
                                            $D, 
                                            0, 
                                            0, 
                                            0, 
                                            $H, 
                                            $actual, 
                                            $vigente, 
                                            '$nombre_doc', 
                                            '$nombre_llave', 
                                            '$archivo_folios', 
                                            $correlativo+1,
                                            $ambiente 
                                        )
                                ";
                                $mysqli->query($query_operacion);

                                ?><script>
                                    alert( "Los folios se cargaron correctamente..." );
                                    window.close();
                                </script><?php    
                            }    
                            
                        } else {
                            ?><script>
                                alert( "El archivo de folios es de otra empresa ..." );
                                window.close();
                            </script><?php    
                        }
                    }
                } 
            }    

            if( strtoupper($extension)=='PFX' ) {  
                if( move_uploaded_file( $_FILES['archivo']['tmp_name'], $directorio_pfx.$archivo_folios) ) {  
                    $dir_file=$directorio_pfx;
                    if ( file_exists( $dir_file.$archivo_folios )) {
                        ?><script>
                            alert( "El certificado se cargo correctamente..." );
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

    function formatoRut($rut) {
        $rut = preg_replace('/[^0-9kK]/', '', $rut);
        if (strlen($rut) > 1) {
            $rut = substr($rut, 0, -1) . '-' . substr($rut, -1);
            $rut = number_format(substr($rut, 0, -2), 0, '', '.') . substr($rut, -2);
        }
        return strtoupper($rut);
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargar Folios</title>

    <style>
        .empresa-header {
            font-size: 1.5rem; /* Tamaño más grande */
            font-weight: 600;
        }
        .empresa-data {
            font-size: 1.3rem; /* Texto más grande */
            font-weight: bold;
            color: #0d6efd;
            background-color: #f8f9fa;
            padding: 8px 12px;
            border-radius: 6px;
            display: inline-block;
            margin: 5px 0;
        }
        .card-title {
            font-size: 1.8rem; /* Título más grande */
            margin-bottom: 1.5rem;
        }
        .form-label {
            font-size: 1.2rem; /* Etiquetas más grandes */
            margin-bottom: 0.8rem;
        }
        .btn-upload {
            font-size: 1.3rem; /* Botón más grande */
            padding: 10px 25px;
        }
        .file-info {
            font-size: 1.1rem; /* Texto informativo más grande */
        }
    </style>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
 
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h4>Cargar archivo de Folios .XML o de Certificado .PFX</h4>
                <div class="empresa-info mt-2">
                    <div class="row justify-content-center">
                        <div class="col-md-8 text-center">
                            <span class="empresa-data"><?php echo formatoRut($rutempresa)." - ". $razonsocial; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="archivo" class="form-label">Seleccione el archivo de folios descargado desde SII o archivo PFX de certificado</label>
                        <input type="file" name="archivo" id="archivo" accept=".csv" class="form-control" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" name="submit" class="btn btn-success">Cargar folios o PFX al sistema</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center mt-4">
            <p class="text-muted">Descargue el archivo de folios desde la página del SII. Luego, cargue los folios con esta opción para generar el CAF y la llave privada.</p>
        </div>
    </div>
</body>
</html>
