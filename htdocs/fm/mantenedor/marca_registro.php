<?php
	include ("../conectar.php"); 

	$id=$_GET["id"];
	$nombreindice=$_GET["nombreindice"];
	$id_tabla=$_GET["id_tabla"];
	$nombrecampo=$_GET["nombrecampo"];
	$dato=$_GET["dato"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$busqueda = " SELECT * FROM mantenedor WHERE mantenedor.id=$id_tabla ";
	$rs_comprobar=mysql_query($busqueda);
	
	if ( 0 < mysql_num_rows($rs_comprobar) ) { 
		$tabla=mysql_result($rs_comprobar,0,"tabla");	
		
		if ( $dato=="S"  ) {
			$queryc="UPDATE ".$tabla." SET ".$nombrecampo."='N' WHERE ".$nombreindice."=".$id;
		} else {
			$queryc="UPDATE ".$tabla." SET ".$nombrecampo."='S' WHERE ".$nombreindice."=".$id;
		}
		$rs_query=mysql_query($queryc);
	}	

	?><script>
	//	alert( " queryc=<? echo $queryc?>");
		//location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>&id_tabla=<? echo $id_tabla?>";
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
