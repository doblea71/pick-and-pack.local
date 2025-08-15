<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	
	$codfactura=$_GET["codfactura"];
	$numboleta=$_GET["numboleta"];
	$fpago=$_GET["fpago"];
		
	$sel_act="UPDATE facturas SET observacion='boleta', boleta=$numboleta WHERE codfactura=$codfactura";
	$rs_act=mysql_query($sel_act);

	$sel_act="UPDATE numeroboletas SET boleta=$numboleta+1 ";
	$rs_act=mysql_query($sel_act);		

	if ( $fpago==99 ) {
		?><script language="javascript">
			parent.document.getElementById("bcanc").style.visibility = "visible";
			parent.document.getElementById("bcanc").focus();
		</script>
		<?php
	} else {
		?><script language="javascript">
			parent.document.getElementById("bcanc").style.visibility = "visible";
			parent.document.getElementById("bcanc").focus();
			//location.href="../fpdf/imprime_boleta_html.php?codfactura=<? echo $codfactura?>";
		</script>
		<?php
	}	

?>
<html>
	<head>
	</head>
	<body>
	</body>
</html>
