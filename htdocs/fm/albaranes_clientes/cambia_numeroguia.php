<?
	include ("../conectar.php"); 

	$numero=$_GET["numero"]; 

	//$sel_lineastmp = "SELECT * FROM numeroguias ORDER BY guia DESC";
	$sel_lineastmp = "TRUNCATE numeroguias ";
	$rs_act=mysql_query($sel_lineastmp);

	$query_operacion = " INSERT INTO numeroguias ";
	$query_operacion.= " ( guia, fechaimpresion, codfolio ) ";
	$query_operacion.= "  VALUES ";
	$query_operacion.= " ( $numero, '', 0 )";					
	$rs_operacion=mysql_query($query_operacion);
	
	
	?>
	<script>
		alert("Ha cambiado la numeracion de las guias, el siguiente sera: <? echo $numero+1;?>");
	</script><?	
	
	
?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>