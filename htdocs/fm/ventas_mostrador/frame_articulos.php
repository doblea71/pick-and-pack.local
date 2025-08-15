<?php
	header('Content-type: text/html; charset=utf-8');
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php'; 	
	
	$familia=$_POST["cmbfamilia"];
	$codsubfamilia=$_POST["subfamilias"];
	$referencia=$_POST["referencia"];
	$descripcion=$_POST["descripcion"];

	$where="1=1";	
	if ($familia<>0) { $where.=" AND articulos.codfamilia='$familia'"; }
	if ($codsubfamilia<>0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }
	if ($referencia<>"") { $where.=" AND referencia like '%$referencia%'"; }
	if ($descripcion<>"") { $where.=" AND descripcion like '%$descripcion%'"; }
	
	$where.=" ORDER BY articulos.referencia ASC";
	$busqueda =" SELECT proveedores.nombre as pronom, referencia, descripcion, precio_tienda, codigobarras, ";
	$busqueda.=" familias.nombre as nombrefamilia, subfamilias.nombre as subnombre, precio_iva, precio_pvp, precio_almacen  ";
	$busqueda.=" FROM articulos ";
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
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script language="javascript">
			
			function pon_prefijo( pref, nombre, preciod, preciom, precio_cataiva) {
				parent.opener.document.formulario_lineas.codbarras.value=pref;
				parent.opener.document.formulario_lineas.descripcion.value=nombre;
				parent.opener.document.formulario_lineas.cantidad.value=1;
				parent.opener.document.formulario_lineas.cantidad.focus();
				parent.opener.document.formulario_lineas.cantidad.select();	

				parent.opener.document.getElementById("precio").value=preciod;
				parent.opener.document.getElementById("importe").value=preciod;				
				tipocli=parent.opener.document.getElementById("tipocli").value;
				if (tipocli==1) {
					parent.opener.document.getElementById("precio").value=preciod;
					parent.opener.document.getElementById("importe").value=preciod;
				}				
				if (tipocli==2) {
					parent.opener.document.getElementById("precio").value=preciom;
					parent.opener.document.getElementById("importe").value=preciom;
				} 
				if (tipocli==3) {
					parent.opener.document.getElementById("precio").value=precio_cataiva;
					parent.opener.document.getElementById("importe").value=precio_cataiva;
				} 
				parent.window.close();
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
		</script>
	</head>
	<body>
		<div id="tituloFormNWBM" class="header">
			<form id="form1" name="form1">
				<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
					<tr>
						<td width="10%">Codigo</td>
						<td width="30%">Descripci&oacute;n</td>
						<td width="14%">Familia</td>
						<td width="13%">Sub Familia</td>
						<td width="20%">Proveedor</td>
						<td width="10%">Precio</td>
						<td width="3%"></td>
					</tr>
					<?php
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
					
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td class="aDerecha" width="10%"><div align="left"><? echo $datos['referencia']?></div></td>
							<td width="30%"><div align="left"><? echo substr($datos['descripcion'],0,29)?></div></td>
							<td width="14%"><div align="left"><? echo substr($datos['nombrefamilia'],0,12)?></div></td>
							<td class="aDerecha" width="13%"><div align="left"><? echo substr($datos['nombresubfamilia'],0,12)?></div></td>
							<td width="20%"><? echo substr($datos['pronom'],0,25)?></td>
							<td width="10%"><? echo number_format($datos['precio_almacen'],0,",",".")?></td>
							<td width="3%" align="center"><div align="center"><a href="javascript:pon_prefijo('<?php echo $datos['codigobarras']?>','<?php echo $datos['descripcion']?>','<?php echo number_format($datos['precio_almacen'],0,"","")?>','<?php echo number_format($datos['precio_pvp'],0,"","")?>','<?php echo number_format($datos['precio_cataiva'],0,"","")?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
						</tr>				
						<?php $contador++;
					} ?>
				</table>
				
				<?php echo "<br>"; ?>
				<div class="navigation" >
					<?php echo $paging->fetchNavegacion(); ?>
				</div>				
				
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
				<input type="hidden" id="accion" name="accion">
			</form>
		</div>
	</body>
</html>
