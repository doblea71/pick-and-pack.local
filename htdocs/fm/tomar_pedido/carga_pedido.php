<?php

	include ("../conectar.php");
	include ("../funciones/graba_stock.php");	
	include ("../funciones/trae_parametros.php");		

	$directdatos='../xml_dte/pedidos/';
	$nombredelarchivo=$_GET["nombre_archivo"];
	
	echo "<br>Se inicia el proceso de carga de pedido ... <br><br>";	
	
	$query_tmp="SELECT * FROM clientes WHERE codcliente=2 ";
	$rs_tmp=mysql_query($query_tmp);
	if ( 0 < mysql_num_rows($rs_tmp)) {
		$codcliente=mysql_result($rs_tmp,0,"codcliente");	
		$codvendedor=mysql_result($rs_tmp,0,"codvendedor");	

		$query_tmp="SELECT * FROM direcciones WHERE codcliente=2 ";
		$rs_tmp=mysql_query($query_tmp);
		if ( 0 < mysql_num_rows($rs_tmp)) {
			$coddireccion=mysql_result($rs_tmp,0,"coddireccion");	
		}
	} 
	
	$fecha=date("Y-m-d");
	$iva=19;
	$observacion='Carga pedido desde excel';
	$dctofactura=0;
	$local=1;
	$impresora=1;
	
	$query_operacion = " INSERT INTO pedidos ";
	$query_operacion.= " (codpedido, fecha, iva, codcliente, coddir, codvendedor, estado, borrado, observacion, descuentototal, local, impresora)";
	$query_operacion.= " VALUES ";
	$query_operacion.= " ('', '$fecha', '$iva', '$codcliente', '$coddireccion', '$codvendedor', '1', '0', '$observacion', '$dctofactura', $local, $impresora)";					
	$rs_operacion=mysql_query($query_operacion);
	$codpedido=mysql_insert_id();
		
	$query_tmp="SELECT * FROM carga_pedidos WHERE archivo='$nombredelarchivo' ORDER BY id ASC";
	$rs_tmp=mysql_query($query_tmp);
	$contador=0;
	$totalconiva=0;
	$baseimponible=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		$codigo=trim(mysql_result($rs_tmp,$contador,"codigo"));
		$descripcion=mysql_result($rs_tmp,$contador,"descripcion");
		$cantidad=mysql_result($rs_tmp,$contador,"cantidad");

		$query_articulo="SELECT * FROM articulos WHERE trim(referencia)='$codigo' ";
		$rs_articulo=mysql_query($query_articulo);
		if ( 0 < mysql_num_rows($rs_articulo)) {
			$descripcion=mysql_result($rs_articulo,0,"descripcion");	

			$precio_detalle=mysql_result($rs_articulo,0,"precio_almacen");	
			$precio_mayor=mysql_result($rs_articulo,0,"precio_pvp");	
			$precio_embalaje=mysql_result($rs_articulo,0,"precio_cataiva");	
			
			$precio_detalle_neto=mysql_result($rs_articulo,0,"precio_tienda");	
			$precio_mayor_neto=mysql_result($rs_articulo,0,"precio_iva");	
			$precio_embalaje_neto=mysql_result($rs_articulo,0,"precio_catalogo");
			
			$codfamilia=mysql_result($rs_articulo,0,"codfamilia");	
			$codarticulo=mysql_result($rs_articulo,0,"codarticulo");	
			
			$precio=$precio_detalle_neto;
			$pre_iva=$precio_detalle;
			$importe=$precio*$cantidad;
			$importe_iva=$pre_iva*$cantidad;
			$dcto=0;
			$bodega=1;
			$glosa='';
				
			$baseimponible = $baseimponible + $importe;	 // Acumula el valor total sin IVA de productos NO excentos	
			$totalconiva = $totalconiva + $importe_iva;		

			$sel_insertar = " INSERT INTO pedidolinea ";
			$sel_insertar.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto, bodega, glosa, pre_iva, importe_iva) ";
			$sel_insertar.= " VALUES "; 
			$sel_insertar.= " ('$codpedido','$contador','$codfamilia','$codarticulo','$cantidad','$precio','$importe','$dcto', $bodega, '$glosa', '$pre_iva', $importe_iva)";
			$rs_insertar=mysql_query($sel_insertar);		
			
			if ( 1==param( 'emitepedido', 'estado' ) ) {
				cambia_stock( $codarticulo, $bodega, 'RESTA', $cantidad );			
			}	
			
		} else {
			echo "( $codigo - $descripcion ) No existe ... <br>";
		}
		$contador++;
	}
		
	$sel_act="UPDATE pedidos SET totalfactura='$totalconiva' WHERE codpedido='$codpedido'";
	$rs_act=mysql_query($sel_act);
	
	$query_tmp="DELETE from carga_pedidos WHERE archivo='$nombredelarchivo' ";
	$rs_tmp=mysql_query($query_tmp);

	echo "<br>Fin ingreso de pedido desde excel (CSV) ... <br>";

?>
