<? 
	header('Content-type: text/html; charset=utf-8');
	
	include ("../conectar.php"); 

	$rut_cli=$_GET["rut_cli"];
	
	$query_tmp="SELECT * FROM clientes WHERE nif='$rut_cli' AND borrado=0";
	$rs_tmp=mysql_query($query_tmp);
			
	if ( 0 < mysql_num_rows($rs_tmp) ) {
		$nombre=mysql_result($rs_tmp,0,"nombre");
		?><script language="javascript">
			parent.document.getElementById("rsocial").value="<? echo $nombre?>";
			parent.document.getElementById("numdoc").focus();
			parent.document.getElementById("numdoc").select();
		</script><?	
	} else {
		$nombre='';
		?><script language="javascript">
			parent.document.getElementById("rsocial").value="<? echo $nombre?>";
			parent.document.getElementById("rsocial").focus();
			parent.document.getElementById("rsocial").select();
		</script><?	
	} 
		
?>
	
