<?
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");	

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }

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
	
	$puntero=$_GET["puntero"];	

	$cadena_devuelta="~".$direccion."~".$cboPais."~".$codprovincia."~".$localidad;
	$cadena_devuelta.="~".$codpostal."~".$telefono."~".$movil."~".$email."~".$codcliente;

	$query ="UPDATE proveedores SET direccion='$direccion', ";
	$query.="codprovincia='$codprovincia', localidad='$localidad', codpostal='$codpostal', telefono='$telefono',";
	$query.="movil='$movil', email='$email', borrado=0, codpais='$cboPais' ";
	$query.="WHERE codproveedor='$codcliente'";
	$rs_query=mysql_query($query);
	if ($rs_query) { 
		
		if ( $puntero=="defactura") {
			?><script>
				window.close();
				opener.document.getElementById("arut").focus();						
				alert ("La direccion ha sido modificada correctamente...");
			</script><?		
		} else {
			?><script>
				alert ("La direccion ha sido modificada correctamente");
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
