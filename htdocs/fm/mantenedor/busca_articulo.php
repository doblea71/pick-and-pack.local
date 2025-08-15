<?php
	//==============================================================================================
	// SE UTILIZA EN LA BUSQUEDA DE UN ARTICULO EN LA ORDEN DE COMPRA, GUIA O FACTURA PROVEEDOR
	//==============================================================================================

	include ("../conectar.php"); 

	$registro=$_GET["registro"];
	$idtabla=$_GET["idtabla"];
	
	$busqueda_param = " SELECT referencia, precio_compra, descripcion";
	$busqueda_param.= " FROM articulos ";
	$busqueda_param.= " WHERE codarticulo=$registro AND borrado=0";
	$rs_dato=mysql_query($busqueda_param);
	
	if ( 0 < mysql_num_rows($rs_dato) ) { 
		$referencia=mysql_result($rs_dato,0,"referencia");	
		$precio_compra=mysql_result($rs_dato,0,"precio_compra");	
		$descripcion=mysql_result($rs_dato,0,"descripcion");	
	} else {
		$referencia="";	
		$precio_compra=0;	
		$descripcion="";	
	}
	
	?><script>
		parent.opener.document.formulario_lineas.referencia.value="<? echo $referencia;?>";
		parent.opener.document.formulario_lineas.descripcion.value="<? echo $descripcion;?>";
		parent.opener.document.formulario_lineas.precio.value=<? echo $precio_compra;?>;
		parent.opener.document.formulario_lineas.cantidad.value=1;
		parent.opener.document.formulario_lineas.cantidad.focus();	
		parent.opener.document.formulario_lineas.cantidad.select();		
		parent.window.close();
	</script><?		
	
?>
