<?
	header('Content-Type: text/html; charset=UTF-8');
	
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	
	include ("../funciones/val_caracteres.php");	

	$tipodte=$_POST["tipodte"];
	
	if($tipodte == '61'){ //nota de credito
	
	$accion=$_POST["accion"];
	$numdoc=$_POST["numdoc"];
	$totaldoc=$_POST["totaldoc"];
	$monto_doc_coniva=$_POST["monto_doc_coniva"];	
	$rut=$_POST["arut"];
	$rsocial=$_POST["rsocial"];
	$fecha=$_POST["fecha"];
	$fechaingreso = date('Y-m-d H:i:s');
	$observacion=$_POST["observacion"];
	}else{
		
	$accion=$_POST["accion"];
	$registro=$_POST["registro"];
	$id_usuario=$_POST["id_usuario"];
	$rut=$_POST["arut"];
	$fecha=$_POST["fecha"];
	$fecha_libro=$_POST["fecha_libro"];
	$rsocial=$_POST["rsocial"];
	$numdoc=$_POST["numdoc"];
	$total_documento=$_POST["totaldoc"];						
	$total_abonado=$_POST["totalexento"];
	$saldo_pendiente=$_POST["totalneto"];
	$abono_ingresado=$_POST["totaliva"];
	$forma_pago=$_POST["forma_pago"];
	$observacion=$_POST["observacion"];
	
	$fecha = date('Y-m-d H:i:s');
	$fecha_libro = date_create($fecha_libro);
	$fecha_libro = date_format($fecha_libro, 'Y-m-d H:i:s');
	$total_abono = $abono_ingresado;
	$cont_pagadas = 0;
	$cont_abonadas = 0;
	$debe = 0;
		
		
		
		
		
	}
	
	
	
	
	
	
	// VALIDACION ANTES DE GUARDAR ==============================================================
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
		}elseif($tipodte==34 && $numdoc != 0 ){ //si tipo dte es boleta...
			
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
		}
		
		if($tipodte != 35 && $numdoc == 0 ){
				?><script>
					alert ( "No hay registros para la Factura o Boleta ingresada..." );
					window.close();
				</script><?	
					exit();
		}
		
	// FIN VALIDACION ANTES DE GUARDAR ==============================================================
	
	if ( $accion=="alta" ) {
		
		
				
		if($numdoc == 0 && $tipodte == 35){ //$tipodte == pago mensual facturas y boletas
			if($_POST['check']){
				
					if ( $tipodte==33 || $tipodte==35 ) { $operacion=3; }
							if ( $tipodte==33 ) { 
								if ( $saldo_pendiente==0 ) { $estado_pag=2; }
								else { $estado_pag=1; } 	
							}	
							if ( $tipodte==34 ) { $operacion=13; }
							if ( $tipodte==34 ) { 
								if ( $saldo_pendiente==0 ) { $estado_pag=12; }
								else { $estado_pag=11; } 	
							}
							//if ( $tipodte==35 ) { $operacion=111; }
						
							$query = "SELECT MAX(folio_abono) as folio_act from pagos_saldos";
							$rs_query=mysql_query($query);
							$folio_act=mysql_result($rs_query,0,"folio_act");
							$folio_nuevo= $folio_act + 1;
						
								

				foreach ($_POST['check'] as $factura){
					
		
						$query_tmp2 = " SELECT num_factura,(monto_doc_coniva - sum( monto_abono_coniva )) AS debe ";
							$query_tmp2 .= " FROM pagos_saldos ";
							$query_tmp2 .= " WHERE rut_cliente = '$rut' ";
							$query_tmp2 .= " AND operacion <> 111 ";
							$query_tmp2 .= " AND num_factura ='$factura' ";
							$query_tmp2 .= " GROUP BY num_factura ";
							$query_tmp2 .= " ORDER BY fecha_de_ingreso DESC ";
							$rs_tmp2=mysql_query($query_tmp2);		
							
						//==================================================
						// 				VALIDA SALDO PENDIENTE	
						//==================================================
						$inserta_ok=true;
						if ( 0 < mysql_num_rows($rs_tmp2) ) {
							
							while($rs = mysql_fetch_array($rs_tmp2)){
							
								$debe = $debe + $rs["debe"];
								
							}
							//$debe=mysql_result($rs_tmp2,0,"debe");		
								
							if ( $debe<=0 ) {	
								$inserta_ok=false;
							}	
						}else{
							?><script>
								alert ( "no hay resultados" );
								window.close();
							</script><?
						}
					
					
					
						
					
						$query_tmp = " SELECT operacion, sum( monto_abono_coniva ) AS total_abonado, monto_doc_coniva, num_factura, cod_factura,(monto_doc_coniva - sum( monto_abono_coniva )) AS debe, fecha_de_ingreso,cod_vendedor ";
						$query_tmp .= " FROM pagos_saldos ";
						$query_tmp .= " WHERE rut_cliente = '$rut' ";
						$query_tmp .= " AND operacion <> 111 ";
						$query_tmp .= " AND num_factura ='$factura' ";
						$query_tmp .= " GROUP BY num_factura ";
						$query_tmp .= " ORDER BY fecha_de_ingreso ASC ";
						
						$rs_tmp=mysql_query($query_tmp);
						
						
							
							$debe = mysql_result($rs_tmp,0,"debe");
							$cod_factura = mysql_result($rs_tmp,0,"cod_factura");
							$numdoc = mysql_result($rs_tmp,0,"num_factura");
							$total_documento = mysql_result($rs_tmp,0,"monto_doc_coniva");
							$cod_vendedor = mysql_result($rs_tmp,0,"cod_vendedor"); 
							
						if($debe != 0){
							
						
						
										if(($abono_ingresado - $debe) >=0 ){ //paga documento,si queda abono puede pagar la siguiente...
										
															if($rs["operacion"]==11 || $rs["operacion"]==12 || $rs["operacion"]==14){
																$operacion = 13;
																$estado_pag = 12; //boleta pagada
															}else{
																$operacion = 3;
																$estado_pag = 2;  //factura pagada
															}
										
														
														
														
															if ( $inserta_ok==true ) {
																
																//$observacion = 'Ingresa Abono - '.$observacion;			
																$sel_insert_saldos =" INSERT INTO pagos_saldos ( id, fecha_de_ingreso, operacion, estado_pago, cod_factura, num_factura, ";
																$sel_insert_saldos.=" cod_cliente, rut_cliente, nom_cliente, monto_abono_coniva, monto_doc_coniva, saldo_impago, cod_formapago, ";
																$sel_insert_saldos.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones, folio_abono ) ";
																$sel_insert_saldos.=" VALUES ( '', '$fecha_libro', '$operacion', '$estado_pag', '$cod_factura', '$factura', ";
																$sel_insert_saldos.=" 0, '$rut', '$rsocial', '$debe', '$total_documento', '0', '$forma_pago', ";
																$sel_insert_saldos.=" '$fecha', '$id_usuario', '$cod_vendedor', '$observacion', '$folio_nuevo' ) ";
																$rs_query=mysql_query($sel_insert_saldos);		
																			
																if ($rs_query) {

																	$abono_ingresado= $abono_ingresado - $debe;
																	$suma_total_documento = $suma_total_documento + $total_documento;
																	$cont_pagadas++;
																		
																} else {
																	?><script>
																		alert ( " OK No se grabo el abono..." );
																		window.close();
																	</script><?		
																}
															} else {
																?><script>
																	alert ( " OK No se ingresará este abono\n\nEl documento no tiene saldo pendiente..." );
																	window.close();
																</script><?		
															}	
										}elseif(($abono_ingresado - $debe) <0 ){
											
											if($rs["operacion"]==11 || $rs["operacion"]==12 || $rs["operacion"]==14){
																	$operacion = 13;  //ingreso pago boleta
																	$estado_pag = 11; //boleta con abono
																}else{
																	$operacion = 3;   //ingreso pago factura
																	$estado_pag = 1;  //factura con abono
																}
											
											?><script>alert ($abono_ingresado);
											</script><?	
										
												
												if ( $inserta_ok==true ) {
																	$saldo_impago = $debe - $abono_ingresado;
																	//$observacion = 'Ingresa Abono - '.$observacion;			
																	$sel_insert_saldos =" INSERT INTO pagos_saldos ( id, fecha_de_ingreso, operacion, estado_pago, cod_factura, num_factura, ";
																	$sel_insert_saldos.=" cod_cliente, rut_cliente, nom_cliente, monto_abono_coniva, monto_doc_coniva, saldo_impago, cod_formapago, ";
																	$sel_insert_saldos.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones, folio_abono ) ";
																	$sel_insert_saldos.=" VALUES ( '', '$fecha_libro', $operacion, '$estado_pag', '$cod_factura', '$factura', ";
																	$sel_insert_saldos.=" 0, '$rut', '$rsocial', '$abono_ingresado', '$total_documento', '$saldo_impago', '$forma_pago', ";
																	$sel_insert_saldos.=" '$fecha', '$id_usuario', '$cod_vendedor', '$observacion', '$folio_nuevo' ) ";
																	$rs_query=mysql_query($sel_insert_saldos);		
																				
																	if ($rs_query) {

																		$abono_ingresado = 0;
																		$suma_total_documento = $suma_total_documento + $total_documento;
																		$cont_abonadas++;
																			
																	} else {
																		?><script>
																			alert ( " OK2 No se grabo el abono..." );
																			window.close();
																		</script><?		
																	}
																} 
																
																
											
											
											
											
											
										}
										if($abono_ingresado == 0){
											
											
																	$sel_insert_saldos =" INSERT INTO pagos_saldos ( id, fecha_de_ingreso, operacion, estado_pago, cod_factura, num_factura, ";
																	$sel_insert_saldos.=" cod_cliente, rut_cliente, nom_cliente, monto_abono_coniva, monto_doc_coniva, saldo_impago, cod_formapago, ";
																	$sel_insert_saldos.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones, folio_abono ) ";
																	$sel_insert_saldos.=" VALUES ( '', '$fecha', '111', '1', '$cod_factura', '0', ";
																	$sel_insert_saldos.=" '0', '$rut', '$rsocial', '$total_abono', '$suma_total_documento', '$saldo_impago', '$forma_pago', ";
																	$sel_insert_saldos.=" '$fecha', '$id_usuario', '$cod_vendedor', '$observacion', '$folio_nuevo' ) ";
																	$rs_query=mysql_query($sel_insert_saldos);		
																				
																			if ($rs_query) {
																					
																			} else {
																				?><script>
																					alert ( " OK3 No se grabo el abono..." );
																					window.close();
																				</script><?		
																			}
																	
																
																	?><script>alert ( "Abono Finalizado \n" + "Facturas o Boletas Canceladas :"+<?=$cont_pagadas?> +"\n"+ "Facturas o Boletas abonadas :"+<?=$cont_abonadas?> );
																	window.close();</script><?	
																	$inserta_ok = false;		
																}
									
									}
								
								
								
				
			
			
			
					}// FIN foreach $_POST['check'] 
			
			}//--FIN  $_POST['check']
		
		exit();	
		} // FIN $tipodte == pago mensual facturas y boletas
				
				
				
				
				
			
		
		
	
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
		
		//================================================	
		
		//================================================
		//     PAGO NOTA DE CREDITO
		//================================================
		if($numdoc != 0 && $tipodte == 61){ 
		
		$operacion=112;
		$estado_pag=3; //FacAnulada
		
		//==================================================
		// 				ASIGNA FOLIO	
		//==================================================
		$query = "SELECT MAX(folio_abono) as folio_act from pagos_saldos";
		$rs_query=mysql_query($query);
		$folio_act=mysql_result($rs_query,0,"folio_act");
		$folio_nuevo= $folio_act + 1;
		//==================================================	

		$query_tmp =" SELECT codfactura ";
				$query_tmp.=" FROM ncred";
				$query_tmp.=" WHERE numdocimpreso  =$numdoc and tipodte = 61 ";
				$rs_tmp=mysql_query($query_tmp);	
						if ( mysql_num_rows($rs_tmp) == 0 ){
							?><script>
							alert ( "No hay registros para la Nota de Credito ingresada..." );
							window.close();
						</script><?	
							exit();
						}else{
							$codfactura=mysql_result($rs_tmp,0,"codfactura");
						}
		
		$query_pagos_saldo = " INSERT INTO pagos_saldos "; 
		$query_pagos_saldo .= " (id,fecha_de_ingreso,operacion,estado_pago,cod_factura,num_factura,cod_cliente,rut_cliente,nom_cliente,monto_abono_coniva,monto_doc_coniva,saldo_impago,cod_formapago,fecha_de_abono,cod_usuario,cod_vendedor,observaciones,folio_abono,num_ncred) ";
		$query_pagos_saldo .= " VALUES ('' , '$fechaingreso', '$operacion', '$estado_pag', '0', '$codfactura', '0', '$rut', '$rsocial', '0', '$monto_doc_coniva', '0', '0', '$fechaingreso', '0', '0', '$observacion', '$folio_nuevo','$numdoc') ";
		$rs_operacion=mysql_query($query_pagos_saldo);
		if($rs_operacion){	
		?><script>alert ( "Nota de Credito ingresada");
		window.close();</script><?	
		}
		
		exit();
		}
		//============FIN PAGO NOTA CREDITO===============================
		
		if ( $tipodte==33 ) { $operacion=3; }
		if ( $tipodte==33 ) { 
			if ( $saldo_pendiente==0 ) { $estado_pag=2; }
			else { $estado_pag=1; } 	
		}	
		if ( $tipodte==34 ) { $operacion=13; }
		if ( $tipodte==34 ) { 
			if ( $saldo_pendiente==0 ) { $estado_pag=12; }
			else { $estado_pag=11; } 	
		}
		//if ( $tipodte==35 ) { $operacion=111; }
		//==================================================
		// 				ASIGNA FOLIO	
		//==================================================
		$query = "SELECT MAX(folio_abono) as folio_act from pagos_saldos";
		$rs_query=mysql_query($query);
		$folio_act=mysql_result($rs_query,0,"folio_act");
		$folio_nuevo= $folio_act + 1;
		//==================================================
		$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva, cod_factura, cod_vendedor ";
		$query_tmp.=" FROM pagos_saldos";
		$query_tmp.=" WHERE num_factura=$numdoc and rut_cliente='$rut' ";
		$query_tmp.=" GROUP BY num_factura";
		$rs_tmp=mysql_query($query_tmp);		
			
		//==================================================
		// 				VALIDA SALDO PENDIENTE	
		//==================================================
		$inserta_ok=true;
		if ( 0 < mysql_num_rows($rs_tmp) ) {			
			$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");			// Total doc
			$cod_factura=mysql_result($rs_tmp,0,"cod_factura");						
			$total_abonado_base=mysql_result($rs_tmp,0,"total_abonado");
			$cod_vendedor=mysql_result($rs_tmp,0,"cod_vendedor");	
			$saldo_pendiente_base=$monto_doc_coniva-$total_abonado_base; 						// Saldo pendiente		
			if ( $saldo_pendiente_base<=0 ) {
				$inserta_ok=false;
			}	
		}			
		
		if ( $inserta_ok==true ) {
			$fecha = date('Y-m-d H:i:s');
			$fecha_libro = date_create($fecha_libro);
			$fecha_libro = date_format($fecha_libro, 'Y-m-d H:i:s');
			//$observacion = 'Ingresa Abono - '.$observacion;			
			$sel_insert_saldos =" INSERT INTO pagos_saldos ( id, fecha_de_ingreso, operacion, estado_pago, cod_factura, num_factura, ";
			$sel_insert_saldos.=" cod_cliente, rut_cliente, nom_cliente, monto_abono_coniva, monto_doc_coniva, saldo_impago, cod_formapago, ";
			$sel_insert_saldos.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones, folio_abono ) ";
			$sel_insert_saldos.=" VALUES ( '', '$fecha_libro', $operacion, '$estado_pag', '$cod_factura', '$numdoc', ";
			$sel_insert_saldos.=" 0, '$rut', '$rsocial', '$abono_ingresado', '$total_documento', '$saldo_pendiente', '$forma_pago', ";
			$sel_insert_saldos.=" '$fecha', '$id_usuario', '$cod_vendedor', '$observacion', '$folio_nuevo' ) ";
			$rs_query=mysql_query($sel_insert_saldos);		
						
			if ($rs_query) { 
				?><script>
					alert ( "El abono se ingreso correctamente..." );
					window.close();
				</script><?		
			} else {
				?><script>
					alert ( "No se grabo el abono..." );
					window.close();
				</script><?		
			}
		} else {
			?><script>
				alert ( "No se ingresará este abono\n\nEl documento no tiene saldo pendiente..." );
				window.close();
			</script><?		
		}	
				
	}

	if ($accion=="modificar") {
	
		if ( $tipodte==33 ) { $operacion=4; }
		if ( $tipodte==33 ) { 
			if ( $saldo_pendiente==0 ) { $estado_pag=2; }
			else { $estado_pag=1; } 	
		}	
		if ( $tipodte==34 ) { $operacion=14; }
		if ( $tipodte==34 ) { 
			if ( $saldo_pendiente==0 ) { $estado_pag=12; }
			else { $estado_pag=11; } 	
		}	
		//if ( $tipodte==35 ) { $operacion=111; }
	
		$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva, folio_abono ";
		$query_tmp.=" FROM pagos_saldos";
		$query_tmp.=" WHERE num_factura=$numdoc and rut_cliente='$rut' ";
		$query_tmp.=" GROUP BY num_factura";
		$rs_tmp=mysql_query($query_tmp);		
			
		$inserta_ok=true;
		if ( 0 < mysql_num_rows($rs_tmp) ) {			
			$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");			
			$total_abonado_base=mysql_result($rs_tmp,0,"total_abonado");
			$folio_abono=mysql_result($rs_tmp,0,"folio_abono");
			$saldo_pendiente_base=$monto_doc_coniva-$total_abonado_base; 								
			if ( $saldo_pendiente_base<=0 ) {
				$inserta_ok=false;
			}	
			
			
		}			
	
		if ( $inserta_ok==true ) {
			
			//ir abuscar el registro de pagoTotal 111 para actualizar el abono
			
			$query_tmp =" SELECT monto_abono_coniva, monto_doc_coniva, folio_abono ";
			$query_tmp.=" FROM pagos_saldos";
			$query_tmp.=" WHERE operacion='111' and folio_abono='$folio_abono' ";
			$rs_tmp2=mysql_query($query_tmp);
			if ( 0 < mysql_num_rows($rs_tmp2) ) {			
			$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");			
			$folio_abono=mysql_result($rs_tmp,0,"folio_abono");
			$monto_abono_update=$monto_doc_coniva-$saldo_pendiente; 										
			}
			
			$fecha=date('Y-m-d H:i:s');
			$query =" UPDATE pagos_saldos SET ";
			$query.=" operacion=$operacion, fecha_de_abono='$fecha', estado_pago=$estado_pag, monto_abono_coniva=$abono_ingresado, ";
			$query.=" saldo_impago=$saldo_pendiente, cod_usuario=$id_usuario, cod_formapago=$forma_pago, observaciones='$observacion' ";
			$query.=" WHERE id=$registro ";
			
			$rs_query=mysql_query($query);
			if ($rs_query) { 
			
				$query =" UPDATE pagos_saldos SET ";
				$query.=" fecha_de_abono='$fecha', estado_pago=$estado_pag, monto_abono_coniva=$monto_abono_update, ";
				$query.=" saldo_impago=$saldo_pendiente, cod_usuario=$id_usuario, cod_formapago=$forma_pago, observaciones='$observacion' ";
				$query.=" WHERE folio_abono = $folio_abono and operacion= '111'";
				$rs_query2=mysql_query($query);
							if (!$rs_query2) { 
								alert ("hubo un problema en la actualizacion...");
							}
			
				?><script>
					alert ("El abono fué modificado correctamente...");
					window.close();
				</script><?		
			}
		} else {
			?><script>
				alert ( "No se modificara este abono\n\nEl documento no tiene saldo pendiente..." );
				window.close();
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
