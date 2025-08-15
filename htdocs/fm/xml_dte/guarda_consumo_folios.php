<?
	header('Content-Type: text/html; charset=UTF-8');
	
	include ("../conectar.php"); 

	$modo=$_POST["modo"];
	$registro=$_POST["registro"];
	$fecha_inicio=$_POST["fecha_inicio"];
	$fecha_hoy=date("Y-m-d");
	
	$neto39=$_POST["neto39"];
	$iva39=$_POST["iva39"];
	$exento39=$_POST["exento39"];
	$total39=$_POST["total39"];
	$utilizados39=$_POST["utilizados39"];
	$final39=$_POST["final39"];
	$inicial39=$_POST["inicial39"];
		
	$neto41=$_POST["neto41"];
	$iva41=$_POST["iva41"];
	$exento41=$_POST["exento41"];
	$total41=$_POST["total41"];
	$utilizados41=$_POST["utilizados41"];
	$final41=$_POST["final41"];
	$inicial41=$_POST["inicial41"];
		
	$neto61=$_POST["neto61"];
	$iva61=$_POST["iva61"];
	$exento61=$_POST["exento61"];
	$total61=$_POST["total61"];
	$utilizados61=$_POST["utilizados61"];
	$final61=$_POST["final61"];
	$inicial61=$_POST["inicial61"];
	
	if ( $modo=="2" ) {
		
		//=============================================================
		//           SE OBTIENE SECUENCIA DEL AÑO EN CURSO
		//=============================================================
		$elano = 0;
		$query_operacion = " SELECT max(year(fecha_inicio)) as elano FROM sii_envio_folios "; 
		$rs_operacion=mysql_query($query_operacion);
		$elano = mysql_result($rs_operacion,0,"elano");		
		
		$ano_fecha_inicio = substr($fecha_inicio,0,4);
		if ( $ano_fecha_inicio > $elano  ) {
			$elano = $ano_fecha_inicio;
		}
		
		$secu = 0;
		$query_operacion = " SELECT max(secuencia) as secu FROM sii_envio_folios where year(fecha_inicio)=$elano "; 
		$rs_operacion=mysql_query($query_operacion);
		$secu = mysql_result($rs_operacion,0,"secu");
		
		if ( $secu+1 < 999 ) {
			$secu = $secu + 1;
		} else {
			$secu = 1;
		}	
		
		$nombre_doc='ConsumoFolios_39_'.$fecha_inicio.'_'.$fecha_inicio.'_firmado';
			
		$query_operacion = " INSERT INTO sii_envio_folios ";
		$query_operacion.= " ( netosu, mntivasu, mntoexentosu, mnttotalsu, emitidossu, anuladossu, utilizadossu, inicialsu, finalsu,  ";
		$query_operacion.= "  netotn, mntivatn, mntoexentotn, mnttotaltn, emitidostn, anuladostn, utilizadostn, inicialtn, finaltn,  ";
		$query_operacion.= "  netocu, mntivacu, mntoexentocu, mnttotalcu, emitidoscu, anuladoscu, utilizadoscu, inicialcu, finalcu, trackid, fecha_inicio, fecha_fin  )";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '$neto61', '$iva61', '$exento61', '$total61', '0', '0', '$utilizados61', '$inicial61', '$final61', ";
		$query_operacion.= " '$neto39', '$iva39', '$exento39', '$total39', '0', '0', '$utilizados39', '$inicial39', '$final39', ";
		$query_operacion.= " '$neto41', '$iva41', '$exento41', '$total41', '0', '0', '$utilizados41', '$inicial41', '$final41', 'FOLIOS DE LOCAL', '$fecha_inicio', '$fecha_inicio' ) ";
		$rs_query=mysql_query($query_operacion);	
		
 		if ($rs_query) { 
			?><script>
				alert ( "Los consumos de folios de local se ingresaron correctamente..." );
				window.close();
			</script><?		
		}
	}

	if ( $modo=="1" ) {

		$query =" UPDATE sii_envio_folios SET ";
		$query.=" fecha_inicio='$fecha_inicio', fecha_fin='$fecha_inicio', ";	
		$query.=" netosu='$neto61', mntivasu='$iva61', mntoexentosu='$exento61', mnttotalsu='$total61', utilizadossu='$utilizados61', inicialsu='$inicial61', finalsu='$final61', ";	
		$query.=" netotn='$neto39', mntivatn='$iva39', mntoexentotn='$exento39', mnttotaltn='$total39', utilizadostn='$utilizados39', inicialtn='$inicial39', finaltn='$final39', ";	
		$query.=" netocu='$neto41', mntivacu='$iva41', mntoexentocu='$exento41', mnttotalcu='$total41', utilizadoscu='$utilizados41', inicialcu='$inicial41', finalcu='$final41'  ";	
		$query.=" WHERE id=$registro ";
		$rs_query=mysql_query($query);

		if ($rs_query) { 
			?><script>
				alert ( "Los consumos de folios fueron modificados correctamente..." );
				window.close();
			</script><?		
		}
	}

?>

<html>
	<head>		
		<meta charset=utf-8">	
	</head>
	<body></body>
</html>
