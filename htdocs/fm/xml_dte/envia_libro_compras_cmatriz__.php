<?php
	header('Content-Type: text/html; charset=ISO-8859-1');

	include( "../conectar.php" ); 
	include ("../funciones/trae_parametros.php");		
	include ("../funciones/enviar_mail.php"); 	
	
	$mail=$_GET["mail"];
	$codigo_libro=$_GET["registro"];

	$numerodelocal=param( 'numerodelocal', 'valor' );	
		
	if ( $numerodelocal>1 ) {
		
		//=======================================================
		//      RECUPERA REGISTROS DE COMPRAS DEL LIBRO DIARIO
		//=======================================================
		$consulta_fac = "Select * from librodiario where id_libro=$codigo_libro and tipo='C'";
		$resultado_fac = mysql_query($consulta_fac);

		$contador=0; $linea=''; 
		$linea = " (id, fecha, fecha_libro, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, CodIVANoRec, MntIVANoRec, CodImp, TasaImp, MntImp, TotOpIVAUsoComun, TotIVAUsoComun, FctProp, TotCredIVAUsoComun, total, ivafueraplazo, local, numdoc, tipo, enviada, rutdoc, rznsoc, codfactmp, id_libro) VALUES ";
		$numreg=mysql_num_rows($resultado_fac);
		while ( $contador < $numreg ) {		

			$id = mysql_result( $resultado_fac, $contador, "id" );
			$fecha = mysql_result( $resultado_fac, $contador, "fecha" );
			$fecha_libro = mysql_result( $resultado_fac, $contador, "fecha_libro" );
			$tipodocumento = mysql_result( $resultado_fac, $contador, "tipodocumento" );
			$coddocumento = mysql_result( $resultado_fac, $contador, "coddocumento" );
			$codformapago = mysql_result( $resultado_fac, $contador, "codformapago" );
			$totalexento = mysql_result( $resultado_fac, $contador, "totalexento" );
			$totalneto = mysql_result( $resultado_fac, $contador, "totalneto" );
			$totaliva = mysql_result( $resultado_fac, $contador, "totaliva" );
			$CodIVANoRec = mysql_result( $resultado_fac, $contador, "CodIVANoRec" );
			$MntIVANoRec = mysql_result( $resultado_fac, $contador, "MntIVANoRec" );
			$CodImp = mysql_result( $resultado_fac, $contador, "CodImp" );
			$TasaImp = mysql_result( $resultado_fac, $contador, "TasaImp" );
			$MntImp = mysql_result( $resultado_fac, $contador, "MntImp" );
			$TotOpIVAUsoComun = mysql_result( $resultado_fac, $contador, "TotOpIVAUsoComun" );
			$TotIVAUsoComun = mysql_result( $resultado_fac, $contador, "TotIVAUsoComun" );
			$FctProp = mysql_result( $resultado_fac, $contador, "FctProp" );
			$TotCredIVAUsoComun = mysql_result( $resultado_fac, $contador, "TotCredIVAUsoComun" );
			$total = mysql_result( $resultado_fac, $contador, "total" );
			$ivafueraplazo = mysql_result( $resultado_fac, $contador, "ivafueraplazo" );
			$local = mysql_result( $resultado_fac, $contador, "local" );
			$numdoc = mysql_result( $resultado_fac, $contador, "numdoc" );
			$tipo = mysql_result( $resultado_fac, $contador, "tipo" );
			$enviada = mysql_result( $resultado_fac, $contador, "enviada" );
			$rutdoc = mysql_result( $resultado_fac, $contador, "rutdoc" );
			$rznsoc = mysql_result( $resultado_fac, $contador, "rznsoc" );
			$codfactmp = mysql_result( $resultado_fac, $contador, "codfactmp" );
			$id_libro = mysql_result( $resultado_fac, $contador, "id_libro" );
			$id_libro = 0;
				
			$local = $numerodelocal;
			$linea.= "( '', " . "'$fecha'" . "," . "'$fecha_libro'" . "," . "'$tipodocumento'" . "," . "'$coddocumento'" . "," . $codformapago . "," . $totalexento . "," . $totalneto . "," . $totaliva . "," . $CodIVANoRec . "," . $MntIVANoRec . "," . $CodImp . "," . $TasaImp . "," . $MntImp . "," . $TotOpIVAUsoComun . "," . $TotIVAUsoComun . "," . $FctProp . "," . $TotCredIVAUsoComun . "," . $total . "," . $ivafueraplazo . "," . $local . "," . $numdoc . "," . "'$tipo'" . "," . $enviada . "," . "'$rutdoc'" . "," . "'$rznsoc'" . "," . $codfactmp . "," . $id_libro ;

			$contador=$contador+1;
			if ( $contador<$numreg ) {
				$linea.=  "), " ;
			} else {
				$linea.=  ")## " ;
			} 
			
		}

		//=======================================================
		//             RECUPERA REGISTRO DEL ENVIO 
		//=======================================================		
		$consulta_fac = "Select * from sii_envio_compras where id=$codigo_libro ";
		$resultado_fac = mysql_query($consulta_fac);
		$numreg=mysql_num_rows($resultado_fac);
		if ( 0 < $numreg ) {		
			
			$id = mysql_result( $resultado_fac, 0, "id" );
			$fecha_envio = mysql_result( $resultado_fac, 0, "fecha_envio" );
			$fecha_envio = date("Y-m-d");
			$periodo = mysql_result( $resultado_fac, 0, "periodo" );
			$nombre = mysql_result( $resultado_fac, 0, "nombre" );
			$estado = mysql_result( $resultado_fac, 0, "estado" );
			$trackid = mysql_result( $resultado_fac, 0, "trackid" );
			$tipoenvio = mysql_result( $resultado_fac, 0, "tipoenvio" );
			$tipolibro = mysql_result( $resultado_fac, 0, "tipolibro" );
				
			$linea.= " ";
			$linea.= "INSERT INTO sii_envio_compras ( id, fecha_envio, periodo, nombre, estado, trackid, tipoenvio, tipolibro, local_libro ) VALUES  ";
			$linea.= "( '', " . "'$fecha_envio'" . "," . "'$periodo'" . "," . "'$nombre'" . "," . "'$estado'" . "," . "'$trackid'" . "," . "'LIBRO'" . "," . "'DE SUCURSAL'" . "," . "'$local'" . ")## ";
			$linea.= " ";
		
		}
			
		$nombre_empresa=param( 'RAZONSOCIAL', 'valor' );
		
		$nombre_doc=$nombre_empresa.'_local_'.$numerodelocal."_".$nombre.".sql";
		$completo = 'C:\xampplite\htdocs\fm\xml_dte\libros\\'.$nombre_doc;
		file_put_contents( $completo, $linea );
			
		if ( $mail<>'' ) {	
						
			$copia_correo=param( 'copia_correo', 'valor' );
			$host_correo=param( 'host_correo', 'valor' );
			$user_correo=param( 'user_correo', 'valor' );
			$pass_correo=param( 'pass_correo', 'valor' );
			$correo_desde_correo=param( 'correo_desde_correo', 'valor' );
			$nombre_desde_correo=param( 'nombre_desde_correo', 'valor' );
							
			
			$telefono_empresa=param( 'TELEFONOS', 'valor' );
							
			$texto_mail = "<BR>";
			$texto_mail.= "<BR><BR>Adjunto enviamos libro $nombre_doc para su gestión";
			$texto_mail.= '<BR><BR>';
			$texto_mail.= 'Saludos cordiales,';
			$texto_mail.= '<BR>';
			$texto_mail.= '<BR>';
			$texto_mail.= $nombre_empresa;
			$texto_mail.= '<BR>Fono '.$telefono_empresa;
			$texto_mail.= '<BR><BR><BR><BR><BR>';
										
			$copia_correo='oscar.pizarro@facturemas.com';
							
			$salida=false;
				
			$dir_file = 'C:\xampplite\htdocs\fm\xml_dte\libros\\'; 
										
			$salida=envia_mail( $host_correo, $user_correo, $pass_correo, $correo_desde_correo, $nombre_desde_correo, $mail, $nombre_doc, $texto_mail, $dir_file.$nombre_doc, $copia_correo );
			//$salida=envia_mail( 'www.facturemas.com', 'sii@facturemas.com',  'mp525232', 'sii@facturemas.com', 'www.facturemas.com', $mail_intercambio, 'Envio factura '.$numero_factura, $texto_mail, $dir_file.$nombre_doc_empacado, $copia_correo );
			//envia_mail(              $host,    $usermail,    $userpass,               $desde,         $nombredesde,          $destino,                          $asunto,      $texto,             $adjunto, $copia        );
			
			if ($salida===true) {
				echo "Libro enviado correctamente...";
			} else {
				echo "Libro no se envio ...";
			}
			
		} 		
		
	}  else {
		echo "Pueden enviar el Libro solo los locales, no la casa matriz ...";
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




