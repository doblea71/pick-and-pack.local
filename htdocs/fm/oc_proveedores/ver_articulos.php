<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php'; 	
	
	$arut=$_GET["arut"];		
	
	$cadena_busqueda=$_GET["cadena_busqueda"];		
	
	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		
		$familia=$array_cadena_busqueda[1];		
		$codsubfamilia=$array_cadena_busqueda[2];		
		$referencia=$array_cadena_busqueda[3];	
		$descripcion=$array_cadena_busqueda[4];		
		$codproveedor=$array_cadena_busqueda[5];	
	} else {	
		$familia=0;		
		$codsubfamilia=0;		
		$referencia="";	
		$descripcion="";		
		$codproveedor=0;	
	}	

	$where="1=1";	
	if ($familia<>0) { $where.=" AND articulos.codfamilia='$familia'"; }
	if ($codsubfamilia<>0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }
	if ($referencia<>"") { $where.=" AND referencia like '%$referencia%'"; }
	if ($descripcion<>"") { $where.=" AND descripcion like '%$descripcion%'"; }
	if ($codproveedor<>0) { $where.=" AND codproveedor1='$codproveedor'"; }
	if ($arut<>"") { $where.=" AND proveedores.nif='$arut'"; }
	
	$where.=" ORDER BY articulos.referencia ASC";
	$busqueda =" SELECT proveedores.nombre as pronom, articulos.*,familias.nombre as nombrefamilia, subfamilias.nombre as subnombre FROM articulos ";
	$busqueda.=" LEFT join familias ON articulos.codfamilia=familias.codfamilia ";
	$busqueda.=" LEFT join proveedores ON articulos.codproveedor1=proveedores.codproveedor ";
	$busqueda.=" LEFT join subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia ";
	$busqueda.=" WHERE articulos.borrado=0 AND ".$where;
			
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina(10);
		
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
		<title>Buscador de PRODUCTOS</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script>
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}

			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				var arut=document.getElementById("arut").value;
				miPopup = window.open( "ver_articulos.php?arut=" + arut + "&cadena_busqueda=" + cadena_busqueda, "miwin","width=700,height=600,scrollbars=yes");
			}
			
			function hacer_cadena_busqueda() {
				cadena = "~";
				cadena = cadena + document.getElementById("cmbfamilia").value + "~";
				cadena = cadena + document.getElementById("subfamilias").value + "~";
				cadena = cadena + document.getElementById("referencia").value + "~";
				cadena = cadena + document.getElementById("descripcion").value + "~";
				cadena = cadena + document.getElementById("codproveedor").value + "~";
				return cadena;
			}			
			
			function limpiar() {
				document.getElementById("referencia").value="";
				document.getElementById("descripcion").value="";			
				document.getElementById("cmbfamilia").value=0;				
				document.getElementById("subfamilias").value=0;	
				document.getElementById("codproveedor").value=0;	
				document.getElementById("codproveedor").focus();
				buscar();
			}			
			
			function pon_prefijo(pref,nombre,precio) {
				parent.opener.document.formulario_lineas.referencia.value=pref;
				parent.opener.document.formulario_lineas.descripcion.value=nombre;
				parent.opener.document.formulario_lineas.precio.value=precio;
				parent.opener.document.formulario_lineas.cantidad.value=1;
				parent.opener.document.formulario_lineas.cantidad.focus();	
				parent.opener.document.formulario_lineas.cantidad.select();		
				parent.window.close();
			}
			
			function CambiaColor(esto,fondo,texto) {
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto) {
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}			
			
			
		</script>
	</head>

	<body>
		<div class="header" id="tituloForm2" >BUSCAR PRODUCTOS</div>
		<form name="form1" id="form1" method="post" >
		
			<div id="frmBusqueda2" align="center">
				<div align="center">
					<table width="95%" height="93" align="center" class="fuente8">
						<tr>
							<td height="26">&nbsp;</td>
							<td>Proveedor :</td>
							<td>
							<?php
								$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY nombre ASC";
								$res_proveedores=mysql_query($query_proveedores);
								$contador=0;
							?>	
							<select id="codproveedor" name="codproveedor" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione el Proveedor</option>
								<?php
								while ($contador < mysql_num_rows($res_proveedores)) { ?>
									<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>" <?php if ( mysql_result($res_proveedores,$contador,"nif") == $arut) echo selected?> > <?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
									<? $contador++;
								} ?>
						    </select>
							</td>
							<td>&nbsp;</td>
							<td>Codigo del Articulo:</td>
							<td><input name="referencia" type="text" id="referencia" size="20" value="<?php echo $referencia; ?>" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td><img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor"></td>
							<td align="right"></td>
						</tr>
						<tr>
							<td width="2%" height="26">&nbsp;</td>
							<td width="15%">Familia :</td>
							<td width="29%">
								<select id="cmbfamilia" name="cmbfamilia" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<?	$consultafamilia="select * from familias where borrado=0 order by nombre ASC";
									$queryfamilia=mysql_query($consultafamilia); 
									$contador=0;?>
									<option value=0>Seleccione familia</option><?
									while ($contador < mysql_num_rows($queryfamilia)) { ?>
										<option value="<?php echo mysql_result($queryfamilia,$contador,"codfamilia")?>" <?php if ( mysql_result($queryfamilia,$contador,"codfamilia") == $familia) echo selected?> > <?php echo mysql_result($queryfamilia,$contador,"nombre")?></option>
										<? $contador++;
									} ?>									
								</select>
							</td>
							<td width="5%">&nbsp;</td>
							<td width="18%">Descripcion:</td>
							<td width="27%"><input name="descripcion" type="text" id="descripcion" value="<?php echo $descripcion; ?>" size="50" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="2%">&nbsp;</td>
							<td><img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor"></td>
							<td width="2%" align="right"></td>
						</tr>
						<tr>
							<td height="31">&nbsp;</td>
							<td>SubFamilia :</td>
							<td>
								<select id="subfamilias" name="subfamilias" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="0">Selecciones Sub familias</option>
									<?php
									while ($contador < mysql_num_rows($res_subfamilias)) { 
										if ( mysql_result($res_subfamilias,$contador,"codsubfamilia") == $familia) { ?>
											<option value="<?php echo mysql_result($res_subfamilias,$contador,"codsubfamilia")?>" selected><?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
										<? } else { ?>
											<option value="<?php echo mysql_result($res_subfamilias,$contador,"codsubfamilia")?>"><?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
										<? }
										$contador++;
									} ?>
								</select></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">&nbsp;</td>
						</tr>					
				    </table>
				</div>
				<div id="marco" align="center">
				<table width="100%" id="tabla_resultado" name="tabla_resultado" align="center">
					<tr>
						<td>
												

						<div id="tituloFormNWBM" class="header">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="10%">Codigo</td>
									<td width="33%">Descripcion</td>
									<td width="14%">Familia</td>
									<td width="25%">Proveedor</td>
									<td width="15%"><div align="right">Prec.Compra</div></td>
									<td width="15%"><div align="right">Stock</div></td>
									<td width="3%"></td>
								</tr>
								<?php
								$contador=0;
								while($datos = $paging->fetchResultado()) { 
								
									$carticulo=$datos['codarticulo'];
									$consulta_stock =" SELECT cantidad";
									$consulta_stock.=" FROM stock_productos";
									$consulta_stock.=" WHERE stock_productos.codubicacion=2 AND stock_productos.codproducto=$carticulo ";
									$rs_tablas_stock=mysql_query($consulta_stock);				
									if ( 0 < mysql_num_rows($rs_tablas_stock) ) { $stockp=mysql_result($rs_tablas_stock,0,"cantidad"); } else { $stockp=0; }		
								
									if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
									<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
										<td class="aDerecha" width="10%"><div align="left"><? echo $datos['referencia']?></div></td>
										<td width="33%"><div align="left"><? echo $datos['descripcion']?></div></td>
										<td width="14%"><div align="left"><? echo $datos['nombrefamilia']?></div></td>
										<td width="25%"><? echo $datos['pronom']?></td>
										<td width="15%"><div align="right"><? echo number_format($datos['precio_compra'],0,",",".")?></div></td>
										<td width="15%"><div align="right"><? echo $stockp ?></div></td>
										<td width="3%" align="center"><div align="center"><a href="javascript:pon_prefijo('<?php echo $datos['referencia']?>','<?php echo $datos['descripcion']?>','<?php echo number_format($datos['precio_compra'],0,"","")?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
									</tr>				
									<?php $contador++;
								} ?>
							</table>
							
							<?php echo "<br>"; ?>
							<div class="navigation" >
								<?php echo $paging->fetchNavegacion(); ?>
							</div>				
							
						</div>							
												
							
							
						</td>
					</tr>
				</table>
				</div>	
				<div>
					<table width="100%" border="0">
						<tr>
							<td>
								<div align="center">
									<img src="../img/botoncerrar.jpg" width="70" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
								</div>
							</td>
						</tr>
					</table>
				</div>
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
			</div>
			<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>" >				
			<input type="hidden" id="arut" name="arut" value="<? echo $arut?>" >				
		</form>
	</body>
</html>
