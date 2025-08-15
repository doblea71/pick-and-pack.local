<?
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");
	
	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }

	$nombre=valida_caracteres($_POST["Anombre"]);
	$telefono=valida_caracteres($_POST["Atelefono"]);	
	$email=valida_caracteres($_POST["Aemail"]);	
	$contactop=valida_caracteres($_POST["contactop"]);	
	$direccion=valida_caracteres($_POST["adireccion"]);
	$direccion2=valida_caracteres($_POST["adireccion2"]);
	$movil=valida_caracteres($_POST["acelular"]);	
		
	$cadena_devuelta="~".$nombre."~".$telefono."~".$email."~".$contactop."~".$direccion."~".$direccion2."~".$movil;

	if ($accion=="alta") {
		// Validar que el RUT no se repita
		$query_comprobar="SELECT * FROM transporte WHERE nombre='$nombre' AND borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			?><script>
				alert ("No se puede agregar este Transporte porque existe en la tabla.");
				location.href="editar_transporte.php?cadena_busqueda=<? echo $cadena_busqueda?>" + "&cadena_devuelta=<? echo $cadena_devuelta?>" + "&accion=alta";
			</script><?
		} else {
			$query_operacion="INSERT INTO transporte (codtransporte, nombre, fono, emailt, direccion1, direccion2, contactot, celulart) VALUES ('', '$nombre', '$telefono', '$email', '$direccion', '$direccion2', '$contactop', '$movil')";					
			$rs_operacion=mysql_query($query_operacion);
			if ($rs_operacion) { 
				?><script>
					alert ("El nuevo transporte ha sido ingresado correctamente");
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?		
			}
		}
	}

	if ($accion=="modificar") {
		$codtransporte=$_POST["id"];
		$query="UPDATE transporte SET nombre='$nombre', fono='$telefono', emailt='$email', contactot='$contactop', direccion1='$direccion', direccion2='$direccion2', celulart='$movil' WHERE codtransporte='$codtransporte'";
		$rs_query=mysql_query($query);
		if ($rs_query) { 
			?><script>
				alert ("Los datos del transporte han sido modificados correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$codtransporte=$_GET["codtransporte"];
		$query="UPDATE transporte SET borrado=1 WHERE codtransporte='$codtransporte'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("El transporte ha sido eliminado correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
