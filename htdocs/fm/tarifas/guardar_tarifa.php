<?
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php"); 

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }

	$tarifa=valida_caracteres($_POST["tarifa"]);
	$nombretarifa=valida_caracteres($_POST["nombretarifa"]);

	$cadena_devuelta ="~".$tarifa."~".$nombretarifa."~";

	if ($accion=="nuevo") {
		$query_operacion = " INSERT INTO tarifas ";
		$query_operacion.= " ( codtarifa, nombretarifa, tarifa )";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '', '$nombretarifa', '$tarifa' )";					
		$rs_operacion=mysql_query($query_operacion);
		if ($rs_operacion) {
			?><script>
				alert ("La nueva tarifa ha sido ingresada correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?			
		}
	}

	if ($accion=="modificar") {
		$codtarifa=$_POST["codtarifa"];
		$query = " UPDATE tarifas SET ";
		$query.= " nombretarifa='$nombretarifa', tarifa='$tarifa' ";
		$query.= " WHERE codtarifa='$codtarifa'";
		$rs_query=mysql_query($query);
		if ($rs_query) { 
			?><script>
				alert ("La tarifa ha sido modificada correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$codtarifa=$_GET["codtarifa"];
		$query="UPDATE tarifas SET borrado=1 WHERE codtarifa='$codtarifa'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("La tarifa ha sido eliminada correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body></body>
</html>
