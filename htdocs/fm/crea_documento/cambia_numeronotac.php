<?
	include ("../conectar.php"); 

	$numero=$_GET["numero"]; 

	$sel_lineastmp = "TRUNCATE numeronotac ";
	$rs_act=mysql_query($sel_lineastmp);

	$query_operacion = " INSERT INTO numeronotac ";
	$query_operacion.= " ( notac, fechaimpresion, codfolio ) ";
	$query_operacion.= "  VALUES ";
	$query_operacion.= " ( $numero, '0000-00-00', 0 )";					
	$rs_operacion=mysql_query($query_operacion);
	
	?>
	<script>
		alert( "Ha cambiado la numeracion de las notas de credito, el siguiente sera: <? echo $numero+1;?>"); 
		parent.window.close();
	</script><?	
	
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>