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
	$codivanorec=$_POST["codivanorec"];
	$mntivanorec=$_POST["mntivanorec"];	
	$codimp=$_POST["codimp"];
	$tasaimp=$_POST["tasaimp"];
	$mntimp=$_POST["mntimp"];
	$totivausocomun=$_POST["totivausocomun"];
	$fctprop=$_POST["fctprop"];
	$totcredivausocomun=$_POST["totcredivausocomun"];
	$ivafueraplazo=$_POST["ivafueraplazo"];
	$rut=$_POST["arut"];
	$rsocial=$_POST["rsocial"];

	if ( $accion=="alta" ) {

			//===============================================================================
			//===    VERIFICA QUE NO SE REPITA LA COMPRA
			//===============================================================================
			
			$query_operacion = " SELECT * FROM librodiario WHERE ";
			$query_operacion.= " numdoc=$numdoc AND rutdoc='$rut' AND total=$total AND tipodocumento=$tipodte AND fecha='$fecha' ";
			$rs_query = mysql_query($query_operacion);	
			$num_reg = mysql_num_rows($rs_query);

			if ( $num_reg == 0 ) {
				$query_operacion = " SELECT * FROM librodiario WHERE ";
				$query_operacion.= " numdoc=$numdoc AND rutdoc='$rut' AND tipodocumento=$tipodte ";
				$rs_query = mysql_query($query_operacion);	
				$num_reg = mysql_num_rows($rs_query);
			}	
			
			if ( $num_reg == 0 ) {
	
				if ( $fctprop>0 ) { 
					$totopivausocomun=1; 
					$totcredivausocomun = $totivausocomun * ( $fctprop/100 ); 
					$totcredivausocomun = number_format($totcredivausocomun,0,",",""); 
				} else { 
					$totopivausocomun=0; 
					$totcredivausocomun=0; 
				}
				
				$query_operacion = " INSERT INTO librodiario ";
				$query_operacion.= " ( id, fecha, tipodocumento, coddocumento, codformapago, totalexento, totalneto, totaliva, ";
				$query_operacion.= "   CodIVANoRec, MntIVANoRec, CodImp, TasaImp, MntImp, TotOpIVAUsoComun, TotIVAUsoComun, ";
				$query_operacion.= "   FctProp, TotCredIVAUsoComun, total, ivafueraplazo, local, numdoc, tipo, enviada, rutdoc, rznsoc, fecha_libro ) ";
				$query_operacion.= " VALUES ";
				$query_operacion.= " ( '', '$fecha', '$tipodte', '0', 0, $totalexento, $totalneto, $totaliva, ";
				$query_operacion.= " $codivanorec, $mntivanorec, $codimp, $tasaimp, $mntimp, $totopivausocomun, $totivausocomun, ";
				$query_operacion.= " $fctprop, $totcredivausocomun, $total, $ivafueraplazo, 1, $numdoc, 'C', 0, '$rut', '$rsocial', '$fecha_libro' ) ";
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
						$query_imptoa.= " ( '', $tipodte, $numdoc, 'C', $cod_sii, $porcentaje, $retencion, $valor ) ";
						$rs_imptoa=mysql_query($query_imptoa);		
						
					}
					
					$contador=$contador+1; 
				}
				//===========================================================
				//===========================================================
				
				if ($rs_query) { 
					?><script>
						alert ( "La nueva compra han sido ingresada correctamente..." );
						window.close();
					</script><?		
				}
				
			} else {
				?><script>
					alert ( "No puede ingresar una compra dos veces ..." );
					window.close();
				</script><?		
			}	
	}

	if ($accion=="modificar") {
	
		if ( $fctprop>0 ) { 
			$totopivausocomun=1; 
			$totcredivausocomun = $totivausocomun * ( $fctprop/100 ); 
			$totcredivausocomun = number_format($totcredivausocomun,0,",",""); 
		} else { 
			$totopivausocomun=0; 
			$totcredivausocomun=0; 
		}
	
		$query =" UPDATE librodiario SET ";
		$query.=" fecha='$fecha', tipodocumento='$tipodte', coddocumento='0', codformapago=0, totalexento=$totalexento, fecha_libro='$fecha_libro', ";
		$query.=" totalneto=$totalneto, totaliva=$totaliva, CodIVANoRec=$codivanorec, MntIVANoRec=$mntivanorec, CodImp=$codimp, ";
		$query.=" TasaImp=$tasaimp, MntImp=$mntimp, TotIVAUsoComun=$totivausocomun, ";
		$query.=" FctProp=$fctprop, TotCredIVAUsoComun=$totcredivausocomun, total=$total, ivafueraplazo=$ivafueraplazo, ";
		$query.=" local=1, numdoc=$numdoc, tipo='C', enviada=0, rutdoc='$rut', rznsoc='$rsocial', TotOpIVAUsoComun=$totopivausocomun ";
		$query.=" WHERE id=$registro ";
		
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
			$sel_impuestos.=" cv_imptos='C' ";
			$sel_impuestos.=" ORDER BY codsii_impto ASC";
			$rs_caso=mysql_query($sel_impuestos);									
			if ( 0 < mysql_num_rows($rs_caso) ) {
			
				$query_imptoa = " UPDATE librodiario_imptos SET monto_impto=$valor ";
				$query_imptoa.= " WHERE ";
				$query_imptoa.= " tipodte_imptos=$tipodte AND ";
				$query_imptoa.= " codsii_impto=$cod_sii AND ";
				$query_imptoa.= " numdoc_imptos=$numdoc AND ";
				$query_imptoa.= " cv_imptos='C' ";
				$rs_imptoa=mysql_query($query_imptoa);		
				
			} else {

				if ( $valor>0 ) {
					$query_imptoa = " INSERT INTO librodiario_imptos ";
					$query_imptoa.= " ( id_imptos, tipodte_imptos, numdoc_imptos, cv_imptos, codsii_impto, porc_impto, rete_impto, monto_impto )";
					$query_imptoa.= " VALUES ";
					$query_imptoa.= " ( '', $tipodte, $numdoc, 'C', $cod_sii, $porcentaje, $retencion, $valor ) ";
					$rs_imptoa=mysql_query($query_imptoa);		
				}
				
			}
					
			$contador=$contador+1; 
		}
		//===========================================================
		//===========================================================
		
		$rs_query=mysql_query($query);
		if ($rs_query) { 
			?><script>
				alert ("La compra han sido actualizada correctamente...");
				window.close();
			</script><?		
		}
	}

	if ($accion=="baja") {
		$referencia=$_GET["referencia"];
		$query="UPDATE articulos SET borrado=1 WHERE referencia='$referencia'";
		$rs_query=mysql_query($query);
		if ($rs_query) {
			?><script>
				alert ("El producto han sido eliminado correctamente");
				location.href="../../fm.php?p=2";
			</script><?		
		}
	}

?>

<html>
	<head>		
		<meta charset=utf-8">	
	</head>
	<body>
	</body>
</html>
