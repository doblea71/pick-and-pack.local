<?php

	include( "../conectar.php" ); 
	include ("../funciones/trae_parametros.php");		
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];	

	$consumo_folios_sucursal=param( 'consumo_folios_sucursal', 'estado' );	
	if ( isset($consumo_folios_sucursal)==false ) {
		$consumo_folios_sucursal=0;	
	}
	
	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = " Select * from sii_envio_folios where id=$registro ";
	$resultado_fac = mysql_query($consulta_fac);
	if ( mysql_num_rows($resultado_fac) > 0 ) {
		$nombre_doc_empacado = mysql_result($resultado_fac,0,"archivo").'.xml';
		$estado = mysql_result($resultado_fac,0,"estado");
		$tipodte = mysql_result($resultado_fac,0,"tipodte");
		if ( $tipodte==61 ) { $tipodte=610; }
		if ( $tipodte==39 ) { $tipodte=339; }
		
		
		$trackid = mysql_result($resultado_fac,0,"trackid");
		if ( $trackid == 'FOLIOS DE LOCAL' ) {
			?><script>
				alert ( "No puede enviar estos consumos de folios..." );
				window.close();
				exit;
			</script><?					
		}		
	}

	if ( $respuesta==1 and $consumo_folios_sucursal==0 ) {
		//=================================================================
		//       SE ENVIA DTE A SII EN EL OTRO APACHE PUERTO 8080
		//=================================================================
		$servidor_envios=param( 'servidor_envios', 'valor' );
		?><script>
			miPopup = window.open( "http://<? echo $servidor_envios; ?>:8080/fm/servicio_web/cliente_sii.php?rutSender=<? echo $rutSender; ?>&dvSender=<? echo $dvSender; ?>&rutCompany=<? echo $rutCompany; ?>&dvCompany=<? echo $dvCompany; ?>&file_url=<? echo $nombre_doc_empacado; ?>&tipodte=<? echo $tipodte; ?>&numero_factura=<? echo $numero_factura; ?>&FechaEmision=<? echo $FechaEmision; ?>&totalfactura=<? echo $totalfactura; ?>&registro=<? echo $registro; ?>&idtabla=<? echo $idtabla; ?>", "miwin", "scrollbars=yes" );
		</script><?		 
	}
	
	if ( $respuesta==2 and $consumo_folios_sucursal==0 ) {
		//=======================================================
		//                SE ENVIA CONSUMO DE FOLIOS x MAIL
		//=======================================================
		?><script>
			alert( "Consumo de folios ya fue enviado anteriormente..." );
			window.close();
		</script><?				
	}
	
	if ( $respuesta==1 and $consumo_folios_sucursal==1 ) {
		//=======================================================
		//                SE ENVIA CONSUMO DE FOLIOS x MAIL
		//=======================================================
		?><script>
			miPopup = window.open( "envia_copia_folios.php?idtabla=<? echo $idtabla; ?>&registro=<? echo $registro; ?>&id_usuario=<? echo $id_usuario; ?>", "miwin", "scrollbars=yes" );
		</script><?				
	}

	
?>

<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			function inicio( estado_factura ) {
				if ( estado_factura==0 ) {
					location.href='envia_consumo_folios.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $registro;?>&id_usuario=<? echo $id_usuario;?>';
				}
				if ( estado_factura==2 ) {
					location.href='envia_consumo_folios.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $registro;?>&id_usuario=<? echo $id_usuario;?>';
				}
				if ( estado_factura==-1 ) {
					window.close();
				}
			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $estado ?>)" ></body>
</html>



