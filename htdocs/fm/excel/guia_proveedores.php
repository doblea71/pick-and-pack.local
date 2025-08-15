<?php
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_guias_proveedores.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");
include ("../funciones/fechas.php");

$codproveedor=$_GET["codproveedor"];
$nombre=$_GET["nombre"];
$numalbaran=$_GET["numalbaran"];
$estado=$_GET["cboEstados"];
$fechainicio=$_GET["fechainicio"];
if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }
$fechafin=$_GET["fechafin"];
if ($fechafin<>"") { $fechafin=explota($fechafin); }

$cadena_busqueda=$_GET["cadena_busqueda"];

$where="1=1";
if ($codproveedor <> "") { $where.=" AND albaranesp.codproveedor='$codproveedor'"; }
if ($nombre <> "") { $where.=" AND proveedores.nombre like '%".$nombre."%'"; }
if ($numalbaran <> "") { $where.=" AND codalbaran='$numalbaran'"; }
if ($estado > "0") { $where.=" AND estado='$estado'"; }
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

$where.=" ORDER BY codalbaran DESC";
$query_busqueda="SELECT count(*) as filas FROM albaranesp,proveedores WHERE albaranesp.codproveedor=proveedores.codproveedor AND ".$where;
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
-->
        </style>
	</head>

	<body onload=inicio()>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="8%" font color="#FFFF66"><div align="center" class="Estilo1">ITEM</div></td>
			  <td width="8%"><div align="center" class="Estilo1">NUM. GUIA DESPACHO</div></td>
			  <td width="30%"><div align="center" class="Estilo1">PROVEEDORES</div></td>							
			  <td width="10%"><div align="center" class="Estilo1">IMPORTE</div></td>
			  <td width="10%"><div align="center" class="Estilo1">FECHA</div></td>
			  <td width="10%"><div align="center" class="Estilo1">ESTADO</div></td>
			</tr>
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT codalbaran,proveedores.nombre as nombre,albaranesp.fecha as fecha,proveedores.codproveedor,totalalbaran,estado FROM albaranesp,proveedores WHERE albaranesp.codproveedor=proveedores.codproveedor AND ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   $marcaestado=0;						   
						   while ($contador < mysql_num_rows($res_resultado)) { 
						   $marcaestado=mysql_result($res_resultado,$contador,"estado");
						   if (mysql_result($res_resultado,$contador,"estado")==1) { $estado="Sin facturar"; } else { $estado="Facturado"; }
								if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
						<tr bgcolor="<?php echo $fondolinea?>">
							<td width="8%"><div align="center"><? echo $contador+1;?></div></td>
							<td width="8%"><div align="center"><? echo mysql_result($res_resultado,$contador,"codalbaran")?></div></td>
							<td width="30%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>							
							<td width="10%"><div align="center"><? echo number_format(mysql_result($res_resultado,$contador,"totalalbaran"),2,",",".")?></div></td>
							<td width="10%"><div align="center"><? echo implota(mysql_result($res_resultado,$contador,"fecha"))?></div></td>
							<td width="10%"><div align="center"><? echo $estado?></div></td>

						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="6"><span class="Estilo3">No hay ning&uacute;na guia que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>	

	</body>
</html>
