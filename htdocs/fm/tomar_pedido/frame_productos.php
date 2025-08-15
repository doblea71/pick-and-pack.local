<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	header('Content-Type: text/html; charset=UTF-8');

	include ("../conectar.php");
	include ("../funciones/trae_parametros.php");		
	require_once '../funciones/PHPPaging.lib.php';		
	
	$busqcaprod=$_POST["busqcaprod"];
	$busqcaproddesc=$_POST["busqcaproddesc"];	
	$bodega=$_POST["bodegap"];	
	$rut_cliente=$_POST["rut_cliente"];	
				
	if ($busqcaproddesc<>"") {
		$busqueda =" SELECT impuesto, calculo, unidades_caja, codarticulo, descripcion, codigobarras, referencia, precio_tienda, precio_iva, precio_pvp, precio_almacen, precio_compra, precio_cataiva, precio_catalogo ";
		$busqueda.=" FROM articulos ";
		$busqueda.=" WHERE borrado=0 AND descripcion like '%".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY referencia ASC "; 
	} else {
		$busqueda =" SELECT impuesto, calculo, unidades_caja, codarticulo, descripcion, codigobarras, referencia, precio_tienda, precio_iva, precio_pvp, precio_almacen, precio_compra, precio_cataiva, precio_catalogo ";
		$busqueda.=" FROM articulos ";
		$busqueda.=" WHERE borrado=0 AND referencia like '".$busqcaprod."%'";
		$busqueda.=" ORDER BY referencia ASC "; 
	}						
							$ventasinstock=param( 'ventasinstock', 'valor' ); 	$muestra_pm_tp=param( 'muestra_pm_tp', 'estado' );	$muestra_pd_tp=param( 'muestra_pd_tp', 'estado' );	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
							
	// Configura 20 resultados por página 
	$paging->porPagina(20);
							
	// Personalizando el título de los links
	$paging->linkTitulo('Página %1$s: Ver registros del %2$s al %3$s (Total: %4$s)');
														
	// Cambiando el texto hacia la primera y última páginas 
	$paging->mostrarPrimera("|<", true); 
	$paging->mostrarUltima(">|", true); 
														
	// Ejecutamos la paginación
	$paging->ejecutar();  
												
	//Devuelve el número total de páginas
	$num_paginas = $paging->numTotalPaginas();

	//Devuelve el número de página actual
	$pagina_actual = $paging->numEstaPagina();

	//Devuelve el número del primer elemento mostrado en la página actual
	$primer_elemento = $paging->numPrimerRegistro();

	//Devuelve el número del último elemento mostrado en la página actual
	$ultimo_elemento = $paging->numUltimoRegistro();

	//Devuelve el número total de registros
	$total_registros = $paging->numTotalRegistros();
							
	//Devuelve el número de registros mostrados en la página actual
	$num_registros_aqui = $paging->numRegistrosMostrados();
	
