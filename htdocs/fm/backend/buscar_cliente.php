<?php

    header('Content-type: text/html; charset=utf-8');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    session_start();
    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];
    $ambiente_ejecucion = $_SESSION['datos_sesion']['ambiente'];
    $RznSocialEmisor = $_SESSION['datos_sesion']['RznSocialEmisor'];

    $rut_cli=limpiarRut($rut_emis);

    // Sanitizar la entrada del usuario
    $query = mysqli_real_escape_string($conn, $_POST['query']);

    // Limpiamos el query para NIF (eliminamos puntos, guiones, espacios)
    $nif_limpio = str_replace(['.', '-', ' '], '', $query);
    $sql_clientes = " 
        SELECT 
            codcliente, 
            nombre, 
            nif 
        FROM clientes_$rut_cli 
        WHERE 
            nombre LIKE '%$query%' OR 
            REPLACE(REPLACE(REPLACE(nif, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%'
        LIMIT 10
    ";
        
    $result = mysqli_query($conn, $sql_clientes);

    // Verificar si se encontraron resultados en la tabla `clientes`
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<a href='#' class='list-group-item list-group-item-action cliente-item' data-id='{$row['codcliente']}'>{$row['nombre']} ({$row['nif']})</a>";
        }
    } else {
        // Si no se encontraron resultados en `clientes`, buscar en la tabla `clientes_sii`
        $sql_clientes_sii = "
            SELECT 
                codcliente_sii, nombre_sii, rut_sii, dv_sii 
            FROM 
                clientes_sii 
            WHERE 
                nombre_sii LIKE '%$query%' OR 
                REPLACE(REPLACE(REPLACE(rut_sii, '.', ''), '-', ''), ' ', '') LIKE '%$nif_limpio%'
            LIMIT 10
        ";
        $result_sii = mysqli_query($conn, $sql_clientes_sii);

        if (mysqli_num_rows($result_sii) > 0) {
            while ($row_sii = mysqli_fetch_assoc($result_sii)) {
                // Formatear el RUT con el DV (ejemplo: 12345678-9)
                $rut_formateado = $row_sii['rut_sii'] . '-' . $row_sii['dv_sii'];
                echo "<a href='#' class='list-group-item list-group-item-action cliente-item' data-id='{$row_sii['codcliente_sii']}'>{$row_sii['nombre_sii']} ({$rut_formateado})</a>";
            }
        } else {
            // Si no se encontraron resultados en ninguna de las dos tablas
            echo "<a href='#' class='list-group-item list-group-item-action disabled'>No se encontraron resultados.</a>";
        }
    }

    function limpiarRut($rut) {
        // Eliminar puntos y guion
        $rut = preg_replace('/[.\-]/', '', $rut);
        // Eliminar el último carácter (dígito verificador)
        return substr($rut, 0, -1);
    }

?>