<?php

	// Probado el 13 de Septiembre con Impresora termica SEWOO
	// ============================================================
	// Distribuidor: www.bartech.cl 2064500
	// ============================================================
	
	include ("../conectar.php");
	include ("../funciones/fechas.php");
	
	$codfacturatmp=$_GET["codfacturatmp"];
	$dctofactura=$_GET["dctofactura"];

	$where=" ORDER BY factulineatmp.numlinea DESC";
	$sel_facturas =" SELECT factulineatmp.*,articulos.* FROM factulineatmp ";
	$sel_facturas.=" LEFT join articulos ON factulineatmp.codigo=articulos.codarticulo ";
 	$sel_facturas.=" WHERE factulineatmp.codfactura='$codfacturatmp' ".$where;	
	$rs_factura=mysql_query($sel_facturas); 
	
	$usuariouser=$usuarionombre;
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Impresion de Boleta</title>
	<link href="../estilos/tomapedido.css" type="text/css" rel="stylesheet">	
	<script language="javascript">
		function imprimir() {
			window.print();
			window.close();
		}
	</script>
</head>

<body style="font-size:0.2em" onLoad="imprimir()">
	<style type="text/css">	</style>

		<table width="100%" border="0">
			<tr>
			  <td colspan="2" align="center" valign="middle"></td>
			</tr>
			<tr>
			  <td colspan="2">DETALLE DE VENTA</td>
		  </tr>

		</table>

		<table width="100%" border="0">
<tr>
				<td width="50%" align="left">
					<div width="50%"><span class="ticket"></span></div>
				</td>
				<td width="50%" align="right">
					<div width="50%"><span class="ticket">FECHA: <? echo Date("d/m/y") ?></span></div>
				</td>
		  </tr>
			<tr>
				<td align="left">
					<div width="50%"><span class="ticket">VENDEDOR: <? echo $usuariouser; ?></span></div>        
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
				<td class="ticket"><div align="left">ARTICULO</div>				  <div align="center"></div></td>
				<td width="14%" align="right" class="ticket"><div align="center">CANT</div></td>
			  <td width="13%" align="center" class="ticket"><div align="center">UNIDAD</div></td>
				<td width="17%" class="ticket"><div align="right">VALOR</div></td>                
			</tr>
			<?	
			$baseimp=0;
			$iva=0;
			$preciofinal=0;
			for ($i = 0; $i < mysql_num_rows($rs_factura); $i++) { 	
				$descripcion=mysql_result($rs_factura,$i,"descripcion");
				$cantidad=mysql_result($rs_factura,$i,"cantidad");
				$precio=mysql_result($rs_factura,$i,"precio");
				$importe=mysql_result($rs_factura,$i,"importe");
				$referencia=mysql_result($rs_factura,$i,"referencia");		
				
				//$preciosiniva=($importe*1)/(1+($ivaimp/100));					
				//$preciounitario=$importe/$cantidad;					
				
				//$importe=$cantidad*$precio;
				$preciofinal=$preciofinal+$importe;
				//$baseimp=$baseimp+$preciosiniva;
				
				?>
				<tr>
					<td colspan="4" class="ticket"><div align="left">(<? echo $referencia?>) <? echo $descripcion ?></td>
				</tr>
				<tr>
					<td class="ticket"><div align="left"></div></td>
					<td width="14%" align="right" class="ticket"><div align="center"><? echo $cantidad?></div></td>
					<td width="13%" class="ticket"><div align="center"><? echo number_format($precio,0,",",".")?></div></td>
					<td width="17%" class="ticket"><div align="right"><? echo number_format($importe,0,",",".")?></div></td>
				</tr>                
			<? }
			$mondesc = $dctofactura;
			$subtot = $preciofinal-$mondesc;

			$preciosiniva=($subtot*1)/(1+($ivaimp/100));	
			$impo=$preciosiniva*($ivaimp/100);				
			
			$porc_desc = ( $mondesc * 100 ) / $preciofinal;
			
			?>
		</table>
		<br />
		<table width="100%" border="0">
			<tr>
				<td class="ticket"><div align="right"><? echo $simbolomoneda ?> <? echo number_format($preciofinal,0,",",".")?> </div></td>
			</tr>
			<tr>
				<td class="ticket"><div align="right">DCTO <? echo $porc_desc ?> % : <? echo $simbolomoneda ?> <? echo number_format($mondesc,0,",",".")?> </div></td>
			</tr>	
			<tr>
				<td class="ticket"><div align="right">NETO: <? echo $simbolomoneda ?> <? echo number_format($preciosiniva,0,",",".")?> </div></td>
			</tr>
			<tr>
				<td class="ticket"><div align="right">IVA <? echo $ivaimp ?> % : <? echo $simbolomoneda ?> <? echo number_format($impo,0,",",".")?> </div></td>
			</tr>	
			<tr>
				<td class="ticket"><div align="right">Total: <? echo $simbolomoneda ?> <? echo number_format($subtot,0,",",".")?> </div></td>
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