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
	function pon_prefijo(codbarras,descripcion,preciod,preciom,precio_cataiva) {
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.codbarras.value=codbarras;
		opener.document.formulario_lineas.cantidad.value=1;	
		opener.document.getElementById("cantidad").focus();
		opener.document.getElementById("cantidad").select();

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
			opener.document.getElementById("precio").value=precio_cataiva;
			opener.document.getElementById("importe").value=precio_cataiva;
		} 
	}

	function limpiar(llamada) {
		opener.document.formulario_lineas.descripcion.value="";
		opener.document.formulario_lineas.precio.value="";
		opener.document.formulario_lineas.importe.value="";
		opener.document.formulario_lineas.codbarras.value="";
		opener.document.formulario_lineas.cantidad.value=1;
		opener.document.formulario_lineas.descuento.value="";
		if (llamada==0) {	
			opener.document.formulario_lineas.codbarras.focus();
		} else {
			opener.document.getElementById("busqcaprod").focus();
		}		
	}
</script>
<? include ("../conectar.php"); ?>
<body>
<?
	$codbarras=$_GET["codbarras"];
	$tarifacliente=$_GET["tarifacliente"];	
	$busqcaprod=$_GET["busqcaprod"];	
	$busqcaproddesc=$_GET["busqcaproddesc"];	
	$llamada=$_GET["llamada"];	
	
	if ($llamada==0) {
		$consulta="SELECT * FROM articulos WHERE codigobarras='$codbarras' AND articulos.borrado=0";
	}
	if ($llamada==1) {
		$consulta="SELECT * FROM articulos WHERE referencia LIKE '$busqcaprod%' AND articulos.borrado=0";
	}
	if ($llamada==2) {
		$consulta="SELECT * FROM articulos WHERE descripcion LIKE '%$busqcaproddesc%' AND articulos.borrado=0";
	}		
	
	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {

		$descripcion=mysql_result($rs_tabla,0,"descripcion");
		$codbarras=mysql_result($rs_tabla,0,"codigobarras");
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
		
		$precio_catalogo=$precio_catalogo-($precio_catalogo*($tarifacliente/100));		
		$precio_tienda=$precio_tienda-($precio_tienda*($tarifacliente/100));		
		$precio_iva=$precio_iva-($precio_iva*($tarifacliente/100));			

		?>
		<script language="javascript">
			pon_prefijo('<?php echo $codbarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio_tienda?>','<?php echo $precio_iva?>','<?php echo $precio_catalogo?>');
		</script>
		<? 
	} else { ?>
		<script language="javascript">
			alert ("No existe un articulo con ese codigo ...");
			limpiar(<?php echo $llamada?>);			
		</script>		
	<? } ?>
</body>
</html>
