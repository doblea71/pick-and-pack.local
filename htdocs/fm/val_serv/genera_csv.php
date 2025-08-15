<?php
//	header('Content-type: application/vnd.ms-excel');
//	header("Content-Disposition: attachment; filename=detalle_validacion_facturacion.xls");
//	header("Pragma: no-cache");
//	header("Expires: 0");	
	
	include ("../conectar_oracle.php");
	
	$llave=$_GET["llave"];
	$codproceso=$_GET["codproceso"];
	$offset=$_GET["offset"];
	
	$array_llave=split("_",$llave);
	
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;	
	$ver=$array_llave[3]*1;	
	
	$pagina=3000;
		
	$busqueda =" SELECT * ";
	$busqueda.=" FROM ".$prefijo."vf_procesos";
	$busqueda.=" WHERE CODPROCESO='$codproceso' ";
	
	if ($mysql=="NO") {	
		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrowspro = ocifetchstatement($parsed, $resultpro);
		if ( $nrowspro>0 ) {
			$validacion=$resultpro["COLV"][0];

			if (empty($offset) || $offset < 0) { 
				$offset=0; 
			} 
			$limit = 300;			
			
			// Cuenta los registros
			//==========================
			$sql =" SELECT count(*) ";
			$sql.=" FROM ".$prefijo."VF_servicios";
			$sql.=" WHERE CICLO=$cic and ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
			$sql.=" ".$validacion.">0 ";			
				
			$stmt = OCIParse($conexion, $sql);
			if(!$stmt) {
				echo "<h1>ERROR - Could not parse SQL statement.</h1>";
				exit;
			}

			/*  
			If you entered an invalid SQL statement, or another error occurred, you will see 
			the "Could not parse SQL" error, otherwise $stmt now contains the Statement 
			Identifier.
				
			Now execute your parsed statement.
			*/

			OCIExecute($stmt);

			/* 
			The statement has now been executed, but as you can see, there is no result 
			identifier returned from OCIExecute().  The Statement Identifer returned by 
			OCIParse() contains all the information Oracle will need.
					
			Now extract the result of this query.  $total_rows[0] will contain the magic 
			number.  If there are no rows returned, display an error and exit the script.
			*/

			OCIFetchInto($stmt, &$total_rows);
				
			if ( !$total_rows[0] ) {
				echo "<h1>No hay registros para esta validacion ...</h1>";
				exit;
			} 
			
			echo "There are <b>$total_rows[0]</b> results.<br>\n"; 
			echo "Now showing results <b>$begin</b> to <b>$end</b>.<br><br>\n";   
			

			$begin =($offset+1); 
			$end = ($begin+($limit-1)); 
			if ($end > $total_rows[0]) { 
				$end = $total_rows[0]; 
			}
			
			OCIFreeStatement($stmt);

			$sql =" SELECT * ";
			$sql.=" FROM ".$prefijo."VF_servicios";
			$sql.=" WHERE CICLO=$cic and ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
			$sql.=" ".$validacion.">0 ";

			$stmt = OCIParse($conexion, $sql);

			if(!$stmt) {
				echo "<h1>ERROR - Could not parse SQL statement.</h1>";
				exit;
			}
			OCIExecute($stmt);
			
			

			$i=0;
			$j=0;
			while( OCIFetchInto($stmt, &$result_array) ) {
				if ($i>=$offset) {
					if ($j < $limit) {
						for ($k=0; $k<=count($result_array); $k++) {
							echo $result_array[$k]." ";
						}
						echo "";
						$j++;
					}
				}
				$i++;
			}
			echo "";
			
			$pages = intval($total_rows[0]/$limit); 
				 
			// $pages now contains total number of pages needed 
			// unless there is a remainder from division  
			if ($total_rows[0]%$limit) { 
				// has remainder so add one page  
				$pages++; 
			} 

			// Don't display PREV link if on first page 
			if ($offset!=0) {   
				$prevoffset=$offset-$limit; 
				echo   "<a href=\"genera_csv.php?offset=$prevoffset&codproceso=$codproceso&llave=$llave\"><< PREV</a> &nbsp; \n"; 
			} 
			
			for ($i=1;$i<=$pages;$i++) { 
				// Check if on current page 
				if (($offset/$limit) == ($i-1)) { 
					// $i is equal to current page, so don't display a link 
					echo "$i &nbsp; "; 
				} else { 
					// $i is NOT the current page, so display a link to page $i 
					$newoffset=$limit*($i-1); 
					//echo  "<a href=\"genera_csv.php?offset=$newoffset&codproceso=$codproceso&llave=$llave\">$i</a> &nbsp; \n"; 
				} 
			} 

			// Check to see if current page is last page 
			if (!((($offset/$limit)+1)==$pages) && $pages!=1) { 
				// Not on the last page yet, so display a NEXT Link 	
				$newoffset=$offset+$limit; 
				echo   "<a href=\"genera_csv.php?offset=$newoffset&codproceso=$codproceso&llave=$llave\">NEXT >></a><p>\n"; 
			} 		

			OCIFreeStatement($stmt);
			OCILogoff($conexion);
		
		}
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
		
			function inicio() {
			}
			
		</script>		
		
	</head>

	<body>	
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

