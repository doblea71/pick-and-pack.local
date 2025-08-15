<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=excel_articulos.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");
	
	$busqueda = " SELECT f.codfactura, f.estado, l.codigo, a.referencia, a.descripcion, sum(l.cantidad) as suma, a.stock ";
	$busqueda.= " , fa.nombre as nomfam, precio_tienda, precio_almacen, precio_pvp, precio_iva, p.nombre as pnombre ";
	$busqueda.= " FROM facturas f ";
	$busqueda.= " LEFT JOIN factulinea l ON f.codfactura=l.codfactura ";
	$busqueda.= " LEFT JOIN articulos a ON l.codigo=a.codarticulo ";
	$busqueda.= " LEFT JOIN familias fa ON a.codfamilia=fa.codfamilia ";
	$busqueda.= " LEFT JOIN proveedores p ON a.codproveedor1=p.codproveedor ";
	$busqueda.= " WHERE ( f.estado=2 or estado=1 or estado=4 ) and f.borrado=0 and a.borrado=0 ";
	$busqueda.= " GROUP BY l.codigo ";
	$busqueda.= " ORDER BY suma DESC ";
	
	// SE SELECCIONAN LAS FACTURAS EN ESTADO INGRESADA(1), PAGADA(2) E IMPRESA(4)
	// ==========================================================================
	
?>
<html>
	<head>
		<title>Articulos Vendidos</title>
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#0099FF" font color="#FFFFFF">		
				<td><div align="left" class="Estilo1">CODIGO</div></td>							
				<td><div align="left" class="Estilo1">DESCRIPCION</div></td>
				<td><div align="left" class="Estilo1">FAMILIA</div></td>
				<td><div align="left" class="Estilo1">PROVEEDOR</div></td>
				<td><div align="left" class="Estilo1">VENDIDOS</div></td>
				<td><div align="left" class="Estilo1">STOCK</div></td>
				<td><div align="left" class="Estilo1">P_DETALLE</div></td>
				<td><div align="left" class="Estilo1">P_DETALLE_IVA</div></td>
				<td><div align="center" class="Estilo1">P_MAYOR</div></td>
				<td><div align="center" class="Estilo1">P_MAYOR_IVA</div></td>
			</tr>
			<?	$res_resultado=mysql_query($busqueda);
				$contador=0;
			 while ($contador < mysql_num_rows($res_resultado)) { ?>
				<tr>
					<td><div align="left"><? echo mysql_result($res_resultado,$contador,"referencia")?></div></td>
					<td><div align="left"><? echo mysql_result($res_resultado,$contador,"descripcion")?></div></td>					
					<td><div align="left"><? echo mysql_result($res_resultado,$contador,"nomfam")?></div></td>
					<td><div align="left"><? echo mysql_result($res_resultado,$contador,"pnombre")?></div></td>
					<td><div align="left"><? echo mysql_result($res_resultado,$contador,"suma")?></div></td>
					<td><div align="left"><? echo mysql_result($res_resultado,$contador,"stock")?></div></td>
					<td><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_tienda"),0,'','.')?></div></td>
					<td><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_almacen"),0,'','.')?></div></td>
					<td><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_iva"),0,'','.')?></div></td>
					<td><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"precio_pvp"),0,'','.')?></div></td>
				</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
