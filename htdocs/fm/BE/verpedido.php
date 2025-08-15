<?php 
	//include ("../usuarioj.php");
	include ("tamanos.php"); 
	include ("../conectar.php"); 
	require_once '../funciones/PHPPaging.lib.php';		
	
	$colorfondo='black';
	$colorletras='white';		

	$codpedidotmp=$_GET["codpedidotmp"];
	$user_id=$_GET["user_id"];
	$local=$_GET["local"];
	$impr=$_GET["impr"];
	
	$busqueda="SELECT * FROM pedidoslineatmp WHERE codpedido='$codpedidotmp' ORDER BY numlinea DESC";

	//===========================================
	//           SUMA EL TOTAL PEDIDO
	//===========================================
	$rs_art=mysql_query($busqueda);	$cuenta=0; $total=0;
	while( $cuenta < mysql_num_rows($rs_art) )  {
		$importe=mysql_result($rs_art,$cuenta,"importe_iva");
		$total=$total+$importe;
		$cuenta++;
	}
	$total=number_format($total,0,"",".");
	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
							
	// Configura 20 resultados por página 
	$paging->porPagina(100);
							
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
		<meta charset=utf-8">			
		<meta name="viewport" content="width=device-width">			
		<script language="javascript">

			function inicio()	{
				total=document.formulario_producto.total.value;
				document.formulario_producto.totalp.value=total;
			}
			
			function volver()	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				impr=document.formulario_producto.impr.value;
				location.href="index.php?codpedidotmp="+codpedidotmp+"&parametro=SI"+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			
			
			function guardap()	{
				totalp=document.formulario_producto.totalp.value;

				totalp=totalp.replace(".","");
				totalp=totalp.replace(".","");
				totalp=totalp.replace(".","");

				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				impr=document.formulario_producto.impr.value;
				if ( totalp>0 ) {
					if ( totalp>0 ) {
						codpedidotmp=document.formulario_producto.codpedidotmp.value;
						location.href="guardar_pedido.php?codpedidotmp="+codpedidotmp+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
					} else {
						alert("Seleccione un cliente ...");
					}
				} else {
					alert("Ingrese productos ...");
				}
			}		
			
			function eliminar_item(numlinea)	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				impr=document.formulario_producto.impr.value;
				location.href="eliminar_linea.php?codpedidotmp="+codpedidotmp+"&numlinea="+numlinea+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}	
			
			function cargapedido()	{
				codigopedido=document.formulario_producto.totalp.value;
				local=document.formulario_producto.local.value;
				user_id=document.formulario_producto.user_id.value;
				impr=document.formulario_producto.impr.value;
				location.href="carga_pedido.php?codigopedido="+codigopedido+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			

			function selimp()	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				impr=document.formulario_producto.impr.value;
				location.href="impresoras.php?codpedidotmp="+codpedidotmp+"&parametro=INICIO"+"&user_id="+user_id+"&local="+local+"&impr="+impr;		
			}			
					
		</script>
	</head>
	<body onload=inicio() style="background-color:<? echo $colorfondo;?>" >
		<div id="productos" class="aspectomarco" style="width:100%; height:1400px; background-color:<? echo $colorfondo;?>" >
			<div id="buscaproductos">
				<form id="formulario_producto" name="formulario_producto" method="post" action="index.php" >				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
						<tr>
							<td colspan="3" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="volver()" id="buscjava" width="15" height="22" value=" VOLVER " />						    
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="cargapedido()" id="modificar" width="15" height="22" value=" MODIFICAR " />
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="guardap()" id="buscjava2" width="15" height="22" value=" OK " />
							<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="selimp()" id="buscjava2" width="15" height="22" value=" IMP<? echo $impr;?>" />
							
							</td>
							<td align="left"></td>
						</tr>
						<tr>
							<td width="20%" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >TOTAL </td>
							<td width="35%" align="left" >
								<input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; " id="totalp" name="totalp" value='<? echo  $totalp; ?>' size="12" maxlength="12" >
							</td>
							<td width="20%" height="14" align="left" >&nbsp;</td>
							<td width="1%" align="left"></td>	
						</tr>								
					</table>
					<input id="codpedidotmp" name="codpedidotmp" value='<? echo $codpedidotmp ?>' type="hidden">
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1 >
						<?php
						$contador=0; 
						while($datos = $paging->fetchResultado()) { 
							$codarti=$datos['codigo'];
							$artic="SELECT descripcion, referencia from articulos WHERE codarticulo='$codarti'";
							$rs_art=mysql_query($artic);
							if ( 0 < mysql_num_rows($rs_art) ) {
								$descripcion=mysql_result($rs_art,0,"descripcion");
								$referencia=mysql_result($rs_art,0,"referencia");
							}
							?>
							<tr>
								<td width="15%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" ><? echo "(".$datos['bodega'].")".$referencia ?></div></td>
								<td width="9%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" ><? 
								
								$cantidad = $datos['cantidad'];
								$valstring = strval($cantidad);
									$pos = strpos( $valstring, '.' ); 
									$decimales = substr( $valstring, $pos, 3 );
									if ( $decimales>0 ) { echo number_format($cantidad,3,",",".");
									} else { echo number_format($cantidad,0,",","."); }
								
								 ?></div></td>
								<td width="19%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" ><? echo number_format($datos['pre_iva'],0,"",".") ?></div></td>
								<td width="19%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" ><? echo number_format($datos['importe_iva'],0,"",".") ?></div></td>
								<td width="8%"><div align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" ><a href="#"><img src="../img/eliminar.jpg" width="<? echo $ancho_icono;?>" height="<? echo $alto_icono;?>" border="0" onClick="eliminar_item(<? echo $datos['numlinea'] ?>)" title="Eliminar Item"></a></div></td>
							</tr>				
							<?php 
								$contador++;
						} ?>
					</table>
					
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
					
					<input id="total" name="total" value='<? echo $total ?>' type="hidden">
					<input id="user_id" name="user_id" value='<? echo $user_id ?>' type="hidden">
					<input id="local" name="local" value='<? echo $local ?>' type="hidden">
					<input id="impr" name="impr" value='<? echo $impr ?>' type="hidden">
				
				</form>	
			</div>
		</div>                
	</body>
</html>