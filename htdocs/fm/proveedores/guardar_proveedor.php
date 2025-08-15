<?
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");
	
	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }

	$nombre=valida_caracteres($_POST["Anombre"]);
	$nif=valida_caracteres($_POST["arut"]);
	$direccion=valida_caracteres($_POST["adireccion"]);
	$localidad=valida_caracteres($_POST["alocalidad"]);
	$codprovincia=valida_caracteres($_POST["acboProvincias"]);
	$codentidad=valida_caracteres($_POST["acboBanco"]);
	$cuentabanco=valida_caracteres($_POST["acuentabanco"]);
	$codpostal=valida_caracteres($_POST["ncodpostal"]);
	$telefono=valida_caracteres($_POST["atelefono"]);
	$movil=valida_caracteres($_POST["amovil"]);
	$email=valida_caracteres($_POST["Aemail"]);
	$web=valida_caracteres($_POST["aweb"]);
	$cboPais=valida_caracteres($_POST["AcboPais"]); 
	$cboMoneda=valida_caracteres($_POST["AcboMoneda"]); 
	$codswift=valida_caracteres($_POST["acodswift"]); 
	$cboBancoi=valida_caracteres($_POST["cboBancoi"]); 
	$codswifti=valida_caracteres($_POST["acodswifti"]);
	$notasp=valida_caracteres($_POST["notasp"]);	
	$contactop=valida_caracteres($_POST["contactop"]);		
	$impuesto=valida_caracteres($_POST["impuesto"]);		

	$cadena_devuelta ="~".$nombre."~".$nif."~".$direccion."~".$cboPais."~".$codprovincia."~".$localidad."~".$cboMoneda."~".$codentidad;
	$cadena_devuelta.="~".$codswift."~".$cboBancoi."~".$codswifti."~".$cuentabanco;
	$cadena_devuelta.="~".$codpostal."~".$telefono."~".$movil."~".$email."~".$web."~".$notasp."~".$contactop."~".$impuesto."~";

	if ($accion=="nuevo") {
		// Validar que el RUT no se repita
		$query_comprobar="SELECT * FROM proveedores WHERE nif='$nif' AND borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			?><script>
				alert ("No se puede agregar este " + '<?php echo $nombrerut; ?>' + " porque existe en la tabla.");
				location.href="editar_proveedor.php?cadena_busqueda=<? echo $cadena_busqueda?>" + "&cadena_devuelta=<? echo $cadena_devuelta?>" + "&accion=nuevo";
			</script><?
		} else {
			$query_operacion="INSERT INTO proveedores (codproveedor, nombre, nif, direccion, codprovincia, localidad, codentidad, cuentabancaria, codpostal, telefono, movil, email, web, borrado, codpais, codmoneda, swiftentidad, codintermediario, swiftintermediario, notasp, contactop, factorprecio) VALUES ('', '$nombre', '$nif', '$direccion', '$codprovincia', '$localidad', '$codentidad', '$cuentabanco', '$codpostal', '$telefono', '$movil', '$email', '$web', '0', '$cboPais', '$cboMoneda', '$codswift', '$cboBancoi', '$codswifti', '$notasp', '$contactop', '$impuesto')";					
			$rs_operacion=mysql_query($query_operacion);
			if ($rs_operacion) { 
				?><script>
					alert ("El nuevo proveedor han sido ingresado correctamente ...");
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?		
			}
		}
	}

	if ($accion=="modificar") {
		$codproveedor=$_POST["id"];
		$query="UPDATE proveedores SET factorprecio='$impuesto', nombre='$nombre', nif='$nif', direccion='$direccion', codprovincia='$codprovincia', localidad='$localidad', codentidad='$codentidad', cuentabancaria='$cuentabanco', codpostal='$codpostal',	telefono='$telefono', movil='$movil',	email='$email',	web='$web',	borrado=0, codpais='$cboPais', codmoneda='$cboMoneda', swiftentidad='$codswift', codintermediario='$cboBancoi', swiftintermediario='$codswifti', notasp='$notasp', contactop='$contactop' WHERE codproveedor='$codproveedor'";
		$rs_query=mysql_query($query);
		if ($rs_query) { 
			?><script>
				alert ("Los datos del proveedor han sido modificados correctamente ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$codproveedor=$_GET["codproveedor"];
		$cadena_busqueda=$_GET["cadena_busqueda"];		
		$query="UPDATE proveedores SET borrado=1 WHERE codproveedor='$codproveedor'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("El proveedor han sido eliminado correctamente ...");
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
