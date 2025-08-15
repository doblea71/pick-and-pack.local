<?php

	include( "../conectar.php" ); 
	include( "genera_envio56.php" );
	include ("../funciones/enviar_mail.php"); 	
	//include ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];	
		
	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from ndebito where coddoc=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numdocimpreso"];
	$tipodte = $lafila["tipodte"];
	$totalfactura = 0;
	$estado = $lafila["estado"];

	if ( $respuesta==1 ) {
	
		$nombre_doc_envio  = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_firmado.xml';
		$archivo_envio = 'C:\xampplite\htdocs\fm\xml_dte\ndebito\\'.$nombre_doc_envio;
	
		$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_empacado.xml';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\ndebito\\'.$nombre_doc_empacado;
		
		//=======================================================
		//       SE FIRMA SETENVIO CON CERTIFICADO DIGITAL
		//=======================================================
		genera_setenvio( $numero_factura ); 
					
		//=======================================================
		//                    SE ENVIA DTE
		//=======================================================
		$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_empacado.xml';
		$archivo = 'C:\xampplite\htdocs\fm\xml_dte\ndebito\\'.$nombre_doc_empacado;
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
			$texto_mail.= "<BR><BR>Adjunto enviamos nota de credito número $numero_factura para su gestión...";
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
					
			//envia_mail( 'www.facturemas.com', 'oscar.pizarro@facturemas.com',  'mp525232', 'oscar.pizarro@facturemas.com',   'Factura '.$or_telleva,   $email, 'Factura '.$or_telleva, $texto_mail, $archivo, $copia_correo );
			//envia_mail(                $host,                      $usermail,  $userpass,                         $desde,             $nombredesde, $destino,                  $tema,      $texto, $adjunto, $copia        );
		}
					
		//=================================================================
		//       SE ENVIA DTE A SII EN EL OTRO APACHE PUERTO 8080
		//=================================================================
		$servidor_envios=param( 'servidor_envios', 'valor' );
		?><script>
			miPopup = window.open( "http://<? echo $servidor_envios; ?>:8080/fm/servicio_web/cliente_sii.php?rutSender=<? echo $rutSender; ?>&dvSender=<? echo $dvSender; ?>&rutCompany=<? echo $rutCompany; ?>&dvCompany=<? echo $dvCompany; ?>&file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $numero_factura; ?>&FechaEmision=<? echo $FechaEmision; ?>&totalfactura=<? echo $totalfactura; ?>&tipodte=<? echo $tipodte; ?>&registro=<? echo $codigo_factura; ?>&idtabla=<? echo $idtabla; ?>", "miwin", "scrollbars=yes" );
        	//miPopup = window.open( "http://localhost:8080/fm/servicio_web/cliente_sii.php?rutSender=<? echo $rutSender; ?>&dvSender=<? echo $dvSender; ?>&rutCompany=<? echo $rutCompany; ?>&dvCompany=<? echo $dvCompany; ?>&file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $numero_factura; ?>&FechaEmision=<? echo $FechaEmision; ?>&totalfactura=<? echo $totalfactura; ?>&tipodte=<? echo $tipodte; ?>&registro=<? echo $codigo_factura; ?>&idtabla=<? echo $idtabla; ?>", "miwin", "scrollbars=yes" );
		</script><?		 
					
	}
	
?>


<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			function inicio( estado_factura ) {
				if ( estado_factura==0 ) {
					alert( "La nota de debito no esta procesada para el envio..." );
					window.close();
				}
				if ( estado_factura==1 ) {
					alert( "La nota de debito ya fue enviada y aceptada a SII anteriormente ..." );
					window.close();
				}
				if ( estado_factura==2 ) {
					alert( "Esta nota de debito ya fue enviada a SII anteriormente...\n\nConsulte su estado..." );
					window.close();
				}
				if ( estado_factura==3 || estado_factura==4 ) {
					var r = confirm( "La nota de debito fue rechazada o tiene reparos...\n\nQuiere enviarla nuevamente?..." );
					if (r == true) { 
						location.href='envia_dte56.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
					} else {
						window.close();
					}
				}
				if ( estado_factura==5 ) {
					location.href='envia_dte56.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
				}
				if ( estado_factura==-1 ) {
					window.close();
				}
			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $estado ?>)" ></body>
</html>

