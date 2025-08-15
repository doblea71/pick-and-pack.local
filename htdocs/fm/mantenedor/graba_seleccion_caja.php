<?php
	include ("../conectar.php"); 

	$id=$_GET["registro_indice"];
	$nombreindice=$_GET["nombre_campo_indice"];
	$id_tabla=$_GET["tabla"];
	$nombrecampo=$_GET["campo_a_cambiar"];
	$dato_a_grabar=$_GET["dato_a_grabar"];
	$quehago=$_GET["quehago"];
	$selecciona=$_GET["selecciona"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$busqueda = " SELECT * ";
	$busqueda.= " FROM mantenedor ";
	$busqueda.= " WHERE mantenedor.id=$id_tabla ";
	$rs_comprobar=mysql_query($busqueda);
	
	if ( 0 < mysql_num_rows($rs_comprobar) ) { 
		$tabla=mysql_result($rs_comprobar,0,"tabla");	
		if ( $quehago==1 ) {
			$queryc="UPDATE ".$tabla." SET ".$nombrecampo."='".$dato_a_grabar."' WHERE ".$nombreindice."=".$id;
		} else {
			$queryc="UPDATE ".$tabla." SET ".$nombrecampo."=0 WHERE ".$nombreindice."=".$id;
		}
		$rs_query=mysql_query($queryc);
		
		if ($rs_query) {
			?><script>
				location.href="seleccion_caja.php?cadena_busqueda=<? echo $cadena_busqueda?>&idtabla=<? echo $id_tabla?>&selecciona=<? echo $selecciona?>&registro=<? echo $dato_a_grabar?>&campo=<? echo $nombrecampo?>";
			</script><?		
		}	
	} else {
		?><script>
			alert( "No existe la tabla <? echo $id_tabla;?>..." );
		</script><?		
	}

?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body> </body>
</html>
