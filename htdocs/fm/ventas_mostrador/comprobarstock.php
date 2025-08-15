<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">
		function pon_prefijo(stomin,cantidad,stock,stock_minimo,codbarras,descripcion,preciod,preciom,precio_cataiva) {
		
			if ( stomin=='SI' ) {
				if ( (stock-stock_minimo-cantidad) <= 0 ) {
					if (!confirm ("\nArticulo bajo stock minimo!!\n\n"+"Quedan :"+stock+" articulos\nEl stock minimo definido es :"+stock_minimo+"\n\nDesea confirmar de todas formas ?\n  ")) {
						limpiar();	
						return;
					}
				}	
				else { 
					if ( (stock-stock_minimo-cantidad) <= 10 ) {
						alert ("\nArticulo cerca de stock minimo!!\n\n"+"Quedan :"+stock+" articulos\nStock minimo definido es :"+stock_minimo+"\n  ")
					}
				}
			}
			
			opener.document.getElementById("importe").value=opener.document.getElementById("precio").value*cantidad;
			opener.document.formulario_lineas.precio.focus();	
			opener.document.formulario_lineas.precio.select();	
			
		}

		function limpiar() {
			opener.document.formulario_lineas.descripcion.value="";
			opener.document.formulario_lineas.precio.value="";
			opener.document.formulario_lineas.importe.value="";
			opener.document.formulario_lineas.codbarras.value="";
			opener.document.formulario_lineas.cantidad.value=1;
			opener.document.formulario_lineas.descuento.value="";
			//opener.document.formulario_lineas.codbarras.focus();
		}
	</script>
	<body>
		<?
		$cantidad=$_GET["cantidad"];
		$codbarras=$_GET["codbarras"];
		$tarifacliente=$_GET["tarifacliente"];		
		$user_j=$_GET["user_j"];		
		$bodega=$_GET["bodega"];		
		
		// BUSCAR STOCK PARA EL PRODUCTO EN LA BODEGA SELECCIONADA PARA EL USUARIO LOGUEADO
		//=====================================================================================/*				SELECT * 		FROM stock_productos 		LEFT JOIN bodega_usuarios ON bodega_usuarios.ubicacion=stock_productos.codubicacion 		LEFT JOIN articulos ON articulos.codarticulo=stock_productos.codproducto 		WHERE 		bodega_usuarios.usuario=92 AND 		articulos.codigobarras='7800000053395' AND 		stock_productos.codubicacion=2 AND 		articulos.borrado=0 ;						Usuario: 92 Codbarras: 7800000053395 bodega: 2Usuario: 92 Codbarras: 7800000053395 bodega: 2				*/			$stomin=param( 'stock_minimo', 'valor' );
		$consulta = " SELECT * ";
		$consulta.= " FROM stock_productos ";
		$consulta.= " LEFT JOIN bodega_usuarios ON bodega_usuarios.ubicacion=stock_productos.codubicacion ";
		$consulta.= " LEFT JOIN articulos ON articulos.codarticulo=stock_productos.codproducto ";
		$consulta.= " WHERE ";
		$consulta.= " bodega_usuarios.usuario=$user_j AND ";
		$consulta.= " articulos.codigobarras='$codbarras' AND ";
		$consulta.= " stock_productos.codubicacion=$bodega AND ";
		$consulta.= " articulos.borrado=0 ";		
		$rs_tabla = mysql_query($consulta);		if ( mysql_num_rows($rs_tabla)>0 ) {			$stock=mysql_result($rs_tabla,0,"cantidad");		} else {			$stock=0;		}		if ( $stomin<>'SI' ) {
			$descripcion=mysql_result($rs_tabla,0,"descripcion");
			$codarticulo=mysql_result($rs_tabla,0,"codarticulo");				
			$stock=mysql_result($rs_tabla,0,"cantidad");
			$stock_minimo=mysql_result($rs_tabla,0,"stock_minimo");
			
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
			
			$precio_cataiva=$precio_cataiva-($precio_cataiva*($tarifacliente/100));		
			$precio_almacen=$precio_almacen-($precio_almacen*($tarifacliente/100));		
			$precio_pvp=$precio_pvp-($precio_pvp*($tarifacliente/100));					
			$stomin=param( 'stock_minimo', 'valor' );
			?><script language="javascript">
				pon_prefijo('<?php echo $stomin?>','<?php echo $cantidad?>','<?php echo $stock?>','<?php echo $stock_minimo?>','<?php echo $codbarras?>','<?php echo str_replace('"','',$descripcion)?>','<?php echo number_format($precio_almacen,0,"","")?>','<?php echo number_format($precio_pvp,0,"","")?>','<?php echo number_format($precio_cataiva,0,"","")?>');
			</script><? 
		} else { ?>		
			<script language="javascript">							alert ( "No hay stock para ese articulo en la bodega indicada ...\nUsuario: <?php echo $user_j?> Codbarras: <?php echo $codbarras?> bodega: <?php echo $bodega?>");
				limpiar();			
			</script>		
	 <? } ?>
	</body>
</html>
