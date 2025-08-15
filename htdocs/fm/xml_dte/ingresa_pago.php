<?php 
	header('Content-type: text/html; charset=utf-8');
    include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];	
	
	if ( $registro>0 ) {

		$accion="modificar";
		
		$query="SELECT * FROM pagos_saldos WHERE id=$registro ";
		$rs_query=mysql_query($query);

		$numdoc=mysql_result($rs_query,0,"num_factura");
		$rut=mysql_result($rs_query,0,"rut_cliente");	
		$operacion=mysql_result($rs_query,0,"operacion");
		$fecha=mysql_result($rs_query,0,"fecha_de_ingreso");
		$fecha_libro=mysql_result($rs_query,0,"fecha_de_abono");
		$rsocial=mysql_result($rs_query,0,"nom_cliente");
		$saldo_impago=mysql_result($rs_query,0,"saldo_impago");
		$totaldoc=mysql_result($rs_query,0,"monto_doc_coniva");            // Total documento
		$totaabono=mysql_result($rs_query,0,"monto_abono_coniva");          // Abono ingresado
		$operacion=mysql_result($rs_query,0,"operacion");
		$estado_pago=mysql_result($rs_query,0,"estado_pago");				
		$cod_factura=mysql_result($rs_query,0,"cod_factura");
		$cod_cliente=mysql_result($rs_query,0,"cod_cliente");
		$cod_formapago=mysql_result($rs_query,0,"cod_formapago");
		$cod_usuario=mysql_result($rs_query,0,"cod_usuario");
		$cod_vendedor=mysql_result($rs_query,0,"cod_vendedor");
		$observaciones=mysql_result($rs_query,0,"observaciones");
		
		if ( $operacion==3 or $operacion==4 or $operacion==13 or $operacion==14) {
		
			$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva ";
			$query_tmp.=" FROM pagos_saldos";
			$query_tmp.=" WHERE num_factura=$numdoc and rut_cliente='$rut' ";
			$query_tmp.=" GROUP BY num_factura";
			$rs_tmp=mysql_query($query_tmp);		
			
			$totalexento=mysql_result($rs_tmp,0,"total_abonado");			// Total abonado
			$totalneto=$totaldoc-$totalexento; 								// Saldo pendiente

			if ( $operacion==3 or $operacion==4 ) { $tipodte=33; }
			if ( $operacion==13 or $operacion==14 ) { $tipodte=34; }
			if ( $operacion==111 ) { $tipodte=35; }
			
		} else {
			?><script>
				alert ("Solo se puede modificar un abono de factura o boleta ...");
				window.close();
			</script><?		
		}

	} else {
	
		$accion="alta";
		$tipodte=33;		
		$rut='';		
		$fecha=date("Y-m-d");
		$fecha_libro=date("Y-m-d");
		$rsocial='';		
		$numdoc=0;		
		$totalexento=0;
		$totalneto=0;
		$totaliva=0;
		$cod_formapago=0;
			
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">		
		<meta charset=utf-8">				
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
		<script language="javascript">
			
			var totaldebe = 0;
			var totalabonado = 0;
			var sumatotaldoc = 0;
			
		function factCheckbox(idcheck,debe,abonado,totaldoc){
				 //document.formulario.checkBox.checked == true
				 
				if(document.getElementById(idcheck).checked == true){
					
						totaldebe = totaldebe + debe;
						totalabonado = totalabonado + abonado;
						sumatotaldoc = sumatotaldoc + totaldoc;
						
						parent.document.getElementById("totaliva").value="";
						parent.document.getElementById("abono_ingresado").value="";
						parent.document.getElementById("totaldoc").value=sumatotaldoc;
						parent.document.getElementById("totalexento").value=totalabonado;
						parent.document.getElementById("totalneto").value=totaldebe;
				}else{
						totaldebe = totaldebe - debe;
						totalabonado = totalabonado - abonado;
						sumatotaldoc = sumatotaldoc - totaldoc;
						
						parent.document.getElementById("totaliva").value="";
						parent.document.getElementById("abono_ingresado").value="";
						parent.document.getElementById("totaldoc").value=sumatotaldoc;
						parent.document.getElementById("totalexento").value=totalabonado;
						parent.document.getElementById("totalneto").value=totaldebe;
				}
			}
		
		
		function getTecla(e){  //valida la tecla ingresada
		   var e=window.event || e;
		   var letra = e.keyCode;
		   return letra;
		}
		
		function soloNumeros(e){ //Valida solo ingreso de numeros

		var key = window.Event ? e.which : e.keyCode
		return ((key >= 48 && key <= 57) || (key==8) || (key==13));

		}
			
		function validayguarda() {
			valida=true;
			if ( document.getElementById("numdoc").value == 0 && document.getElementById("tipodte").value != 35 ) {
				
						
						alert( "Favor corregir el tipo de documento o numero de documento..." );
						document.getElementById("tipodte").focus();
						valida=false;
						return 0;
				
				
				}
			
			if ( document.getElementById("numdoc").value < 0 ) { valida=false; };
			if ( document.getElementById("totaldoc").value <= 0 ) { valida=false; };
			if ( document.getElementById("arut").value == '' ) { valida=false; };
			if ( document.getElementById("rsocial").value == '' ) { valida=false; };
			if ( document.getElementById("totaliva").value == '' || document.getElementById("totaliva").value <= 0 ) { valida=false; };
			if ( valida==true ) {
				document.getElementById("formulario").submit();
			} else {
				alert( "Favor ingrese toda la información..." );
			}
		}
		
		function valida_elrut() {
			rr=document.getElementById("arut").value;			
			var resultado=Rutdv(rr);
			rut_cli=document.getElementById("arut").value;			
			miPopup = window.open("busca_cliente.php?rut_cli="+rut_cli,"frame_datos","width=700,height=80,scrollbars=yes");
		}		
		
		function valida_abono() {
			ingreso_abono=document.getElementById("totaliva").value;				// Abono a ingresar	
			abono_ingresado=document.getElementById("abono_ingresado").value;		// Guardo copia de abono a ingresar	
			sado_pendiente=document.getElementById("totalneto").value;				// Saldo pendiente		
			total_abonado=document.getElementById("totalexento").value;				// Total abonado		
			total_documento=document.getElementById("totaldoc").value;				// Total documento	

			
			total_documento=total_documento*1;
			total_abonado=total_abonado*1;
			sado_pendiente=sado_pendiente*1;
			ingreso_abono=ingreso_abono*1;
			abono_ingresado=abono_ingresado*1;
				
			
			tot_abonado=total_abonado+ingreso_abono-abono_ingresado;		
			tot_abonado=tot_abonado*1;
			saldo_pendiente=total_documento-tot_abonado;		
			saldo_pendiente=saldo_pendiente*1;

			if ( 0 > saldo_pendiente ) {
				alert("Ingrese abono que no supere el valor del documento...");
				document.getElementById("totaliva").value=abono_ingresado;	
				document.getElementById("totaliva").focus();
				document.getElementById("totaliva").select();
			} else {
				document.getElementById("abono_ingresado").value=ingreso_abono;		// Guardo copia de abono a ingresar	
				document.getElementById("totalexento").value=tot_abonado;		
				document.getElementById("totalneto").value=saldo_pendiente;		
			}
		}		
		
		function suma_saldo(evento) {
			
			var validaenter = getTecla(evento);
			
			if(validaenter == 13){
				
				//reinicializa los totales de los checkbox de facturas
				totaldebe = 0;
				totalabonado = 0;
				sumatotaldoc = 0;
				
				parent.document.getElementById("totaldoc").value="";
				parent.document.getElementById("totalexento").value="";
				parent.document.getElementById("totalneto").value="";
				parent.document.getElementById("totaliva").value="";
				parent.document.getElementById("abono_ingresado").value="";
				numdoc=document.getElementById("numdoc").value;	
				tipodte=document.getElementById("tipodte").value;	
				arut=document.getElementById("arut").value;			
				miPopup = window.open("suma_saldos_pago_factura.php?numdoc="+numdoc+"&arut="+arut+"&tipodte="+tipodte,"frame_datos","width=700,height=80,scrollbars=yes");
			}
		}		
				
		function inicio(accion) {
			if ( accion=="alta" ) {
				document.getElementById("arut").focus();
				document.getElementById("arut").select();
			}	
			if ( accion=="modificar" ) {
				document.getElementById("totaliva").focus();
				document.getElementById("totaliva").select();
			}	
		}			
		
		</script>
	</head>
	<body onload=inicio("<? echo $accion; ?>") >
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="alta") { ?>	<div id="tituloForm" class="header">INGRESE ABONOS</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFIQUE ABONOS</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guarda_abono.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td>&nbsp;</td>
								  <td colspan="2">&nbsp;</td>
								  <td colspan="3" valign="middle">&nbsp;</td>
								  <td align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
								  <td width="90">&nbsp;</td>
									<td colspan="2">Tipo Documento</td>
									<td colspan="3">
										<select id="tipodte" name="tipodte" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=33 <? if ( $tipodte==33 ) { echo "selected"; } ?> >Pago de factura</option>
											<option value=34 <? if ( $tipodte==34 ) { echo "selected"; } ?> >Pago de boleta</option>
											<option value=35 <? if ( $tipodte==35 ) { echo "selected"; } ?> >Pago de Varias Facturas y Boletas</option>
										</select>
									</td>
									<td width="81" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">RUT CLIENTE</td>
									<td colspan="3">
										<input name="arut" id="arut" onChange="valida_elrut();" value="<?php echo $rut?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td colspan="2">Fecha documento</td>
									<td colspan="3" valign="middle"><input NAME="fecha" type="text" value='<?php echo $fecha;?>' class="cajaPequena" id="fecha" size="10" maxlength="10" readonly> <img src="../img/calendario.png" name="Image2" width="16" height="16" border="0" align="absmiddle" id="Image2" >
									<script type="text/javascript">
										Calendar.setup(
											{
											inputField : "fecha",
											ifFormat   : "%Y-%m-%d",
											button     : "Image2"
											}
										);
									</script></td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td colspan="2">Fecha de Abono</td>
									<td colspan="3" valign="middle"><input NAME="fecha_libro" type="text" value='<?php echo $fecha_libro;?>' class="cajaPequena" id="fecha_libro" size="10" maxlength="10" readonly> <img src="../img/calendario.png" name="Image3" width="16" height="16" border="0" align="absmiddle" id="Image3" >
									<script type="text/javascript">
										Calendar.setup(
											{
											inputField : "fecha_libro",
											ifFormat   : "%Y-%m-%d",
											button     : "Image3"
											}
										);
									</script></td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">RAZON SOCIAL</td>
									<td colspan="3">
										<input name="rsocial" id="rsocial" value="<?php echo $rsocial?>" maxlength="100" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90">&nbsp;</td>
									<td colspan="2">Forma de Pago</td>
									<td colspan="3">
										<select id="forma_pago" name="forma_pago" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=1 <?php if( $cod_formapago == 1 )  echo "selected"; ?> >(1) Efectivo</option>
											<option value=5 <?php if( $cod_formapago == 5 )  echo "selected"; ?> >(5) Tarjeta Debito</option>
											<option value=3 <?php if( $cod_formapago == 3 )  echo "selected"; ?> >(3) Tarjeta de Credito</option>
											<option value=2 <?php if( $cod_formapago == 2 )  echo "selected"; ?> >(2) Cheque</option>
											<option value=4 <?php if( $cod_formapago == 4 )  echo "selected"; ?> >(4) Tarjeta G.Tiendas</option>
										</select>
									</td>
									<td width="81" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Número de documento</td>
									<td colspan="3">
										<input onkeyup="suma_saldo(event)" name="numdoc" id="numdoc" value="<?php echo $numdoc?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" onKeyPress="return soloNumeros(event)" placeholder="Enter para buscar. Ingrese 'Cero' para varias Fact." >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								
								
								
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Total Documento</td>
									<td colspan="3">
										<input readonly name="totaldoc" id="totaldoc" value="<?php echo $totaldoc?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Total Abonado</td>
									<td colspan="3">
										<input readonly name="totalexento" id="totalexento" value="<?php echo $totalexento?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="31" colspan="2" valign="middle">Saldo pendiente</td>
									<td colspan="3">
										<input readonly  name="totalneto" id="totalneto" value="<?php echo $totalneto?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="30" colspan="2" valign="middle">Ingrese Abono</td>
									<td colspan="3">
										<input onChange="valida_abono();" name="totaliva" id="totaliva" value="<?php echo $totaabono?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" onKeyPress="return soloNumeros(event)" placeholder="Ingrese y Presione Enter" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="30" colspan="2" valign="middle">Observación</td>
									<td colspan="3">
										<textarea id="observacion" name="observacion" rows="4" cols="29" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $observaciones; ?></textarea> 
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
							</table>
							
							<div id="detFacturas" align="center">
							
							</div>
							
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
							
								<? $sel_saldos =" SELECT fecha_de_ingreso, fecha_de_abono, monto_doc_coniva, monto_abono_coniva, saldo_impago ";
								$sel_saldos.=" FROM pagos_saldos ";
								$sel_saldos.=" WHERE num_factura=$numdoc AND rut_cliente = '$rut' ";
								$sel_saldos.=" ORDER BY fecha_de_abono DESC ";
								$rs_query=mysql_query($sel_saldos);									
								
								$contador=0;
								while ( $contador < mysql_num_rows($rs_query) ) {
								
									$fecha=mysql_result($rs_query,$contador,"fecha_de_ingreso");
									$fecha_libro=mysql_result($rs_query,$contador,"fecha_de_abono");
									$saldo_impago=mysql_result($rs_query,$contador,"saldo_impago");
									$totaldoc=mysql_result($rs_query,$contador,"monto_doc_coniva");            // Total documento
									$totaliva=mysql_result($rs_query,$contador,"monto_abono_coniva");          // Abono ingresado
							
									if ( $contador==0 ) { ?>
										<tr>
										  <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
										</tr>								
										<tr>
										  <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
										</tr>								
										<tr>
										  <td>&nbsp;</td>
										  <td>&nbsp;</td>
										  <td>FECHA DOCUMENTO</td>
										  <td>FECHA ABONO</td>
										  <td>TOTAL DOCUMENTO</td>
										  <td>MONTO ABONO</td>
										  <td>SALDO PENDIENTE</td>
										</tr>
									<? } ?>	
									<tr>
									  <td>&nbsp;</td>
									  <td>&nbsp;</td>
									  <td><? echo $fecha; ?></td>
									  <td><? echo $fecha_libro; ?></td>
									  <td><? echo $totaldoc; ?></td>
									  <td><? echo $totaliva; ?></td>
									  <td><? echo $saldo_impago; ?></td>
									</tr>
									
								<? $contador=$contador+1; 
								} ?>	

							</table>
							
							
							
						</div>
						<div id="botonBusqueda">
							<img src="../img/botonsave.jpg" width="85" height="22" onClick="validayguarda();" border="1" >
							<img src="../img/botonvolver.jpg" width="85" height="22" onClick="window.close();" border="1" >
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="registro" name="registro" value="<?php echo $registro ?>" type="hidden">
							<input id="abono_ingresado" name="abono_ingresado" value="<?php echo $totaabono ?>" type="hidden">
							<input id="id_usuario" name="id_usuario" value="<?php echo $id_usuario ?>" type="hidden">
						</div>
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>					  
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
