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
	$email=valida_caracteres($_POST["Aemail"]);	
	$web=valida_caracteres($_POST["aweb"]);	
	$notas=valida_caracteres($_POST["notas"]);		
	$dctocliente=$_POST["dctocliente"];		
	$cbotarifa=$_POST["cbotarifa"];		

	$cadena_devuelta ="~".$nif."~".$nombre."~".$girocliente."~".$Acbocategoria."~".$AcboVendedor."~".$AcboTransportes."~".$AcboFPago;
	$cadena_devuelta.="~".$cboPais."~".$codentidad."~".$cuentabanco."~".$anombrecontacto."~".$telefono;
	$cadena_devuelta.="~".$movil."~".$email."~".$web."~".$notas."~".$dctocliente."~".cbotarifa."~";

	if ($accion=="nuevo") {
		// Validar que el RUT no se repita
		$query_comprobar="SELECT * FROM clientes WHERE nif='$nif' AND borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			?><script>
				alert ("No se puede agregar este " + '<?php echo $nombrerut; ?>' + " porque existe en la tabla.");
				location.href="editar_cliente.php?cadena_busqueda=<? echo $cadena_busqueda?>" + "&cadena_devuelta=<? echo $cadena_devuelta?>" + "&accion=nuevo";
			</script><?
		} else {
			$query_operacion = " INSERT INTO clientes ";
			$query_operacion.= " (codcliente, nombre, nif, direccion, codprovincia, localidad, codentidad, cuentabancaria,";
			$query_operacion.= " codpostal, telefono, movil, email, web, borrado, codpais, codcategoria, codvendedor, ";
			$query_operacion.= " codtransporte, codformapago, contacto, notas, girocliente, dctoc, codtarifa )";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$nombre', '$nif', '$direccion', '$codprovincia', '$localidad', '$codentidad', '$cuentabanco',";
			$query_operacion.= " '$codpostal', '$telefono', '$movil', '$email', '$web', '0', '$cboPais', '$Acbocategoria', '$AcboVendedor',";
			$query_operacion.= " '$AcboTransportes', '$AcboFPago', '$anombrecontacto', '$notas', '$girocliente', '$dctocliente', '$cbotarifa' )";					
			$rs_operacion=mysql_query($query_operacion);
			if ($rs_operacion) {

				// Se ingresa un registro dummy a direcciones
				$sel_maximo="SELECT max(codcliente) as maximo FROM clientes";
				$rs_maximo=mysql_query($sel_maximo);
				$codcliente=mysql_result($rs_maximo,0,"maximo");		
				$dirquery_operacion="INSERT INTO direcciones ( coddireccion, codcliente, direccion, dircodprovincia, dirlocalidad, dircodpostal, dirtelefono, dirmovil, diremail, borrado, dircodpais) VALUES ('', '$codcliente', 'Actualice esta direccion', '13101','Actualice', '12345', '111111', '222222', 'aaa@aaa.cl', '0', '$cboPais' )";					
				$drs_operacion=mysql_query($dirquery_operacion);
			
				if ( $puntero=="mostrador") {
					?><script>
						window.close();
						opener.document.getElementById("arut").value="<?php echo $nif; ?>";
						opener.document.getElementById("arut").focus();						
						alert ("El nuevo Cliente ha sido ingresado correctamente...");
					</script><?	
				} else {
					?><script>
						alert ("El nuevo Cliente ha sido ingresado correctamente...");
						location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
					</script><?		
				}	
			}
		}
	}

	if ($accion=="modificar") {
		$codcliente=$_POST["id"];
		$nif=$_POST["elrut"];
		$query = " UPDATE clientes SET ";
		$query.= " nombre='$nombre', nif='$nif', direccion='$direccion', codprovincia='$codprovincia', localidad='$localidad',";
		$query.= " codentidad='$codentidad', cuentabancaria='$cuentabanco', codpostal='$codpostal',	telefono='$telefono', movil='$movil',";
		$query.= " email='$email', web='$web', borrado=0, codpais='$cboPais', codcategoria='$Acbocategoria', codvendedor='$AcboVendedor',";
		$query.= " codtransporte='$AcboTransportes', codformapago='$AcboFPago', contacto='$anombrecontacto', girocliente='$girocliente', ";
		$query.= " notas='$notas', dctoc='$dctocliente', codtarifa='$cbotarifa' ";
		$query.= " WHERE codcliente='$codcliente'";
		$rs_query=mysql_query($query);
		if ($rs_query) { 
			?><script>
				alert ("Los datos del Cliente han sido modificados correctamente...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$codcliente=$_GET["codcliente"];
		$query="UPDATE clientes SET borrado=1 WHERE codcliente='$codcliente'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("El Cliente han sido eliminado correctamente");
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
