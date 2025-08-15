<?php

	include( "../conectar.php" ); 
	include ("../funciones/enviar_mail.php"); 	
	
	$idtabla=$_GET["idtabla"];
	$id_recepcion=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];	

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from sii_recepcion where id=$id_recepcion ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$id = $lafila["id"];
	$email = $lafila["mail"];
	$cliente = $lafila["cliente"];
	$nombre_archivo = $lafila["nombre_archivo"];
	$dir_file="C:/xampplite/htdocs/fm/xml_dte/recepcion/";
	$nombre_doc_firmado  = 'Recepcion_firmado_'.$nombre_archivo;	
	$archivo = $dir_file.$nombre_doc_firmado;
	
	if ( file_exists( $archivo ) ) {

		//$email='sii@facturemas.com';
			
		$texto_mail = "<BR>";
		$texto_mail.= "AT. Señor(es) ".strtoupper($cliente).',';
		$texto_mail.= "<BR><BR>Adjunto enviamos respuesta a recepción DTE para su gestión...";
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
				
	    $resultado=envia_mail( 'www.facturemas.com', 'oscar.pizarro@facturemas.com',  'mp525232', 'sii@facturemas.com', 'sii@facturemas.com',    $email, 'Respuesta ID'.$id.' a recepción DTE',  $texto_mail, $archivo, $copia_correo );
	             //envia_mail(                $host,                      $usermail,   $userpass,               $desde,         $nombredesde,  $destino,                                 $tema,       $texto, $adjunto, $copia        );
	
		if ( $resultado==true ) {
			$query =" UPDATE sii_recepcion SET envio_correo=1 ";
			$query.=" WHERE id=$id_recepcion ";
			$rs_query=mysql_query($query);
			?><script>
				alert( "Envio realizado correctamente..." );
				window.close();
			</script><?		
		}
	}
	
?>

<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			function inicio( estado_factura ) {
				if ( estado_factura==0 ) {
					alert( "La factura no esta procesada para el envio..." );
					window.close();
				}
				if ( estado_factura==1 ) {
					alert( "La factura ya fue enviada y aceptada a SII anteriormente ..." );
					window.close();
				}
				if ( estado_factura==2 ) {
					alert( "Esta factura ya fue enviada a SII anteriormente...\n\nConsulte su estado..." );
					window.close();
				}
				if ( estado_factura==3 || estado_factura==4 ) {
					var r = confirm( "La factura fue rechazada o tiene reparos...\n\nQuiere enviarla nuevamente?..." );
					if (r == true) { 
						location.href='envia_dte.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
					} else {
						window.close();
					}
				}
				if ( estado_factura==5 ) {
					location.href='envia_dte.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
				}
				if ( estado_factura==-1 ) {
					window.close();
				}
			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $estado ?>)" ></body>
</html>



