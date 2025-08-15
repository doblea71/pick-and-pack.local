<?php
	include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];	
	$id_usuario=$_GET["id_usuario"];	
	
	$consulta = "Select * from facturas where codfactura=$registro and borrado=0 ";
	$resultado = mysql_query($consulta);
	$numfacturaimpresa=mysql_result($resultado,0,"numfacturaimpresa");
	$boleta=mysql_result($resultado,0,"boleta");
	
	if ( ( $numfacturaimpresa==0 or $numfacturaimpresa=="" ) and ( $boleta==0 )  ) {
		$consulta = "Select * from numeroboletas ";
		$resultado = mysql_query($consulta);
		$boleta=mysql_result($resultado,0,"boleta");

		$sel_act="UPDATE numeroboletas SET boleta=$boleta+1 ";
		$rs_act=mysql_query($sel_act);	
		
		$sel_renum="UPDATE facturas SET boleta=$boleta+1 WHERE codfactura=$registro ";
		$rs_renum=mysql_query($sel_renum);		
	}
	
	?><script language="javascript">
		location.href="../fpdf/imprime_boleta_html.php?codfactura=<? echo $registro?>";
	</script>
	<?php

?>
<html>
	<head></head>
	<body></body>
</html>
