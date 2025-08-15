<?php
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_informe_cobros.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");
include ("../funciones/fechas.php");

$hoy=date("Y/m/d");
$codvendedor=$_GET["cboVendedor"];
$codprovincia=$_GET["cboProvincias"];
$estado=$_GET["cboEstados"];
$fechainicio=$_GET["fechainicio"];
if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }
$fechafin=$_POST["fechafin"];
if ($fechafin<>"") { $fechafin=explota($fechafin); }

$cadena_busqueda=$_GET["cadena_busqueda"];

$where="1=1";
if ($codprovincia > "0") { $where.=" AND direcciones.dircodprovincia='$codprovincia'"; }
if ($codvendedor > "0") { $where.=" AND vendedores.codvendedor='$codvendedor'"; }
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

$where.=" ORDER BY vendedores.nombre ASC, clientes.nombre ASC, facturas.fecha ASC";
$query_busqueda="SELECT count(*) as filas FROM facturas, clientes, direcciones, vendedores WHERE facturas.codvendedor=vendedores.codvendedor AND facturas.codcliente=clientes.codcliente AND direcciones.codcliente=clientes.codcliente AND facturas.borrado=0 AND vendedores.borrado=0 AND ".$where;

$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");
?>
<html>
	<head>
		<title>Clientes</title>
	    <style type="text/css">
<!--
.Estilo1 {
	color: #FFFFFF;
	font-weight: bold;
}

.Estilo3 {color: #FFFFFF}

.Estilo4 {
	color: #000000;
	font-weight: bold;
}
-->

        </style>
	</head>

	<body onload=inicio()>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="20%" font color="#FFFF66"><div align="center" class="Estilo1">VENDEDOR</div></td>
			  <td width="20%"><div align="center" class="Estilo1">CIUDAD</div></td>
			  <td width="20%"><div align="center" class="Estilo1">CLIENTE</div></td>							
			  <td width="20%"><div align="center" class="Estilo1">FONO</div></td>
			  <td width="20%"><div align="center" class="Estilo1">FACTURA</div></td>
			  <td width="20%"><div align="center" class="Estilo1">FECHA</div></td>
			  <td width="20%"><div align="center" class="Estilo1">DIAS</div></td>
			  <td width="80%"><div align="center" class="Estilo1">TOTAL</div></td>
			</tr>

			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<?	if ($filas > 0) { 
						$sel_resultado="SELECT distinct  
						facturas.codfactura, 
						facturas.fecha, 
						facturas.totalfactura, 
						facturas.codvendedor, 
						facturas.estado, 
						fechavencimiento, 
						clientes.nombre, 
						clientes.codcliente 
						FROM facturas, clientes, direcciones, vendedores 
						WHERE 
						facturas.codvendedor=vendedores.codvendedor AND 
						facturas.codcliente=clientes.codcliente AND 
						direcciones.codcliente=clientes.codcliente AND 
						facturas.borrado=0 AND 
						vendedores.borrado=0 AND 
						".$where;
						
						   $res_resultado=mysql_query($sel_resultado);
						   $cvend=mysql_result($res_resultado,0,"facturas.codvendedor");
						   $contador=0;				   
						   while ($contador < mysql_num_rows($res_resultado)) { 
						   		 
							if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; } ?>
							
							
									<?
									$codcliente=mysql_result($res_resultado,$contador,"clientes.codcliente");
									
									$codvendedor=mysql_result($res_resultado,$contador,"facturas.codvendedor");
									
									$sel_nomvendedor="SELECT nombre FROM vendedores WHERE codvendedor='$codvendedor'";
									$res_nomvendedor=mysql_query($sel_nomvendedor);
									$nombrevendedor=mysql_result($res_nomvendedor,0,"nombre");
																
									$sel_codprovincia="SELECT dircodprovincia, dirtelefono FROM direcciones WHERE codcliente='$codcliente'";
									$res_codprovincia=mysql_query($sel_codprovincia);
									$codprovincia=mysql_result($res_codprovincia,0,"dircodprovincia");
									$fonocliente=mysql_result($res_codprovincia,0,"dirtelefono");
									
									$sel_nomprovincia="SELECT nombreprovincia FROM provincias WHERE codprovincia='$codprovincia'";
									$res_nomprovincia=mysql_query($sel_nomprovincia);
									$nombreprovincia=mysql_result($res_nomprovincia,0,"nombreprovincia");
									
									$fechavto=mysql_result($res_resultado,$contador,"fechavencimiento");
									// restar fechas en YYYY/MM/DD
									$f1=strtotime($hoy);
									$f2=strtotime($fechavto);
									$diff = $f2 - $f1;		
						
									$sel_cobros="SELECT sum(importe) as aportaciones FROM cobros WHERE codfactura='".mysql_result($res_resultado,$contador,"codfactura")."'";
									$rs_cobros=mysql_query($sel_cobros);
									$aportaciones=mysql_result($rs_cobros,0,"aportaciones"); 
									$pendiente=mysql_result($res_resultado,$contador,"facturas.totalfactura") - $aportaciones;
									$sumtotal=$pendiente+$sumtotal;
									
														
											if (!($cvend==$codvendedor)) {
											
											?>
											<tr bgcolor="#ccc" border=0>													
												<td colspan="7" align="right" border=0><strong>Total vendedor: &nbsp;&nbsp;</strong></td>
												<td border=0><? echo number_format($sumavendedor,1,",",".")?> </td>								
											<?	$sumavendedor=0;
												$cvend=$codvendedor;
											 } 
											$sumavendedor=$sumavendedor+$pendiente;
											?>
											</tr>
											<tr bgcolor="#f5f5f5">
												<td width="20%"><? echo $nombrevendedor ?></td>
												<td width="20%"><div align="center"><? echo $nombreprovincia ?></div></td>
												<td width="20%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>	
												<td width="20%"><div align="center"><? echo $fonocliente ?></div></td>
												<td width="20%"><div align="center"><? echo mysql_result($res_resultado,$contador,"codfactura")?></div></td>						
												<td width="20%"><div align="center"><? echo implota(mysql_result($res_resultado,$contador,"fecha"))?></div></td>							
												<td width="20%"><div align="center"><? echo date('d',$diff);?></div></td>	
												<td width="80%"><div align="center"><? echo number_format($pendiente,1,",",".")?></div></td>
											<? 
							
								$contador++;
						}
						?>
						</tr>
						<tr bgcolor="#ccc">						
						<td colspan="7" align="right"><strong>Total vendedor: &nbsp;&nbsp;</strong></td>
						<td ><? echo number_format($sumavendedor,1,",",".")?> </td>							

					<?} else {?>
						</tr>		
						</table>
					<table width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="8"><span class="Estilo3">No hay ningun movimiento que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>	
					<table width="100%" border=0 align="right" cellpadding=3 cellspacing=0>
			<tr></tr>
			<tr bgcolor="#0099FF" class="fuente8">
			    <td colspan="7"><span class="Estilo4">Total General</span></td>
			  <td colspan="1" align="right"><? echo $simbolomoneda ?> <?echo number_format($sumtotal,1,",",".");?></td>
			</tr>
			</table>

</body>
</html>
