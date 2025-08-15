<?php
	header('Content-Type: text/html; charset=ISO-8859-1');

	include( "../conectar.php" ); 
	include( "genera_folio.php" ); 
	include( "genera_dte61.php" );
	require_once( "../funciones/trae_parametros.php" );	
	
	$idtabla=$_GET["idtabla"];
	$codigo_guia=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];

	//=======================================================
	//            RECUPERA FECHA DE EMISION
	//=======================================================
	$consulta_fac = "Select * from ncred where coddoc=$codigo_guia ";
	$resultado_fac = mysql_query($consulta_fac);
	$lafila=mysql_fetch_array($resultado_fac);		
	$FechaEmision = $lafila["fecha"];
	$numero_ncredito = $lafila["numdocimpreso"];
	$tipodte = $lafila["tipodte"];
	$estado = $lafila["estado"];
	
	//=======================================================
	//    SI ES AMBIENTE DE DESARROLLO estado=5 
	//    PERMITE GENERAR NUEVAMENTE EL DTE SIN IMPORTAR
	//    QUE SE HAYA ENVIADO A SII
	//=======================================================
	$desa=param( 'AMBIENTE', 'valor' );
	//if ( $desa==1 ) { $estado=5; }

	if ( $respuesta==1 ) {
	
		//=======================================================
		//                   GENERA FOLIO
		//=======================================================
		if ( $numero_ncredito==0 ) {
			$numero_ncredito = tomar_folio( $codigo_guia, $tipodte );
		}
		if ( $numero_ncredito>0 ) {
		
			//=======================================================
			//                GENERA DTE TIMBRADO
			//=======================================================
			genera_dte_timbrado( $numero_ncredito );
			
			$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_ncredito.'_'.$FechaEmision.'.pdf';
			$archivo = 'C:\xampplite\htdocs\fm\xml_dte\ncredito\\'.$nombre_doc_pdf;
			if ( file_exists( $archivo ) ) { unlink( $archivo ); }
			
		} else {
		
			echo "Se terminaron los folios ...";
			
		}
		$estado = -1;
	}	
	
	if ( $respuesta==2 ) {
		
		if ( $numero_ncredito>0 ) {
	
			//=======================================================
			//                GENERA DTE TIMBRADO
			//=======================================================
			genera_dte_timbrado( $numero_ncredito );
			
			$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_ncredito.'_'.$FechaEmision.'.pdf';
			$archivo = 'C:\xampplite\htdocs\fm\xml_dte\ncredito\\'.$nombre_doc_pdf;
			if ( file_exists( $archivo ) ) { unlink( $archivo ); }
			
		}
		$estado = -1;
		
	}
	
?>

<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			function inicio( estado_factura ) {

				if ( estado_factura==0 ) {
					location.href='genera_dte_sii61.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_guia;?>&id_usuario=<? echo $id_usuario;?>';
				}
				if ( estado_factura==1 ) {
					alert( "Esta nota de credito ya fue aceptada anteriormente por SII..." );
					window.close();
				}
				if ( estado_factura==2 ) {
					alert( "Esta nota de credito fue enviada a SII...\n\nFavor consulte el estado de la nota de credito..." );
					window.close();
				}
				if ( estado_factura==3 || estado_factura==4 ) {
					var r = confirm( "La nota de credito fue rechazada o tiene reparos...\n\nQuiere generarla nuevamente?..." );
					if (r == true) { 
						location.href='genera_dte_sii61.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_guia;?>&id_usuario=<? echo $id_usuario;?>';
					} else {
						window.close();
					}
				}
				if ( estado_factura==5 ) {
					var r = confirm( "La nota de credito fue generada anteriormente...\n\nQuiere generarla nuevamente?..." );
					if (r == true) { 
						location.href='genera_dte_sii61.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_guia;?>&id_usuario=<? echo $id_usuario;?>';
					} else {
						window.close();
					}
				}
				if ( estado_factura==-1 ) {
					window.close();
				}

			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $estado ?>)" ></body>
</html>


