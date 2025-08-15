<?php

	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=excel_articulos.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");

	$referencia=$_GET["referencia"];
	$codproproveedor=$_GET["codproproveedor"];
	$codoriginal=$_GET["codoriginal"];
	$descripcion=$_GET["descripcion"];
	$codfamilia=$_GET["codfamilia"];
	$codsubfamilia=$_GET["codsubfamilia"];
	$codproveedor=$_GET["codproveedor"];
	$codpais=$_GET["codpais"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$mesesadicionales=$_GET["mesesadicionales"];
	$ventasmeses=$_GET["ventasmeses"];
	if ( $ventasmeses==0 ) { $ventasmeses=4; }	

	// CALCULA LOS MESES PARA LA CONSULTA DE VENTAS
	$curano=date("Y"); $ano2=$curano;
	$curmes=date("m")*1;
	
	$mes2=$curmes-1; if ( $mes2==0 ) { $ano2=$curano-1; $mes2=12; }
	$mes3=$mes2-1;   if ( $mes3==0 ) { $ano2=$curano-1; $mes3=12; }
	$mes4=$mes3-1;   if ( $mes4==0 ) { $ano2=$curano-1; $mes4=12; }

	$mes1=$curano.$curmes;
	$mes2=$ano2.$mes2;
	$mes3=$ano2.$mes3;
	$mes4=$ano2.$mes4;
	
	// BORRAMOS LA TABLA TEMPORAL
	$result = mysql_query("truncate stock1");
	
	// SE BUSCAN TODAS LAS FACTURAS INGRESADAS Y NO BORRADAS
	$consulta = "INSERT INTO stock1 ";
	$consulta.= "SELECT facturas.codfactura, concat(year(facturas.fecha), month(facturas.fecha)), factulinea.codigo, sum(factulinea.cantidad) as cantidada ";
	$consulta.= "FROM facturas ";
	$consulta.= "LEFT join factulinea ON facturas.codfactura=factulinea.codfactura ";
	$consulta.= "WHERE facturas.estado=1 and facturas.borrado=0 ";
	$consulta.= "GROUP by year(facturas.fecha), month(facturas.fecha), factulinea.codigo";
	$result = mysql_query($consulta);

	// BORRAMOS LAS TABLAS TEMPORALES
	$result = mysql_query("truncate c1;");
	$result = mysql_query("truncate c2;");
	$result = mysql_query("truncate c3;");
	$result = mysql_query("truncate c4;");

	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 1
	$consulta = " insert into c1";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM";
	$consulta.= " articulos";
	$consulta.= " left join stock1 ON articulos.codarticulo=stock1.codigo";
	$consulta.= " Where stock1.fecha='".$mes1."';";
	$result = mysql_query($consulta);

	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 2
	$consulta = " insert into c2";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM";
	$consulta.= " articulos";
	$consulta.= " left join stock1 ON articulos.codarticulo=stock1.codigo";
	$consulta.= " Where stock1.fecha='".$mes2."';";
	$result = mysql_query($consulta);
	
	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 3
	$consulta = " insert into c3";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM";
	$consulta.= " articulos";
	$consulta.= " left join stock1 ON articulos.codarticulo=stock1.codigo";
	$consulta.= " Where stock1.fecha='".$mes3."';";
	$result = mysql_query($consulta);
	
	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 4
	$consulta = " insert into c4";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM";
	$consulta.= " articulos";
	$consulta.= " left join stock1 ON articulos.codarticulo=stock1.codigo";
	$consulta.= " Where stock1.fecha='".$mes4."';";
	$result = mysql_query($consulta);

	// SE ACTUALIZA EL VALOR DEL STOCK EN LA TABLA DE ARTICULOS
	$actstock = " UPDATE articulos ";
	$actstock.= " SET stock = ";
	$actstock.= " (SELECT sum(stock_productos.cantidad) as cant ";
	$actstock.= " FROM stock_productos ";
	$actstock.= " WHERE articulos.codarticulo=stock_productos.codproducto AND stock_productos.codubicacion<>1";
	$actstock.= " GROUP BY codarticulo)";
	$resultast = mysql_query($actstock);	
	
	// SE HACE LA CONSULTA PRINCIPAL 	
	$where="1=1";
	if ($referencia <> "") { $where.=" AND articulos.referencia like '%".$referencia."%'"; }
	if ($codproproveedor <> "") { $where.=" AND articulos.descripcion_corta like '%".$codproproveedor."%'"; }
	if ($codoriginal <> "") { $where.=" AND articulos.observaciones like '%".$codoriginal."%'"; }
	if ($descripcion <> "") { $where.=" AND articulos.descripcion like '%".$descripcion."%'";  }
	if ($codfamilia <> 0) { $where.=" AND articulos.codfamilia='$codfamilia'"; }
	if ($codsubfamilia <> 0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }	
	if ($codproveedor <> 0) { $where.=" AND (articulos.codproveedor1='$codproveedor' OR articulos.codproveedor2='$codproveedor')"; }
	if ($codpais <> 0) { $where.=" AND proveedores.codpais='$codpais'"; }	 
	
	$where.=" ORDER BY articulos.borrado asc, articulos.stock asc";
	$busqueda =" SELECT articulos.descripcion_corta, articulos.xllegar, articulos.codarticulo, articulos.referencia, articulos.descripcion, articulos.precio_compra, articulos.stock, articulos.stock_minimo,";
    $busqueda.=" familias.nombre as nomfam, subfamilias.nombre as nomsubfam, proveedores.codpais as codipas, paises.nombrepais as nompaisar,";
	$busqueda.=" proveedores.nombre as nompro1, c1.fecha, c1.cantidad, c2.fecha, c2.cantidad, c3.fecha, c3.cantidad, c4.fecha, c4.cantidad, articulos.borrado, ";
    $busqueda.=" articulos.observaciones, monedas.nombremoneda ";
    $busqueda.=" FROM articulos";
    $busqueda.=" LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia";
    $busqueda.=" LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia";
    $busqueda.=" LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor";
    $busqueda.=" LEFT JOIN paises ON proveedores.codpais=paises.codpais";
    $busqueda.=" LEFT JOIN monedas ON articulos.codmonedaa=monedas.codmoneda";	
    $busqueda.=" LEFT JOIN c1 on articulos.codarticulo=c1.cod";
    $busqueda.=" LEFT JOIN c2 on articulos.codarticulo=c2.cod";
    $busqueda.=" LEFT JOIN c3 on articulos.codarticulo=c3.cod";
    $busqueda.=" LEFT JOIN c4 on articulos.codarticulo=c4.cod";	
    $busqueda.=" Where ".$where;	

?>
<html>
	<head>
		<title>Articulos</title>
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=1 border=0>
			<tr valign="middle" bgcolor="#0099FF" font color="#FFFFFF">
				<td width="18%" align="left"><h5>ESTADO</h5></td>	
				<td width="18%" align="left"><h5>CODIGO</h5></td>							
				<td width="20%" align="left"><h5>DESCRIPCION</h5></td>
				<td width="20%" align="left"><h5>PROVEEDOR</h5></td>		
				<td width="20%" align="left"><h5>CODPRO PROVEEDOR</h5></td>
				<td width="20%" align="left"><h5>COD ORIGINAL</h5></td>
				<td width="11%" align="left"><h5>FAMILIA</h5></td>
				<td width="11%" align="left"><h5>SUB FAMILIA</h5></td>
				<td width="11%" align="left"><h5>PC</h5></td>
				<td width="11%" align="left"><h5>MONEDA</h5></td>
				<td width="11%" align="center"><h5><? echo substr($mes4,0,4)."-".substr($mes4,4);?></h5></td>
				<td width="11%" align="center"><h5><? echo substr($mes3,0,4)."-".substr($mes3,4);?></h5></td>
				<td width="11%" align="center"><h5><? echo substr($mes2,0,4)."-".substr($mes2,4);?></h5></td>
				<td width="11%" align="center"><h5><? echo substr($mes1,0,4)."-".substr($mes1,4);?></h5></td>
				<td width="11%" align="center"><h5>TOTAL</h5></td>
				<td width="11%" align="center"><h5>XLLEGAR</h5></td>
				<td width="5%" align="center"><h5>STOCK</h5></td>
				<td width="5%" align="center"><h5>XCOMPRAR</h5></td>
			</tr>
			<?	
			
			$res_resultado=mysql_query($busqueda);
			$contador=0;

			while ($contador < mysql_num_rows($res_resultado)) { 
				$ca1=mysql_result($res_resultado,$contador,"c1.cantidad");
				$ca2=mysql_result($res_resultado,$contador,"c2.cantidad");
				$ca3=mysql_result($res_resultado,$contador,"c3.cantidad");
				$ca4=mysql_result($res_resultado,$contador,"c4.cantidad");
								
				if ( $ventasmeses==1 ) { $catotal=$ca1; }
				if ( $ventasmeses==2 ) { $catotal=$ca1+$ca2; }
				if ( $ventasmeses==3 ) { $catotal=$ca1+$ca2+$ca3; }
				if ( $ventasmeses==4 ) { $catotal=$ca1+$ca2+$ca3+$ca4; }

				$stock=mysql_result($res_resultado,$contador,"stock");
				$xllegar=mysql_result($res_resultado,$contador,"xllegar");
				
				//     SE CALCULA EL PROMEDIO DE LAS VENTAS SEGUN MESES INDICADOS
				// ======================================================================
				$promedio = $catotal / $ventasmeses;
				$promedio = number_format($promedio,0,"","");	
				if ($promedio<=0) { $promedio=1; }
				$acomprar = $catotal + ($promedio*$mesesadicionales);	
				$acomprar = $acomprar - $xllegar - $stock;
				$acomprar = number_format($acomprar,0,"","");	
				
				//     SE CALCULA LOS MULTIPLOS
				// ======================================================================
				$mult =" SELECT * FROM multiplos";
				$mult.=" WHERE rangoini<='$acomprar' AND rangofin>='$acomprar'";
				$resultmult = mysql_query($mult);		
				$multiplo = 1;		
				if ( 0 < mysql_num_rows($resultmult) ) {
					$multiplo=mysql_result($resultmult,0,"multiplo");			
					$acomprar = $acomprar / $multiplo; 
					$acomprar = number_format($acomprar,0,"","");	
					
					if ($acomprar<=0) { 
						$acomprar = $multiplo;
					} else {
						$acomprar = $acomprar * $multiplo; 
						$acomprar = number_format($acomprar,0,"","");
					}	
				}	

				//     SE COMPARA LA SUMA DE LAS VENTAS DURANTE LOS MESES INDICADOS CON EL STOCK DISPONIBLE
				// ======================================================================================================
				if ( $catotal > ($xllegar+$stock) ) { ?>
					<tr>
						<td width="18%"><div align="left"><? if ( mysql_result($res_resultado,$contador,"articulos.borrado")==0 ) { echo "Ok"; } else { echo "Borrado"; } ?></div></td>
						<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"referencia")?></div></td>
						<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"descripcion")?></div></td>
						<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nompro1")?></div></td>
						<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"descripcion_corta")?></div></td>
						<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"observaciones")?></div></td>						
						<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nomfam")?></div></td>
						<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nomsubfam")?></div></td>
						<td width="11%"><div align="left"><? echo number_format(mysql_result($res_resultado,$contador,"precio_compra"),2,',','.')?></div></td>
						<td width="11%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombremoneda")?></div></td>
						<td width="11%"><div align="center"><? echo mysql_result($res_resultado,$contador,"c4.cantidad")?></div></td>
						<td width="11%"><div align="center"><? echo mysql_result($res_resultado,$contador,"c3.cantidad")?></div></td>
						<td width="11%"><div align="center"><? echo mysql_result($res_resultado,$contador,"c2.cantidad")?></div></td>
						<td width="11%"><div align="center"><? echo mysql_result($res_resultado,$contador,"c1.cantidad")?></div></td>
						<td width="11%"><div align="center"><? echo $catotal?></div></td>						
						<td width="11%"><div align="center"><? echo $xllegar?></div></td>						
						<td width="5%"><div align="center"><? echo mysql_result($res_resultado,$contador,"stock")?></div></td>
						<td width="5%"><div align="center"><? echo $acomprar ?></div></td>
					</tr>
				<? }
				$contador++;
			} ?>			
		</table>
	</body>
</html>
