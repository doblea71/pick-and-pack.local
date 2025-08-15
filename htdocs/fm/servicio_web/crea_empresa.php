<?php
    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        header("Location: login.php");
        exit;
    }
	$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
	$loc_actual = $_SESSION['datos_sesion']['loc_emp'];	

	$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
	$rut_cli = substr($rut_cli, 0, -1);

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    // Verificar conexión
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    // Variable para almacenar el mensaje de éxito o error
    $mensaje = "";

    // Variable para almacenar los parámetros precargados
    $parametros = [];

    // Procesar la búsqueda por RUT
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['rut'])) {
        $rutemisor = $_GET['rut'];
        if ( isset($_GET['select_local']) ) {
            $loc_actual = $_GET['select_local'];
        }
        $parametros = buscarParametrosPorRUT( $conn, $rutemisor, $loc_actual );
        if ( $parametros == false ) {
            echo "No hay parametros para el local : $loc_actual...";

            $parametros = buscarParametrosPorRUT( $conn, $rutemisor, 1 );

        }    
    }

    // Procesar el formulario cuando se envíe
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Obtener el RUT del emisor (asumo que viene del formulario)
        $rutemisor = $_POST["rut"];

        // Lista de campos del formulario y sus nombres de parámetros correspondientes
        $campos = [
            "rut" => "RUT_PDF",
            "razon_social" => "RAZONSOCIAL",
            "giro" => "GIROEMISOR",
            "direccion" => "DIRECCION",
            "ciudad" => "CIUDADORIGEN",
            "comuna" => "COMUNAORIGEN",
            "telefono" => "TELEFONOS",
            "correo" => "correo_desde_correo",
            "fecha_certificacion" => "FECHARESCERTIFICACION",
            "resolucion" => "resolucion",
            "fecha_resolucion" => "FECHARESOLUCION",
            "nombre_sucursal_sii" => "NOMBRE_SUCSII",
            "nombre_certificado" => "certificado",
            "clave_certificado" => "certificadolla",
            "actividad_economica" => "ACTIVIDADECO",
            "rut_envia" => "RUTENVIA",
            "dvrut_envia" => "DVRUTENVIA",
            "web" => "WEB",
            "cod_sucsii" => "SUCURSALSII"
        ];

        // Bandera para verificar si hubo errores
        $error = false;

        // Recorrer cada campo y guardarlo en la base de datos
        foreach ($campos as $campo => $parametro) {
            if (isset($_POST[$campo])) {
                $valor = $_POST[$campo];
                if (!guardarParametro($conn, $rutemisor, $loc_actual, $parametro, $valor, '1')) {
                    $error = true;
                    break; // Detener el proceso si hay un error
                }
            }
        }

        guardarParametro($conn, $rutemisor,$loc_actual, 'AMBIENTE', '1', '1');                           
        guardarParametro($conn, $rutemisor,$loc_actual, 'servidor_desa', 'maullin', '1');        
        guardarParametro($conn, $rutemisor,$loc_actual, 'servidor_prod', 'palena', '1');         
        guardarParametro($conn, $rutemisor,$loc_actual, 'rut_receptor', '60803000-K', '1');     
        guardarParametro($conn, $rutemisor,$loc_actual, 'reinicia', '27;64;', '1');      
        guardarParametro($conn, $rutemisor,$loc_actual, 'salta1linea', '10;', '1');         
        guardarParametro($conn, $rutemisor,$loc_actual, 'negrita', '27;69;1;', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'izquierda', '27;97;0;', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'centro', '27;97;1;', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'derecha', '27;97;2;', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'saltanlineas', '27;100;3;', '1');   
        guardarParametro($conn, $rutemisor,$loc_actual, 'codigo1', '27;97;1;', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'codigo2', '29;107;2;', '1');   
        guardarParametro($conn, $rutemisor,$loc_actual, 'codigo3', '0;', '1');          
        guardarParametro($conn, $rutemisor,$loc_actual, 'corteparcial', '29;86;49;', '1');   
        guardarParametro($conn, $rutemisor,$loc_actual, 'apaganegrita', '27;69;0;', '1');     
        guardarParametro($conn, $rutemisor,$loc_actual, 'altocodigobarras', '29;104;70;', '1');   
        guardarParametro($conn, $rutemisor,$loc_actual, 'tamanoletra', '29;33;0;', '1');     
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarracolumnas', '3', '1');          
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarracoancho', '65', '1');             
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarracoalto', '52', '1');             
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarrafilas', '5', '1');              
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarratamtextoprecio', '26', '1');         
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarrafilapreciodetalle', '35', '1');         
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarrafilaprecio', '4', '1');          
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarrafiladesc', '7', '1');          
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarrafilacodbarra', '11', '1');         
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarrafilapreciomayor', '26', '1');         
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarraaltocodigo', '6', '1');          
        guardarParametro($conn, $rutemisor,$loc_actual, 'cbarraanchocodigo', '0.4', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'NUMERO_DECIMALES_PDF', '2', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'pdf417_ancho', '12', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'pdf417_alto', '2', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'casamatriz_termica', 'C.MATRIZ :', '1');  

        guardarParametro($conn, $rutemisor,$loc_actual, 'tamano_letra_razons', '12', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'letra_factura_elec', '9', '1');    

        guardarParametro($conn, $rutemisor,$loc_actual, 'posicion_logo_x', '27', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'posicion_logo_y', '14', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'nombre_logo', '9', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'link_logo', '	www.facturemas.cl', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'habilita_logo_factura', '0', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'columna_x_datosfactura', '30', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'fila_y_datosfactura', '20', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'casamatriz', 'CENTRAL :', '1');    

        guardarParametro($conn, $rutemisor,$loc_actual, 'anchocodigobarras', '0.4', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'anchocodigobarras', '0.4', '1');    

        guardarParametro($conn, $rutemisor,$loc_actual, 'numeroticket', '2', '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'RUT', limpiarRut(  buscarParametro($conn, $rutemisor, $loc_actual, 'RUT_PDF', '1' )), '1' );    
        guardarParametro($conn, $rutemisor,$loc_actual, 'DVRUT', obtenerDigitoVerificador(buscarParametro($conn, $rutemisor, $loc_actual, 'RUT_PDF', '1' )), '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'RAZONS_PDF', buscarParametro($conn, $rutemisor, $loc_actual, 'RAZONSOCIAL', '1' ), '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'RAZONS_PDF2', '' , '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'GIROE_PDF', buscarParametro($conn, $rutemisor, $loc_actual, 'GIROEMISOR', '1' ), '1');    
        guardarParametro($conn, $rutemisor,$loc_actual, 'GIROE_PDF2', '' , '1');    

        $direccion_loc = buscarParametro( $conn, $rutemisor, $loc_actual, 'DIRECCION', '1' );
        $ciudad_loc = buscarParametro( $conn, $rutemisor, $loc_actual, 'CIUDADORIGEN', '1' );
        $comuna_loc = buscarParametro( $conn, $rutemisor, $loc_actual, 'COMUNAORIGEN', '1' );
        $cel_loc = buscarParametro( $conn, $rutemisor, $loc_actual, 'TELEFONOS', '1' );
        $email_loc = buscarParametro( $conn, $rutemisor, $loc_actual, 'correo_desde_correo', '1' );
        $nombre_loc = 'CENTRAL';

        creaLocalPrincipal( $conn, $rutemisor, $loc_actual, $direccion_loc, $ciudad_loc, $comuna_loc, $cel_loc, $email_loc, $nombre_loc );
        
        $username = buscarParametro( $conn, $rutemisor, $loc_actual, 'RUTENVIA', '1' ).buscarParametro( $conn, $rutemisor, $loc_actual, 'DVRUTENVIA', '1' );
        $nombre = 'Usuario';

        creaUsuario( $conn, $username, $nombre, $email_loc, $cel_loc, $rutemisor, $loc_actual );

/*      creaUsuario( $conn, '123-5', 'Vendedor1', 'vendedor1@vendedor1.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '456-2', 'Vendedor2', 'vendedor2@vendedor2.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '789-3', 'Vendedor3', 'vendedor3@vendedor3.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '321-1', 'Vendedor4', 'vendedor4@vendedor4.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '654-0', 'Vendedor5', 'vendedor5@vendedor5.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '987-6', 'Vendedor6', 'vendedor5@vendedor6.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '111-1', 'Vendedor7', 'vendedor5@vendedor7.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '222-0', 'Vendedor8', 'vendedor5@vendedor8.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '333-9', 'Vendedor9', 'vendedor5@vendedor9.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '444-7', 'Vendedor10', 'vendedor5@vendedor10.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '101-9', 'Cajera1', 'Cajera1@Cajera1.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '202-7', 'Cajera2', 'Cajera2@Cajera2.cl', '+56999999999', $rutemisor, $loc_actual );
        creaUsuario( $conn, '303-5', 'Cajera3', 'Cajera3@Cajera3.cl', '+56999999999', $rutemisor, $loc_actual );
*/        
        crearCarpetasRUT( $rutemisor );

        CreaTabCliDir( $conn, limpiarRut($rutemisor) );

        include ( "crea_tablas_fm.php" );
        CreaTablasFm( $conn, limpiarRut($rutemisor), $loc_actual );

        crearOActualizarClienteGenerico( $conn, $rutemisor, $loc_actual );

    }
   // $conn->close();

    function creaUsuario( $conn, $username, $nombre, $email_loc, $cel_loc, $rutemisor, $loc_emp ) {
        
        // Definir valores fijos
        $perfil = 1; // Perfil por defecto (ajustar según necesidad)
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
                        rut_emisor = ?, 
                        loc_emp = ?, 
                        nombre = ?, 
                        correo = ?, 
                        celphone = ?,
                        password = ?
                    WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sisssss", $rutemisor, $loc_emp, $nombre, $email_loc, $cel_loc, $username, $password );
        } else {
            // Usuario no existe, insertar nuevo
            $stmt->close();
            $sql = "INSERT INTO users (rut_emisor, loc_emp, perfil, username, password, estado, nombre, correo, celphone) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("siississs", $rutemisor, $loc_emp, $perfil, $username, $password, $estado, $nombre, $email_loc, $cel_loc);
        }
    
        // Ejecutar consulta
        if ($stmt->execute()) {
            return "Usuario procesado correctamente.";
        } else {
            return "Error al procesar usuario: " . $stmt->error;
        }
    }


    function creaLocalPrincipal( $conn, $rutemisor, $local_cli, $direccion_loc, $ciudad_loc, $comuna_loc, $cel_loc, $email_loc, $nombre_loc ) {
        
        // Escapar los parámetros para prevenir inyección SQL
        $rutemisor = $conn->real_escape_string($rutemisor);
        $direccion_loc = $conn->real_escape_string($direccion_loc);
        $ciudad_loc = $conn->real_escape_string($ciudad_loc);
        $comuna_loc = $conn->real_escape_string($comuna_loc);
        $cel_loc = $conn->real_escape_string($cel_loc);
        $email_loc = $conn->real_escape_string($email_loc);
        $nombre_loc = $conn->real_escape_string($nombre_loc);
        
        // 1. Verificar si el RUT tiene locales registrados
        $sql_check = "SELECT COUNT(*) as total FROM locales WHERE rut_emi = '$rutemisor' AND borrado = '0'";
        $result = $conn->query($sql_check);
        
        if ( $result && $result->num_rows > 0 ) {
            $row = $result->fetch_assoc();
            $total_locales = $row['total'];
            
            if ($total_locales == 0) {
                // No hay locales para este RUT, insertar nuevo con numlocal = 1
                $sql_insert = "INSERT INTO locales (rut_emi, direccion, ciudad, comuna, celular, email, borrado, numlocal, nombre) 
                               VALUES ('$rutemisor', '$direccion_loc', '$ciudad_loc', '$comuna_loc', '$cel_loc', '$email_loc', '0', 1, '$nombre_loc')";
                
                if ($conn->query($sql_insert) === TRUE) {
                    return "Nuevo local principal creado exitosamente";
                } else {
                    return "Error al crear nuevo local principal: " . $conn->error;
                }
            } else {
                // Hay locales existentes, actualizar el local con numlocal = 1
                $sql_update = "UPDATE locales SET 
                               direccion = '$direccion_loc',
                               ciudad = '$ciudad_loc',
                               comuna = '$comuna_loc',
                               celular = '$cel_loc',
                               email = '$email_loc',
                               nombre = '$nombre_loc'
                               WHERE rut_emi = '$rutemisor' AND numlocal = $local_cli AND borrado = '0'
                ";
                if ($conn->query($sql_update) === TRUE) {
                    if ($conn->affected_rows > 0) {
                        return "Local principal actualizado exitosamente";
                    } else {
                        return "No se encontró el local principal para actualizar";
                    }
                } else {
                    return "Error al actualizar local principal: " . $conn->error;
                }
            }
        } else {
            return "Error al verificar locales existentes: " . $conn->error;
        }
    }

    function crearOActualizarClienteGenerico( $mysqli, $rut_emi, $loc_emi ) {
        // Datos predeterminados para el cliente genérico
        $nombre = "ATENCION RAPIDA";
        $nif = "99999999-9"; // NIF genérico
        $direccion = "DIRECCION CLIENTE";
        $codprovincia = 0; // Código de provincia predeterminado
        $localidad = "COMUNA CLIENTE";
        $codpostal = "00000";
        $telefono = "+56999999999";
        $movil = "+56999999999";
        $email = "cliente@cliente.cl";
        $codvendedor = 1; // Código de vendedor predeterminado
        $codtransporte = 1; // Código de transporte predeterminado
        $codcategoria = 1; // Código de categoría predeterminado
        $codpais = 56; // Código de país (ejemplo: Chile)
        $girocliente = "CONSUMIDOR FINAL";
        $notas = "Cliente creado automaticamente para atencion rapida.";
        $userj = 1; // Usuario predeterminado
        $saldo = 0; // Saldo inicial
 
        $rut_tab = preg_replace('/[.\-]/', '', $rut_emi);
        $rut_tab = substr($rut_tab, 0, -1);

        // Verificar si ya existe el cliente con codcliente = 1
        $queryCheckCliente = "SELECT codcliente FROM clientes_$rut_tab WHERE codcliente=1 ";
        $resultCliente = $mysqli->query($queryCheckCliente);
    
        if ($resultCliente->num_rows > 0) {

            // Actualizar el cliente existente
            $queryUpdateCliente = "
                UPDATE clientes_$rut_tab SET
                    nombre = '$nombre',
                    nif = '$nif',
                    direccion = '$direccion',
                    codprovincia = $codprovincia,
                    localidad = '$localidad',
                    codpostal = '$codpostal',
                    telefono = '$telefono',
                    movil = '$movil',
                    email = '$email',
                    codvendedor = $codvendedor,
                    codtransporte = $codtransporte,
                    codcategoria = $codcategoria,
                    codpais = $codpais,
                    girocliente = '$girocliente',
                    notas = '$notas',
                    userj = $userj,
                    saldo = $saldo,
                    rut_emi = '$rut_emi',
                    loc_emi = $loc_emi
                WHERE codcliente=1 
            ";
            if (!$mysqli->query($queryUpdateCliente)) {
                return false; // Error al actualizar el cliente
            }
        } else {

            // Insertar un nuevo cliente con codcliente = 1
            $queryInsertCliente = "
                INSERT INTO clientes_$rut_tab (
                    codcliente, nombre, nif, direccion, codprovincia, localidad, codpostal, telefono, movil, email, 
                    codvendedor, codtransporte, codcategoria, codpais, girocliente, notas, userj, saldo, rut_emi, loc_emi
                ) VALUES (
                    1, '$nombre', '$nif', '$direccion', $codprovincia, '$localidad', '$codpostal', '$telefono', '$movil', '$email', 
                    $codvendedor, $codtransporte, $codcategoria, $codpais, '$girocliente', '$notas', $userj, $saldo, '$rut_emi', $loc_emi
                )
            ";

            if (!$mysqli->query($queryInsertCliente)) {
                return false; // Error al insertar el cliente
            }
        }
        // Verificar si ya existe la dirección con coddireccion = 1
        $queryCheckDireccion = "SELECT coddireccion FROM direcciones_$rut_tab WHERE coddireccion=1 ";
        $resultDireccion = $mysqli->query($queryCheckDireccion);
    
        if ($resultDireccion->num_rows > 0) {
            // Actualizar la dirección existente
            $queryUpdateDireccion = "
                UPDATE direcciones_$rut_tab SET
                    codcliente = 1,
                    direccion = '$direccion',
                    dircodpais = $codpais,
                    dircodprovincia = '$codprovincia',
                    dirlocalidad = '$localidad',
                    dircodpostal = '$codpostal',
                    dirtelefono = '$telefono',
                    dirmovil = '$movil',
                    diremail = '$email',
                    rut_emi = '$rut_emi',
                    loc_emi = $loc_emi
                WHERE coddireccion=1  
            ";
            if (!$mysqli->query($queryUpdateDireccion)) {
                return false; // Error al actualizar la dirección
            }
        } else {
            // Insertar una nueva dirección con coddireccion = 1
            $queryInsertDireccion = "
                INSERT INTO direcciones_$rut_tab (
                    coddireccion, codcliente, direccion, dircodpais, dircodprovincia, dirlocalidad, dircodpostal, dirtelefono, dirmovil, diremail, rut_emi, loc_emi
                ) VALUES (
                    1, 1, '$direccion', $codpais, '$codprovincia', '$localidad', '$codpostal', '$telefono', '$movil', '$email', '$rut_emi', $loc_emi
                )
            ";
            if (!$mysqli->query($queryInsertDireccion)) {
                return false; // Error al insertar la dirección
            }
        }
        return true; // Éxito
    }
    
    function crearCarpetasRUT($rutemisor) {
        // Obtener la ruta base
        $rutaBase = dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/";
    
        // Formatear el RUT para asegurarse de que esté en el formato 99999999-9
        $rutemisor = formatearRUT($rutemisor); // Usamos la función formatearRUT que ya definimos
    
        // Ruta completa de la carpeta del RUT
        $rutaCarpetaRUT = $rutaBase . $rutemisor;
    
        // Carpetas que se deben crear dentro de la carpeta del RUT
        $subcarpetas = ['33', '39', '52', '61', 'pfx', '56', 'fotos'];
    
        // Crear la carpeta del RUT si no existe
        if (!file_exists($rutaCarpetaRUT)) {
            mkdir($rutaCarpetaRUT, 0777, true); // Crear la carpeta con permisos 0777
        }
    
        // Crear las subcarpetas dentro de la carpeta del RUT
        foreach ($subcarpetas as $subcarpeta) {
            $rutaSubcarpeta = $rutaCarpetaRUT . '/' . $subcarpeta;
            if (!file_exists($rutaSubcarpeta)) {
                mkdir($rutaSubcarpeta, 0777, true); // Crear la subcarpeta con permisos 0777
            }
        }
    
        return true; // Indicar que las carpetas se crearon correctamente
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

    /**
     * Función para buscar parámetros por RUT
     * @param mysqli $conn Conexión a la base de datos
     * @param string $rutemisor RUT del emisor
     * @return array|null Array con los parámetros o null si no existe
     */
    function buscarParametrosPorRUT( $conn, $rutemisor, $locempresa ) {

        // Formatear el RUT antes de la búsqueda
        $rutemisor = formatearRUT($rutemisor);

        $codlocal = $locempresa;

        $sql = "SELECT nombre, valor FROM parametros_fm WHERE rutemisor = ? AND codlocal = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $rutemisor, $codlocal);
        $stmt->execute();
        $result = $stmt->get_result();

        $parametros = [];
        while ($row = $result->fetch_assoc()) {
            $parametros[$row['nombre']] = $row['valor'];
        }

        $stmt->close();
        return !empty($parametros) ? $parametros : false;
    }

    function buscarParametro( $conn, $rutemisor, $local, $parametro, $cual ) {
        $sql = "
            SELECT * 
            FROM parametros_fm 
            WHERE 
                rutemisor = ? AND 
                codlocal = ? AND 
                nombre = ?
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param( "sis", $rutemisor, $local, $parametro );
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ( $cual == 1 ) {
            return $row['valor'];
        }
        if ( $cual == 2 ) {
            return $row['estado'];
        }

    }

    /**
     * Función para guardar o actualizar un parámetro en la tabla parametros_fm
     * @param mysqli $conn Conexión a la base de datos
     * @param string $rutemisor RUT del emisor
     * @param string $nombre Nombre del parámetro
     * @param string $valor Valor del parámetro
     */
    function guardarParametro( $conn, $rutemisor, $codlocal, $nombre, $valor, $estado ) {

        // Formatear el RUT antes de la búsqueda
        $rutemisor = formatearRUT($rutemisor);

        // Validar si el parámetro ya existe
        $sql = "
            SELECT id_parametro 
            FROM parametros_fm 
            WHERE 
                rutemisor = ? AND 
                codlocal = ? AND 
                nombre = ?
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sis", $rutemisor, $codlocal, $nombre);
        $stmt->execute();
        $stmt->store_result();

        if ( $nombre=='RUT_PDF' ) {
            $valor = formatearRUT($valor);
        }

//      echo $nombre." :".$valor."<BR>";

        if ($stmt->num_rows > 0) {
            // Si existe, actualizar el valor
            $sql = "
                UPDATE parametros_fm 
                SET valor = ?, estado = ? 
                WHERE 
                    rutemisor = ? AND 
                    codlocal = ? AND 
                    nombre = ? 
            ";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param( "sisis", $valor, $estado, $rutemisor, $codlocal, $nombre );
        } else {
            // Si no existe, insertar un nuevo registro
            $sql = "
                INSERT INTO parametros_fm 
                        (rutemisor, codlocal, nombre, descripcion, valor, estado, tipo) 
                VALUES  (?, ?, ?, '', ?, ?, 'texto')
            ";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param( "sissi", $rutemisor, $codlocal, $nombre, $valor, $estado );
        }


        // Ejecutar la consulta
        if (!$stmt->execute()) {
            return false; // Error al guardar
        }

        $stmt->close();
        return true; // Éxito
    }

    function limpiarRut($rut) {
        // Eliminar puntos y guion
        $rut = preg_replace('/[.\-]/', '', $rut);
        // Eliminar el último carácter (dígito verificador)
        return substr($rut, 0, -1);
    }

    function obtenerDigitoVerificador($rut) {
        // Eliminar puntos y guion
        $rut = preg_replace('/[.\-]/', '', $rut);
        
        // Obtener el último carácter (dígito verificador)
        return substr($rut, -1);
    }

    function CreaTabCliDir( $mysqli, $rut_emi ) {

        // Si no existe el producto glosa lo agrega
        $queryCreaCliente = "
            INSERT INTO articulos_$rut_emi (
                codarticulo, codfamilia, codsubfamilia, referencia, descripcion, impuesto, 
                codproveedor1, codproveedor2, descripcion_corta, codubicacion, stock, 
                stock_minimo, aviso_minimo, datos_producto, fecha_alta, codembalaje, 
                unidades_caja, precio_ticket, modificar_ticket, observaciones, precio_compra, 
                precio_almacen, precio_tienda, precio_pvp, precio_iva, codigobarras, imagen, 
                borrado, codmonedaa, xllegar, fechallegada, fechacompra, precio_cataiva, 
                precio_catalogo, subfamilia3, calculo, margen_detalle, margen_mayor, 
                margen_embalaje, excento
            )
            SELECT 
                '', 0, 0, 'glosa', 'Servicios profesionales', 0.00, 
                1, 0, '', 0, 10, 
                0, '0', '', NULL, 0, 
                0, '0', '0', '', NULL, 
                774.00, NULL, 714.00, NULL, '7800000012156', '', 
                '0', NULL, 0, '0000-00-00', NULL, 684.00, 
                NULL, 0, 0.000, 0, 0, 0, 0
            FROM dual
            WHERE NOT EXISTS (
                SELECT 1 FROM articulos_$rut_emi WHERE referencia = 'glosa'
            )         
        ";    
        $mysqli->query($queryCreaCliente);

    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Empresa</title>

    <!-- Bootstrap CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

    <style>
 
    body {
        background-color: #F9F9F9; /* Fondo principal */
        color: #333333; /* Texto principal */
    }
    .btn-primary {
        background-color: #0A74DA; /* Azul Eléctrico */
        border-color: #0A74DA;
        border-radius: 25px; /* Esquinas redondeadas */
        padding: 10px 30px; /* Botones más anchos */
        font-size: 16px; /* Tamaño de fuente */
    }
    .btn-warning {
        background-color: #FF8C00; /* Naranja */
        border-color: #FF8C00;
        border-radius: 25px; /* Esquinas redondeadas */
        padding: 10px 30px; /* Botones más anchos */
        font-size: 16px; /* Tamaño de fuente */
    }
    .form-control {
        border-color: #DDDDDD; /* Gris Claro */
        border-radius: 10px; /* Esquinas redondeadas */
    }
    .card {
        border-color: #DDDDDD; /* Gris Claro */
        border-radius: 15px; /* Esquinas redondeadas */
    }
    .card-header {
        border-radius: 15px 15px 0 0; /* Esquinas redondeadas solo arriba */
    }
    .form-group {
        margin-bottom: 0.2rem; /* Reducir el espacio entre los campos */
    }
</style>

<script>
    // Función para limpiar el formulario principal, eliminar mensajes y enfocar el campo de búsqueda
    function limpiarFormulario() {
        // Selecciona el formulario principal por su ID
        const formularioPrincipal = document.getElementById("formularioPrincipal"); // Cambia "formularioPrincipal" por el ID de tu formulario
        if (formularioPrincipal) {
            // Limpia todos los campos del formulario
            const campos = formularioPrincipal.querySelectorAll("input, textarea, select");
            campos.forEach(campo => {
                if (campo.type !== "button" && campo.type !== "submit") { // Ignora botones
                    campo.value = ""; // Limpia el valor del campo
                }
            });
            console.log("Formulario limpiado"); // Mensaje de depuración
        } else {
            console.error("No se encontró el formulario principal"); // Mensaje de error
        }

        // Elimina el mensaje de "Se encontraron parámetros para el RUT"
        const mensaje = document.getElementById("mensajeRUT");
        if (mensaje) {
            mensaje.remove(); // Elimina el mensaje del DOM
        }

        // Enfoca el campo de búsqueda del RUT
        const campoBusqueda = document.getElementById("rut_buscar");
        if (campoBusqueda) {
            campoBusqueda.focus(); // Enfoca el campo de búsqueda
        } else {
            console.error("No se encontró el campo de búsqueda del RUT"); // Mensaje de error
        }
    }

    // Función para enfocar el campo de búsqueda del RUT al cargar la página
    function enfocarCampoBusqueda() {
        const campoBusqueda = document.getElementById("rut_buscar");
        if (campoBusqueda) {
            campoBusqueda.focus(); // Enfoca el campo de búsqueda
        } else {
            console.error("No se encontró el campo de búsqueda del RUT"); // Mensaje de error
        }
    }

    // Evento al presionar una tecla
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") { // Si la tecla presionada es "ESC"
            event.preventDefault(); // Evita cualquier comportamiento predeterminado
            limpiarFormulario(); // Limpia el formulario principal, elimina mensajes y enfoca el campo de búsqueda
        }
    });

    // Enfocar el campo de búsqueda al cargar la página
    window.onload = enfocarCampoBusqueda;
    window.onload = inicio;

    function inicio() {
        const rutempresa = document.getElementById('rutempresa').value;
        document.getElementById('rut_buscar').value = rutempresa;
    }

    function seleccionarLocal() {
        const rutempresa = document.getElementById('rutempresa').value;
        document.getElementById('rut_buscar').value = rutempresa;
        document.getElementById('formularioi').submit();
    }

