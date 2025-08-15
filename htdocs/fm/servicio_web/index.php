<?php

    ini_set('session.gc_maxlifetime', 28800);  // 8 horas en segundos
    ini_set('session.cookie_lifetime', 28800); // Cookie válida por 8 horas

	session_start();
	if (!isset($_SESSION['datos_sesion']['username'])) {
		header("Location: login.php");
		exit;
	}

    include 'menu.php'; 
	include ( "trae_parametro.php" );

    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");
    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
	$perfil = $_SESSION['datos_sesion']['perfil'];
	$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
	$directorio_39 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/39"; 
	$directorio_33 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/33"; 
	$directorio_52 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/52"; 
	$directorio_61 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/61"; 
	$directorio_56 = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/56"; 
	$directorio_dte = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/dtes"; 

    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1); 

	$paginainicio = '';
    $hosting_local = $_SESSION['datos_sesion']['localohosting'];
    // Define color de banner segun hosting o local
    switch ($hosting_local) {
        case 'local':
            $colorBanner = '#DDDDDD'; // Gris claro para desarrollo local
            $clase_sem = 'luz-roja';
 		    $paginainicio = '../crontab/remoto_a_local.php';
            break;
        case 'hosting':
            $colorBanner = '#14376B'; // Azul para producción
            $clase_sem = 'luz-verde';
            break;
        default:
            $colorBanner = '#14376B'; // Azul por defecto
            $clase_sem = 'luz-verde';
    }

    // =============================================
    //     MANTENCIO ELIMINA ARCHIVOS BASURA
    // =============================================
    eliminarArchivosPorPatron($directorio_39,  $rut_cli);
    eliminarArchivosPorPatron($directorio_33,  $rut_cli);
    eliminarArchivosPorPatron($directorio_52,  $rut_cli);
    eliminarArchivosPorPatron($directorio_61,  $rut_cli);
    eliminarArchivosPorPatron($directorio_56,  $rut_cli);
    eliminarArchivosPorPatron($directorio_dte, $rut_cli);

    // =============================================
    //     ELIMNA ARCHIVOS ANTIGUOS
    // =============================================
    $directorio_dte_antiguos = dirname($_SERVER['DOCUMENT_ROOT'])."/public_html/dte"; 
    limpiarArchivosAntiguos( $directorio_dte_antiguos );

    // =============================================
    //     CREA USUARIOS
    // =============================================
