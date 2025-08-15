<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=cheques.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	include ("../conectar.php");

	$nombre=$_GET["nombre"];
	$estado=$_GET["estado"];
	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	
	$where="1=1";
	if ($nombre>0) { $where.=" AND codbeneficiario=$nombre"; }
	if ($estado<>99) { $where.=" AND estado=$estado"; }
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and fecha<='".explota($fechafin)."'";
			}
		}
	}

	$where.=" ORDER BY fecha DESC";
	$busqueda =" SELECT * ";
    $busqueda.=" FROM cheques";
    $busqueda.=" WHERE ".$where;
	
?>
<html>
	<head>
		<title>Articulos</title>
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#0099FF" font color="#FFFFFF">		
				<td width="8%">FECHA</td>
				<td width="36%">CLIENTE</td>
				<td width="14%">SERIE</td>
				<td width="11%">MONTO</td>
				<td width="14%">BANCO</td>
				<td width="9%">FACTURA</td>
				<td width="8%">ESTADO</td>
			</tr>
			<?	$res_resultado=mysql_query($busqueda);
				$contador=0;
			 while ($contador < mysql_num_rows($res_resultado)) { ?>
				<tr>
					<td width="5%"><div align="left"><? echo mysql_result($res_resultado,$contador,"fecha")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>
					<td width="20%"><div align="left"><? echo mysql_result($res_resultado,$contador,"numdoc")?></div></td>					
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"monto")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"banco")?></div></td>
					<td width="18%"><div align="left"><? echo mysql_result($res_resultado,$contador,"codfactura")?></div></td>
					<td width="18%"><div align="left"><? if ( mysql_result($res_resultado,$contador,"estado")==0 ) { echo 'POR COBRAR'; } else { echo 'PAGADO'; } ?></div></td>
				</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
