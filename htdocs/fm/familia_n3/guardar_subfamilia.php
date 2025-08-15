<?
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");

	$nombre= strtoupper(valida_caracteres($_GET["nombre"]));
	$subfamilia=$_GET["subfamilia"];
	$listafamilias=$_GET["listafamilias"];
	$parametro=$_GET["parametro"];
	$codsubfam=$_GET["codsubfam"];
	
	if ( $parametro=='NUEVA' ) {
		$query_operacion = " SELECT * from familia_n3 ";
		$query_operacion.= " WHERE UCASE(nombre)='$nombre' and codfamilia='$listafamilias' and codsubfamilia='$subfamilia' and borrado=0 ";

		$rs_operacion=mysql_query($query_operacion);
		if ( mysql_num_rows($rs_operacion)==0 ) {	
			$query_operacion = " INSERT INTO familia_n3 ";
			$query_operacion.= " (cod_familia_n3, codsubfamilia, codfamilia, nombre, borrado) "; 
			$query_operacion.= " VALUES ";					
			$query_operacion.= " ('', '$subfamilia', '$listafamilias', '$nombre', '0')";					
			$rs_operacion=mysql_query($query_operacion);
			
			?> <script language="javascript">
				alert( 'Subfamilia grabada correctamente ...' );
			</script> <?php
			echo "<script>parent.location.href='index.php';</script>";
		} else {
			?> <script language="javascript">
				alert( 'Subfamilia ya existe con ese nombre ...' );
			</script> <?php
		}	
	}	
	
	if ( $parametro=='MODIFICAR' ) {
		$query_operacion = " SELECT * from familia_n3 ";
		$query_operacion.= " WHERE UCASE(nombre)='$nombre' and codfamilia='$listafamilias' and codsubfamilia='$subfamilia' and borrado=0 ";

		$rs_operacion=mysql_query($query_operacion);
		if ( mysql_num_rows($rs_operacion)==0 ) {	
			$query_operacion = " UPDATE familia_n3 ";
			$query_operacion.= " SET codsubfamilia=$subfamilia, codfamilia=$listafamilias, nombre='$nombre' "; 
			$query_operacion.= " WHERE cod_familia_n3=$codsubfam and borrado=0 ";					
			$rs_operacion=mysql_query($query_operacion);
			
			?> <script language="javascript">
				alert( 'Subfamilia actualizada correctamente ...' );
			</script> <?php
			echo "<script>parent.location.href='index.php';</script>";
		} else {
			?> <script language="javascript">
				alert( 'Subfamilia ya existe con ese nombre ...' );
			</script> <?php
		}	
	}	

?>

<html>
	<head></head>
	<body></body>
</html>
