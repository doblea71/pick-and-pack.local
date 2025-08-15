<?
	header('Content-Type: text/html; charset=UTF-8');
	
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	
	include ("../funciones/val_caracteres.php");	

	$accion=$_POST["accion"];
	$registro=$_POST["registro"];
	$id_usuario=$_POST["id_usuario"];
	$tipodte=$_POST["tipodte"];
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
	
	if ( $accion=="alta" ) {
	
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
		//================================================	
		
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
	
		$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva, cod_factura ";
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
			$sel_insert_saldos.=" fecha_de_abono, cod_usuario, cod_vendedor, observaciones ) ";
			$sel_insert_saldos.=" VALUES ( '', '$fecha_libro', $operacion, '$estado_pag', '$cod_factura', '$numdoc', ";
			$sel_insert_saldos.=" 0, '$rut', '$rsocial', '$abono_ingresado', '$total_documento', '$saldo_pendiente', '$forma_pago', ";
			$sel_insert_saldos.=" '$fecha', '$id_usuario', 0, '$observacion' ) ";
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
	
		$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva ";
		$query_tmp.=" FROM pagos_saldos";
		$query_tmp.=" WHERE num_factura=$numdoc and rut_cliente='$rut' ";
		$query_tmp.=" GROUP BY num_factura";
		$rs_tmp=mysql_query($query_tmp);		
			
		$inserta_ok=true;
		if ( 0 < mysql_num_rows($rs_tmp) ) {			
			$monto_doc_coniva=mysql_result($rs_tmp,0,"monto_doc_coniva");			
			$total_abonado_base=mysql_result($rs_tmp,0,"total_abonado");
			$saldo_pendiente_base=$monto_doc_coniva-$total_abonado_base; 								
			if ( $saldo_pendiente_base<=0 ) {
				$inserta_ok=false;
			}	
		}			
	
		if ( $inserta_ok==true ) {
	
			$fecha=date('Y-m-d H:i:s');
			$query =" UPDATE pagos_saldos SET ";
			$query.=" operacion=$operacion, fecha_de_abono='$fecha', estado_pago=$estado_pag, monto_abono_coniva=$abono_ingresado, ";
			$query.=" saldo_impago=$saldo_pendiente, cod_usuario=$id_usuario, cod_formapago=$forma_pago, observaciones='$observacion' ";
			$query.=" WHERE id=$registro ";
			
			$rs_query=mysql_query($query);
			if ($rs_query) { 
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
