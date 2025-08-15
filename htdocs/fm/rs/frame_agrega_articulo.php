<?php 

	include ("../conectar.php");
	include ("tamanos2.php"); 

	$codpedido=$_GET["codpedido"];	
	$codpedidotmp=$_GET["codpedidotmp"];	
	$codarticulo=$_GET["codarticulo"];	
	$cantidad=$_GET["cantidad"];	
	$entrada=$_GET["entrada"];	
	$codmesa=$_GET["codmesa"];	
	$user_id=$_GET["user_id"];	
	
	$sel_articulos =" SELECT * FROM articulos WHERE borrado=0 AND codarticulo='$codarticulo' ";
	$rs_articulos=mysql_query($sel_articulos);	

	$xllegar=mysql_result($rs_articulos,0,"xllegar");

	// RECUPERA PRECIO CON IVA
	$precio_almacen=mysql_result($rs_articulos,0,"precio_almacen");
	$referencia=mysql_result($rs_articulos,0,"referencia");
	$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
	
	// RECUPERA PRECIO NETO
	$precio_neto=mysql_result($rs_articulos,0,"precio_tienda");

	//==========================================================
	//    SE ELIMINAN LOS DECIMALES DE LA MULTIPLICACION DE:
	//    precio neto con decimales * cantidad sin decimales
	//==========================================================
	$importe_iva = number_format( $cantidad * $precio_almacen, 0, "", "" );
	$importe = number_format( $cantidad * $precio_neto, 0, "", "" );

	//==========================================================
	//    BUSCA IMPUESTO
	//==========================================================
	$impuesto=mysql_result($rs_articulos,0,"impuesto");
	if ( $impuesto>0 ) {
		$sel_articulos="SELECT * FROM articulos_imptos WHERE cod_sii=$impuesto ";
		$rs_articulos=mysql_query($sel_articulos);		
		$porcentaje=mysql_result($rs_articulos,0,"porcentaje");
		$retencion=mysql_result($rs_articulos,0,"retencion");
	} else {
		$porcentaje=0;
		$retencion=0;
	}	
	
	$sel_insert = " INSERT INTO pedidoslineatmp ";
	$sel_insert.= " ( codpedido, numlinea, codigo, codfamilia, pre_iva, precio, importe, cantidad, importe_iva, cod_impto, por_impto, ret_impto ) ";
	$sel_insert.= " VALUES ";
	$sel_insert.= " ( '$codpedidotmp', '', '$codarticulo', '$codfamilia', '$precio_almacen', '$precio_neto', '$importe', $cantidad, $importe_iva, $impuesto, $porcentaje, $retencion ) ";
	$rs_insert=mysql_query($sel_insert);	
	
	//=============================================================================
	//    SI ES UN COMBO DE PRODUCTOS SE DETALLAN LOS PRODUCTOS EN COMBO
	//=============================================================================
	if ( $xllegar==1 ) {
	
		$sel_articulos =" SELECT * FROM articulos_combos WHERE habilita=1 AND codcombo='$codarticulo' ";
		$rs_combos=mysql_query($sel_articulos);	
			
		$con_cant=0;
		while ( $con_cant < $cantidad ) { 
			
			$contador=0;
			while ( $contador < mysql_num_rows($rs_combos) ) { 
					
				$codarticulo=mysql_result($rs_combos,$contador,"referencia");
				
				$sel_articulos =" SELECT * FROM articulos WHERE borrado=0 AND codarticulo='$codarticulo' ";
				$rs_articulos=mysql_query($sel_articulos);	

				// RECUPERA PRECIO CON IVA
				$precio_almacen=mysql_result($rs_articulos,0,"precio_almacen");
				$referencia=mysql_result($rs_articulos,0,"referencia");
				$codfamilia=mysql_result($rs_articulos,0,"codfamilia");
					
				// RECUPERA PRECIO NETO
				$precio_neto=mysql_result($rs_articulos,0,"precio_tienda");

				//==========================================================
				//    SE ELIMINAN LOS DECIMALES DE LA MULTIPLICACION DE:
				//    precio neto con decimales * cantidad sin decimales
				//==========================================================
				$importe_iva = number_format( 1 * $precio_almacen, 0, "", "" );
				$importe = number_format( 1 * $precio_neto, 0, "", "" );

				//==========================================================
				//    BUSCA IMPUESTO
				//==========================================================
				$impuesto=mysql_result($rs_articulos,0,"impuesto");
				if ( $impuesto>0 ) {
					$sel_articulos="SELECT * FROM articulos_imptos WHERE cod_sii=$impuesto ";
					$rs_articulos=mysql_query($sel_articulos);		
					$porcentaje=mysql_result($rs_articulos,0,"porcentaje");
					$retencion=mysql_result($rs_articulos,0,"retencion");
				} else {
					$porcentaje=0;
					$retencion=0;
				}	
					
				//==============================================================
				//    SE AGREGA REGISTRO CON GLOSA=2 ES PRODUCTO DE UN COMBO
				//==============================================================
				$sel_insert = " INSERT INTO pedidoslineatmp ";
				$sel_insert.= " ( codpedido, numlinea, codigo, codfamilia, pre_iva, precio, importe, cantidad, importe_iva, cod_impto, por_impto, ret_impto, glosa ) ";
				$sel_insert.= " VALUES ";
				$sel_insert.= " ( '$codpedidotmp', '', '$codarticulo', '$codfamilia', '$precio_almacen', '$precio_neto', '$importe', 1, $importe_iva, $impuesto, $porcentaje, $retencion, '2' ) ";
				$rs_insert=mysql_query($sel_insert);	

				$contador=$contador+1;
			}
			$con_cant=$con_cant+1;	
		}
	}
	
