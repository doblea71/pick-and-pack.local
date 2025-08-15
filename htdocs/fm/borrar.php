<?php
	include ("conectar.php");
	
	// GUIAS 		
	$sel_tmp="SELECT * FROM albaranes WHERE borrado=1 ";
	$rs_tmp=mysql_query($sel_tmp);
	$contador=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		$codalbaran=mysql_result($rs_tmp,$contador,"codalbaran");
		$sel_borrar="DELETE FROM albalinea WHERE codalbaran=$codalbaran";
		$rs_borrar=mysql_query($sel_borrar);
		$contador++;
	}
	$sel_borrar = " DELETE FROM albaranes WHERE borrado=1 ";
	$rs_borrar=mysql_query($sel_borrar);
	
	
	// FACTURAS		
	$sel_tmp="SELECT * FROM facturas WHERE borrado=1 ";
	$rs_tmp=mysql_query($sel_tmp);
	$contador=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		$codfactura=mysql_result($rs_tmp,$contador,"codfactura");
		$sel_borrar="DELETE FROM factulinea WHERE codfactura=$codfactura";
		$rs_borrar=mysql_query($sel_borrar);
		$contador++;
	}
	$sel_borrar = " DELETE FROM facturas WHERE borrado=1 ";
	$rs_borrar=mysql_query($sel_borrar);	
		
?>