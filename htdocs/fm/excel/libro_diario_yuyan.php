<?php 

	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=excel_libro_diario.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");
	include ("../funciones/fechas.php");

	$fechainicio=$_GET["fechainicio"];
	if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }
	$fechafin=$_GET["fechafin"];
	if ($fechafin<>"") { $fechafin=explota($fechafin); }

	$where="1=1";
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND fecha between '".$fechainicio."' AND '".$fechafin."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and fecha>='".$fechainicio."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and fecha<='".$fechafin."'";
			}
		}
	}

	$where.=" ORDER BY fecha DESC";
	$busqueda =" SELECT f.fecha as fecha, numfacturaimpresa, c.nombre, c.nif, totalfactura, f.local ";
    $busqueda.=" FROM facturas f";
    $busqueda.=" LEFT JOIN clientes c ON f.codcliente=c.codcliente";
    $busqueda.=" WHERE f.borrado=0 AND observacion<>'boleta' AND ".$where;	
	$rs_busqueda=mysql_query($busqueda);	

?>
<html>
	<head>
		<title>Libro diario</title>
	    <style type="text/css"></style>
	</head>
	<body>		
		<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr bgcolor="#336699" > 
				<td width="10%"><div align="center" ><font color="#FFFFFF">FECHA</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">FACTURA</font></div></td>
				<td width="20%"><div align="center" ><font color="#FFFFFF">CLIENTE</font></div></td>
				<td width="20%"><div align="center" ><font color="#FFFFFF">RUT</font></div></td>
				<td width="20%"><div align="rigth" ><font color="#FFFFFF">NETO</font></div></td>
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">IVA</font></div></td>							
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">TOTAL</font></div></td>
			</tr>
			<? 					
			$contador=0;					   
			while ($contador < mysql_num_rows($rs_busqueda)) { 
				$preciosiniva=(mysql_result($rs_busqueda,$contador,"totalfactura")*1)/(1+($ivaimp/100));
				if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
				<tr bgcolor="<?php echo $fondolinea?>">
					<td width="10%"><div align="center"><? echo implota(mysql_result($rs_busqueda,$contador,"fecha"))?></div></td>
					<td width="10%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"numfacturaimpresa")?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"nombre") ?></div></td>
					<td width="20%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"nif") ?></div></td>
					<td width="10%"><div align="rigth"><? echo number_format($preciosiniva,0,",",".");?></div></td>
					<td width="10%"><div align="rigth"><? echo number_format(mysql_result($rs_busqueda,$contador,"totalfactura")-$preciosiniva,0,",",".");?></div></td>
					<td width="10%"><div align="rigth"><? echo number_format(mysql_result($rs_busqueda,$contador,"totalfactura"),0,",",".");?></div></td>
				</tr>
				<? $contador++;			
			}
			?>			
		</table>
	</body>
</html>
