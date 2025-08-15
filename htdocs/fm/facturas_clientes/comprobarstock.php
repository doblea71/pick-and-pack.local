<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
?> 
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
	<script language="javascript">
		function pon_prefijo( cantidad,stock,stock_minimo,referencia,descripcion,preciod,preciom,preciocataiva) {
			if ( (stock-stock_minimo-cantidad) <= 0 ) {
				if (!confirm ("\nArticulo bajo stock minimo!!\n\n"+"Quedan :"+stock+" articulos\nEl stock minimo definido es :"+stock_minimo+"\n\nDesea confirmar de todas formas ?\n  ")) {
					limpiar();	
					return;
				}
			}	
			else { 
				if ( (stock-stock_minimo-cantidad) <= 10 ) {
					alert ("\nArticulo cerca de stock minimo!!\n\n"+"Quedan :"+stock+" articulos\nStock minimo definido es :"+stock_minimo+"\n  ")
				}
			}	
			
			opener.document.getElementById("precio").value=preciod;
			opener.document.getElementById("importe").value=preciod;
			tipocli=opener.document.getElementById("tipocli").value;
			if (tipocli==1) {	
				opener.document.getElementById("precio").value=preciod;
				opener.document.getElementById("importe").value=preciod;
			}		
			if (tipocli==2) {
				opener.document.getElementById("precio").value=preciom;
				opener.document.getElementById("importe").value=preciom;
			}
			if (tipocli==3) {	
				opener.document.getElementById("precio").value=preciocataiva;
				opener.document.getElementById("importe").value=preciocataiva;
			}		
			
			opener.document.formulario_lineas.descripcion.value=descripcion;
			opener.document.formulario_lineas.referencia.value=referencia;
			opener.document.formulario_lineas.precio.focus();	
			opener.document.formulario_lineas.precio.select();
		}
		
		function limpiar() {
			opener.document.formulario_lineas.descripcion.value="";
			opener.document.formulario_lineas.precio.value="";
			opener.document.formulario_lineas.importe.value="";
			opener.document.formulario_lineas.referencia.value="";
			opener.document.formulario_lineas.cantidad.value=1;
			opener.document.formulario_lineas.descuento.value="";
			opener.document.formulario_lineas.referencia.focus();
		}
	</script>
<body>
<?
	$cantidad=$_GET["cantidad"];
	$tarifacliente=$_GET["tarifacliente"];
	$referencia=$_GET["referencia"];
	//	$consulta = " SELECT articulos.* FROM articulos WHERE referencia='$referencia' AND articulos.borrado=0";
	
	$consulta = " SELECT articulos.*, sum(stock_productos.cantidad) as cantstock ";
	$consulta.= " FROM articulos ";
	$consulta.= " LEFT JOIN stock_productos ";
	$consulta.= " ON stock_productos.codproducto=articulos.codarticulo ";
	$consulta.= " WHERE stock_productos.codubicacion<>1 AND referencia='$referencia' AND articulos.borrado=0 ";
	$consulta.= " GROUP BY codarticulo ";
	
	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {

		$descripcion=mysql_result($rs_tabla,0,"descripcion");
		$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
		$stock=mysql_result($rs_tabla,0,"cantstock");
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
	
		?><script language="javascript">
			pon_prefijo('<?php echo $cantidad?>','<?php echo $stock?>','<?php echo $stock_minimo?>','<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_almacen,0,"","")?>','<?php echo number_format($precio_pvp,0,"","")?>','<?php echo number_format($precio_cataiva,0,"","")?>');
		</script><? 
	} else { ?>
		<script language="javascript">
			alert ("No existe un articulo con ese codigo ...");
			limpiar();			
		</script>		
	<? } ?>
</body>
</html>
