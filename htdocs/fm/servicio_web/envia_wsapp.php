<?php

    function envia_whatsapp( $archivo, $nombrecli, $telefono, $RznSocialEmisor, $celular ) {

        // Antes de enviar el archivo
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");

        include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

        $url = 'https://www.facturemas.cl/dte/';

        $params=array(
            'token' => $token,
            'to' => $telefono,
            'body' => 'Un saludo de FactureMAs',
            'filename' => $archivo,                                              // Nombre del archivo a enviar
            'caption' => 'Estimado Señor, 

    '.trim($nombrecli).'

    Adjuntamos documento de su compra,

    Gracias por su visita,
    Saluda Atentamente

    '.trim($RznSocialEmisor).'
    '.$celular.'

    Desarrollado por:
    www.FactureMas.cl
    +56 9 9359 0764

    ',                                                                           // Pie de foto opcional
            'document' => $url.$archivo              // URL pública del archivo
        );

        $curl = curl_init();
        curl_setopt_array($curl, array(
        // CURLOPT_URL => "https://api.ultramsg.com/$instance_id/messages/chat",              // Mensajes
            CURLOPT_URL => "https://api.ultramsg.com/$instance_id/messages/document",          // Adjuntos
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_HTTPHEADER => array(
            "content-type: application/x-www-form-urlencoded"
            ),
        ));
            
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        return( $response );
    }

?>
