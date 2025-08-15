<?php
    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        header("Location: login.php");
        exit;
    }
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

    $rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
    $rut_cli = substr($rut_cli, 0, -1);

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    // Inicializar variables
    $cliente = [
        'codcliente' => 0,
        'nombre' => '',
        'nif' => '',
        // ... otros campos con valores por defecto
    ];
    $direcciones = [];
    $error = '';
    $success = '';

    // Procesar formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $codcliente = isset($_POST['codcliente']) ? intval($_POST['codcliente']) : 0;
        
        // Recoger datos del formulario
        $clienteData = [
            'nombre' => $_POST['nombre'] ?? '',
            'nif' => $_POST['nif'] ?? '',
            // ... recoger todos los campos del cliente
        ];
        
        // Iniciar transacción
        $mysqli->begin_transaction();
        $transactionSuccess = true;
        
        try {
            if ($codcliente === 0) {
                // Insertar nuevo cliente
                $sql = "INSERT INTO clientes_$rut_cli (...) VALUES (...)";
                $stmt = $mysqli->prepare($sql);
                // ... bind_param y execute
                $codcliente = $stmt->insert_id;
            } else {
                // Actualizar cliente existente
                $sql = "UPDATE clientes_$rut_cli SET ... WHERE codcliente = ?";
                $stmt = $mysqli->prepare($sql);
                // ... bind_param y execute
            }
            
            // Procesar direcciones
            $direccionesData = $_POST['direcciones'] ?? [];
            foreach ($direccionesData as $index => $dir) {
                if ($dir['borrado'] == '1') {
                    // Eliminar dirección (borrado lógico)
                    $sqlDel = "UPDATE direcciones_$rut_cli SET borrado = '1' WHERE coddireccion = ?";
                    $stmtDel = $mysqli->prepare($sqlDel);
                    $stmtDel->bind_param("i", $dir['coddireccion']);
                    $stmtDel->execute();
                } else {
                    $dirData = [
                        'direccion' => $dir['direccion'] ?? '',
                        // ... otros campos de dirección
                    ];
                    
                    if (empty($dir['coddireccion']) || $dir['coddireccion'] == 0) {
                        // Nueva dirección
                        $sqlDir = "INSERT INTO direcciones_$rut_cli (...) VALUES (...)";
                        $stmtDir = $mysqli->prepare($sqlDir);
                        // ... bind_param y execute
                    } else {
                        // Actualizar dirección existente
                        $sqlDir = "UPDATE direcciones_$rut_cli SET ... WHERE coddireccion = ?";
                        $stmtDir = $mysqli->prepare($sqlDir);
                        // ... bind_param y execute
                    }
                }
            }
            
            $mysqli->commit();
            $success = "Cliente " . ($codcliente === 0 ? 'creado' : 'actualizado') . " exitosamente!";
            
            // Guardar en sesión para recargar después de cerrar
            $_SESSION['success_message'] = $success;
            
            // Redirigir para evitar reenvío del formulario
            header("Location: modifica_cliente.php?id=" . $codcliente);
            exit;
            
        } catch (Exception $e) {
            $mysqli->rollback();
            $error = "Error: " . $e->getMessage();
        }
    }

    // Cargar datos si estamos editando
    if (isset($_GET['id'])) {
        $codcliente = intval($_GET['id']);
        
        // Obtener datos del cliente
        $sql = "SELECT * FROM clientes_$rut_cli WHERE codcliente = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("i", $codcliente);
        $stmt->execute();
        $result = $stmt->get_result();
        $cliente = $result->fetch_assoc();
        
        // Obtener direcciones
        $sqlDir = "SELECT * FROM direcciones_$rut_cli WHERE codcliente = ? AND borrado = '0'";
        $stmtDir = $mysqli->prepare($sqlDir);
        $stmtDir->bind_param("i", $codcliente);
        $stmtDir->execute();
        $resultDir = $stmtDir->get_result();
        $direcciones = $resultDir->fetch_all(MYSQLI_ASSOC);
    }

    // Si no hay direcciones, crear una vacía
    if (empty($direcciones)) {
        $direcciones = [
            [
                'coddireccion' => 0,
                'direccion' => '',
                'dircodpais' => '',
                // ... otros campos vacíos
            ]
        ];
    }

    // Mostrar mensajes de éxito desde sesión
    if (isset($_SESSION['success_message'])) {
        $success = $_SESSION['success_message'];
        unset($_SESSION['success_message']);
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $cliente['codcliente'] ? 'Editar Cliente' : 'Nuevo Cliente' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
            background-color: #f8f9fa;
        }
        .popup-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .card-header {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="popup-container">
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
            <script>
                // Cerrar después de 2 segundos
                setTimeout(function() {
                    window.opener.location.reload();
                    window.close();
                }, 2000);
            </script>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <h2 class="mb-4"><?= $cliente['codcliente'] ? 'Editar Cliente' : 'Nuevo Cliente' ?></h2>
        
        <form method="POST" class="row g-3">
            <input type="hidden" name="codcliente" value="<?= $cliente['codcliente'] ?>">
            
            <!-- Campos del cliente -->
            <div class="col-md-6">
                <label class="form-label">Nombre*</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($cliente['nombre'] ?? '') ?>" required>
            </div>
            
            <div class="col-md-6">
                <label class="form-label">NIF*</label>
                <input type="text" name="nif" class="form-control" value="<?= htmlspecialchars($cliente['nif'] ?? '') ?>" required>
            </div>
            
            <!-- ... otros campos del cliente ... -->
            
            <!-- Sección de direcciones -->
            <div class="col-12 mt-4">
                <h4>Direcciones</h4>
                <div id="direcciones-container">
                    <?php foreach ($direcciones as $index => $dir): ?>
                        <div class="card mb-3 direccion">
                            <div class="card-header">
                                Dirección <?= $index + 1 ?>
                                <?php if ($index > 0): ?>
                                    <button type="button" class="btn btn-sm btn-danger float-end remove-direccion">Eliminar</button>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <input type="hidden" name="direcciones[<?= $index ?>][coddireccion]" value="<?= $dir['coddireccion'] ?>">
                                <input type="hidden" name="direcciones[<?= $index ?>][borrado]" class="borrado-flag" value="0">
                                
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label class="form-label">Dirección*</label>
                                        <input type="text" name="direcciones[<?= $index ?>][direccion]" class="form-control" value="<?= htmlspecialchars($dir['direccion'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Código Postal</label>
                                        <input type="text" name="direcciones[<?= $index ?>][dircodpostal]" class="form-control" value="<?= htmlspecialchars($dir['dircodpostal'] ?? '') ?>">
                                    </div>
                                </div>
                                
                                <!-- ... otros campos de dirección ... -->
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <button type="button" id="agregar-direccion" class="btn btn-secondary mt-2">
                    + Agregar otra dirección
                </button>
            </div>
            
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <button type="button" class="btn btn-light" onclick="window.close()">Cancelar</button>
            </div>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('direcciones-container');
        let counter = <?= count($direcciones) ?>;
        
        // Agregar nueva dirección
        document.getElementById('agregar-direccion').addEventListener('click', function() {
            const newIndex = counter++;
            const newDireccion = `
                <div class="card mb-3 direccion">
                    <div class="card-header">
                        Dirección ${newIndex + 1}
                        <button type="button" class="btn btn-sm btn-danger float-end remove-direccion">Eliminar</button>
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="direcciones[${newIndex}][coddireccion]" value="0">
                        <input type="hidden" name="direcciones[${newIndex}][borrado]" class="borrado-flag" value="0">
                        
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label class="form-label">Dirección*</label>
                                <input type="text" name="direcciones[${newIndex}][direccion]" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Código Postal</label>
                                <input type="text" name="direcciones[${newIndex}][dircodpostal]" class="form-control">
                            </div>
                        </div>
                        
                        <!-- ... otros campos de dirección ... -->
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', newDireccion);
        });
        
        // Eliminar dirección
        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-direccion')) {
                const card = e.target.closest('.card');
                const borradoFlag = card.querySelector('.borrado-flag');
                
                // Si es una dirección existente (no nueva), marcamos para borrado lógico
                if (borradoFlag) {
                    borradoFlag.value = '1';
                    card.style.display = 'none'; // Ocultar en lugar de eliminar
                } else {
                    // Si es nueva dirección, eliminar completamente
                    card.remove();
                }
            }
        });
    });
    </script>
</body>
</html>