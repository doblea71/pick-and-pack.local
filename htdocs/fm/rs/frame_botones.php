<?php 
	include ("../conectar.php");
	include ("tamanos2.php");
	
	$user_id=$_GET["user_id"];		
	$codpedido=$_GET["codpedido"];		
	$entrada=$_GET["entrada"];	
	$codmesa=$_GET["codmesa"];	
	if (!isset($entrada)) { 
		$entrada='nuevo';
	}	

?>
<html>
	<head>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
			function carga_pedido( codpedido, entrada, codmesa ) {
				if ( codpedido>0 ) {
					//alert("entrada botones:"+entrada);
					document.getElementById("frame_datos").src="busca_pedido.php?codpedido="+codpedido+"&user_id=<? echo $user_id;?>&entrada="+entrada+"&codmesa="+codmesa;
				} 
				if ( codpedido==-99 ) {
					location.href="rs_salir.php";
				} 
				if ( codpedido==-1 ) {
					location.href="frame_botones.php?codpedido="+codpedido+"&user_id=<? echo $user_id;?>&entrada="+entrada+"&codmesa="+codmesa;
				} 
				if ( codpedido==-2 || codpedido==-3 ) {
					document.getElementById("frame_datos").src="busca_pedido.php?codpedido="+codpedido+"&user_id=<? echo $user_id;?>&entrada="+entrada+"&codmesa="+codmesa;
				} 
				if ( codpedido==-4 ) {
					location.href="frame_botones.php?codpedido="+codpedido+"&user_id=<? echo $user_id;?>&entrada="+entrada+"&codmesa="+codmesa;
				}
				if ( codpedido==-5 ) {
					location.href="frame_botones.php?codpedido="+codpedido+"&user_id=<? echo $user_id;?>&entrada="+entrada+"&codmesa="+codmesa;
				}
			}	
			
			function selecciona_mesa( codmesa, entrada ) {
				document.getElementById("frame_datos").src="busca_pedido.php?codpedido=<? echo $codpedido;?>&user_id=<? echo $user_id;?>&codmesa="+codmesa+"&entrada="+entrada;
			}
		
		</script>
	</head>
	<body>
		<div align="left">
			<?	if ( $entrada=='nuevo' ) { ?>
				<input id="salir" type="button" onClick="carga_pedido( -99, 'salir');" value="SALIR" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<input id="nmesa" type="button" onClick="carga_pedido(  -1, 'nmesa');" value="MESA" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<input id="ndeli" type="button" onClick="carga_pedido(  -2, 'ndeli');" value="DELIVERY" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<input id="nreti" type="button" onClick="carga_pedido(  -3, 'nreti');" value="RETIRA" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<input id="nmodi" type="button" onClick="carga_pedido(  -4, 'nmodi', 0);" value="MODIFICAR" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
			<? } ?>
			<?	if ( $entrada=='nmodi' ) { ?>
				<input id="-1" type="button" onClick="carga_pedido(-5, 'nuevo');" value="SALIR" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<?	if ( $user_id==92 ) {	
					$cons_stock =" SELECT * FROM pedidos WHERE borrado=0 ORDER BY codpedido DESC ";
				} else {	
					$cons_stock =" SELECT * FROM pedidos WHERE borrado=0 AND codvendedor=$user_id ORDER BY codpedido DESC ";
				}
				$rs_cstok=mysql_query($cons_stock);				
				$numproductos=mysql_num_rows($rs_cstok); 
				$contador=0;
				while ( $contador < $numproductos ) { 
				?>
					<input id="<? echo mysql_result($rs_cstok,$contador,codpedido);?>" type="button" onClick="carga_pedido(<? echo mysql_result($rs_cstok,$contador,codpedido);?>, 'nmodi', '<? echo $codmesa;?>' );" value="<? echo mysql_result($rs_cstok,$contador,codpedido)." ".mysql_result($rs_cstok,$contador,observacion);?>" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
					<?
					$contador++;
				} 
			} ?>							
			<?	if ( $entrada=='nmesa' ) { ?>
				<input id="-1" type="button" onClick="carga_pedido(-5, 'nuevo');" value="VOLVER" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<?	
				$cons_stock =" SELECT * FROM rs_mesas WHERE codmozo=$user_id AND estado=0 ";
				$rs_cstok=mysql_query($cons_stock);				
				$numproductos=mysql_num_rows($rs_cstok); 
				$contador=0;
				while ( $contador < $numproductos ) { 
				?>
					<input id="<? echo mysql_result($rs_cstok,$contador,codmesa);?>" type="button" onClick="selecciona_mesa( '<? echo mysql_result($rs_cstok,$contador,codmesa);?>', '<? echo $entrada;?>' );" value="<? echo mysql_result($rs_cstok,$contador,codmesa);?>" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
					<?
					$contador++;
				} 
			} ?>							
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
