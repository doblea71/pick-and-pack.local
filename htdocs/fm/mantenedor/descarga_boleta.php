<? 
	include ("../conectar.php");	

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];

	$pat=$_SERVER['DOCUMENT_ROOT'];
	
	$query="SELECT * FROM sii_consulta_boletas WHERE id=$registro ";
	$rs_query=mysql_query($query);
	if ( mysql_num_rows($rs_query) > 0 ) {	
		$nombre_archivo=mysql_result($rs_query,0,"nombre_archivo");
		//$directorio='C:\xampplite\htdocs\fm\xml_dte\boletas\\';
		$directorio=$pat.'/fmas/boletas/';
		$completo=$directorio.$nombre_archivo;
		header("Content-type: application/octet-stream");
		header("Content-Disposition: attachment; filename=$nombre_archivo");
		$fp=fopen("$completo", "r");
		fpassthru($fp);
	}
	
?>