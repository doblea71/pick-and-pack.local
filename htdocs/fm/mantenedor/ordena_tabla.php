<?php
	include ("../conectar.php"); 

	$id_tabla=$_GET["id_tabla"];
	$id_campo=$_GET["id_campo"];
	
	$busqueda = " SELECT * FROM man_campos WHERE id_tabla=$id_tabla AND id_campo=$id_campo";
	$rs_comprobar=mysql_query($busqueda);
	if ( 0 < mysql_num_rows($rs_comprobar) ) { 
		$ordenadopor=mysql_result($rs_comprobar,0,"ordenadopor");	
	}	
		
	$queryc = "UPDATE man_campos SET ordenadopor=0 WHERE id_tabla=$id_tabla";
	$rs_queryc=mysql_query($queryc);	
	
	if ( $ordenadopor==1 ) {
		$queryc = "UPDATE man_campos SET ordenadopor=2 WHERE id_tabla=$id_tabla AND id_campo=$id_campo";
	} else {
		$queryc = "UPDATE man_campos SET ordenadopor=1 WHERE id_tabla=$id_tabla AND id_campo=$id_campo";
	}
	$rs_queryc=mysql_query($queryc);	
	
	?>
	<script language="javascript">
		parent.buscar();
	</script>
	<?		
	
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
