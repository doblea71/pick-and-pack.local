<?php 
	include ("../conectar.php");
	include ("tamanos2.php"); 

	$codfamilia=$_GET["codfamilia"];	
	$codpedido=$_GET["codpedido"];	
	$codpedidotmp=$_GET["codpedidotmp"];	
	$entrada=$_GET["entrada"];	
	$codmesa=$_GET["codmesa"];	
	$user_id=$_GET["user_id"];	

?>
<html>
	<head>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
			function presiona_boton( codarticulo ) {
				if ( codarticulo>0 ) {
					document.getElementById("frame_datos").src="busca_producto.php?codarticulo="+codarticulo+"&codmesa=<? echo $codmesa;?>&user_id=<? echo $user_id;?>&codpedido=<? echo $codpedido;?>&codpedidotmp=<? echo $codpedidotmp;?>&codfamilia=<? echo $codfamilia;?>&entrada=<? echo $entrada;?>";
				} else {
				
				//alert("codpedido=<? echo $codpedido;?>&codmesa=<? echo $codmesa;?>&codpedidotmp=<? echo $codpedidotmp;?>&entrada=<? echo $entrada;?>");
					document.getElementById("frame_datos").src="busca_pedido.php?codpedido=<? echo $codpedido;?>&codmesa=<? echo $codmesa;?>&user_id=<? echo $user_id;?>&codpedidotmp=<? echo $codpedidotmp;?>&entrada=<? echo $entrada;?>";
				}
			}
			
			function inicio( codpedidotmp ) {
				//alert("det familia Entrada codpedidotmp : <? echo $codpedidotmp;?>");
				//parent.document.getElementById("totalp").value="SubFamilia";
			}
		
		</script>
	</head>
	<body onload=inicio("<? echo $codpedidotmp;?>"); >
		<div align="left"  >
			<input id="-1" type="button" onClick="presiona_boton(-1)" value="VOLVER" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
			<?						
			$cons_stock =" SELECT * FROM articulos WHERE borrado=0 AND codfamilia=$codfamilia ORDER BY referencia ASC ";
			$rs_cstok=mysql_query($cons_stock);				
			$numproductos=mysql_num_rows($rs_cstok); 
			$contador=0;
			while ( $contador < $numproductos ) { 
			?>
				<input id="<? echo mysql_result($rs_cstok,$contador,codarticulo);?>" type="button" onClick="presiona_boton(<? echo mysql_result($rs_cstok,$contador,codarticulo);?>);" value="<? echo mysql_result($rs_cstok,$contador,referencia)." ".number_format(mysql_result($rs_cstok,$contador,precio_almacen),0,",",".");?>" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<?
				$contador++;
			} ?>							
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
