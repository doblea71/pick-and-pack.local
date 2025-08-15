<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../navegador.php");
	
	include ("../conectar_oracle.php");
	//include ("../conectar.php");
	include ("../funciones/fechas.php");	
	
	$llave=$_GET["llave"];
	$parametro=$_GET["parametro"];
	
	$array_llave=split("_",$llave);
	$ano=$array_llave[0]*1;
	$per=$array_llave[1]*1;
	$cic=$array_llave[2]*1;		
	$ver=$array_llave[3]*1;		
	$fechpro=$array_llave[4];		
	
	$busqueda =" SELECT * ";
	$busqueda.=" FROM ".$prefijo."vf_resumen";
	$busqueda.=" WHERE ANO='$ano' and PERIODO='$per' and CICLO='$cic' and VERSION='$ver' ";
	$busqueda.=" AND FECHAPROCESO=to_date('".$fechpro."','DD-MM-YYYY') ";
	
	if ($mysql=="NO") {	
	
		$parsed = ociparse($conexion, $busqueda);
		ociexecute($parsed);
		$nrows = ocifetchstatement($parsed, $results);
		
		if ( $parametro==1 ) {
			$doc ="";  	
			if ( 0 < $nrows ) {

				$totalnok = ($results["TOTALV1C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV2C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV3C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV4C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV5C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV6C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV7C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV8C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV9C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV10C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV11C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV12C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV13C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV14C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV15C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV16C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV17C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV18C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV19C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV20C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV21C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV22C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV23C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV24C"][0]*1);
				$totalnok = $totalnok+($results["TOTALV25C"][0]*1);
			
				$sql =" BEGIN ";
				$sql.=" UPDATE hfc.VF_RESUMEN ";
				$sql.=" SET TOTALNOKC=$totalnok, ";	
				$sql.=" TOTALOKC=TOTALFC-$totalnok ";	
				$sql.=" WHERE ANO='$ano' and PERIODO='$per' and CICLO='$cic' and VERSION='$ver' ";				
				$sql.=" AND FECHAPROCESO=to_date('".$fechpro."','DD-MM-YYYY') ;";				
				$sql.=" COMMIT; END; ";
				$parsetota = ociparse($conexion, $sql);			
				ociexecute($parsetota);
			
				$totalfc=$results["TOTALFC"][0];
				$totalok=$totalfc-$totalnok;
				$doc.=""."Clientes OK;".$totalok."\r\n";
				$doc.=""."Clientes con problemas en validacion;".$totalnok."\r\n";
			}
		}

		if ( $parametro==2 ) {

			if ( 0 < $nrows ) { 			

				$doc =""; $contador=1; 	
				while ( $contador < 26 ) { 
					$campoa='TOTALV'.$contador.'C';
					$campo=$results["$campoa"][0];
					
					if ( $campo>0 ) { 
					
						$busquedaval =" SELECT * ";
						$busquedaval.=" FROM ".$prefijo."vf_procesos";
						$busquedaval.=" WHERE CODPROCESO=$contador ";
						$parsed = ociparse($conexion, $busquedaval);
						ociexecute($parsed);
						$nrowsval = ocifetchstatement($parsed, $resultsval);
						if ( 0 < $nrowsval ) { 			
							$doc.="".$resultsval["DESCRIPCION"][0].";".$campo."\r\n"; 
						}
					}
					$contador=$contador+1;
				}
			}
		}
		
	} else {
	
		$rs_operacion=mysql_query($busqueda);
		$nrows = mysql_num_rows($rs_operacion);
		
		if ( $parametro==1 ) {
			$doc ="";  	
			if ( 0 < $nrows ) { 
				$totalok=mysql_result($rs_operacion,0,"TOTALOKC");
				$totalnok=mysql_result($rs_operacion,0,"TOTALNOKC");
				$doc.=""."Total OK;".$totalok."\r\n";
				$doc.=""."Total No OK;".$totalnok."\r\n";
			}
		}

		if ( $parametro==2 ) {
			$busquedaval =" SELECT * ";
			$busquedaval.=" FROM ".$prefijo."vf_procesos";
			$busquedaval.=" WHERE CODPROCESO<>99 ";
			$resultsval=mysql_query($busquedaval);
			mysql_result($resultsval,0,"DESCRIPCION");

			$doc ="";  	
			if ( 0 < $nrows ) { 
				if ( mysql_result($rs_operacion,0,"TOTALV1C")>0 ) { $doc.="".mysql_result($resultsval,0,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV1C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV2C")>0 ) { $doc.="".mysql_result($resultsval,1,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV2C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV3C")>0 ) { $doc.="".mysql_result($resultsval,2,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV3C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV4C")>0 ) { $doc.="".mysql_result($resultsval,3,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV4C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV5C")>0 ) { $doc.="".mysql_result($resultsval,4,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV5C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV6C")>0 ) { $doc.="".mysql_result($resultsval,5,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV6C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV7C")>0 ) { $doc.="".mysql_result($resultsval,6,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV7C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV8C")>0 ) { $doc.="".mysql_result($resultsval,7,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV8C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV9C")>0 ) { $doc.="".mysql_result($resultsval,8,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV9C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV10C")>0 ) { $doc.="".mysql_result($resultsval,9,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV10C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV11C")>0 ) { $doc.="".mysql_result($resultsval,10,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV11C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV12C")>0 ) { $doc.="".mysql_result($resultsval,11,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV12C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV13C")>0 ) { $doc.="".mysql_result($resultsval,12,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV13C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV14C")>0 ) { $doc.="".mysql_result($resultsval,13,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV14C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV15C")>0 ) { $doc.="".mysql_result($resultsval,14,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV15C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV16C")>0 ) { $doc.="".mysql_result($resultsval,15,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV16C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV17C")>0 ) { $doc.="".mysql_result($resultsval,16,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV17C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV18C")>0 ) { $doc.="".mysql_result($resultsval,17,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV18C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV19C")>0 ) { $doc.="".mysql_result($resultsval,18,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV19C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV20C")>0 ) { $doc.="".mysql_result($resultsval,19,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV20C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV21C")>0 ) { $doc.="".mysql_result($resultsval,20,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV21C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV22C")>0 ) { $doc.="".mysql_result($resultsval,21,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV22C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV23C")>0 ) { $doc.="".mysql_result($resultsval,22,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV23C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV24C")>0 ) { $doc.="".mysql_result($resultsval,23,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV24C")."\r\n"; }
				if ( mysql_result($rs_operacion,0,"TOTALV25C")>0 ) { $doc.="".mysql_result($resultsval,24,"DESCRIPCION").";".mysql_result($rs_operacion,0,"TOTALV25C")."\r\n"; }
			}
		}	
	}
			
	$file='resumenfacturacion.cvs';
	$archivo=fopen($file,"w");
	fwrite($archivo,utf8_encode($doc));
	fclose($archivo);	

?>

<html>
	<head>
		<title>Grafico</title>
		<link href="../estilos/estilosgrafico.css" type="text/css" rel="stylesheet">

	<script language="javascript">
		ventanaX = 700;
		ventanaY = 800; 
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
	<div id="tituloFormGrafico" class="header" align="center" >ESTADISTICA FACTURACION - <? echo $llave?></div>
		
	<script language="javascript" type="text/javascript" src="../../ampie/swfobject.js"></script>

	<div id="flashcontent1" align="center">
		<strong>You need to upgrade your Flash Player</strong>
	</div>
		
	<script type="text/javascript">
		var so = new SWFObject("../../ampie/ampie.swf", "ampie", "600", "850", "8", "#FFFFFF");
		so.addVariable("path", "../../ampie/");
		so.addVariable("settings_file", encodeURIComponent("../../graficos/cartera.xml"));
		so.addVariable("data_file", encodeURIComponent("resumenfacturacion.cvs"));
		so.write("flashcontent1");
	</script>
		
 </body>

</html>
