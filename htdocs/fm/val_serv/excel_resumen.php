<?php
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=Resumen_de_validacion.xls");
	header("Pragma: no-cache");
	header("Expires: 0");	
	
	include ("../conectar_oracle.php");
	
	$llave=$_GET["llave"];
	
	function cambiafecha( $dia, $mes, $ano, $formato ) {
	
		if ($mes=='ENE' or $mes=='JAN') { $mesn='01'; }
		if ($mes=='FEB' or $mes=='FEB') { $mesn='02'; }
		if ($mes=='MAR' or $mes=='MAR') { $mesn='03'; }
		if ($mes=='ABR' or $mes=='APR') { $mesn='04'; }
		if ($mes=='MAY' or $mes=='MAY') { $mesn='05'; }
		if ($mes=='JUN' or $mes=='JUN') { $mesn='06'; }
		if ($mes=='JUL' or $mes=='JUL') { $mesn='07'; }
		if ($mes=='AGO' or $mes=='AUG') { $mesn='08'; }
		if ($mes=='SEP' or $mes=='SEP') { $mesn='09'; }
		if ($mes=='OCT' or $mes=='OCT') { $mesn='10'; }
		if ($mes=='NOV' or $mes=='NOV') { $mesn='11'; }
		if ($mes=='DIC' or $mes=='DEC') { $mesn='12'; }
		if ($ano=='10' or $ano=='2010') { $anoo='2010'; }
		if ($ano=='11' or $ano=='2011') { $anoo='2011'; }
		if ($ano=='12' or $ano=='2012') { $anoo='2012'; }	
		
		if ( $formato==1 ) return($dia.'-'.$mesn.'-'.$anoo);
		if ( $formato==2 ) return($anoo.'-'.$mesn.'-'.$dia);
	}	
	
?>

