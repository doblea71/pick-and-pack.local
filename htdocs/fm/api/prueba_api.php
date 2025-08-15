<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require '../jwt/vendor/firebase/php-jwt/src/JWTExceptionWithPayloadInterface.php'; 
    require '../jwt/vendor/firebase/php-jwt/src/BeforeValidException.php';
    require '../jwt/vendor/firebase/php-jwt/src/ExpiredException.php';
    require '../jwt/vendor/firebase/php-jwt/src/SignatureInvalidException.php';
    require '../jwt/vendor/firebase/php-jwt/src/Key.php';
    require '../jwt/vendor/firebase/php-jwt/src/CachedKeySet.php'; 
    require '../jwt/vendor/firebase/php-jwt/src/JWT.php';

    use \Firebase\JWT\JWT;
    use \Firebase\JWT\Key;

    include("login_api.php");
    include("enviar_boleta.php");
    include("imprimir_boleta.php");

    $loginok = login_api( 'opc@fapi.cl', 'Mp52523232' );

    if ( $loginok['code']==200 ) {

        $token = $loginok['token'];
        // Decodificar el token
        $claveSecreta = 'Mp52523232!';
        $decoded = JWT::decode($token, new Key($claveSecreta, 'HS256'));

        // Acceder a los datos
/*        echo "<BR><BR>";
        echo "LOGIN : <BR>";
        echo "Token: " . $token . "<BR>";
        echo "User ID: " . $decoded->data->id . "<BR>";
        echo "Nombre: " . $decoded->data->nombre . "<BR>";
        echo "Email: " . $decoded->data->email . "<BR>";
        echo "Rol: " . $decoded->data->rol . "<BR>";
        echo "Local ID: " . $decoded->data->local_id . "<BR>";
        echo "Empresa ID: " . $decoded->data->empresa_id . "<BR>";
        echo "Rut Empresa: " . $decoded->data->empresa_rut . "<BR>";
        echo "Num Local: " . $decoded->data->local_numero . "<BR>";
        echo "razon_social: " . $decoded->data->razon_social. "<BR>";
        echo "direccion: " . $decoded->data->direccion. "<BR>";
        echo "comuna: " . $decoded->data->comuna. "<BR>";
        echo "giro: " . $decoded->data->giro. "<BR>";
        echo "ciudad: " . $decoded->data->ciudad. "<BR>";
        echo "email: " . $decoded->data->email. "<BR>";
        echo "telefono: " . $decoded->data->telefono. "<BR>";
        echo "ambiente: " . $decoded->data->ambiente. "<BR>";
*/
        $data = [
            "fecha_emision" => "2025-06-02",
            "tipo_documento" => 39,
            "empresa_id" => (int)$decoded->data->empresa_id,
            "local_id" => (int)$decoded->data->local_numero,
            "emisor" => [
                "rut" => $decoded->data->empresa_rut,
                "razon_social" => $decoded->data->razon_social,
                "giro" => $decoded->data->giro,
                "direccion" => $decoded->data->direccion,
                "comuna" => $decoded->data->comuna,
                "ciudad" => "Santiago"
            ],
            "receptor" => [
                "rut" => "98765432-1",
                "nombre" => "Cliente de Prueba",
                "direccion" => "Calle Inventada 456",
                "comuna" => "Providencia",
                "ciudad" => "Santiago"
            ],
            "items" => [
                [
                    "nombre" => "Producto A",
                    "cantidad" => 2,
                    "precio_unitario" => 5000
                ],
                [
                    "nombre" => "Producto A",
                    "cantidad" => 2,
                    "precio_unitario" => 5000
                ],
                [
                    "nombre" => "Producto A",
                    "cantidad" => 2,
                    "precio_unitario" => 5000
                ],
                [
                    "nombre" => "Producto A",
                    "cantidad" => 2,
                    "precio_unitario" => 5000
                ],
                [
                    "nombre" => "Producto B",
                    "cantidad" => 1,
                    "precio_unitario" => 10000
                ]
            ],
            "totales" => [
                "neto" => 20000,
                "iva" => 3800,
                "total" => 23800
            ]
        ];

        $respuesta_evia_boleta=enviar_boleta( $data, $token );
        if ( $respuesta_evia_boleta!=false ) {

            $id    = $respuesta_evia_boleta['id'];
            $folio = $respuesta_evia_boleta['folio'];
            $mensaje = $respuesta_evia_boleta['message'];
            $rutdelaempresa = $respuesta_evia_boleta['rutdelaempresa'];

/*            echo "<BR><BR>";
            echo "ENVIAR : <BR>";
            echo "id : ".$id."<BR>";
            echo "Folio : ".$folio."<BR>";
            echo "mensaje : ".$mensaje."<BR>";
            echo "rutdelaempresa : ".$rutdelaempresa."<BR>";
*/
            $Ok_imprimir_boleta=imprime_boleta( $folio, $token );
            $status = $Ok_imprimir_boleta['status'];
            $rutdelaempresa = $Ok_imprimir_boleta['respuesta']['rutdelaempresa'];
            $email = $Ok_imprimir_boleta['respuesta']['email'];
            $contenido = $Ok_imprimir_boleta['respuesta']['contenido'];

/*            echo "<BR><BR>";
            echo "IMPRIMIR : <BR>";
            echo "status : ".$status."<BR>";
            echo "rutdelaempresa : ".$rutdelaempresa."<BR>";
            echo "email : ".$email."<BR>";
            echo "folio : ".$folio."<BR>";
            echo "contenido : ".$contenido."<BR>";
            echo "<BR><BR>";
*/
            $rawData = base64_decode($contenido);    
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');  // Tipo binario
            header('Content-Disposition: attachment; filename="comando_escpos.txt"'); 
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . strlen($rawData));

            // 3. Enviar los datos binarios directamente
            echo $rawData;
            exit;

        }

    }

?>

