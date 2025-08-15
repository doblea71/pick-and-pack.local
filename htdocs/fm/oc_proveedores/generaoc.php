<?php

	include ("../conectar.php");
	include ("../funciones/fechas.php");	

	$codproveedor=$_GET["codproveedor"];
	$ventasmeses=$_GET["ventasmeses"];
	$mesesadicionales=$_GET["mesesadicionales"];
	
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
	
	// BORRAMOS LAS TABLAS TEMPORALES
	$result = mysql_query("truncate c1;");
	$result = mysql_query("truncate c2;");
	$result = mysql_query("truncate c3;");
	$result = mysql_query("truncate c4;");
	$result = mysql_query("truncate stock1");
	
	// SE BUSCAN TODAS LAS FACTURAS INGRESADAS Y NO BORRADAS
	$consulta = "INSERT INTO stock1 ";
	$consulta.= "SELECT facturas.codfactura, concat(year(facturas.fecha), month(facturas.fecha)), factulinea.codigo, sum(factulinea.cantidad) as cantidada ";
	$consulta.= "FROM facturas ";
	$consulta.= "LEFT join factulinea ON facturas.codfactura=factulinea.codfactura ";
	$consulta.= "WHERE facturas.estado=1 and facturas.borrado=0 ";
	$consulta.= "GROUP by year(facturas.fecha), month(facturas.fecha), factulinea.codigo";
	$result = mysql_query($consulta);

	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 1
	$consulta = " insert into c1";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM articulos";
	$consulta.= " left join stock1 ON articulos.codarticulo=stock1.codigo";
	$consulta.= " Where stock1.fecha='".$mes1."';";
	$result = mysql_query($consulta);

	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 2
	$consulta = " insert into c2";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM articulos";
	$consulta.= " left join stock1 ON articulos.codarticulo=stock1.codigo";
	$consulta.= " Where stock1.fecha='".$mes2."';";
	$result = mysql_query($consulta);
	
	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 3
	$consulta = " insert into c3";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM articulos";
	$consulta.= " left join stock1 ON articulos.codarticulo=stock1.codigo";
	$consulta.= " Where stock1.fecha='".$mes3."';";
	$result = mysql_query($consulta);
	
	// INSERTAMOS LOS ARTICULOS QUE SE VENDIERON EL MES 4
	$consulta = " insert into c4";
	$consulta.= " select articulos.codarticulo, stock1.fecha, stock1.cantidad";
	$consulta.= " FROM articulos";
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
	if ($codproveedor <> 0) { $where.=" AND (articulos.codproveedor1='$codproveedor' OR articulos.codproveedor2='$codproveedor')"; }
	
	$where.=" ORDER BY articulos.borrado asc, articulos.stock asc";
	$busqueda =" SELECT articulos.descripcion_corta, articulos.xllegar, articulos.codarticulo, articulos.referencia, articulos.descripcion, articulos.precio_compra, articulos.stock, articulos.stock_minimo,";
    $busqueda.=" familias.nombre as nomfam, subfamilias.nombre as nomsubfam, proveedores.factorprecio as ivaproveedor, proveedores.codpais as codipas, paises.nombrepais as nompaisar,";
	$busqueda.=" proveedores.nombre as nompro1, c1.fecha, c1.cantidad, c2.fecha, c2.cantidad, c3.fecha, c3.cantidad, c4.fecha, c4.cantidad, articulos.borrado, ";
    $busqueda.=" articulos.observaciones, monedas.nombremoneda, proveedores.codmoneda as codigom, familias.codfamilia as codfamilia, ";
    $busqueda.=" articulos.precio_compra ";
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

	$res_resultado=mysql_query($busqueda);
	$numreg=mysql_num_rows($res_resultado);
	if ( $numreg > 0 ) { 

		//     SE GENERAN UNA  ORDEN DE COMPRA PARA EL PROVEEDORE SELECCIONADO
		// ==============================================================================
		$fecha=date("Y-m-d");
		$codipas=mysql_result($res_resultado,0,"codipas");
		$ivaproveedor=mysql_result($res_resultado,0,"ivaproveedor");		
		if ( $codipas<>1 ) {
			$iva=$ivaproveedor; 
		} else {
			$iva=$ivacompra;
		} 
		$observacion="OC generada por el sistema ...";
		$codmoneda=$codigom;

		$query_operacion =" INSERT INTO oc_albaranesp ( codmoneda, observacion, codoc, fecha, iva, codproveedor, estado ) ";					
		$query_operacion.=" VALUES ('$codmoneda', '$observacion', '', '$fecha', '$iva', '$codproveedor', '1' )";					
		$rs_operacion=mysql_query($query_operacion);
		$codoc=mysql_insert_id();
	
		//     SE INGRESAN LOS REGISTROS DE LA ORDEN DE COMPRA
		// ==========================================================
		$contador=0; $baseimp=0; $registros=0;
		while ($contador < $numreg) { 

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
				$acomprar = number_format($acomprar,0,"","");
			}	
			$cantidad=$acomprar;
				
			//     SE COMPARA LA SUMA DE LAS VENTAS DURANTE LOS MESES INDICADOS CON EL STOCK DISPONIBLE MAS LOS POR LLEGAR
			// ===========================================================================================================================
			if ( $catotal > ($xllegar+$stock) ) {

				$codfamilia=mysql_result($res_resultado,$contador,"codfamilia");
				$codigo=mysql_result($res_resultado,$contador,"codarticulo");

				$precio=mysql_result($res_resultado,$contador,"precio_compra");
				$importe=mysql_result($res_resultado,$contador,"precio_compra")*$cantidad;
				$dcto=0;
					
				$sel_insertar =" INSERT INTO oc_albalineap (codoc,codproveedor,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) ";
				$sel_insertar.=" VALUES ('$codoc','$codproveedor','','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto') ";
				$rs_insertar=mysql_query($sel_insertar);

				// SE AGREGAN LOS ARTICULOS A LOS PRODUCTOS POR LLEGAR
				//================================================================
				$sel_articulos="UPDATE articulos SET xllegar=xllegar+$cantidad WHERE codarticulo='$codigo'";
				$rs_articulos=mysql_query($sel_articulos);					
				
				$baseimp=$baseimp+$importe;		
				$registros=$registros+1;
			}
			$contador++;
		}			
		//     SI HAY REGISTROS SE ACTUALIZAN LOS TOTALES , SI NO  SE ELIMINA LA OC
		// ===============================================================================
		if ($registros>0) {
			$subtot=$baseimp;
			$baseiva=$subtot*(number_format($iva,2,",",".")/100);
			$preciotot=$subtot+$baseiva; 	

			$sel_act="UPDATE oc_albaranesp SET totaloc='$preciotot' WHERE codoc='$codoc'";
			$rs_act=mysql_query($sel_act);

			?><script>
				alert ("La Orden de Compra ha sido generada correctamente...");
			</script><?			
		} else {
			$sel_act="UPDATE oc_albaranesp SET borrado=1 WHERE codoc='$codoc'";
			$rs_act=mysql_query($sel_act);

			?><script>
				alert ("No se requiere generar Orden de Compra para este proveedor ...");
			</script><?			
		}	
	} else {
		?><script>
			alert ("No hay productos con bajo stock para este Proveedor...");
		</script><?			
	}
?>			
<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
