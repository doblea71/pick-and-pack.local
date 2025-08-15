<?php
	header('Content-Type: text/html; charset=ISO-8859-1');

	include( "../conectar.php" ); 
	include( "genera_folio.php" ); 
	include( "genera_dte.php" );
	include( "genera_dte_boleta_electronica.php" );
	include( "genera_envio_boleta.php" );
	
	$idtabla=$_GET["idtabla"];
	$codigo_factura=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	$respuesta=$_GET["respuesta"];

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
	$estado = $lafila["estado"];
	
	$dir_doc=$_SERVER['DOCUMENT_ROOT'];
	
	if ( $tipodte==33 OR $tipodte==34 ) {
	
		if ( $respuesta==1 ) {
			//=======================================================
			//                   GENERA FOLIO
			//=======================================================
			if ( $numero_factura==0 ) {
				$numero_factura = tomar_folio( $codigo_factura, $tipodte );
			} 
			if ( $numero_factura>0 ) {
			
				//=======================================================
				//                GENERA DTE TIMBRADO
				//=======================================================
				genera_dte_timbrado( $numero_factura, $tipodte, $id_usuario );
				
				$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
				//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_pdf;
				$archivo = $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_pdf;
				
				if ( file_exists( $archivo ) ) { unlink( $archivo ); }
				
			} else {
				echo "Se terminaron los folios ...";
			}
			$estado = -1;
		}
		
		if ( $respuesta==2 ) {
			if ( $numero_factura>0 ) {
				//=======================================================
				//                GENERA DTE TIMBRADO
				//=======================================================
				genera_dte_timbrado( $numero_factura, $tipodte, $id_usuario );
				
				$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
				//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\dte\\'.$nombre_doc_pdf;
				$archivo = $dir_doc.'/fm/xml_dte/dte//'.$nombre_doc_pdf;
				if ( file_exists( $archivo ) ) { unlink( $archivo ); }
			}
			$estado = -1;
		}
	}
	
	if ( $tipodte==39 ) {
	
		if ( $respuesta==1 ) {
			//=======================================================
			//                   GENERA FOLIO
			//=======================================================
			if ( $numero_boleta==0 ) {
				$numero_boleta = tomar_folio( $codigo_factura, $tipodte );
			} 
			if ( $numero_boleta>0 ) {
			
				//=======================================================
				//                GENERA DTE TIMBRADO
				//=======================================================
				genera_dte_boleta_timbrado( $numero_boleta, $tipodte, $id_usuario );
				genera_setenvio_boleta( $numero_boleta, $tipodte ); 

				?><script>
				//	miPopup = window.open( "http://localhost:8080/fm/servicio_web/firma.php?numero_boleta=<? echo $numero_boleta; ?>&tipodte=<? echo $tipodte; ?>", "miwin", "scrollbars=yes" );
				</script><?					
				
				$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_boleta.'_'.$FechaEmision.'.pdf';
				//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
				$archivo = $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_pdf;
				if ( file_exists( $archivo ) ) { unlink( $archivo ); }
				
			} else {
				echo "Se terminaron los folios ...";
			}
			$estado = -1;
		}
		
		if ( $respuesta==2 ) {
			if ( $numero_boleta>0 ) {
				//=======================================================
				//                GENERA DTE TIMBRADO
				//=======================================================
				genera_dte_boleta_timbrado( $numero_boleta, $tipodte, $id_usuario );
				genera_setenvio_boleta( $numero_boleta, $tipodte ); 
				
				?><script>
				//	miPopup = window.open( "http://localhost:8080/fm/servicio_web/firma.php?numero_boleta=<? echo $numero_boleta; ?>&tipodte=<? echo $tipodte; ?>", "miwin", "scrollbars=yes" );
				</script><?					
				
				$nombre_doc_pdf = 'DTE_'.$tipodte.'_'.$numero_factura.'_'.$FechaEmision.'.pdf';
				//$archivo = 'C:\xampplite\htdocs\fm\xml_dte\boletas\\'.$nombre_doc_pdf;
				$archivo = $dir_doc.'/fm/xml_dte/boletas//'.$nombre_doc_pdf;
				if ( file_exists( $archivo ) ) { unlink( $archivo ); }
			}
			$estado = -1;
		}
	
	}
	
?>
<html>
	<head>
		<meta charset=utf-8">	
		<script language="javascript">
		
			function inicio( estado_factura, trackid, tipodoc ) {

				if ( tipodoc==33 || tipodoc==34 ) {
					if ( estado_factura==0 ) {
						location.href='genera_dte_sii.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
					}
					if ( estado_factura==1 ) {
						alert( "Esta factura ya fue aceptada anteriormente por SII..." );
						window.close();
					}
					if ( estado_factura==2 ) {
						if ( trackid==98 || trackid==99 || trackid=='' ) {
							location.href='genera_dte_sii.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						} else {
							alert( "Esta factura fue enviada a SII...\n\nFavor consulte el estado de la factura..." );
							window.close();
						} 
					} 
					if ( estado_factura==7 ) {
						alert( "Esta factura fue enviada a SII...\n\nFavor consulte el estado de la factura..." );
						window.close();
					} 
					if ( estado_factura==3 || estado_factura==4 ) {
						var r = confirm( "La factura fue rechazada o tiene reparos...\n\nQuiere generarla nuevamente?..." );
						if (r == true) { 
							location.href='genera_dte_sii.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						} else {
							window.close();
						}
					}
					if ( estado_factura==5 ) {
						var r = confirm( "La factura fue generada anteriormente...\n\nQuiere generarla nuevamente?..." );
						if (r == true) { 
							location.href='genera_dte_sii.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						} else {
							window.close();
						}
					}
					if ( estado_factura==-1 ) {
						window.close();
					}
				}
				
				if ( tipodoc==39 ) {

					if ( estado_factura==0 ) {
						location.href='genera_dte_sii.php?respuesta=1&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
					}
					if ( estado_factura==5 ) {
						var r = confirm( "La boleta fue generada anteriormente...\n\nQuiere generarla nuevamente?..." );
						if (r == true) { 
							location.href='genera_dte_sii.php?respuesta=2&idtabla=<? echo $idtabla;?>&registro=<? echo $codigo_factura;?>&id_usuario=<? echo $id_usuario;?>';
						} else {
							window.close();
						}
					}
					if ( estado_factura==-1 ) {
						window.close();
					}					
				
				}
				
			}			
		
		</script>		
	</head>
	<body onLoad="inicio(<?php echo $estado ?>,'<?php echo $trackid ?>','<?php echo $tipodte ?>')" ></body>
</html>




