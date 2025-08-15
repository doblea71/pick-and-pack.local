<?php
	include ("../conectar.php"); 

	$id=$_GET["id"]; 
	$estado=$_GET["estado"]; 
	$cadena_busqueda=$_GET["cadena_busqueda"]; 	
	
	if ( $estado==1  ) {
		$queryc="UPDATE jos_users SET block=0 WHERE id=$id";
	} else {
		$queryc="UPDATE jos_users SET block=1 WHERE id=$id";
	}
	
	$rs_query=mysql_query($queryc);
	if ($rs_query) {
		?><script>
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		</script><?		
	}	
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
