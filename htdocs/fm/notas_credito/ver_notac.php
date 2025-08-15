<?
include ("../conectar.php"); 
include ("../funciones/fechas.php"); 

$codfactura=$_GET["codfactura"];
$cadena_busqueda=$_GET["cadena_busqueda"];
$notacredito=$_GET["notacredito"];

$query="SELECT * FROM nc_facturas WHERE codfactura='$codfactura' and borrado=0 ";
$rs_query=mysql_query($query);

if (0 < mysql_num_rows($rs_query)) { 
	$codcliente=mysql_result($rs_query,0,"codcliente");
	$coddir=mysql_result($rs_query,0,"coddir");
	$fecha=mysql_result($rs_query,0,"fecha");
	$iva=mysql_result($rs_query,0,"iva");
} else {
	?><script>
		alert ("No existe la nota de credito indicada ...");
		location.href="../devoluciones/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
	</script><?		
}
	
?>

<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function aceptar(notacredito) {
			if (notacredito=="SI") {
				location.href="../devoluciones/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			} else {	
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			}
		}
		
		function imprimir(codfactura,layout) {
			nombreprograma="../fpdf/"+layout+".php?codfactura=";
			window.open(nombreprograma+codfactura);
		}		
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">VER NOTA DE CREDITO </div>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<? 
						 $sel_cliente="SELECT * FROM clientes WHERE codcliente='$codcliente'"; 
						  $rs_cliente=mysql_query($sel_cliente); ?>
						<tr>
							<td width="15%">Cliente</td>
							<td width="85%" colspan="2"><?php echo mysql_result($rs_cliente,0,"nombre");?></td>
					    </tr>
						<tr>
							<td width="15%"><?php echo $nombrerut; ?></td>
						    <td width="85%" colspan="2"><?php echo mysql_result($rs_cliente,0,"nif");?></td>
					    </tr>
						<? 
						  $sel_dir="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddir'"; 
						  $rs_dir=mysql_query($sel_dir); 
						?>
						<tr>
						  <td>Direcci&oacute;n</td>
						  <td colspan="2"><?php echo mysql_result($rs_dir,0,"direccion"); ?></td>
					  </tr>
						<tr>
						  <td>Folio Nota de Credito</td>
						  <td colspan="2"><?php echo $codfactura?></td>
					  </tr>
					  <tr>
						  <td>Fecha</td>
						  <td colspan="2"><?php echo implota($fecha)?></td>
					  </tr>
					  <tr>
						  <td>IVA</td>
						  <td colspan="2"><?php echo $iva?> %</td>
					  </tr>
					  <tr>
						  <td></td>
						  <td colspan="2"></td>
					  </tr>
				  </table>
					 <table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="5%">ITEM</td>
							<td width="25%">CODIGO</td>
							<td width="30%">DESCRIPCION</td>
							<td width="10%">CANTIDAD</td>
							<td width="10%">PRECIO</td>
							<td width="10%">DCTO %</td>
							<td width="10%">IMPORTE</td>
						</tr>
					</table>
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
					  <? $sel_lineas="SELECT nc_factulinea.*,articulos.*,familias.nombre as nombrefamilia FROM nc_factulinea,articulos,familias WHERE nc_factulinea.codfactura='$codfactura' AND nc_factulinea.codigo=articulos.codarticulo AND nc_factulinea.codfamilia=articulos.codfamilia AND articulos.codfamilia=familias.codfamilia ORDER BY nc_factulinea.numlinea ASC";
$rs_lineas=mysql_query($sel_lineas);
						for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
							$numlinea=mysql_result($rs_lineas,$i,"numlinea");
							$codfamilia=mysql_result($rs_lineas,$i,"codfamilia");
							$nombrefamilia=mysql_result($rs_lineas,$i,"nombrefamilia");
							$codarticulo=mysql_result($rs_lineas,$i,"codarticulo");
							$referencia=mysql_result($rs_lineas,$i,"referencia");
							$descripcion=mysql_result($rs_lineas,$i,"descripcion");
							$cantidad=mysql_result($rs_lineas,$i,"cantidad");
							$precio=mysql_result($rs_lineas,$i,"precio");
							$importe=mysql_result($rs_lineas,$i,"importe");
							$descuento=mysql_result($rs_lineas,$i,"dcto");
							if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
									<tr class="<? echo $fondolinea?>">
										<td width="5%" class="aCentro"><? echo $i+1?></td>
										<td width="25%"><? echo $referencia?></td>
										<td width="30%"><? echo $descripcion?></td>
										<td width="10%" class="aCentro"><? echo $cantidad?></td>
										<td width="10%" class="aCentro"><? echo number_format($precio,1,",",".");?></td>
										<td width="10%" class="aCentro"><? echo $descuento?></td>
										<td width="10%" class="aCentro"><? echo number_format($importe,1,",",".");?></td>
									</tr>
									<? $baseimponible=$baseimponible+$importe; ?>
					<? } ?>
					</table>
			  </div>
			  <? $baseimpuestos=$baseimponible*($iva/100);
				$preciototal=$baseimponible+$baseimpuestos;
			  ?>
					<div id="frmBusqueda">
					<table width="25%" border=0 align="right" cellpadding=3 cellspacing=0 class="fuente8">
						<tr>
							<td width="15%">Base imponible</td>
							<td width="15%"><? echo $simbolomoneda ?> <?php echo number_format($baseimponible,1,",",".");?></td>
						</tr>
						<tr>
							<td width="15%">IVA</td>
							<td width="15%"><? echo $simbolomoneda ?> <?php echo number_format($baseimpuestos,1,",",".");?></td>
						</tr>
						<tr>
							<td width="15%">Total</td>
							<td width="15%"><? echo $simbolomoneda ?> <?php echo number_format($preciototal,1,",",".");?></td>
						</tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<div align="center">
					  <img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar('<? echo $notacredito ?>')" border="1" onMouseOver="style.cursor=cursor">
					 <img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir(<? echo $codfactura?>, '<? echo $layoutnotac?>')" onMouseOver="style.cursor=cursor">
				        </div>
					</div>
			  </div>
		  </div>
		</div>
	</body>
</html>
