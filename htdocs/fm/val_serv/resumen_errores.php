<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=detalle_validacion_facturacion.xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	include ("../conectar_oracle.php");
	//include ("../conectar.php");
	
	$llave=$_GET["llave"];
	
	$array_llave=split("_",$llave);
	
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;	
	$ver=$array_llave[3]*1;	
	
	$pagina=3000;
		
	$busqueda =" SELECT * ";
//	$busqueda.=" FROM ".$prefijo."VF_DETALLE";
	$busqueda.=" FROM ".$prefijo."VF_servicios";
	$busqueda.=" WHERE CICLO=$cic and  ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
	$busqueda.=" ( V1>0 OR ";
	$busqueda.="   V2>0 OR ";
	$busqueda.="   V3>0 OR ";
	$busqueda.="   V4>0 OR ";
	$busqueda.="   V5>0 OR ";
	$busqueda.="   V6>0 OR ";
	$busqueda.="   V7>0 OR ";
	$busqueda.="   V8>0 OR ";
	$busqueda.="   V9>0 OR ";
	$busqueda.="   V10>0 OR ";
	$busqueda.="   V11>0 OR ";
	$busqueda.="   V12>0 OR ";
	$busqueda.="   V13>0 OR ";
	$busqueda.="   V14>0 OR ";
	$busqueda.="   V15>0 OR ";
	$busqueda.="   V16>0 OR ";
	$busqueda.="   V17>0 OR ";
	$busqueda.="   V18>0 OR ";
	$busqueda.="   V19>0 OR ";
	$busqueda.="   V20>0 OR ";
	$busqueda.="   V21>0 OR ";
	$busqueda.="   V22>0 OR ";
	$busqueda.="   V23>0 OR ";
	$busqueda.="   V24>0 OR ";
	$busqueda.="   V25>0 )  ";
	$busqueda.=" and rownum <= $pagina ";
	
	if ($mysql=="NO") {	
		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);
	} else {
		$rs_operacion=mysql_query($busqueda);
		$nrows = mysql_num_rows($rs_operacion);
	}
	
?>
<html>
	<head>
		<title>Articulos</title>
	    <style type="text/css">
        </style>
		
		<script language="javascript">
		
			function inicio(numregistros) {
				if (numregistros==0) { 						
					alert("No hay informacion para los datos ingresados ...");
					windows.close();
				}			
			}
			
		</script>		
		
	</head>

	<body onLoad="inicio('<? echo $nrows?>')" >	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#0099FF" font color="#FFFFFF">		
				<td width="5%"><div align="left" class="Estilo1">ANO</div></td>
				<td width="18%"><div align="left" class="Estilo1">PERIODO</div></td>							
				<td width="20%"><div align="left" class="Estilo1">CICLO</div></td>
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
			</tr>
			<?		$contador=0;
					while( $contador < $nrows ) { ?>
					<tr>
					    <? if ($mysql=="NO") { ?>	
							<td width="5%"><div align="left"><? echo $results["ANO"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["PERIODO"][$contador] ?></div></td>
							<td width="20%"><div align="left"><? echo $results["CICLO"][$contador] ?></div></td>					
							<td width="18%"><div align="left"><? echo $results["FECHAPROCESO"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["VERSION"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["RUT"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["CTA"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["CLIENTE"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["GRUPO"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["CLAVECMB"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["IMPORTE"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["PRORRATEO"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["DIAS_PROR"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["FECHA_A"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["FECHA_B"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V1"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V2"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V3"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V4"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V5"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V6"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V7"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V8"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V9"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V10"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V11"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V12"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V13"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V14"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V15"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V16"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V17"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V18"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V19"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V20"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V21"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V22"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V23"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V24"][$contador] ?></div></td>
							<td width="18%"><div align="left"><? echo $results["V25"][$contador] ?></div></td>
						<? } else { ?>
							<td width="5%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"ANO") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"PERIODO") ?></div></td>
							<td width="20%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"CICLO") ?></div></td>					
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"FECHAPROCESO") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"VERSION") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"RUT") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"CTA") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"CLIENTE") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"GRUPO") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"CLAVECMB") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"IMPORTE") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"PRORRATEO") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"DIAS_PROR") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"FECHA_A") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"FECHA_B") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V1") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V2") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V3") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V4") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V5") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V6") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V7") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V8") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V9") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V10") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V11") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V12") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V13") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V14") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V15") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V16") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V17") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V18") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V19") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V20") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V21") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V22") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V23") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V24") ?></div></td>
							<td width="18%"><div align="left"><? echo $mysql_result($rs_operacion,$contador,"V25") ?></div></td>
						<? } ?>
						</tr>
				<? $contador++;
			} ?>			
		</table>
	</body>
</html>
