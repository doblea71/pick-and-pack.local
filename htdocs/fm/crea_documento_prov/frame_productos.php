<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//===================================================================================================
	
	include ("../conectar.php");
	require_once '../funciones/PHPPaging.lib.php';		
	
	$busqcaproddesc=$_POST["busqcaproddesc"];
	$busqcaprod=$_POST["busqcaprod"];
	$tipocli=$_POST["tipocli"];
	$codprov=$_POST["codprov"];
	$bodega=$_POST["bodegap"];
	
	if ($busqcaproddesc<>"") {
		$busqueda =" SELECT a.margen_detalle, a.margen_mayor, a.margen_embalaje, a.codarticulo, a.descripcion, a.codigobarras, a.referencia, a.precio_tienda, a.precio_iva, a.precio_pvp, a.precio_almacen, a.precio_compra, a.precio_cataiva, ";
		$busqueda.=" a.codproveedor1, p.nif ";
		$busqueda.=" FROM articulos a ";
		$busqueda.=" LEFT JOIN proveedores p ON p.codproveedor=a.codproveedor1 ";
		$busqueda.=" WHERE a.borrado=0 AND p.codproveedor=$codprov AND a.descripcion like '".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY a.referencia ASC "; 
	} else {
		$busqueda =" SELECT a.margen_detalle, a.margen_mayor, a.margen_embalaje, a.codarticulo, a.descripcion, a.codigobarras, a.referencia, a.precio_tienda, a.precio_iva, a.precio_pvp, a.precio_almacen, a.precio_compra, a.precio_cataiva, ";
		$busqueda.=" a.codproveedor1, p.nif ";
		$busqueda.=" FROM articulos a ";
		$busqueda.=" LEFT JOIN proveedores p ON p.codproveedor=a.codproveedor1 ";
		$busqueda.=" WHERE a.borrado=0 AND p.codproveedor=$codprov AND a.referencia like '".$busqcaprod."%'";
		$busqueda.=" ORDER BY a.referencia ASC "; 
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
	
			function pon_prefijo( rut_prov, margen_detalle, margen_mayor, margen_embalaje, precioc, preciocata, preciomay, pref, nombre, preciod, precio ) {
			
				if ( rut_prov!=parent.document.formulario.arut.value ) {
					parent.document.getElementById("precio").value="";
					parent.document.getElementById("importe").value="";
					parent.document.getElementById("cantidad").value="";
					parent.document.getElementById("descuento").value="";
					parent.document.getElementById("descripcion").value="";
					parent.document.getElementById("codbarras").value="";
					
					parent.document.getElementById("margendetalle").value="";
					parent.document.getElementById("margenmayor").value="";
					parent.document.getElementById("margenembalaje").value="";
					parent.document.getElementById("detconiva").value="";
					parent.document.getElementById("mayconiva").value="";
					parent.document.getElementById("embconiva").value="";
					alert( " Este producto es de otro proveedor, favor ingresar producto ..." );
				} else {
					parent.document.getElementById("codbarras").value=pref;
					parent.document.getElementById("descripcion").value=nombre;
					
					parent.document.getElementById("cantidad").value=1;
					parent.document.getElementById("cantidad").focus();
					parent.document.getElementById("cantidad").select();
					parent.document.getElementById("lecturacampo").value=1;		
					parent.document.getElementById("pcompra").value=precioc;		
					tipocli=parent.document.getElementById("tipocli").value;
					
					parent.document.getElementById("precio").value=precioc;
					parent.document.getElementById("importe").value=precioc;
					
					parent.document.getElementById("detconiva").value=preciod;
					parent.document.getElementById("mayconiva").value=preciomay;
					parent.document.getElementById("embconiva").value=preciocata;
					
					parent.document.getElementById("margendetalle").value=margen_detalle;
					parent.document.getElementById("margenmayor").value=margen_mayor;
					parent.document.getElementById("margenembalaje").value=margen_embalaje;
					
				}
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
					<td width="5%"><div align="right">DET</div></td>
					<td width="5%"><div align="right">MAY</div></td>
					<td width="5%"><div align="right">EMB</div></td>					
					<td width="5%"><div align="right">STK</div></td>
				</tr>							
				<?php
				
				if ( $bodega<>"" ) {
				
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } 
						
						$carticulo=$datos['codarticulo'];
						$consultas =" SELECT cantidad";
						$consultas.=" FROM stock_productos";
						$consultas.=" WHERE stock_productos.codubicacion=$bodega AND stock_productos.codproducto=$carticulo ";
						$rs_tablas=mysql_query($consultas);				
						if ( 0 < mysql_num_rows($rs_tablas) ) { $stockp=mysql_result($rs_tablas,0,"cantidad"); } else { $stockp=0; }		
						
						$codprod=$datos['referencia'];
						
						?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="15%">
								<div align="left">
									<a href="#" onClick="ver_foto('<? echo $codprod ?>');" >
										<? echo substr($datos['referencia'],0,13) ?>
									</a>
								</div>
							</td>
							
							<td width="55%"><div align="left"><? echo substr($datos['descripcion'],0,30)?></div></td>
							
							<td width="5%">
								<div align="right">
									<a onClick="pon_prefijo('<?php echo $datos['nif']; ?>','<?php echo $datos['margen_detalle']?>','<?php echo $datos['margen_mayor']?>', '<?php echo $datos['margen_embalaje']?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo number_format($datos['precio_cataiva'],0,"","")?>','<?php echo number_format($datos['precio_pvp'],0,"","")?>','<?php echo $datos['codigobarras']?>','<?php echo $datos['descripcion']?>','<?php echo number_format($datos['precio_almacen'],0,"","");?>','<?php echo number_format($datos['precio_almacen'],0,"","");?>')"; href="#">
										<? echo number_format( $datos['precio_almacen'] ,0,",",".") ?>
									</a>
								</div>
							</td>

							<td width="5%">
								<div align="right">
									<a onClick="pon_prefijo('<?php echo $datos['nif']; ?>','<?php echo $datos['margen_detalle']?>','<?php echo $datos['margen_mayor']?>', '<?php echo $datos['margen_embalaje']?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo number_format($datos['precio_cataiva'],0,"","")?>','<?php echo number_format($datos['precio_pvp'],0,"","")?>','<?php echo $datos['codigobarras']?>','<?php echo $datos['descripcion']?>','<?php echo number_format($datos['precio_almacen'],0,"","");?>','<?php echo number_format($datos['precio_pvp'],0,"","");?>')"; href="#">
										<? echo number_format( $datos['precio_pvp'] ,0,",",".") ?>
									</a>
								</div>
							</td>

							<td width="5%">
								<div align="right">
									<a onClick="pon_prefijo('<?php echo $datos['nif']; ?>','<?php echo $datos['margen_detalle']?>','<?php echo $datos['margen_mayor']?>', '<?php echo $datos['margen_embalaje']?>', '<?php echo number_format($datos['precio_compra'],0,"","");?>','<?php echo number_format($datos['precio_cataiva'],0,"","")?>','<?php echo number_format($datos['precio_pvp'],0,"","")?>','<?php echo $datos['codigobarras']?>','<?php echo $datos['descripcion']?>','<?php echo number_format($datos['precio_almacen'],0,"","");?>','<?php echo number_format($datos['precio_cataiva'],0,"","");?>')"; href="#">
										<? echo number_format( $datos['precio_cataiva'] ,0,",",".") ?>
									</a>
								</div>
							</td>
							
							<td width="5%"><div align="right"><? echo $stockp?></div></td>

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
