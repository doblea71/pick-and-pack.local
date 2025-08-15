<?
	include ("../conectar.php"); 

	$inicio_caja=$_GET["inicio_caja"]; 
	$operacion=$_GET["operacion"]; 
	$efectivo_deposito=$_GET["efectivo_deposito"]; 
	$cierre_caja=$_GET["cierre_caja"]; 
	$local=$_GET["local"]; 
	
	$hoy=date("Y/m/d"); 
	
	if ( $operacion=='INICIO' ) {
		$busqueda =" select * from caja where fecha='$hoy' AND local=$local";	
		$rs_totales = mysql_query($busqueda);
		
		$reg = mysql_num_rows($rs_totales);
		if ( 0 == $reg ) {
			$query_operacion = " INSERT INTO caja ";
			$query_operacion.= " ( fecha, monto_inicio, modo, local ) ";
			$query_operacion.= "  VALUES ";
			$query_operacion.= " ( '$hoy', '$inicio_caja', 'M', $local ) ";
			$rs_operacion=mysql_query($query_operacion);
			?><script>
				alert ("Se inicio caja correctamente ...");
				location.href="index.php?parametro=I";
			</script><?		
		} else {
			$modo=mysql_result($rs_totales,0,"modo");
			if ( 'A' == $modo ) {
				$act_fac = " UPDATE caja ";
				$act_fac.= " SET monto_inicio='$inicio_caja', modo='M' ";
				$act_fac.= " WHERE fecha='$hoy' AND local=$local";
				$rs_fac=mysql_query($act_fac);
				?><script>
					alert ("Se inicio caja correctamente ...");
					//location.href="index.php?parametro=I";
					location.href="../../fm.php?p=96";
				</script><?		
			} else {
				?><script>
					alert ("El inicio de caja del local <? echo $local; ?> con fecha <? echo $hoy; ?> fue echo anteriormente ...");
					//location.href="index.php?parametro=I";
					location.href="../../fm.php?p=96";
				</script><?		
			}
		}
	} 	
	if ( $operacion=='CIERRE' ) {
		$busqueda =" select * from caja where fecha='$hoy' AND local=$local";	
		$rs_totales = mysql_query($busqueda);
		$monto_cierre=mysql_result($rs_totales,0,"monto_cierre");
		
		if ( $monto_cierre==0 ) {
			$act_fac = " UPDATE caja ";
			$act_fac.= " SET monto_cierre='$cierre_caja', monto_deposito='$efectivo_deposito', modo='M', local=$local ";
			$act_fac.= " WHERE fecha='$hoy' AND local=$local";
			$rs_fac=mysql_query($act_fac);
			?><script>
				alert ("Cierre de caja fue echo correctamente ...");
				//location.href="index.php?parametro=C";
				location.href="../../fm.php?p=95";
			</script><?		
		} else {
			?><script>
				alert ("No puede realizar dos veces el cierre de caja ...");
				//location.href="index.php?parametro=C";
				location.href="../../fm.php?p=95";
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