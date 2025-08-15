<?php

	// Probado el 13 de Septiembre con Impresora termica SEWOO
	// ============================================================
	// Distribuidor: www.bartech.cl 2064500
	// ============================================================
	
	include ("../conectar.php");
	include ("../funciones/fechas.php");
	$codfactura=$_GET["codfactura"];
	$pagado=$_GET["pagado"];
	$adevolver=$_GET["adevolver"];

	$sel_facturas = " SELECT * FROM facturas ";
	$sel_facturas.= " LEFT JOIN cobros ON facturas.codfactura=cobros.codfactura";
	$sel_facturas.= " LEFT JOIN formapago ON cobros.codformapago=formapago.codformapago ";
	$sel_facturas.= " WHERE facturas.codfactura='$codfactura'";
	$rs_factura=mysql_query($sel_facturas); 
	
    $archivo="../../usuario.txt";
	if($fpin=@fopen($archivo,"r")) {
		$cadena_busqueda="";
		while(!feof($fpin)) { $cadena_busqueda.=fread($fpin,1024); }
	
		$array_usuario=split(";",$cadena_busqueda);
		$usuarioid=$array_usuario[1];
		$usuarionombre=$array_usuario[2];
		$usuariouser=$array_usuario[3];
		$usuariogrupo=$array_usuario[4];
	}	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Impresion de Boleta</title>
	<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">	
	<script language="javascript">
		function imprimir() {
			window.print();
			window.close();
		}
	</script>
</head>

<body onLoad="imprimir()">
	<style type="text/css">
	</style>

	<table width="100%" border="0">
		<tr>
			<td><span class="ticket"><? echo $nomempresa ?></span></td>
		
		
		<img id="imagencodigo" src="<?php echo '../barcode/barcode.php?encode=EAN-13&bdata='.$codigobarras.'&height=50&scale=2&bgcolor=%23FFFFEC&color=%23333366&type=jpg'?>" >
		
		
		</tr>
		<tr>
			<td><span class="ticket"><? echo $giro ?></span></td>
		</tr>
		<tr>
			<td><span class="ticket"><? echo $giro2 ?></span></td>
		</tr>
		<tr>
			<td><span class="ticket"><?php echo $nombrerut; ?>: <? echo $rutempresa ?></span></td>
		</tr>
		<tr>
			<td><span class="ticket">Numero Fiscal: <? echo $numerofiscal ?></span></td>
		</tr>
		<tr>
			<td><span class="ticket">Res. SII: <? echo $resolucionsii ?></span></td>
		</tr>
		<tr>
			<td><span class="ticket"><? echo $direccion ?>, Comuna <? echo $comuna ?></span></td>
		</tr>
		<tr>
			<td><span class="ticket">Ciudad <? echo $CiudadActual ?> </span></td>
		</tr>
		<tr>
			<td><span class="ticket">Fono: <? echo $fonos ?></span></td>
		</tr>
		<tr>
			<td>===========================================</td>
		</tr>
    </table>

   	<table width="100%" border="0">
		<tr>
			<td align="left">
   			<div width="50%"><span class="ticket">VENDEDOR: <? echo $usuariouser?></span></div>
            </td>
            <td align="right">
			<div width="50%"><span class="ticket">FACTURA : <? echo $codfactura?></span></div>
		  </td>
	  </tr>
		<tr>
     		<td align="left">
			<div width="50%"><span class="ticket">FECHA: <? echo implota(mysql_result($rs_factura,0,"fechacobro"))?></span></div>        
            </td>
     		<td align="right">
			<div width="50%"><span class="ticket">HORA: <? echo Date("H:i:s a"); ?></span></div>        
          </td>

	  </tr>
	</table>
	<br/>

	<table width="100%" border="0">
		<tr>
			<td width="12%" class="ticket"><div align="center">CANTIDAD</div></td>
			<td width="70%" class="ticket"><div align="center">ARTICULO</div></td>
			<td width="18%" class="ticket"><div align="right">VALOR</div></td>
		</tr>
		<?	$sel_lineas="SELECT factulinea.*,articulos.* FROM factulinea,articulos WHERE factulinea.codfactura='$codfactura' AND factulinea.codigo=articulos.codarticulo ORDER BY factulinea.numlinea ASC";
		$rs_lineas=mysql_query($sel_lineas);
		$preciototal=0;
		$iva=0;
		$preciofinal=0;
		for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) { 	
			$descripcion=mysql_result($rs_lineas,$i,"descripcion");
			$cantidad=mysql_result($rs_lineas,$i,"cantidad");
			$precio=mysql_result($rs_lineas,$i,"precio_tienda");
			$importe=$cantidad*$precio;
			$preciototal=$preciototal+$importe;?>
			<tr>
				<td width="12%" class="ticket"><div align="center"><? echo $cantidad?></div></td>
				<td width="70%" class="ticket"><div align="center"><? echo substr($descripcion,0,25)?></div></td>
				<td width="18%" class="ticket"><div align="right"><? echo $simbolomoneda ?> <? echo number_format($importe,0,",",".")?></div></td>
			</tr>
		<? }
		$descuentototal=mysql_result($rs_factura,0,"descuentototal");
		$mondesc=($preciototal*(number_format($descuentototal,0,",",".")/100));
		$subtotal=$preciototal-$mondesc; 
		$iva=($subtotal*$ivaimp)/100;		
		$preciofinal=$subtotal+$iva;
		?>
	</table>
	<br />
	<table width="100%" border="0">
		<tr>
			<td class="ticket"><div align="right">DCTO <? echo $descuentototal ?> % : <? echo $simbolomoneda ?> <? echo number_format($mondesc,0,",",".")?> </div></td>
		</tr>	
		<tr>
			<td class="ticket"><div align="right">SUBTOTAL : <? echo $simbolomoneda ?> <? echo number_format($subtotal,0,",",".")?> </div></td>
		</tr>
		<tr>
			<td class="ticket"><div align="right">IVA <? echo $ivaimp ?> % : <? echo $simbolomoneda ?> <? echo number_format($iva,0,",",".")?> </div></td>
		</tr>	
		<tr>
			<td class="ticket"><div align="right">Total: <? echo $simbolomoneda ?> <? echo number_format($preciofinal,0,",",".")?> </div></td>
		</tr>
	</table>
	<table width="100%" border="0">
		<tr>
			<td class="ticket"><div align="left">Paga: <? echo $simbolomoneda ?> <? echo number_format($pagado,0, ",",".")?> </div>      <div align="right"></div></td>
		</tr>
		<tr>
			<td class="ticket">Vuelto: <? echo $simbolomoneda ?> <? echo number_format($adevolver,0, ",",".")?> </td>
		</tr>
		<tr>
			<td><span class="ticket">FORMA PAGO: <? echo mysql_result($rs_factura,0,"nombrefp")?></span></td>
		</tr>
	</table>
	<table width="100%" border="0">
		<tr>
			<td>===========================================</td>
		</tr>
		<tr>
			<td align="center" class="ticket"><div align="center">Gracias por su visita</div></td>
		</tr>
	</table>
</body>
</html>