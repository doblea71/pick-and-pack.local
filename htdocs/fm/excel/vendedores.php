<?php
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_vendedores.xls");
header("Pragma: no-cache");
header("Expires: 0");
include ("../conectar.php");

$codvendedor=$_GET["codvendedor"];
$nombre=$_GET["nombre"];
$nif=$_GET["nif"];
$codprovincia=$_GET["cboProvincias"];
$localidad=$_GET["localidad"];
$telefono=$_GET["telefono"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$where="1=1";
if ($codvendedor <> "") { $where.=" AND codvendedor='$codvendedor'"; }
if ($nombre <> "") { $where.=" AND nombre like '%".$nombre."%'"; }
if ($nif <> "") { $where.=" AND nif like '%".$nif."%'"; }
if ($codprovincia > "0") { $where.=" AND codprovincia='$codprovincia'"; }
if ($localidad <> "") { $where.=" AND localidad like '%".$localidad."%'"; }
if ($telefono <> "") { $where.=" AND telefono like '%".$telefono."%'"; }

$where.=" ORDER BY nombre ASC";
$query_busqueda="SELECT count(*) as filas FROM vendedores WHERE borrado=0 AND ".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Vendedores</title>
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
			  <td width="6%"><div align="center" class="Estilo1">CODIGO</div></td>
			  <td width="38%"><div align="center" class="Estilo1">NOMBRE</div></td>							
			  <td width="13%"><div align="center" class="Estilo1"><?php echo $nombrerut; ?></div></td>
			  <td width="19%"><div align="center" class="Estilo1">TELEFONO</div></td>

			</tr>
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT * FROM vendedores WHERE borrado=0 AND ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   while ($contador < mysql_num_rows($res_resultado)) { 
								 if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
									<tr bgcolor="<?php echo $fondolinea?>">
										<td width="8%"><div align="center"><? echo $contador+1;?></div></td>
										<td width="6%"><div align="center"><? echo mysql_result($res_resultado,$contador,"codvendedor")?></div></td>
										<td width="38%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>
										<td width="13%"><div align="center"><? echo mysql_result($res_resultado,$contador,"nif")?></div></td>
										<td width="19%"><div align="center"><? echo mysql_result($res_resultado,$contador,"telefono")?></div></td>
									</tr>
								<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="5"><span class="Estilo3">No hay ning&uacute;n vendedor que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
