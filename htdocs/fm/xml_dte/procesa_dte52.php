<?php
	include ("../conectar.php");	
	require_once ("../funciones/trae_parametros.php");		

	$idtabla=$_GET["idtabla"];
	$codigo_guia=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	
	// $formato_guia==1 o 2 ; es formato PDF
	// $formato_guia==3; es formato impresora termica con COMANDOS
	$formato_guia=param( 'formato_guia', 'valor' );

	$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
	$caf_sii = fwrite( $logfm, "procesa_dte52.php ---> Llamada a procesa_dte52_52.php ...\r" );
	fclose($logfm);		
	
	if ( $formato_guia==3 ) {
		?><script>
			window.open("procesa_dte52_com.php?idtabla=<? echo $idtabla; ?>&registro=<? echo $codigo_guia; ?>&id_usuario=<? echo $id_usuario; ?>&formatopdf=<? echo $formato_factura; ?>", "miwin","width=1,height=1,scrollbars=yes");		
		</script><?			
	} else {	
	

		?><script>
			window.open("procesa_dte52_52.php?idtabla=<? echo $idtabla; ?>&registro=<? echo $codigo_guia; ?>&id_usuario=<? echo $id_usuario; ?>&formatopdf=<? echo $formato_factura; ?>", "miwin","width=1,height=1,scrollbars=yes");		
		</script><?			
	}
?>