/*    
    creaUsuario( $conn, 'ven1', 'Vendedor1', 'vendedor1@vendedor1.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven2', 'Vendedor2', 'vendedor2@vendedor2.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven3', 'Vendedor3', 'vendedor3@vendedor3.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven4', 'Vendedor4', 'vendedor4@vendedor4.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven5', 'Vendedor5', 'vendedor5@vendedor5.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven6', 'Vendedor6', 'vendedor5@vendedor6.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven7', 'Vendedor7', 'vendedor5@vendedor7.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven8', 'Vendedor8', 'vendedor5@vendedor8.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven9', 'Vendedor9', 'vendedor5@vendedor9.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'ven10', 'Vendedor10', 'vendedor5@vendedor10.cl', '+56999999999', $rutempresa, $locempresa, 4 );
    creaUsuario( $conn, 'caj1', 'Cajera1', 'Cajera1@Cajera1.cl', '+56999999999', $rutempresa, $locempresa, 3 );
    creaUsuario( $conn, 'caj2', 'Cajera2', 'Cajera2@Cajera2.cl', '+56999999999', $rutempresa, $locempresa, 3 );
    creaUsuario( $conn, 'caj3', 'Cajera3', 'Cajera3@Cajera3.cl', '+56999999999', $rutempresa, $locempresa, 3 );
*/
    // =============================================
    //          CREA TABLAS SI NO EXISTEN
    // =============================================
 //   include ( "crea_tablas_fm.php" );
 //   CreaTablasFm( $conn, $rut_cli, $locempresa );

    $NombreFirma = paramx( "$rutempresa", $locempresa, 'certificado', 'valor');
    $certPath = $directorio_pfx.$NombreFirma;

    if (file_exists($certPath)) {
        try {
            // Lectura segura del certificado
            $certContent = file_get_contents($certPath);
            if ($certContent === false) {
                throw new Exception("No se pudo leer el archivo del certificado");
            }
    
            $certData = [];
            $password = paramx( "$rutempresa", $locempresa,'certificadolla', 'valor'); 
            
            // Validación del certificado
            if (!openssl_pkcs12_read($certContent, $certData, $password)) {
                throw new Exception("Error al leer el certificado PKCS12: " . openssl_error_string());
            }
    
            if (!isset($certData['cert'])) {
                throw new Exception("El certificado no contiene datos válidos");
            }
    
            // Parseo y fechas
            $certInfo = openssl_x509_parse($certData['cert']);
            if ($certInfo === false) {
                throw new Exception("Error al parsear el certificado: " . openssl_error_string());
            }
    
            // Validación de fechas
            $currentTime = time();
            
            $validFrom = (new DateTime())->setTimestamp($certInfo['validFrom_time_t'])->format('Y-m-d H:i:s');
            $validTo = (new DateTime())->setTimestamp($certInfo['validTo_time_t'])->format('Y-m-d');
            
            // Verificación de vigencia
            $isValid = ($currentTime >= $certInfo['validFrom_time_t']) && 
                       ($currentTime <= $certInfo['validTo_time_t']);
    
            // Resultados
            $certificateDetails = [
                'habilitado' => $validFrom,
                'vence' => $validTo,
                'valido' => $isValid,
                'emisor' => $certInfo['issuer']['O'] ?? 'Desconocido',
                'sujeto' => $certInfo['subject']['CN'] ?? 'Desconocido'
            ];

            /*
            echo "<BR>";
            echo "<BR>";
            echo "VALIDO DESDE : ".$validFrom."<BR>";
            echo "VALIDO HASTA : ".$validTo."<BR>";
            echo "ES VALIDO    : ".$isValid."<BR>";
            echo "EMITIDO POR  : ".$certInfo['issuer']['O']."<BR>";
            echo "A NOMBRE DE  : ".$certInfo['subject']['CN']."<BR>";
    */

        } catch (Exception $e) {
            error_log("Error procesando certificado: " . $e->getMessage());
            $vence = "Error en certificado";
        }
    } else {
        $vence = "No hay certificado";
        error_log("Certificado no encontrado en: $certPath");
    }

    function limpiarArchivosAntiguos($directorio) {
        $hoy = date('Ymd');

        //      echo "<h3>Archivos en $directorio (se borrarán los que no son de hoy $hoy):</h3>";
        //      echo "<table border='1' cellpadding='5'>";
        //      echo "<tr><th>Archivo</th><th>Fecha</th><th>¿Borrar?</th></tr>";

        foreach (glob($directorio.'/*') as $archivo) {
            if (is_file($archivo) && date('Ymd', filemtime($archivo)) !== $hoy) {

                $fechaArchivo = date('Ymd', filemtime($archivo));
                $debeBorrar = ($fechaArchivo !== $hoy) ? 'SÍ' : 'NO';
                $fechaFormateada = date('d/m/Y H:i:s', filemtime($archivo));
                
            //              echo "<tr>";
            //              echo "<td>".basename($archivo)."</td>";
            //              echo "<td>$fechaFormateada</td>";
            //              echo "<td style='color: ".($debeBorrar == 'SÍ' ? 'red' : 'green')."'>$debeBorrar</td>";
            //              echo "</tr>";

                unlink($archivo);
            }
        }
        //      echo "</table>";
        //      echo "<p><strong>Nota:</strong> Esta es solo una simulación. Los archivos marcados en rojo serían borrados al ejecutar la función real.</p>";
    }

    function creaUsuario($conn, $username, $nombre, $email_loc, $cel_loc, $rutemisor, $loc_emp, $perfil) {
        // Definir valores fijos
        $estado = 1; // Estado activo por defecto
        $password = '$2y$10$C7a1arqrvoqTl01vqhdxzeGYHbHAE1n2kUJUf6Y49Gh11iVpno9b6'; // Contraseña predeterminada
    
        // Verificar si el usuario ya existe
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            // Usuario existe, actualizar sus datos
            $stmt->close();
            $sql = "UPDATE users SET 
                        alias = ?,
                        perfil = ?,
                        rut_emisor = ?, 
                        loc_emp = ?, 
                        nombre = ?, 
                        correo = ?, 
                        celphone = ?,
                        password = ?
                    WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sisisssss", $nombre, $perfil, $rutemisor, $loc_emp, $nombre, $email_loc, $cel_loc, $password, $username);
        } else {
            // Usuario no existe, insertar nuevo
            $stmt->close();
            $sql = "INSERT INTO users (alias, rut_emisor, loc_emp, perfil, username, password, estado, nombre, correo, celphone) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssiississs", $nombre, $rutemisor, $loc_emp, $perfil, $username, $password, $estado, $nombre, $email_loc, $cel_loc);
        }
    
        // Ejecutar consulta
        if ($stmt->execute()) {
            $stmt->close();
            return "Usuario procesado correctamente.";
        } else {
            $error = $stmt->error;
            $stmt->close();
            return "Error al procesar usuario: " . $error;
        }
    }

    function formatearRut($rut) {
        // Eliminar cualquier caracter no numérico
        $rut = preg_replace('/[^0-9kK]/', '', $rut);
    
        // Separar el número del dígito verificador
        $cuerpo = substr($rut, 0, strlen($rut) - 1);
        $dv = strtoupper(substr($rut, -1));
    
        // Formatear el cuerpo del RUT
        $formateado = number_format($cuerpo, 0, '', '.');
    
        // Concatenar el dígito verificador
        return $formateado . '-' . $dv;
    }
    
    // FUNCION QUE HACE MANTENCION ELIMINANDO ARCHIVOS BASURA
    function eliminarArchivosPorPatron($directorio,  $rut_cli) {
        if (!is_dir($directorio)) {
            return;
        }
        if ($handle = opendir($directorio)) {
            while (false !== ($archivo = readdir($handle))) {
                if ($archivo != "." && $archivo != "..") {
                    $rutaCompleta = $directorio . DIRECTORY_SEPARATOR . $archivo;
                    
                    if (is_file($rutaCompleta)) {
                        $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                        $nombreArchivo = strtolower($archivo);
                        if ( strpos($nombreArchivo, 'estado_envio') !== false || $extension === 'txt' || strpos($nombreArchivo, 'semilla') !== false || strpos($nombreArchivo, 'token') !== false ) {
                            if (unlink($rutaCompleta)) {
//                                echo "Archivo eliminado: " . $archivo . "\n";
                            } else {
//                                echo "No se pudo eliminar: " . $archivo . "\n";
                            }
                        }
                    }
                }
            }
            closedir($handle);
        }
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FactureMas Factura Electrónica</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos para el header fijo */
        headerss {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background-color: #4CAF50;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            z-index: 1000; /* Mantiene el header encima del contenido */
        }

        /* Espaciado para evitar que el contenido se oculte debajo del header */
        .contentss {
            margin-top: 60px; /* Debe ser igual a la altura del header */
            padding: 20px;
            height: 2000px; /* Solo para demostrar el scroll */
            background-color: #14376B;
        }
		
        .banner-img {
            width: 100%; /* Ajusta la imagen de fondo al ancho del contenedor */
            height: auto;
        }

        .overlay-img {
            position: absolute;
            top: 37%; /* Centra verticalmente la imagen superpuesta */
            right: 0; /* Ubica la imagen en el extremo derecho */
            transform: translateY(-50%); /* Ajusta para centrar verticalmente */
            max-width: 100px; /* Ajusta el tamaño de la imagen superpuesta */
            height: auto;
        }

        .banner-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 24px; /* Tamaño del texto */
            color:rgb(252, 252, 252); /* Color del texto */
            background-color: rgba(16, 16, 17, 0.43); /* Fondo semitransparente */
            padding: 10px 10px;
            border-radius: 8px;
            width: 95%; /* Ajusta el ancho del banner de texto */
            max-width: 1300px; /* Ancho máximo del banner de texto */
            text-align: center;
        }

        .banner {
            background-color: <?php echo $colorBanner; ?>; /* Azul */
            color: white; /* Color del texto para mejor contraste */
        }