?>
<html>
	<head>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
			function presiona_boton( codfamilia ) {
				if ( codfamilia>0 ) {
					user_id=document.getElementById("user_id").value;
					codmesa=document.getElementById("codmesa").value;
					entrada=document.getElementById("entrada").value;
					codpedido=document.getElementById("codpedido").value;
					codpedidotmp=document.getElementById("codpedidotmp").value;
					document.getElementById("frame_datos").src="busca_familia.php?codfamilia="+codfamilia+"&user_id="+user_id+"&codmesa="+codmesa+"&entrada="+entrada+"&codpedido="+codpedido+"&codpedidotmp="+codpedidotmp;
				} 
				if ( codfamilia==-1 ) {
					var r = confirm( "Perderá los datos ingresados ...\n\nPara guardar presione CANCELAR y luego boton GUARDAR ..." );
					if (r == true) {
						parent.inicio();					
					}
				}
			}
			
			function guardap() {
				user_id=document.getElementById("user_id").value;
				codmesa=document.getElementById("codmesa").value;
				entrada=document.getElementById("entrada").value;
				codpedido=document.getElementById("codpedido").value;
				codpedidotmp=document.getElementById("codpedidotmp").value;
				location.href="guardar_pedido.php?codpedidotmp="+codpedidotmp+"&codmesa="+codmesa+"&codpedido="+codpedido+"&entrada="+entrada+"&user_id="+user_id+"&local=1&impr=1";		
			}				
			
			function inicio( codpedidotmp, codpedido, codmesa, entrada ) {
				//alert("Entrada frame agrega articulos: <? echo $entrada;?>");
				parent.muestra_detalle(codpedidotmp, codpedido, codmesa, entrada );
			}
		
		</script>
	</head>
	<body onload='inicio( "<? echo $codpedidotmp;?>", "<? echo $codpedido;?>", "<? echo $codmesa;?>", "<? echo $entrada;?>" );' >
		<div align="left"  >
			<input id="pedidos" type="button" onClick="presiona_boton(-1)" value="SALIR" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
			<input id="guardar" type="button" onClick="guardap()" value='<? echo "GUARDAR"; ?>' style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
			<?						
			$cons_stock =" SELECT * FROM familias WHERE borrado=0 ORDER BY nombre ASC ";
			$rs_cstok=mysql_query($cons_stock);				
			$numproductos=mysql_num_rows($rs_cstok); 
			$contador=0;
			while ( $contador < $numproductos ) { 
			
				$nombre_familia=mysql_result($rs_cstok,$contador,nombre);
				$numblan=substr_count($nombre_familia, ' ');
				$partes=split( ' ', $nombre_familia, $numblan+1 );
				$texto_boton='';
				for ( $i=0; $i<=$numblan; $i++ ) {
					$texto_boton=$texto_boton.$partes[$i];
					if ( $i<$numblan ) { $texto_boton=$texto_boton."\n"; }
				}
				$texto_boton=$nombre_familia;
			
			?>
				<input id="<? echo mysql_result($rs_cstok,$contador,codfamilia);?>" type="button" onClick="presiona_boton(<? echo mysql_result($rs_cstok,$contador,codfamilia);?>);" value="<? echo $texto_boton;?>" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
				<?
				$contador++;
			} ?>							
		</div>
		<input id="user_id" name="user_id" value="<? echo $user_id?>" type="hidden" >						
		<input id="codmesa" name="codmesa" value="<? echo $codmesa?>" type="hidden" >						
		<input id="entrada" name="entrada" value="<? echo $entrada?>" type="hidden" >						
		<input id="codpedido" name="codpedido" value="<? echo $codpedido?>" type="hidden" >						
		<input id="codpedidotmp" name="codpedidotmp" value="<? echo $codpedidotmp?>" type="hidden" >						
		<iframe id="frame_datos" name="frame_datos" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>	
</html>	