?>
<html>
	<head>
		<link href="../estilos/tomapedido.css" type="text/css" rel="stylesheet">
 		<meta charset=utf-8">			
		<script language="javascript">
			function pon_prefijo( por_impto, ventasstock, stock, precioc, catxmayor, pref, nombre, precio_neto, precio, referencia, calculo ) {				if ( ( stock > 0 ) || ( stock <= 0 && ventasstock=='SI' ) ) {									parent.document.getElementById("stock_val").value=stock;					parent.document.getElementById("por_impto").value=por_impto;					parent.document.getElementById("busqcaprod").value=referencia;					parent.document.getElementById("codbarras").value=pref;					parent.document.getElementById("codbarrafl").value=pref;
					nueva_descripcion=nombre.replace( "@", '"' );					nueva_descripcion=nueva_descripcion.replace( "¬", "'" );					parent.document.getElementById("descripcion").value=nueva_descripcion;										parent.document.getElementById("descripcion").value=nueva_descripcion;					parent.document.getElementById("busqcaproddesc").value=nueva_descripcion;					parent.document.getElementById("descuento").value=0;					parent.document.getElementById("cantidad").value=1;					if ( parent.document.getElementById("vendedor").value==0 || parent.document.getElementById("vendedor").value=='' ) {						parent.document.getElementById("vendedor").focus();						parent.document.getElementById("vendedor").select();					} else {							parent.document.getElementById("cantidad").focus();						parent.document.getElementById("cantidad").select();					}					parent.document.getElementById("lecturacampo").value=1;					parent.document.getElementById("pcompra").value=precioc;					parent.document.getElementById("calculo").value=calculo;					if ( referencia=='glosa' ) {						parent.document.getElementById("precio").value=0;						parent.document.getElementById("importe").value=0;						parent.llenaglosa();					} else {						tipocli=parent.document.getElementById("tipocli").value;						parent.document.getElementById("precio").value=precio;						parent.document.getElementById("importe").value=precio;						parent.document.getElementById("pre_neto").value=precio_neto;					}													} else {					alert("No hay stock para este producto ...");					parent.document.getElementById("iva").focus();					parent.document.getElementById("codbarras").value='';					parent.document.getElementById("codbarrafl").value='';					parent.document.getElementById("descripcion").value='';					parent.document.getElementById("descuento").value=0;					parent.document.getElementById("cantidad").value=0;					parent.document.getElementById("lecturacampo").value=1;					parent.document.getElementById("pcompra").value=0;					parent.document.getElementById("calculo").value=0;					parent.document.getElementById("precio").value=0;					parent.document.getElementById("importe").value=0;					parent.document.getElementById("pre_neto").value=0;				}				}	
			function CambiaColor(esto,fondo,texto)			{				colorfondo=esto.style.background;				esto.style.background=fondo;				esto.style.color=texto;				return colorfondo;			}			function CambiaColor2(esto,texto)			{
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}			
			
			function ver_foto(refe){
				miPopup = window.open("verfotos.php?refe="+refe,"miwin","width=400,height=380,scrollbars=yes");
				miPopup.focus();
			}			
		
		</script>
	</head>
	<body>
		<div id="listaproductos" align="left">
			<table class="fuente8" width="99%" cellspacing=0 cellpadding=3 border=1 >
				<tr class="cabeceraTabla" >
					<td width="15%"><div align="left">Codigo</div></td>					<td width="55%"><div align="left">Descripcion</div></td>										<? if ( $bodega<>"" ) {						$cons_idcliente =" SELECT codcliente, codcategoria FROM clientes WHERE nif='$rut_cliente' ";						$rs_idcliente=mysql_query($cons_idcliente);										if ( 0 < mysql_num_rows($rs_idcliente) ) { 							$id_cliente=mysql_result($rs_idcliente,0,"codcliente"); 								$tipocli=mysql_result($rs_idcliente,0,"codcategoria"); 						}													if ( $tipocli==2 ) {							$color_letram='white';							$color_fondom='blue';						}						if ( $tipocli==1 ) {							$color_letrad='white';							$color_fondod='blue';						}						if ( $tipocli==3 ) {							$color_letrae='white';							$color_fondoe='blue';						}?>
						<? if ( $muestra_pm_tp==1 ) { ?>
							<td width="5%" style="color:<? echo $color_letram;?>; background-color:<? echo $color_fondom;?>" ><div align="right">MAY</div></td>
						<? } ?>					
						<? if ( $muestra_pd_tp==1 ) { ?>
							<td width="5%" style="color:<? echo $color_letrad;?>; background-color:<? echo $color_fondod;?>" ><div align="right">DET</div></td>
						<? } ?>					
						<? $precio_factura=param( 'precio_facturas', 'estado' ); 
						if ( $precio_factura==1 ) { ?>
							<td width="5%"><div align="right">ULT</div></td>
						<? } ?>					
						
						<? $precio_embalaje=param( 'precio_embalaje', 'estado' ); 
						if ( $precio_embalaje==1 ) { ?>
							<td width="5%" style="color:<? echo $color_letrae;?>; background-color:<? echo $color_fondoe;?>" ><div align="right">EMB</div></td>
						<? } ?>
		
						<?	$tomapedpc=param( 'tomaped_preciocompra', 'estado' ); 
							if ( $tomapedpc==1 ) { ?>
								<td width="5%"><div align="right">PC</div></td>
							<? } 
						?>	
						<td width="5%"><div align="right">CJA</div></td>
						<td width="5%"><div align="right">STK</div></td>
						</tr>				
					<?php

					$contador=0;
					while($datos = $paging->fetchResultado()) { 
					
						$porimpto=$datos['impuesto'];
						if ( $porimpto>0 ) {
							$query_impto="SELECT * FROM articulos_imptos Where cod_sii=$porimpto ";
							$res_imptos=mysql_query($query_impto);
							$porcentaje_impto=mysql_result($res_imptos,0,"porcentaje");
							$reten_impto=mysql_result($res_imptos,0,"retencion");
						} else {
							$porcentaje_impto=0;
							$reten_impto=0;
						}
						
						$carticulo=$datos['codarticulo'];
						$consultas =" SELECT cantidad";
						$consultas.=" FROM stock_productos";
						$consultas.=" WHERE stock_productos.codubicacion=$bodega AND stock_productos.codproducto=$carticulo ";
						$rs_tablas=mysql_query($consultas);				
						if ( 0 < mysql_num_rows($rs_tablas) ) { $stockp=mysql_result($rs_tablas,0,"cantidad"); } else { $stockp=0; }		
						
						$codprod=$datos['referencia'];
						$unidades_caja=$datos['unidades_caja'];
						$precio_compra=$datos['precio_compra'];					
					
						$descripcion_cod=$datos['descripcion'];
						$descripcion_cod=str_replace( '"', "@", $descripcion_cod);
						$descripcion_cod=str_replace( "'", "¬", $descripcion_cod);						
					
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }
						?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							
							<td width="15%" <? if ( $porcentaje_impto>0 ) { echo "class='itemConImptos'"; } ?> >
								<div align="left">
									<a href="#" onClick="ver_foto('<? echo $codprod ?>');" >
										<? echo substr($datos['referencia'],0,10)?>
									</a>
								</div>
							</td>
							
							<td width="55%" <? if ( $porcentaje_impto>0 ) { echo "class='itemConImptos'"; } ?> >
								<div align="left">
									<? if ( $porcentaje_impto>0 ) { 
										echo substr($datos['descripcion'],0,30)." (". number_format( $porcentaje_impto, 0,",",".")."%)";
									} else {
										echo substr($datos['descripcion'],0,30);
									} ?>
								</div>
							</td>
							
							<? if ( $muestra_pm_tp==1 ) { ?>
								<td width="5%">
									<div align="right">
										<a onClick="pon_prefijo( '<?php echo $porcentaje_impto;?>','<?php echo $ventasinstock;?>', '<?php echo $stockp;?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($datos['precio_iva'],2,".","")?>','<?php echo number_format($datos['precio_pvp'],0,"","");?>','<?php echo $datos['referencia'];?>','<?php echo $datos['calculo'];?>')" href="#">
											<? echo number_format( $datos['precio_pvp'] ,0,",",".") ?>
										</a>
									</div>
								</td>
							<? } ?>
							
							<? if ( $muestra_pd_tp==1 ) { ?>
								<td width="5%">
									<div align="right">
										<a onClick="pon_prefijo( '<?php echo $porcentaje_impto;?>','<?php echo $ventasinstock;?>', '<?php echo $stockp;?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($datos['precio_tienda'],2,".","")?>','<?php echo number_format($datos['precio_almacen'],0,"","");?>','<?php echo $datos['referencia'];?>','<?php echo $datos['calculo'];?>')" href="#">
											<? echo number_format( $datos['precio_almacen'] ,0,",",".") ?>
										</a>
									</div>
								</td>
							<? } 
							
							//==================================================================
							// BUSCA ULTIMO PRECIO DEL PRODUCTO VENDIDO AL CLIENTE EN PEDIDOS Y FACTURAS
							//==================================================================							
							$precio_factura=param( 'precio_facturas', 'estado' ); 
							if ( $precio_factura==1 ) { 

								$rut_mostrador=param( 'rut_mostrador', 'valor' );
								if ( $rut_cliente<>$rut_mostrador ) {
							
									$precio_anterior=0;
									$cons_ultimo_precio =" select f.codcliente, f.codpedido, f.fecha, fl.codigo, ar.referencia, fl.cantidad, fl.pre_iva, fl.precio, fl.importe from pedidos f ";
									$cons_ultimo_precio.=" left join pedidolinea fl on f.codpedido=fl.codpedido ";
									$cons_ultimo_precio.=" left join articulos ar on fl.codigo=ar.codarticulo";
									$cons_ultimo_precio.=" where f.borrado=0 and f.codcliente='$id_cliente' and fl.codigo=$carticulo ";
									$cons_ultimo_precio.=" order by f.fecha desc, f.codpedido desc ";
									
									$rs_ulprecio=mysql_query($cons_ultimo_precio);				
									if ( 0 < mysql_num_rows($rs_ulprecio) ) { 
										$precio_anterior=mysql_result($rs_ulprecio,0,"fl.pre_iva");
										$precio_anterior_neto=mysql_result($rs_ulprecio,0,"fl.precio");
									} else {

										$cons_ultimo_precio =" select f.codcliente, f.codfactura, f.fecha, fl.codigo, ar.referencia, fl.cantidad, fl.precio, fl.pre_iva, fl.importe from facturas f";
										$cons_ultimo_precio.=" left join factulinea fl on f.codfactura=fl.codfactura";
										$cons_ultimo_precio.=" left join articulos ar on fl.codigo=ar.codarticulo";
										$cons_ultimo_precio.=" where f.borrado=0 and f.codcliente='$id_cliente' and fl.codigo=$carticulo ";
										$cons_ultimo_precio.=" order by f.fecha desc, f.codfactura desc ";

										$rs_ulprecio=mysql_query($cons_ultimo_precio);				
										if ( 0 < mysql_num_rows($rs_ulprecio) ) { 
											$precio_anterior=mysql_result($rs_ulprecio,0,"fl.pre_iva");
											$precio_anterior_neto=mysql_result($rs_ulprecio,0,"fl.precio");
										} 
									} 
									
								} else {
									$precio_anterior=0;
									$precio_anterior_neto=0;
								}	

								?><td width="5%">
									<div align="right">
										<a onClick="pon_prefijo( '<?php echo $porcentaje_impto;?>','<?php echo $ventasinstock;?>', '<?php echo $stockp;?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($precio_anterior_neto,2,".","")?>','<?php echo number_format($precio_anterior,0,"","");?>','<?php echo $datos['referencia'];?>','<?php echo $datos['calculo'];?>')" href="#">
											<? echo number_format( $precio_anterior,0,",",".") ?>
										</a>
									</div>
								</td><?
							} 
							
							$precio_embalaje=param( 'precio_embalaje', 'estado' ); 
							if ( $precio_embalaje==1 ) { ?>
								<td width="5%">
									<div align="right">
										<a onClick="pon_prefijo( '<?php echo $porcentaje_impto;?>','<?php echo $ventasinstock;?>', '<?php echo $stockp;?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($datos['precio_catalogo'],2,".","")?>','<?php echo number_format($datos['precio_cataiva'],0,"","");?>','<?php echo $datos['referencia'];?>','<?php echo $datos['calculo'];?>')" href="#">
											<? echo number_format( $datos['precio_cataiva'],0,",",".") ?>
										</a>
									</div>
								</td>							
							<? } ?>							
							
							<? $tomapedpc=param( 'tomaped_preciocompra', 'estado' ); 
							if ( $tomapedpc==1 ) { ?>
								<td width="5%"><div align="right"><? echo number_format( $precio_compra ,0,",",".")?></div></td>
							<?	} ?>
							<td width="5%"><div align="right"><? echo $unidades_caja?></div></td>
							<td width="5%">
								<div align="right"><? 
									$valstring = strval($stockp);
									$pos = strpos( $valstring, '.' ); 
									$decimales = substr( $valstring, $pos, 3 );
									if ( $decimales>0 ) { echo number_format($stockp,3,",",".");
									} else { echo number_format($stockp,0,",","."); } ?>
								</div>
							</td>
						</tr>				
						<?php $contador++;												if ( $total_registros==1 ) {							?><script>													//=======================================================================						//      SI HAY SOLO UN PRODUCTO  												//        												//		pon_prefijo( '<?php echo $porcentaje_impto;?>','<?php echo $ventasinstock;?>', '<?php echo $stockp;?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($datos['precio_catalogo'],2,".","")?>','<?php echo number_format($datos['precio_cataiva'],0,"","");?>','<?php echo $datos['referencia'];?>','<?php echo $datos['calculo'];?>');						//								</script><?												}
					} 
				} else {
					?>
						<script>
							alert( "\n\nUsuario no tiene asociada una bodega ...\n\nFavor asigne una bodega al usuario ...\n\n");
						</script>
					<?	
				} ?>
				
			</table>
		</div>
		<iframe id="frame_datos2" name="frame_datos2" width="100%" height="100" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos2" name="frame_datos2"></ilayer>
		</iframe>

	</body>	
</html>	
