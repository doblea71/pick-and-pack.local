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
		$estado="Folio ocupado por ID: ".$codfactura.", ";			
	} else {
		$estado="Folio disponible, ";			
	}
	
	?><script language="javascript">
		if ( confirm("<? echo $estado;?> confirma cambio?...") ) {
			<? 
			// ACTUALIZA FOLIOS DE BOLETAS
			$query="UPDATE facturas SET boleta=$folionuevo WHERE codfactura=$registro AND boleta=$folioactual AND tipodte=35 and borrado=0 ";
			$rs_tmp=mysql_query($query);

			// ACTUALIZA FOLIOS DE BOLETAS EN LIBRO DIARIO
			$query="UPDATE librodiario SET numdoc=$folionuevo WHERE coddocumento=$registro AND numdoc=$folioactual AND tipodocumento=35 ";
			$rs_tmp=mysql_query($query);
			?>			
		}
	</script><?
	
?>
	
