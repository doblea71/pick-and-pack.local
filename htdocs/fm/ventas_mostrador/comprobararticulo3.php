<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	require_once ( "../funciones/trae_parametros.php" );

	$ventarapida = param( 'ventarapida', 'estado' );
?>
<html>
<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">
	function pon_prefijo(codbarras,descripcion,preciod,preciom,precioe,det_neto,may_neto,emb_neto,vrapida) {
		opener.document.formulario_lineas.descripcion.value=descripcion;
		opener.document.formulario_lineas.codbarras.value=codbarras;
		opener.document.formulario_lineas.cantidad.value=1;	
		opener.document.getElementById("cantidad").focus();
		opener.document.getElementById("cantidad").select();

		opener.document.getElementById("pre_neto").value=det_neto;
		opener.document.getElementById("precio").value=preciod;
		opener.document.getElementById("importe").value=preciod;		
		
		codcategoria=opener.document.getElementById("tipocli").value;
		if ( codcategoria>0 ) { 
			precio_defaul=codcategoria;  
		} else {
			precio_defaul=opener.document.getElementById("precio_defaul").value;
		}	
		
		if (precio_defaul==1) {
			opener.document.getElementById("pre_neto").value=det_neto;
			opener.document.getElementById("precio").value=preciod;
			opener.document.getElementById("importe").value=preciod;
		}		
		if (precio_defaul==2) {
			opener.document.getElementById("pre_neto").value=may_neto;
			opener.document.getElementById("precio").value=preciom;
			opener.document.getElementById("importe").value=preciom;
		} 
		if (precio_defaul==3) {
			opener.document.getElementById("pre_neto").value=emb_neto;
			opener.document.getElementById("precio").value=precioe;
			opener.document.getElementById("importe").value=precioe;
		} 
		
//================================================================================
//   SI ESTA ACTIVO PARAMETRO "ventarapida==1"  AL INGRESAR CODIGO DE 
//   BARRAS O CODIGO DEL PRODUCTO PASA INMEDIATAMENTE A LA LISTA DE PRODUCTOS
//================================================================================
		if ( vrapida==1 ) {
			var pre_neto=opener.document.formulario_lineas.pre_neto.value;
			var precio=opener.document.formulario_lineas.precio.value;
			var cantidad=opener.document.formulario_lineas.cantidad.value;
			var descuento=opener.document.formulario_lineas.descuento.value;
					
			// ACTUALIZAMOS PRECIO NETO A PARTIR DEL CIVA
			pre_neto = (precio*100)/119;
			pre_neto = pre_neto.toFixed(2);
			opener.document.formulario_lineas.pre_neto.value=pre_neto;	
					
			if ( precio>0 && pre_neto>0 && descuento>=0 ) {
				descuento=descuento/100;

				var total=precio*cantidad;
				descuento_iva=total*descuento;
				total=total-descuento_iva;
				total=parseFloat(total);
				total=Math.round(total);

				var total_neto=pre_neto*cantidad;
				descuento_neto=total_neto*descuento;
				total_neto=total_neto-descuento_neto;
				total_neto=parseFloat(total_neto);
				total_neto=Math.round(total_neto);
						
				opener.document.formulario_lineas.importe.value=total;
				opener.document.formulario_lineas.importe_neto.value=total_neto;
						
				opener.document.formulario_lineas.producton.value="nuevo";							
				opener.document.formulario_lineas.submit();			
					
			} else {
				alert( "Ingrese precio y descuento mayores que cero ...");
				opener.document.formulario_lineas.precio.value=1;
				opener.document.formulario_lineas.pre_neto.value=1;
				opener.document.formulario_lineas.descuento.value=0;					
			}	
		}	
//=========================================================================
//=========================================================================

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
		$consulta="SELECT * FROM articulos WHERE referencia='$busqcaprod' AND articulos.borrado=0";
		//$consulta="SELECT * FROM articulos WHERE referencia LIKE '$busqcaprod%' AND articulos.borrado=0";
	}
	if ($llamada==2) {
		//$consulta="SELECT * FROM articulos WHERE descripcion='$busqcaproddesc' AND articulos.borrado=0";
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
			pon_prefijo('<?php echo $codbarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo $precio_almacen?>','<?php echo $precio_pvp?>','<?php echo $precio_cataiva?>','<?php echo $precio_tienda?>','<?php echo $precio_iva?>','<?php echo $precio_catalogo?>','<?php echo $ventarapida?>');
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
