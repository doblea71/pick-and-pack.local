<?
	//==========================================================================================
	//       ENVIA MAIL 
	// =========================================================================================

	function envia_mail($host, $usermail, $userpass, $desde, $nombredesde, $destino, $tema, $texto, $adjunto, $copia )
	{	
	
		require "class.phpmailer.php";
		require "class.smtp.php";		
	
		$phpmailer = new PHPMailer();
	
		$phpmailer->CharSet = 'UTF-8';
		
		$phpmailer->Username = $usermail;
		$phpmailer->Password = $userpass; 	
	
		$phpmailer->SMTPSecure = 'tls';
		$phpmailer->Host = $host; 
		$phpmailer->Mailer = "smtp"; 
		$phpmailer->Port = 587;
		$phpmailer->IsSMTP(); 
		$phpmailer->SMTPAuth = true;
		$phpmailer->From = $desde;
		$phpmailer->FromName = $nombredesde;		
		$phpmailer->AddAddress($destino); 
		$phpmailer->Subject = $tema;	
		$phpmailer->Body = $texto;
		$phpmailer->AltBody = $texto;
		$phpmailer->IsHTML(true);
		$phpmailer->Timeout=30;

		if ( $copia<>"" ) {
			$numero_copias = substr_count($copia, ';');
			$array_copias = split(";",$copia);
			
			$i = 0; 
			while ( $i <= $numero_copias ) {
				$phpmailer->AddCC($array_copias[$i]);
				$i=$i+1;
			}	
		}	
		
		list($arch1, $arch2, $arch3) = split(';', $adjunto);
		if (file_exists($arch1)) { $phpmailer->AddAttachment($arch1); }
		if (file_exists($arch2)) { $phpmailer->AddAttachment($arch2); }
		if (file_exists($arch3)) { $phpmailer->AddAttachment($arch3); }
		
		$exito = $phpmailer->Send();
	
		$intentos=1; 
		while ((!$exito) && ($intentos < 1)) {
			sleep(5);
			$exito = $phpmailer->Send();
			$intentos=$intentos+1;	
		}

		return $exito;	
	}	
	
	function envia_mail_1($host, $usermail, $userpass, $desde, $nombredesde, $destino, $tema, $texto, $adjunto, $copia )
	{	
	
		require "phpmailer.php";
		require "smtp.php";		
	
		// primero hay que incluir la clase phpmailer para poder instanciar
		//un objeto de la misma
		//require "phpmailer/phpmailer.php";

		//instanciamos un objeto de la clase phpmailer al que llamamos 
		//por ejemplo mail
		$mail = new phpmailer();
	
		//Definimos las propiedades y llamamos a los métodos 
		//correspondientes del objeto mail

		//Con PluginDir le indicamos a la clase phpmailer donde se 
		//encuentra la clase smtp que como he comentado al principio de 
		//este ejemplo va a estar en el subdirectorio includes
		//$mail->PluginDir = "phpmailer/";

		
		//Con la propiedad Mailer le indicamos que vamos a usar un 
		//servidor smtp
		$mail->Mailer = "smtp";

		//Asignamos a Host el nombre de nuestro servidor smtp
		$mail->Host = $host;

		//Le indicamos que el servidor smtp requiere autenticación
		$mail->SMTPAuth = true;

		//Le decimos cual es nuestro nombre de usuario y password
		$mail->Username = $usermail; 
		$mail->Password = $userpass;

		//Indicamos cual es nuestra dirección de correo y el nombre que 
		//queremos que vea el usuario que lee nuestro correo
		$mail->From = $desde;
		$mail->FromName = $nombredesde;

		//el valor por defecto 10 de Timeout es un poco escaso dado que voy a usar 
		//una cuenta gratuita, por tanto lo pongo a 30  
		$mail->Timeout=30;

		//Indicamos cual es la dirección de destino del correo
		$mail->AddAddress($destino);
		
		if ( $copia<>"" ) {
			$numero_copias = substr_count($copia, ';');
			$array_copias = split(";",$copia);
			
			$i = 0; 
			while ( $i <= $numero_copias ) {
				$mail->AddCC($array_copias[$i]);
				$i=$i+1;
			}	
		}	

		//Asignamos asunto y cuerpo del mensaje
		//El cuerpo del mensaje lo ponemos en formato html, haciendo 
		//que se vea en negrita
		$mail->Subject = $tema;
		$mail->Body = $texto;

		//Definimos AltBody por si el destinatario del correo no admite email con formato html 
		$mail->AltBody = $texto;
		
		list($arch1, $arch2, $arch3) = split(';', $adjunto);
		if (file_exists($arch1)) { $mail->AddAttachment($arch1); }
		if (file_exists($arch2)) { $mail->AddAttachment($arch2); }
		if (file_exists($arch3)) { $mail->AddAttachment($arch3); }
		
//		if ($adjunto<>"") { 
//			if (file_exists($adjunto)) { $mail->AddAttachment($adjunto); }
//		}	

		//se envia el mensaje, si no ha habido problemas 
		//la variable $exito tendra el valor true
		$exito = $mail->Send();

		//Si el mensaje no ha podido ser enviado se realizaran 4 intentos mas como mucho 
		//para intentar enviar el mensaje, cada intento se hara 5 segundos despues 
		//del anterior, para ello se usa la funcion sleep	
		$intentos=1; 
		while ((!$exito) && ($intentos < 1)) {
			sleep(5);
			//echo $mail->ErrorInfo;
			$exito = $mail->Send();
			$intentos=$intentos+1;	
		}
				
		if(!$exito) {
			?><script>
				//alert ( "Problemas enviando correo electrónico " );
			</script><?			
		} else {
			?><script>
				//alert ( "Mensaje enviado correctamente ..." );
			</script><?			
		} 	

		return $exito;	
	}
?>
