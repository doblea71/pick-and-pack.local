<? 
	header('Content-type: text/html; charset=utf-8');
	
	include ("../conectar.php"); 

	$folionuevo=$_GET["folionuevo"];
	$folioactual=$_GET["folioactual"];
	$registro=$_GET["registro"];
	
	$query="SELECT * FROM facturas WHERE codfactura<>$registro AND boleta=$folionuevo AND tipodte=35 and borrado=0 ";
	$rs_tmp=mysql_query($query);
			
	if ( 0 < mysql_num_rows($rs_tmp) ) {
		$codfactura=mysql_result($rs_tmp,0,"codfactura");
		?><script language="javascript">
			//parent.document.getElementById("texto_sal").value="Folio usado ID:<? echo $codfactura;?>";
			//parent.document.getElementById("texto_sal").focus();
			alert("Folio usado ID:<? echo $codfactura;?>");
		</script><?
	} else {
		?><script language="javascript">
			//parent.document.getElementById("texto_sal").value="Folio disponible";
			//parent.document.getElementById("texto_sal").focus();
			alert("Folio disponible...");
		</script><?
	}
		
?>
	
