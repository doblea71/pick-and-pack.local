<?php
header('Content-Type: application/json');
date_default_timezone_set('America/Santiago');
include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

session_start();
if (!isset($_SESSION['datos_sesion']['username'])) {
    header("Location: login.php");
    exit;
}
$rut_emis  = $_SESSION['datos_sesion']['rut_emisor'];
$loc_emp   = $_SESSION['datos_sesion']['loc_emp'];
$idusuario = $_SESSION['datos_sesion']['idusuario'];

$rut_cli = preg_replace('/[.\-]/', '', $rut_emis);
$rut_cli = substr($rut_cli, 0, -1);

include ( "trae_parametro.php" );
$ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'abrirCaja':
        // Lógica para apertura (puedes agregar INSERT a otra tabla de "caja_estado")
        echo json_encode(['success' => true, 'message' => 'Caja abierta']);
        break;

    case 'cerrarCaja':
        // Lógica para cierre (puedes agregar UPDATE a tabla "caja_estado")
        echo json_encode(['success' => true, 'message' => 'Caja cerrada']);
        break;

    case 'getMovimientos':
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $pagina = $_GET['pagina'] ?? 1;
        $registrosPorPagina = 11; // Ajusta según necesidad
        
        $offset = ($pagina - 1) * $registrosPorPagina;
        
        // Consulta para los datos paginados
        $query = "SELECT c.*, u.nombre AS nombre_usuario 
                  FROM caja_$rut_cli c 
                  LEFT JOIN users u ON c.coduser = u.id 
                  WHERE DATE(c.fecha) = '$fecha' AND codloc=$loc_emp
                  ORDER BY c.fecha DESC
                  LIMIT $registrosPorPagina OFFSET $offset";
        
        $result = mysqli_query($mysqli, $query);
        $movimientos = mysqli_fetch_all($result, MYSQLI_ASSOC);
        
        // Consulta para el total de registros (para calcular páginas)
        $queryTotal = "SELECT COUNT(*) AS total FROM caja_$rut_cli WHERE DATE(fecha) = '$fecha' AND codloc=$loc_emp  ";
        $totalRegistros = mysqli_fetch_assoc(mysqli_query($mysqli, $queryTotal))['total'];
        
        echo json_encode([
            'movimientos' => $movimientos,
            'total' => $totalRegistros,
            'paginas' => ceil($totalRegistros / $registrosPorPagina)
        ]);
        break;

    default:
        echo json_encode(['error' => 'Acción no válida']);
}
?>