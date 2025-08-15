<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?> 
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">
	function pon_prefijo(referencia,descripcion,preciod,preciom,precio_cataiva) {
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.referencia.value=referencia;
		opener.document.formulario_lineas.cantidad.value=1;
		opener.document.getElementById("cantidad").focus();
		opener.document.getElementById("cantidad").select();
		iva=opener.document.getElementById("iva").value;

		opener.document.getElementById("precio").value=preciod;
		opener.document.getElementById("importe").value=preciod;
		preciosiniva=(preciod*1)/(1+(iva/100));					
		opener.document.getElementById("preciosiva").value=redondear(preciosiniva,0);		
		tipocli=opener.document.getElementById("tipocli").value;
		if (tipocli==1) {
			opener.document.getElementById("precio").value=preciod;
			opener.document.getElementById("importe").value=preciod;
			preciosiniva=(preciod*1)/(1+(iva/100));					
			opener.document.getElementById("preciosiva").value=redondear(preciosiniva,0);
		}			
		if (tipocli==2) {
			opener.document.getElementById("precio").value=preciom;
			opener.document.getElementById("importe").value=preciom;
			preciosiniva=(preciom*1)/(1+(iva/100));					
			opener.document.getElementById("preciosiva").value=redondear(preciosiniva,0);
		} 
		if (tipocli==3) {
			opener.document.getElementById("precio").value=precio_cataiva;
			opener.document.getElementById("importe").value=precio_cataiva;
			preciosiniva=(precio_cataiva*1)/(1+(iva/100));					
			opener.document.getElementById("preciosiva").value=redondear(preciosiniva,0);
		} 
	}
			
	function redondear(cantidad, decimales) {
		var cantidad = parseFloat(cantidad);
		var decimales = parseFloat(decimales);
		//decimales = (!decimales ? 2 : decimales);
		return Math.round(cantidad * Math.pow(10, decimales)) / Math.pow(10, decimales);0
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
<? include ("../conectar.php"); ?>
<body>
<?
	$referencia=$_GET["referencia"];
	$tarifacliente=$_GET["tarifacliente"];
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

		// Precio por catalogo
		$precio_catalogo=mysql_result($rs_tabla,0,"precio_catalogo");
		// Precio por catalogo con iva
		$precio_cataiva=mysql_result($rs_tabla,0,"precio_cataiva");				
		
		$precio_cataiva=$precio_cataiva-($precio_cataiva*($tarifacliente/100));		
		$precio_almacen=$precio_almacen-($precio_almacen*($tarifacliente/100));		
		$precio_pvp=$precio_pvp-($precio_pvp*($tarifacliente/100));			
		?>
		<script language="javascript">
			pon_prefijo('<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_almacen,0,"","")?>','<?php echo number_format($precio_pvp,0,"","")?>','<?php echo number_format($precio_cataiva,0,"","")?>');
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
