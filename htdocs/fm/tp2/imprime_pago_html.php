<?php
	header('Content-Type: text/html; charset=UTF-8');

	include ("../conectar.php");
	include ("../funciones/fechas.php");
	require_once ("../funciones/trae_parametros.php");		
	
	$registro=$_GET["registro"];
	$idtabla=$_GET["idtabla"];
	$ncopias=$_GET["ncopias"];

	$RUTdelEmisor=param( 'RUT', 'valor' )."-".param( 'DVRUT', 'valor' );
	$RznSocialEmisor=param( 'RAZONSOCIAL', 'valor' );
	$GiroEmisor=param( 'GIROEMISOR', 'valor' );
	$Acteconomica=param( 'ACTIVIDADECO', 'valor' );
	$CdgSIISucursal=param( 'SUCURSALSII', 'valor' );
	$DireccionOrigen=param( 'DIRECCION', 'valor' );
	$ComunaOrigen=param( 'COMUNAORIGEN', 'valor' );
	$CiudadOrigenDoc=param( 'CIUDADORIGEN', 'valor' );
	$FchResol=param( 'FECHARESOLUCION', 'valor' );
	$RutEnvia=param( 'RUTENVIA', 'valor' )."-".param( 'DVRUTENVIA', 'valor' );
	
	$query="SELECT * FROM pagos_saldos WHERE id=$registro ";
	$rs_query=mysql_query($query);

	$numdoc=mysql_result($rs_query,0,"num_factura");
	$numcred=mysql_result($rs_query,0,"num_ncred");
	$rut=mysql_result($rs_query,0,"rut_cliente");	
	$fecha=mysql_result($rs_query,0,"fecha_de_ingreso");
	$fecha_libro=mysql_result($rs_query,0,"fecha_de_abono");
	$rsocial=mysql_result($rs_query,0,"nom_cliente");
	$saldo_impago=mysql_result($rs_query,0,"saldo_impago");
	$totaldoctotal=mysql_result($rs_query,0,"monto_doc_coniva");            // Total documento
	$totaldoc=mysql_result($rs_query,0,"monto_doc_coniva");            // Total documento
	$totaliva=mysql_result($rs_query,0,"monto_abono_coniva");          // Abono ingresado
	$operacion=mysql_result($rs_query,0,"operacion");
	$estado_pago=mysql_result($rs_query,0,"estado_pago");				
	$cod_factura=mysql_result($rs_query,0,"cod_factura");
	$cod_cliente=mysql_result($rs_query,0,"cod_cliente");
	$cod_formapago=mysql_result($rs_query,0,"cod_formapago");
	$cod_usuario=mysql_result($rs_query,0,"cod_usuario");
	$cod_vendedor=mysql_result($rs_query,0,"cod_vendedor");
	$observaciones=mysql_result($rs_query,0,"observaciones");
	$folio = mysql_result($rs_query,0,"folio_abono");
	
	if( $cod_formapago == 1 ) { $nom_fpago="Efectivo"; }
	if( $cod_formapago == 5 ) { $nom_fpago="Tarjeta Debito"; }
	if( $cod_formapago == 3 ) { $nom_fpago="Tarjeta de Credito"; }
	if( $cod_formapago == 2 ) { $nom_fpago="Cheque"; }
	if( $cod_formapago == 4 ) { $nom_fpago="Tarjeta G.Tiendas"; }
		
	if ( $operacion==3 or $operacion==4 or $operacion==13 or $operacion==14 or $operacion==111 or $operacion==112) {
		
		if($operacion==111){ //pago varias facturas
				$query_tmp =" SELECT monto_abono_coniva, monto_doc_coniva, saldo_impago ";
				$query_tmp.=" FROM pagos_saldos";
				$query_tmp.=" WHERE folio_abono = $folio and rut_cliente='$rut' and operacion = 111 ";
				$rs_tmp=mysql_query($query_tmp);		
					
				$totalabonado=mysql_result($rs_tmp,0,"monto_abono_coniva");   // Total abonado
				$totalpendiente=mysql_result($rs_tmp,0,"saldo_impago");	// Saldo pendiente
												
			
		}elseif($operacion==112){ //nota de credito
		
				$query_tmp =" SELECT tipodte,codvendedor, totaldoc, fecha,codfactura ";
				$query_tmp.=" FROM ncred";
				$query_tmp.=" WHERE numdocimpreso  =$numcred and tipodte = 61 ";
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
		
		}else{
				$query_tmp =" SELECT sum(monto_abono_coniva) as total_abonado, monto_doc_coniva ";
				$query_tmp.=" FROM pagos_saldos";
				$query_tmp.=" WHERE num_factura=$numdoc AND rut_cliente='$rut' ";
				$query_tmp.=" AND operacion <> 112 ";
				$query_tmp.=" GROUP BY num_factura";
				$rs_tmp=mysql_query($query_tmp);		
					
				$totalexento=mysql_result($rs_tmp,0,"total_abonado");			// Total abonado
				$totalneto=$totaldoc-$totalexento; 								// Saldo pendiente
				
				}
		

		if ( $operacion==3 or $operacion==4 ) { $tipodte=33; $nom_dte="Factura"; }
		if ( $operacion==111 ) { $tipodte=35; $nom_dte="Pago Facturas y Boletas"; }
		if ( $operacion==13 or $operacion==14 ) { $tipodte=34; $nom_dte="Boleta"; }
		if ( $operacion==112 ) { $tipodte=61; $nom_dte="Nota de Credito"; }
			
	} else {
		?><script>
			alert ( "Solo se pueden imprimir comprobantes de abono ..." );
			window.close();
		</script><?		
	}	
	
	//============================================================================================================================================
	//        PARA QUE NO APAREZCA LA VENTANA DE DIALOGO: "Evitar que esta pagina cree dialogos adicionales..."
	//============================================================================================================================================
	// 1. Ingresar url about:config en Firefox
	// 2. Crear "print.always_print_silent" como Nuevo>Boolean con valor true ( Para que imprima directamente a la impresora predeterminada )
	// 3. Crear "dom.successive_dialog_time_limit" como Nuevo>Entero con valor 0 ( Para que no muestre ventana emergente "Evitar que esta ..." )
	//============================================================================================================================================
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Impresion de Ticket</title>
		<link href="../estilos/tomapedido.css" type="text/css" rel="stylesheet">	
		<script language="javascript">
			function imprimir(copias) {
				contador=0;
				while (contador < 2) {
					window.print();
					contador=contador+1;
				}
				//window.close();
			}
		</script>
	</head>

