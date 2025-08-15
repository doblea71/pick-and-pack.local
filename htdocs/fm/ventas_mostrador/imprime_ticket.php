<?	include ("../conectar.php"); 	include ("../funciones/ticket_pdf_caja.php");		include ("../funciones/trae_parametros.php");	include ("../funciones/ticket_esc_encaja.php");			$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );	$caf_sii = fwrite( $logfm, "imprime_ticket.php ---> Ingreso ...\r" );	fclose($logfm);
	$codfactura=$_GET["codfactura"];	$cantidad=param( 'numticketcaja', 'valor' ); 	imprime_ticket_esc( $codfactura, $cantidad );?>
<html>	<head>	</head>	<body>	</body></html>
