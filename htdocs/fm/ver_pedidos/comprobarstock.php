<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?> 
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">
	function pon_prefijo(catxmayor,cantidad,stock,stock_minimo,referencia,descripcion,preciod,preciom) {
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
		
		tipocli=opener.document.getElementById("tipocli").value;
		if (tipocli==catxmayor) {
			opener.document.getElementById("precio").value=preciom;
			opener.document.getElementById("importe").value=preciom;
		} else {	
			opener.document.getElementById("precio").value=preciod;
			opener.document.getElementById("importe").value=preciod;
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
		opener.document.formulario_lineas.referencia.focus();
	}
</script>
<? include ("../conectar.php"); ?>
<body>
<?
	$cantidad=$_GET["cantidad"];
	$referencia=$_GET["referencia"];
	$consulta="SELECT articulos.* FROM articulos WHERE referencia='$referencia' AND articulos.borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {

		$descripcion=mysql_result($rs_tabla,0,"descripcion");
		$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
		$precio=mysql_result($rs_tabla,0,"precio_almacen");
		$stock=mysql_result($rs_tabla,0,"stock");
		$stock_minimo=mysql_result($rs_tabla,0,"stock_minimo");
		
		// Precio al detalle
		$precio_tienda=mysql_result($rs_tabla,0,"precio_tienda");
		// Precio al detalle con iva
		$precio_almacen=mysql_result($rs_tabla,0,"precio_almacen");		

		// Precio al por mayor
		$precio_iva=mysql_result($rs_tabla,0,"precio_iva");
		// Precio al por mayor con iva
		$precio_pvp=mysql_result($rs_tabla,0,"precio_pvp");				
		
		$precio_almacen=$precio_almacen-($precio_almacen*($tarifacliente/100));		
		$precio_pvp=$precio_pvp-($precio_pvp*($tarifacliente/100));			
	
		?><script language="javascript">
			pon_prefijo('<?php echo $catxmayor?>','<?php echo $cantidad?>','<?php echo $stock?>','<?php echo $stock_minimo?>','<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_almacen,0,"","")?>','<?php echo number_format($precio_pvp,0,"","")?>');
		</script><? 
	} else { ?>
		<script language="javascript">
			alert ("No existe un articulo con ese codigo ...");
			limpiar();			
		</script>		
	<? } ?>
</body>
</html>
