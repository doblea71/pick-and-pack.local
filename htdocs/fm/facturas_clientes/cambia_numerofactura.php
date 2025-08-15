<?
	header('Content-Type: text/html; charset=UTF-8');
	include ("../conectar.php"); 

	$numero=$_GET["numero"]; 

	$sel_lineastmp = "SELECT * FROM numerofacturas ORDER BY factura DESC";
	$sel_lineastmp = "TRUNCATE numerofacturas ";
	$rs_act=mysql_query($sel_lineastmp);

	$query_operacion = " INSERT INTO numerofacturas ";
	$query_operacion.= " ( factura, fechaimpresion, codfolio ) ";
	$query_operacion.= "  VALUES ";
	$query_operacion.= " ( $numero, '', 0 )";					
	$rs_operacion=mysql_query($query_operacion);
	
	
	?>
	<script>
		alert("Ha cambiado la numeracion de las facturas, la siguiente factura se imprimirá con el número: <? echo $numero+1;?>");
	</script><?	
	
	
?>

<html>
	<head>
		<meta charset=utf-8">				
	</head>
	<body>
	</body>
</html>