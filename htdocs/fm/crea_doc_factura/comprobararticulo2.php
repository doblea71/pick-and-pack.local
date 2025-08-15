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
	function pon_prefijo(det_coniva,may_coniva,cat_coniva,codbarras,descripcion,preciod,preciom,precioe) {
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.codbarras.value=codbarras;
		opener.document.formulario_lineas.cantidad.value=1;	
		opener.document.getElementById("cantidad").focus();
		opener.document.getElementById("cantidad").select();

		opener.document.getElementById("precio").value=preciod;
		opener.document.getElementById("importe").value=preciod;		
		
		codcategoria=opener.document.getElementById("tipocli").value;
		if ( codcategoria>0 ) { 
			precio_defaul=codcategoria;  
		} else {
			precio_defaul=opener.document.getElementById("precio_defaul").value;
		}	
		
		if (precio_defaul==1) {
			opener.document.getElementById("precio").value=preciod;
			opener.document.getElementById("preneto").value=det_coniva;
			opener.document.getElementById("importe").value=preciod;
		}		
		if (precio_defaul==2) {
			opener.document.getElementById("precio").value=preciom;
			opener.document.getElementById("preneto").value=may_coniva;
			opener.document.getElementById("importe").value=preciom;
		} 
		if (precio_defaul==3) {
			opener.document.getElementById("precio").value=precioe;
			opener.document.getElementById("preneto").value=cat_coniva;
			opener.document.getElementById("importe").value=precioe;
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
		//$consulta="SELECT * FROM articulos WHERE referencia LIKE '$busqcaprod%' AND articulos.borrado=0";
		$consulta="SELECT * FROM articulos WHERE referencia='$busqcaprod' AND articulos.borrado=0";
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
		$precio_tienda=number_format(mysql_result($rs_tabla,0,"precio_tienda"),2,".","");
		// Precio al detalle con iva
		$precio_almacen=number_format(mysql_result($rs_tabla,0,"precio_almacen"),0,"","");		

		// Precio al por mayor
		$precio_iva=number_format(mysql_result($rs_tabla,0,"precio_iva"),2,".","");
		// Precio al por mayor con iva
		$precio_pvp=number_format(mysql_result($rs_tabla,0,"precio_pvp"),0,"","");
		
		// Precio por catalogo
		$precio_catalogo=number_format(mysql_result($rs_tabla,0,"precio_catalogo"),2,".","");
		// Precio por catalogo con iva
		$precio_cataiva=number_format(mysql_result($rs_tabla,0,"precio_cataiva"),0,"","");				
		
		?>
		<script language="javascript">
			pon_prefijo('<?php echo $precio_almacen?>','<?php echo $precio_pvp?>','<?php echo $precio_cataiva?>','<?php echo $codbarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio_tienda?>','<?php echo $precio_iva?>','<?php echo $precio_catalogo?>');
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
