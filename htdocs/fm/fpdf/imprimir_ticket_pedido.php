<?php

	// Probado el 13 de Septiembre con Impresora termica SEWOO
	// ============================================================
	// Distribuidor: www.bartech.cl 2064500
	// ============================================================
	
	include ("../conectar.php");
	include ("../funciones/ean13.php");	
	include ("../funciones/fechas.php");
	
	$codpedido=$_GET["codpedido"];
	$ncopias=$_GET["ncopias"];

	$sel_facturas = " SELECT descuentototal, name";
	$sel_facturas.= " FROM pedidos ";
    $sel_facturas.= " LEFT JOIN jos_users ON pedidos.codvendedor=jos_users.id";	
	$sel_facturas.= " WHERE pedidos.codpedido='$codpedido'";
	$rs_factura=mysql_query($sel_facturas); 
	
	$usuariouser=$usuarionombre;
	$codsalida=genera_ean13($codpedido);
	
	//1. Tipo about:config a Firefoxs’ sitio barra y golpe Entrar.
	//2. Derecho chasqueo a donde quiera en el página y seleccionar Nuevo > Boolean
	//3. Entrar el preferencia nombre como print.always_print_silent y chasqueo Bien.
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Impresion de Boleta</title>
		<link href="../estilos/tomapedido.css" type="text/css" rel="stylesheet">	
		<script language="javascript">
			function imprimir() {
				contador=0;
				while (contador < 2) {
					window.print();
					contador=contador+1;
				}
				window.close();
			}
		</script>
	</head>

<body onLoad="imprimir()">
	<style type="text/css">	</style>

		<table width="100%" border="0">
			<tr>
			  <td colspan="2" align="center" valign="middle"><img id="imagencodigo" src="<?php echo '../barcode/barcode.php?encode=EAN-13&bdata='.$codsalida.'&height=25&scale=3&bgcolor=%23FFFFEC&color=%23333366&type=jpg'?>" ></td>
			</tr>
		</table>

		<table width="100%" border="0">
			<tr>
				<td width="50%" align="left">
					<div width="50%"><span class="ticket">COTIZACION : <? echo $codpedido?></span></div>
				</td>
				<td width="50%" align="right">
					<div width="50%"><span class="ticket">FECHA: <? echo Date("d/m/y") ?></span></div>
				</td>
			</tr>
			<tr>
				<td align="left">
					<div width="50%"><span class="ticket">VENDEDOR: <? echo mysql_result($rs_factura,0,"name"); ?></span></div>        
				</td>
				<td align="right">
					<div width="50%"><span class="ticket">HORA : <? echo Date("H:i:s"); ?></span></div>        
				</td>
			</tr>
			<tr>
				<td colspan="2">___________________________________________</td>
			</tr>			
		</table>
		<table width="100%" border="0">
			<tr>
				<td colspan="2" align="left" class="ticket"><div align="left">ARTICULO</div></td>
			  <td width="28%" class="ticket"><div align="center">CANT</div></td>
			  <td width="21%" class="ticket"><div align="center">UNIDAD</div></td>
				<td width="21%" class="ticket"><div align="right">VALOR</div></td>                
			</tr>
			<?	
			$sel_lineas = " SELECT pedidolinea.*,articulos.* ";
			$sel_lineas.= " FROM pedidolinea,articulos ";
			$sel_lineas.= " WHERE ";
			$sel_lineas.= " pedidolinea.codpedido='$codpedido' AND pedidolinea.codigo=articulos.codarticulo ORDER BY pedidolinea.numlinea ASC";
			$rs_lineas=mysql_query($sel_lineas);
			$preciototal=0;
			$iva=0;
			$preciofinal=0;
			for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) { 	
				$descripcion=mysql_result($rs_lineas,$i,"descripcion");
				$cantidad=mysql_result($rs_lineas,$i,"cantidad");
				$precio=mysql_result($rs_lineas,$i,"precio");
				$importe=mysql_result($rs_lineas,$i,"importe");
				$referencia=mysql_result($rs_lineas,$i,"referencia");					
				
				$preciosiniva=($importe*1)/(1+($ivaimp/100));					
				$preciounitario=$importe/$cantidad;					
				
				$preciototal=$preciototal+$importe;?>
				<tr>
					<td colspan="5" class="ticket">(<? echo $referencia?>) <? echo $descripcion?></td>
		  		</tr>
				<tr>
					<td width="17%" class="ticket"></td>
					<td width="34%" align="left" class="ticket"></td>
					<td width="28%" class="ticket"><div align="center"><? echo $cantidad?></div></td>
					<td width="21%" class="ticket"><div align="center"><? echo number_format($preciounitario,0,",",".")?></div></td>
					<td width="21%" class="ticket"><div align="right"><? echo number_format($importe,0,",",".")?></div></td>
				</tr>
			<? }
			$descuentototal=mysql_result($rs_factura,0,"descuentototal");
			$mondesc=($preciototal*(number_format($descuentototal,0,",",".")/100));
			$subtotal=$preciototal-$mondesc; 
			$preciofinal=$subtotal;
			?>
		</table>
		<br />
		<table width="100%" border="0">
			<tr>
				<td class="ticket"><div align="right"><? echo $simbolomoneda ?> <? echo number_format($preciototal,0,",",".")?> </div></td>
			</tr>
			<tr>
				<td class="ticket"><div align="right">Total: <? echo $simbolomoneda ?> <? echo number_format($preciofinal,0,",",".")?> </div></td>
			</tr>
		</table>
		<table width="100%" border="0"></table>
		<table width="100%" border="0">
			<tr>
				<td>___________________________________________</td>
			</tr>
			<tr>
				<td align="center" class="ticket"><div align="center">Gracias por su visita</div></td>
			</tr>
		</table>
		
		<p style=\"page-break-after:always\"> </p> 
	
</body>
</html>