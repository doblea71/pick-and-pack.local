<?
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php"); 

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }
	
	$puntero=$_GET["puntero"];	
	if (!isset($puntero)) { $puntero=""; }	

	$nif=valida_caracteres($_POST["arut"]);
	$nombre=valida_caracteres($_POST["Anombre"]);
	$girocliente=valida_caracteres($_POST["girocliente"]);	
	$Acbocategoria=valida_caracteres($_POST["Acbocategoria"]);
	$AcboVendedor=valida_caracteres($_POST["AcboVendedor"]);
	$AcboTransportes=valida_caracteres($_POST["AcboTransportes"]);
	$AcboFPago=valida_caracteres($_POST["AcboFPago"]);
	$cboPais=valida_caracteres($_POST["AcboPais"]);
	$codentidad=valida_caracteres($_POST["AcboBanco"]);	
	$cuentabanco=valida_caracteres($_POST["acuentabanco"]);
	$anombrecontacto=valida_caracteres($_POST["anombrecontacto"]);
	$telefono=valida_caracteres($_POST["Atelefono"]);	
	$movil=valida_caracteres($_POST["amovil"]);
	$email=valida_caracteres($_POST["femail"]);	
	$web=valida_caracteres($_POST["aweb"]);	
	$notas=valida_caracteres($_POST["notas"]);		
	$dctocliente=$_POST["dctocliente"];		
	$cbotarifa=$_POST["cbotarifa"];	
	
	$direccion=valida_caracteres($_POST["direccion"]);		
	$comuna=valida_caracteres($_POST["comuna"]);		
	$ciudad=valida_caracteres($_POST["ciudad"]);		

	$cadena_devuelta ="~".$nif."~".$nombre."~".$girocliente."~".$Acbocategoria."~".$AcboVendedor."~".$AcboTransportes."~".$AcboFPago;
	$cadena_devuelta.="~".$cboPais."~".$codentidad."~".$cuentabanco."~".$anombrecontacto."~".$telefono;
	$cadena_devuelta.="~".$movil."~".$email."~".$web."~".$notas."~".$dctocliente."~".cbotarifa;
	$cadena_devuelta.="~".$ciudad."~".$comuna."~".$direccion."~";

	if ($accion=="nuevo") {
		// Validar que el RUT no se repita
		$query_comprobar="SELECT * FROM proveedores WHERE nif='$nif' AND borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			?><script>
				alert ("No se puede agregar este " + '<?php echo $nombrerut; ?>' + " porque existe en la tabla.");
				location.href="editar_cliente.php?cadena_busqueda=<? echo $cadena_busqueda?>" + "&cadena_devuelta=<? echo $cadena_devuelta?>" + "&accion=nuevo";
			</script><?
		} else {
			$query_operacion = " INSERT INTO proveedores ";
			$query_operacion.= " (codproveedor, nombre, nif, direccion, codentidad, cuentabancaria,";
			$query_operacion.= " codpostal, telefono, movil, email, web, borrado, codpais, ";
			$query_operacion.= " contactop, notasp, giro, codprovincia, localidad )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$nombre', '$nif', '$direccion', '$codentidad', '$cuentabanco',";
			$query_operacion.= " '$codpostal', '$telefono', '$movil', '$email', '$web', '0', '$cboPais', ";
			$query_operacion.= " '$anombrecontacto', '$notas', '$girocliente', '$ciudad', '$comuna' )";					

			?><script>
			//	alert ("Query <?php echo $query_operacion; ?>...");
			</script><?

			$rs_operacion=mysql_query($query_operacion);
			if ($rs_operacion) {
			
				$sel_maximo="SELECT max(codproveedor) as maximo FROM proveedores";
				$rs_maximo=mysql_query($sel_maximo);
				$codproveedor=mysql_result($rs_maximo,0,"maximo");			
				
				if ( $puntero=="mostrador") {
					?><script>
						window.close();
						opener.document.getElementById("arut").value="<?php echo $nif; ?>";
						opener.document.getElementById("arut").focus();						
						alert ("El nuevo Proveedor ha sido ingresado correctamente...");
					</script><?	
				} else {
		
					?><script>
						alert ("El nuevo Proveedor ha sido ingresado correctamente...");
						location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
					</script><?		
				}	
			}
		}
	}

	if ($accion=="modificar") {
		$codproveedor=$_POST["id"];
		$nif=$_POST["elrut"];
		$coddireccion=$_POST["coddireccion"];
		
		$query = " UPDATE proveedores SET ";
		$query.= " nombre='$nombre', nif='$nif', direccion='$direccion', codprovincia='$codprovincia', localidad='$localidad',";
		$query.= " codentidad='$codentidad', cuentabancaria='$cuentabanco', codpostal='$codpostal',	telefono='$telefono', movil='$movil',";
		$query.= " email='$email', web='$web', borrado=0, codpais='$cboPais', codcategoria='$Acbocategoria', codvendedor='$AcboVendedor',";
		$query.= " codtransporte='$AcboTransportes', codformapago='$AcboFPago', contacto='$anombrecontacto', girocliente='$girocliente', ";
		$query.= " notas='$notas', dctoc='$dctocliente', codtarifa='$cbotarifa' ";
		$query.= " WHERE codproveedor='$codproveedor'";
		$rs_query=mysql_query($query);
		
		//============================
		//  SE ACTUALIZA LA DIRECION
		//============================
		$query_op_dir = " UPDATE direcciones ";
		$query_op_dir.= " SET direccion='$direccion', dircodprovincia='$ciudad', ";
		$query_op_dir.= " dirlocalidad='$comuna' ";
		$query_op_dir.= " WHERE coddireccion='$coddireccion' ";
		$rs_op_dir=mysql_query($query_op_dir);			
		
		if ($rs_query) { 
			?><script>
				alert ("Los datos del Proveedor han sido modificados correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$codproveedor=$_GET["codproveedor"];
		$query="UPDATE proveedores SET borrado=1 WHERE codproveedor='$codproveedor'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("El Proveedor han sido eliminado correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}
?>

<html>
	<head>
		<meta charset=utf-8">	
	</head>
	<body>
	</body>
</html>
