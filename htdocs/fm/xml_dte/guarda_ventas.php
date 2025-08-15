<?
	header('Content-Type: text/html; charset=UTF-8');
	
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	
	include ("../funciones/val_caracteres.php");	

	$accion=$_POST["accion"];
	$registro=$_POST["registro"];
	$fecha=$_POST["fecha"];
	$fecha_libro=$_POST["fecha_libro"];
	$tipodte=$_POST["tipodte"];	
	$numdoc=$_POST["numdoc"];
	$totalexento=$_POST["totalexento"];
	$totalneto=$_POST["totalneto"];
	$totaliva=$_POST["totaliva"];
	$total=$_POST["total"];						
	$rut=$_POST["arut"];
	$rsocial=$_POST["rsocial"];

	$codivanorec=0;
	$mntivanorec=0;	
	$codimp=0;
	$tasaimp=0;
	$mntimp=0;
	$totivausocomun=0;
	$fctprop=0;
	$totcredivausocomun=0;
	$ivafueraplazo=0;
	$totopivausocomun=0;

	if ( $accion=="alta" ) {
			
		$query_operacion = " INSERT INTO librodiario ";
		$query_operacion.= " ( id, fecha, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, ";
		$query_operacion.= "   CodIVANoRec, MntIVANoRec, CodImp, TasaImp, MntImp, TotOpIVAUsoComun, TotIVAUsoComun, ";
		$query_operacion.= "   FctProp, TotCredIVAUsoComun, total, ivafueraplazo, local, numdoc, tipo, enviada, rutdoc, rznsoc, fecha_libro ) ";
		$query_operacion.= " VALUES ";
		$query_operacion.= " ( '', '$fecha', '$tipodte', '0', 0, $totalexento, $totalneto, $totaliva, ";
		$query_operacion.= " $codivanorec, $mntivanorec, $codimp, $tasaimp, $mntimp, $totopivausocomun, $totivausocomun, ";
		$query_operacion.= " $fctprop, $totcredivausocomun, $total, $ivafueraplazo, 1, $numdoc, 'V', 0, '$rut', '$rsocial', '$fecha_libro' ) ";
		$rs_query=mysql_query($query_operacion);		
		
		
		//===========================================================
		//   GUARDA LOS IMPUESTOS ADICIONALES
		//===========================================================
		$sel_impuestos =" SELECT * FROM articulos_imptos Order By cod_sii ASC";
		$rs_impuestos=mysql_query($sel_impuestos);									
								
		$contador=0;
		while ( $contador < mysql_num_rows($rs_impuestos) ) {

			$cod_sii=mysql_result($rs_impuestos,$contador,"cod_sii");
			$porcentaje=mysql_result($rs_impuestos,$contador,"porcentaje");
			$retencion=mysql_result($rs_impuestos,$contador,"retencion");
			$referencia=mysql_result($rs_impuestos,$contador,"referencia");

			$nom_var=str_replace(' ', '', $referencia);
			$valor=0;
			$valor=$_POST["$nom_var"];
					
			if ( $valor>0 ) {

				$query_imptoa = " INSERT INTO librodiario_imptos ";
				$query_imptoa.= " ( id_imptos, tipodte_imptos, numdoc_imptos, cv_imptos, codsii_impto, porc_impto, rete_impto, monto_impto )";
				$query_imptoa.= " VALUES ";
				$query_imptoa.= " ( '', $tipodte, $numdoc, 'V', $cod_sii, $porcentaje, $retencion, $valor ) ";
				$rs_imptoa=mysql_query($query_imptoa);		
						
			}
					
			$contador=$contador+1; 
		}
		//===========================================================
		//===========================================================
		
		

 		if ($rs_query) { 
			?><script>
				alert ( "La nueva venta han sido ingresada correctamente..." );
				window.close();
			</script><?		
		}
	}

	if ($accion=="modificar") {

		$query =" UPDATE librodiario SET ";
		$query.=" fecha='$fecha', tipodocumento='$tipodte', coddocumento='0', codformapago=0, totalexento=$totalexento, fecha_libro='$fecha_libro', ";
		$query.=" totalneto=$totalneto, totaliva=$totaliva, ";
		$query.=" total=$total, ";
		$query.=" local=1, numdoc=$numdoc, tipo='V', enviada=0, rutdoc='$rut', rznsoc='$rsocial' ";
		$query.=" WHERE id=$registro ";
		$rs_query=mysql_query($query);
		
		//===========================================================
		//   ACTUALIZA LOS IMPUESTOS ADICIONALES
		//===========================================================
		$sel_impuestos =" SELECT * FROM articulos_imptos Order By cod_sii ASC";
		$rs_impuestos=mysql_query($sel_impuestos);									
								
		$contador=0;
		while ( $contador < mysql_num_rows($rs_impuestos) ) {

			$cod_sii=mysql_result($rs_impuestos,$contador,"cod_sii");
			$porcentaje=mysql_result($rs_impuestos,$contador,"porcentaje");
			$retencion=mysql_result($rs_impuestos,$contador,"retencion");
			$referencia=mysql_result($rs_impuestos,$contador,"referencia");

			$nom_var=str_replace(' ', '', $referencia);
			$valor=0;
			$valor=$_POST["$nom_var"];
					
			$sel_impuestos =" SELECT * FROM librodiario_imptos WHERE ";
			$sel_impuestos.=" tipodte_imptos=$tipodte AND ";
			$sel_impuestos.=" numdoc_imptos=$numdoc AND ";
			$sel_impuestos.=" codsii_impto=$cod_sii AND ";
			$sel_impuestos.=" cv_imptos='V' ";
			$sel_impuestos.=" ORDER BY codsii_impto ASC";
			$rs_caso=mysql_query($sel_impuestos);									
			if ( 0 < mysql_num_rows($rs_caso) ) {
			
				$query_imptoa = " UPDATE librodiario_imptos SET monto_impto=$valor ";
				$query_imptoa.= " WHERE ";
				$query_imptoa.= " tipodte_imptos=$tipodte AND ";
				$query_imptoa.= " codsii_impto=$cod_sii AND ";
				$query_imptoa.= " numdoc_imptos=$numdoc AND ";
				$query_imptoa.= " cv_imptos='V' ";
				$rs_imptoa=mysql_query($query_imptoa);		
				
			} else {

				if ( $valor>0 ) {
					$query_imptoa = " INSERT INTO librodiario_imptos ";
					$query_imptoa.= " ( id_imptos, tipodte_imptos, numdoc_imptos, cv_imptos, codsii_impto, porc_impto, rete_impto, monto_impto )";
					$query_imptoa.= " VALUES ";
					$query_imptoa.= " ( '', $tipodte, $numdoc, 'V', $cod_sii, $porcentaje, $retencion, $valor ) ";
					$rs_imptoa=mysql_query($query_imptoa);		
				}
				
			}
					
			$contador=$contador+1; 
		}
		//===========================================================
		//===========================================================
		

		if ($rs_query==true) { 
			?><script>
				alert ("La venta han sido modificada correctamente...");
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
