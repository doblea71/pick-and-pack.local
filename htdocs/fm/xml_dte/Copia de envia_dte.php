<?php

	include( "../conectar.php" ); 
	include( "genera_envio.php" );
	include ("../funciones/enviar_mail.php"); 	
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numfacturaimpresa"];
	$tipodte = $lafila["tipodte"];
	$totalfactura = $lafila["totalfactura"];

	$nombre_doc_envio  = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_firmado.xml';
	$archivo_envio = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_envio;
	if ( file_exists( $archivo_envio ) ) {
		
		$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_empacado.xml';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_empacado;
		if ( file_exists( $archivo ) ) {
			?><script>
				if ( confirm("\n\nEsta factura fue enviada anteriormente ...!!\n\n\n Desea generar nuevamente el envio?...\n\n\n") ) {
					<?

					//=======================================================
					//       SE FIRMA SETENVIO CON CERTIFICADO DIGITAL
					//=======================================================
					genera_setenvio( $numero_factura ); 
					
					//=======================================================
					//                    SE ENVIA DTE
					//=======================================================
					$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_empacado.xml';
					$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_empacado;
					//$archivo_destino = 'C:\xampp\htdocs\fm\servicio_web\\'.$nombre_doc_empacado;
					//copy( $archivo, $archivo_destino ); 
					
					if ( file_exists( $archivo ) ) {

						$nombre='SII';
						$apellido='SII';
						$email='sii@facturemas.com';
						$fono='2894 7015';
						$fecha=date("YY-mm-dd");;
						$fecha=substr($fecha,6,4).'-'.substr($fecha,3,2).'-'.substr($fecha,0,2);
						$horai='00:00:00';
						$horat='00:00:00';
						$desde='00:00:00';
						$hasta='00:00:00';
						$notas='Notas...';
						$comdesde='Comuna desde';
						$comhasta='Comuna hasta';
						$or_telleva=$numero_factura;
					
						$texto_mail = "<BR>";
						$texto_mail.= "Señor ".strtoupper($nombre).' '.strtoupper($apellido).',';
						$texto_mail.= "<BR><BR>Adjunto enviamos factura número $numero_factura para su gestión...";
						$texto_mail.= '<BR><BR>';
						$texto_mail.= 'Saludos cordiales,';
						$texto_mail.= '<BR>';
						$texto_mail.= '<BR>';
						$texto_mail.= 'Oscar Pizarro Cruz';
						$texto_mail.= '<BR>oscar.pizarro@facturemas.com';
						$texto_mail.= '<BR>Fono +56 9 9906 8908';
						$texto_mail.= '<BR>www.facturemas.com';
						$texto_mail.= '<BR><BR><BR><BR><BR>';
						
						$copia_correo='oscar.pizarro@facturemas.com';
					
					  //envia_mail( 'www.facturemas.com', 'oscar.pizarro@facturemas.com',  'ale5252', 'oscar.pizarro@facturemas.com',   'Factura '.$or_telleva,   $email, 'Factura '.$or_telleva, $texto_mail, $archivo, $copia_correo );
					  //envia_mail(                $host,                      $usermail,  $userpass,                         $desde,             $nombredesde, $destino,                  $tema,      $texto, $adjunto, $copia        );
					}
					
					?>
				}
			</script><?	
			
		} else {
		
			//=======================================================
			//       SE FIRMA SETENVIO CON CERTIFICADO DIGITAL
			//=======================================================
			genera_setenvio( $numero_factura ); 
		
			//=======================================================
			//                    SE ENVIA DTE
			//=======================================================
			$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_empacado.xml';
			$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_empacado;
			//$archivo_destino = 'C:\xampp\htdocs\fm\servicio_web\\'.$nombre_doc_empacado;
			//copy( $archivo, $archivo_destino ); 
			
			if ( file_exists( $archivo ) ) {

				$nombre='SII';
				$apellido='SII';
				$email='sii@facturemas.com';
				$fono='2894 7015';
				$fecha=date("YY-mm-dd");;
				$fecha=substr($fecha,6,4).'-'.substr($fecha,3,2).'-'.substr($fecha,0,2);
				$horai='00:00:00';
				$horat='00:00:00';
				$desde='00:00:00';
				$hasta='00:00:00';
				$notas='Notas...';
				$comdesde='Comuna desde';
				$comhasta='Comuna hasta';
				$or_telleva=$numero_factura;
			
				$texto_mail = "<BR>";
				$texto_mail.= "Señor ".strtoupper($nombre).' '.strtoupper($apellido).',';
				$texto_mail.= "<BR><BR>Adjunto enviamos factura número $numero_factura para su gestión...";
				$texto_mail.= '<BR><BR>';
				$texto_mail.= 'Saludos cordiales,';
				$texto_mail.= '<BR>';
				$texto_mail.= '<BR>';
				$texto_mail.= 'Oscar Pizarro Cruz';
				$texto_mail.= '<BR>oscar.pizarro@facturemas.com';
				$texto_mail.= '<BR>Fono +56 9 9906 8908';
				$texto_mail.= '<BR>www.facturemas.com';
				$texto_mail.= '<BR><BR><BR><BR><BR>';
				
				$copia_correo='oscar.pizarro@facturemas.com';
			
			  //envia_mail( 'www.facturemas.com', 'oscar.pizarro@facturemas.com',  'ale5252', 'oscar.pizarro@facturemas.com',   'Factura '.$or_telleva,   $email, 'Factura '.$or_telleva, $texto_mail, $archivo, $copia_correo );
			  //envia_mail(                $host,                      $usermail,  $userpass,                         $desde,             $nombredesde, $destino,                  $tema,      $texto, $adjunto, $copia        );
			}
		}
	}

	?><script>
		miPopup = window.open( "http://localhost:8080/fm/servicio_web/cliente_sii.php?rutSender=<? echo $rutSender; ?>&dvSender=<? echo $dvSender; ?>&rutCompany=<? echo $rutCompany; ?>&dvCompany=<? echo $dvCompany; ?>&file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $numero_factura; ?>&FechaEmision=<? echo $FechaEmision; ?>&totalfactura=<? echo $totalfactura; ?>&tipodte=<? echo $tipodte; ?>&registro=<? echo $codigo_factura; ?>&idtabla=<? echo $idtabla; ?>", "miwin", "scrollbars=yes" );
	</script><?		 
	
?>