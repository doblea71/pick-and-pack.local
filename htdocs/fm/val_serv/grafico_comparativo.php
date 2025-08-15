<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar_oracle.php");
	//include ("../conectar.php");
	include ("../funciones/fechas.php");	
	
	function meses( $valormes )
	{	
		if ( $valormes==1 ) { $mes = "ENE"; }
		if ( $valormes==2 ) { $mes = "FEB"; }
		if ( $valormes==3 ) { $mes = "MAR"; }
		if ( $valormes==4 ) { $mes = "ABR"; }
		if ( $valormes==5 ) { $mes = "MAY"; }
		if ( $valormes==6 ) { $mes = "JUN"; }
		if ( $valormes==7 ) { $mes = "JUL"; }
		if ( $valormes==8 ) { $mes = "AGO"; }
		if ( $valormes==9 ) { $mes = "SEP"; }
		if ( $valormes==10 ) { $mes = "OCT"; }
		if ( $valormes==11 ) { $mes = "NOV"; }
		if ( $valormes==12 ) { $mes = "DIC"; }
		return $mes;	
	}	
	
	$llave=$_GET["llave"];
	$parametro=$_GET["parametro"];
	$ciclog=$_GET["ciclof2"];
	
	$array_llave=split("_",$llave);
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;		
	$ver=$array_llave[3]*1;		

	// SACA LAS SERIES
	//=======================
	$doc ="".'<chart>'."\r\n";
	$doc.="".'<series>'."\r\n";
	
	if ($mysql=="NO") {	
	
		$busqueda =" SELECT * ";
		$busqueda.=" FROM ".$prefijo."vf_resumen";

		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);
			
		$contador=0;	
		while ( $contador < $nrows ) {	
		
			$totalnok = ($results["TOTALV1C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV2C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV3C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV4C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV5C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV6C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV7C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV8C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV9C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV10C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV11C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV12C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV13C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV14C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV15C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV16C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV17C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV18C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV19C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV20C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV21C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV22C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV23C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV24C"][$contador]*1);
			$totalnok = $totalnok+($results["TOTALV25C"][$contador]*1);	
			
			$ANO = $results["ANO"][$contador];	
			$PERIODO = $results["PERIODO"][$contador];	
			$CICLO = $results["CICLO"][$contador];	
			$VERSION = $results["VERSION"][$contador];	
			$FECHAPROCESO = $results["FECHAPROCESO"][$contador];	
			$fechaconformato=cambiafecha( substr($FECHAPROCESO,0,2), substr($FECHAPROCESO,3,3), substr($FECHAPROCESO,7,2), 1 );
		
			$totalfc= $results["TOTALFC"][$contador];	
		
			if ( $totalfc > 0 ) {
				$sql_up =" BEGIN ";
				$sql_up.=" UPDATE hfc.VF_RESUMEN ";
				$sql_up.=" SET TOTALNOKC=$totalnok, ";	
				$sql_up.=" TOTALOKC=TOTALFC-$totalnok ";	
				$sql_up.=" WHERE ANO=$ANO and PERIODO=$PERIODO and CICLO=$CICLO and VERSION=$VERSION ";				
				$sql_up.=" AND FECHAPROCESO=to_date('".$fechaconformato."','DD-MM-YYYY') ;";				
				$sql_up.=" COMMIT; END; ";
				$parseupd = ociparse($conexion, $sql_up);			
				ociexecute($parseupd);
			}
			$contador=$contador+1;
		}	

		$busqueda = " SELECT * FROM ".$prefijo."vf_resumen";
		$busqueda.= " WHERE TOTALFC>0 AND CICLO=$ciclog ";
		$busqueda.= " Order by ANO desc, PERIODO asc ";
		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);
		
		$contador=0; 
		while ( $contador < $nrows ) { 
			$periodo=$results["PERIODO"][$contador];
			$doc.="".'<value xid="'.$periodo.'">'.meses($periodo).'</value>'."\r\n";
			$contador=$contador+1;
		}
		$doc.="".'</series>'."\r\n";

		
		// SACA LAS VALIDACIONES
		//=======================
		$doc.=""."\r\n";
		$doc.="".'<graphs>'."\r\n";

		$busqueda = " SELECT * FROM ".$prefijo."vf_resumen";
		$busqueda.= " WHERE TOTALFC>0 AND CICLO=$ciclog ";
		$busqueda.= " Order by ANO desc, PERIODO asc ";
		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);
		
		$columnas=1;
		while ( $columnas < 7 ) { 

			$doc.="".'<graph gid="'.$columnas.'">'."\r\n";
		
			$contador=0; $campo='TOTALV'.$columnas.'C';
			while ( $contador < $nrows ) { 
			
				$periodo=$results["PERIODO"][$contador];
				$totalnokc=$results["TOTALNOKC"][$contador];
				$totalfc=$results["TOTALFC"][$contador];
				$totalv=$results["$campo"][$contador];
				
				if ( $totalnokc>0 ) {
					$porcentaje=($totalv/$totalnokc)*100;
					$porcentaje=number_format($porcentaje,0,"","");
				} else {
					$porcentaje=0;
				}
					
				$totalok=$totalfc-$totalnok;
				$doc.=""."Clientes OK;".$totalok."\r\n";
				$doc.=""."Clientes con problemas en validacion;".$totalnok."\r\n";				
				
				$doc.="".'<value xid="'.$periodo.'">'.$porcentaje.'</value>'."\r\n";
				$contador=$contador+1;
			}
			$doc.="".'</graph>'."\r\n";
			$doc.=""."\r\n";
			$columnas=$columnas+1;
		}
		
		$doc.="".'</graphs>'."\r\n";
		$doc.="".'</chart>'."\r\n";
		$doc.=""."\r\n";
		
		$file='amline_data_opc.xml';
		$archivo=fopen($file,"w");
		fwrite($archivo,utf8_encode($doc));
		fclose($archivo);		
	
	} else {
		
		$busqueda =" SELECT * FROM ".$prefijo."vf_resumen Order by ano desc, periodo asc ";
		$rs_operacion=mysql_query($busqueda);
		$nrows = mysql_num_rows($rs_operacion);
		
		$contador=0; 
		while ( $contador < $nrows ) { 
			$periodo=mysql_result($rs_operacion,$contador,"periodo");
			$doc.="".'<value xid="'.$periodo.'">'.meses($periodo).'</value>'."\r\n";
			$contador=$contador+1;
		}
		$doc.="".'</series>'."\r\n";

		
		// SACA LAS VALIDACIONES
		//=======================
		$doc.=""."\r\n";
		$doc.="".'<graphs>'."\r\n";

		$busqueda =" SELECT * FROM ".$prefijo."vf_resumen Order by ano desc, periodo asc ";
		$rs_operacion=mysql_query($busqueda);
		$nrows = mysql_num_rows($rs_operacion);
		
		$columnas=1;
		while ( $columnas < 7 ) { 

			$doc.="".'<graph gid="'.$columnas.'">'."\r\n";
		
			$contador=0; $campo='totalv'.$columnas.'c';
			while ( $contador < $nrows ) { 
				$periodo=mysql_result($rs_operacion,$contador,"periodo");
				
				$totalnokc=mysql_result($rs_operacion,$contador,"totalnokc");
				$totalfc=mysql_result($rs_operacion,$contador,"totalfc");
				
				$totalv=mysql_result($rs_operacion,$contador,$campo);
				
				$porcentaje=($totalv/$totalnokc)*100;
				$porcentaje=number_format($porcentaje,0,"","");
				
				$doc.="".'<value xid="'.$periodo.'">'.$porcentaje.'</value>'."\r\n";
				$contador=$contador+1;
			}
			$doc.="".'</graph>'."\r\n";
			$doc.=""."\r\n";
			$columnas=$columnas+1;
		}
		
		$doc.="".'</graphs>'."\r\n";
		$doc.="".'</chart>'."\r\n";
		$doc.=""."\r\n";
		
		$file='amline_data_opc.xml';
		$archivo=fopen($file,"w");
		fwrite($archivo,utf8_encode($doc));
		fclose($archivo);	
	}
	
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
		<title>Grafico</title>
		<link href="../estilos/estiloslog.css" type="text/css" rel="stylesheet">

	<script language="javascript">
		ventanaX = 700;
		ventanaY = 750; 
		self.resizeTo(ventanaX,ventanaY);
	
	var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function inicio(numregistros) {
			if (numregistros==0) { 						
				alert("No hay informacion para los datos ingresados ...");
				windows.close();
			}			
		}
		
	</script>
</head>

<body onLoad="inicio('<? echo $nrows?>')" Scroll="NO">

		
	<script language="javascript" type="text/javascript" src="../../amline/swfobject.js"></script>

	<div id="flashcontent1" align="center">
		<strong>You need to upgrade your Flash Player</strong>
	</div>
		
	<script type="text/javascript">
		var so = new SWFObject("../../amline/amline.swf", "amline", "109%", "100%", "8", "#FFFFFF");
		so.addVariable("path", "../../amline/");
		so.addVariable("settings_file", encodeURIComponent("../../graficos/amline_settings.xml"));
		so.addVariable("data_file", encodeURIComponent("amline_data_opc.xml"));
		so.write("flashcontent1");
	</script>
		
 </body>

</html>
