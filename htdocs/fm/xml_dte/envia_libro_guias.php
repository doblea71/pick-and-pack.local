<?php

	include( "../conectar.php" ); 
	include( "genera_envio.php" );
	include ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];	

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from sii_envio_libro_guias where id=$registro ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$nombre_libro = $lafila["nombre"];
	$estado = $lafila["estado"];
	$periodo = $lafila["periodo"];

	if ( $respuesta==1 ) {
		
		$tipodte=98;
		$FechaEmision=$periodo;
		
		//=================================================================
		//       SE ENVIA DTE A SII EN EL OTRO APACHE PUERTO 8080
		//=================================================================
		$nombre_doc_empacado = $nombre_libro.'_firmado.xml';
		$servidor_envios=param( 'servidor_envios', 'valor' );
		?><script>
			miPopup = window.open( "http://<? echo $servidor_envios; ?>:8080/fm/servicio_web/cliente_sii.php?rutSender=<? echo $rutSender; ?>&dvSender=<? echo $dvSender; ?>&rutCompany=<? echo $rutCompany; ?>&dvCompany=<? echo $dvCompany; ?>&file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $numero_factura; ?>&FechaEmision=<? echo $FechaEmision; ?>&totalfactura=<? echo $totalfactura; ?>&registro=<? echo $registro; ?>&idtabla=<? echo $idtabla; ?>", "miwin", "scrollbars=yes" );
		</script><?		 
		
	}
	
?>

<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			function inicio( estado_libro ) {
				if ( estado_libro==10 ) {
					alert( "La factura no esta procesada para el envio..." );
					window.close();
				}
				if ( estado_libro==1 ) {
					alert( "El libro de ventas ya fue enviado y aceptado a SII anteriormente ..." );
					window.close();
				}
				if ( estado_libro==12 ) {
					alert( "Esta factura ya fue enviada a SII anteriormente...\n\nConsulte su estado..." );
					window.close();
				}
				if ( estado_libro==3 ) {
					var r = confirm( "El libro de guias fue rechazado ...\n\nQuiere enviarlo nuevamente?..." );
					if (r == true) { 
						location.href='envia_libro_guias.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $registro;?>&id_usuario=<? echo $id_usuario;?>';
					} else {
						window.close();
					}
				}
				if ( estado_libro==0 ) {
					location.href='envia_libro_guias.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $registro;?>&id_usuario=<? echo $id_usuario;?>';
				}
				if ( estado_libro==-11 ) {
					window.close();
				}
			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $estado ?>)" ></body>
</html>



