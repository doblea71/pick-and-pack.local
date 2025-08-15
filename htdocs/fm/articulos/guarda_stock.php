<?

	include ("../conectar.php"); 

	$referencia=$_POST["referencia"];
	$descripcion=$_POST["descripcion"];
	$bodegas=$_POST["bodegas"];
	$cantidad=$_POST["cantidad"];				
	$codarticulo=$_POST["codarticulo"];		
	
	$codprov=$_POST["codprov"];				
	$proveedor=$_POST["proveedor"];				
	
	$query_comprobar="SELECT * FROM stock_productos WHERE referencia='$referencia' AND codubicacion=$bodegas ";
	$rs_comprobar=mysql_query($query_comprobar);
	if ( mysql_num_rows($rs_comprobar) > 0 ) {
		$sel_actualizar="UPDATE stock_productos SET cantidad=$cantidad, referencia='$referencia', codpro=$codprov, nompro='$proveedor' WHERE referencia='$referencia' AND codubicacion=$bodegas ";
		$rs_operacion=mysql_query($sel_actualizar);		
	} else {
		$query_operacion = " INSERT INTO stock_productos ";
		$query_operacion.= " ( id, codproducto,	codubicacion, cantidad, referencia, descripcion, codpro, nompro ) ";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '', $codarticulo, $bodegas, $cantidad, '$referencia', '$descripcion', $codprov, '$proveedor' )";
		$rs_operacion=mysql_query($query_operacion);
	}	
			
	if ($rs_operacion) { 
		?><script>
			alert ("El nuevo stock ha sido ingresado correctamente...");
			location.href="../../fm.php?p=29";			
		</script><?		
	}

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>
