<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 

	$referencia=$_GET["referencia"];
	$consulta="SELECT * FROM articulos WHERE referencia='$referencia' AND borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {
	
		$descripcion=mysql_result($rs_tabla,0,"descripcion");	
		$codarticulo=mysql_result($rs_tabla,0,"codarticulo");	
		$codproveedor1=mysql_result($rs_tabla,0,"codproveedor1");	
	
		$query_stock1 = " SELECT * FROM proveedores WHERE codproveedor=$codproveedor1 AND borrado=0 ";
		$rs_query_stock=mysql_query($query_stock1);
		if ( mysql_num_rows($rs_query_stock) > 0 ) {
			$codproveedor=mysql_result($rs_query_stock,0,"codproveedor");
			$nombre=mysql_result($rs_query_stock,0,"nombre");
		} else {
			$codproveedor=1;
			$nombre="";
		}		
		
		?>
		<script language="javascript">
			parent.document.getElementById("descripcion").value="<? echo $descripcion; ?>";
			parent.document.getElementById("codarticulo").value="<? echo $codarticulo; ?>";
			parent.document.getElementById("codprov").value="<? echo $codproveedor; ?>";
			parent.document.getElementById("proveedor").value="<? echo $nombre; ?>";
		</script>
		<? 
	} else {
		?>
		<script language="javascript">
			parent.document.getElementById("descripcion").value="Articulo no existe...";
			parent.document.getElementById("codarticulo").value=1;
			parent.document.getElementById("codprov").value=1;
			parent.document.getElementById("proveedor").value="";
		</script>
		<? 
	}
?> 
<html>
	<head></head>
	<body></body>
</html>
