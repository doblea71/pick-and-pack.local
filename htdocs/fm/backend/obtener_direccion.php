<?php
    header('Content-Type: application/json; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
    $RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];

    $rut_cli=limpiarRut($rut_emis);

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    $cliente_id = $_POST['cliente_id'];

    // Buscar en la base de datos
    $result = mysqli_query($conn, "SELECT c.nif as rut, c.nombre as razon_social, c.girocliente as giro, 
                                d.direccion, d.dircodprovincia as comuna, d.dirlocalidad as ciudad, 
                                d.diremail as email, d.dirmovil as celular 
                                FROM clientes_$rut_cli c 
                                LEFT JOIN direcciones_$rut_cli d ON c.codcliente = d.codcliente 
                                WHERE c.codcliente = '$cliente_id' LIMIT 1");

    if (mysqli_num_rows($result) > 0) {
        $cliente = mysqli_fetch_assoc($result);
        echo json_encode($cliente, JSON_UNESCAPED_UNICODE);
    } else {

        $result = mysqli_query($conn, " SELECT 
                CONCAT(c.rut_sii, '-', c.dv_sii) AS rut, 
                c.nombre_sii AS razon_social, 
                '' AS giro, 
                d.dir_cal AS direccion, 
                d.dir_com AS comuna, 
                d.dir_ciu AS ciudad, 
                '' AS email, 
                '' AS celular 
            FROM 
                clientes_sii c 
            LEFT JOIN 
                dir_sii d ON d.dir_rut = c.rut_sii 
            WHERE 
                c.codcliente_sii = '$cliente_id' 
            LIMIT 1 " 
        );

        if (mysqli_num_rows($result) > 0) {
            $cliente = mysqli_fetch_assoc($result);
            echo json_encode($cliente, JSON_UNESCAPED_UNICODE);
        } else { 
            echo json_encode(["error" => "Cliente no encontrado"]);
        }
        
    }  
    
    function limpiarRut($rut) {
        // Eliminar puntos y guion
        $rut = preg_replace('/[.\-]/', '', $rut);
        // Eliminar el último carácter (dígito verificador)
        return substr($rut, 0, -1);
    }
?>
