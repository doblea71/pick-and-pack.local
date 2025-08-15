<?php
	header('Content-Type: text/html; charset=UTF-8');

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	
	include ("../funciones/trae_parametros.php");		
	$ventasinstock=param( 'ventasinstock', 'valor' ); 	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">			
		<script language="javascript">
		function pon_prefijo( ventasstock, stock, cod, codbarras,descripcion,preciod,preciom,precioe,precioc,det_neto,may_neto,emb_neto) {
		
			if ( ( stock > 0 ) || ( stock <= 0 && ventasstock=='SI' ) ) {
			
				opener.document.getElementById("busqcaproddesc").value=descripcion;
				opener.document.getElementById("codbarras").value=codbarras;
				opener.document.getElementById("codbarrafl").value=codbarras;
				opener.document.getElementById("cantidad").value=1;	
				opener.document.getElementById("cantidad").focus();
				opener.document.getElementById("cantidad").select();
				opener.document.getElementById("pcompra").value=precioc;
				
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
		
				//opener.document.getElementById("busqcaprod").value=cod;	
				//opener.document.formulario_producto.submit();

			} else {

				alert('\n\nNO HAY STOCK ...\n\n');
			
			}
		}

		function limpiar(llamada) {
			opener.document.formulario_lineas.busqcaproddesc.value="";
			opener.document.formulario_lineas.precio.value="";
			opener.document.formulario_lineas.importe.value="";
			opener.document.formulario_lineas.codbarras.value="";
			opener.document.formulario_lineas.cantidad.value=1;
			opener.document.formulario_lineas.descuento.value="";
			if (llamada==0) {	
				opener.document.formulario_lineas.codbarras.focus();
			} else {
				opener.document.getElementById("busqcaproddesc").focus();
			}		
		}
	</script>
	</head>
<body>
<?
	$arut=$_GET["arut"];
	$codbarras=$_GET["codbarras"];
	$tarifacliente=$_GET["tarifacliente"];	
	$busqcaprod=$_GET["busqcaprod"];	
	$busqcaproddesc=$_GET["busqcaproddesc"];	
	$llamada=$_GET["llamada"];	
	$bodega=$_GET["bodega"];	

	//==============================================
	//         BUSCA CATEGORIA DEL CLIENTE
	//==============================================
	$con_cliente="SELECT * FROM clientes WHERE nif='$arut' ";
	$rs_cliente = mysql_query($con_cliente);
	if (  mysql_num_rows($rs_cliente)>0  ) {
		$codcategoria=mysql_result($rs_cliente,0,"codcategoria");
	} else {
		$codcategoria=0;
	}
	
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
		$codarticulo=mysql_result($rs_tabla,0,"codarticulo");
		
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
		
		$precio_compra=number_format(mysql_result($rs_tabla,0,"precio_compra"),0,"","");			

		//====================================================================================
		// DEPENDIENDO DE LA CATEGORIA DEL CLIENTE SE ESCOJE EL PRECIO DETALLE O MAYORISTA
		// POR DEFECTO TOMA PRECIO AL POR MAYOR
		//====================================================================================
		if (  $codcategoria==0  ) {	$precio_almacen=number_format($precio_pvp,0,",",""); }
		if (  $codcategoria==1  ) {	$precio_almacen=number_format($precio_almacen,0,",",""); }
		if (  $codcategoria==2  ) {	$precio_almacen=number_format($precio_pvp,0,",",""); }
		if (  $codcategoria==3  ) {	$precio_almacen=number_format($precio_cataiva,0,",",""); }

		$precio_almacen=number_format($precio_almacen,0,",",""); 

		
		$precio_cataiva=$precio_cataiva-($precio_cataiva*($tarifacliente/100));		
		$precio_almacen=$precio_almacen-($precio_almacen*($tarifacliente/100));		
		$precio_pvp=$precio_pvp-($precio_pvp*($tarifacliente/100));	

		//====================================================================================
		//    SE CALCULA EL STOCK
		//====================================================================================
		$consultas =" SELECT cantidad FROM stock_productos ";
		$consultas.=" WHERE stock_productos.codubicacion=$bodega AND stock_productos.codproducto=$codarticulo ";
		$rs_tablas=mysql_query($consultas);				
		if ( 0 < mysql_num_rows($rs_tablas) ) { $stockp=mysql_result($rs_tablas,0,"cantidad"); } else { $stockp=0; }		

		?>
		<script language="javascript">
			pon_prefijo('<?php echo $ventasinstock?>','<?php echo $stockp?>','<?php echo $referencia?>','<?php echo $codbarras?>','<?php echo $descripcion?>','<?php echo $precio_almacen?>','<?php echo $precio_pvp?>','<?php echo $precio_cataiva?>','<?php echo $precio_compra?>','<?php echo $precio_tienda?>','<?php echo $precio_iva?>','<?php echo $precio_catalogo?>');
		</script>
		<? 
	} else { ?>
		<script language="javascript">
			alert ("No existe articulo ...");
			limpiar('<?php echo $llamada?>');			
		</script>		
	<? } ?>
</body>
</html>
