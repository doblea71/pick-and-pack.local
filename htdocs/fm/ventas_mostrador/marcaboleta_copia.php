
<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");		
	
	$codfactura=$_GET["codfactura"];
	$codfacturatmp=$_GET["codfacturatmp"];
	$numboleta=$_GET["numboleta"];
	$fpago=$_GET["fpago"];
		
	// 35 boleta afecta
	// 38 boleta no afecta
	// 39 boleta afecta electronica
		
	$sel_act="UPDATE facturas SET tipodte=35, observacion='boleta', boleta=$numboleta, estado=0  WHERE codfactmp=$codfacturatmp";
	$rs_act=mysql_query($sel_act);

	$sel_act="UPDATE librodiario SET tipodocumento=35, numdoc=$numboleta WHERE codfactmp=$codfacturatmp";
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
		</script>
		<?php
		if ( 1==param( 'imprimeboleta', 'estado' ) ) {
			?><script language="javascript">
				location.href="../fpdf/imprime_boleta_html.php?codfactura=<? echo $codfactura?>";
			</script>
			<?php
		}	
	}	

?>
<html>
	<head>
	</head>
	<body>
	</body>
</html>
