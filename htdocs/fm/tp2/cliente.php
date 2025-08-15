<?php 
	header('Content-type: text/html; charset=utf-8');
	//include ("../usuarioj.php");
	
	include ("tamanos.php"); 
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php';		
	
	$busqcaproddesc=$_POST["busqcaproddesc"];	
	$tipobusqueda=$_POST["tipobusqueda"];	
	$codpedidotmp=$_POST["codpedidotmp"];
	$user_id=$_POST["user_id"];
	$local=$_POST["local"];
	$impr=$_POST["impr"];
	
	$colorfondo='black';
	$colorletras='white';	
	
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
	if (!isset($impr)) { 
		$impr=$_GET["impr"];
	}
	
	if ( $tipobusqueda=="D" ) {
		$busqueda =" SELECT nif, nombre, codcliente ";
		$busqueda.=" FROM clientes ";
		$busqueda.=" WHERE borrado=0 AND nombre like '%".$busqcaproddesc."%'";
		$busqueda.=" ORDER BY nombre ASC "; 
	}	
	if ( $tipobusqueda=="C" ) {
		$busqueda =" SELECT nif, nombre, codcliente ";
		$busqueda.=" FROM clientes ";
		$busqueda.=" WHERE borrado=0 AND nif like '%".$busqcaproddesc."%'";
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
		<meta charset=utf-8">		
		<meta name="viewport" content="width=device-width">			
		<script language="javascript">

			function buscapro(cual)	{
				document.formulario_producto.tipobusqueda.value=cual;
				document.formulario_producto.submit();			
			}

			function inicio()	{
				document.formulario_producto.n0.value=1;	
				document.formulario_producto.n1.value=2;	
				document.formulario_producto.n2.value=3;	
				document.formulario_producto.n3.value=4;	
				document.formulario_producto.n4.value=5;	
				document.formulario_producto.n5.value=6;	
				document.formulario_producto.n6.value=7;	
				document.formulario_producto.n7.value=8;	
				document.formulario_producto.n8.value=9;	
				document.formulario_producto.n9.value=0;	
				document.formulario_producto.na.value="q";	
				document.formulario_producto.nb.value="w";	
				document.formulario_producto.nc.value="e";	
				document.formulario_producto.nd.value="r";	
				document.formulario_producto.ne.value="t";	
				document.formulario_producto.nf.value="y";	
				document.formulario_producto.ng.value="u";	
				document.formulario_producto.nh.value="i";	
				document.formulario_producto.ni.value="o";	
				document.formulario_producto.nj.value="p";	
				document.formulario_producto.nk.value="a";	
				document.formulario_producto.nl.value="s";	
				document.formulario_producto.nm.value="d";	
				document.formulario_producto.nn.value="f";	
				document.formulario_producto.nene.value="g";	
				document.formulario_producto.no.value="h";	
				document.formulario_producto.np.value="j";	
				document.formulario_producto.nq.value="k";	
				document.formulario_producto.nr.value="l";	
				document.formulario_producto.ns.value="ñ";	
				document.formulario_producto.nt.value="z";	
				document.formulario_producto.nu.value="x";	
				document.formulario_producto.nv.value="c";	
				document.formulario_producto.nw.value="v";	
				document.formulario_producto.nx.value="b";	
				document.formulario_producto.ny.value="n";	
				document.formulario_producto.nz.value="m";	
				document.formulario_producto.z1.value="-";	
				document.formulario_producto.z2.value=" ";	
				document.formulario_producto.borral.value="<";	
				
				document.formulario_producto.busqcaproddesc.focus();							
				var laCaja = document.formulario_producto.busqcaproddesc; 
				document.getElementById("mensajepedido").innerHTML=document.formulario_producto.busqcaproddesc.value;
				poner_cursor_Alfinal(laCaja);  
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
				impr=document.formulario_producto.impr.value;
				location.href="vercliente.php?codpedidotmp="+codpedidotmp+"&codcliente="+codcliente+"&parametro=INICIO"+"&user_id="+user_id+"&local="+local+"&impr="+impr;			
			}			

			function volver()	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				impr=document.formulario_producto.impr.value;
				location.href="index.php?codpedidotmp="+codpedidotmp+"&parametro=SI"+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			
			
			function numero(dato) {
				var datos=document.formulario_producto.busqcaproddesc.value;							
				if ( datos.length<12 ) {
					document.formulario_producto.busqcaproddesc.value=datos+dato;	
					document.getElementById("mensajepedido").innerHTML=datos+dato;
					//buscapro('C');	
				}				
			}				

			function borra_letra() {
					var dato=document.formulario_producto.busqcaproddesc.value;
					var datomu=dato.substr(0,dato.length-1);	
					document.getElementById("mensajepedido").innerHTML=datomu;
					document.formulario_producto.busqcaproddesc.value=datomu;
					if ( dato.length==1 ) { buscapro('C'); }	
			}				
						
		</script>
	</head>
	<body onload=inicio() style="background-color:<? echo $colorfondo;?>; " >
		<div id="productos" class="aspectomarco" style="width:100%; height:1400px; background-color:<? echo $colorfondo;?>" >
			<div id="buscaproductos">
				<form id="formulario_producto" name="formulario_producto" method="post" action="cliente.php" >
				  				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
					
						<tr>
							<td height="31" colspan="2" align="left">
								<input type="button" onClick="numero(document.formulario_producto.n0.value)" id="n0" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />
								<input type="button" onClick="numero(document.formulario_producto.n1.value)" id="n1" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n2.value)" id="n2" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n3.value)" id="n3" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n4.value)" id="n4" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n5.value)" id="n5" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n6.value)" id="n6" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n7.value)" id="n7" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n8.value)" id="n8" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.n9.value)" id="n9" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							</td>
						</tr>
						<tr>
							<td height="31" colspan="2" align="left">
								<input type="button" onClick="numero(document.formulario_producto.na.value)" id="na" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nb.value)" id="nb" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nc.value)" id="nc" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nd.value)" id="nd" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.ne.value)" id="ne" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nf.value)" id="nf" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.ng.value)" id="ng" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nh.value)" id="nh" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.ni.value)" id="ni" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nj.value)" id="nj" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							</td>							
						</tr>
						<tr>
							<td height="31" colspan="2" align="left">
								<input type="button" onClick="numero(document.formulario_producto.nk.value)" id="nk" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nl.value)" id="nl" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nm.value)" id="nm" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nn.value)" id="nn" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nene.value)" id="nene" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.no.value)" id="no" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.np.value)" id="np" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nq.value)" id="nq" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nr.value)" id="nr" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.ns.value)" id="ns" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							</td>
						</tr>
						<tr>							
							<td height="31" colspan="2" align="left">
								<input type="button" onClick="numero(document.formulario_producto.nt.value)" id="nt" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nu.value)" id="nu" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nv.value)" id="nv" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nw.value)" id="nw" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nx.value)" id="nx" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.ny.value)" id="ny" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.nz.value)" id="nz" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.z1.value)" id="z1" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="numero(document.formulario_producto.z2.value)" id="z2" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
								<input type="button" onClick="borra_letra()" id="borral" width="1" height="64" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							</td>
						</tr>				
					
					
						<tr>
							<td height="20px" width="60%" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white; background-color:blue" >
								<div id="mensajecaja" >
									<span id="mensajepedido" ></span>
								</div>
							</td>						
							<td width="30%" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="buscapro('C')" id="buscarut" width="15" height="22" value=" RUT " />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="buscapro('D')" id="buscjava2" width="15" height="22" value=" NOM " />
								<? echo "(".$user_id.")" ?>
							</td>
						</tr>
						<tr>
							<td colspan="3" align="left" >
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' name="busqcaproddesc" type="hidden" id="busqcaproddesc" onKeyUp="lee_ean13();" value='<? echo $busqcaproddesc ?>' size="14" maxlength="14"   onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="numero(document.formulario_producto.punto.value)" id="punto"  width="15" height="22" value="." />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="volver()" id="nuevopedido3" width="15" height="22" value=" VOLVER " />
							</td>
						</tr>								
					</table>
					<input id="parametro" name="parametro" value='<? echo $parametro ?>' type="hidden">							
					<input id="codpedidotmp" name="codpedidotmp" value='<? echo $codpedidotmp ?>' type="hidden">							
					<input id="tipobusqueda" name="tipobusqueda" value="C" type="hidden">							
					<input id="user_id" name="user_id" value='<? echo $user_id ?>' type="hidden">							
					<input id="local" name="local" value='<? echo $local ?>' type="hidden">							
					<input id="impr" name="impr" value='<? echo $impr ?>' type="hidden">							
				
				<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1 >
					<?php
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						?>
						<tr>
							<td width="20%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<a href="#" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" onClick="buscar('<?php echo $datos['codcliente']?>')" >  <? echo substr($datos['nif'],0,12) ?> 
								</a></div></td>
							<td width="70%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white; " ><? echo substr($datos['nombre'],0,15)?></div></td>
						</tr>				
						<?php $contador++;
					} ?>
				</table>
				
					<?
					if ( $contador==0 ) {  
						?>
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1  >
						<tr style="color:<? echo $colorletras;?> "  >
							<td width="20%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >
								<? echo "No hay registros ..."; ?>
							</td>
						</tr>				
					</table>
						<?php 
					} ?> 
					
					<BR><BR><BR><BR><BR><BR><BR><BR><BR><BR>
					
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1  >
						<tr align="center" style="color:<? echo $colorletras;?> "  >
							<td width="100%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla-12;?>px" >
								<? echo "www.FactureMas.com"; ?>
							</td>
						</tr>						
						<tr align="center" style="color:<? echo $colorletras;?> "  >
							<td width="100%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla-12;?>px" >
								<? echo "oscar.pizarro@facturemas.com"; ?>
							</td>
						</tr>				
						<tr align="center" style="color:<? echo $colorletras;?> "  >
							<td width="100%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla-12;?>px" >
								<? echo "Celular: 9906 8908"; ?>
							</td>
						</tr>				
					</table>
				
                </form>	
			</div>
		</div>                
	</body>
</html>