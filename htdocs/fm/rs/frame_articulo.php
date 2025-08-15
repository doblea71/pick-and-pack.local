<?php 
	include ("../conectar.php");

	$codpedido=$_GET["codpedido"];	
	$codarticulo=$_GET["codarticulo"];	
	$codpedidotmp=$_GET["codpedidotmp"];	
	$codfamilia=$_GET["codfamilia"];	
	$entrada=$_GET["entrada"];	
	$codmesa=$_GET["codmesa"];	
	$user_id=$_GET["user_id"];	
	
	$sel_alb =" SELECT * FROM articulos WHERE borrado=0 AND codarticulo=$codarticulo ";
	$rs_alb=mysql_query($sel_alb);
	
	$colorfondo='black';
	$colorletras='white';		
	$tamano_letra_tabla=20;
	$tamano_letra_boton_n=18;	
	$ancho_boton_pro=90;
	$alto_boton_pro=50;	
	
?>
<html>
	<head>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
			function presiona_boton( user_id, codpedido, codpedidotmp, codfamilia, entrada, codmesa ) {
				//alert( "codpedido: "+codpedido+"codpedidotmp:"+codpedidotmp+"codfamilia:"+codfamilia );
				document.getElementById("frame_datos").src="busca_familia.php?codfamilia="+codfamilia+"&user_id="+user_id+"&codmesa="+codmesa+"&entrada="+entrada+"&codpedido="+codpedido+"&codpedidotmp="+codpedidotmp;
			}
			
			function agrega_prod( user_id, codarticulo, codpedido, codpedidotmp, codfamilia, entrada, codmesa ) {
				cantidad=document.getElementById("cantidad").value;
				//alert( "codarticulo :"+codarticulo+ "codpedido: "+codpedido+"codpedidotmp:"+codpedidotmp+"codfamilia:"+codfamilia+"entrada:"+entrada );
				document.getElementById("frame_datos").src="inserta_articulo.php?codfamilia="+codfamilia+"&user_id="+user_id+"&codmesa="+codmesa+"&entrada="+entrada+"&codarticulo="+codarticulo+"&cantidad="+cantidad+"&codpedido="+codpedido+"&codpedidotmp="+codpedidotmp;
			}
			
			function inicio() {
				document.getElementById("importe").value=document.getElementById("cantidad").value * document.getElementById("unitario").value;
				document.getElementById("cantidad").select();
				document.getElementById("cantidad").focus();
			}
	
		</script>
	</head>
	<body onload=inicio(); >
		<div >
			<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1 >
				<? 		
				if ( 0 < mysql_num_rows($rs_alb) ) { ?>
					<tr>
						<td rowspan=2 width="20%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" ><? echo mysql_result($rs_alb,0,'descripcion'); ?></div></td>
						<td width="9%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >CANT</div></td>
						<td width="19%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >UNITARIO</div></td>
						<td width="19%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >IMPORTE</div></td>
						<td width="10%">
							<div align="center" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input id="volver" type="button" onClick='presiona_boton("<? echo $user_id;?>", "<? echo $codpedido;?>", "<? echo $codpedidotmp;?>", "<? echo $codfamilia;?>", "<? echo $entrada;?>", "<? echo $codmesa;?>");' value="Volver" style='width:<? echo $ancho_boton_pro;?>px; height:<? echo $alto_boton_pro;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							</div>
						</td>
					</tr>
					<tr>
						<td width="9%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input OnKeyup="inicio();" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; " id="cantidad" name="cantidad" value=1 size="1" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  >
							</div>
						</td>
						<td width="19%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input readonly style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; " id="unitario" name="unitario" value="<? echo number_format(mysql_result($rs_alb,0,'precio_almacen'),0,"",""); ?>" size="4" maxlength="10" >
							</div>
						</td>
						<td width="19%">
							<div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input readonly style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px;" id="importe" name="importe" value=1 size="4" maxlength="10" >
							</div>
						</td>
						<td>
							<div align="center" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input id="okprod" type="button" onClick='agrega_prod("<? echo $user_id;?>", "<? echo $codarticulo;?>", "<? echo $codpedido;?>", "<? echo $codpedidotmp;?>", "<? echo $codfamilia;?>", "<? echo $entrada;?>", "<? echo $codmesa;?>" );' value="Agregar" style='width:<? echo $ancho_boton_pro;?>px; height:<? echo $alto_boton_pro;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							</div>
						</td>
					</tr>
				<? } ?>
			</table>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
