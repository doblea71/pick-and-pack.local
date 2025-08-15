<?php
    header('Content-Type: application/json'); // Establecemos el tipo de contenido como JSON

    date_default_timezone_set('America/Santiago');
    include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

    $response = [
        'success' => false,
        'message' => '',
        'data' => [
            'nuevas_familias' => 0,
            'total_familias' => 0
        ]
    ];

    try {
        session_start();
        $rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
        $rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
        $rut_cli = substr($rut_cli, 0, -1);

        $mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

        $consulta = "
            SELECT DISTINCT TRIM(UPPER(familia)) AS familia 
            FROM carga_articulos_$rut_cli 
            WHERE TRIM(familia) <> ''
        ";
        $resultado = $mysqli->query($consulta);

        $nuevas_familias = 0;
        $total_familias = $resultado->num_rows;

        if ($total_familias > 0) {

            $stmt_verificar = $mysqli->prepare("SELECT codfamilia FROM familias WHERE UPPER(TRIM(nombre)) = ? AND borrado = 0");
            $stmt_insertar  = $mysqli->prepare("INSERT INTO familias (nombre, borrado) VALUES (?, 0)");

            while ( $fila = $resultado->fetch_assoc() ) {
                $familia = $fila['familia'];
                if ( trim($familia)!='' && trim($familia)!=null && trim($familia)!='0' ) {
                    $stmt_verificar->bind_param("s", $familia);
                    $stmt_verificar->execute();
                    $stmt_verificar->store_result();
                    
                    if ( $stmt_verificar->num_rows === 0 ) {
                        $stmt_insertar->bind_param("s", $familia);
                        if ($stmt_insertar->execute()) {
                            $nuevas_familias++;
                        } else {
                            error_log("Error al insertar familia: " . $stmt_insertar->error);
                        }
                    }
                }
            }
            
            $stmt_verificar->close();
            $stmt_insertar->close();

            $response['success'] = true;
            $response['message'] = "Se ingresaron {$nuevas_familias}/{$total_familias} nuevas familias";
            $response['data'] = [
                'nuevas_familias' => $nuevas_familias,
                'total_familias' => $total_familias
            ];

        } else {
            
            $response['message'] = "No hay nuevas familias para ingresar...";
        
        }

    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
        error_log("Error en actualizar_familias.php: " . $e->getMessage());
    } finally {
        if (isset($mysqli)) {
            $mysqli->close();
        }
    }

    echo json_encode($response);
?>