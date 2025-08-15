<?php

	require_once 'twilio-sdk/src/Twilio/autoload.php';
	use Twilio\Rest\Client;

	mensagews( '+56993590764', 'Hola Oscar!!!', 'https://facturemas.cl/fm/twilio/PHP5.PC-Cuadernos.pdf' );
//	mensagews( '+56993590764', 'Hola Oscar!!!', '' );

	function mensagews ( $celcliente, $mensajeaclie, $adjunto  ) {

		include(dirname($_SERVER['DOCUMENT_ROOT']) . "/fmas/conectar_ir.php");

		// Configura tus credenciales de Twilio
		$sid = $sidtwilio;
		$token = $tokentwilio;
		$twilio_number = $twilio_numbertwilio; // Número de WhatsApp de Twilio

		// Número de WhatsApp del cliente
		$cliente_number = 'whatsapp:'.$celcliente;

		// Mensaje de prueba
		$mensaje = $mensajeaclie;

		// Inicializa el cliente Twilio
		$client = new Client($sid, $token);

		$archivo = $adjunto;

		if ( $archivo!='' ) {
			try {
				// Envía el mensaje de WhatsApp
				$message = $client->messages->create(
					$cliente_number,
					[
						'from' => $twilio_number,
						'body' => $mensaje,
						'mediaUrl' => [$archivo] 
					]
				);
				//echo "Mensaje enviado con éxito. SID: " . $message->sid;
			} catch (Exception $e) {
				//echo "Error al enviar mensaje: " . $e->getMessage();
			}
		} else {
			try {
				// Envía el mensaje de WhatsApp
				$message = $client->messages->create(
					$cliente_number,
					[
						'from' => $twilio_number,
						'body' => $mensaje
					]
				);
				//echo "Mensaje enviado con éxito. SID: " . $message->sid;
			} catch (Exception $e) {
				//echo "Error al enviar mensaje: " . $e->getMessage();
			}
		}
	}	

?>

