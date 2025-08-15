<?php 
	header('Content-Type: text/html; charset=UTF-8');
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=excel_libro_diario.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");
	include ("../funciones/fechas.php");

	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$local=$_GET["local"];

	$where="1=1";
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND f.fecha_libro between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and f.fecha_libro>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and f.fecha_libro<='".explota($fechafin)."'";
			}
		}
	}

	//$where.=" ORDER BY fecha DESC";
	//$busqueda =" SELECT f.fecha as fecha, numfacturaimpresa, c.nombre, c.nif, totalfactura, f.local ";
    //$busqueda.=" FROM facturas f";
    //$busqueda.=" LEFT JOIN clientes c ON f.codcliente=c.codcliente";
    //$busqueda.=" WHERE f.numfacturaimpresa>0 AND f.borrado=0 AND observacion<>'boleta' AND f.local=$local AND ".$where;	

	$where.=" ORDER BY tipo DESC, fecha_libro DESC, fecha DESC";
	$busqueda =" SELECT f.tipo, f.enviada, f.tipodocumento, f.fecha as fecha, f.fecha_libro as fecha_libro, f.numdoc as numfacturaimpresa, f.rznsoc as nombre, f.rutdoc as nif, f.total as totalfactura, f.local ";
    $busqueda.=" FROM librodiario f";
    $busqueda.=" WHERE f.numdoc>0 AND f.local=$local AND ".$where;	
	$rs_busqueda=mysql_query($busqueda);	

?>
<html>
	<head>		
		<meta charset=utf-8">	
		<title>Libro diario</title>
	    <style type="text/css"></style>
	</head>
	<body>		
		<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr bgcolor="#336699" > 
				<td width="10%"><div align="rigth" ><font color="#FFFFFF">Local: <? echo $local; ?> </font></div></td>
			</tr>			
			<tr bgcolor="#336699" > 
				<td width="10%"><div align="center" ><font color="#FFFFFF">C/V</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">ESTADO</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">FECHA DTE</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">FECHA LIBRO</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">TIPO DTE</font></div></td>
				<td width="10%"><div align="center" ><font color="#FFFFFF">FOLIO</font></div></td>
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
					<td width="10%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"tipo");?></div></td>
					<td width="10%"><div align="center"><? echo estado_dte(mysql_result($rs_busqueda,$contador,"enviada"));?></div></td>
					<td width="10%"><div align="center"><? echo implota(mysql_result($rs_busqueda,$contador,"fecha"))?></div></td>
					<td width="10%"><div align="center"><? echo implota(mysql_result($rs_busqueda,$contador,"fecha_libro"))?></div></td>
					<td width="10%"><div align="center"><? echo mysql_result($rs_busqueda,$contador,"tipodocumento")?></div></td>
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
<?
	 function estado_dte( $estado ) {
		$busqueda =" SELECT * FROM estado_facturas WHERE codestado=$estado ";	
		$rs_estado=mysql_query($busqueda);	
		if ( 0 < mysql_num_rows($rs_estado)) { 
			$glosa=mysql_result($rs_estado,0,"descripcion");
		} else {
			$glosa="Sin estado";
		}
		return($glosa);
	 }
?>
