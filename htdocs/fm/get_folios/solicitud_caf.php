<?php

//  require_once("lib/xmlseclibs/xmlseclibs.php");
    include 'xmlsignature.php';	

    function obtenerSemilla() {
        $client = new SoapClient("https://palena.sii.cl/DTEWS/CrSeed.jws?WSDL");
        $response = $client->getSeed();
        preg_match('/<SEMILLA>(.+)<\/SEMILLA>/', $response->getSeedReturn, $matches);
        return $matches[1] ?? null;
    }

    function firmarSemilla($semilla, $certPath) {
        $xml = '<getToken><item><Semilla>' . $semilla . '</Semilla></item></getToken>';
        $doc = new DOMDocument();
        $doc->loadXML($xml);

        $objDSig = new XMLSecurityDSig();
        $objDSig->setCanonicalMethod(XMLSecurityDSig::EXC_C14N);
        $objDSig->addReference($doc, XMLSecurityDSig::SHA1, ['http://www.w3.org/2000/09/xmldsig#enveloped-signature']);

        $objKey = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, ['type' => 'private']);
        $objKey->loadKey($certPath, true); // true = archivo .pem
        $objDSig->sign($objKey);
        $objDSig->add509Cert(file_get_contents($certPath));
        $objDSig->appendSignature($doc->documentElement);

        return $doc->saveXML();
    }

    function obtenerToken($semillaFirmada) {
        $client = new SoapClient("https://palena.sii.cl/DTEWS/CrSeed.jws?WSDL");
        $params = new stdClass();
        $params->pszXml = $semillaFirmada;
        $response = $client->getToken($params);
        preg_match('/<TOKEN>(.+)<\/TOKEN>/', $response->getTokenReturn, $matches);
        return $matches[1] ?? null;
    }

    function enviarSolicitudCAF($token, $xmlSolicitudPath) {
        $xml = file_get_contents($xmlSolicitudPath);

        $headers = [
            "Content-Type: text/xml",
            "Authorization: TOKEN $token",
            "Accept: text/xml"
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://palena.sii.cl/DTEWS/RequestFolio.jws");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);

        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }

    // === FLUJO COMPLETO ===
    $certPath = __DIR__ . '/certificado.pem';       // Ruta a tu .pem
    $xmlSolicitud = __DIR__ . '/SolicitudFolio.xml';

    echo "<pre>Solicitando semilla...\n";
    $semilla = obtenerSemilla();

    echo "Firmando semilla...\n";
    $semillaFirmada = firmarSemilla($semilla, $certPath);

    echo "Obteniendo token...\n";
    $token = obtenerToken($semillaFirmada);

    echo "Enviando solicitud CAF...\n";
    $respuesta = enviarSolicitudCAF($token, $xmlSolicitud);

    echo "Respuesta SII:\n" . htmlentities($respuesta) . "</pre>";

?>