<body onLoad="imprimir(<? echo $ncopias ?>)">
	<style type="text/css">

img{
	float:left;
}

body{
	font-family: "Times New Roman", Georgia, Serif;	
	font-size: x-small;
	
}
	
#contenedor{
	overflow: hidden;
	
}

#cabecera {
	border: 1px black;
	 width:100%;
	height:100px;
	overflow: hidden;
	
	
}

#logo{
	float:left;
	width:20%;
	height:50px;
	//border: 5px solid red;
	//background-color : red;
	display:inline;
}

#textoCabecera{
	display:inline;
	float:left;
	width:58%;
	height:90px;
	//border: 5px solid blue;
}

#folio{
	word-wrap: break-word;
	display:inline;
	float:right;
	width:14%;
	min-height:50px;
	border: 1px solid black;
	font-weight: bold;
	font-size: 18px;
	
}
	</style>

	<div id="contenedor">
		<div id="cabecera">
		  <div id= "logo">
			<img src="../img/AGAL2.JPG" height="50" width="110">
		  </div>
			  <div id="textoCabecera">
				<table width="100%" border="0">
					
					<tr>
					  <td colspan="2" align="center" valign="middle">================================</td>
					</tr>
					<tr>
					  <td colspan="2" align="center" valign="middle"><div><span class="ticket"> COMPROBANTE DE PAGO</span></div></td>
					  
					</tr>
					<tr>
					  <td colspan="2" align="center" valign="middle">================================</td>
					</tr>	
				</table>
				</div>
					<div id="folio">
					N°<?= $folio; ?>
					</div>
		
		</div>
		
		<table width="100%" border="0">
			<tr>
			  <td colspan="2" align="center" valign="middle"><? echo $RznSocialEmisor;?></td>
			</tr>
			<tr>
			  <td colspan="2" align="center" valign="middle"><? echo $GiroEmisor;?></td>
			</tr>
			<tr>
			  <td colspan="2" align="center" valign="middle"><? echo "RUT : ".$RUTdelEmisor;?></td>
			</tr>
			<tr>
			  <td colspan="2" align="center" valign="middle"><? echo $DireccionOrigen.", ".$ComunaOrigen.", ".$CiudadOrigenDoc;?></td>
			</tr>
			<tr></tr>
			<tr>
			  <td colspan="2" align="center" valign="middle">================================</td>
			</tr>
			<tr>
				<td width="50%" align="left">
					<div width="50%"><span class="ticket">FECHA: <? echo Date("d/m/Y") ?></span></div>
				</td>
				<td align="right">
					<div width="50%"><span class="ticket">HORA : <? echo Date("H:i:s"); ?></span></div>        
				</td>
			</tr>
			<tr>
			  <td colspan="2" align="center" valign="middle">================================</td>
			</tr>
		</table>
		</div>
		<table width="100%" border="0">
			<tr></tr>
			<tr>
				<td width="50%" align="left">RUT : <? echo $rut; ?></td>
			</tr>
			<tr>
				<td width="50%" align="left">CLIENTE : <? echo $rsocial; ?></td>
			</tr>
			<tr>
				<td width="50%" align="left">Tipo Documento : <? echo $nom_dte; ?></td>
			</tr>
			<tr>
				<td width="50%" align="left">Fecha del documento : <? echo $fecha; ?></td>
			</tr>
			<tr>
				<td width="50%" align="left">Fecha del Abono : <? echo $fecha_libro; ?></td>
			</tr>
			<tr>
				<td width="50%" align="left">Forma de Pago : <? echo $nom_fpago; ?></td>
			</tr>
			
			
			<? if ( $observaciones<>'' ) { ?>
				<tr>
					<td width="50%" align="left">Observaciones : <? echo $observaciones; ?></td>
				</tr>
			<? } ?>
		</table>
		
		<table width="100%" border="0">
			<tr>
			  <td colspan="7" align="center" valign="middle">================================</td>
			</tr>
			<tr>
			  <td colspan="7" align="center" valign="middle"><div><span class="ticket">DETALLE DE ABONOS REALIZADOS</span></div></td>
			</tr>
			<tr>
			  <td colspan="7" align="center" valign="middle">================================</td>
			</tr>
			
			<? 
			$mensaje = false;
			if($operacion==112){
					$sel_saldos =" SELECT fecha_de_ingreso, fecha_de_abono, monto_doc_coniva, monto_abono_coniva, saldo_impago,num_factura,num_ncred ";
					$sel_saldos.=" FROM pagos_saldos ";
					$sel_saldos.=" WHERE folio_abono=$folio AND rut_cliente = '$rut' AND operacion = 112 ";
					$sel_saldos.=" ORDER BY fecha_de_abono DESC ";
					$rs_query=mysql_query($sel_saldos);									
										
					$contador=0;
					while ( $contador < mysql_num_rows($rs_query) ) {
									
						$fecha=mysql_result($rs_query,$contador,"fecha_de_ingreso");
						$fecha_libro=mysql_result($rs_query,$contador,"fecha_de_abono");
						$saldo_impago=mysql_result($rs_query,$contador,"saldo_impago");
						$totaldoc=mysql_result($rs_query,$contador,"monto_doc_coniva");            // Total documento
						$totaliva=mysql_result($rs_query,$contador,"monto_abono_coniva");          // Abono ingresado
						$num_factura=mysql_result($rs_query,$contador,"num_factura");
						$num_ncred=mysql_result($rs_query,$contador,"num_ncred");
									
						if ( $contador==0 ) { ?>
							<tr>
								
								<td>NOTA CRED.</td>
								<td>FACT.</td>
								<td>INGRESO</td>
								<td>FECHA ABONO</td>
								<td>TOTAL</td>
								<td>ABONO</td>
								<td>PENDIENTE</td>
							</tr>
						<? } ?>	
						<tr>
							
							<td><? echo $num_ncred; ?></td>
							<td><? echo $num_factura; ?></td>
							<td><? echo $fecha; ?></td>
							<td><? echo $fecha_libro; ?></td>
							<td><? echo $totaldoc; ?></td>
							<td><? echo $totaliva; ?></td>
							<td><? echo $saldo_impago; ?></td>
						</tr>
											
						<? $contador=$contador+1; 
					}
				$mensaje = true;
			}
			if($operacion==111){
					$sel_saldos =" SELECT fecha_de_ingreso, fecha_de_abono, monto_doc_coniva, monto_abono_coniva, saldo_impago,num_factura ";
					$sel_saldos.=" FROM pagos_saldos ";
					$sel_saldos.=" WHERE folio_abono=$folio AND rut_cliente = '$rut' AND operacion <>111 AND operacion <> 112 ";
					$sel_saldos.=" ORDER BY fecha_de_abono DESC ";
					$rs_query=mysql_query($sel_saldos);									
										
					$contador=0;
					while ( $contador < mysql_num_rows($rs_query) ) {
									
						$fecha=mysql_result($rs_query,$contador,"fecha_de_ingreso");
						$fecha_libro=mysql_result($rs_query,$contador,"fecha_de_abono");
						$saldo_impago=mysql_result($rs_query,$contador,"saldo_impago");
						$totaldoc=mysql_result($rs_query,$contador,"monto_doc_coniva");            // Total documento
						$totaliva=mysql_result($rs_query,$contador,"monto_abono_coniva");          // Abono ingresado
						$num_factura=mysql_result($rs_query,$contador,"num_factura");
									
						if ( $contador==0 ) { ?>
							<tr>
								<td>&nbsp;</td>
								<td>FACT./BOLETA</td>
								<td>INGRESO</td>
								<td>FECHA ABONO</td>
								<td>TOTAL</td>
								<td>ABONO</td>
								<td>PENDIENTE</td>
							</tr>
						<? } ?>	
						<tr>
							<td>&nbsp;</td>
							<td><? echo $num_factura; ?></td>
							<td><? echo $fecha; ?></td>
							<td><? echo $fecha_libro; ?></td>
							<td><? echo $totaldoc; ?></td>
							<td><? echo $totaliva; ?></td>
							<td><? echo $saldo_impago; ?></td>
						</tr>
											
						<? $contador=$contador+1; 
					}
				
			}else{
					
			
					$sel_saldos =" SELECT fecha_de_ingreso, fecha_de_abono, monto_doc_coniva, monto_abono_coniva, saldo_impago ";
					$sel_saldos.=" FROM pagos_saldos ";
					$sel_saldos.=" WHERE num_factura=$numdoc AND rut_cliente = '$rut' ";
					$sel_saldos.=" AND operacion <> 112 ";
					$sel_saldos.=" ORDER BY fecha_de_abono DESC ";
					$rs_query=mysql_query($sel_saldos);									
										
					$contador=0;
					while ( $contador < mysql_num_rows($rs_query) ) {
									
						$fecha=mysql_result($rs_query,$contador,"fecha_de_ingreso");
						$fecha_libro=mysql_result($rs_query,$contador,"fecha_de_abono");
						$saldo_impago=mysql_result($rs_query,$contador,"saldo_impago");
						$totaldoc=mysql_result($rs_query,$contador,"monto_doc_coniva");            // Total documento
						$totaliva=mysql_result($rs_query,$contador,"monto_abono_coniva");          // Abono ingresado
						$totalabonado= $totaliva + $totalabonado;      								// Suma Abono ingresado
						$totalpendiente = $totaldoc - $totalabonado;
									
						if ( $contador==0 && $mensaje == false ) { ?>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>INGRESO</td>
								<td>FECHA ABONO</td>
								<td>TOTAL</td>
								<td>ABONO</td>
								<td>PENDIENTE</td>
							</tr>
						<? }elseif($mensaje == true && $contador==0 ){ ?>
								<tr>
						  <td colspan="7" align="center" valign="middle">================================</td>
						</tr>
						<tr>
						  <td colspan="7" align="center" valign="middle"><div><span class="ticket">Historial de Abonos</span></div></td>
						</tr>
						<tr>
						  <td colspan="7" align="center" valign="middle">================================</td>
						</tr>
								<?	}?>	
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
					}

				}
				?>	
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td colspan="3" align="left" valign="middle">==================================================================</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td><? echo $totaldoctotal; ?></td>
							<td><? echo $totalabonado; ?></td>
							<td><? echo $totalpendiente; ?></td>
							
						</tr>
		</table>
		
		<p style=\"page-break-after:always\"> </p> 
	
</body>
</html>