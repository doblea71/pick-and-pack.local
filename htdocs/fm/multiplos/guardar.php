<?
	include ("../conectar.php"); 

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }

	$rdesde=$_POST["rdesde"];
	$rhasta=$_POST["rhasta"];
	$rmultiplo=$_POST["rmultiplo"];

	$cadena_devuelta ="~".$rdesde."~".$rhasta."~".$rmultiplo."~";

	if ($accion=="nuevo") {
		$query_operacion="INSERT INTO multiplos (codmultiplo, rangoini, rangofin, multiplo) VALUES ('', '$rdesde', '$rhasta', '$rmultiplo')";					
		$rs_operacion=mysql_query($query_operacion);
		if ($rs_operacion) { 
			?><script>
				alert ("El nuevo multiplo han sido ingresado correctamente ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}
	}

	if ($accion=="modificar") {
		$codmultiplo=$_POST["id"];
		$query="UPDATE multiplos SET rangoini='$rdesde', rangofin='$rhasta', multiplo='$rmultiplo' WHERE codmultiplo='$codmultiplo'";
		$rs_query=mysql_query($query);
		if ($rs_query) { 
			?><script>
				alert ("El multiplo ha sido modificado correctamente ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$codmultiplo=$_GET["codmultiplo"];
		$cadena_busqueda=$_GET["cadena_busqueda"];		
		$query="DELETE from multiplos WHERE codmultiplo='$codmultiplo'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("El multiplo ha sido eliminado correctamente ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
