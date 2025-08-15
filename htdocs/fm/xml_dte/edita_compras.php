<?php 
	header('Content-type: text/html; charset=utf-8');
    include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$desde_compras=$_GET["desde_compras"];
	
	if ( $registro>0 ) {
		
		$accion="modificar";

		$query="SELECT * FROM librodiario WHERE id=$registro ";
		$rs_query=mysql_query($query);
		
		$fecha=mysql_result($rs_query,0,"fecha");
		$fecha_libro=mysql_result($rs_query,0,"fecha_libro");
		$totalexento=mysql_result($rs_query,0,"totalexento");				
		$totalneto=mysql_result($rs_query,0,"totalneto");
		$tipodte=mysql_result($rs_query,0,"tipodocumento");
		$coddocumento=trim(mysql_result($rs_query,0,"coddocumento"));
		$codformapago=mysql_result($rs_query,0,"codformapago");
		$totaliva=mysql_result($rs_query,0,"totaliva");	
		$codivanorec=mysql_result($rs_query,0,"CodIVANoRec");
		$mntivanorec=mysql_result($rs_query,0,"MntIVANoRec");
		$codimp=mysql_result($rs_query,0,"CodImp");
		$tasaimp=mysql_result($rs_query,0,"TasaImp");
		$mntimp=mysql_result($rs_query,0,"MntImp");
		$TotOpIVAUsoComun=mysql_result($rs_query,0,"TotOpIVAUsoComun");
		$totivausocomun=mysql_result($rs_query,0,"TotIVAUsoComun");
		$fctprop=mysql_result($rs_query,0,"FctProp");
		$totcredivausocomun=mysql_result($rs_query,0,"TotCredIVAUsoComun");
		$total=mysql_result($rs_query,0,"total");
		$ivafueraplazo=mysql_result($rs_query,0,"ivafueraplazo");
		$local=mysql_result($rs_query,0,"local");
		$numdoc=mysql_result($rs_query,0,"numdoc");
		$tipo=mysql_result($rs_query,0,"tipo");
		$enviada=mysql_result($rs_query,0,"enviada");
		$rut=mysql_result($rs_query,0,"rutdoc");
		$rsocial=mysql_result($rs_query,0,"rznsoc");
		
		if ( $tipo<>'C' ) {
			?><script>
				alert ("Solo se puede editar una Compra...");
				window.close();
			</script><?		
		}
	
	} else {
	
		$accion="alta";
		
		$fecha=date("Y-m-d");
		$fecha_libro=date("Y-m-d");
		$totalexento=0;
		$totalneto=0;
		$totaliva=0;
		$total=0;						
		$codivanorec=0;
		$mntivanorec=0;	
		$codimp=0;
		$tasaimp=0;
		$mntimp=0;
		$totivausocomun=0;
		$fctprop=0;
		$totcredivausocomun=0;
		$ivafueraplazo=0;		
		$tipodte=33;		
		$numdoc=0;		
		$rsocial='';		
		$rut='';		
			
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
			
		function validayguarda() {
			valida=true;
			if ( document.getElementById("numdoc").value <= 0 ) { valida=false; };
			var totalneto=document.getElementById("totalneto").value;
			var tipodte=document.getElementById("tipodte").value;
			if ( totalneto <= 0 && tipodte != 34 && tipodte != 31 ) { valida=false; };
			if ( document.getElementById("total").value <= 0 ) { valida=false; };

			if ( valida==true ) {
				document.getElementById("formulario").submit();
			} else {
				alert( "Favor ingrese toda la información..." );
			}
		}
		
		function val_rut() {
			rr=document.getElementById("arut").value;			
			var resultado=Rutdv(rr);
			rut_cli=document.getElementById("arut").value;			
			miPopup = window.open("nombre_proveedor.php?rut_cli="+rut_cli,"frame_datos","width=700,height=80,scrollbars=yes");
		}		
		
		function pone_rut() {
			tipodte=document.getElementById("tipodte").value;	
			if ( tipodte==914 ) {
				document.getElementById("arut").value='55.555.555-5';
				document.getElementById("tasaimp").value='19';
				document.getElementById("rsocial").focus();
			} else {
				document.getElementById("arut").value='';
				document.getElementById("tasaimp").value=0;
			}	
		}		
		
		function calcula_total() {

			valoriva=19;
			total=document.getElementById("total").value;
			totaliva=document.getElementById("totaliva").value;
			totalneto=document.getElementById("totalneto").value;
			totalexento=document.getElementById("totalexento").value;

			totaliva = ( totalneto * ( valoriva/100 ) );

			if ( document.getElementById("ivausoc").checked ) { 
				document.getElementById("totaliva").value = 0;
				document.getElementById("mntivanorec").value = 0;
				document.getElementById("totivausocomun").value = Math.round( totaliva );
				document.getElementById("mntimp").value = 0;
				document.getElementById("tasaimp").value = 0;
			} else {
				if ( document.getElementById("codivanorec").value > 0 ) { 
					document.getElementById("totaliva").value = 0;
					document.getElementById("mntivanorec").value = Math.round( totaliva );
					document.getElementById("totivausocomun").value = 0;
					document.getElementById("mntimp").value = 0;
					document.getElementById("tasaimp").value = 0;
				} else {	
					if ( document.getElementById("codimp").value==15  ) { 
						//document.getElementById("totaliva").value = 0;
						document.getElementById("mntivanorec").value = 0;
						document.getElementById("totivausocomun").value = 0;
						document.getElementById("mntimp").value = Math.round( totaliva );
					} else {
						document.getElementById("totaliva").value = Math.round( totaliva );
						document.getElementById("mntivanorec").value = 0;
						document.getElementById("totivausocomun").value = 0;
						document.getElementById("mntimp").value = 0;
						document.getElementById("tasaimp").value = 0;
					}
				}
			}
			
			netoconiva = ( 1 * totaliva ) + ( 1 * totalneto );
			netoconiva = Math.round( netoconiva );
			
			mntimp = document.getElementById("mntimp").value;
			
			document.getElementById("total").value = ( 1 * netoconiva ) + ( 1 * totalexento) - ( 1 * mntimp );
		}		
		
		function iva_uso_comun() {
			if ( document.getElementById("ivausoc").checked ) { 
				document.getElementById("fctprop").value = 60;
				document.getElementById("codivanorec").value=0;
				document.getElementById("codimp").value=0;				
			} else {
				document.getElementById("fctprop").value = 0;
			}
			calcula_total();
		}			
		
		function cod_iva_nrec() {
			if ( document.getElementById("ivausoc").checked ) { 
				document.getElementById("ivausoc").checked=false; 
				document.getElementById("fctprop").value = 0;
			} 
			document.getElementById("codimp").value=0;			
			calcula_total();
		}			
		
		function cod_retencion() {
			if ( document.getElementById("codimp").value > 0  ) { 
		
				if ( document.getElementById("codimp").value==15  ) { 
					if ( document.getElementById("ivausoc").checked ) { 
						document.getElementById("fctprop").value = 0;
						document.getElementById("ivausoc").checked=false;
					} 
					document.getElementById("codivanorec").value=0;
					document.getElementById("tasaimp").value = 19;
				}
				
			} else {
				document.getElementById("tasaimp").value = 0;
			}
			calcula_total();
		}			
				
		function inicio() {
			if ( document.getElementById("fctprop").value > 0  ) { 
				document.getElementById("ivausoc").checked=true;
			}
			document.getElementById("arut").focus();
			document.getElementById("arut").select();
		}			
		
		</script>
	</head>
	<body onload=inicio() >
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="alta") { ?>	<div id="tituloForm" class="header">INGRESE LOS TOTALES DE LA COMPRA</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFIQUE LOS TOTALES DE LA COMPRA</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guarda_compras.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td>&nbsp;</td>
								  <td colspan="2">&nbsp;</td>
								  <td colspan="3" valign="middle">&nbsp;</td>
								  <td align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td colspan="2">Iva uso comun
                                  <input type="checkbox" OnChange="iva_uso_comun();" name="ivausoc" id="ivausoc"></td>
								  <td colspan="3" valign="middle">Factor de Proporcionabilidad (%)
                                  <input name="fctprop" id="fctprop" value='<?php echo $fctprop;?>' maxlength="20" class="cajaPequena" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td colspan="2">&nbsp;</td>
								  <td colspan="3" valign="middle">&nbsp;</td>
								  <td align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
									<td colspan="2">Fecha de Compra</td>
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
									<td colspan="2">Fecha ingreso al Libro</td>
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
								  <td width="90">&nbsp;</td>
									<td colspan="2">Tido DTE</td>
									<td colspan="3">
										<select id="tipodte" name="tipodte" class="cajaGrande" onchange="pone_rut()" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=30 <?php if ( $tipodte==30 ) { echo "selected"; } ?> >(30) Factura</option>
											<option value=31 <?php if ( $tipodte==31 ) { echo "selected"; } ?> >(31) Factura Excenta</option>
											<option value=33 <?php if ( $tipodte==33 ) { echo "selected"; } ?> >(33) Factura Electronica</option>
											<option value=34 <?php if ( $tipodte==34 ) { echo "selected"; } ?> >(34) Factura Electronica Exenta</option>
											<option value=60 <?php if ( $tipodte==60 ) { echo "selected"; } ?> >(60) Nota de credito</option>
											<option value=61 <?php if ( $tipodte==61 ) { echo "selected"; } ?> >(61) Nota de credito Electronica</option>
											<option value=46 <?php if ( $tipodte==46 ) { echo "selected"; } ?> >(46) Factura de Compra Electronica</option>
											<option value=914 <?php if ( $tipodte==914 ) { echo "selected"; } ?> >(914) Documento de Importación</option>
										</select>
									</td>
									<td width="81" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">RUT PROVEEDOR</td>
									<td colspan="3">
										<input name="arut" id="arut" onchange="val_rut()" value="<?php echo $rut?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">RAZON SOCIAL</td>
									<td colspan="3">
										<input name="rsocial" id="rsocial" value="<?php echo $rsocial?>" maxlength="50" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Número documento</td>
									<td colspan="3">
										<input name="numdoc" id="numdoc" value="<?php echo $numdoc?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Total Exento</td>
									<td colspan="3">
										<input onKeyUp="calcula_total();" name="totalexento" id="totalexento" value="<?php echo $totalexento?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="31" colspan="2" valign="middle">Total Neto</td>
									<td colspan="3">
										<input onKeyUp="calcula_total();" name="totalneto" id="totalneto" value="<?php echo $totalneto?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="30" colspan="2" valign="middle">Total Iva</td>
									<td colspan="3">
										<input onKeyUp="calcula_total();" name="totaliva" id="totaliva" value="<?php echo $totaliva?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="28" colspan="2" valign="middle">Total</td>
									<td colspan="3">
										<input onKeyUp="calcula_total();" name="total" id="total" value="<?php echo $total?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="28" colspan="2" valign="middle">Codigo IVA No Recuperable</td>
									<td colspan="3">
										<select id="codivanorec" name="codivanorec" onChange="cod_iva_nrec();" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=0 <?php if ( $codivanorec==0 ) { echo "selected"; } ?> >(0) Seleccione codigo IVA no recuperable</option>
											<option value=1 <?php if ( $codivanorec==1 ) { echo "selected"; } ?> >(1) Compras destinadas a IVA a generar operaciones exentas</option>
											<option value=2 <?php if ( $codivanorec==2 ) { echo "selected"; } ?> >(2) Facturas de proveedores giradas fuera de plazo</option>
											<option value=3 <?php if ( $codivanorec==3 ) { echo "selected"; } ?> >(3) Gastos rechazados</option>
											<option value=4 <?php if ( $codivanorec==4 ) { echo "selected"; } ?> >(4) Entrega gratuita proveedor</option>
											<option value=9 <?php if ( $codivanorec==9 ) { echo "selected"; } ?> >(9) Otros</option>
										</select>
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="30" colspan="2" valign="middle">Monto IVA No Recuperable</td>
									<td colspan="3">
										<input name="mntivanorec" id="mntivanorec" value="<?php echo $mntivanorec?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="28" colspan="2" valign="middle">Codigo Impuesto retención</td>
									<td colspan="3">
										<select id="codimp" name="codimp" onChange="cod_retencion();" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=0  <?php if ( $codimp==0 )  { echo "selected"; } ?> >(0) Codigo impuesto de retencion</option>
											<option value=15 <?php if ( $codimp==15 ) { echo "selected"; } ?> >(15) Retencion total de IVA</option>
										</select>
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Tasa Impuesto</td>
									<td colspan="3">
										<input name="tasaimp" id="tasaimp" value="<?php echo $tasaimp?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="28" colspan="2" valign="middle">Monto Impuesto</td>
									<td colspan="3">
										<input name="mntimp" id="mntimp" value="<?php echo $mntimp?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Total IVA Uso Comun</td>
									<td colspan="3">
										<input name="totivausocomun" id="totivausocomun" value="<?php echo $totivausocomun?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="28" colspan="2" valign="middle">Total Credito IVA Uso Comun</td>
									<td colspan="3">
										<input name="totcredivausocomun" id="totcredivausocomun" value="<?php echo $totcredivausocomun?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
									<td width="90" valign="middle">&nbsp;</td>
									<td height="35" colspan="2" valign="middle">Iva fuera de plazo</td>
									<td colspan="3">
										<input name="ivafueraplazo" id="ivafueraplazo" value="<?php echo $ivafueraplazo?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>						
							</table>
						</div>
						<div id="impuestos">
						
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="90" valign="middle" >&nbsp;</td>
									<td colspan="5">&nbsp;</td>
									<td align="left" valign="middle">&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>								
								<tr>
									<td width="90" valign="middle" >&nbsp;</td>
									<td  colspan="6" valign="middle">IMPUESTOS ADICIONALES</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>							

								<? 
								if ( $accion=="alta" ) {
								
									$sel_impuestos =" SELECT * FROM articulos_imptos Order By cod_sii ASC";
									$rs_impuestos=mysql_query($sel_impuestos);									
									
									$contador=0;
									while ( $contador < mysql_num_rows($rs_impuestos) ) {

										$cod_impto=mysql_result($rs_impuestos,$contador,"cod_impto");
										$referencia=mysql_result($rs_impuestos,$contador,"referencia");
										$descripcion=mysql_result($rs_impuestos,$contador,"descripcion");
										$porcentaje=mysql_result($rs_impuestos,$contador,"porcentaje");
										$retencion=mysql_result($rs_impuestos,$contador,"retencion");
										$cod_sii=mysql_result($rs_impuestos,$contador,"cod_sii");

										if ( $contador==0 ) { ?>
											<tr>
												<td width="90" valign="middle" >&nbsp;</td>
												<td height="35" colspan="2" valign="middle">&nbsp;</td>
												<td colspan="3">&nbsp;</td>
												<td align="left" valign="middle">&nbsp;</td>
												<td>&nbsp;</td>
												<td>&nbsp;</td>
											</tr>									
											<tr>
												<td width="90" valign="middle" >&nbsp;</td>
												<td colspan="2" >IMPUESTO</td>
												<td colspan="3" >%</td>
												<td>DESCRIPCION</td>
												<td>MONTO</td>
												<td>&nbsp;</td>
											</tr>
										<? } ?>	
										<tr>
											<td width="90" valign="middle" >&nbsp;</td>
											<td colspan="2" ><? echo "(".$cod_sii.")  ".$referencia; ?></td>
											<td colspan="3" ><? echo number_format( $porcentaje, 0,",","."); ?></td>
											<td><? echo $descripcion; ?></td>
											<td>
												<input class="cajaPequena" name="<? echo str_replace(' ', '', $referencia) ?>" id="<? echo str_replace(' ', '', $referencia) ?>" value=0 maxlength="10" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											</td>
										</tr>
									
									<? $contador=$contador+1; 
									} ?>	
									<tr>
										<td width="90" valign="middle" >&nbsp;</td>
										<td colspan="5">&nbsp;</td>
										<td align="left" valign="middle">&nbsp;</td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
									</tr>
									
								<?
								}

								if ( $accion=="modificar" ) {
								
									$sel_impuestos =" SELECT * FROM articulos_imptos Order By cod_sii ASC";
									$rs_impuestos=mysql_query($sel_impuestos);			

									$sel_impuestos =" SELECT * FROM librodiario_imptos ";
									$sel_impuestos.=" WHERE ";
									$sel_impuestos.=" tipodte_imptos=$tipodte AND ";
									$sel_impuestos.=" numdoc_imptos=$numdoc AND ";
									$sel_impuestos.=" cv_imptos='C' ";
									$sel_impuestos.=" ORDER BY codsii_impto ASC";
									$rs_caso=mysql_query($sel_impuestos);									
									
									$contador=0;
									$contador_caso=0;
									while ( $contador < mysql_num_rows($rs_impuestos) ) {

										$cod_impto=mysql_result($rs_impuestos,$contador,"cod_impto");
										$referencia=mysql_result($rs_impuestos,$contador,"referencia");
										$descripcion=mysql_result($rs_impuestos,$contador,"descripcion");
										$porcentaje=mysql_result($rs_impuestos,$contador,"porcentaje");
										$retencion=mysql_result($rs_impuestos,$contador,"retencion");
										$cod_sii=mysql_result($rs_impuestos,$contador,"cod_sii");

										if ( $contador==0 ) { ?>
											<tr>
												<td width="90" valign="middle" >&nbsp;</td>
												<td height="35" colspan="2" valign="middle">&nbsp;</td>
												<td colspan="3">&nbsp;</td>
												<td align="left" valign="middle">&nbsp;</td>
												<td>&nbsp;</td>
												<td>&nbsp;</td>
											</tr>									
											<tr>
												<td width="90" valign="middle" >&nbsp;</td>
												<td colspan="2" >IMPUESTO</td>
												<td colspan="3" >%</td>
												<td>DESCRIPCION</td>
												<td>MONTO</td>
												<td>&nbsp;</td>
											</tr>
										<? } 

										$codsii_impto=0;
										if ( $contador_caso < mysql_num_rows($rs_caso) ) {
											$monto_impto=mysql_result($rs_caso,$contador_caso,"monto_impto");	
											$codsii_impto=mysql_result($rs_caso,$contador_caso,"codsii_impto");	
										}	
										if ( $codsii_impto==$cod_sii ) {
											$valor=$monto_impto;
											$contador_caso=$contador_caso+1;
										} else {
											$valor=0;
										}

										?>
										<tr>
											<td width="90" valign="middle" >&nbsp;</td>
											<td colspan="2" ><? echo "(".$cod_sii.")  ".$referencia; ?></td>
											<td colspan="3" ><? echo number_format( $porcentaje, 0,",","."); ?></td>
											<td><? echo $descripcion; ?></td>
											<td>
												<input class="cajaPequena" name="<? echo str_replace(' ', '', $referencia) ?>" id="<? echo str_replace(' ', '', $referencia) ?>" value="<? echo $valor; ?>" maxlength="10" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											</td>
										</tr>
									
									<? $contador=$contador+1; 
									} ?>	
									<tr>
										<td width="90" valign="middle" >&nbsp;</td>
										<td colspan="5">&nbsp;</td>
										<td align="left" valign="middle">&nbsp;</td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
									</tr>
									
								<?
								}
							
								if ( $accion=="ejemplo" ) {
								
									$sel_impuestos =" SELECT * FROM librodiario_imptos ";
									$sel_impuestos.=" WHERE ";
									$sel_impuestos.=" tipodte_imptos=$tipodte AND ";
									$sel_impuestos.=" numdoc_imptos=$numdoc AND ";
									$sel_impuestos.=" cv_imptos='C' ";
									$sel_impuestos.=" ORDER BY codsii_impto ASC";
									$rs_impuestos=mysql_query($sel_impuestos);									
									
									$contador=0;
									while ( $contador < mysql_num_rows($rs_impuestos) ) {

										$codsii_impto=mysql_result($rs_impuestos,$contador,"codsii_impto");
										$monto_impto=mysql_result($rs_impuestos,$contador,"monto_impto");

										$rs_imptos=mysql_query( " SELECT * FROM articulos_imptos WHERE cod_sii=$codsii_impto " );									
										$cod_impto=mysql_result($rs_imptos,0,"cod_impto");
										$referencia=mysql_result($rs_imptos,0,"referencia");
										$descripcion=mysql_result($rs_imptos,0,"descripcion");
										$porcentaje=mysql_result($rs_imptos,0,"porcentaje");
										$retencion=mysql_result($rs_imptos,0,"retencion");
										$cod_sii=mysql_result($rs_imptos,0,"cod_sii");

										if ( $contador==0 ) { ?>
											<tr>
												<td width="90" valign="middle" >&nbsp;</td>
												<td height="35" colspan="2" valign="middle">&nbsp;</td>
												<td colspan="3">&nbsp;</td>
												<td align="left" valign="middle">&nbsp;</td>
												<td>&nbsp;</td>
												<td>&nbsp;</td>
											</tr>									
											<tr>
												<td width="90" valign="middle" >&nbsp;</td>
												<td colspan="2" >IMPUESTO</td>
												<td colspan="3" >%</td>
												<td>DESCRIPCION</td>
												<td>MONTO</td>
												<td>&nbsp;</td>
											</tr>
										<? } ?>	
										<tr>
											<td width="90" valign="middle" >&nbsp;</td>
											<td colspan="2" ><? echo "(".$cod_sii.")  ".$referencia; ?></td>
											<td colspan="3" ><? echo number_format( $porcentaje, 0,",","."); ?></td>
											<td><? echo $descripcion; ?></td>
											<td>
												<input class="cajaPequena" name="<? echo str_replace(' ', '', $referencia) ?>" id="<? echo str_replace(' ', '', $referencia) ?>" value="<? echo $monto_impto; ?>" maxlength="10" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											</td>
										</tr>
									
									<? $contador=$contador+1; 
									} ?>
									
									<tr>
										<td width="90" valign="middle" >&nbsp;</td>
										<td colspan="5">&nbsp;</td>
										<td align="left" valign="middle">&nbsp;</td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
									</tr>
									
								<?
								} ?>
									
							</table>						

						</div>						
						<div id="botonBusqueda">
							<img src="../img/botonsave.jpg" width="85" height="22" onClick="validayguarda();" border="1" >
							<img src="../img/botonvolver.jpg" width="85" height="22" onClick="window.close();" border="1" >
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="registro" name="registro" value="<?php echo $registro ?>" type="hidden">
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
