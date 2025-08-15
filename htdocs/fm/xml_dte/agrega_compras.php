<?php 
	header('Content-type: text/html; charset=utf-8');
    include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
	$fecha=$emision;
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
	$arut='';		
	
	$query = " SELECT * FROM sii_recepcion WHERE id=$registro ";
	$rs_query=mysql_query($query);
	if ( 0 < mysql_num_rows($rs_query) ) {	
		
		$fecha=mysql_result($rs_query,0,"fecha");
		$emision=mysql_result($rs_query,0,"emision");				
		$folio=mysql_result($rs_query,0,"folio");
		$nombre_archivo=mysql_result($rs_query,0,"nombre_archivo");
		$estado_recepcion=mysql_result($rs_query,0,"estado_recepcion");
		$estado_comercial=mysql_result($rs_query,0,"estado_comercial");
		$cliente=mysql_result($rs_query,0,"cliente");
		$mail=mysql_result($rs_query,0,"mail");
		$envio_correo=mysql_result($rs_query,0,"envio_correo");
		
		//=============================================================
		//    SE REVISA EL XML
		//=============================================================
		
		$dir_file="C:/xampplite/htdocs/fm/xml_dte/recepcion/";

		if ( file_exists( $dir_file.$nombre_archivo ) ) {
		
			$xml = XMLReader::open( $dir_file.$nombre_archivo );
			while ($xml->read()) {
						
				if ( $xml->name == 'SetDTE' and $xml->nodeType == XMLREADER::ELEMENT ) {
					$EnvioDTEID=$xml->getAttribute('ID');
				}
				if ( $xml->name == 'RutReceptor' and $xml->nodeType == XMLREADER::ELEMENT ) {
					$RutReceptor=$xml->readString();
				}
				if ( $xml->name == 'RutEmisor' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$RutRecibe=$xml->readString();
				}
				if ( $xml->name == 'NroDTE' and $xml->nodeType == XMLREADER::ELEMENT ) {
					$num_dte=$num_dte+$xml->readString();
				}
				if ( $xml->name == 'Caratula' and $xml->nodeType == XMLREADER::END_ELEMENT ) {
					break;
				}
			}		

			$contador=0; 
			while ( $contador<$num_dte and $xml->read() ) {
							
				if ( $xml->name == 'FchEmis' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$fecha=$xml->readString();
				}
				if ( $xml->name == 'RUTEmisor' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$arut=$xml->readString();
				}
				if ( $xml->name == 'RznSoc' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$rsocial=$xml->readString();
				}
				if ( $xml->name == 'Folio' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$numdoc=$xml->readString();
				}
				if ( $xml->name == 'MntExe' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$totalexento=$xml->readString();
				}
				if ( $xml->name == 'MntNeto' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$totalneto=$xml->readString();
				}
				if ( $xml->name == 'IVA' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$totaliva=$xml->readString();
				}
				if ( $xml->name == 'MntTotal' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$total=$xml->readString();
				}
				if ( $xml->name == 'H' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$Hasta=$xml->readString();
				}
				if ( $xml->name == 'RznSoc' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$RznSoc=$xml->readString();
				}
				if ( $xml->name == 'TipoDTE' and $xml->nodeType == XMLREADER::ELEMENT ) { 
					$tipodte=$xml->readString();
				}
				if ( $xml->name == 'DTE' and $xml->nodeType == XMLREADER::END_ELEMENT ) { 
					$xml->close();break;
				}
			}
		}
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
			document.getElementById("totalneto").focus();
			document.getElementById("totalneto").select();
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
								  <td width="90">&nbsp;</td>
									<td colspan="2">Tido DTE</td>
									<td colspan="3">
										<select id="tipodte" name="tipodte" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=30 <?php if ( $tipodte==30 ) { echo "selected"; } ?> >(30) Factura</option>
											<option value=33 <?php if ( $tipodte==33 ) { echo "selected"; } ?> >(33) Factura Electronica</option>
											<option value=34 <?php if ( $tipodte==34 ) { echo "selected"; } ?> >(34) Factura Electronica Exenta</option>
											<option value=60 <?php if ( $tipodte==60 ) { echo "selected"; } ?> >(60) Nota de credito</option>
											<option value=61 <?php if ( $tipodte==61 ) { echo "selected"; } ?> >(61) Nota de credito Electronica</option>
											<option value=46 <?php if ( $tipodte==46 ) { echo "selected"; } ?> >(46) Factura de Compra Electronica</option>
										</select>
									</td>
									<td width="81" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">RUT</td>
									<td colspan="3">
										<input name="arut" id="arut" value="<?php echo $arut?>" maxlength="20" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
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
						<div id="botonBusqueda">
							<img src="../img/botonsave.jpg" width="85" height="22" onClick="validayguarda();" border="1" onMouseOver="style.cursor=cursor">
							<img src="../img/botonvolver.jpg" width="85" height="22" onClick="window.close();" border="1" onMouseOver="style.cursor=cursor">
							<input id="accion" name="accion" value="alta" type="hidden">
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
