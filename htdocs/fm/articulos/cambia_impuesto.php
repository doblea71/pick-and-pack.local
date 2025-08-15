<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 

	$impuestoc=$_GET["impuestoc"];
	$query_embalaje="SELECT * FROM articulos_imptos WHERE cod_sii=$impuestoc";
	$rs_tabla=mysql_query($query_embalaje);
	if (mysql_num_rows($rs_tabla)>0) {
		$porcentaje=mysql_result($rs_tabla,0,porcentaje); 
		?><script languaje="javascript">
			window.opener.document.getElementById("pro_impto").value="<? echo $porcentaje ?>";
		</script><?
	} else {
		?><script languaje="javascript">
			window.opener.document.getElementById("pro_impto").value=0;
		</script><?
	}
?>