<html>
	<head>
		<title>Resumen de RUT con validaciones erroneas</title>
	    <style type="text/css">
        </style>
		
		<script language="javascript">
		
			function inicio() { }
			
		</script>		
		
	</head>

	<body>	
		<table width="100%" cellspacing=0 cellpadding=3 border=0>
			<tr valign="middle" bgcolor="#FFCC6F" font color="#000000">		
				<td width="20%"><div align="left" class="Estilo1">AÑO</div></td>
				<td width="5%"><div align="left" class="Estilo1">PERIODO</div></td>
				<td width="18%"><div align="left" class="Estilo1">CICLO</div></td>							
				<td width="20%"><div align="left" class="Estilo1">FECHAPROCESO</div></td>
				<td width="20%"><div align="left" class="Estilo1">VERSION</div></td>
				<td width="20%"><div align="left" class="Estilo1">VALIDACION</div></td>
				<td width="11%"><div align="left" class="Estilo1">CLIENTES</div></td>
				<td width="11%"><div align="left" class="Estilo1">MONTO</div></td>
			</tr>
			<?		
			
			$array_llave=split("_",$llave);
			$ano=$array_llave[0]*1;
			$per=$array_llave[1]*1;
			$cic=$array_llave[2]*1;	
			$ver=$array_llave[3]*1;		
			$fechaproceso=$array_llave[4];	
				
			$sql =" SELECT * FROM ".$prefijo."VF_LOG_PROCESOS ";
			$sql.=" WHERE CICLO=$cic and ANO=$ano and PERIODO=$per and VERSION=$ver AND ";
			$sql.=" FECHAPROCESO=to_date('".$fechaproceso."','DD-MM-YYYY') ";

			$stmt = OCIParse($conexion, $sql);

			if(!$stmt) {
				echo "<h1>ERROR - Could not parse SQL statement.</h1>";
				exit;
			}
			OCIExecute($stmt);			
			
					$i=0; $j=0; $p=0; 
					while( OCIFetchInto($stmt, &$result_array) ) {
							
								$estadop=$result_array[7];
								if ( $estadop==1 ) { $imagens= "sem_pro.png"; }
								if ( $estadop==2 ) { $imagens= "sem_ok.png";  }
								if ( $estadop==3 ) { $imagens= "sem_err.png"; }
								if ( $estadop==99 ) { $imagens= "error1.png"; }
								
								$dia=substr($result_array[3],0,2);
								$mes=substr($result_array[3],3,3);
								$anoo=substr($result_array[3],7,2);
								
								if ($mes=='ENE' or $mes=='JAN') { $mesn='01'; }
								if ($mes=='FEB' or $mes=='FEB') { $mesn='02'; }
								if ($mes=='MAR' or $mes=='MAR') { $mesn='03'; }
								if ($mes=='ABR' or $mes=='APR') { $mesn='04'; }
								if ($mes=='MAY' or $mes=='MAY') { $mesn='05'; }
								if ($mes=='JUN' or $mes=='JUN') { $mesn='06'; }
								if ($mes=='JUL' or $mes=='JUL') { $mesn='07'; }
								if ($mes=='AGO' or $mes=='AUG') { $mesn='08'; }
								if ($mes=='SEP' or $mes=='SEP') { $mesn='09'; }
								if ($mes=='OCT' or $mes=='OCT') { $mesn='10'; }
								if ($mes=='NOV' or $mes=='NOV') { $mesn='11'; }
								if ($mes=='DIC' or $mes=='DEC') { $mesn='12'; }
								if ($anoo=='10') { $anoo='2010'; }
								if ($anoo=='11') { $anoo='2011'; }
								if ($anoo=='12') { $anoo='2012'; }
								
								$fecf=$dia."-".$mesn."-".$anoo;
								
								$lallave=$result_array[1]."_".$result_array[2]."_".$result_array[0]."_".$fecf."_".$result_array[4];
								
								$diae=substr($result_array[8],0,2);
								$mese=substr($result_array[8],3,3);
								$anooe=substr($result_array[8],7,2);
								
								$fecestado=cambiafecha($diae, $mese, $anooe, 2); 
								
								// ==================================================================================
								// SACA CANTIDAD DE CLIENTES Y MONTO PARA CADA VALIDACION Y LA PRESENTA EN PANTALLA
								// ==================================================================================
								$anoc=$result_array[1];
								$periodoc=$result_array[2];
								$cicloc=$result_array[0];
								$versionc=$result_array[4];
								
								$sql =" SELECT * ";
								$sql.=" FROM ".$prefijo."VF_resumen";
								$sql.=" WHERE CICLO=$cicloc and ANO=$anoc and PERIODO=$periodoc and VERSION=$versionc AND ";
								$sql.=" FECHAPROCESO=to_date('".$fecf."','DD-MM-YYYY') ";

								$parsedr = OCIParse($conexion, $sql);			
								ociexecute($parsedr);
								$nrowsr = ocifetchstatement($parsedr, $resultsccli);								
								
								if ( $nrowsr>0 && $result_array[5]==99 ) {
									$numclientes=$resultsccli["TOTALFC"][0];
									$montofac=$resultsccli["TOTALFM"][0];
									$numclientes=number_format($numclientes,0,",",".");
									$montofac=number_format($montofac,0,",",".");
								} else {
									$numclientes=$resultsccli["TOTALV$result_array[5]C"][0];
									$montofac=$resultsccli["TOTALV$result_array[5]M"][0];
									$numclientes=number_format($numclientes,0,",",".");
									$montofac=number_format($montofac,0,",",".");
								}
								// ========================================================
								// ========================================================
								
								if ( $p===0 ) { 
									$p=1; 
								} 
								if ($j % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
								<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
									<td width="4%"><div align="left"><? echo $result_array[1]?></div></td>
									<td width="5%"><div align="left"><? echo $result_array[2]?></div></td>
									<td width="4%"><div align="left"><? echo $result_array[0]?></div></td>
									<td width="7%"><div align="left"><? echo $result_array[3]?></div></td>
									<td width="6%"><div align="left"><? echo $result_array[4]?></div></td>
									<td width="23%"><div align="left"><? echo "(".$result_array[5].") ".$result_array[6]?></div></td>
									<td width="8%"><div align="left"><? echo $numclientes?></div></td>
									<td width="9%"><div align="rigth"><? echo $montofac?></div></td>
								</tr> <? 
						} ?>
		
		</table>
	</body>
</html>

