<?php
    header('Content-type: text/html; charset=utf-8');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
        header("Location: login.php");
        exit;
    }
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];

    $titulo_pagina = 'CLIENTES FACTURE MAS';

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    $actualiza_ambiente = " 
        UPDATE users u
        JOIN parametros_fm p ON 
            u.rut_emisor = p.rutemisor AND 
            u.loc_emp = p.codlocal AND
            p.nombre = 'AMBIENTE' 
        SET 
            u.ambiente = p.valor
    ";
    $resultado = $mysqli->query($actualiza_ambiente);

    $search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';
    $order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'ambiente';
    $order_direction = isset($_GET['order_direction']) && $_GET['order_direction'] === 'asc' ? 'asc' : 'asc';

    $registros_por_pagina = 9; // Aumenté la cantidad de registros por página
    $pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $offset = ($pagina_actual - 1) * $registros_por_pagina;

    $total_registros_sql = "SELECT COUNT(*) as total FROM users WHERE 1=1";

    $nif_limpio = str_replace(['.', '-', ' '], '', $search_text);

    if (!empty($search_text)) {
        $total_registros_sql .= " AND (
            username LIKE '%$search_text%' OR
            nombre LIKE '%$search_text%' OR
            REPLACE(REPLACE(REPLACE(rut_emisor, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%' OR
            EXISTS (
                        SELECT 1 FROM parametros_fm 
                        WHERE rutemisor = users.rut_emisor 
                        AND codlocal = users.loc_emp 
                        AND nombre = 'RAZONSOCIAL'
                        AND valor LIKE '%$search_text%'
                    )
        )";
    }
    $result_total = $mysqli->query($total_registros_sql);
    $row_total = $result_total->fetch_assoc();
    $total_registros = $row_total['total'];
    $total_paginas = ceil($total_registros / $registros_por_pagina);

    $sql = "SELECT * FROM users WHERE 1=1";
    if (!empty($search_text)) {
        $sql .= " AND (
            username LIKE '%$search_text%' OR
            nombre LIKE '%$search_text%' OR
            REPLACE(REPLACE(REPLACE(rut_emisor, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%' OR
            EXISTS (
                SELECT 1 FROM parametros_fm 
                WHERE rutemisor = users.rut_emisor 
                AND codlocal = users.loc_emp 
                AND nombre = 'RAZONSOCIAL'
                AND valor LIKE '%$search_text%'
            )
        )";
    }
    $sql .= " ORDER BY $order_by $order_direction LIMIT $offset, $registros_por_pagina";
    $result = $mysqli->query($sql);

    function generate_order_url($column, $current_order_by, $current_order_direction) {
        $order_direction = ($current_order_by === $column && $current_order_direction === 'asc') ? 'desc' : 'asc';
        return "?order_by=$column&order_direction=$order_direction";
    }

    function getNombrePerfil($id_perfil, $mysqli) {
        $sql = "SELECT nombre_perfil FROM perfiles WHERE id_perfil = $id_perfil";
        $result = $mysqli->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['nombre_perfil'];
        }
        return 'Desconocido';
    }

    function getNombreLocal( $rutemisor, $numlocal, $mysqli ) {
        $sql = "SELECT nombre FROM locales WHERE rut_emi='$rutemisor' and numlocal = $numlocal";
        $result = $mysqli->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['nombre'];
        }
        return 'Desconocido';
    }

    function buscarParametro( $mysqli, $rutemisor, $local, $parametro ) {
        $sql = "SELECT valor FROM parametros_fm WHERE rutemisor = ? AND codlocal = ? AND nombre = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param( "sis", $rutemisor, $local, $parametro );
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['valor'];
    }


    function formatearRut($rut) {
        $rut = preg_replace('/[^0-9kK]/', '', $rut);
        $cuerpo = substr($rut, 0, -1);
        $dv = substr($rut, -1);
        return number_format($cuerpo, 0, '', '.') . '-' . strtoupper($dv);
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Usuarios</title>

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <style>
        body { 
            background-color: #F9F9F9; 
            color: black; 
            padding: 0;
            margin: 0;
        }
        .container-fluid {
            max-width: 98%;
            padding: 0 15px;
        }
        .container-box { 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); 
            margin-top: 15px;
        }
        .table-hover tbody tr:hover { 
            background-color: #e6f2ff; 
        }
        .btn-primary { 
            background-color: #0A74DA; 
            border-color: #0A74DA; 
        }
        .btn-warning { 
            background-color: #FF8C00; 
            border-color: #FF8C00; 
            color: white; 
        }
        .btn-danger { 
            background-color: #DC3545; 
            border-color: #DC3545; 
            color: white; 
        }
        th, td { 
            text-align: left; 
            vertical-align: middle; 
            white-space: nowrap;
        }
        .table tbody tr td {
            padding-top: 8px;
            padding-bottom: 8px;
        }
        .pagination {
            margin-top: 20px !important;
            padding-top: 10px !important;
        }
        .search-container {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        .search-container .form-control {
            flex-grow: 1;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .action-buttons .btn {
            padding: 5px 10px;
            font-size: 0.875rem;
        }
    </style>

    <script>
        function openPopup(url) {
            window.open(url, 'popupWindow', 'width=1000,height=800,scrollbars=yes,resizable=yes');
        }
        
        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                document.getElementById("search_text").value = "";
                window.location.href = window.location.pathname;
            }
        });
        
        function inicio() {
            document.getElementById("search_text").focus();
            document.getElementById("titulo-pvnta").innerText = document.getElementById("titulo_pagina").value;
        }

        function eliminarUsuario(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este usuario?")) {
                fetch(`eliminar_usuario.php?id=${id}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Usuario eliminado correctamente.");
                        window.location.reload();
                    } else {
                        alert("Error al eliminar el usuario: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Error al eliminar el usuario.");
                });
            }
        }

        document.addEventListener("keydown", function(event) {
            if (event.key === "ArrowRight") {
                let nextPage = <?php echo min($total_paginas, $pagina_actual + 1); ?>;
                if (nextPage > <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + nextPage + "&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=" + encodeURIComponent(document.getElementById("search_text").value);
                }
            }
            if (event.key === "ArrowLeft") {
                let prevPage = <?php echo max(1, $pagina_actual - 1); ?>;
                if (prevPage < <?php echo $pagina_actual; ?>) {
                    window.location.href = "?pagina=" + prevPage + "&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=" + encodeURIComponent(document.getElementById("search_text").value);
                }
            }
        });
 
        // Función para cambiar estado - Versión mejorada
        function cambiarEstadoUsuario(btn) {
            const userId = btn.getAttribute('data-id');
            const currentState = btn.getAttribute('data-estado');
            const newState = currentState == 1 ? 0 : 1;
            
            // Guardar el texto original para restaurar en caso de error
            const originalText = btn.textContent;
            
            // Mostrar spinner
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            btn.disabled = true;
            
            fetch(`actualizar_estado.php?id=${userId}&estado=${newState}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la red');
                    }
                    return response.json();
                })
                .then(data => {
                    if(data.success) {
                        // Actualizar apariencia del botón
                        btn.setAttribute('data-estado', newState);
                        btn.classList.remove('btn-success', 'btn-danger');
                        btn.classList.add(newState == 1 ? 'btn-success' : 'btn-danger');
                        btn.textContent = newState == 1 ? 'Activo' : 'Inactivo';
                        
                        // Opcional: Mostrar notificación de éxito
                        console.log('Estado actualizado correctamente');
                    } else {
                        throw new Error(data.message || 'Error desconocido');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    btn.textContent = originalText;
                    alert('Error al actualizar el estado: ' + error.message);
                })
                .finally(() => {
                    btn.disabled = false;
                });
        }

        // Asignar eventos después de que el DOM esté completamente cargado
        document.addEventListener('DOMContentLoaded', function() {
            // Delegación de eventos para manejar clics en botones de estado
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('estado-btn')) {
                    if (confirm('¿Estás seguro de cambiar el estado de este usuario?')) {
                        cambiarEstadoUsuario(e.target);
                    }
                }
            });
        });
        
    </script>
