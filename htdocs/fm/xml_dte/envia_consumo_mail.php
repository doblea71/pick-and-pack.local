<?php
	header('Content-type: text/html; charset=utf-8');

	include( "../conectar.php" ); 
	include ("../funciones/trae_parametros.php");		
	include ("../funciones/enviar_mail.php"); 	
	
	$mail=$_GET["mail"];
	$codigo_factura=$_GET["registro"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from sii_envio_folios where id=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$nombre_doc = $lafila["archivo"];
	
	$dir_file = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'; 	
	$nombre_doc_empacado = $nombre_doc.'.xml';
	
	if ( file_exists( $dir_file.$nombre_doc_empacado ) ) {
		
		$desa=param( 'AMBIENTE', 'valor' );
		if ( $desa==1 ) {								
			$mail_intercambio=$mail;
			$copia_correo = "";
		}			
		$mail_intercambio=$mail;
		if ( $mail_intercambio<>'' ) {	
		
		
			$copia_correo=param( 'copia_correo', 'valor' );						
			$host_correo=param( 'host_correo', 'valor' );						
			$user_correo=param( 'user_correo', 'valor' );						
			$pass_correo=param( 'pass_correo', 'valor' );						
			$correo_desde_correo=param( 'correo_desde_correo', 'valor' );		
			
			$nombre_empresa=param( 'RAZONSOCIAL', 'valor' );					
			$telefono_empresa=param( 'TELEFONOS', 'valor' );
			$nombre_desde_correo=$nombre_empresa;
						
			$texto_mail = "<BR>";
			$texto_mail.= "AT. Señor(es) ".strtoupper($nombre).',';
			$texto_mail.= "<BR><BR>Adjunto enviamos consumo de folios para consolidar ...";
			$texto_mail.= '<BR><BR>';
			$texto_mail.= 'Saludos cordiales,';
			$texto_mail.= '<BR>';
			$texto_mail.= '<BR>';
			$texto_mail.= $nombre_empresa;
			$texto_mail.= '<BR>Fono '.$telefono_empresa;
			$texto_mail.= '<BR><BR><BR><BR><BR>';
						
			$salida=false;
			if ( file_exists( $dir_file.$nombre_doc_empacado ) ) {
				$salida=envia_mail( $host_correo, $user_correo, $pass_correo, $correo_desde_correo, $nombre_desde_correo, $mail_intercambio, 'Consumo de folios '.$numero_factura, $texto_mail, $dir_file.$nombre_doc_empacado, $copia_correo );
				//envia_mail(              $host,    $usermail,    $userpass,               $desde,         $nombredesde,          $destino,                          $asunto,      $texto,             $adjunto, $copia        );
			} else {
				?><script>
					alert( "No se encuentra archivo XML para el envío ... <? echo $nombre_doc_empacado; ?> ...");
					window.close();
				</script> <?	
			}
							
			if ( $salida==true ) {
			
				$consulta_fac = "Update sii_envio_folios SET trackid = '$mail_intercambio' where id=$codigo_factura ";
				$resultado_fac = mysql_query($consulta_fac);
			
				?><script>
					alert( "Correo enviado correctamente ..." );
					window.close();
				</script> <?	
			} else {
				?><script>
					alert( "<? echo $salida; ?>" );
					window.close();
				</script> <?	
			}	
		} else {
			?><script>
				alert( "Ingrese un mail para el envio...");
				window.close();
			</script> <?	
		}	
	} else {
		?><script>
			alert( "No se encuentra archivo <? echo $nombre_doc_empacado; ?> ...");
			window.close();
		</script> <?	
	}	
	
?>
<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		</script>		
	</head>
	<body></body>
</html>




