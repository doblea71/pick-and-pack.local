<?php
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_pagos.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");
include ("../funciones/fechas.php");

$codproveedor=$_GET["codproveedor"];
$estado=$_GET["cboEstados"];
$fechainicio=$_GET["fechainicio"];
if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }
$fechafin=$_GET["fechafin"];
if ($fechafin<>"") { $fechafin=explota($fechafin); }

$cadena_busqueda=$_GET["cadena_busqueda"];

$where="1=1";
if ($codproveedor <> "") { $where.=" AND facturasp.codproveedor='$codproveedor'"; }
if ($estado <> 0) { $where.=" AND estado='$estado'"; }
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

$where.=" ORDER BY facturasp.codfactura DESC";
$query_busqueda="SELECT count(*) as filas FROM facturasp LEFT JOIN pagos ON facturasp.codfactura=pagos.codfactura AND facturasp.codproveedor=pagos.codproveedor INNER JOIN proveedores ON facturasp.codproveedor=proveedores.codproveedor WHERE facturasp.borrado=0 AND ".$where;

$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Proveedores</title>
	    <style type="text/css">
<!--
.Estilo1 {
	color: #FFFFFF;
	font-weight: bold;
}
.Estilo3 {color: #FFFFFF}
-->
        </style>
	</head>

	<body onload=inicio()>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="8%" font color="#FFFF66"><div align="center" class="Estilo1">ITEM</div></td>
			  <td width="8%"><div align="center" class="Estilo1">NUM. FACTURA</div></td>
			  <td width="30%"><div align="center" class="Estilo1">PROVEEDOR</div></td>							
			  <td width="9%"><div align="center" class="Estilo1">IMPORTE</div></td>
			  <td width="10%"><div align="center" class="Estilo1">PENDIENTE</div></td>
			  <td width="10%"><div align="center" class="Estilo1">FECHA</div></td>
			  <td width="10%"><div align="center" class="Estilo1">ESTADO</div></td>
			  <td width="10%"><div align="center" class="Estilo1">FECHA PAGO</div></td>
			</tr>
			<form name="form1" id="form1">
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<?	if ($filas > 0) { ?>
						<? $sel_resultado="SELECT distinct facturasp.codfactura,facturasp.fecha as fecha,totalfactura,estado,facturasp.fechapago,proveedores.nombre as nombre,proveedores.codproveedor FROM facturasp LEFT JOIN pagos ON facturasp.codfactura=pagos.codfactura AND facturasp.codproveedor=pagos.codproveedor INNER JOIN proveedores ON facturasp.codproveedor=proveedores.codproveedor WHERE facturasp.borrado=0 AND ".$where;
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;					   
						   while ($contador < mysql_num_rows($res_resultado)) { 
						   		if (mysql_result($res_resultado,$contador,"estado") == 1) { $estado="Sin pagar"; } else { $estado="Pagada"; } 
								if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
						<tr bgcolor="<?php echo $fondolinea?>">
							<td width="8%"><div align="center"><? echo $contador+1;?></div></td>
							<td width="12%"><div align="center"><? echo mysql_result($res_resultado,$contador,"codfactura")?></div></td>
							<td width="26%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>							
							<td width="9%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"totalfactura"),1,",",".")?></div></td>
							<? $sel_cobros="SELECT sum(importe) as aportaciones FROM pagos WHERE codfactura='".mysql_result($res_resultado,$contador,"codfactura")."' AND codproveedor='".mysql_result($res_resultado,$contador,"codproveedor")."'";
								$rs_cobros=mysql_query($sel_cobros);
								$aportaciones=mysql_result($rs_cobros,0,"aportaciones"); 
								$pendiente=mysql_result($res_resultado,$contador,"totalfactura") - $aportaciones; ?>
							<td width="10%"><div align="center"><? echo number_format($pendiente,1,",",".")?></div></td>
							<td width="10%"><div align="center"><? echo implota(mysql_result($res_resultado,$contador,"fecha"))?></div></td>
							<td width="10%"><div align="center"><? echo $estado?></div></td>							
							<td width="10%"><div align="center"><? echo implota(mysql_result($res_resultado,$contador,"fechapago"));?></div></td>
							
						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="8"><span class="Estilo3">No hay ninguna factura que cumpla con los criterios de b&uacute;squeda</td>
					    </tr>
					</table>					
					<? } ?>	
					</form>				

	</body>
</html>
