<?php
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_clientes.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");

$nompais=$_POST["nompais"];
$nombremoneda=$_GET["nombremoneda"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$where="1=1";
if ($nompais <> "") { $where.=" AND paises.nombre like '%".$nompais."%'"; }
if ($nombremoneda <> "") { $where.=" AND nombremoneda like '%".$nombremoneda."%'"; }

$where.=" ORDER BY nombremoneda ASC";
$query_busqueda="SELECT count(*) as filas FROM monedas, paises WHERE monedas.borrado=0 AND monedas.codpais=paises.codpais AND paises.borrado=0 AND ".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Monedas</title>
	    <style type="text/css">
        </style>
	</head>

	<body onload=inicio()>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="5%" font color="#FFFF66"><div align="center" class="Estilo1">ITEM</div></td>
			  <td width="30%"><div align="center" class="Estilo1">PAIS</div></td>
			  <td width="30%"><div align="center" class="Estilo1">NOMBRE</div></td>							
			  <td width="15%"><div align="center" class="Estilo1">CAMBIO</div></td>
			  <td width="15%"><div align="center" class="Estilo1">FECHA CAMBIO</div></td>
			  <td width="12%"><div align="center" class="Estilo1">SIMBOLO</div></td>

			</tr>
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT * FROM monedas, paises WHERE monedas.borrado=0 AND monedas.codpais=paises.codpais AND paises.borrado=0 AND ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   while ($contador < mysql_num_rows($res_resultado)) { 
								 if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
						<tr bgcolor="<?php echo $fondolinea?>">
							<td width="5%"><div align="center"><? echo $contador+1;?></div></td>
							<td width="30%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nombrepais")?></div></td>
							<td width="30%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nombremoneda")?></div></td>
							<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"cambio")?></div></td>
							<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"fechacambio")?></div></td>
							<td width="12%"><div align="center"><? echo mysql_result($res_resultado,$contador,"simbolo")?></div></td>
							
						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="5"><span class="Estilo3">No hay ning&uacute;na moneda que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>					

	</body>
</html>
