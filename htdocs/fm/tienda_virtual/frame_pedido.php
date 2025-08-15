<?php
    session_start();
	include ("../conectar.php");
	require_once '../funciones/PHPPaging.lib.php';
	
	//===========================================
	//     Se recupera el codigo de la session    
	//===========================================
	$codpedidotmp=$_POST['codpedidotmp'];
    //
	$where    =" GROUP BY codigo";
	$busqueda =" SELECT pedidoslineatmp.numlinea as numlinea, pedidostmp.codpedido, imagen, descripcion, codigo, sum(cantidad) as cantidad, precio, sum(importe) as importe ";
        $busqueda.=" FROM pedidostmp";
        $busqueda.=" LEFT JOIN pedidoslineatmp ON pedidostmp.codpedido=pedidoslineatmp.codpedido";
        $busqueda.=" LEFT JOIN articulos ON articulos.codarticulo=pedidoslineatmp.codigo";
        $busqueda.=" WHERE pedidostmp.codpedido='$codpedidotmp' ".$where;

	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	//  20 resultados por página 
	$paging->porPagina(500);
		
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
		<title>Proveedores</title>
		<link href="../estilos/estilos_pedidos_fm.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
		
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function inicio() {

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

			function eliminar_producto(codigo,numlinea,codpedidotmp)	{
				if (confirm(" Desea eliminar este producto del pedido ? ")) {
					document.getElementById("frame_datos").src="eliminar_producto.php?codigo="+codigo+"&numlinea="+numlinea+ "&codpedidotmp="+codpedidotmp;
				}
			}

		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table2">
				<?php	
				$contador=0; $sumatotal=0;
				while($datos = $paging->fetchResultado()) { 
					if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#FFFFCF','#414AAF')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td width="20%">
							<div align="left">
								<?php if (file_exists("../fotos/".$datos['imagen'])) { ?>
									<img src="../fotos/<?php echo $datos['imagen']?>" width="80px" height="70px" border="0">
								<?php } else { ?>
									<img src="../fotos/nuevaimagen.jpg" width="80px" height="70px" border="0">
								<?php } ?>
							</div>
						</td>
						<td width="40%" valign="top"><div align="left"><? echo substr($datos['descripcion'],0,30)?></div></td>
						<td width="10%" valign="middle"><div align="center"><? echo $datos['cantidad']?></div></td>
						<td width="10%" valign="middle"><div align="right"><? echo "$ ".number_format($datos['precio'],0,'','.')?></div></td>
						<td width="10%" valign="middle"><div align="right"><? echo "$ ".number_format($datos['importe'],0,'','.')?></div></td>
						<td width="10%" align="center" >
							<a href="javascript:eliminar_producto('<?php echo $datos['codigo']?>','<?php echo $datos['numlinea']?>','<?php echo $codpedidotmp?>')" ><img src="../img/eliminar.png" border="0" ></a>
						</td>
					</tr>				
					<?php $contador++; $sumatotal=$sumatotal+$datos['importe'];
				} ?>
				<script>
					parent.document.getElementById("total").value=<? echo number_format($sumatotal,0,'','')?>;
				</script>	
			</table>
			<iframe id="frame_datos" name="frame_datos" width="100%"  frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>	
		</div>			
	</body>
</html>
