<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?> 
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">
	function pon_prefijo(catxmayor,referencia,descripcion,preciod,preciom) {
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.referencia.value=referencia;
		opener.document.formulario_lineas.cantidad.value=1;
		opener.document.getElementById("cantidad").focus();
		opener.document.getElementById("cantidad").select();

		tipocli=opener.document.getElementById("tipocli").value;
		if (tipocli==catxmayor) {
			opener.document.getElementById("precio").value=preciom;
			opener.document.getElementById("importe").value=preciom;
		} else {	
			opener.document.getElementById("precio").value=preciod;
			opener.document.getElementById("importe").value=preciod;
		}		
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
	$referencia=$_GET["referencia"];
	$consulta="SELECT * FROM articulos WHERE referencia='$referencia' AND borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {

		$descripcion=mysql_result($rs_tabla,0,"descripcion");
		$referencia=mysql_result($rs_tabla,0,"referencia");
		
		// Precio al detalle
		$precio_tienda=mysql_result($rs_tabla,0,"precio_tienda");
		// Precio al detalle con iva
		$precio_almacen=mysql_result($rs_tabla,0,"precio_almacen");		

		// Precio al por mayor
		$precio_iva=mysql_result($rs_tabla,0,"precio_iva");
		// Precio al por mayor con iva
		$precio_pvp=mysql_result($rs_tabla,0,"precio_pvp");			
		
		$precio_tienda=$precio_tienda-($precio_tienda*($tarifacliente/100));		
		$precio_iva=$precio_iva-($precio_iva*($tarifacliente/100));		
		$precio_pvp=$precio_pvp-($precio_pvp*($tarifacliente/100));			
	
		?>
		<script language="javascript">
			pon_prefijo('<?php echo $catxmayor?>','<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_almacen,0,"","")?>','<?php echo number_format($precio_pvp,0,"","")?>');
		</script>
		<? 
	} else { ?>
		<script language="javascript">
			alert ("No existe un articulo con ese codigo ...");
			limpiar();			
		</script>		
	<? } ?>
</body>
</html>
