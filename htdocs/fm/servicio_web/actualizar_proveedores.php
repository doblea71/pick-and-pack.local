<?php

    header('Content-Type: application/json');
    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    session_start();
    $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
    $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
    $rut_cli = substr($rut_cli, 0, -1);

    $response = [
        'success' => false,
        'message' => '',
        'stats' => []
    ];

    $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
    
    // ACTUALIZA PROVEEDORES
    $consulta = "SELECT DISTINCT prov1, rutproveedor1 FROM carga_articulos_$rut_cli WHERE trim(prov1)<>'' and trim(rutproveedor1)<>''";
    $rs_tabla = $mysqli->query($consulta);

    $nuevaproveedor = 0; 
    $actualizaproveedor = 0; 
    $numproveedores = $rs_tabla->num_rows; 

    while ($row = $rs_tabla->fetch_assoc()) {
        $prov1 = strtoupper(trim($row['prov1'])); 
        $rutproveedor1 = strtoupper(trim($row['rutproveedor1'])); 

        // Consulta parametrizada para seguridad
        $act_fac = $mysqli->prepare("SELECT * FROM proveedores_$rut_cli WHERE upper(trim(nombre))=upper(trim(?)) and borrado=0");
        $act_fac->bind_param('s', $prov1);
        $act_fac->execute();
        $rs_fac = $act_fac->get_result();
        
        if ($rs_fac->num_rows > 0) { 
            $update = "
                UPDATE proveedores_$rut_cli 
                SET nif='$rutproveedor1' 
                WHERE 
                    upper(trim(nombre))=upper(trim($prov1)) and 
                    borrado=0
            ";
//           file_put_contents('log_provee.txt', $update."\n", FILE_APPEND);
            $rs_tablaupdate = $mysqli->query($update);
            $actualizaproveedor++;
        } else {
            $insert = "
                INSERT INTO proveedores_$rut_cli 
                VALUES ( '', '$prov1', '$rutproveedor1', '', 'Ciudad', 'comuna', 'banco', 'cuenta', 'cod postal', 
                         '2345432', '', 'a@a.com', 'a.com', 0, 0, 1, '', 1, '', 1, '', '', '' )
            ";
//            file_put_contents('log_provee.txt', $insert."\n", FILE_APPEND);
            $rs_tablainsert = $mysqli->query($insert);
            $nuevaproveedor++;
        }
    }

    $response['success'] = true;
    $response['message'] = 'Proveedores actualizados correctamente';
    $response['stats'] = [
        'nuevos' => $nuevaproveedor,
        'actualizados' => $actualizaproveedor,
        'total' => $numproveedores
    ];
    $mysqli->close();

    ob_end_clean();
    echo json_encode($response);
    exit;

?>