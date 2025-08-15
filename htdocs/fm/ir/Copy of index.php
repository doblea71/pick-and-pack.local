<?php 
	//include ("../usuarioj.php");
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php';		
	
	$busqcaproddesc=$_POST["busqcaproddesc"];	
	$tipobusqueda=$_POST["tipobusqueda"];	
	$parametro=$_POST["parametro"];
	$codpedidotmp=$_POST["codpedidotmp"];
	
	if (!isset($tipobusqueda)) { $tipobusqueda="D"; }
	if (!isset($busqcaproddesc)) { $busqcaproddesc=""; }
	if (!isset($parametro)) { 
		$parametro=$_GET["parametro"];
		if (!isset($parametro)) { $parametro="NO"; }
	}
	if (!isset($codpedidotmp)) { 
		$codpedidotmp=$_GET["codpedidotmp"];
		if (!isset($codpedidotmp)) { $codpedidotmp=0; }
	}
	
	if ( $parametro=='NO' ) {
		$fechahoy=date("Y-m-d");
		$sel_fact="INSERT INTO pedidostmp (codpedido, fecha, observacion) VALUE ('','$fechahoy', '$clientemostrador')";
		$rs_fact=mysql_query($sel_fact);
		$codpedidotmp=mysql_insert_id($conexion);
	}
	
	if ( $tipobusqueda=='D' ) {
		$busqueda =" SELECT codarticulo, descripcion, codigobarras, referencia, precio_tienda, precio_iva, precio_pvp, precio_almacen ";
		$busqueda.=" FROM articulos ";
		$busqueda.=" WHERE borrado=0 AND descripcion like '".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY referencia ASC "; 
	}	
	if ( $tipobusqueda=='C' ) {
		$busqueda =" SELECT codarticulo, descripcion, codigobarras, referencia, precio_tienda, precio_iva, precio_pvp, precio_almacen ";
		$busqueda.=" FROM articulos ";
		$busqueda.=" WHERE borrado=0 AND referencia like '".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY referencia ASC "; 
	}						
	if ( $tipobusqueda=='B' ) {
		$busqueda =" SELECT codarticulo, descripcion, codigobarras, referencia, precio_tienda, precio_iva, precio_pvp, precio_almacen ";
		$busqueda.=" FROM articulos ";
		$busqueda.=" WHERE borrado=0 AND codigobarras='$busqcaproddesc'";
		$busqueda.=" ORDER BY referencia ASC "; 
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
		<title>Tomar Pedido</title>
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">

			function buscapro(cual)	{
				document.formulario_producto.parametro.value="SI";
				document.formulario_producto.tipobusqueda.value=cual;
				document.formulario_producto.submit();			
			}

			function inicio()	{
				document.formulario_producto.busqcaproddesc.focus();							
				var laCaja = document.formulario_producto.busqcaproddesc; 
				poner_cursor_Alfinal(laCaja);  
			}			
			
			function agregaguion()	{
				var datos=document.formulario_producto.busqcaproddesc.value;							
				document.formulario_producto.busqcaproddesc.value=datos+'-';	
				lee_ean13();	
			}

			function poner_cursor_Alfinal(campo)
			{
			   var range = campo.createTextRange();
			   range.collapse(false);
			   range.select();
			}			
						
			function buscar(codpro)	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				location.href="cantidad.php?codpedidotmp="+codpedidotmp+"&codpro="+codpro+"&parametro=NADA";		
			}			
			
			function vp()	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				location.href="verpedido.php?codpedidotmp="+codpedidotmp;		
			}			
			
			function vcli()	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				location.href="vercliente.php?codpedidotmp="+codpedidotmp+"&parametro=INICIO";		
			}			
			
			function vuscacli()	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				location.href="cliente.php?codpedidotmp="+codpedidotmp+"&parametro=INICIO";		
			}			
			
			function np()	{
				document.formulario_producto.parametro.value="NO";
				document.formulario_producto.submit();		
			}
			
			function lee_ean13(){
				ncodigo=document.formulario_producto.busqcaproddesc.value;
				codpedidotmp=document.formulario_producto.codpedidotmp.value;				
				if ( ncodigo.length>=13 ) {	
					location.href="cantidad.php?codpedidotmp="+codpedidotmp+"&ncodigo="+ncodigo+"&parametro=B";		
				} else {
					buscapro('C');
				}
			}			
			
			function lee_codigo(){
				ncodigo=document.formulario_producto.busqcaproddesc.value;
				codpedidotmp=document.formulario_producto.codpedidotmp.value;				
				buscapro('C')
			}
						
		</script>
	</head>
	<body onload=inicio()>
		<div id="productos" class="aspectomarco" >
			<div id="buscaproductos">
				<form id="formulario_producto" name="formulario_producto" method="post" action="index.php" >
				  				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
						<tr>
							<td height="50" colspan="2" align="left"><input type="button" onClick="np()" id="nuevopedido" width="15" height="64" value="NEW" />
						    <input type="button" onClick="vcli()" id="nuevopedido3" width="15" height="44" value="CLI" />
						    <input type="button" onClick="vuscacli()" id="nuevopedido4" width="15" height="44" value="BUSCAR" />
						    <input type="button" onClick="vp()" id="nuevopedido2" width="15" height="44" value="PED" /></td>
						</tr>
						<tr>
							<td width="10%" align="left" >
								<input name="busqcaproddesc" type="text" id="busqcaproddesc"  onKeyup="lee_ean13();" value='<? echo $busqcaproddesc ?>' size="14" maxlength="14"   onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
								<input type="button" onClick="buscapro('D')" id="buscjava2" width="15" height="44" value="DET" />
								<input type="button" onClick="agregaguion();" id="guion"  width="15" height="44" value=" - " />
							</td>
						</tr>								
					</table>
					<input id="parametro" name="parametro" value='<? echo $parametro ?>' type="hidden">							
					<input id="codpedidotmp" name="codpedidotmp" value='<? echo $codpedidotmp ?>' type="hidden">							
					<input id="tipobusqueda" name="tipobusqueda" value="C" type="hidden">							
				
				<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1 >
					<?php
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						?>
						<tr>
							<td width="20%"><div align="left">
								<a href="#" onClick="buscar('<?php echo $datos['referencia']?>')" >  <? echo substr($datos['referencia'],0,10) ?> 
								</a></div></td>
							<td width="70%"><div align="left"><? echo substr($datos['descripcion'],0,20)?></div></td>
						</tr>				
						<?php $contador++;
					} ?>
				</table>
                </form>	
			</div>
		</div>                
	</body>
</html>