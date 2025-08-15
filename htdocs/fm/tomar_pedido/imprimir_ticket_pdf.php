<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	include ("../funciones/val_caracteres.php");	
	//include ("../funciones/graba_stock.php");	
	include ("../funciones/ticket_pdf.php");	
	include ("../funciones/ticket_esc.php");	
	include ("../funciones/trae_parametros.php");	
	
	$codpedido=$_GET["codpedido"];
	$local=$_GET["local"];

	$cantidad=param( 'numeroticket', 'valor' );

	//$spoolticket=param( 'spoolticketpedido', 'estado' );
	//$impresora=param( 'spoolticketpedido', 'valor' );
	//if ( 0==$spoolticket ) {
	
		$si_imprime=param( 'ticketenpedido', 'estado' ); $i=0;
		if ( 1==$si_imprime ) {
			$habilitaticketpdf=param( 'habilitaticketpdf', 'estado' );
			if ( 1==$habilitaticketpdf ) {
				imprime_ticket( $codpedido, $cantidad );
			} else {
				imprime_ticket_esc( $codpedido, $cantidad );
			}
		}

	//} else {
	//	$fecha=date('Y-m-d H:i:s');
	//	$sel_insertar = " INSERT INTO spool ";
	//	$sel_insertar.= " ( id, local, fecha, tipo_doc, id_doc, copias, estado, impresora ) "; 
	//	$sel_insertar.= " VALUES "; 
	//	$sel_insertar.= " ( '', $local, '$fecha', 1, $codpedido, $cantidad, 0, '$impresora' )";
	//	$rs_insertar=mysql_query($sel_insertar);		
	//}	
		
	?><script>
		//window.close();
	</script><?			
	
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
