<?php 
	//include ("../usuarioj.php");
	include ("tamanos.php"); 
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php';		
	
	$busqcaproddesc=$_POST["busqcaproddesc"];	
	$tipobusqueda=$_POST["tipobusqueda"];	
	$codpedidotmp=$_POST["codpedidotmp"];
	$user_id=$_POST["user_id"];
	$local=$_POST["local"];
	
	if (!isset($tipobusqueda)) { $tipobusqueda="C"; }
	if (!isset($busqcaproddesc)) { $busqcaproddesc=""; }
	if (!isset($codpedidotmp)) { 
		$codpedidotmp=$_GET["codpedidotmp"];
		if (!isset($codpedidotmp)) { $codpedidotmp=0; }
	}
	if (!isset($user_id)) { 
		$user_id=$_GET["user_id"];
	}	
	if (!isset($local)) { 
		$local=$_GET["local"];
	}
	
	if ( $tipobusqueda=="D" ) {
		$busqueda =" SELECT nif, nombre, codcliente ";
		$busqueda.=" FROM clientes ";
		$busqueda.=" WHERE borrado=0 AND nombre like '".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY nombre ASC "; 
	}	
	if ( $tipobusqueda=="C" ) {
		$busqueda =" SELECT nif, nombre, codcliente ";
		$busqueda.=" FROM clientes ";
		$busqueda.=" WHERE borrado=0 AND nif like '".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY nif ASC "; 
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
		<title>Buscar Clientes</title>
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">

			function buscapro(cual)	{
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
			
			function agregapto()	{
				var datos=document.formulario_producto.busqcaproddesc.value;							
				document.formulario_producto.busqcaproddesc.value=datos+'.';	
				lee_ean13();	
			}

			function poner_cursor_Alfinal(campo)
			{
			   var range = campo.createTextRange();
			   range.collapse(false);
			   range.select();
			}			
						
			function buscar(codcliente)	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				location.href="vercliente.php?codpedidotmp="+codpedidotmp+"&codcliente="+codcliente+"&parametro=INICIO"+"&user_id="+user_id+"&local="+local;			
			}			

			function volver()	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				location.href="index.php?codpedidotmp="+codpedidotmp+"&parametro=SI"+"&user_id="+user_id+"&local="+local;		
			}			
			
			function lee_ean13(){
				buscapro('C')
			}
						
		</script>
	</head>
	<body onload=inicio()>
		<div id="productos" class="aspectomarco" style="width:100%; height:800px " >
			<div id="buscaproductos">
				<form id="formulario_producto" name="formulario_producto" method="post" action="cliente.php" >
				  				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
						<tr>
							<td width="23%" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px" >
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="volver()" id="nuevopedido3" width="15" height="22" value=" VOLVER " />
							<? echo "(".$user_id.")" ?>
							</td>
						</tr>
						<tr>
							<td colspan="3" align="left" >
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' name="busqcaproddesc" type="text" id="busqcaproddesc" onKeyUp="lee_ean13();" value='<? echo $busqcaproddesc ?>' size="14" maxlength="14"   onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="buscapro('D')" id="buscjava2" width="15" height="22" value=" NOMBRE " />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="agregaguion();" id="guion"  width="15" height="22" value="   -   " />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="agregapto();" id="punto"  width="15" height="22" value="   .   " />
							</td>
						</tr>								
					</table>
					<input id="parametro" name="parametro" value='<? echo $parametro ?>' type="hidden">							
					<input id="codpedidotmp" name="codpedidotmp" value='<? echo $codpedidotmp ?>' type="hidden">							
					<input id="tipobusqueda" name="tipobusqueda" value="C" type="hidden">							
					<input id="user_id" name="user_id" value='<? echo $user_id ?>' type="hidden">							
					<input id="local" name="local" value='<? echo $local ?>' type="hidden">							
				
				<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1 >
					<?php
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						?>
						<tr>
							<td width="20%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >
								<a href="#" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" onClick="buscar('<?php echo $datos['codcliente']?>')" >  <? echo substr($datos['nif'],0,12) ?> 
								</a></div></td>
							<td width="70%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><? echo substr($datos['nombre'],0,15)?></div></td>
						</tr>				
						<?php $contador++;
					} ?>
				</table>
                </form>	
			</div>
		</div>                
	</body>
</html>