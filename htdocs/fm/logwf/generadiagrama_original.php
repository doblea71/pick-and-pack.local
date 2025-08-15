<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar.php");

	$nombre=$_GET["ot"];
	$arut=$_GET["rut"];
	$cboPais=$_GET["tipo"];
	$distintos=$_GET["dist"];
	
	$where="1=1";
	if ( $nombre <> "" ) { $where.=" AND logwf.ot='$nombre'"; }
	if ( $arut <> "" ) { $where.=" AND logwf.rut='$arut'"; }
	if ( $cboPais <> 0 ) { $where.=" AND logwf.tipo='$cboPais'"; }	
	if ( $distintos == 1 ) { $filtro = " DISTINCT accion "; } else { $filtro = " * "; }	
	
	if ( ($nombre<>"") or ($arut<>"") or ($cboPais<>0) or ($distintos==1) ) {
	
		$busqueda = " SELECT ";
		$busqueda.= $filtro;
		$busqueda.= " FROM logwf ";
		$busqueda.= " WHERE 1=1 AND ".$where;
		$res = mysql_query($busqueda);

		// put all the data inside an array
		$arr = array();
		while($obj = mysql_fetch_object($res)){
			$arr[] = $obj;
		}

		// echo series
		$doc ="";
		$doc.=""."digraph finite_state_machine {";
		$doc.=""."\r\n";
		$doc.=""."    rankdir=LR;";
		$doc.=""."\r\n";
		$doc.="".'    size="20,20"';
		$doc.=""."\r\n";
		$doc.=""."    node [shape = circle];";
		$doc.=""."\r\n";		
		$doc.=""."    node [style=filled];";
		$doc.=""."\r\n";
		$doc.=""."\r\n";
	
		//if ( $nombre <> "" ) {  $doc.=""."OT:".$nombre; }
		//if ( $arut <> "" ) { $doc.=""."RUT:".$arut; }
		//if ( $cboPais <> 0 ) { $doc.=""."TipoOT:".$cboPais; }	
		//$doc.=""."\r\n";
	
		for ($i = sizeof($arr)-1; $i >= 0; $i--) {  
			$accion = $arr[$i]->accion. " [ label=".$arr[$i]->ticket." ];"; 
			$doc.="".$accion."\r\n";
		}
		$doc.=""."\r\n";
		$doc.="".'ReinCorteFac [color="0.000 1.000 1.000"];'."\r\n";
		$doc.="".'ReinDGetR [color="0.000 1.000 1.000"];'."\r\n";
		$doc.="".'ReinCorteIW [color="0.000 1.000 1.000"];'."\r\n";
		$doc.="".'CierreTicket [color="0.305 0.625 1.000"];'."\r\n";
		$doc.="".'EsperaReact [color="0.305 0.625 1.000"];'."\r\n";
		$doc.="".'CierreOT [color="0.305 0.625 1.000"];'."\r\n";
		$doc.="".'EtapaCierre [color="0.305 0.625 1.000"];'."\r\n";
		$doc.="".'CorteFac [color="0.590 0.273 1.000"];'."\r\n";
		$doc.="\r\n";
		$doc.="}";

		$file="C:\Archivos de programa\Graphviz2.26.3\bin\ejemplo4.dot";
		$archivo=fopen($file,"w");
		fwrite($archivo,utf8_encode($doc));
		fclose($archivo);
			
		system("cd C:\Archivos de programa\Graphviz2.26.3\bin");
		system("dot.exe -Tpng ejemplo4.dot -o ejemplo4.png");

		?><script>
			alert("Diagrama generado ...");
		</script><?			
		
	} else {
		?><script>
			alert("Debe seleccionar un subconjunto para generar el diagrama...");
		</script><?	
	}
		
?>

<html>

	<head>
	</head>

	<body>
	</body>

</html>



