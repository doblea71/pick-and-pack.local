<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=detalle_validacion_facturacion.xls");
	header("Pragma: no-cache");
	header("Expires: 0");	
	
	include ("../conectar_oracle.php");
	
	$llave=$_GET["llave"];
	$codproceso=$_GET["codproceso"];
	
?>

<html>
	<head>
		<title>Articulos</title>
	    <style type="text/css">
        </style>
		
		<script language="javascript">
		
			function inicio() { }
			
		</script>		
		
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#0099FF" font color="#FFFFFF">		
			<? if ( $codproceso!=14 and $codproceso!=10 and $codproceso!=17 ) { ?>
				<td width="20%"><div align="left" class="Estilo1">CICLO</div></td>
				<td width="5%"><div align="left" class="Estilo1">ANO</div></td>
				<td width="18%"><div align="left" class="Estilo1">PERIODO</div></td>							
				<td width="20%"><div align="left" class="Estilo1">FECHAPROCESO</div></td>
				<td width="20%"><div align="left" class="Estilo1">VERSION</div></td>
				<td width="20%"><div align="left" class="Estilo1">RUT</div></td>
				<td width="11%"><div align="left" class="Estilo1">CTA</div></td>
				<td width="11%"><div align="left" class="Estilo1">CLIENTE</div></td>
				<td width="5%"><div align="center" class="Estilo1">CLAVE</div></td>
				<td width="11%"><div align="center" class="Estilo1">GRUPO</div></td>
				<td width="11%"><div align="center" class="Estilo1">CLAVECMB</div></td>
				<td width="11%"><div align="center" class="Estilo1">GRUPOCMB</div></td>
				<td width="11%"><div align="center" class="Estilo1">IMPORTE</div></td>
				<td width="11%"><div align="center" class="Estilo1">PRORRATEO</div></td>
				<td width="11%"><div align="center" class="Estilo1">DIAS_PROR</div></td>
				<td width="11%"><div align="center" class="Estilo1">FECHA_A</div></td>
				<td width="11%"><div align="center" class="Estilo1">FECHA_B</div></td>
				<td width="11%"><div align="center" class="Estilo1">IDFILA</div></td>
				<td width="11%"><div align="center" class="Estilo1">SERVICIO</div></td>
				<td width="11%"><div align="center" class="Estilo1">TIPO_SERVICIO</div></td>
				<td width="11%"><div align="center" class="Estilo1">V1</div></td>
				<td width="11%"><div align="center" class="Estilo1">V2</div></td>
				<td width="11%"><div align="center" class="Estilo1">V3</div></td>
				<td width="11%"><div align="center" class="Estilo1">V4</div></td>
				<td width="11%"><div align="center" class="Estilo1">V5</div></td>
				<td width="11%"><div align="center" class="Estilo1">V6</div></td>
				<td width="11%"><div align="center" class="Estilo1">V7</div></td>
				<td width="11%"><div align="center" class="Estilo1">V8</div></td>
				<td width="11%"><div align="center" class="Estilo1">V9</div></td>
				<td width="11%"><div align="center" class="Estilo1">V10</div></td>
				<td width="11%"><div align="center" class="Estilo1">V11</div></td>
				<td width="11%"><div align="center" class="Estilo1">V12</div></td>
				<td width="11%"><div align="center" class="Estilo1">V13</div></td>
				<td width="11%"><div align="center" class="Estilo1">V14</div></td>
				<td width="11%"><div align="center" class="Estilo1">V15</div></td>
				<td width="11%"><div align="center" class="Estilo1">V16</div></td>
				<td width="11%"><div align="center" class="Estilo1">V17</div></td>
				<td width="11%"><div align="center" class="Estilo1">V18</div></td>
				<td width="11%"><div align="center" class="Estilo1">V19</div></td>
				<td width="11%"><div align="center" class="Estilo1">V20</div></td>
				<td width="11%"><div align="center" class="Estilo1">V21</div></td>
				<td width="11%"><div align="center" class="Estilo1">V22</div></td>
				<td width="11%"><div align="center" class="Estilo1">V23</div></td>
				<td width="11%"><div align="center" class="Estilo1">V24</div></td>
				<td width="11%"><div align="center" class="Estilo1">V25</div></td>
			<? } ?>
			<? if ( $codproceso==14 ) { ?>
				<td width="20%"><div align="left" class="Estilo1">RUT</div></td>
				<td width="11%"><div align="left" class="Estilo1">SALDO</div></td>
				<td width="11%"><div align="left" class="Estilo1">SALDO-IVR</div></td>
			<? } ?>
			<? if ( $codproceso==10 or $codproceso==17 ) { ?>
				<td width="20%"><div align="left" class="Estilo1">CICLO</div></td>
				<td width="5%"><div align="left" class="Estilo1">ANO</div></td>
				<td width="18%"><div align="left" class="Estilo1">PERIODO</div></td>							
				<td width="20%"><div align="left" class="Estilo1">FECHAPROCESO</div></td>
				<td width="20%"><div align="left" class="Estilo1">VERSION</div></td>
				<td width="20%"><div align="left" class="Estilo1">RUT</div></td>
				<td width="11%"><div align="left" class="Estilo1">CTA</div></td>
				<td width="11%"><div align="left" class="Estilo1">TELEFONO</div></td>
				<td width="5%"><div align="center" class="Estilo1">TIPO_LLAMADA</div></td>
				<td width="11%"><div align="center" class="Estilo1">FECHA_INI</div></td>
				<td width="11%"><div align="center" class="Estilo1">HORA_INI</div></td>
				<td width="11%"><div align="center" class="Estilo1">FECHA_FIN</div></td>
				<td width="11%"><div align="center" class="Estilo1">HORA_FIN</div></td>
				<td width="11%"><div align="center" class="Estilo1">MINUTOS_REBAJADOS</div></td>
				<td width="11%"><div align="center" class="Estilo1">SEGUNDOS_REBAJADOS</div></td>
				<td width="11%"><div align="center" class="Estilo1">MINUTOS_COBRADOS</div></td>
				<td width="11%"><div align="center" class="Estilo1">SEGUNDOS_COBRADOS</div></td>
				<td width="11%"><div align="center" class="Estilo1">VALOR_FACTURADO</div></td>
				<td width="11%"><div align="center" class="Estilo1">LLAMADAS</div></td>
				<td width="11%"><div align="center" class="Estilo1">MINUTOS_SIN_VALOR</div></td>
				<td width="11%"><div align="center" class="Estilo1">SEGUNDOS_SIN_VALOR</div></td>
				<td width="11%"><div align="center" class="Estilo1">MINUTOS_TOTALES</div></td>
				<td width="11%"><div align="center" class="Estilo1">SEGUNDOS_TOTALES</div></td>
				<td width="11%"><div align="center" class="Estilo1">MINUTOS_PLAN</div></td>
				<td width="11%"><div align="center" class="Estilo1">V1</div></td>
				<td width="11%"><div align="center" class="Estilo1">V2</div></td>
				<td width="11%"><div align="center" class="Estilo1">V3</div></td>
				<td width="11%"><div align="center" class="Estilo1">V4</div></td>
				<td width="11%"><div align="center" class="Estilo1">V5</div></td>
				<td width="11%"><div align="center" class="Estilo1">V6</div></td>
				<td width="11%"><div align="center" class="Estilo1">V7</div></td>
				<td width="11%"><div align="center" class="Estilo1">V8</div></td>
				<td width="11%"><div align="center" class="Estilo1">V9</div></td>
				<td width="11%"><div align="center" class="Estilo1">V10</div></td>
				<td width="11%"><div align="center" class="Estilo1">V11</div></td>
				<td width="11%"><div align="center" class="Estilo1">V12</div></td>
				<td width="11%"><div align="center" class="Estilo1">V13</div></td>
				<td width="11%"><div align="center" class="Estilo1">V14</div></td>
				<td width="11%"><div align="center" class="Estilo1">V15</div></td>
				<td width="11%"><div align="center" class="Estilo1">V16</div></td>
				<td width="11%"><div align="center" class="Estilo1">V17</div></td>
				<td width="11%"><div align="center" class="Estilo1">V18</div></td>
				<td width="11%"><div align="center" class="Estilo1">V19</div></td>
				<td width="11%"><div align="center" class="Estilo1">V20</div></td>
				<td width="11%"><div align="center" class="Estilo1">V21</div></td>
				<td width="11%"><div align="center" class="Estilo1">V22</div></td>
				<td width="11%"><div align="center" class="Estilo1">V23</div></td>
				<td width="11%"><div align="center" class="Estilo1">V24</div></td>
				<td width="11%"><div align="center" class="Estilo1">V25</div></td>
			<? } ?>
			</tr>
			<?		
			
			$array_llave=split("_",$llave);
			$ano=$array_llave[0]*1;
			$per=$array_llave[1]*1;
			$cic=$array_llave[2]*1;	
			$fechaproceso=$array_llave[3];	
			$ver=$array_llave[4]*1;	
				
			$busqueda =" SELECT * ";
			$busqueda.=" FROM ".$prefijo."vf_procesos";
			$busqueda.=" WHERE CODPROCESO='$codproceso' ";
			
			$parsed = ociparse($conexion, $busqueda);
			ociexecute($parsed);
			$nrowspro = ocifetchstatement($parsed, $resultpro);
			
			if ( $nrowspro>0 ) {
				$validacion=$resultpro["COLV"][0];

				$contador=1;
				while ( $contador>0 ) {
				
					if (empty($offset) || $offset < 0) { 
						$offset=0; 
					} 
					// TAMAÑO DE LA PAGINA
					$limit = 2000;			
						
					// Cuenta los registros
					//==========================
					if ( $codproceso==10 or $codproceso==17 ) {
						$sql =" SELECT count(*) ";
						$sql.=" FROM ".$prefijo."VF_trafico_resumen"; 
						$sql.=" WHERE CICLO=$cic and ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
						$sql.=" FECHAPROCESO=to_date('".$fechaproceso."','DD-MM-YYYY') ";
						$sql.=" AND ".$validacion.">0 ";
					}
					if ( $codproceso==14 ) {
						$sql =" SELECT count(*) ";
						$sql.=" from ".$prefijo."vf_saldos a, ".$prefijo."x_clte_ivr b "; 
						$sql.=" where a.rut = b.rut and ".$validacion." = 1 ";
						$sql.=" and a.ano = $ano and a.periodo = $per and a.ciclo = $cic and a.fechaproceso = to_date('".$fechaproceso."','DD-MM-YYYY') and a.version = $ver ";
						$sql.=" and a.rut in (select rut from hfc.vf_servicios ";
						$sql.="                 where ciclo = $cic and fechaproceso = to_date('".$fechaproceso."','DD-MM-YYYY') and periodo = $per and version = $ver and ano = $ano) ";
						$sql.=" and a.rut  not in (select rut from hfc.vf_repactaciones ";
						$sql.="                 where ciclo = $cic and fechaproceso = to_date('".$fechaproceso."','DD-MM-YYYY') and periodo = $per and version = $ver and ano = $ano) ";
						$sql.=" and fact_ant - pagos + ajustes  <> 0 ";
					}	
					if (  $codproceso!=14 and $codproceso!=10 and $codproceso!=17 ) {
						$sql =" SELECT count(*) ";
						$sql.=" FROM ".$prefijo."VF_servicios"; 
						$sql.=" WHERE CICLO=$cic and ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
						$sql.=" FECHAPROCESO=to_date('".$fechaproceso."','DD-MM-YYYY') ";
						$sql.=" AND ".$validacion.">0 ";			
					}
					
					$stmt = OCIParse($conexion, $sql);
					if(!$stmt) {
						echo "<h1>ERROR - Could not parse SQL statement.</h1>";
						exit;
					}
					OCIExecute($stmt);

					OCIFetchInto($stmt, &$total_rows);
					if ( !$total_rows[0] ) {
						echo "<h1>No hay registros para esta validacion ...</h1>";
						exit;
					} 

					$begin =($offset+1); 
					$end = ($begin+($limit-1)); 
					if ($end > $total_rows[0]) { 
						$end = $total_rows[0]; 
					}
					OCIFreeStatement($stmt);

					if ( $codproceso==10 or $codproceso==17 ) {
						$sql =" SELECT * ";
						$sql.=" FROM ".$prefijo."VF_trafico_resumen"; 
						$sql.=" WHERE CICLO=$cic and ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
						$sql.=" FECHAPROCESO=to_date('".$fechaproceso."','DD-MM-YYYY') ";
						$sql.=" AND ".$validacion.">0 ";
						}
					if ( $codproceso==14 ) {
		
						$sql =" select a.rut, fact_ant - pagos + ajustes as saldo, ";
						$sql.=" b.saldo as saldoivr ";
						$sql.=" from ".$prefijo."vf_saldos a, ".$prefijo."x_clte_ivr b "; 
						$sql.=" where a.rut = b.rut and ".$validacion." = 1 ";
						$sql.=" and a.ano = $ano and a.periodo = $per and a.ciclo = $cic and a.fechaproceso = to_date('".$fechaproceso."','DD-MM-YYYY') and a.version = $ver ";
						$sql.=" and a.rut in (select rut from hfc.vf_servicios ";
						$sql.="                 where ciclo = $cic and fechaproceso = to_date('".$fechaproceso."','DD-MM-YYYY') and periodo = $per and version = $ver and ano = $ano) ";
						$sql.=" and a.rut  not in (select rut from hfc.vf_repactaciones ";
						$sql.="                 where ciclo = $cic and fechaproceso = to_date('".$fechaproceso."','DD-MM-YYYY') and periodo = $per and version = $ver and ano = $ano) ";
						$sql.=" and fact_ant - pagos + ajustes  <> 0 ";
					
					}
					if ( $codproceso!=14 and $codproceso!=10 and $codproceso!=17 ) {
						$sql =" SELECT * ";
						$sql.=" FROM ".$prefijo."VF_servicios"; 
						$sql.=" WHERE CICLO=$cic and ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
						$sql.=" FECHAPROCESO=to_date('".$fechaproceso."','DD-MM-YYYY') ";
						$sql.=" AND ".$validacion.">0 ";					
					}
					$stmt = OCIParse($conexion, $sql);

					if(!$stmt) {
						echo "<h1>ERROR - Could not parse SQL statement.</h1>";
						exit;
					}
					OCIExecute($stmt);

					$i=0; $j=0;
					while( OCIFetchInto($stmt, &$result_array) ) {
						if ($i>=$offset) {
							if ($j < $limit) {
								//for ($k=0; $k<=count($result_array); $k++) {
								// RECORRE LAS COLUMNAS
								?> <tr> <?		
								for ($k=0; $k<=45; $k++) {
								?>
									<td width="5%"><div align="left"><? echo $result_array[$k]." " ?></div></td>
								<? }
								$j++;
								?> </tr> <?
							}
						}
						$i++;
					}
						
					$pages = intval($total_rows[0]/$limit); 
							 
					// $pages now contains total number of pages needed 
					// unless there is a remainder from division  
					if ($total_rows[0]%$limit) { 
						// has remainder so add one page  
						$pages++; 
					} 
						
					$newoffset=$limit*$contador; 
					$offset=$newoffset; 
					
					$contador=$contador+1;
					if ( $contador>$pages ) { $contador=0; }
					
					OCIFreeStatement($stmt);
				}
				
				OCILogoff($conexion);
			}		
			?>		
		
		</table>
	</body>
</html>

