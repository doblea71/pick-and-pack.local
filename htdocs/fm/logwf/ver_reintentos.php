<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=excel_articulos.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	header('Cache-Control: no-cache');

	include ("../conectar.php");
	include ("../funciones/fechas.php");		
	
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$arut=$array_cadena_busqueda[1];
		$nombre=$array_cadena_busqueda[2];
		$cboPais=$array_cadena_busqueda[3];
		$distintos=$array_cadena_busqueda[4];
		$tiquet=$array_cadena_busqueda[5];
		$baccion=$array_cadena_busqueda[6];
		$fechainicio=$array_cadena_busqueda[7];
		$fechafin=$array_cadena_busqueda[8];
		$tipoot=$array_cadena_busqueda[9];
		$buscareintentos=$array_cadena_busqueda[10];
		$etapafin=$array_cadena_busqueda[11];
	} else {
		$nombre="";
		$arut="";
		$cboPais="";
		$distintos=0;
		$tiquet="";
		$baccion="";		
		$fechainicio="";
		$fechafin="";
		$tipoot="";
		$etapafin="";
		$buscareintentos="NO";
	}
	$where="1=1 ";

	if ( $etapafin <> "" ) { $where.=" AND logwf.codetapafin='$etapafin'"; }
	if ( $nombre <> "" ) { $where.=" AND logwf.ot='$nombre'"; }
	if ( $arut <> "" ) { $where.=" AND logwf.rut='$arut'"; }
	if ( $tiquet > 0 ) { $where.=" AND logwf.ticket='$tiquet'"; }
	if ( $baccion <> "" ) { $where.=" AND logwf.accion='$baccion'"; }
	if ( $tipoot <> "" ) { $where.=" AND logwf.orden='$tipoot'"; }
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

//	689 7514 
//	$busqueda = " SELECT tipo, fecha, orden, rut, ot, ticket, diferencia, accion, COUNT(diferencia) as contador1 ";
//	$busqueda.= " FROM logwf ";
//	$busqueda.= " WHERE diferencia like 'rei%' AND ".$where;		
//	$busqueda.= " group by diferencia ";		
//	$busqueda.= " order by contador1 desc ";		
	
	if ($etapafin<>"") {
		$busqueda = " SELECT tipo, fecha, orden, diferencia, rut, ot, ticket, codetapafin, etapa_fin, accion ";
		$busqueda.= " FROM logwf ";
		$busqueda.= " WHERE etapa_fin like 'rei%' AND ".$where;		
	} else {
		$busqueda = " SELECT tipo, fecha, orden, diferencia, rut, ot, ticket, codetapafin, etapa_fin, accion, COUNT(etapa_fin) as contador1 ";
		$busqueda.= " FROM logwf ";
		$busqueda.= " WHERE etapa_fin like 'rei%' AND ".$where;		
		$busqueda.= " group by tipo, etapa_fin ";		
		$busqueda.= " order by contador1 desc ";		
	}
	$res_accion=mysql_query($busqueda);	

?>

<html>

	<head>
	</head>

	<body>
	
		<div id="HeaderResultados">
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
				<tr class="cabeceraTabla">
					<td width="10%">FECHA</td>
					<td width="10%">TIPO OT</td>
					<td width="10%">RUT</td>
					<td width="5%">OT</td>						
					<td width="5%">REINTENTOS</td>						
					<td width="30%">DESCRIPCION-FLUJO</td>
					<td width="30%">FLUJO</td>
					<td width="30%">ACCION</td>
				</tr>
			</table>					
        </div>		

		<div id="Resultados" style="overflow:auto" name="text">
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
				<?php	
				
				$contador=0;
				while( $contador< mysql_num_rows($res_accion) ) { 
					
					if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }
					if ($etapafin=="") {
						$variable=mysql_result($res_accion,$contador,"contador1");
					} else {
						$variable="";
					}
					?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
						<td width="10%"><div align="left"><? echo mysql_result($res_accion,$contador,"fecha")?></div></td>
						<td width="10%"><div align="left"><? echo mysql_result($res_accion,$contador,"orden")?></div></td>
						<td width="10%"><div align="left"><? echo mysql_result($res_accion,$contador,"rut")?></div></td>
						<td class="aDerecha" width="5%"><div align="center"><? echo mysql_result($res_accion,$contador,"ot")?></a></div></td>							
						<td width="5%"><div align="center"><? echo $variable?></div></td>							
						<td width="30%"><? echo mysql_result($res_accion,$contador,"diferencia")."-".mysql_result($res_accion,$contador,"tipo")?> </a></td>
						<td width="30%"><? echo mysql_result($res_accion,$contador,"tipo")?> </a></td>
						<td class="aDerecha" width="30%"><div align="center"><? echo mysql_result($res_accion,$contador,"accion")?></div></td>

					</tr>				
					<?php $contador++;
				} ?>
			</table>
		</div>
	
	</body>

</html>



