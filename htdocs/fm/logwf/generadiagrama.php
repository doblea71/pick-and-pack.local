<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar.php");

	function coloretapa($accionetapa) {
	
		// SEPARA LAS ETAPAS
		$caracter   = '>';
		$posicion = strpos($accionetapa, $caracter);

		$etapaa = trim(substr($accionetapa, 0, $posicion-1 ));
		$etapab = trim(substr($accionetapa, $posicion+1 ));

		$inicioca=trim( substr( trim($etapaa),0,4 ) );
		$iniciocb=trim( substr( trim($etapab),0,4 ) );
		
		$docu="";
		if ( substr_count($etapaa, 'Rein')>0 or $inicioca=='Rein' ) {
			$docu="".trim($etapaa).' [color="0.000 1.000 1.000"];'."\r\n";
		}	
		if ( substr_count($etapab, 'Rein')>0 or $iniciocb=='Rein' ) {
			$docu.=""."\r\n";
			$docu.="".$etapab.' [color="0.000 1.000 1.000"];'."\r\n";
		}				
		if ( substr_count($etapaa, 'Cierre')>0 or $inicioca=='Cier' ) {
			$docu.=""."\r\n";
			$docu.="".$etapaa.' [color="0.305 0.625 1.000"];'."\r\n";
		}			
		if ( substr_count($etapab, 'Cierre')>0 or $iniciocb=='Cier' ) {
			$docu.=""."\r\n";
			$docu.="".$etapab.' [color="0.305 0.625 1.000"];'."\r\n";
		}	
		return ($docu);
	}
	
	$nombre=$_GET["ot"];
	$arut=$_GET["rut"];
	$cboPais=$_GET["tipo"];
	$baccion=$_GET["accion"];
	$tiquet=$_GET["tiquet"];
	$distintos=$_GET["dist"];
	$tipoot=$_GET["tipoot"];
	
	$where="1=1";
	if ( $nombre <> "" ) { $where.=" AND logwf.ot='$nombre'"; }
	if ( $arut <> "" ) { $where.=" AND logwf.rut='$arut'"; }
	if ( $cboPais <> "" ) { $where.=" AND logwf.tipo='$cboPais'"; }	
	if ( $baccion <> "" ) { $where.=" AND logwf.accion='$baccion'"; }
	if ( $tiquet > 0 ) { $where.=" AND logwf.ticket='$tiquet'"; }
	if ( $tipoot <> "" ) { $where.=" AND logwf.orden='$tipoot'"; }	
	if ( $distintos == 1 ) { $filtro = " DISTINCT accion "; } else { $filtro = " * "; }	
	
	if ( ($nombre<>"") or ($arut<>"") or ($cboPais<>"") or ($baccion<>"") or ($tiquet>0) or ($distintos==1) ) {
	
		// SE LIMPIA ARCHIVO TEMPORAL
		// =================================
		$llenatmp = " TRUNCATE logwf_tmp ";
		$llenaresdf = mysql_query($llenatmp);	
		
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
	
		for ($i = sizeof($arr)-1; $i >= 0; $i--) {  
			
			if ($arr[$i]->ticket <> "") {
				if ($arr[$i]->des_serweb <> "") {
					$titulol=$arr[$i]->des_serweb.'_'.$arr[$i]->ticket;
				} else {
					$titulol='SWS'.'_'.$arr[$i]->ticket;
				}	
				$accion = trim($arr[$i]->accion). " [ label=".$titulol." ];"; 
			} else {
				$accion = trim($arr[$i]->accion); 
			}
			
			$doc.=coloretapa($arr[$i]->accion);
			
			$doc.="".$accion."\r\n";
			
			//SE LLENA TABLA TEMPORAL CON DATOS DEL DIAGRAMA
			//==============================================

			$tipod=$arr[$i]->tipo;
			$idxx=$arr[$i]->id;
			$rutxx=$arr[$i]->rut;
			$otxx=$arr[$i]->ot;
			$ticketxx=$arr[$i]->ticket;
			$etapa_inixx=$arr[$i]->etapa_ini;
			$etapa_finxx=$arr[$i]->etapa_fin;
			$fechaxx=$arr[$i]->fecha;
			$horaxx=$arr[$i]->hora;
			$diferenciaxx=$arr[$i]->diferencia;
			$tipoxx=$arr[$i]->tipo;
			$ordenxx=$arr[$i]->orden;
			$accionxx=$arr[$i]->accion;
			$id_serwebxx=$arr[$i]->id_serweb;
			$des_serwebxx=$arr[$i]->des_serweb;
			$id_operwebxx=$arr[$i]->id_operweb;
			$des_operweb=$arr[$i]->des_operweb;
			
			$llenatmp = " INSERT INTO logwf_tmp ";
			$llenatmp.= " ( id, rut, ot, ticket, etapa_ini, etapa_fin, fecha ,hora, diferencia, tipo, orden, accion, id_serweb, des_serweb, id_operweb, des_operweb ) ";
			$llenatmp.= " VALUES ";
			$llenatmp.= " ( '', '$rutxx', '$otxx', '$ticketxx', '$etapa_inixx', '$etapa_finxx', '$fechaxx', '$horaxx', '$diferenciaxx', '$tipoxx', '$ordenxx', '$accionxx', '$id_serwebxx', '$des_serwebxx', '$id_operwebxx', '$des_operwebxx' ) ";
 			$llenaresdf = mysql_query($llenatmp);		
		
		}
		$doc.=""."\r\n";
		$doc.="\r\n";
		
		$busquedadf = " SELECT * FROM tipo_flujo ";
		$busquedadf.= " WHERE codflu='$cboPais'";
		$resdf = mysql_query($busquedadf);		

		if (mysql_num_rows($resdf)>0) {	
			$descflu=mysql_result($resdf,0,descflu);
		} else {
			$descflu="";
		}	

		$nombred=$cboPais." - ".$descflu;
		
		$doc.='label ="'.$nombred.'";';
		$doc.="fontsize=14;\r\n ";
		
		$doc.="}";

		//   a) Primero configura tu php.ini donde dice safe_mode= off, y safe_mode_exec_dir= On.
		//   b) Ir a Inicio - ejecutar
		//   c) Escribir services.msc
		//   d) Localizar el servicio de apache y darle click con el botón derecho, seleccionando propiedades
		//   e) Irte a la pestaña Iniciar Sesión
		//   f) Dar click en "Permitir a los serbvicios que interactúen con el escritorio"
		//   g) Reiniciar apache
		
		// SE DEBE UTILIZAR COMILLAS SIMPLES ', PARA LOS NOMBRES DE ARCHIVO Y COMANDO PARA QUE NO EVALUE EL STRING
		// ===================================================================================================================
		$file='c:\AppServ\www\fm\logwf\Graphviz2263\bin\ejemplo4.dot';
		$archivo=fopen($file,"w");
		fwrite($archivo,utf8_encode($doc));
		fclose($archivo);
		
		if (file_exists($file)) {
			$comando='c:\AppServ\www\fm\logwf\Graphviz2263\bin\dot.exe -Tpng c:\AppServ\www\fm\logwf\Graphviz2263\bin\ejemplo4.dot -o c:\AppServ\www\fm\logwf\Graphviz2263\bin\ejemplo4.png';
			exec($comando); 
			?><script>
				miPopup = window.open("ver_diagrama.php?codflujo=<? echo $cboPais?>","miwin","scrollbars=yes, Toolbar=YES  ");
				miPopup.focus();
			</script><?				
		} else {
			?><script>
				alert("No existe archivo ...");
			</script><?			
		}
		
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



