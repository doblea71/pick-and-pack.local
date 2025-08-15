<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=excel_clientes.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");

	$codcliente=$_GET["codcliente"];
	$nombre=$_GET["nombre"];
	$nif=$_GET["nif"];
	$codprovincia=$_GET["cboProvincias"];
	$localidad=$_GET["localidad"];
	$telefono=$_GET["telefono"];
	$cadena_busqueda=$_GET["cadena_busqueda"];

	$where="1=1";
	if ($codcliente <> "") { $where.=" AND clientes.codcliente='$codcliente'"; }
	if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
	if ($nif <> "") { $where.=" AND clientes.nif like '%".$nif."%'"; }
	if ($codprovincia > "0") { $where.=" AND direcciones.dircodprovincia='$codprovincia'"; }
	if ($localidad <> "") { $where.=" AND direcciones.dirlocalidad like '%".$localidad."%'"; }
	if ($telefono <> "") { $where.=" AND direcciones.dirtelefono like '%".$telefono."%'"; }

	$where2=" ORDER BY clientes.nombre ASC";
	$query_busqueda="SELECT count(DISTINCT clientes.codcliente) as filas FROM clientes, direcciones WHERE clientes.codcliente=direcciones.codcliente  AND clientes.borrado=0 AND ".$where.$where2;
	$rs_busqueda=mysql_query($query_busqueda);
	$filas=mysql_result($rs_busqueda,0,"filas");
?>
<html>
	<head>
		<title>Clientes</title>
	    <style type="text/css">
        </style>
	</head>

	<body onload=inicio()>	

			<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr bgcolor="#336699" font color="#FFFF66">
			  <td width="5%" font color="#FFFF66"><div align="center" class="Estilo1">ITEM</div></td>
			  <td width="5%"><div align="center" class="Estilo1">CODIGO</div></td>
			  <td width="20%"><div align="center" class="Estilo1">CATEGORIA</div></td>	
			  <td width="20%"><div align="center" class="Estilo1">NOMBRE</div></td>							
			  <td width="13%"><div align="center" class="Estilo1"><?php echo $nombrerut; ?></div></td>
			  <td width="20%"><div align="center" class="Estilo1">CONTACTO</div></td>
			  <td width="12%"><div align="center" class="Estilo1">TELEFONO</div></td>
			  <td width="12%"><div align="center" class="Estilo1">MOVIL</div></td>

			</tr>
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT * FROM clientes,direcciones WHERE clientes.codcliente=direcciones.codcliente AND clientes.borrado=0 AND ".$where." GROUP BY clientes.codcliente";
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   while ($contador < mysql_num_rows($res_resultado)) { 
								 if ($contador % 2) { $fondolinea="#ccc"; } else { $fondolinea="#f5f5f5"; }?>
						<tr bgcolor="<?php echo $fondolinea?>">
							<td width="5%"><div align="center"><? echo $contador+1;?></div></td>
							<td width="5%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.codcliente")?></div></td>
							
						<?php ///****CATEGORIAS****///
					  	$codcategoria=mysql_result($res_resultado,$contador,"clientes.codcategoria");
						if ($codcategoria<>0) {
					  	$query_cat="SELECT * FROM categorias WHERE codcategoria='$codcategoria'";
						$res_cat=mysql_query($query_cat);
						$nombrecat=mysql_result($res_cat,0,"nombrecategoria");
						} else {
							$nombrecat="Sin determinar";
						}
					   ?>
							<td width="20%"><div align="center"><? echo $nombrecat ?></div></td>
							<td width="20%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.nombre")?></div></td>
							<td width="13%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.nif")?></div></td>
							<td width="20%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.contacto")?></div></td>
							<td width="12%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.telefono")?></div></td>
							<td width="12%"><div align="center"><? echo mysql_result($res_resultado,$contador,"clientes.movil")?></div></td>
						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#000000" colspan="5"><span class="Estilo3">No hay ning&uacute;n cliente que cumpla con los criterios de b&uacute;squeda</span></td>
					    </tr>
					</table>					
					<? } ?>					

	</body>
</html>
