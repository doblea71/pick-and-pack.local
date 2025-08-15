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
		
		
		//if ( $tipodte<>30 AND $tipodte<>35 AND $tipodte<>60 ) {
		if ( $tipodte<>30 AND $tipodte<>35 AND $tipodte<>60 AND $tipodte<>33 AND $tipodte<>350 AND $tipodte<>61 ) {
			?><script>
				alert ("No puede modificar este tipo de documento...");
				window.close();
			</script><?				
			exit;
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
		$tipodte=30;		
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
			if ( document.getElementById("totalneto").value <= 0 ) { valida=false; };
			if ( document.getElementById("total").value <= 0 ) { valida=false; };

			if ( valida==true ) {
				document.getElementById("formulario").submit();
			} else {
				alert( "Favor ingrese toda la información..." );
			}
		}
		
		function calcula_total(campo) {

			valoriva=19;
			total=document.getElementById("total").value;
			totaliva=document.getElementById("totaliva").value;
			totalneto=document.getElementById("totalneto").value;
			totalexento=document.getElementById("totalexento").value;

			if ( campo=='n' ) {
				totaliva = ( totalneto * ( valoriva/100 ) );
				document.getElementById("totaliva").value = Math.round( totaliva );
				netoconiva = ( 1 * totaliva ) + ( 1 * totalneto );
				netoconiva = Math.round( netoconiva );
				document.getElementById("total").value = ( 1 * netoconiva ) + ( 1 * totalexento) ;
			}
			if ( campo=='t' ) {
				totalneto = ( ( total * 100 ) / ( ( 1 * valoriva ) + 100 ) );
				totaliva = ( totalneto * ( valoriva/100 ) );
				document.getElementById("totalneto").value = Math.round( totalneto );
				document.getElementById("totaliva").value = Math.round( totaliva );
			}
		
		}		

		function inicio() {
			document.getElementById("arut").focus();
			document.getElementById("arut").select();
		}	

		function val_rut(valrut) {
			rr=document.getElementById("arut").value;			
			var resultado=Rutdv(rr);
			rut_cli=document.getElementById("arut").value;			
			miPopup = window.open("nombre_cliente.php?rut_cli="+rut_cli,"frame_datos","width=700,height=80,scrollbars=yes");
		}	
		
		function cambia_titulos() {
			tipodte=document.getElementById("tipodte").value;			
			if ( tipodte==350 ) {
				document.getElementById("tituloventas").innerHTML="Ingrese cantidad de boletas";				
				document.getElementById("numdoc").focus();			
				document.getElementById("numdoc").select();			
				document.getElementById("arut").value='1-9';			
				document.getElementById("rsocial").value='Rango de boletas...';			
			} else {
				document.getElementById("tituloventas").innerHTML="Número documento";				
				document.getElementById("arut").value='';			
				document.getElementById("rsocial").value='';			
				document.getElementById("arut").focus();			
			}
		}		
		
		</script>
	</head>
	<body onload=inicio() >
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="alta") { ?>	<div id="tituloForm" class="header">INGRESE LOS TOTALES DE LA VENTA</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFIQUE LOS TOTALES DE LA VENTA</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guarda_ventas.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td>&nbsp;</td>
								  <td colspan="2">&nbsp;</td>
								  <td colspan="3" valign="middle">&nbsp;</td>
								  <td align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
								  <td width="90">&nbsp;</td>
									<td colspan="2">Tido DTE</td>
									<td colspan="3">
										<select id="tipodte" onchange="cambia_titulos()"; name="tipodte" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=30 <?php if ( $tipodte==30 ) { echo "selected"; } ?> >(30) Factura</option>
											<option value=33 <?php if ( $tipodte==33 ) { echo "selected"; } ?> >(33) Factura electronica</option>
											<option value=35 <?php if ( $tipodte==35 ) { echo "selected"; } ?> >(35) Boleta</option>
											<option value=350 <?php if ( $tipodte==350 ) { echo "selected"; } ?> >(350) Rango de Boletas</option>
											<option value=60 <?php if ( $tipodte==60 ) { echo "selected"; } ?> >(60) Nota de credito</option>
											<option value=61 <?php if ( $tipodte==61 ) { echo "selected"; } ?> >(61) Nota de credito Electrónica</option>
										</select>
									</td>
									<td width="81" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td colspan="2">Fecha de Venta</td>
									<td colspan="3" valign="middle"><input NAME="fecha" type="text" value='<?php echo $fecha;?>' class="cajaPequena" id="fecha" size="10" maxlength="10" readonly> <img src="../img/calendario.png" name="Image2" width="16" height="16" border="0" align="absmiddle" id="Image2" onMouseOver="this.style.cursor='pointer'" >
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
									<td colspan="3" valign="middle"><input NAME="fecha_libro" type="text" value='<?php echo $fecha_libro;?>' class="cajaPequena" id="fecha_libro" size="10" maxlength="10" readonly> <img src="../img/calendario.png" name="Image3" width="16" height="16" border="0" align="absmiddle" id="Image3" onMouseOver="this.style.cursor='pointer'" >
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
									<td height="29" colspan="2" valign="middle">RUT</td>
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
									<td height="29" colspan="2" valign="middle"><span class="tituloventas" id="tituloventas" >Número documento</span></td>
									<td colspan="3">
										<input name="numdoc" id="numdoc" value="<?php echo $numdoc?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">Total Exento</td>
									<td colspan="3">
										<input name="totalexento" id="totalexento" value="<?php echo $totalexento?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="31" colspan="2" valign="middle">Total Neto</td>
									<td colspan="3">
										<input onKeyUp="calcula_total('n');" name="totalneto" id="totalneto" value="<?php echo $totalneto?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="30" colspan="2" valign="middle">Total Iva</td>
									<td colspan="3">
										<input name="totaliva" id="totaliva" value="<?php echo $totaliva?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="28" colspan="2" valign="middle">Total</td>
									<td colspan="3">
										<input onKeyUp="calcula_total('t');" name="total" id="total" value="<?php echo $total?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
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
									$sel_impuestos.=" cv_imptos='V' ";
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
							<img src="../img/botonsave.jpg" width="85" height="22" onClick="validayguarda();" border="1" onMouseOver="style.cursor=cursor">
							<img src="../img/botonvolver.jpg" width="85" height="22" onClick="window.close();" border="1" onMouseOver="style.cursor=cursor">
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
