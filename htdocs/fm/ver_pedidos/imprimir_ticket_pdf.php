<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	include ("../funciones/graba_stock.php");	
	include ("../funciones/ticket_pdf.php");	
	include ("../funciones/ticket_esc.php");		
	include ("../funciones/trae_parametros.php");		
	$idtabla=$_GET["idtabla"];
	$codpedido=$_GET["registro"];	
	//$id_usuario=$_GET["id_usuario"];		
	$habilitaticketpdf=param( 'habilitaticketpdf', 'estado' );
	if ( 1==$habilitaticketpdf ) {
		imprime_ticket( $codpedido, 1 );
	} else {
		imprime_ticket_esc( $codpedido , 1 );
	}
	?><script>
		window.close();
	</script><?	
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
