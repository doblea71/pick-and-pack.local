<?php
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_proveedores.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");

$nombre=$_GET["nombre"];
$nif=$_GET["nif"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$where="1=1";
if ($nombre <> "") { $where.=" AND nombre like '%".$nombre."%'"; }
if ($nif <> "") { $where.=" AND nif like '%".$nif."%'"; }

$where.=" ORDER BY nombre ASC";
$query_busqueda="SELECT count(*) as filas FROM proveedores WHERE borrado=0 AND ".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Proveedores</title>
	    <style type="text/css">
        </style>
	</head>

	<body onload=inicio()>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0 align="center">
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="6%" font color="#FFFF66"><div align="center" class="Estilo1">ITEM</div></td>
			  <td width="6%"><div align="center" class="Estilo1">CODIGO</div></td>
			  <td width="35%"><div align="center" class="Estilo1">NOMBRE</div></td>							
			  <td width="15%"><div align="center" class="Estilo1"><?php echo $nombrerut; ?></div></td>
			  <td width="20%"><div align="center" class="Estilo1">TELEFONO</div></td>
			</tr>
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT * FROM proveedores WHERE borrado=0 AND ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   while ($contador < mysql_num_rows($res_resultado)) {
								 if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
						<tr bgcolor="<?php echo $fondolinea?>">
							<td width="6%"><div align="center"><? echo $contador+1;?></div></td>
							<td width="6%"><div align="center"><? echo mysql_result($res_resultado,$contador,"codproveedor")?></div></td>
							<td width="35%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>
							<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nif")?></div></td>
							<td width="20%"><div align="center"><? echo mysql_result($res_resultado,$contador,"telefono")?></div></td>

						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="5"><span class="Estilo3">No hay ning&uacute;n proveedor que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
