<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 	
	include ("../funciones/trae_parametros.php");	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">
		function pon_prefijo(codpedidotmp,catpedi, cantdesp, stomin,editaprecio,cantidad,stock,stock_minimo,codbarras,descripcion,preciod,preciom,precio_cataiva) {
		
			var audio = new Audio('alerta-nextel-ringtones.mp3');
			catpedi=catpedi*1;
			cantdesp=cantdesp*1;
			cantidad=cantidad*1;
			if ( catpedi < cantdesp+cantidad ) {
				audio.play();
				alert("No puede despachar mas productos que los solicitados ...");
				opener.document.formulario_lineas.cantidad.select();						
				return;
			} else {
				//alert("catpedi : "+catpedi+" cantdesp : "+cantdesp+" cantidad : "+cantidad+"codpedidotmp :"+codpedidotmp);
				opener.document.formulario_lineas.producton.value="nuevo";						
				opener.document.formulario_lineas.submit();
				opener.document.formulario_producto.submit();
			}
			
		/*
			if ( stomin=='SI' ) {
				if ( (stock-stock_minimo-cantidad) <= 0 ) {
					if (!confirm ("\nArticulo bajo stock minimo !!!\n\n"+"Quedan :"+stock+" articulos\nEl stock minimo definido es :"+stock_minimo+"\n\nDesea confirmar de todas formas ?\n  ")) {
						limpiar();	
						return;
					}
				}	
				else { 
					if ( (stock-stock_minimo-cantidad) <= 10 ) {
						alert ("\nArticulo cerca de stock minimo!!\n\n"+"Quedan :"+stock+" articulos\nStock minimo definido es :"+stock_minimo+"\n  ")
					}
				}	
			}	
			opener.document.getElementById("importe").value=opener.document.getElementById("precio").value*cantidad;
			
			opener.document.formulario_lineas.descripcion.value=descripcion;
			opener.document.formulario_producto.codbarras.value=codbarras;
			opener.document.formulario_lineas.cantidad.value=cantidad;		
			
			if ( editaprecio==1 ) {
				opener.document.formulario_lineas.precio.focus();	
				opener.document.formulario_lineas.precio.select();		
			}
			
		*/
			
			//opener.document.formulario_producto.busqcaprod.focus();
			//opener.document.formulario_lineas.submit();
			
		}

		function limpiar() {
			opener.document.formulario_lineas.descripcion.value="";
			opener.document.formulario_lineas.precio.value="";
			opener.document.formulario_lineas.importe.value="";
			opener.document.formulario_producto.codbarras.value="";
			opener.document.formulario_lineas.cantidad.value=1;
			opener.document.formulario_lineas.descuento.value="";
			//opener.document.formulario_producto.codbarras.focus();
		}
	</script>
	<body>
		<?
		$cantidad=$_GET["cantidad"];
		$codbarras=$_GET["codbarras"];
		$tarifacliente=$_GET["tarifacliente"];		
		$bodega=$_GET["bodega"];		
		$usuarioj=$_GET["usuarioj"];		
		$editaprecio=$_GET["editaprecio"];		
		$foliodte=$_GET["foliodte"];		
		$codpedidotmp=$_GET["codpedidotmp"];		
		
		//=======================================================================
		//  SUMA cantidad del producto en el pedido
		//=======================================================================
		$consulta = " SELECT *, sum( cantidad ) as tot_can  ";
		$consulta.= " FROM pedidolinea ";
		$consulta.= " LEFT JOIN articulos ON articulos.codarticulo=pedidolinea.codigo ";
		$consulta.= " WHERE ";
		$consulta.= " pedidolinea.codpedido='$foliodte' AND ";
		$consulta.= " articulos.codigobarras='$codbarras' AND ";
		$consulta.= " articulos.borrado=0 ";
		$consulta.= " GROUP BY pedidolinea.codpedido='$foliodte' AND articulos.codigobarras='$codbarras' ";
		$rs_tabla = mysql_query($consulta);
		if ( mysql_num_rows($rs_tabla)>0) { 
			$tot_can=mysql_result($rs_tabla,0,"tot_can"); 
			$numlinea=mysql_result($rs_tabla,0,"pedidolinea.numlinea");
		}
		
		//=======================================================================
		//  SUMA cantidad del producto en el despacho
		//=======================================================================
		$consulta = " SELECT *, sum( cantidad ) as tot_cand ";
		$consulta.= " FROM despachoslineatmp ";
		$consulta.= " LEFT JOIN articulos ON articulos.codarticulo=despachoslineatmp.codigo ";
		$consulta.= " WHERE ";
		$consulta.= " despachoslineatmp.cod_despacho='$codpedidotmp' AND ";
		$consulta.= " articulos.codigobarras='$codbarras' AND ";
		$consulta.= " articulos.borrado=0 ";
		$consulta.= " GROUP BY despachoslineatmp.cod_despacho='$foliodte' AND articulos.codigobarras='$codbarras' ";
		$rs_tabla = mysql_query($consulta);
		if ( mysql_num_rows($rs_tabla)>0) { $tot_cand=mysql_result($rs_tabla,0,"tot_cand"); }

		if ( $tot_can==$tot_cand+$cantidad ) {
			$consulta = " UPDATE pedidolinea ";
			$consulta.= " SET ";
			$consulta.= " pedidolinea.codfamilia=1 ";
			$consulta.= " WHERE ";
			$consulta.= " pedidolinea.codpedido='$foliodte' AND ";
			$consulta.= " pedidolinea.numlinea='$numlinea' ";
			$rs_tabla = mysql_query($consulta);
		}
		
		//=====================================================================================
		// BUSCAR STOCK PARA EL PRODUCTO EN LA BODEGA SELECCIONADA PARA EL USUARIO LOGUEADO
		//=====================================================================================
		$consulta = " SELECT * ";
		$consulta.= " FROM stock_productos ";
		$consulta.= " LEFT JOIN bodega_usuarios ON bodega_usuarios.ubicacion=stock_productos.codubicacion ";
		$consulta.= " LEFT JOIN articulos ON articulos.codarticulo=stock_productos.codproducto ";
		$consulta.= " WHERE ";
		$consulta.= " bodega_usuarios.usuario=$usuarioj AND ";
		$consulta.= " articulos.codigobarras='$codbarras' AND ";
		$consulta.= " stock_productos.codubicacion=$bodega AND ";
		$consulta.= " articulos.borrado=0 ";
		$rs_tabla = mysql_query($consulta);
		
		if (mysql_num_rows($rs_tabla)>0) {

			$descripcion=mysql_result($rs_tabla,0,"descripcion");
			$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
			$stock=mysql_result($rs_tabla,0,"cantidad");
			$stock_minimo=mysql_result($rs_tabla,0,"stock_minimo");
			
			// Precio al detalle
			$precio_tienda=mysql_result($rs_tabla,0,"precio_tienda");
			// Precio al detalle con iva
			$precio_almacen=mysql_result($rs_tabla,0,"precio_almacen");		

			// Precio al por mayor
			$precio_iva=mysql_result($rs_tabla,0,"precio_iva");
			// Precio al por mayor con iva
			$precio_pvp=mysql_result($rs_tabla,0,"precio_pvp");			
		
			// Precio por catalogo
			$precio_catalogo=mysql_result($rs_tabla,0,"precio_catalogo");
			// Precio por catalogo con iva
			$precio_cataiva=mysql_result($rs_tabla,0,"precio_cataiva");				
			
			$precio_cataiva=$precio_cataiva-($precio_cataiva*($tarifacliente/100));		
			$precio_almacen=$precio_almacen-($precio_almacen*($tarifacliente/100));		
			$precio_pvp=$precio_pvp-($precio_pvp*($tarifacliente/100));		

			$stomin=param( 'stock_minimo', 'valor' );			
			?><script language="javascript">
				pon_prefijo('<?php echo $codpedidotmp?>','<?php echo number_format($tot_can,0,"","")?>','<?php echo number_format($tot_cand,0,"","")?>','<?php echo $stomin?>','<?php echo $editaprecio?>','<?php echo $cantidad?>','<?php echo $stock?>','<?php echo $stock_minimo?>','<?php echo $codbarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_almacen,0,"","")?>','<?php echo number_format($precio_pvp,0,"","")?>','<?php echo number_format($precio_cataiva,0,"","")?>');
			</script><? 
		} else { ?>
			<script language="javascript">
				// alert ("No hay stock para ese articulo en la bodega indicada ...");
				// limpiar();
				pon_prefijo('<?php echo $codpedidotmp?>','<?php echo number_format($tot_can,0,"","")?>','<?php echo number_format($tot_cand,0,"","")?>','<?php echo $stomin?>','<?php echo $editaprecio?>','<?php echo $cantidad?>','<?php echo $stock?>','<?php echo $stock_minimo?>','<?php echo $codbarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_almacen,0,"","")?>','<?php echo number_format($precio_pvp,0,"","")?>','<?php echo number_format($precio_cataiva,0,"","")?>');
			</script>		
		<? } ?>
	</body>
</html>