</script>

</head>
    <body>
        <div class="container mt-3">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                            <h3 class="text-center">CREAR EMPRESA EN FACTUREMAS</h3>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($mensaje)) echo $mensaje; ?>
                            <form id="formularioi" name="formularioi" action="" method="GET" class="mb-4">
                                <div class="form-group">
                                    <label for="rut_buscar"></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="rut_buscar" name="rut" placeholder="Ingrese el RUT" required>
                                        <?php
                                            $sql = "SELECT rut_emi, numlocal, direccion FROM locales WHERE rut_emi='$rutempresa' ORDER BY numlocal ASC";
                                            $result = $conn->query($sql);
                                        ?>
                                        <select class="form-control select-local" id="select_local" name="select_local" onchange="seleccionarLocal()">
                                            <option value="">Seleccione un local</option>
                                            <?php
                                            if ($result->num_rows > 0) {
                                                while($row = $result->fetch_assoc()) {
                                                    $selected = ($row['numlocal'] == $loc_actual) ? 'selected' : '';
                                                    echo '<option value="'.$row['numlocal'].'" data-local="'.$row['numlocal'].'" '.$selected.'>'.$row['rut_emi'].' ( Local: '.$row['numlocal'].' - '.$row['direccion'].' )</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary">Buscar</button>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" id="rutempresa" name="rutempresa" value="<?php echo $rutempresa; ?>">
                                <input type="hidden" id="loc_actual" name="loc_actual" value="<?php echo $loc_actual; ?>">
                                <input type="hidden" id="loc_select" name="loc_select" value="<?php echo $loc_select; ?>">

                            </form>
                            <form id="formularioPrincipal" action="crea_empresa.php" method="POST">
                                <div class="row">
                                    <div class="col-md-4">
                                        <?php $fields = [['rut', 'RUT_PDF', 'RUT'], ['razon_social', 'RAZONSOCIAL', 'Razon Social'], ['giro', 'GIROEMISOR', 'Giro'], ['direccion', 'DIRECCION', 'Direccion']];
                                        foreach ($fields as [$id, $param, $label]) { ?>
                                            <div class="form-group">
                                                <label for="<?php echo $id; ?>"><?php echo $label; ?></label>
                                                <input type="text" class="form-control" id="<?php echo $id; ?>" name="<?php echo $id; ?>" value="<?php echo isset($parametros[$param]) ? $parametros[$param] : ''; ?>" required>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <?php $fields = [['ciudad', 'CIUDADORIGEN', 'Ciudad'], ['comuna', 'COMUNAORIGEN', 'Comuna'], ['telefono', 'TELEFONOS', 'Teléfono'], ['correo', 'correo_desde_correo', 'Correo Electrónico']];
                                        foreach ($fields as [$id, $param, $label]) { ?>
                                            <div class="form-group">
                                                <label for="<?php echo $id; ?>"><?php echo $label; ?></label>
                                                <input type="text" class="form-control" id="<?php echo $id; ?>" name="<?php echo $id; ?>" value="<?php echo isset($parametros[$param]) ? $parametros[$param] : ''; ?>" required>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <?php $fields = [['fecha_certificacion', 'FECHARESCERTIFICACION', 'Fecha de Certificación'], ['resolucion', 'resolucion', 'Resolución'], ['fecha_resolucion', 'FECHARESOLUCION', 'Fecha Resolución'], ['nombre_sucursal_sii', 'NOMBRE_SUCSII', 'Nombre Sucursal SII']];
                                        foreach ($fields as [$id, $param, $label]) { ?>
                                            <div class="form-group">
                                                <label for="<?php echo $id; ?>"><?php echo $label; ?></label>
                                                <input type="text" class="form-control" id="<?php echo $id; ?>" name="<?php echo $id; ?>" value="<?php echo isset($parametros[$param]) ? $parametros[$param] : ''; ?>" required>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="nombre_certificado">Nombre Certificado</label>
                                            <input type="text" class="form-control" id="nombre_certificado" name="nombre_certificado" value="<?php echo isset($parametros['certificado']) ? $parametros['certificado'] : ''; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="web">WEB</label>
                                            <input type="text" class="form-control" id="web" name="web" value="<?php echo isset($parametros['WEB']) ? $parametros['WEB'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="clave_certificado">Clave Certificado</label>
                                            <input type="password" class="form-control" id="clave_certificado" name="clave_certificado" value="<?php echo isset($parametros['certificadolla']) ? $parametros['certificadolla'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <label for="actividad_economica">Actividad Económica</label>
                                                <input type="text" class="form-control" id="actividad_economica" name="actividad_economica" value="<?php echo isset($parametros['ACTIVIDADECO']) ? $parametros['ACTIVIDADECO'] : ''; ?>" required>
                                            </div>
                                            <div class="col-md-5">
                                                <label for="cod_sucsii">Cod Suc SII</label>
                                                <input type="text" class="form-control" id="cod_sucsii" name="cod_sucsii" value="<?php echo isset($parametros['SUCURSALSII']) ? $parametros['SUCURSALSII'] : ''; ?>" required>
                                            </div>
                                        </div>
                                        <div class="row mt-1">
                                            <div class="col-md-7">
                                                <label for="rut_envia">RUT de quien envía</label>
                                                <input type="text" class="form-control" id="rut_envia" name="rut_envia" value="<?php echo isset($parametros['RUTENVIA']) ? $parametros['RUTENVIA'] : ''; ?>" required>
                                            </div>
                                            <div class="col-md-5">
                                                <label for="dvrut_envia">DV RUT envía</label>
                                                <input type="text" class="form-control" id="dvrut_envia" name="dvrut_envia" value="<?php echo isset($parametros['DVRUTENVIA']) ? $parametros['DVRUTENVIA'] : ''; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3 text-center">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary mr-3">Guardar</button>
                                        <button type="button" id="limpiar_formulario" onclick="limpiarFormulario();" class="btn btn-warning">Limpiar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>