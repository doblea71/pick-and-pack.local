<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?> 
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">
	function pon_prefijo(cantidad,stock,stock_minimo,referencia,descripcion,precio) {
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
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.precio.value=Math.round(precio);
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
		opener.document.formulario_lineas.referencia.focus();
	}
</script>
<? include ("../conectar.php"); ?>
<body>
<?
	$cantidad=$_GET["cantidad"];
	$referencia=$_GET["referencia"];
	$tarifacliente=$_GET["tarifacliente"];	
	
	$consulta = " SELECT articulos.*, sum(stock_productos.cantidad) as cantstock ";
	$consulta.= " FROM articulos ";
	$consulta.= " LEFT JOIN stock_productos ";
	$consulta.= " ON stock_productos.codproducto=articulos.codarticulo ";
	$consulta.= " WHERE stock_productos.codubicacion<>1 AND referencia='$referencia' AND articulos.borrado=0 ";
	$consulta.= " GROUP BY codarticulo ";	

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {

		$descripcion=mysql_result($rs_tabla,0,"descripcion");
		$precio_tienda=mysql_result($rs_tabla,0,"precio_tienda");
		$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
		$precio=mysql_result($rs_tabla,0,"precio_almacen");
		$stock=mysql_result($rs_tabla,0,"cantstock");
		$stock_minimo=mysql_result($rs_tabla,0,"stock_minimo");
		
		$precio_tienda=$precio_tienda-($precio_tienda*($tarifacliente/100));		
	
		?><script language="javascript">
			pon_prefijo('<?php echo $cantidad?>','<?php echo $stock?>','<?php echo $stock_minimo?>','<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio_tienda?>');
		</script><? 
	} else { ?>
		<script language="javascript">
			alert ("No existe un articulo con ese codigo ...");
			limpiar();			
		</script>		
	<? } ?>
</body>
</html>
