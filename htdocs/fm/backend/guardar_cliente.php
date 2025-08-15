<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

$conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

session_start();
$rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
$ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
$RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];

$rut_cli=limpiarRut($rut_emis);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Error de conexión: " . $conn->connect_error]);
    exit;
}

$id = trim($_POST['id']);
$rut = strtoupper(trim($_POST['rut']));       // Para pasar a mayusculas la k

$razon_social = trim($_POST['razon_social']);
$giro = trim($_POST['giro']);
$direccion = trim($_POST['direccion']);
$comuna = trim($_POST['comuna']);
$ciudad = trim($_POST['ciudad']);
$email = trim($_POST['email']);
$celular = trim($_POST['celular']);
$codtarifa = trim($_POST['codtarifa']);

//    LIMPIA 
$razon_social = filtrarYDesacentuar($razon_social);
$giro         = filtrarYDesacentuar($giro);        
$direccion    = filtrarYDesacentuar($direccion);   
$comuna       = filtrarYDesacentuar($comuna);      
$ciudad       = filtrarYDesacentuar($ciudad);      
$email        = filtrarYDesacentuar($email);       
$celular      = filtrarYDesacentuar($celular);     

// Verificar que los datos obligatorios no estén vacíos
if (empty($rut) || empty($razon_social) || empty($direccion)) {
    echo json_encode(["status" => "error", "message" => "Faltan datos obligatorios (RUT, Razón Social, Dirección)"]);
    exit;
}

// Buscar si el cliente ya existe en la base de datos
$query = "SELECT codcliente FROM clientes_$rut_cli WHERE codcliente = '$id' ";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {

    $sql_cliente = "UPDATE clientes_$rut_cli 
        SET 
        nombre='$razon_social', 
        girocliente='$giro', 
        movil='$celular', 
        telefono='$celular', 
        email='$email', 
        codtarifa='$codtarifa', 
        direccion='$direccion' 
        WHERE 
        codcliente='$id'
    ";

    $sql_direccion = "UPDATE direcciones_$rut_cli 
        SET 
        direccion='$direccion', 
        dircodprovincia='$comuna', 
        dirlocalidad='$ciudad', 
        diremail='$email', 
        dirmovil='$celular', 
        rut='$rut' 
        WHERE 
        codcliente='$id'
    ";
   
    if (mysqli_query($conn, $sql_cliente) && mysqli_query($conn, $sql_direccion)) {
        echo json_encode(["status" => "success", "message" => "Cliente actualizado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al actualizar cliente: " . mysqli_error($conn)]);
    }

} else {

    // Cliente no existe, proceder a crearlo
    $sql_cliente = "INSERT INTO clientes_$rut_cli 
        (   nombre, 
            girocliente, 
            nif,
            email,
            movil,
            telefono,
            rut_emi,
            loc_emi,
            codtarifa,
            direccion
       ) 
        VALUES 
        (   '$razon_social', 
            '$giro', 
            '$rut', 
            '$email', 
            '$celular', 
            '$celular',
            '$rut_emis',
            '$loc_emp',     
            '$codtarifa',     
            '$direccion'             
        )
    ";
    
    if (mysqli_query($conn, $sql_cliente)) {
        $nuevo_id = mysqli_insert_id($conn);

        $sql_direccion = "INSERT INTO direcciones_$rut_cli 
            (   codcliente, 
                direccion, 
                dircodprovincia, 
                dirlocalidad, 
                diremail, 
                dirmovil, 
                rut, 
                rut_emi,
                loc_emi
            ) 
            VALUES 
            (   '$nuevo_id', 
                '$direccion', 
                '$comuna', 
                '$ciudad', 
                '$email', 
                '$celular', 
                '$rut',
                '$rut_emis',
                '$loc_emp'             
            )
        ";

        if (mysqli_query($conn, $sql_direccion)) {
            echo json_encode(["status" => "success", "message" => "Cliente creado correctamente", "codcliente" => $nuevo_id]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al insertar dirección: " . mysqli_error($conn)]);
        }

    } else {
        echo json_encode(["status" => "error", "message" => "Error al insertar cliente: " . mysqli_error($conn)]);
    }
}

function filtrarYDesacentuar($input) {
    if (!is_string($input)) {
        $input = strval($input); // Convertir cualquier tipo a string
    }

    // Mapeo de caracteres acentuados a sus equivalentes
    $acentuados = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
        'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
        'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
        'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
        'Ä' => 'A', 'Ë' => 'E', 'Ï' => 'I', 'Ö' => 'O', 'Ü' => 'U',
        'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u',
        'Â' => 'A', 'Ê' => 'E', 'Î' => 'I', 'Ô' => 'O', 'Û' => 'U',
        'ñ' => 'n', 'Ñ' => 'N',
        '¿' => '', '¡' => '', '´' => '', '`' => '', '¨' => '', '^' => '', '~' => ''
    ];
    
    // Caracteres permitidos (explícitos, sin regex)
    $permitidos = [
        'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm',
        'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z',
        'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
        'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
        '0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
        ' ', '.', '+', '@', '-'
    ];
    
    $resultado = '';
    $length = mb_strlen($input, 'UTF-8');
    
    for ($i = 0; $i < $length; $i++) {
        $caracter = mb_substr($input, $i, 1, 'UTF-8');
        
        // Reemplazar acentos primero
        if (isset($acentuados[$caracter])) {
            $caracter = $acentuados[$caracter];
        }
        
        // Verificar si el caracter está permitido
        if (in_array($caracter, $permitidos)) {
            $resultado .= $caracter;
        }
    }
    
    return $resultado;
}


function limpiarRut($rut) {
    // Eliminar puntos y guion
    $rut = preg_replace('/[.\-]/', '', $rut);
    // Eliminar el último carácter (dígito verificador)
    return substr($rut, 0, -1);
}

function filtrarTextoDTE($texto) {
    // Lista de caracteres permitidos: letras (incluye acentos y ñ), números y algunos símbolos básicos
    $permitidos = '/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ\-.,;:()\s]/u';
    
    // Reemplaza los caracteres que no están en la expresión regular con una cadena vacía
    $texto_filtrado = preg_replace($permitidos, '', $texto);
    
    return $texto_filtrado;
}

exit;
?>
