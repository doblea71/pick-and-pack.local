<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 	
	$codpedidotmp=$_GET["codpedidotmp"];
	$numlinea=$_GET["numlinea"];
	$marca=$_GET["marca"];
	$codpedori=$_GET["codpedori"];
	$codmesa=$_GET["codmesa"];
	$entrada=$_GET["entrada"];

	$busqueda="SELECT * FROM pedidoslineatmp WHERE codpedido='$codpedidotmp' AND numlinea='$numlinea' ";
	$rs_art=mysql_query($busqueda);	
	if ( 0 < mysql_num_rows($rs_art) )  {    
		$glosa=mysql_result($rs_art,0,"glosa");
	}
	
	if ( $marca==1 AND $glosa=='2' ) {
		$marca=3;
	}
	if ( $marca==0 AND $glosa=='3' ) {
		$marca=2;
	}
	
	$sel_act=" UPDATE pedidoslineatmp SET glosa='$marca' WHERE codpedido='$codpedidotmp' AND numlinea='$numlinea' ";
	$rs_act=mysql_query($sel_act);	
	
	//===========================================
	//           SUMA EL TOTAL PEDIDO
	//===========================================
	$busqueda="SELECT * FROM pedidoslineatmp WHERE codpedido='$codpedidotmp' ";
	$rs_art=mysql_query($busqueda);	$cuenta=0; $total=0;
	while( $cuenta < mysql_num_rows($rs_art) )  {
		$importe=mysql_result($rs_art,$cuenta,"importe_iva");
		$glosa=mysql_result($rs_art,$cuenta,"glosa");
		if ( $glosa==0 OR $glosa=='' ) {
			$total=$total+$importe;
		}
		if ( $glosa=='3' ) {
			$total=$total-$importe;
		}
		$cuenta++;
	}
	//$total=number_format($total,0,"",".");
	
	echo '<script> parent.document.getElementById("totalp").value='.$total.' </script>';

?>
