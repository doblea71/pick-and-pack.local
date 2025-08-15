<?php
	include ("../conectar.php"); 

	$id=$_GET["id"];
	$nombreindice=$_GET["nombreindice"];
	$id_tabla=$_GET["id_tabla"];
	$nombrecampo=$_GET["nombrecampo"];
	$dato=$_GET["dato"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$todos=$_GET["todos"];
	
	$busqueda = " SELECT * ";
	$busqueda.= " FROM mantenedor ";
	$busqueda.= " WHERE mantenedor.id=$id_tabla ";
	$rs_comprobar=mysql_query($busqueda);
	 
	if ( 0 < mysql_num_rows($rs_comprobar) ) { 
		$tabla=mysql_result($rs_comprobar,0,"tabla");	

		$busqqcam = " SELECT * FROM man_campos WHERE id_tabla=$id_tabla and nombre_campo='$nombrecampo' ";
		$rs_campo=mysql_query($busqqcam);
		if ( 0 < mysql_num_rows($rs_campo) ) { 
			$modificable=mysql_result($rs_campo,0,"modificable");	
		}		

		if ( $modificable==1  ) {
			if ( $dato==1  ) {
				$queryc="UPDATE ".$tabla." SET ".$nombrecampo."=0 WHERE ".$nombreindice."=".$id;
				if ( $todos=='T'  ) { $querytodos="UPDATE ".$tabla." SET ".$nombrecampo."=1 WHERE ".$nombreindice."<>".$id; }
			} else {
				$queryc="UPDATE ".$tabla." SET ".$nombrecampo."=1 WHERE ".$nombreindice."=".$id;
				if ( $todos=='T'  ) { $querytodos="UPDATE ".$tabla." SET ".$nombrecampo."=0 WHERE ".$nombreindice."<>".$id; }
			}
		}
	}	

	$rs_query=mysql_query($queryc);
	$rs_query_todos=mysql_query($querytodos);
	if ($rs_query or $rs_campo) {
		?><script>
			location.href="../../fm.php?p=<? echo $id_tabla?>&cadena_busqueda=<? echo $cadena_busqueda?>";
		</script><?		
	}	
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
