<?php 
	header('Content-Type: text/html; charset=UTF-8');
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=facturas_de_ventas.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");
	include ("../funciones/fechas.php");

	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$local=$_GET["local"];

	$where="1=1";
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND f.fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and f.fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and f.fecha<='".explota($fechafin)."'";
			}
		}
	}

	$where.=" ORDER BY fecha DESC";
	$busqueda =" SELECT f.fecha as fecha, numfacturaimpresa, c.nombre, c.nif, totalfactura, f.local, f.descuentototal, f.codformapagof ";
    $busqueda.=" FROM facturas f";
    $busqueda.=" LEFT JOIN clientes c ON f.codcliente=c.codcliente";
    $busqueda.=" WHERE f.borrado=0 AND observacion<>'boleta' AND f.local=$local AND ".$where;	
	$rs_busqueda=mysql_query($busqueda);	

?>
<html>
	<head>
		<meta charset=utf-8">		
		<title>Facturas de ventas</title>
	    <style type="text/css"></style>
	</head>
	<body>		
		<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr bgcolor="#336699" > 
				<td width="10%"><div align="center" ><font color="#FFFFFF">FECHA</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">EMPRESA</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">NUMERO FACTURA</font></div></td>
				<td width="20%"><div align="center" ><font color="#FFFFFF">NOMBRE</font></div></td>
				<td width="20%"><div align="center" ><font color="#FFFFFF">RUT</font></div></td>
				<td width="20%"><div align="rigth" ><font color="#FFFFFF">FORMA DE PAGO</font></div></td>
				<td width="20%"><div align="rigth" ><font color="#FFFFFF">DESCUENTO</font></div></td>
				<td width="20%"><div align="rigth" ><font color="#FFFFFF">NETO</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">IVA</font></div></td>							
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL</font></div></td>
			</tr>
			<? 					
			$contador=0;					   
				$totalneto=0; $totaliva=0; $totaltotal=0;			
			while ($contador < mysql_num_rows($rs_busqueda)) { 
				$glosaformap='';
				$preciosiniva=(mysql_result($rs_busqueda,$contador,"totalfactura")*1)/(1+($ivaimp/100));
				$presioiva=mysql_result($rs_busqueda,$contador,"totalfactura")-$preciosiniva;
				$totalfactura=mysql_result($rs_busqueda,$contador,"totalfactura");
				$descuentototal=mysql_result($rs_busqueda,$contador,"descuentototal");
				$codformapagof=mysql_result($rs_busqueda,$contador,"codformapagof");
				if ( $codformapagof==1 ) { $glosaformap='Efectivo'; }
				if ( $codformapagof==2 ) { $glosaformap='Cheque'; }
				if ( $codformapagof==3 ) { $glosaformap='Tarjeta de crédito'; }
				if ( $codformapagof==4 ) { $glosaformap='Tarjeta Grandes tiendas'; }
				if ( $codformapagof==5 ) { $glosaformap='Tarjeta débito'; }
				if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
				<tr bgcolor="<?php echo $fondolinea?>">
					<td width="10%"><div align="center"><? echo implota(mysql_result($rs_busqueda,$contador,"fecha"))?></div></td>
					<td width="10%"><div align="center"><? echo 'CHILE REMATES LTDA';?></div></td>
					<td width="10%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"numfacturaimpresa")?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"nombre") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"nif") ?></div></td>
					<td width="20%"><div align="center"><? echo $glosaformap; ?></div></td>
					<td width="10%"><div align="rigth"><? echo number_format($descuentototal,0,",","");?></div></td>
					<td width="10%"><div align="rigth"><? echo number_format($preciosiniva,0,",","");?></div></td>
					<td width="10%"><div align="rigth"><? echo number_format($presioiva,0,",","");?></div></td>
					<td width="10%"><div align="rigth"><? echo number_format($totalfactura,0,",","");?></div></td>
				</tr>
				<? 
				$totalneto=$totalneto+$preciosiniva;
				$totaliva=$totaliva+$presioiva;
				$totaltotal=$totaltotal+$totalfactura;
				
				$contador++;			
			}
			if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }
			?>			
			<tr bgcolor="<?php echo $fondolinea?>">
				<td width="10%"><div align="center"><? echo ' ';?></div></td>
				<td width="10%"><div align="center"><? echo ' ';?></div></td>
				<td width="10%"><div align="center"><? echo ' ';?></div></td>
				<td width="20%"><div align="center"><? echo ' ';?></div></td>
				<td width="20%"><div align="center"><? echo ' ';?></div></td>
				<td width="20%"><div align="center"><? echo ' ';?></div></td>
				<td width="20%"><div align="center"><? echo 'Total'; ?></div></td>
				<td width="10%"><div align="rigth"><? echo number_format($totalneto,0,",","");?></div></td>
				<td width="10%"><div align="rigth"><? echo number_format($totaliva,0,",","");?></div></td>
				<td width="10%"><div align="rigth"><? echo number_format($totaltotal,0,",","");?></div></td>
			</tr>
		</table>
	</body>
</html>