.banner {
    display: flex;
    justify-content: center; /* Centra el texto horizontalmente */
    align-items: center;
    position: relative;
    padding: 10px;
    font-weight: bold;
    font-size: 1.1em;
}

.semaforo-wrapper {
    position: absolute;
    left: 30px; /* Lo fija al lado izquierdo del banner */
}

.semaforo-derecho {
    position: absolute;
    right: 30px; /* Lo fija al lado izquierdo del banner */
}

.semaforo {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
    border: 2px solid #666;
}

.luz-verde {
    background-color: #2ecc71;
}

.luz-roja {
    background-color: #e74c3c;
}

    </style>	
</head>
<body>

    <header>
        <div class="banner">
            <div class="semaforo-wrapper">
                <div id="semaforo" class="<?php echo 'semaforo '.$clase_sem ?>"></div>
            </div>
            <!-- Aquí puedes incluir la imagen o texto en el banner -->
 <!--       <img src="../menunuevo/DALLe.jpg" alt="Banner" class="banner">  -->
            <div class="banner-text">
                <?PHP echo formatearRut($_SESSION['datos_sesion']['rut_emisor']) . " - " . 
                           $_SESSION['datos_sesion']['RznSocialEmisor'] . " - " . 
                           $_SESSION['datos_sesion']['DireccionOrigen'] . " - " .
                           $_SESSION['datos_sesion']['alias'];  
                ?>    
            </div>
            <div class="semaforo-derecho">
                <div id="semaforo" class="<?php echo 'semaforo '.$clase_sem ?>"></div>
            </div>
        </div>
        <div>
            <?php 
                $perfil=$_SESSION['datos_sesion']['perfil'];
                if ( $perfil == 1 ) { displayMenuAdmi();      }     // Administrador
                if ( $perfil == 2 ) { displayMenuConsulta();  }     // Consulta 
                if ( $perfil == 3 ) { displayCajera();  }           // Cajera 
                if ( $perfil == 4 ) { displayVendedor();  }         // Vendedor 
                if ( $perfil == 8 ) { displaySoloVendedor();  }         // Vendedor 
                if ( $perfil == 7 ) { 
                    if ( '76009522-2' == $_SESSION['datos_sesion']['rut_emisor'] ) { 
                        displayMenuClienteVictoria();               // Administrador CLIENTE VICTORIA 
                    } else {
                        displayMenuCliente();                       // Administrador CLIENTE  
                    }
                } 
             ?>
        </div>
    </header>

    <!-- iframe donde se mostrará el contenido del menú -->
    <iframe 

		<?php if ( $hosting_local=='local' ) { ?>

			<?php if ( $perfil==1 or $perfil==3 or $perfil==7 ) { ?>

				id="contentFrame"
				name="contentFrame"
				src="<?php echo htmlspecialchars($paginainicio); ?>"
				style="width:100%;height:800px;border:none;" >

			<?php } else { ?>

				id="contentFrame" 
				src="data:text/html;charset=utf-8;base64,<?php echo base64_encode('
					<html>
						<body style=\'margin:0;display:flex;flex-direction:column;justify-content:flex-start;align-items:center;height:100vh;padding-top:210px;\'>
						<div style="text-align:center;margin-bottom:30px;">
								<img src="data:image/jpeg;base64,'.base64_encode(file_get_contents('LogoFmv1.jpg')).'" alt="Imagen centrada" style="max-width:100%;">
							</div>
							<div style="text-align:center;font-family:Arial,sans-serif;font-size:22px;line-height:2.0;color:#333;">
								CERTIFICADO DE '.htmlspecialchars($certInfo['subject']['CN']).'<BR>
								<span style="color:#FF0000;font-weight:bold;">VALIDO HASTA</span><BR>
								<span style="color:#FF0000;font-weight:bold;">'.htmlspecialchars($validTo).'</span>
							</div>
						</body>
					</html>
				'); ?>" 
				name="contentFrame" 
				style="width:100%;height:800px;border:none;" >

			<?php } ?>

		<?php } else { ?>

			id="contentFrame" 
			src="data:text/html;charset=utf-8;base64,<?php echo base64_encode('
				<html>
					<body style=\'margin:0;display:flex;flex-direction:column;justify-content:flex-start;align-items:center;height:100vh;padding-top:210px;\'>
					<div style="text-align:center;margin-bottom:30px;">
							<img src="data:image/jpeg;base64,'.base64_encode(file_get_contents('LogoFmv1.jpg')).'" alt="Imagen centrada" style="max-width:100%;">
						</div>
						<div style="text-align:center;font-family:Arial,sans-serif;font-size:22px;line-height:2.0;color:#333;">
							CERTIFICADO DE '.htmlspecialchars($certInfo['subject']['CN']).'<BR>
							<span style="color:#FF0000;font-weight:bold;">VALIDO HASTA</span><BR>
							<span style="color:#FF0000;font-weight:bold;">'.htmlspecialchars($validTo).'</span>
						</div>
					</body>
				</html>
			'); ?>" 
			name="contentFrame" 
			style="width:100%;height:800px;border:none;" >

		<?php } ?>

    </iframe>

</body>
</html>