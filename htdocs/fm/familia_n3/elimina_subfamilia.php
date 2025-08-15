<?
	include ("../conectar.php"); 

	$codigo=$_GET["codigo"];
	
	$query_operacion = " UPDATE familia_n3 ";
	$query_operacion.= " SET borrado=1 WHERE cod_familia_n3=$codigo ";

	$rs_operacion=mysql_query($query_operacion);
	if ( $rs_operacion===true ) {	
		?> <script language="javascript">
			alert( 'Subfamilia fue eliminada correctamente ...' );
		</script> <?php
		echo "<script>parent.location.href='index.php';</script>";
	}	

?>

<html>
	<head></head>
	<body></body>
</html>
