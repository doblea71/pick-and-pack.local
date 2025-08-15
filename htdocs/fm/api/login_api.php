<?php

    function login_api( $email, $clave ){

        //            RETORNOS
        //
        // 401 'Usuario no encontrado...'
        // 402 'Clave incorrecta...'    
        // 403 'Usuario bloqueado...'
        // 200 'Usuario logueado ok'

        $apiUrl = 'https://fapi.cl/login'; // Reemplaza con la URL real de tu API
        $data = [
            'email' => $email,              // Cambia por un email real en tu BD
            'password' => $clave            // Cambia por la contraseña correcta
        ];

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        
        // Ejecuta y captura la respuesta
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response !== false) {
            $decoded = json_decode($response, true);
    //        echo "Código HTTP Login: $httpCode"."<BR>";
    //        echo "Respuesta Login:\n$response"."<BR>";

            if ($httpCode === 200 && isset($decoded['token'])) {
                return [
                    'code' => 200,
                    'token' => $decoded['token'],
                    'user' => $decoded['user']
                ];
            } else {
                return [
                    'code' => $httpCode,
                    'error' => $decoded['respuesta']['message'] ?? 'Error desconocido'
                ];
            }
        } else {
     //       echo "Error de cURL: " . curl_error($ch);
            return [
                'code' => 500,
                'error' => 'Error de conexión cURL'
            ];
        }

    }


