<?

//================================================
		//     REGISTRA EN TABLA DE FACTURAS IMPAGAS
		//================================================
		// Operacion=1 	 ; Inser de factura nueva
		// Operacion=2 	 ; Update de factura
		// Operacion=3	 ; Ingreso de un pago factura	
		// Operacion=4	 ; Update de un pago factura	
		// Estado_pago=0 ; Factura impaga
		// Estado_pago=1 ; Factura con algun abono
		// Estado_pago=2 ; Factura pagada
		// Operacion=11	 ; Inser de boleta nueva
		// Operacion=12	 ; Update de boleta
		// Operacion=13	 ; Ingreso de un pago boleta	
		// Operacion=14	 ; Update de un pago boleta	
		// Estado_pago=10 ; Boleta impaga
		// Estado_pago=11 ; Boleta con algun abono
		// Estado_pago=12 ; Boleta pagada
		// Operacion=111	 ; Insert Pago Varias Facturas
		// Operacion=112	 ; Insert nota credito
		//================================================	
 
	header('Content-type: text/html; charset=utf-8');
	
	include ("../conectar.php"); 

	$numdoc=$_GET["numdoc"];
	$rutcli=$_GET["arut"];
	$tipodte=$_GET["tipodte"];
	
	
	
	
	
	
	if ( $tipodte==33 && $numdoc != 0 ) { //si tipo dte es factura, el doc no puede ser una boleta

				$query_tmp =" SELECT tipodte ";
				$query_tmp.=" FROM facturas";
				$query_tmp.=" WHERE numfacturaimpresa =$numdoc and tipodte = 33 ";
				$rs_tmp=mysql_query($query_tmp);	
				if ( mysql_num_rows($rs_tmp) == 0 ){
					?><script>
					alert ( "No hay registros para la Factura ingresada..." );
					window.close();
				</script><?	
					exit();
				}
		}elseif($tipodte==34 && $numdoc != 0){ //si tipo dte es boleta...
			
				$query_tmp =" SELECT tipodte ";
				$query_tmp.=" FROM facturas";
				$query_tmp.=" WHERE boleta =$numdoc and tipodte = 35 ";
				$rs_tmp=mysql_query($query_tmp);	
				if ( mysql_num_rows($rs_tmp) == 0 ){
					?><script>
					alert ( "No hay registros para la Boleta ingresada..." );
					window.close();
				</script><?	
					exit();
				}
		}elseif(($tipodte==61 || $tipodte==611) && $numdoc != 0){ //si tipo dte es nota credito anula o corrige montos..
		
				$query_tmp =" SELECT num_factura ";
				$query_tmp.=" FROM pagos_saldos";
				$query_tmp.=" WHERE operacion  = 112 AND num_ncred = $numdoc ";
				$rs_tmp=mysql_query($query_tmp);	
				if ( mysql_num_rows($rs_tmp) > 0 ){
					?><script>
					alert ( "Esta Nota de Credito ya está ingresada..." );
					window.close();
				</script><?	
					exit();
				}
				
				$query_tmp =" SELECT codcliente, tipodte,codvendedor, totaldoc, fecha,codfactura ";
				$query_tmp.=" FROM ncred";
				$query_tmp.=" WHERE numdocimpreso  =$numdoc and tipodte = 61 ";
				$rs_tmp=mysql_query($query_tmp);	
				if ( mysql_num_rows($rs_tmp) == 0 ){
					?><script>
					alert ( "No hay registros para la Nota de Credito ingresada..." );
					window.close();
				</script><?	
					exit();
				}elseif ( 0 < mysql_num_rows($rs_tmp) ) {
				$tipodte=mysql_result($rs_tmp,0,"tipodte");
				$codvendedor=mysql_result($rs_tmp,0,"codvendedor");
				$totaldoc=mysql_result($rs_tmp,0,"totaldoc");
				$fecha=mysql_result($rs_tmp,0,"fecha");
				$codfactura=mysql_result($rs_tmp,0,"codfactura");
				$codcliente=mysql_result($rs_tmp,0,"codcliente");
				
				
				//BUSCAR EN FACTURAS SI EL RUT INGRESADO A LA NC ES QUE CORRESPONDE A LA FACTURA
				$query_tmp =" SELECT nif ";
				$query_tmp.=" FROM clientes";
				$query_tmp.=" WHERE codcliente  = $codcliente ";
				$rs_tmp=mysql_query($query_tmp); 
				
					if ( 0 < mysql_num_rows($rs_tmp) ) {
					$rutcliente=mysql_result($rs_tmp,0,"nif");
					}
					if($rutcliente != $rutcli){
						
						?><script>
						alert ( "RUT Ingresado No Pertenece al Documento" );
						window.close();
						</script><?	
						exit();
					}
				
				
				$query_tmp =" SELECT monto_doc_coniva ";
				$query_tmp.=" FROM pagos_saldos";
				$query_tmp.=" WHERE num_factura  =$codfactura AND operacion = '1' OR operacion = '2' ";
				$rs_tmp=mysql_query($query_tmp); //Se Busca Si existe registro  de la factura asociada a la nota cred. que se esta ingresando, en el modulo Pagos_Cobranza
				
					if ( 0 < mysql_num_rows($rs_tmp) ) {
					$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");
					}else{
						?><script>
					alert ( "No existe registro de factura <?=$codfactura?> asociada a la nota de credito..." );
					window.close();
				</script><?	
					exit();
					}
				?><script language="javascript">
					parent.document.getElementById("fecha").value="<? echo $fecha ?>";
					parent.document.getElementById("monto_doc_coniva").value="<? echo $monto_doc_coniva ?>";
					parent.document.getElementById("codfactura").value="<? echo $codfactura ?>";
					parent.document.getElementById("totaldoc").value="<? echo $totaldoc?>";
					parent.document.getElementById("totalneto").value="<? ?>";
					
				</script><?	
			} 
		}
	 
	
	if($tipodte ==35 && $numdoc == 0 ){ //ingresa a buscar deuda total del cliente
			
			
			
			$query_tmp = " SELECT sum( monto_abono_coniva ) AS total_abonado, monto_doc_coniva, num_factura,(monto_doc_coniva - sum( monto_abono_coniva )) AS debe, fecha_de_ingreso ";
			$query_tmp .= " FROM pagos_saldos ";
			$query_tmp .= " WHERE rut_cliente = '$rutcli' ";
			$query_tmp .= " AND operacion <> 111 ";
			$query_tmp .= " GROUP BY num_factura ";
			$query_tmp .= " ORDER BY fecha_de_ingreso DESC ";
			
			$rs_tmp=mysql_query($query_tmp);
			if ( 0 >= mysql_num_rows($rs_tmp) ) {
				?><script language="javascript">
			alert("No hay registros");
			</script><?	
			}
			
			
			?><script language="javascript">
			parent.document.getElementById("detFacturas").innerHTML = "";
			var f = "<center><b>Detalle de Facturas</b><i>(seleccione)</i></center> <br>";</script><?
			
			
			$contador = 0;
			while($rs = mysql_fetch_array($rs_tmp)){
			$num_factura = $rs["num_factura"];	
			$total_abonado = $total_abonado + $rs["total_abonado"];
			$debe = $debe + $rs["debe"];
			$total_deuda= $total_deuda + $rs["monto_doc_coniva"];
			
			
			
			
			if($rs["debe"] != 0){
				
									//QUITAR LOS Q TENGAN NOTA DE Credito
									$query_ncred =" SELECT num_ncred ";
									$query_ncred.=" FROM pagos_saldos";
									$query_ncred.=" WHERE num_factura=$num_factura AND rut_cliente='$rutcli' ";
									$query_ncred.= " AND operacion = 112 AND estado_pago = 3 ";
									$rs_ncred=mysql_query($query_ncred);
				
				
									if ( 0 >= mysql_num_rows($rs_ncred) ) {
									
											?><script language="javascript">
													f += "<div style='float:left'><input id='<?= $num_factura ?>' name='check[]' type='checkbox' value='<?= $num_factura ?>' onclick='factCheckbox(<?=$num_factura?>,<?=$rs["debe"]?>,<?=$rs["total_abonado"]?>,<?=$rs["monto_doc_coniva"]?>);'><?= $num_factura ?></div>";		
												</script><?	
												$contador++;
									}
				
							
							}
			}
			if($contador == 0){
						?><script language="javascript">
								f += "No hay Documentos Pendientes...";		
							</script><?	
			}
		
			//SUMAR FACTURA PAGADAS====================================		
			$query_tmp = " SELECT sum( monto_doc_coniva ) AS fac_pagadas ";
            $query_tmp .=" FROM pagos_saldos ";
            $query_tmp .=" WHERE rut_cliente = '$rutcli' ";
            $query_tmp .=" AND estado_pago =2 OR estado_pago = 12 ";
			
			$rs_tmp=mysql_query($query_tmp);
			
			while($rs = mysql_fetch_array($rs_tmp)){
					$fac_pagadas = $rs["fac_pagadas"];
					} 
					
			?><script language="javascript">
						parent.document.getElementById("detFacturas").innerHTML = f;
						//parent.document.getElementById("totaldoc").value="<? echo $total_deuda - $fac_pagadas ?>";
						//parent.document.getElementById("totalexento").value="<? echo $total_abonado - $fac_pagadas ?>";
						//parent.document.getElementById("totalneto").value="<? echo $debe ?>";
						parent.document.getElementById("totaliva").focus();
						parent.document.getElementById("totaliva").select();
			</script><?	
		
		
	}elseif($tipodte != 35 && $numdoc != 0 && $tipodte != 61){ //si no es pago mensual busca por doc ingresado
	
			?><script language="javascript">var f = "";
			parent.document.getElementById("detFacturas").innerHTML = f;
			</script><?
		
		
		
			$query_tmp =" SELECT num_ncred ";
			$query_tmp.=" FROM pagos_saldos";
			$query_tmp.=" WHERE num_factura=$numdoc AND rut_cliente='$rutcli' ";
			$query_tmp.= " AND operacion = 112 AND estado_pago = 3 ";
			$rs_tmp=mysql_query($query_tmp);
			
			if ( 0 < mysql_num_rows($rs_tmp) ) {
				$ncred=mysql_result($rs_tmp,0,"num_ncred");
				?><script language="javascript">
					alert("Este Documento está Anulado por la nota de credito <?=$ncred?>");
					
				</script><?	
			}
		
			$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva ";
			$query_tmp.=" FROM pagos_saldos";
			$query_tmp.=" WHERE num_factura=$numdoc AND rut_cliente='$rutcli' ";
			$query_tmp.=" GROUP BY num_factura";
			$rs_tmp=mysql_query($query_tmp);
					
			if ( 0 < mysql_num_rows($rs_tmp) ) {
				$total_abonado=mysql_result($rs_tmp,0,"total_abonado");
				$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");
				?><script language="javascript">
					parent.document.getElementById("totalexento").value="<? echo $total_abonado?>";
					parent.document.getElementById("totaldoc").value="<? echo $monto_doc_coniva?>";
					parent.document.getElementById("totalneto").value="<? echo $monto_doc_coniva-$total_abonado?>";
					parent.document.getElementById("totaliva").focus();
					parent.document.getElementById("totaliva").select();
				</script><?	
			} else {
				$total_abonado=0;
				$monto_doc_coniva=0;
				?><script language="javascript">
					alert("No existen saldos pendientes para el documento y RUT ingresados...");
					parent.document.getElementById("totalexento").value="<? echo $total_abonado?>";
					parent.document.getElementById("totaldoc").value="<? echo $monto_doc_coniva?>";
					parent.document.getElementById("totalneto").value="<? echo $monto_doc_coniva-$total_abonado?>";
					parent.document.getElementById("numdoc").focus();
					parent.document.getElementById("numdoc").select();
				</script><?	
			} 
		}
?>
	
