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
	function pon_prefijo( pcompra,margen_detalle,margen_mayor,margen_embalaje,codbarras,descripcion,preciod,preciom,precio_cataiva ) {
	
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.codbarras.value=codbarras;
		opener.document.formulario_lineas.cantidad.value=1;	
		opener.document.getElementById("cantidad").focus();
		opener.document.getElementById("cantidad").select();

		opener.document.getElementById("margendetalle").value=margen_detalle;
		opener.document.getElementById("margenmayor").value=margen_mayor;
		opener.document.getElementById("margenembalaje").value=margen_embalaje;		

		opener.document.getElementById("detconiva").value=preciod;
		opener.document.getElementById("mayconiva").value=preciom;
		opener.document.getElementById("embconiva").value=precio_cataiva;
		
		opener.document.getElementById("precio").value=pcompra;
		opener.document.getElementById("importe").value=pcompra;		
		tipocli=opener.document.getElementById("tipocli").value;
		/*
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
		*/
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
		//$consulta="SELECT * FROM articulos WHERE codigobarras='$codbarras' AND articulos.borrado=0";
		$consulta = " SELECT margen_detalle, margen_mayor, margen_embalaje, codarticulo, descripcion, codigobarras, referencia, ";
		$consulta.= " precio_tienda, precio_iva, precio_pvp, precio_almacen, precio_compra, precio_cataiva, codproveedor1, precio_catalogo ";
		$consulta.= " FROM articulos WHERE codigobarras='$codbarras' AND borrado=0";
	}
	if ($llamada==1) {
		//$consulta = "SELECT * FROM articulos WHERE referencia='$busqcaprod' AND articulos.borrado=0";
		$consulta = " SELECT margen_detalle, margen_mayor, margen_embalaje, codarticulo, descripcion, codigobarras, referencia, ";
		$consulta.= " precio_tienda, precio_iva, precio_pvp, precio_almacen, precio_compra, precio_cataiva, codproveedor1, precio_catalogo ";
		$consulta.= " FROM articulos WHERE referencia='$busqcaprod' AND borrado=0";
	}
	if ($llamada==2) {
		//$consulta="SELECT * FROM articulos WHERE descripcion='$busqcaproddesc' AND articulos.borrado=0";
		$consulta = " SELECT margen_detalle, margen_mayor, margen_embalaje, codarticulo, descripcion, codigobarras, referencia, ";
		$consulta.= " precio_tienda, precio_iva, precio_pvp, precio_almacen, precio_compra, precio_cataiva, codproveedor1, precio_catalogo ";
		$consulta.= " FROM articulos WHERE descripcion='$busqcaproddesc' AND borrado=0";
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
		
		$margen_detalle=mysql_result($rs_tabla,0,"margen_detalle");				
		$margen_mayor=mysql_result($rs_tabla,0,"margen_mayor");				
		$margen_embalaje=mysql_result($rs_tabla,0,"margen_embalaje");	
		
		$precio_compra=mysql_result($rs_tabla,0,"precio_compra");				
		
		$precio_cataiva=$precio_cataiva-($precio_cataiva*($tarifacliente/100));		
		$precio_almacen=$precio_almacen-($precio_almacen*($tarifacliente/100));		
		$precio_pvp=$precio_pvp-($precio_pvp*($tarifacliente/100));			

		?>
		<script language="javascript">
			pon_prefijo('<?php echo $precio_compra?>','<?php echo $margen_detalle?>','<?php echo $margen_mayor?>', '<?php echo $margen_embalaje?>','<?php echo $codbarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio_almacen?>','<?php echo $precio_pvp?>','<?php echo $precio_cataiva?>');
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
