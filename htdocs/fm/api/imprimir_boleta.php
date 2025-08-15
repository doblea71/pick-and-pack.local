<?php
    function imprime_boleta($folio, $token) {
        $apiUrl = 'https://fapi.cl/boleta/imprimir?folio=' . urlencode($folio);
//        error_log("🟡 Llamando a: $apiUrl");

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]);

        // ⚠️ Desactivar validación SSL solo para pruebas
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

//        error_log("🟡 HTTP CODE: $httpCode");
//        error_log("🟡 CURL ERROR: $error");
//        error_log("🟡 RAW RESPONSE: " . var_export($response, true));

        curl_close($ch);

error_log("🟡 Respuesta cruda: " . $response); // O usa echo para ver en navegador

        $data = json_decode($response, true);
        if (!$data) {
    //        echo "⚠️ Error al obtener la boleta: Respuesta no válida<br>";
            return null;
        }

        return $data;
    }

?>

