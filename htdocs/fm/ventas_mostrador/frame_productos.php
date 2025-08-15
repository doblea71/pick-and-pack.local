<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	header('Content-type: text/html; charset=utf-8');
	
	include ("../conectar.php");
	require_once '../funciones/PHPPaging.lib.php';		
	include ("../funciones/trae_parametros.php");	
	
	$muestra_pm=param( 'muestra_pm', 'estado' );
	$muestra_pd=param( 'muestra_pd', 'estado' );
	$muestra_pe=param( 'muestra_pe', 'estado' );
	$muestra_pc=param( 'muestra_pc', 'estado' );
	
	$busqcaproddesc=$_POST["busqcaproddesc"];
	$busqcaprod=$_POST["busqcaprod"];
	$tipocli=$_POST["tipocli"];
	$bodega=$_POST["bodegap"];	

	if ($busqcaproddesc<>"") {
		$busqueda =" SELECT impuesto, unidades_caja, codarticulo, descripcion, codigobarras, referencia, precio_tienda, precio_iva, precio_pvp, precio_almacen, precio_compra, precio_cataiva, precio_catalogo ";
		$busqueda.=" FROM articulos ";
		$busqueda.=" WHERE borrado=0 AND descripcion like '%".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY referencia ASC "; 
	} else {
		$busqueda =" SELECT impuesto, unidades_caja, codarticulo, descripcion, codigobarras, referencia, precio_tienda, precio_iva, precio_pvp, precio_almacen, precio_compra, precio_cataiva, precio_catalogo ";
		$busqueda.=" FROM articulos ";
		$busqueda.=" WHERE borrado=0 AND referencia like '%".$busqcaprod."%'";
		$busqueda.=" ORDER BY referencia ASC "; 
	}

	if ( $tipocli==2 ) {
		$color_letram='white';
		$color_fondom='blue';
	}
	if ( $tipocli==1 ) {
		$color_letrad='white';
		$color_fondod='blue';
	}
	if ( $tipocli==3 ) {
		$color_letrae='white';
		$color_fondoe='blue';
	}
	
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
		<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">
        <script language="javascript">
	
			function pon_prefijo( por_impto, precioc, catxmayor, pref, nombre, precio_neto, precio ) {
			
				parent.document.getElementById("por_impto").value=por_impto;
				parent.document.getElementById("codbarras").value=pref;
				
				nueva_descripcion=nombre.replace( "@", '"' );
				nueva_descripcion=nueva_descripcion.replace( "¬", "'" );
				parent.document.getElementById("descripcion").value=nueva_descripcion;				
				
				parent.document.getElementById("cantidad").value=1;
				parent.document.getElementById("cantidad").focus();
				parent.document.getElementById("cantidad").select();
				parent.document.getElementById("lecturacampo").value=1;		
				parent.document.getElementById("pcompra").value=precioc;		
				tipocli=parent.document.getElementById("tipocli").value;
				
				parent.document.getElementById("pre_neto").value=precio_neto;
				parent.document.getElementById("precio").value=precio;
				parent.document.getElementById("importe").value=precio;

			}	
			
			function CambiaColor(esto,fondo,texto)
			{
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto)
			{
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
		<div id="listaproductos" align="center">
			<table class="fuente8" width="99%" cellspacing=0 cellpadding=3 border=1 >
				<tr class="cabeceraTabla" >
					<td width="15%"><div align="left">Codigo</div></td>
					<td width="55%"><div align="left">Descripcion</div></td>
					<? if ( $muestra_pm==1 ) { ?>
						<td width="5%" style="color:<? echo $color_letram;?>; background-color:<? echo $color_fondom;?>" ><div align="right">MAY</div></td>
					<? } ?>
					<? if ( $muestra_pd==1 ) { ?>
						<td width="5%" style="color:<? echo $color_letrad;?>; background-color:<? echo $color_fondod;?>" ><div align="right">DET</div></td>
					<? } ?>
					<? if ( $muestra_pe==1 ) { ?>
						<td width="5%" style="color:<? echo $color_letrae;?>; background-color:<? echo $color_fondoe;?>" ><div align="right">EMB</div></td>
					<? } ?>
					<? if ( $muestra_pc==1 ) { ?>
						<td width="5%"><div align="right">PC</div></td>
					<? } ?>
					<td width="5%"><div align="right">CJA</div></td>
					<td width="5%"><div align="right">STK</div></td>
				</tr>							
				<?php
				
				if ( $bodega<>"" ) {
				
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
					
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } 
						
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
						
						?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="15%" <? if ( $porcentaje_impto>0 ) { echo "class='itemConImptos'"; } ?> >
								<div align="left">
									<a href="#" onClick="ver_foto('<? echo $codprod ?>');" >
										<? echo substr($datos['referencia'],0,13)?>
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
							
							<? if ( $muestra_pm==1 ) { ?>
								<td width="5%">
									<div align="right">
										<a onClick="pon_prefijo('<?php echo $porcentaje_impto;?>','<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($datos['precio_iva'],2,".","");?>','<?php echo number_format($datos['precio_pvp'],0,"","");?>')"; href="#">
											<? echo number_format( $datos['precio_pvp'] ,0,",",".") ?>
										</a>
									</div>
								</td>
							<? } ?>
							<? if ( $muestra_pd==1 ) { ?>
								<td width="5%">
									<div align="right">
										<a onClick="pon_prefijo('<?php echo $porcentaje_impto;?>','<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($datos['precio_tienda'],2,".","");?>','<?php echo number_format($datos['precio_almacen'],0,"","");?>')"; href="#">
											<? echo number_format( $datos['precio_almacen'] ,0,",",".") ?>
										</a>
									</div>
								</td>
							<? } ?>
							<? if ( $muestra_pe==1 ) { ?>
								<td width="5%">
									<div align="right">
										<a onClick="pon_prefijo('<?php echo $porcentaje_impto;?>','<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo $catxmayor?>','<?php echo $datos['codigobarras']?>','<?php echo $descripcion_cod?>','<?php echo number_format($datos['precio_catalogo'],2,".","");?>','<?php echo number_format($datos['precio_cataiva'],0,"","");?>')"; href="#">
											<? echo number_format( $datos['precio_cataiva'] ,0,",",".") ?>
										</a>
									</div>
								</td>
							<? } ?>
							
							<? if ( $muestra_pc==1 ) { ?>
								<td width="5%"><div align="right"><? echo number_format( $precio_compra ,0,",",".")?></div></td>
							<? } ?>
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
						<?php $contador++;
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
