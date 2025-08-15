<?
	include ("../conectar.php"); 

	$codcliente=$_GET["codcliente"];

	$busqueda =" SELECT clientes.*, direcciones.direccion as dir, direcciones.dirlocalidad as loca, direcciones.dircodprovincia as prov, ";
	$busqueda.=" monedas.codmoneda as cmon ";
	$busqueda.=" FROM clientes ";
	$busqueda.=" LEFT join direcciones ON clientes.codcliente=direcciones.codcliente ";
	$busqueda.=" LEFT join monedas ON clientes.codpais=monedas.codpais ";
	$busqueda.=" WHERE clientes.borrado=0 AND clientes.codcliente='$codcliente'";
	$rs_query=mysql_query($busqueda);

	if (0 < mysql_num_rows($rs_query)) {	

		$nombre=mysql_result($rs_query,0,"nombre");
		$nif=mysql_result($rs_query,0,"nif");
		$cboPais=mysql_result($rs_query,0,"codpais");	
		$codentidad=mysql_result($rs_query,0,"codentidad");	
		$cuentabanco=mysql_result($rs_query,0,"cuentabancaria");
		$telefono=mysql_result($rs_query,0,"telefono");
		$movil=mysql_result($rs_query,0,"movil");
		$email=mysql_result($rs_query,0,"email");
		$web=mysql_result($rs_query,0,"web");
		$notasp="Cliente creado como proveedor ...";		
		$contactop=mysql_result($rs_query,0,"contacto");		
		$direccion=mysql_result($rs_query,0,"dir");		
		$localidad=mysql_result($rs_query,0,"loca");		
		$codprovincia=mysql_result($rs_query,0,"prov");		
		$cboMoneda=mysql_result($rs_query,0,"cmon");		
		$codpostal="";
		$codswift=""; 
		$cboBancoi=""; 
		$codswifti="";
		$impuesto=0;		
		
		// Validar que el RUT no se repita
		$query_comprobar="SELECT * FROM proveedores WHERE nif='$nif' AND borrado=0";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			?><script>
				alert ("No se puede agregar a " + '<?php echo $nif ?>' + " porque existe en proveedores...");
			</script><?		
		} else {	
			$query_operacion = " INSERT INTO proveedores ";
			$query_operacion.= " (codproveedor, nombre, nif, direccion, codprovincia, localidad,";
			$query_operacion.= "  codentidad, cuentabancaria, codpostal, telefono, movil, email,";
			$query_operacion.= "  web, borrado, codpais, codmoneda, swiftentidad, codintermediario,";
			$query_operacion.= "  swiftintermediario, notasp, contactop, factorprecio)";
			$query_operacion.= " VALUES ";
			$query_operacion.= " ('', '$nombre', '$nif', '$direccion', '$codprovincia', '$localidad',";
			$query_operacion.= "  '$codentidad', '$cuentabanco', '$codpostal', '$telefono', '$movil',";
			$query_operacion.= "  '$email', '$web', '0', '$cboPais', '$cboMoneda', '$codswift', '$cboBancoi',";
			$query_operacion.= "  '$codswifti', '$notasp', '$contactop', '$impuesto')";					
			$rs_operacion=mysql_query($query_operacion);
					
			if ($rs_operacion) { 
				?><script>
					alert ("El cliente fué creado como Proveedor correctamente ...");
				</script><?		
			}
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
