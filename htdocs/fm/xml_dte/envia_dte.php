<?php

	include( "../conectar.php" ); 
	include( "genera_envio.php" );
	include ("../funciones/enviar_mail.php"); 	
	include ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];	

	//=======================================================
	//             RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numfacturaimpresa"];
	$numero_boleta = $lafila["boleta"];
	$tipodte = $lafila["tipodte"];
	$totalfactura = $lafila["totalfactura"];
	$estado = $lafila["estado"];
	$trackid = $lafila["trackid"];

	//=======================================================
	//           SE CONTROLA NO REPETIR EL ENVIO
	//=======================================================
	if ( $trackid=='99' ) {

/*		$estado=-1;
	} else {
		if ( $trackid=='' OR $trackid=='98' ) {
			$update_fac = "Update facturas set trackid='99' where codfactura=$codigo_factura ";
			$resultado_upfac = mysql_query($update_fac);
		}	
*/		
	}	
	if ( $respuesta==-1 ) {
		$update_fac = "Update facturas set trackid='' where codfactura=$codigo_factura ";
		$resultado_upfac = mysql_query($update_fac);
		$estado=-1;
	}
	if ( $respuesta==1 AND ( $tipodte==33 OR $tipodte==34 ) ) {
	
		//=======================================================
		//       SE FIRMA SETENVIO CON CERTIFICADO DIGITAL
		//=======================================================
		genera_setenvio( $numero_factura, $tipodte ); 
					
		//=======================================================
		//                SE ENVIA DTE x MAIL
		//=======================================================
		$dir_doc=$_SERVER['DOCUMENT_ROOT'];	
		$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'_empacado.xml';
		// $archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_empacado;
		$archivo = $dir_doc.'/fm/xml_dte/dte/'.$nombre_doc_empacado;
	
		//=================================================================
		//       SE ENVIA DTE A SII EN EL OTRO APACHE PUERTO 8080
		//=================================================================
		$servidor_envios=param( 'servidor_envios', 'valor' );
		$update_fac = "Update facturas set trackid='98' where codfactura=$codigo_factura ";
		$resultado_upfac = mysql_query($update_fac);
		?><script>
			miPopup = window.open( "http://<? echo $servidor_envios; ?>:8080/fm/servicio_web/cliente_sii.php?rutSender=<? echo $rutSender; ?>&dvSender=<? echo $dvSender; ?>&rutCompany=<? echo $rutCompany; ?>&dvCompany=<? echo $dvCompany; ?>&file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $numero_factura; ?>&FechaEmision=<? echo $FechaEmision; ?>&totalfactura=<? echo $totalfactura; ?>&tipodte=<? echo $tipodte; ?>&registro=<? echo $codigo_factura; ?>&idtabla=<? echo $idtabla; ?>", "miwin", "scrollbars=yes" );
		</script><?	
		
	}
	if ( $respuesta==1 AND $tipodte==39 ) {
	
		//=======================================================
		//       SE FIRMA SETENVIO CON CERTIFICADO DIGITAL
		//=======================================================
		//genera_setenvio_boleta( $numero_boleta, $tipodte ); 
					
		//=======================================================
		//                SE ENVIA DTE x MAIL
		//=======================================================
		$dir_doc=$_SERVER['DOCUMENT_ROOT'];	
		$nombre_doc_empacado = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'_empacado.xml';
		// $archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_empacado;
		$archivo = $dir_doc.'/fm/xml_dte/dte/'.$nombre_doc_empacado;
	
		//=================================================================
		//       SE ENVIA DTE A SII EN EL OTRO APACHE PUERTO 8080
		//=================================================================
		$servidor_envios=param( 'servidor_envios', 'valor' );
		$update_fac = "Update facturas set trackid='98' where codfactura=$codigo_factura ";
		$resultado_upfac = mysql_query($update_fac);
		?><script>
			miPopup = window.open( "http://<? echo $servidor_envios; ?>:8080/fm/servicio_web/cliente_sii.php?rutSender=<? echo $rutSender; ?>&dvSender=<? echo $dvSender; ?>&rutCompany=<? echo $rutCompany; ?>&dvCompany=<? echo $dvCompany; ?>&file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $numero_boleta; ?>&FechaEmision=<? echo $FechaEmision; ?>&totalfactura=<? echo $totalfactura; ?>&tipodte=<? echo $tipodte; ?>&registro=<? echo $codigo_factura; ?>&idtabla=<? echo $idtabla; ?>", "miwin", "scrollbars=yes" );
		</script><?	
		
	}
	if ( $respuesta==2 ) {
	
		if ( $tipodte==33 ) {
			//=======================================================
			//       SE FIRMA SETENVIO CON CERTIFICADO DIGITAL
			//=======================================================
			genera_setenvio( $numero_factura, $tipodte ); 
						
			//=======================================================
			//                SE ENVIA DTE x MAIL
			//=======================================================
			?><script>
				miPopup = window.open( "envia_copia_dte.php?idtabla=<? echo $idtabla; ?>&registro=<? echo $codigo_factura; ?>&id_usuario=<? echo $id_usuario; ?>", "miwin", "scrollbars=yes" );
			</script><?		 
		}
		
		if ( $tipodte==39 ) {

			//=======================================================
			//                SE ENVIA DTE x MAIL
			//=======================================================
			?><script>
				miPopup = window.open( "envia_copia_dte.php?idtabla=<? echo $idtabla; ?>&registro=<? echo $codigo_factura; ?>&id_usuario=<? echo $id_usuario; ?>", "miwin", "scrollbars=yes" );
			</script><?		 
		}
		
	}
	
?>

<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			//====================================
			//   ESTADOS FACTURAS
			//====================================
				// (1, 1, 'Aceptada'),
				// (2, 2, 'Enviada'),
				// (3, 3, 'Rechazada'),
				// (4, 4, 'Con reparos'),
				// (5, 0, 'No procesada'),
				// (6, 5, 'Procesada'),
				// (7, 7, 'Correo enviado'),
				// (8, 8, 'Anulada');
			//====================================
			//====================================
		
			function inicio( estado_factura, tipodte ) {
			
				if ( tipodte==33 || tipodte==34 ) {
					if ( estado_factura==-1 || estado_factura==2 || estado_factura==3 ) {
						window.close();
					}
					if ( estado_factura==5 ) {
						location.href='envia_dte.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
					}
					if ( estado_factura==0 ) {
						alert( "La factura no esta procesada para el envio..." );
						location.href='envia_dte.php?respuesta=-1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						//window.close();
					}
					if ( estado_factura==1 || estado_factura==4 || estado_factura==7 ) {
						location.href='envia_dte.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						//location.href='envia_copia_dte.php?idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
					}
				}
				if ( tipodte==39 ) {
					if ( estado_factura==-1 || estado_factura==2 || estado_factura==3 ) {
						window.close();
					}
					if ( estado_factura==0 ) {
						alert( "La boleta no esta procesada para el envio..." );
						location.href='envia_dte.php?respuesta=-1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						//window.close();
					}
					if ( estado_factura==5 ) {
						location.href='envia_dte.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						//	alert( "No se requiere enviar las boletas a SII ..." );
						//	window.close();
					}			
					if ( estado_factura==1 || estado_factura==4 || estado_factura==7 ) {
						location.href='envia_dte.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						//location.href='envia_copia_dte.php?idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
					}
				}			
			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $estado ?>, <?php echo $tipodte ?>)" ></body>
</html>