</head>
<body onLoad="inicio();">

<div class="container-fluid">
    <div class="container-box">
        <h2 id="titulo-pvnta" class="text-center">USUARIOS</h2>
        <form method="GET" class="row g-3">
            <div class="col-md-9">
                <label for="search_text" class="form-label"></label>
                <input type="text" id="search_text" name="search_text" class="form-control" 
                       placeholder="Ingrese Usuario, Nombre o RUT Emisor" 
                       value="<?php echo htmlspecialchars($search_text); ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-50 me-2">Buscar</button>
                <button type="button" class="btn btn-success w-50" onclick="openPopup('nuevo_editar_usuario.php');">Nuevo</button>
            </div>
        </form>
    </div>

    <div class="container-box mt-3">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Prod</th>
                        <th>Rut Emisor</th>
                        <th>Nombre</th>
                        <th>Sucursal</th>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Perfil</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <?php if ($row['ambiente'] == 0): ?>
                                    <span class="text-danger fw-bold">PROD</span>
                                <?php else: ?>
                                    DESA
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['rut_emisor']); ?></td>
                            <td><?php echo substr(buscarParametro($mysqli, $row['rut_emisor'], $row['loc_emp'], 'RAZONSOCIAL' ),0,30); ?></td>
                            <td><?php echo getNombreLocal($row['rut_emisor'], $row['loc_emp'], $mysqli); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td><?php echo getNombrePerfil($row['perfil'], $mysqli); ?></td>
                            <td><?php echo htmlspecialchars($row['correo']); ?></td>
                            <td><?php echo htmlspecialchars($row['celphone']); ?></td>
                            <td>
                                <button class="btn btn-sm estado-btn <?php echo $row['estado'] == 1 ? 'btn-success' : 'btn-danger'; ?>" 
                                        data-id="<?php echo $row['id']; ?>" 
                                        data-estado="<?php echo $row['estado']; ?>"
                                        title="Click para cambiar estado">
                                    <?php echo $row['estado'] == 1 ? 'Activo' : 'Inactivo'; ?>
                                </button>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-warning" onclick="openPopup('nuevo_editar_usuario.php?id=<?php echo $row['id']; ?>');">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <button class="btn btn-danger" onclick="eliminarUsuario(<?php echo $row['id']; ?>);">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <input id="titulo_pagina" name="titulo_pagina" value="<?php echo $titulo_pagina ?>" type="hidden">
    </div>

    <nav>
        <ul class="pagination justify-content-center">
            <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?pagina=<?php echo max(1, $pagina_actual - 1); ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>">Anterior</a>
            </li>

            <?php
            $pagina_inicio = max(1, $pagina_actual - 4);
            $pagina_fin = min($total_paginas, $pagina_inicio + 9);

            if ($pagina_fin - $pagina_inicio < 9) {
                $pagina_inicio = max(1, $pagina_fin - 9);
            }

            for ($i = $pagina_inicio; $i <= $pagina_fin; $i++): ?>
                <li class="page-item <?php echo ($pagina_actual == $i) ? 'active' : ''; ?>">
                    <a class="page-link" href="?pagina=<?php echo $i; ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?pagina=<?php echo min($total_paginas, $pagina_actual + 1); ?>&order_by=<?php echo $order_by; ?>&order_direction=<?php echo $order_direction; ?>&search_text=<?php echo urlencode($search_text); ?>">Siguiente</a>
            </li>
        </ul>
    </nav>
</div>

</body>
</html>