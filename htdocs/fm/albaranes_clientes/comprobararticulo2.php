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
		$precio_tienda=mysql_result($rs_tabla,0,"precio_tienda");
		$referencia=mysql_result($rs_tabla,0,"referencia");
		
		$precio_tienda=$precio_tienda-($precio_tienda*($tarifacliente/100));		
	
		?>
		<script language="javascript">
			pon_prefijo('<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio_tienda?>');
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
