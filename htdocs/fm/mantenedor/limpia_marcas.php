<?php
	include ("../conectar.php"); 

	$id_tabla=$_GET["id_tabla"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda_param.= " ORDER BY orden ASC ";
	$rs_comprobar=mysql_query($busqueda_param);	
	
	$contador=0; 
	while ( $contador < mysql_num_rows($rs_comprobar) ) { 
		$tabla=mysql_result($rs_comprobar,$contador,"tabla");		
		$listar=mysql_result($rs_comprobar,$contador,"listar");	
		$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
		$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
		
		if ( $tipo=="K" and $listar==1 ) { $nombrecampo=$nombre_campo; } 
		
		$contador++;
	} 	
		
	$queryc="UPDATE ".$tabla." SET ".$nombrecampo."='N' WHERE ".$nombrecampo."='S'";
	$rs_query=mysql_query($queryc);
		
	?><script>
		//alert( " queryc=<? echo $queryc?>");
		location.href="../../fm.php?p=<? echo $id_tabla;?>&cadena_busqueda=<? echo $cadena_busqueda?>";
	</script><?		
	
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
