<?php

    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    // Habilitar reporte de errores para depuración
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    // Datos iniciales del proveedor
    $proveedor = [
        'codproveedor' => '',
        'nombre' => '',
        'nif' => '',
        'direccion' => '',
        'codprovincia' => '',
        'localidad' => '',
        'codpostal' => '',
        'telefono' => '',
        'movil' => '',
        'email' => '',
        'web' => '',
        'contactop' => '',
        'giro' => '',
        'codentidad' => '',
        'cuentabancaria' => '',
        'swiftentidad' => '',
        'codintermediario' => '',
        'swiftintermediario' => '',
        'codpais' => 'CHILE', // Valor por defecto
        'codmoneda' => '',
        'factorprecio' => '',
        'notasp' => ''
    ];

    $titulo = 'Nuevo Proveedor';
    $es_edicion = false;

    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $sql = "SELECT * FROM proveedores_$rut_cli WHERE codproveedor = $id";
        $result = $mysqli->query($sql);
        
        if ($result->num_rows > 0) {
            $proveedor = $result->fetch_assoc();
            $titulo = 'Editar Proveedor';
            $es_edicion = true;
        }
    }

    // Obtener listados para selects
    $provincias = [];
    $paises = [];
    $monedas = [];

    $result = $mysqli->query("SELECT codigo, nombre FROM provincias ORDER BY nombre");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $provincias[] = $row;
        }
    }

    $result = $mysqli->query("SELECT codigo, nombre FROM paises ORDER BY nombre");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $paises[] = $row;
        }
    }

    $result = $mysqli->query("SELECT codigo, nombre FROM monedas ORDER BY nombre");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $monedas[] = $row;
        }
    }

    // Procesar formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $campos_esperados = [
            'nombre', 'nif', 'direccion', 'codprovincia', 'localidad', 'codpostal',
            'telefono', 'movil', 'email', 'web', 'contactop', 'giro', 'codentidad',
            'cuentabancaria', 'swiftentidad', 'codintermediario', 'swiftintermediario',
            'codpais', 'codmoneda', 'factorprecio', 'notasp'
        ];
        
        // Inicializar todos los campos (asignar null si no existen)
        $datos = [];
        foreach ($campos_esperados as $campo) {
            $datos[$campo] = isset($_POST[$campo]) ? trim($_POST[$campo]) : null;
        }
        
        // Convertir campos numéricos
        $datos['codpais'] = !empty($datos['codpais']) ? (int)$datos['codpais'] : null;
        $datos['codmoneda'] = !empty($datos['codmoneda']) ? (int)$datos['codmoneda'] : null;
        $datos['factorprecio'] = !empty($datos['factorprecio']) ? (float)$datos['factorprecio'] : null;
        
        // Validaciones básicas
        $errores = [];
        if (empty($datos['nombre'])) $errores[] = 'El nombre es obligatorio';
        if (empty($datos['nif'])) $errores[] = 'El NIF es obligatorio';
        if (empty($datos['direccion'])) $errores[] = 'La dirección es obligatoria';
        if (empty($datos['localidad'])) $errores[] = 'La localidad es obligatoria';
        if (empty($datos['codprovincia'])) $errores[] = 'La provincia es obligatoria';
        if (empty($datos['email']) || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El email no es válido';
        }

        if (empty($errores)) {
        
            if ($es_edicion) {

                $sql = "UPDATE proveedores_$rut_cli SET 
                    nombre = ?,
                    nif = ?,
                    direccion = ?,
                    codprovincia = ?,
                    localidad = ?,
                    codpostal = ?,
                    telefono = ?,
                    movil = ?,
                    email = ?,
                    web = ?,
                    contactop = ?,
                    giro = ?,
                    codentidad = ?,
                    cuentabancaria = ?,
                    swiftentidad = ?,
                    codintermediario = ?,
                    swiftintermediario = ?,
                    codpais = ?,
                    codmoneda = ?,
                    factorprecio = ?,
                    notasp = ?
                    WHERE codproveedor = ?
                ";
                $stmt = $mysqli->prepare($sql);
                
                $stmt->bind_param(
                    "ssssssssssssssssiidsii",  // 22 especificadores para 22 parámetros
                    $datos['nombre'],
                    $datos['nif'],
                    $datos['direccion'],
                    $datos['codprovincia'],
                    $datos['localidad'],
                    $datos['codpostal'],
                    $datos['telefono'],
                    $datos['movil'],
                    $datos['email'],
                    $datos['web'],
                    $datos['contactop'],
                    $datos['giro'],
                    $datos['codentidad'],
                    $datos['cuentabancaria'],
                    $datos['swiftentidad'],
                    $datos['codintermediario'],
                    $datos['swiftintermediario'],
                    $datos['codpais'],
                    $datos['codmoneda'],
                    $datos['factorprecio'],
                    $datos['notasp'],
                    $id
                );

            } else {

                $sql = "INSERT INTO proveedores_$rut_cli (
                    nombre, nif, direccion, codprovincia, localidad, codpostal,
                    telefono, movil, email, web, contactop, giro, codentidad,
                    cuentabancaria, swiftentidad, codintermediario, swiftintermediario,
                    codpais, codmoneda, factorprecio, notasp, borrado
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '0')";

                $stmt = $mysqli->prepare($sql);
                if (!$stmt) {
                    die("Error al preparar la consulta: " . $mysqli->error);
                }

                // Asegurar que ningún dato sea NULL (convertir a string vacío si es necesario)
                foreach ($datos as $key => $value) {
                    if ($value === null) {
                        $datos[$key] = '';
                    }
                }

                // Cadena de tipos CORRECTA para 21 parámetros:
                // s = string (17)
                // i = integer (2 - codpais, codmoneda)
                // d = double (1 - factorprecio)
                // Total: 20 caracteres (necesitas 21 - falta uno)
                // Asumiendo que codprovincia es string:
                $tipos = "sssssssssssssssssiids"; // 20 caracteres - falta 1

                // La versión CORRECTA debería ser (21 caracteres):
                $tipos = "sssssssssssssssssiids"; // Si codprovincia es string, agregar una 's' más
                // Ejemplo completo:
                $stmt->bind_param(
                    "sssssssssssssssssiids", // 21 caracteres para 21 parámetros
                    $datos['nombre'],
                    $datos['nif'],
                    $datos['direccion'],
                    $datos['codprovincia'], // string
                    $datos['localidad'],
                    $datos['codpostal'],
                    $datos['telefono'],
                    $datos['movil'],
                    $datos['email'],
                    $datos['web'],
                    $datos['contactop'],
                    $datos['giro'],
                    $datos['codentidad'],
                    $datos['cuentabancaria'],
                    $datos['swiftentidad'],
                    $datos['codintermediario'],
                    $datos['swiftintermediario'],
                    $datos['codpais'],      // integer
                    $datos['codmoneda'],    // integer
                    $datos['factorprecio'], // double
                    $datos['notasp']
                );
            }

            if ($stmt->execute()) {
                echo "<script>
                    alert('Proveedor " . ($es_edicion ? 'actualizado' : 'creado') . " correctamente');
                    window.opener.location.reload();
                    window.close();
                </script>";
                exit;
            } else {
                error_log("Error al guardar proveedor: " . $stmt->error);
                $errores[] = 'Error al guardar: ' . $stmt->error;
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>
    
    <style>
        body { background-color: #F9F9F9; padding: 20px; }
        .form-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        .btn-primary { background-color: #0A74DA; border-color: #0A74DA; }
        .btn-secondary { background-color: #6c757d; border-color: #6c757d; }
        .form-label { font-weight: 500; }
        .required-field::after { content: " *"; color: #DC3545; }
        .readonly-field { background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4"><?php echo $titulo; ?></h2>
            
            <?php if (!empty($errores)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="formProveedor">
                <div class="row g-3">
                    <!-- Primera columna -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombre" class="form-label required-field">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required 
                                   value="<?php echo htmlspecialchars($proveedor['nombre']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="nif" class="form-label required-field">RUT</label>
                            <input type="text" class="form-control" id="nif" name="nif" required 
                                   value="<?php echo htmlspecialchars($proveedor['nif']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="direccion" class="form-label required-field">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" required 
                                   value="<?php echo htmlspecialchars($proveedor['direccion']); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="codprovincia" class="form-label required-field">Provincia</label>
                                <input type="text" class="form-control" id="codprovincia" name="codprovincia" required
                                       value="<?php echo htmlspecialchars($proveedor['codprovincia']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="localidad" class="form-label required-field">Localidad</label>
                                <input type="text" class="form-control" id="localidad" name="localidad" required 
                                       value="<?php echo htmlspecialchars($proveedor['localidad']); ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="codpostal" class="form-label">Código Postal</label>
                                <input type="text" class="form-control" id="codpostal" name="codpostal" 
                                       value="<?php echo htmlspecialchars($proveedor['codpostal']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="codpais" class="form-label">País</label>
                                <input type="text" class="form-control readonly-field" id="codpais" name="codpais" 
                                       value="CHILE" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Segunda columna -->
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" 
                                       value="<?php echo htmlspecialchars($proveedor['telefono']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="movil" class="form-label">Móvil</label>
                                <input type="text" class="form-control" id="movil" name="movil" 
                                       value="<?php echo htmlspecialchars($proveedor['movil']); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label required-field">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required 
                                   value="<?php echo htmlspecialchars($proveedor['email']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="web" class="form-label">Web</label>
                            <input type="text" class="form-control" id="web" name="web" 
                                   value="<?php echo htmlspecialchars($proveedor['web']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="contactop" class="form-label">Persona de Contacto</label>
                            <input type="text" class="form-control" id="contactop" name="contactop" 
                                   value="<?php echo htmlspecialchars($proveedor['contactop']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="giro" class="form-label">Giro/Rubro</label>
                            <input type="text" class="form-control" id="giro" name="giro" 
                                   value="<?php echo htmlspecialchars($proveedor['giro']); ?>">
                        </div>
                    </div>
                    
                    <!-- Tercera columna (Datos bancarios) -->
                    <div class="col-md-6">
                        <h5 class="mb-3">Datos Bancarios</h5>
                        
                        <div class="mb-3">
                            <label for="codentidad" class="form-label">Entidad Bancaria</label>
                            <input type="text" class="form-control" id="codentidad" name="codentidad" 
                                   value="<?php echo htmlspecialchars($proveedor['codentidad']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="cuentabancaria" class="form-label">Cuenta Bancaria</label>
                            <input type="text" class="form-control" id="cuentabancaria" name="cuentabancaria" 
                                   value="<?php echo htmlspecialchars($proveedor['cuentabancaria']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="swiftentidad" class="form-label">SWIFT Entidad</label>
                            <input type="text" class="form-control" id="swiftentidad" name="swiftentidad" 
                                   value="<?php echo htmlspecialchars($proveedor['swiftentidad']); ?>">
                        </div>
                    </div>
                    
                    <!-- Cuarta columna (Más datos bancarios y otros) -->
                    <div class="col-md-6">
                        <h5 class="mb-3 invisible">.</h5> <!-- Espaciador alineado -->
                        
                        <div class="mb-3">
                            <label for="codintermediario" class="form-label">Intermediario</label>
                            <input type="text" class="form-control" id="codintermediario" name="codintermediario" 
                                   value="<?php echo htmlspecialchars($proveedor['codintermediario']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="swiftintermediario" class="form-label">SWIFT Intermediario</label>
                            <input type="text" class="form-control" id="swiftintermediario" name="swiftintermediario" 
                                   value="<?php echo htmlspecialchars($proveedor['swiftintermediario']); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="codmoneda" class="form-label">Moneda</label>
                                <select class="form-select" id="codmoneda" name="codmoneda">
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($monedas as $moneda): ?>
                                        <option value="<?php echo $moneda['codigo']; ?>" 
                                            <?php if ($moneda['codigo'] == $proveedor['codmoneda']) echo 'selected'; ?>>
                                            <?php echo htmlspecialchars($moneda['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="factorprecio" class="form-label">Factor Precio</label>
                                <input type="number" step="0.01" class="form-control" id="factorprecio" name="factorprecio" 
                                       value="<?php echo htmlspecialchars($proveedor['factorprecio']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notas -->
                    <div class="col-12">
                        <div class="mb-3">
                            <label for="notasp" class="form-label">Notas</label>
                            <textarea class="form-control" id="notasp" name="notasp" rows="3"><?php echo htmlspecialchars($proveedor['notasp']); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Botones -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="window.close();">Cancelar</button>
                            <button type="submit" class="btn btn-primary"><?php echo $es_edicion ? 'Actualizar' : 'Guardar'; ?></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Validación antes de enviar
        document.getElementById('formProveedor').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validar campos requeridos
            const requiredFields = ['nombre', 'nif', 'direccion', 'codprovincia', 'localidad', 'email'];
            requiredFields.forEach(field => {
                const element = document.getElementById(field);
                if (!element.value.trim()) {
                    element.classList.add('is-invalid');
                    isValid = false;
                } else {
                    element.classList.remove('is-invalid');
                }
            });
            
            // Validar email
            const email = document.getElementById('email');
            if (email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                email.classList.add('is-invalid');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Por favor complete todos los campos requeridos correctamente.');
            }
        });
    </script>
</body>
</html>



