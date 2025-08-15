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
	$consulta_fac = "Select * from facturas where codfactura=$codigo_factura ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_factura = $lafila["numfacturaimpresa"];
	$numero_boleta = $lafila["boleta"];
	$tipodte = $lafila["tipodte"];
	$trackid = $lafila["trackid"];
	$totalfactura = $lafila["totalfactura"];
	$estado_def = $lafila["estado"];
	$codcliente = $lafila["codcliente"];

	if ( $tipodte==33 OR $tipodte==34 ) { 
		$dir_file = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'; 
		$nombre_doc = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision;
	}
	if ( $tipodte==39 ) { 
		$dir_file = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'; 
		$nombre_doc = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision;
	}	

	$nombre_doc_empacado = $nombre_doc.'_empacado.xml';
	$nombre_doc_empacado_c = $nombre_doc.'_empacado_c.xml';
	$nombre_doc_pdf = $nombre_doc.'.pdf';
	
	if ( file_exists( $dir_file.$nombre_doc_empacado ) ) {
			
		//======================================================
		//    SE BUSCA NOMBRE Y MAIL DEL CLIENTE
		//======================================================
		$email_cliente='';
		$busca_cli = " SELECT * FROM clientes WHERE codcliente=$codcliente ";
		$rs_busca_cli=mysql_query($busca_cli);	
		if ( mysql_num_rows($rs_busca_cli) > 0 ) {	
			$email_cliente=mysql_result($rs_busca_cli,0,"email");		
		}
		$mail_intercambio='';
		$busqueda_param = " SELECT * FROM sii_empresas WHERE rut='$rut_cliente' ";
		$rs_comprobar=mysql_query($busqueda_param);	
		if ( mysql_num_rows($rs_comprobar) > 0 ) {						
			$mail_intercambio=mysql_result($rs_comprobar,0,"MAIL_INTERCAMBIO");			
		}	
		
		if ( $mail_intercambio<>'' ) {
			if ( $email_cliente<>'' ) {
				if ( $mail<>'' ) {
					$copia_correo = $mail.';'.$email_cliente;
				} else {
					$copia_correo = $email_cliente;
				}
			} else {
				if ( $mail<>'' ) {
					$copia_correo = $mail;
				} else {
					$copia_correo = "";
				}
			}
		} else {
			if ( $email_cliente<>'' ) {
				$mail_intercambio=$email_cliente;
				if ( $mail<>'' ) {
					$copia_correo = $mail;
				} else {
					$copia_correo = "";
				}
			} else {
				if ( $mail<>'' ) {
					$mail_intercambio=$mail;
					$copia_correo = "";
				}
			}
		}
		
		$desa=param( 'AMBIENTE', 'valor' );
		if ( $desa==1 ) {								
			$mail_intercambio=$mail;
			$copia_correo = "";
		}			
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
			if ( $tipodte==33 OR $tipodte==34 ) { 
				$texto_mail.= "<BR><BR>Adjunto enviamos factura electrónica número $numero_factura para su gestión.";
			}
			if ( $tipodte==39 ) { 
				$texto_mail.= "<BR><BR>Adjunto enviamos boleta electrónica número $numero_boleta para su gestión.";
			}
			$texto_mail.= '<BR><BR>';
			$texto_mail.= 'Saludos cordiales,';
			$texto_mail.= '<BR>';
			$texto_mail.= '<BR>';
			$texto_mail.= $nombre_empresa;
			$texto_mail.= '<BR>Fono '.$telefono_empresa;
			$texto_mail.= '<BR><BR><BR><BR><BR>';
						
			$salida=false;
			if ( file_exists( $dir_file.$nombre_doc_empacado ) ) {
				if ( file_exists( $dir_file.$nombre_doc_pdf ) ) {
					if ( file_exists( $dir_file.$nombre_doc_empacado_c ) ) {
						if ( $tipodte==33 OR $tipodte==34 ) { 
							$salida=envia_mail( $host_correo, $user_correo, $pass_correo, $correo_desde_correo, $nombre_desde_correo, $mail_intercambio, 'Factura electrónica '.$numero_factura, $texto_mail, $dir_file.$nombre_doc_empacado.';'.$dir_file.$nombre_doc_pdf.';'.$dir_file.$nombre_doc_empacado_c, $copia_correo );
						}
						if ( $tipodte==39 ) { 
							$salida=envia_mail( $host_correo, $user_correo, $pass_correo, $correo_desde_correo, $nombre_desde_correo, $mail_intercambio, 'Boleta electrónica '.$numero_boleta, $texto_mail, $dir_file.$nombre_doc_empacado.';'.$dir_file.$nombre_doc_pdf.';'.$dir_file.$nombre_doc_empacado_c, $copia_correo );
						}
						//envia_mail(              $host,    $usermail,    $userpass,               $desde,         $nombredesde,          $destino,                          $asunto,      $texto,             $adjunto, $copia        );
					} else {
						?><script>
							alert( "No se encuentra archivo XML para cliente <? echo $nombre_doc_empacado_c; ?> ...");
							window.close();
						</script> <?	
					}
				} else {
					?><script>
						alert( "Favor genere archivo PDF <? echo $nombre_doc_pdf; ?> ...");
						window.close();
					</script> <?	
				}
			} else {
				?><script>
					alert( "No se encuentra archivo XML para SII <? echo $nombre_doc_empacado; ?> ...");
					window.close();
				</script> <?	
			}
							
			if ( $salida==true ) {
				?><script>
					alert("Correo enviado correctamente ...");
					window.close();
				</script> <?	
			} else {
				?><script>
					alert( "<? echo $salida; ?>");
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




