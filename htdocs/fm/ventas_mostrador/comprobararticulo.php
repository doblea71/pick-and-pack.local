<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?>
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">

function pon_prefijo(descripcion,precio) {
	opener.document.formulario_lineas.descripcion.value=descripcion;
	opener.document.formulario_lineas.precio.value=precio;
	opener.document.formulario_lineas.cantidad.value=1;
	opener.document.formulario_lineas.cantidad.focus();
	opener.document.formulario_lineas.cantidad.select();
}

function limpiar() {
	opener.document.formulario_lineas.descripcion.value="";
	opener.document.formulario_lineas.precio.value="";
	opener.document.formulario_lineas.importe.value="";
	opener.document.formulario_lineas.codbarras.value="";
	opener.document.formulario_lineas.cantidad.value=1;
	opener.document.formulario_lineas.descuento.value="";
	opener.document.formulario_lineas.codbarras.focus();
}

</script>
<? include ("../conectar.php"); ?>
<body>
<?
	$codbarras=$_GET["codbarras"];
	$consulta="SELECT * FROM articulos WHERE codigobarras='$codbarras' AND borrado=0";
	$rs_tabla = mysql_query($consulta);
	if (mysql_num_rows($rs_tabla)>0) {
		$descripcion=mysql_result($rs_tabla,0,descripcion);
		$precio_tienda=mysql_result($rs_tabla,0,precio_tienda); ?>
		<script languaje="javascript">
			pon_prefijo('<? echo $descripcion ?>', '<? echo $precio_tienda ?>');
		</script>
		<? 
	} else { ?>
		<script>
			alert ("No existe ningun articulo con ese codigo de barras");
			limpiar();
		</script>
	<? }
?>
</body>
</html>
