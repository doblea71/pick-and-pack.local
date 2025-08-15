<? 
	include ("../conectar.php");	

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];

	$query="SELECT * FROM sii_envio_compras WHERE id=$registro ";
	$rs_query=mysql_query($query);
	if ( mysql_num_rows($rs_query) > 0 ) {	
		$nombre=mysql_result($rs_query,0,"nombre");
		$archivo=$nombre.'_firmado.xml';
		$directorio='C:\xampplite\htdocs\fm\xml_dte\libros\\';
		$completo=$directorio.$archivo;
		header("Content-type: application/octet-stream");
		header("Content-Disposition: attachment; filename=$completo");
		$fp=fopen("$completo", "r");
		fpassthru($fp);
	}
	
?>