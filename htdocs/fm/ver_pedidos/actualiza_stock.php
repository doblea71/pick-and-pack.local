<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	
	$parametro=$_POST["parametro"];
	$registro=$_POST["registro"];
	
	$sel_folios=" SELECT * FROM pedidos WHERE codpedido=$registro ";
	$rs_folios=mysql_query($sel_folios);		
	if ( mysql_num_rows($rs_folios) > 0 ) {		
		$estado=mysql_result($rs_folios,0,"estado");
	}	
		
	if ( $parametro=='resta' ) {

		if ( $estado==1 ) {
		
			$sel_detalle=" SELECT * FROM pedidolinea WHERE codpedido=$registro ";
			$rs_detalle=mysql_query($sel_detalle);		
			$contador=0;
			while ( $contador < mysql_num_rows($rs_detalle) ) {	

				$codigo=mysql_result($rs_detalle,$contador,"codigo");
				$cantidad=mysql_result($rs_detalle,$contador,"cantidad");

				$query_cambia =" UPDATE stock_productos SET cantidad = cantidad - $cantidad WHERE codproducto=$codigo ";
				$rs_query=mysql_query($query_cambia);		
				
				$contador=$contador+1;
			}			
		
			if ( $contador>0 ) {
				$sel_folios=" UPDATE pedidos SET estado=0 WHERE codpedido=$registro ";
				$rs_folios=mysql_query($sel_folios);	

				?><script>
					alert( "Se resto el stock... " );
				</script><?
			}
			
		} else {
			
			?><script>
				alert( "No se puede restar stock dos veces... " );
			</script><?
		}
	
	} 	
	
	if ( $parametro=='suma' ) {
		
		if ( $estado==0 ) {
		
			$sel_detalle=" SELECT * FROM pedidolinea WHERE codpedido=$registro ";
			$rs_detalle=mysql_query($sel_detalle);		
			$contador=0;
			while ( $contador < mysql_num_rows($rs_detalle) ) {	

				$codigo=mysql_result($rs_detalle,$contador,"codigo");
				$cantidad=mysql_result($rs_detalle,$contador,"cantidad");

				$query_cambia =" UPDATE stock_productos SET cantidad=cantidad+$cantidad WHERE codproducto=$codigo ";
				$rs_query=mysql_query($query_cambia);		
				
				$contador=$contador+1;
			}			
		
			if ( $contador>0 ) {
				$sel_folios=" UPDATE pedidos SET estado=1 WHERE codpedido=$registro ";
				$rs_folios=mysql_query($sel_folios);		

				?><script>
					alert( "Se sumo el stock... " );
					window.close();
				</script><?
			}
			
		} else {
			
			?><script>
				alert( "No se puede sumar stock dos veces... " );
			</script><?
		}
		
	} 	
		
?>
