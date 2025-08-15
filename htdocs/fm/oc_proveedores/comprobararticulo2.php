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
		opener.document.formulario_lineas.precio.value=precio;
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
	$arut=$_GET["arut"];

	if ( $referencia<>'xx' ) {
		
		$consulta =" SELECT articulos.*, proveedores.nif as nif FROM articulos ";
		$consulta.=" LEFT join proveedores ON articulos.codproveedor1=proveedores.codproveedor ";
		$consulta.=" WHERE referencia='$referencia' AND nif='$arut' AND articulos.borrado=0";	

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {

			$descripcion=mysql_result($rs_tabla,0,"descripcion");
			$precio_compra=mysql_result($rs_tabla,0,"precio_compra");
			$referencia=mysql_result($rs_tabla,0,"referencia");
		
			?>
			<script language="javascript">
				pon_prefijo('<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_compra,2,".","")?>');
			</script>
			<? 
		} else { ?>
			<script language="javascript">
				alert ("No existe un articulo con ese codigo para el proveedor indicado ...");
				limpiar();			
			</script>		
		<? } 
		
	} else { ?>
		<script language="javascript">
			opener.document.getElementById("descripcion").readOnly = false;
			opener.document.getElementById("descripcion").focus();
		</script>		
	<? }
	?>
</body>
</html>
