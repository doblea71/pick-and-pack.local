<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?> 
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">
	function pon_prefijo(cantidad,stock,stock_minimo,referencia,descripcion,precio) {
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.precio.value=precio;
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

	if ( $referencia<>'xx' ) {
	
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {

			$descripcion=mysql_result($rs_tabla,0,"descripcion");
			$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
			$precio_compra=mysql_result($rs_tabla,0,"precio_compra");
			$stock=mysql_result($rs_tabla,0,"stock");
			$stock_minimo=mysql_result($rs_tabla,0,"stock_minimo");
		
			?><script language="javascript">
				pon_prefijo('<?php echo $cantidad?>','<?php echo $stock?>','<?php echo $stock_minimo?>','<?php echo $referencia?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_compra,2,".","")?>');
			</script><? 
		} else { ?>
			<script language="javascript">
				alert ("No existe un articulo con ese codigo ...");
				limpiar();			
			</script>		
		<? } 
		
	} else { ?>
		<script language="javascript">
			//opener.document.formulario_lineas.descripcion.value=descripcion;
			opener.document.formulario_lineas.precio.value=0;
			opener.document.formulario_lineas.referencia.value='xx';
			opener.document.formulario_lineas.precio.focus();	
			opener.document.formulario_lineas.precio.select();
		</script>		
	<? } ?>
		
</body>
</html>
