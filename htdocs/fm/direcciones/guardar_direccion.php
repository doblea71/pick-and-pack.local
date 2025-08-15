<?
	header('Content-type: text/html; charset=utf-8');
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");	

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];

	$direccion=strtoupper(valida_caracteres($_POST["Adireccion"]));
	$localidad=strtoupper(valida_caracteres($_POST["Alocalidad"]));
	$codprovincia=valida_caracteres($_POST["AcboProvincias"]);
	$codpostal=valida_caracteres($_POST["codpostal"]);
	$coddircli=valida_caracteres($_POST["coddircli"]);
	$telefono=valida_caracteres($_POST["Ntelefono"]);
	$movil=valida_caracteres($_POST["Nmovil"]);
	$email=valida_caracteres($_POST["Aemail"]);
	$cboPais=$_POST["AcboPais"]; 
	$codcliente=$_POST["codcliente"]; 
	$coddireccion=valida_caracteres($_POST["coddireccion"]); 	
	$rut_cli=$_POST["rut_cli"];
	
	$cadena_devuelta="~".$direccion."~".$cboPais."~".$codprovincia."~".$localidad;
	$cadena_devuelta.="~".$codpostal."~".$telefono."~".$movil."~".$email."~".$codcliente;

	if ($accion=="alta") {
		$query_operacion = " INSERT INTO direcciones ";
		$query_operacion.= " ( coddircliente, coddireccion, codcliente, direccion, dircodprovincia, dirlocalidad, ";
		$query_operacion.= "   dircodpostal, dirtelefono, dirmovil, diremail, borrado, dircodpais, rut ) ";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '$coddircli','', $codcliente, '$direccion', '$codprovincia', '$localidad', ";
		$query_operacion.= "  '$codpostal', '$telefono', '$movil', '$email', 0, $cboPais, '$rut_cli' )";					
		$rs_operacion=mysql_query($query_operacion);
		if ($rs_operacion) { 
			?><script>
				alert ("La nueva direccion ha sido ingresada correctamente...");
				window.close();
			</script><?		
		}
	}

	if ($accion=="modificar") {
		$query = " UPDATE direcciones SET ";
		$query.= " coddircliente='$coddircli', direccion='$direccion', dircodprovincia='$codprovincia', ";
		$query.= " dirlocalidad='$localidad', dircodpostal='$codpostal', dirtelefono='$telefono', dirmovil='$movil', diremail='$email', ";
		$query.= " borrado=0, dircodpais='$cboPais' WHERE coddireccion='$coddireccion'";
		$rs_query=mysql_query($query);
		if ($rs_query) { 
			?><script>
				alert ("La direccion ha sido modificada correctamente...");
				window.close();
			</script><?		
		}
	}

	if ($accion=="baja") {
		$coddireccion=$_GET["coddireccion"];
		$cadena_busqueda=$_GET["cadena_busqueda"];		
		$query="UPDATE direcciones SET borrado=1 WHERE coddireccion='$coddireccion'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("La direccion ha sido eliminada correctamente");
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
