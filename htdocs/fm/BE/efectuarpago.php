<?php 
	header('Content-type: text/html; charset=utf-8');
	
	$logfm = fopen( "C:/xampplite/htdocs/fm/xml_dte/dte/logfm.txt", "a+" );
	$caf_sii = fwrite( $logfm, "Efectuartpago.php ---> ...\r" );
	fclose($logfm);	
	
?>
<html>
	<head>
	
		<title>Pago Mostrador Venta</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script language="javascript">
		
			self.resizeTo(1250,430);

			function inicio() {
				document.getElementById("cuotas").disabled=true;
				document.getElementById("imprtick").disabled=true;
				document.getElementById("imprticket").disabled=true;
				//document.getElementById("admfac").disabled=true;
				document.getElementById("pagado").focus();
				document.getElementById("pagado").select();	
				//document.getElementById("bboleta").style.visibility = "hidden";
				document.getElementById("imprfact").style.visibility = "hidden";
				document.getElementById("imprboleta").style.visibility = "hidden";
				document.getElementById("boletapdf").style.visibility = "hidden";
				document.getElementById("imprticket").style.visibility = "hidden";
			}

			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
					
			function actualizarimporte() {
				var importe=document.getElementById("importe").value;
				var importevale=document.getElementById("importevale").value;
				if( importevale.search('[^0-9.]') == -1 ) 
					{
						var resta=parseFloat(importe-importevale);
						var valor=Math.round(resta*100)/100 ;
						document.getElementById("apagar").value=valor;
					} else {
						alert ("El importe del vale no es correcto.");
					}		
			}

			function getPago(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("pagado").value="";
					document.getElementById("adevolver").value="";					
					document.getElementById("pagado").focus();
				}
				else {
					codigo=document.getElementById("pagado").value;
					if (codigo.length>=15 || letra==13) {	
						actualizarimportedevolver();
						document.getElementById("formapago").focus();			
					}
				}	
			}

			function actualizarimportedevolver() {
				var importe=document.getElementById("importe").value;
				var pagado=document.getElementById("pagado").value;
				
				if( pagado.search('[^0-9.]') == -1 ) 
					{
						importe=importe.replace(".","");
						pagado=pagado.replace(".","");
						var resta=pagado-importe;
						var valor=Math.round(resta*100)/100 ;
						document.getElementById("adevolver").value=valor;
					} else {
						alert ("El importe pagado no es correcto.");
						document.getElementById("pagado").value="";
						document.getElementById("pagado").focus();						
					}		
			}			
			
			function getNumDoc(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("numdocumento").value="";
					document.getElementById("numdocumento").focus();
				}
				else {
					codigo=document.getElementById("numdocumento").value;
					if (codigo.length>=15 || letra==13) {	
						document.getElementById("formulario").submit();
					}
				}	
			}

			function imprimirticket() {
				var dctofactura=document.getElementById("dctofactura").value;
				var codfacturatmp=document.getElementById("codfacturatmp").value;
				//myWindow=window.open("imprimir_ticket_encaja.php?codfacturatmp="+codfacturatmp+"&dctofactura="+dctofactura);			
				//myWindow=window.open("imprime_ticket.php?codfacturatmp="+codfacturatmp+"&dctofactura="+dctofactura);
				miPopup = window.open("imprime_ticket.php?codfacturatmp="+codfacturatmp+"&dctofactura="+dctofactura,"frame_datos","width=0,height=0,scrollbars=yes");			
				
				//self.focus();
			}			
			
			function admfacturas() {
				location.href="../facturas_clientes/index.php?parametro=venta";	
			}
			
			function enviar( bolfac ) {
				document.getElementById("bolfact").value=bolfac;
				fpago=document.getElementById("formapago").value;
				if ( fpago==2 ) {
					banco1=document.getElementById("banco1").value;	
					numdocumento=document.getElementById("numdocumento").value;	
					monto1=document.getElementById("monto1").value;	
					fechacobro=document.getElementById("fechacobro").value;		
					
					numdocumento2=document.getElementById("numdocumento2").value;	
					monto2=document.getElementById("monto2").value;	
					fcobro2=document.getElementById("fcobro2").value;	

					numdocumento3=document.getElementById("numdocumento3").value;	
					monto3=document.getElementById("monto3").value;	
					fechacobro3=document.getElementById("fechacobro3").value;	
					
					if ( banco1!='' && numdocumento!='' && monto1!='' && fechacobro!='' ) {
						if(bolfac == 't' && fpago != 3 && fpago != 5){
							alert("Solo Debito o Credito");
							return false;
						}
					//	if(bolfac == 'b' && fpago == 3 || bolfac == 'b' && fpago == 5 || bolfac == 'b' && fpago == 4){
					//		alert("Utilizar boton 'con Tarjeta' para pagos con Tarjeta");
					//		return false;
					//	}
						document.getElementById("formulario").submit();
					} else {
						alert("Ingrese los datos del cheque ...");
						document.getElementById("banco1").focus();						
					}
				}
				
				if ( fpago==1 || fpago==3 || fpago==4 || fpago==5 || fpago==99 ) {
					
					if(bolfac == 't' && fpago != 3 && fpago != 4 && fpago != 5){
					alert("Solo Debito o Credito");
					return false;
					}
					//if(bolfac == 'b' && fpago == 3 || bolfac == 'b' && fpago == 5 || bolfac == 'b' && fpago == 4){
					//alert("Utilizar boton 'con Tarjeta' para pagos con Tarjeta");
					//return false;
					//}
					
					document.getElementById("formulario").submit();
				}
				if ( fpago==0 ) {
					alert("Ingrese la forma de pago ...");
					document.getElementById("formapago").focus();
				}
			}			
			
			function sacadato()
			{
				fpago=document.getElementById("formapago").value;
				if ( fpago==2 ) {
					document.getElementById("cuotas").disabled=true;
					document.getElementById("pagoconcheque").style.visibility="visible";	
					document.getElementById("pagoconcheque").style.position="relative";
					self.resizeTo(1250,430);
					document.getElementById("banco1").focus();
				} else { 
					document.getElementById("cuotas").disabled=true;
					document.getElementById("pagoconcheque").style.visibility="hidden";	
					document.getElementById("pagoconcheque").style.position="absolute";
					self.resizeTo(1250,470);			
					if ( fpago==3 || fpago==4 ) {
						document.getElementById("cuotas").disabled=false;
						document.getElementById("cuotas").focus();
						document.getElementById("cuotas").select();
					} else {
						//document.getElementById("bboleta").focus();	
					}
				}
			}			
			
			
			function lee_boleta(){
				numboleta=document.getElementById("numboleta").value;
				fpago=document.getElementById("formapago").value;
				if ( numboleta>0 ) {
					codfactura=document.getElementById("codfactura2").value;
					miPopup = window.open("marcaboleta.php?codfactura="+codfactura+"&numboleta="+numboleta+"&fpago="+fpago,"frame_datos","width=700,height=80,scrollbars=yes");
				}	
			}		
			
			function factura() {
				fpago=document.getElementById("formapago").value;
				codfactura=document.getElementById("codfactura2").value;
				codfacturatmp=document.getElementById("codfacturatmp").value;
				numboleta=document.getElementById("numboleta").value;
				//miPopup = window.open("factura.php?codfactura="+codfactura+"&codfacturatmp="+codfacturatmp+"&numboleta="+numboleta+"&fpago="+fpago,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function conboleta() {
				fpago=document.getElementById("formapago").value;
				codfactura=document.getElementById("codfactura2").value;
				codfacturatmp=document.getElementById("codfacturatmp").value;
				numboleta=document.getElementById("numboleta").value;
				miPopup = window.open("marcaboleta.php?codfactura="+codfactura+"&codfacturatmp="+codfacturatmp+"&numboleta="+numboleta+"&fpago="+fpago,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function cambia_numeracion() {
				numero=document.getElementById("numfactura").value;
				miPopup = window.open("../facturas_clientes/cambia_numerofactura.php?numero="+numero,"frame_datos","width=500,height=500,scrollbars=yes");			
			}				
			
			function ________imprimirfactura( formatofactura, layout, numera ) {
				codfactura=document.getElementById("codfactura2").value;
				if ( formatofactura=='HTML' ) {
					miPopup = window.open( "../fpdf/imprime_factura_html.php?codfactura="+codfactura,"miwin","width=0,height=0,scrollbars=yes");			
				} else {
					nombreprograma="../fpdf/"+layout+".php?codfactura=";
					window.open(nombreprograma+codfactura+"&numera="+numera);
					window.close();
				}
			}
			
			function imprimirfactura( formatofactura, layout, numera ) {
				impresora=document.getElementById("impresora").value;
				codfactura=document.getElementById("codfactura2").value;
				formatopdf=document.getElementById("formatopdf").value;
				user_j=document.getElementById("user_j").value;
				if ( formatofactura=='HTML' ) {
					miPopup = window.open( "../fpdf/imprime_factura_html.php?codfactura="+codfactura,"miwin","width=0,height=0,scrollbars=yes");			
				} else {
					if ( formatopdf==3 ) {
						window.close();
						nombreprograma="../xml_dte/genera_factura_esc.php?user_j="+user_j+"&impresora="+impresora+"&codfactura=";
						miPopup = window.open(nombreprograma+codfactura,"miwin","width=5,height=5,scrollbars=yes");
					} else {
						window.close();
						nombreprograma="../xml_dte/factura_pdf.php?user_j="+user_j+"&codfactura=";
						miPopup = window.open(nombreprograma+codfactura,"miwin","width=5,height=5,scrollbars=yes");
					}
				}
			}
			
			function imprimirboleta() {
				impresora=document.getElementById("impresora").value;
				codfactura=document.getElementById("codfactura2").value;
				formatopdf=document.getElementById("formatopdf").value;
				formatopdf=3;
				user_j=document.getElementById("user_j").value;
				
				if ( formatopdf==3 ) {
					window.close();
					nombreprograma="../xml_dte/genera_boleta_esc.php?user_j="+user_j+"&impresora="+impresora+"&codfactura=";
					miPopup = window.open(nombreprograma+codfactura,"miwin","width=5,height=5,scrollbars=yes");
				} else {
					window.close();
					nombreprograma="../xml_dte/boleta_pdf.php?user_j="+user_j+"&codfactura=";
					miPopup = window.open(nombreprograma+codfactura,"miwin","width=5,height=5,scrollbars=yes");
				}
			}
			
			function imprimirpdf() {
				impresora=document.getElementById("impresora").value;
				codfactura=document.getElementById("codfactura2").value;
				formatopdf=document.getElementById("formatopdf").value;
				user_j=document.getElementById("user_j").value;
				
				window.close();
				nombreprograma="../xml_dte/boleta_pdf_2.php?user_j="+user_j+"&codfactura=";
				miPopup = window.open(nombreprograma+codfactura,"miwin","width=5,height=5,scrollbars=yes");
			}
			
			function formato_pdf() {
				formatopdf=document.getElementById("formatopdf").value;
				miPopup = window.open("formato_factura_pdf.php?formatopdf="+formatopdf,"frame_datos","width=500,height=500,scrollbars=yes");			
			}				
			
		</script>
	</head>
	
	<?
		include ("../conectar.php"); 
		include ("../funciones/trae_parametros.php");	

		$result=param( 'facturahtml', 'estado' );
		if ( $result==false ) {
			$formatofactura='HTML';			
		}		

		//===========================================================
		//     formato_factura==1; formato carta PDF
		//     formato_factura==2; formato impresora termica PDF
		//     formato_factura==3; formato impresora termica comandos
		//===========================================================
		$formato_factura=param( 'formato_factura', 'valor' );
		
		$codpedido=$_GET["codpedido"];
		$numeroguia=$_GET["numeroguia"];
		
		$user_j=$_GET["user_j"];
		$impresora=$_GET["impresora"];
		$codfacturatmp=$_GET["codfacturatmp"];
		$codcliente=$_GET["codcliente"];
		$codvendedor=$_GET["codvendedor"];
		$coddireccion=$_GET["cboDireccion"];
		$observacion=$_GET["observacion"];
		$dctofactura=$_GET["dctofactura"];
		$fecha=$_GET["fecha"];
		$iva=$_GET["iva"];		
		$importe=$_GET["importe"];		
		
		$local=$_GET["local"];		
		//$local = param( 'numerodelocal', 'valor' );
		
		
		$comentario=$_GET["comentario"];		
		$contacto=$_GET["contacto"];		
		
		$sel_local="SELECT nombre FROM locales WHERE codlocal=$local";
		$rs_locales=mysql_query($sel_local);
		$nombre_local=mysql_result($rs_locales,0,"nombre");

		$sel_clientes="SELECT nombre FROM clientes WHERE codcliente='$codcliente'";
		$rs_clientes=mysql_query($sel_clientes);
		$nombre_cliente=mysql_result($rs_clientes,0,"nombre");
		$hoy=date("d/m/Y"); 		
		
		//==========================================================
		//	               BUSCA NUMERO DE LA BOLETA y FACTURA
		//==========================================================
		$sel_boletas="SELECT * FROM numeroboletas ";
		$rs_boletas=mysql_query($sel_boletas);
		$numboleta=mysql_result($rs_boletas,0,"boleta");
		
		$busca_numf =" SELECT * FROM numerofacturas ORDER BY factura DESC";
		$res_cat=mysql_query($busca_numf);
		if (mysql_num_rows($res_cat)>0) {
			$num_factura=mysql_result($res_cat,0,"factura");
		}		
		$folios=0;
		
	?>

	<body style="font-size:6em" onload=inicio()>
		<div id="wrapperpago">
			<div id="tituloForm2" class="headermostrador">PAGO EN CAJA ( <? echo $nombre_local." - Usuario: ".$user_j; ?> )</div>
				<div id="pagocaja" class="aspectomarco" >
					<form id="formulario" name="formulario" method="post" action="guardar_cobro.php" target="frame_datos">
						<table width="100%" cellspacing="0" cellpadding="2" border="0">
							<tr>
								<td width="1%"></td>
								<td width="4%"></td>
								<td width="19%"></td>
								<td width="23%"></td>
								<td width="7%"></td>
								<td width="18%"></td>
								<td width="28%"></td>
							</tr>
							<tr>
								<td></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td></td>
								<td>&nbsp;</td>
								<td>Cliente</td>
								<td><input name="nombre_cliente" type="text" id="nombre_cliente" size="24" maxlength="45" value="<? echo $nombre_cliente?>" readonly></td>
								<td>&nbsp;</td>
								<td>A pagar</td>
								<td><? echo $codigomonedate?>
                                <input name="apagar" type="text" id="apagar" size="10" maxlength="10" value="<? echo number_format($importe,0,",",".")?>" readonly></td>
							</tr>
							<tr>
								<td width="1%"></td>
								<td width="4%"></td>
								<td width="19%"></td>
								<td width="23%"></td>
								<td width="7%"></td>
								<td width="18%"></td>
								<td width="28%"></td>
							</tr>
							<tr>
								<td width="1%"></td>
								<td width="4%"></td>
								<td width="19%"></td>
								<td width="23%"></td>
								<td width="7%"></td>
								<td width="18%"></td>
								<td width="28%"></td>
							</tr>
							<tr>
								<td></td>
								<td>&nbsp;</td>
								<td>Folio </td>
								<td><input name="codfactura2" type="text" id="codfactura2" size="24" maxlength="15" value="<? echo $codfactura?>" readonly="yes"></td>
								<td>&nbsp;</td>
								<td>Pagado</td>
								<td><? echo $codigomonedate?>
                                <input name="pagado" value="<? echo number_format($importe,0,",",".")?>" type="text" id="pagado" size="10" maxlength="10" onKeyUp="getPago(event);" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                                <img src="../img/dinero.jpg" name="Image2" id="Image2" width="16" height="16" border="0"  onMouseOver="this.style.cursor='pointer'" title="Pagado" onClick="actualizarimportedevolver()"></td>
							</tr>
							<tr>
								<td></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>Vuelto</td>
								<td><? echo $codigomonedate?>
                                <input name="adevolver" type="text" id="adevolver" size="10" maxlength="10" readonly></td>
							</tr>
							<tr>
								<td></td>
								<td>&nbsp;</td>
								<td>Forma pago</td>
								<td>
									<select id="formapago" name="formapago" onChange="sacadato();"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<option value="0"  >Forma de Pago</option>
										<option value="1" selected >Efectivo</option>
										<option value="5"  >Tarjeta Debito</option>
										<option value="2"  >Cheque</option>
										<option value="3"  >Tarjeta de Credito</option>
										<option value="4"  >Tarjeta G.Tiendas</option>
										<option value="99" >Credito</option>										
										
										<!-- 
											<?php
											$busca_fp = " SELECT * FROM formapago WHERE borrado=0 ";
											$rs_fp=mysql_query($busca_fp);
											$contador_sel=0;
											while ( $contador_sel < mysql_num_rows($rs_fp) ) {  ?>
												<option value="<?php echo mysql_result($rs_fp,$contador_sel,"codformapago"); ?>" ><?php echo mysql_result($rs_fp,$contador_sel,"nombrefp"); ?></option>
												<? $contador_sel++;
											} ?>
										-->		
									</select>
								</td>
								<td>&nbsp;</td>
								<td>Cuotas</td>
								<td><input name="cuotas" type="text" id="cuotas" onChange='document.getElementById("bacept").focus();' value="1" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							</tr>
							<tr>
								<td width="1%"></td>
								<td width="4%"></td>
								<td width="19%"></td>
								<td width="23%"></td>
								<td width="7%"></td>
								<td width="18%"></td>
								<td width="28%"></td>
							</tr>
							<tr>
								<td width="1%"></td>
								<td width="4%"></td>
								<td width="19%"></td>
								<td width="23%"></td>
								<td width="7%"></td>
								<td width="18%"></td>
								<td width="28%"></td>
							</tr>
							<tr>
								<td></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td height="35"></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td></td>
								<td></td>
								<td></td>
							</tr>
							<tr>
								<td colspan="7"></td>
							</tr>
						</table>
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">
						<input id="codvendedor" name="codvendedor" value="<? echo $codvendedor?>" type="hidden">
						<input id="coddireccion" name="coddireccion" value="<? echo $coddireccion?>" type="hidden">
						<input id="observacion" name="observacion" value="<? echo $observacion?>" type="hidden">
						<input id="codfactura" name="codfactura" type="hidden">
						<input id="dctofactura" name="dctofactura" value="<? echo $dctofactura?>" type="hidden">
						<input id="fecha" name="fecha" value="<? echo $fecha?>" type="hidden">
						<input id="iva" name="iva" value="<? echo $iva?>" type="hidden">
						<input id="importe" name="importe" value="<? echo $importe?>" type="hidden">
						<input id="local" name="local" value="<? echo $local?>" type="hidden">
						<input id="folios" name="folios" value="<? echo $folios?>" type="hidden">
						<input id="bolfact" name="bolfact" value="b" type="hidden">	
						<input id="user_j" name="user_j" value="<? echo $user_j?>" type="hidden">	
						
						<input id="comentario" name="comentario" value="<? echo $comentario?>" type="hidden">
						<input id="contacto" name="contacto" value="<? echo $contacto?>" type="hidden">
						<input id="impresora" name="impresora" value="<? echo $impresora?>" type="hidden">
						
						<input id="codpedido" name="codpedido" value="<? echo $codpedido?>" type="hidden">
						<input id="numeroguia" name="numeroguia" value="<? echo $numeroguia?>" type="hidden">

				</div>
                <div  id="pagoconcheque" class="aspectomarco" style="visibility:hidden; position:absolute" >
					<table width="100%" cellspacing="0" cellpadding="2" border="0">
						<tr>
							<td width="6%"></td>
							<td width="8%">&nbsp;</td>
							<td width="29%">&nbsp;</td>
							<td width="8%">&nbsp;</td>
							<td width="20%">&nbsp;</td>
							<td width="7%">&nbsp;</td>
							<td width="22%">&nbsp;</td>
						</tr>
						<tr>
							<td></td>
							<td>Banco</td>
							<td><input name="banco1" type="text" id="banco1" size="24" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td></td>
						</tr>
						<tr>
							<td></td>
							<td>Cheque1</td>
							<td><input name="numdocumento" type="text" id="numdocumento" size="24" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>Monto</td>
							<td><input name="monto1" type="text" id="monto1" size="12" maxlength="12" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>Fecha</td>
							<td><input name="fechacobro" type="text" id="fechacobro" size="10" maxlength="10" value="<? echo $hoy?>" readonly>
						    <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'"></td>
							<script type="text/javascript">
									Calendar.setup( {
										inputField : "fechacobro",
										ifFormat   : "%d/%m/%Y",
										button     : "Image1"
										}
									);
							</script>
						</tr>
						<tr>
							<td></td>
							<td>Cheque2</td>
							<td><input name="numdocumento2" type="text" id="numdocumento2" size="24" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>Monto</td>
							<td><input name="monto2" type="text" id="monto2" size="12" maxlength="12" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>Fecha</td>
							<td>
								<input name="fcobro2" type="text" id="fcobro2" size="10" maxlength="10" value="<? echo $hoy?>" readonly >
								<img src="../img/calendario.png" name="imagen2" id="imagen2" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'">
								<script type="text/javascript">
									Calendar.setup( {
										inputField : "fcobro2",
										ifFormat   : "%d/%m/%Y",
										button     : "imagen2"
										}
									);
								</script>
                            </td>								
						</tr>
						<tr>
							<td></td>
							<td>Cheque3</td>
							<td><input name="numdocumento3" type="text" id="numdocumento3" size="24" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>Monto</td>
							<td><input name="monto3" type="text" id="monto3" size="12" maxlength="12" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>Fecha</td>
							<td><input name="fechacobro3" type="text" id="fechacobro3" size="10" maxlength="10" value="<? echo $hoy?>" readonly>
						    <img src="../img/calendario.png" name="Image3" width="16" height="16" border="0" id="Image3" onMouseOver="this.style.cursor='pointer'"></td>
							<script type="text/javascript">
									Calendar.setup( {
										inputField : "fechacobro3",
										ifFormat   : "%d/%m/%Y",
										button     : "Image3"
										  }
									);
							</script>
						</tr>
						<tr>
							<td height="28"></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td></td>
							<td></td>
							<td></td> 
                        </tr>     
                        <tr></tr>
					</table>
                </div>
               
                <div  id="botonera" class="aspectomarco" >
					<table width="100%" cellspacing="0" cellpadding="2" border="0">
						<tr>
							<td></td>
							<td>&nbsp;</td>
							<td colspan="5" align="center">
							
								<input type="button" id="bacept" width="100" height="22" value="Con Tarjeta" onClick="enviar('t')" onMouseOver="style.cursor=cursor" />
								<? 	$result_bot_bol=param( 'boton_boleta', 'estado' );
									if ( $result_bot_bol==1 ) { ?>
										<input type="button" id="bboleta" width="90" height="22" value="Con Boleta" onClick="enviar('b');" onMouseOver="style.cursor=cursor" />
								<?  } ?>

								<input type="button" id="bacept" width="100" height="22" value="Con Factura" onClick="enviar('f')" onMouseOver="style.cursor=cursor" />
								<input type="button" id="bcanc" width="100" height="22" value="Salir" onClick="window.close();" onMouseOver="style.cursor=cursor" />
								<input name="numboleta" onChange="lee_boleta();" type="text" id="numboleta" value="<? echo $numboleta?>" size="6" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<input type="button" id="imprfact" width="100" height="22" value="Imprimir Factura" onClick="imprimirfactura( '<? echo $formatofactura?>', '<? echo $layoutfactura?>', 'SI')" onMouseOver="style.cursor=cursor" />
								
								<input type="button" id="imprboleta" width="100" height="22" value="Imprimir Boleta" onClick="imprimirboleta()" onMouseOver="style.cursor=cursor" />
								<input type="button" id="boletapdf" width="100" height="22" value="Imprimir Pdf" onClick="imprimirpdf()" onMouseOver="style.cursor=cursor" />
								
								<input type="button" id="imprtick" width="100" height="22" value="------" onClick="factura();" onMouseOver="style.cursor=cursor" />

								<select id="formatopdf" name="formatopdf" onChange="formato_pdf();"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="3" <? if ( $formato_factura==3 ) { echo "selected"; } ?> >Termica COMANDOS</option>
									<option value="2" <? if ( $formato_factura==2 ) { echo "selected"; } ?> >Termica PDF</option>
									<option value="1" <? if ( $formato_factura==1 ) { echo "selected"; } ?> >Carta PDF</option>
								</select>
				
								<input name="numfactura" type="text" id="numfactura" value="<? echo $num_factura?>" size="6" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                                <input type="button" id="actnumfac" width="30" height="22" value="OkNumFac" onClick="cambia_numeracion();" onMouseOver="style.cursor=cursor" />
                               
								<input type="button" id="imprticket" width="30" height="22" value="Ticket" onClick="imprimirticket()" onMouseOver="style.cursor=cursor" />
								<!-- <input type="button" id="admfac" width="90" height="22" value="Facturas" onClick="admfacturas();" onMouseOver="style.cursor=cursor" /> --> 
							</td>
						</tr>
					</table>
                </div>
			</form>
			<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>
		</div>
	</body>
</html>
