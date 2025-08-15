<?
	include ("../conectar.php"); 
	include ("../funciones/ticket_pdf_caja.php");	

	$codfacturatmp=$_GET["codfacturatmp"];
	$dctofactura=$_GET["dctofactura"];
	
	imprime_ticket( $codfacturatmp, $dctofactura, 1 );
		
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
