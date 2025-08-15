<?php

    function enviar_boleta( $datos_boleta, $token ) {

        $apiUrl = 'https://fapi.cl/boleta/emitir'; 

        // Inicializa cURL
        $ch = curl_init($apiUrl);

        // Configura la solicitud
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos_boleta));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Verifica errores
        if (curl_errno($ch)) {
 //           echo 'Error de cURL: ' . curl_error($ch)."<BR>";
        } else {
//            echo "Código HTTP: $httpCode\n"."<BR>";
//            echo "Respuesta:\n$response"."<BR>";
        }
        curl_close($ch);

        return json_decode($response, true);

    }

?>

