<?php 
	header('Content-type: text/html; charset=utf-8');

	include ("tamanos.php"); 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");	
	
	$codpedidotmp=$_GET["codpedidotmp"];
	$codpro=$_GET["codpro"];
	$ncodigo=$_GET["ncodigo"];
	$parametro=$_GET["parametro"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impr=$_GET["impr"];
		
	$colorfondo='black';
	$colorletras='white';	
	
	$consulta = " SELECT precio_almacen, precio_pvp, precio_catalogo, precio_iva, precio_tienda, precio_cataiva, descripcion, precio_compra, referencia, codproveedor1, codarticulo ";
	if ( $parametro!='B' ) {
		$consulta.= " FROM articulos WHERE referencia='$codpro' AND borrado=0 ";
	}
	if ( $parametro=='B' ) {
		$consulta.= " FROM articulos WHERE codigobarras='$ncodigo' AND borrado=0 ";
	}		
			
	$rs_tabla = mysql_query($consulta);
	if ( mysql_num_rows($rs_tabla)>0 ) {
		$preciodetalle=mysql_result($rs_tabla,0,"precio_almacen");
		$preciodetalle_neto=mysql_result($rs_tabla,0,"precio_tienda");
		
		$preciomayor=mysql_result($rs_tabla,0,"precio_pvp");				
		$preciomayor_neto=mysql_result($rs_tabla,0,"precio_iva");		
		
		$preciocatalogo=mysql_result($rs_tabla,0,"precio_cataiva");	
		$preciocatalogo_neto=mysql_result($rs_tabla,0,"precio_catalogo");	
		
		$descripcion=mysql_result($rs_tabla,0,"descripcion");		
		$codpro=mysql_result($rs_tabla,0,"referencia");				
		$precio_compra=mysql_result($rs_tabla,0,"precio_compra");				
		$codproveedor1=mysql_result($rs_tabla,0,"codproveedor1");				
		$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
			
		$consultaprov = " SELECT nombre FROM proveedores WHERE codproveedor=$codproveedor1 AND borrado=0 ";
		$rs_tabla_pro = mysql_query($consultaprov);
		if ( mysql_num_rows($rs_tabla_pro)>0 ) {
			$nombrepro=mysql_result($rs_tabla_pro,0,"nombre");
		} else {
			$nombrepro="";
		}				
		
		//============================================================================
		// BUSCA ULTIMO PRECIO DEL PRODUCTO VENDIDO AL CLIENTE EN PEDIDOS  Y FACTURAS
		//============================================================================							

		$sel_clie="SELECT observacion FROM pedidostmp WHERE codpedido=$codpedidotmp ";
		$rs_codcli=mysql_query($sel_clie);							

		if ( 0 < mysql_num_rows($rs_codcli) ) {
			$codcliente=trim(mysql_result($rs_codcli,0,"observacion"));	
		}	
		$precio_anterior=0;
		$cons_ultimo_precio =" select f.codcliente, f.codpedido, f.fecha, fl.codigo, ar.referencia, fl.cantidad, fl.pre_iva, fl.precio, fl.importe from pedidos f ";
		$cons_ultimo_precio.=" left join pedidolinea fl on f.codpedido=fl.codpedido ";
		$cons_ultimo_precio.=" left join articulos ar on fl.codigo=ar.codarticulo";
		$cons_ultimo_precio.=" where f.borrado=0 and f.codcliente='$codcliente' and fl.codigo=$codarticulo ";
		$cons_ultimo_precio.=" order by f.fecha desc, f.codpedido desc ";
		$rs_ulprecio=mysql_query($cons_ultimo_precio);				
		if ( 0 < mysql_num_rows($rs_ulprecio) ) { 
			$precio_anterior_neto=mysql_result($rs_ulprecio,0,"fl.precio");
			$precio_anterior=mysql_result($rs_ulprecio,0,"fl.pre_iva");
		} else {
			$cons_ultimo_precio =" select f.codcliente, f.codfactura, f.fecha, fl.codigo, ar.referencia, fl.cantidad, fl.pre_iva, fl.precio, fl.importe from facturas f";
			$cons_ultimo_precio.=" left join factulinea fl on f.codfactura=fl.codfactura";
			$cons_ultimo_precio.=" left join articulos ar on fl.codigo=ar.codarticulo";
			$cons_ultimo_precio.=" where f.borrado=0 and f.codcliente='$codcliente' and fl.codigo=$codarticulo ";
			$cons_ultimo_precio.=" order by f.fecha desc, f.codfactura desc ";
			$rs_ulprecio=mysql_query($cons_ultimo_precio);				
			if ( 0 < mysql_num_rows($rs_ulprecio) ) { 
				$precio_anterior=mysql_result($rs_ulprecio,0,"fl.pre_iva");
				$precio_anterior_neto=mysql_result($rs_ulprecio,0,"fl.precio");
			} 
		} 		
	} else {
		echo "<script>parent.location.href='index.php?codpedidotmp=".$codpedidotmp."&parametro=SI&user_id=".$user_id."&impr=".$impr."';</script>";
	}
	
?>
<html>
	<head>
		<title>Cantidad</title>
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">		
		<meta name="viewport" content="width=device-width">			
		<script language="javascript">

			function cancela()	{
				codpedidotmp=document.formulario.codpedidotmp.value;
				user_id=document.formulario.user_id.value;
				local=document.formulario.local.value;
				impr=document.formulario.impr.value;
				location.href="index.php?codpedidotmp="+codpedidotmp+"&parametro=SI"+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			
			
			function valp(tipop)	{
				cantidad=document.formulario.cantidad.value;
				user_id=document.formulario.user_id.value;
				local=document.formulario.local.value;
				impr=document.formulario.impr.value;
				if ( cantidad<=0 ) {
					inicio();
					alert("Ingrese una cantidad mayor a cero ... "); 
				} else {
					codpedidotmp=document.formulario.codpedidotmp.value;
					codpro=document.formulario.codpro.value;
					cantidad=document.formulario.cantidad.value;
					if (tipop=='D')  { precio=document.formulario.preciodetalle.value; precio_neto=document.formulario.preciodetalle_neto.value; }
					if (tipop=='M')  { precio=document.formulario.preciomayor.value; precio_neto=document.formulario.preciomayor_neto.value; }
					if (tipop=='C')  { precio=document.formulario.preciocatalogo.value; precio_neto=document.formulario.preciocatalogo_neto.value; }
					if (tipop=='U')  { precio=document.formulario.precio_anterior.value; }
					location.href="agregaa.php?codpedidotmp="+codpedidotmp+"&precio_neto="+precio_neto+"&precio="+precio+"&codpro="+codpro+"&cantidad="+cantidad+"&user_id="+user_id+"&local="+local+"&impr="+impr;	
				}	
			}
			
			function inicio()	{
				document.formulario.n0.value=0;	
				document.formulario.n1.value=1;	
				document.formulario.n2.value=2;	
				document.formulario.n3.value=3;	
				document.formulario.n4.value=4;	
				document.formulario.n5.value=5;	
				document.formulario.n6.value=6;	
				document.formulario.n7.value=7;	
				document.formulario.n8.value=8;	
				document.formulario.n9.value=9;	
				document.formulario.pu.value='.';	
				document.getElementById("mensajepedido").innerHTML=document.formulario.cantidad.value;
			}
			
			function numero(dato) {
				var datos=document.formulario.cantidad.value;							
				if ( datos.length<5 ) {
					document.formulario.cantidad.value=datos+dato;	
					document.getElementById("mensajepedido").innerHTML=datos+dato;
				}				
			}			

			function cambia_letras_izquierda() {
				var dato=document.formulario.cantidad.value;		
				var datomu=dato.substr(0,dato.length-1);	
				document.getElementById("mensajepedido").innerHTML=datomu;
				document.formulario.cantidad.value=datomu;
				
			}
				
		</script>
	</head>
	<body onload='inicio();' style="background-color:<? echo $colorfondo;?>" >
		<div id="productos" class="aspectomarco" style="width:100%; height:1400px; background-color:<? echo $colorfondo;?>" >
			<div id="buscaproductos">
			  <form id="formulario" name="formulario" method="post" action="" >				
			    <table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
					<tr>
						<td colspan="3" align="left" ></td>
					</tr>
					<tr>
						<td colspan="3" align="left" ></td>
					</tr>
					<tr>
						<td colspan="3" align="left" >
							<input type="button" onClick="numero(document.formulario.n0.value)" id="n0" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />
							<input type="button" onClick="numero(document.formulario.n1.value)" id="n1" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n2.value)" id="n2" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n3.value)" id="n3" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n4.value)" id="n4" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n5.value)" id="n5" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n6.value)" id="n6" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n7.value)" id="n7" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n8.value)" id="n8" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.n9.value)" id="n9" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(document.formulario.pu.value)" id="pu" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
                        </td>
					</tr>
					<tr style="color:<? echo $colorletras;?>" >
						<td colspan="2" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >Codigo :<? echo $codpro ?></td>
						<td align="left"></td>
					</tr>						
					<tr style="color:<? echo $colorletras;?>">
						<td height="23" colspan="2" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><? echo $descripcion ?></td>
						<td align="left"></td>
					</tr>					
					<tr>
						<td width="2%" height="20px" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px;color:white; background-color:blue">
							<div id="mensajecaja" >
								<span id="mensajepedido" ></span>
							</div>
						</td>						
						<td width="90%" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px; color:<? echo $colorletras;?>">
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="cambia_letras_izquierda();" id="agregap" width="15" height="22" value="   <   " />
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="cancela()" id="buscjava2" width="15" height="22" value=" VOLVER " />
							<? echo "(B".$local.")" ?>
						</td>
						<td width="1%" align="left" >
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' name="cantidad" value='' type="hidden" id="cantidad" size="6" maxlength="6"   onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
						</td>							
						<td width="1%" align="left"></td>
					</tr>
					<tr style="color:<? echo $colorletras;?>">
						<td height="20" width="60%" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; " >
							<a href="#" onClick="valp('M')" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:<? echo $colorletras;?>" >
								<? echo "Mayor"; ?>
							</a>
						</td>
						<td align="left" width="30%" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >
							<? echo "$ ".number_format($preciomayor,0,"",".")." -- $ ".number_format($preciomayor_neto,2,",",".") ?>
						</td>
						<td align="left">&nbsp;</td>
					</tr>
					<tr style="color:<? echo $colorletras;?>">
						<td height="22" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >
						  <a href="#" onClick="valp('D')" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:<? echo $colorletras;?>" ><? echo "Detalle"; ?></a></td>
						  <td align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><? echo "$ ".number_format($preciodetalle,0,"",".")." -- $ ".number_format($preciodetalle_neto,2,",",".") ?></td>
						<td align="left"></td>
					</tr>						
					<tr style="color:<? echo $colorletras;?>">
						<td height="22" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >
						  <a href="#" onClick="valp('C')" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:<? echo $colorletras;?>" ><? echo "Embalaje"; ?> </a></td>
						  <td align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><? echo "$ ".number_format($preciocatalogo,0,"",".")." -- $ ".number_format($preciocatalogo_neto,2,",",".") ?></td>
						<td align="left"></td>
					</tr>
					
					<tr style="color:<? echo $colorletras;?>">
						<td height="22" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >
							<a href="#" onClick="valp('U')" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:<? echo $colorletras;?>" ><? echo "Ultima compra"; ?> </a></td>
							<td align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >

							<? $cambia_preciotab=param( 'cambia_preciotab', 'estado' ); 
							if ( $cambia_preciotab==1 ) { ?>						  
								$ <input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="precio_anterior" type="text" id="precio_anterior" size="7" maxlength="9" value="<? echo $precio_anterior; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
							<? } else { ?>
								$ <input readonly style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="precio_anterior" type="text" id="precio_anterior" size="7" maxlength="9" value="<? echo $precio_anterior; ?>" >
							<? } ?>
						  
						  </td>
						<td align="left"></td>
					</tr>
					
					<tr><td>&nbsp;</td></tr>
					<tr><td>&nbsp;</td></tr>
					<tr><td>&nbsp;</td></tr>
					
					<? $precio_compratpt=param( 'precio_compratpt', 'estado' ); 
					if ( $precio_compratpt==1 ) { ?>
						<tr style="color:<? echo $colorletras;?>">
							<td height="22" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><? echo "PCompra"; ?></td>
							<td align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><? echo "$ ".number_format($precio_compra,0,"",".") ?></td>
							<td align="left"></td>
						</tr>	
					<? } ?>
					<? $ver_proveedor=param( 'ver_proveedor', 'estado' ); 
					if ( $ver_proveedor==1 ) { ?>
						<tr style="color:<? echo $colorletras;?>">
							<td height="22" colspan="2" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><? echo $nombrepro; ?></td>
							<td align="left"></td>
						</tr>						  
					<? } ?>
						  
					<? 
					$contador=0;
					$consulta = " SELECT * ";
					$consulta.= " FROM bodega_usuarios WHERE usuario=$user_id ";
					$rs_tabla = mysql_query($consulta);
					While  ( $contador < mysql_num_rows($rs_tabla) ) {
						$ubicacion=mysql_result($rs_tabla,$contador,"ubicacion");
						
						$consulta_can = " SELECT nombre FROM ubicaciones ";
						$consulta_can.= " WHERE codubicacion=$ubicacion AND borrado=0 ";
						$rs_cant = mysql_query($consulta_can);
						if  ( 0 < mysql_num_rows($rs_cant) ) {
							$nombre=mysql_result($rs_cant,0,"nombre");
						} else {
							$nombre=$ubicacion;
						}
								
						$consulta_can = " SELECT cantidad FROM stock_productos ";
						$consulta_can.= " WHERE codproducto=$codarticulo AND codubicacion=$ubicacion ";
						$rs_cant = mysql_query($consulta_can);
						if  ( 0 < mysql_num_rows($rs_cant) ) {
							$cant=mysql_result($rs_cant,0,"cantidad");
						} else {
							$cant=0;
						}

						?> <tr style="color:<? echo $colorletras;?> ">
				           <td height="22" colspan="2" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:<? echo $colorletras;?>" >
						<?
						echo $ubicacion."-".$nombre."(".$cant.")";
								
						?> </td>
						<td align="left" ></td>
				        </tr>
						<?
								
						$contador=$contador+1;	
					}
				    ?>
					  
					</table>
					<input id="parametro" name="parametro" value='<? echo $parametro ?>' type="hidden">							
					<input id="user_id" name="user_id" value='<? echo $user_id ?>' type="hidden">							
					<input id="local" name="local" value='<? echo $local ?>' type="hidden">							
					<input id="impr" name="impr" value='<? echo $impr ?>' type="hidden">							
					<input id="codpedidotmp" name="codpedidotmp" value='<? echo $codpedidotmp ?>' type="hidden">							
					<input id="codpro" name="codpro" value='<? echo $codpro ?>' type="hidden">							
					<input id="preciomayor" name="preciomayor" value='<? echo $preciomayor ?>' type="hidden">							
					<input id="preciodetalle" name="preciodetalle" value='<? echo $preciodetalle ?>' type="hidden">							
					<input id="preciocatalogo" name="preciocatalogo" value='<? echo $preciocatalogo ?>' type="hidden">	
					<input id="preciodetalle_neto" name="preciodetalle_neto" value='<? echo $preciodetalle_neto ?>' type="hidden">	
					<input id="preciomayor_neto" name="preciomayor_neto" value='<? echo $preciomayor_neto ?>' type="hidden">	
					<input id="preciocatalogo_neto" name="preciocatalogo_neto" value='<? echo $preciocatalogo_neto ?>' type="hidden">	
					<input id="tipobusqueda" name="tipobusqueda" value="C" type="hidden">							
				</form>	
			</div>
		</div>              
	</body>
</html>