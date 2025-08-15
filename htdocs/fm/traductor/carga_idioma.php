<?php 
	header('Content-Type: text/html; charset=UTF-8');
	include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];	

	$query_tmp = "SELECT * FROM idioma WHERE estado=1 ";
	$rs_tmp=mysql_query($query_tmp);
	
	if ( 0 < mysql_num_rows($rs_tmp)) {
		$idioma=mysql_result($rs_tmp,0,"idioma");
		$descripcion=mysql_result($rs_tmp,0,"descripcion");
		
		$query_tmp = "UPDATE jos_menu m ";
		$query_tmp.= "INNER JOIN traductor t ";
		$query_tmp.= "ON m.menutype=t.menu and m.alias=t.alias and $idioma=t.cod_idioma ";
		$query_tmp.= "and m.menutype='facturacion-web' ";
		$query_tmp.= "and m.published=1 ";
		$query_tmp.= "SET m.name = t.texto ";		
		$rs_tmp=mysql_query($query_tmp);
			
		?><script>
			alert( "Se ha cambiado el idioma a <? echo $descripcion; ?> "); 
			location.href='../../fm.php?p=44'; 
		</script><?			
	
	}
?>
<html>
	<head>
		<meta charset=utf-8">	
	</head>
	<body></body>
</html>