<?php

include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

// Obtener usuario actual (debes implementar tu sistema de autenticación)
session_start();
$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
$locempresa = $_SESSION['datos_sesion']['loc_emp'];
$coduser = $_SESSION['datos_sesion']['idusuario'];
$RznSocialEmisor=$_SESSION['datos_sesion']['RznSocialEmisor'];

$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
$rut_cli = substr($rut_cli, 0, -1);

include ( "trae_parametro.php" );
$ambiente_ejecucion = paramx( "$rutempresa", $locempresa,'AMBIENTE', 'valor');

// Puedes establecer valores fijos o venir de la sesión
$codloc = $locempresa; // Local fijo o de sesión
$codforp = 1; // Forma de pago (por ejemplo: efectivo)
$tipodoc = '96';
//$coduser = $_SESSION['usuario_id'] ?? 'admin'; // Desde sesión o por defecto
$ambiente = $ambiente_ejecucion; // Fijo o de configuración
$rut = $rut_cli; // RUT fijo para el nombre de tabla

// Procesamiento al enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");
    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    $monto = intval($_POST['monto']);
    $descripcion = filtrarYDesacentuar(trim($_POST['descripcion']));
    $fecha_actual = date("Y-m-d H:i:s");

    $sql = "INSERT INTO caja_$rut (fecha, codloc, codforp, totciva, tipodoc, numdoc, rutdoc, rznsoc, coduser, ambiente)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $numdoc = 0; // No aplica
    $stmt->bind_param("siississsi", 
        $fecha_actual, $codloc, $codforp, $monto, $tipodoc, $numdoc, 
        $rutempresa, $descripcion, $coduser, $ambiente
    );

    if ($stmt->execute()) {
        $mensaje = "✅ Gasto ingresado correctamente.";
        $tipo_alerta = "success";
    } else {
        $mensaje = "❌ Error al ingresar: " . $stmt->error;
        $tipo_alerta = "danger";
    }

    $stmt->close();
    $conn->close();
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

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Gasto en Caja</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F9F9F9;
            color: #333333;
        }
        .form-container {
            max-width: 500px;
            margin: 50px auto;
            background-color: white;
            border: 1px solid #DDDDDD;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        .btn-primary {
            background-color: #0A74DA;
            border-color: #0A74DA;
        }
        .btn-primary:hover {
            background-color: #075ab6;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="form-container">
            <h4 class="text-center mb-4">Registrar Gasto en Caja</h4>

            <form method="post">
                <div class="mb-3">
                    <label for="monto" class="form-label">Monto del gasto</label>
                    <input type="number" name="monto" id="monto" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Registrar Gasto</button>
                </div>
            </form>
            <?php if (!empty($mensaje)) : ?>
                <div class="alert alert-<?php echo $tipo_alerta; ?> alert-dismissible fade show" role="alert">
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS (opcional, para componentes interactivos) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
