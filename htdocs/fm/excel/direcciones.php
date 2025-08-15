<?php
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_direcciones.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");

$codcliente=$_GET["codcliente"];

$where="1=1";
if ($codcliente <> "") { $where.=" AND codcliente='$codcliente'"; }

$where.=" ORDER BY codcliente ASC";
$query_busqueda="SELECT count(*) as filas FROM direcciones WHERE borrado=0 AND ".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Direcciones</title>
	    <style type="text/css">
        </style>
	</head>

	<body>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0 >
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="5%" font color="#FFFF66"><div align="center" class="Estilo1">ITEM</div></td>
			  <td width="5%"><div align="center" class="Estilo1">COD CLIENTE</div></td>
			  <td width="5%"><div align="center" class="Estilo1">COD DIRECCION</div></td>							
			  <td width="14%"><div align="center" class="Estilo1">DIRECCIONES</div></td>
			  <td width="15%"><div align="center" class="Estilo1">CIUDAD</div></td>
			  <td width="14%"><div align="center" class="Estilo1">LOCALIDAD</div></td>
			  <td width="7%"><div align="center" class="Estilo1">COD POSTAL</div></td>
			  <td width="7%"><div align="center" class="Estilo1">TELEFONO</div></td>
			  <td width="7%"><div align="center" class="Estilo1">MOVIL</div></td>
			</tr>
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT * FROM direcciones WHERE borrado=0 AND ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   while ($contador < mysql_num_rows($res_resultado)) { 
								 if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
									<tr bgcolor="<?php echo $fondolinea?>">
										<td width="5%"><div align="center"><? echo $contador+1;?></div></td>
										<td width="5%"><div align="center"><? echo mysql_result($res_resultado,$contador,"codcliente")?></div></td>
										<td width="5%"><div align="center"><? echo mysql_result($res_resultado,$contador,"coddireccion")?></div></td>
										<td width="14%"><div align="center"><? echo mysql_result($res_resultado,$contador,"direccion")?></div></td>
										<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"dircodprovincia")?></div></td>
										<td width="14%"><div align="center"><? echo mysql_result($res_resultado,$contador,"dirlocalidad")?></div></td>
										<td width="7%"><div align="center"><? echo mysql_result($res_resultado,$contador,"dircodpostal")?></div></td>
										<td width="7%"><div align="center"><? echo mysql_result($res_resultado,$contador,"dirtelefono")?></div></td>
										<td width="7%"><div align="center"><? echo mysql_result($res_resultado,$contador,"dirmovil")?></div></td>
									</tr>
								<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="9"><span class="Estilo3">No hay ning&uacute;na direccion que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
