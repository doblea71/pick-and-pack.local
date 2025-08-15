<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?> 
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">
	function pon_prefijo(referencia,descripcion,precio) {
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.precio.value=Math.round(precio);
		opener.document.formulario_lineas.referencia.value=referencia;
		opener.document.formulario_lineas.cantidad.value=1;
		opener.document.getElementById("cantidad").focus();
		opener.document.getElementById("cantidad").select();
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
	$consulta="SELECT articulos.*,familias.nombre as nombrefamilia FROM articulos,familias WHERE referencia='$referencia' AND articulos.codfamilia=familias.codfamilia AND articulos.borrado=0";

	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {

		$descripcion=mysql_result($rs_tabla,0,"descripcion");
		$precio_tienda=mysql_result($rs_tabla,0,"precio_tienda");
		$codfamilia=mysql_result($rs_tabla,0,"codfamilia");		
		$codsubfamilia=mysql_result($rs_tabla,0,"codsubfamilia");				
		$nombrefamilia=mysql_result($rs_tabla,0,"nombrefamilia");
		$referencia=mysql_result($rs_tabla,0,"referencia");
		$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
		$codproveedor=mysql_result($rs_tabla,0,"codproveedor1");
		$precio=mysql_result($rs_tabla,0,"precio_almacen");
		
		$query_subfamilia="SELECT nombre FROM subfamilias WHERE codsubfamilia='$codsubfamilia' AND borrado=0";
		$res_familia=mysql_query($query_subfamilia);
		$nombresubfamilia=mysql_result($res_familia,0,"nombre");		

		$query_proveedor="SELECT nombre,factorprecio FROM proveedores WHERE codproveedor='$codproveedor' AND borrado=0";
		$res_proveedor=mysql_query($query_proveedor);
		$nomproveedor=mysql_result($res_proveedor,0,"nombre");
		
		?>
		<script language="javascript">
			pon_prefijo('<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio_tienda?>');
		</script>
		<? 
	} else { ?>
		<script language="javascript">
			alert ("No existe ningun articulo con ese codigo de barras");
			limpiar();			
		</script>		
	<? } ?>
</body>
</html>
