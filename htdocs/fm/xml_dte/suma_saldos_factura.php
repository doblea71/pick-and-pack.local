<? 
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
		}elseif($tipodte==61 && $numdoc != 0){ //si tipo dte es nota credito..
			
				$query_tmp =" SELECT tipodte,codvendedor, totaldoc, fecha,codfactura ";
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
				
				$query_tmp =" SELECT monto_doc_coniva ";
				$query_tmp.=" FROM pagos_saldos";
				$query_tmp.=" WHERE num_factura  =$codfactura AND operacion = '1' ";
				$rs_tmp=mysql_query($query_tmp);
				
					if ( 0 < mysql_num_rows($rs_tmp) ) {
					$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");
					}else{
						?><script>
					alert ( "No existe registro de factura asociada a la nota de credito..." );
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
			
			while($rs = mysql_fetch_array($rs_tmp)){
			$total_abonado = $total_abonado + $rs["total_abonado"];
			$debe = $debe + $rs["debe"];
			$total_deuda= $total_deuda + $rs["monto_doc_coniva"];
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
						parent.document.getElementById("totaliva").value="";
						parent.document.getElementById("abono_ingresado").value="";
						parent.document.getElementById("totaldoc").value="<? echo $total_deuda - $fac_pagadas ?>";
						parent.document.getElementById("totalexento").value="<? echo $total_abonado - $fac_pagadas ?>";
						parent.document.getElementById("totalneto").value="<? echo $debe ?>";
						parent.document.getElementById("totaliva").focus();
						parent.document.getElementById("totaliva").select();
					</script><?	
		
		
	}elseif($tipodte != 35 && $numdoc != 0 && $tipodte != 61){ //si no es pago mensual busca por doc ingresado
	
			
			$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva ";
			$query_tmp.=" FROM pagos_saldos";
			$query_tmp.=" WHERE num_factura=$numdoc and rut_cliente='$rutcli' ";
			$query_tmp.=" GROUP BY num_factura";
			$rs_tmp=mysql_query($query_tmp);
					
			if ( 0 < mysql_num_rows($rs_tmp) ) {
				$total_abonado=mysql_result($rs_tmp,0,"total_abonado");
				$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");
				?><script language="javascript">
					parent.document.getElementById("totaliva").value="";
					parent.document.getElementById("abono_ingresado").value="";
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
	
