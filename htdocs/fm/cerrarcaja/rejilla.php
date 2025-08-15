<?php
	include ("../conectar.php");
	include ("../funciones/fechas.php");

	$fechainicio=$_POST["fechainicio"];
	if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }

	$codformapagop=99;
	
	$cadena_busqueda=$_POST["cadena_busqueda"];
	$codigoc=$_POST["codigoc"];

	$sel_facturas = " SELECT max(c.codfactura) as maximo, min(c.codfactura) as minimo, ";
	$sel_facturas.= " sum(totalfactura) as totalfac ";
	$sel_facturas.= " FROM cobros c ";
	$sel_facturas.= " INNER JOIN facturas ON c.codfactura=facturas.codfactura ";
	$sel_facturas.= " WHERE c.fecha='$fechainicio' AND c.codformapago<>'$codformapagop' ";
	$rs_facturas=mysql_query($sel_facturas);

	if ( 0<mysql_num_rows($rs_facturas) ) {
		$minimo=mysql_result($rs_facturas,0,"minimo");
		$maximo=mysql_result($rs_facturas,0,"maximo");
		$total=mysql_result($rs_facturas,0,"totalfac");
	} else {
		$minimo=0;
		$maximo=0;
		$total=0;
	}
	$neto=$total/(1+($ivaimp/100));
	$iva=$total-$neto;

	$sel_cobros = " SELECT sum(importe) as suma, cobros.codformapago ";
	$sel_cobros.= " FROM cobros ";
	$sel_cobros.= " WHERE fecha='$fechainicio' ";
	$sel_cobros.= " GROUP BY cobros.codformapago ";
	$sel_cobros.= " ORDER BY cobros.codformapago ASC";
	$rs_cobros=mysql_query($sel_cobros);
?>
<html>
	<head>
		<title>Cierre Caja</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">	
		<script>
		
		var cursor;
		if (document.all) {
		// Esta utilizando EXPLORER
		cursor='hand';
		} else {
		// Esta utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function imprimir(fechainicio,codigoc,minimo,maximo,neto,iva,total,contado) {
			tboletas=document.getElementById("ctboletas").value;
			tfacturas=document.getElementById("ctfacturas").value;
			tclientes=document.getElementById("ctclientes").value;
			location.href="../fpdf/cerrarcaja_html.php?fechainicio="+fechainicio+"&codigoc="+codigoc+"&maximo="+maximo+"&neto="+neto+"&iva="+iva+"&total="+total+"&contado="+contado+"&tboletas="+tboletas+"&tfacturas="+tfacturas+"&tclientes="+tclientes;	
		}
	
		</script>
	</head>

	<body Scroll="NO">	
		<div id="pagina">
			<div id="zonaContenidoCC">
					<form id="formulario" name="formulario" method="post" action="rejilla.php" target="frame_rejilla">
						<table class="fuente8" width="90%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="1%" align="right" >&nbsp;</td>
								<td width="25%" height="28" >Cierre de Caja al:</td>
								<td width="3%" ><? echo implota($fechainicio)?></td>
								<td width="4%" >&nbsp;</td>
								<td width="4%" >&nbsp;</td>
								<td width="9%" >&nbsp;</td>
								<td width="12%" >&nbsp;</td>
								<td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td height="29">Pedidos desde el</td>
								<td align="left"><? echo $minimo?></td>
								<td colspan="2">hasta</td>
								<td align="left"><? echo $maximo?></td>
								<td>&nbsp;</td>
                                <td colspan="5" align="right">
									<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir('<? echo $fechainicio?>','<? echo $codigoc?>','<? echo $minimo?>','<? echo $maximo?>','<? echo $neto?>','<? echo $iva?>','<? echo $total?>','<? echo $contado?>')" onMouseOver="style.cursor=cursor" >
								</td>
                            </tr>
							<tr>
								<td>&nbsp;</td>
								<td height="18">&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
							</tr>
							<tr>
								<td>                    
								<td>Neto
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td align="right"><? echo $simbolomoneda; ?></td>
								<td align="right"><? echo number_format($neto,0,",",".");?></td>
							  <td></td>
							  <td width="17%">Total Boletas</td>
								<td width="3%" align="right"><? echo $simbolomoneda; ?></td>
								<td width="7%" align="right">
                                <?
									$sel_bol = " SELECT sum(totalfactura) as suma, codformapagof, fecha ";
									$sel_bol.= " FROM facturas ";
									$sel_bol.= " WHERE numfacturaimpresa=0 and observacion='boleta' and codformapagof<>'$codformapagop' and fecha='$fechainicio'";
									$sel_bol.= " GROUP BY observacion ";
									$rs_bol=mysql_query($sel_bol);
									if (mysql_num_rows($rs_bol) > 0 ) {
										$tboletas=mysql_result($rs_bol,0,"suma");									
										echo number_format($tboletas,0,",","."); 
									}
								?>
									<input id="ctboletas" name="ctboletas" value="<? echo $tboletas?>" type="hidden">		
                                </td>
							  <td width="6%">&nbsp;</td>
								<td width="9%">&nbsp;</td>
							</tr>
							<tr>
								<td>                    
								<td><? echo $ivaimp?> % IVA
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td align="right"><? echo $simbolomoneda ?></td>
								<td align="right"><? echo number_format($iva,0,",",".")?> </td>
								<td align="right" valign="middle">&nbsp;</td>
								<td align="left" valign="middle">Total Facturas</td>
								<td align="right" valign="middle"><? echo $simbolomoneda ?></td>
								<td align="right" valign="middle">
                                <?
									$sel_bol = " SELECT totalfactura, codformapagof, fecha ";
									$sel_bol.= " FROM facturas ";
									$sel_bol.= " WHERE numfacturaimpresa>0 and fecha='$fechainicio' ";
									$rs_bol=mysql_query($sel_bol);
									if (mysql_num_rows($rs_bol) > 0 ) {
									
										$contador=0;
										$tfacturas=0;
										while ( $contador < mysql_num_rows($rs_bol) ) {
											$tfacturas=$tfacturas+mysql_result($rs_bol,$contador,"totalfactura");
											$contador=$contador+1;								
										}									
										echo number_format($tfacturas,0,",","."); 
									}
								?>				
									<input id="ctfacturas" name="ctfacturas" value="<? echo $tfacturas?>" type="hidden">		
                                </td>
								<td align="right" valign="middle">&nbsp;</td>
								<td align="right" valign="middle">&nbsp;</td>
                                
							</tr>
							<tr>
								<td>                            
								  <td>Total                                                         
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td align="right"><? echo $simbolomoneda ?></td>
								  <td align="right"><? echo number_format($total,0,",",".");?></td>
								  <td align="right" valign="middle">&nbsp;</td>
								  <td align="left" valign="middle"> <? if ( $codigoc=="CHEN2010" ) { echo "Total Clientes "; } ?></td>
								  <td align="right" valign="middle"><? if ( $codigoc=="CHEN2010" ) { echo $simbolomoneda; } ?></td>
								  <td align="right" valign="middle">
                                <?
									$sel_bol = " SELECT totalfactura, codformapagof, fecha ";
									$sel_bol.= " FROM facturas ";
									$sel_bol.= " WHERE numfacturaimpresa=0 and codformapagof='$codformapagop' ";
									$sel_bol.= " and fecha='$fechainicio' and borrado=0";
									$rs_bol=mysql_query($sel_bol);
									if (mysql_num_rows($rs_bol) > 0 ) {
										$contador=0;
										$tclientes=0;
										while ( $contador < mysql_num_rows($rs_bol) ) {
											$tclientes=$tclientes+mysql_result($rs_bol,$contador,"totalfactura");
											$contador=$contador+1;								
										}
										if ( $codigoc=="CHEN2010" ) {
											echo number_format($tclientes,0,",","."); 
										}
									} ?>							
									<input id="ctclientes" name="ctclientes" value="<? echo $tclientes?>" type="hidden">		
                              </td>
							  <td align="right" valign="middle">&nbsp;</td>
							  <td align="right" valign="middle">&nbsp;</td>
				          </tr>
							<tr>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td align="right" valign="middle">&nbsp;</td>
								<td align="right" valign="middle">&nbsp;</td>
								<td align="right" valign="middle">&nbsp;</td>
								<td align="right" valign="middle">&nbsp;</td>
								<td align="right" valign="middle">&nbsp;</td>
								<td align="right" valign="middle">&nbsp;</td>
							</tr>				  
								  
							<? $contador=0;
							while ( $contador < mysql_num_rows($rs_cobros) ) { 
								$suma=mysql_result($rs_cobros,$contador,"suma"); 
								$codformapago=mysql_result($rs_cobros,$contador,"codformapago"); 
								if ( $codformapago==1 ) { $nombrefp="Efectivo"; }
								if ( $codformapago==2 ) { $nombrefp="Cheque"; }
								if ( $codformapago==3 ) { $nombrefp="Tarjeta de Credito"; }
								if ( $codformapago==4 ) { $nombrefp="Tarjeta Grandes Tiendas"; }
								if ( $codformapago==5 ) { $nombrefp="Tarjeta Debito"; }
							
								if ( $codformapagop<>$codformapago ) { ?>
									<tr>
										<td>&nbsp;</td>
										<td>Total <? echo $nombrefp ?></td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
										<td align="right"><? echo $simbolomoneda ?></td>
										<td align="right"><? echo number_format($suma,0,",",".")?> </td>
										<td align="right" valign="middle">&nbsp;</td>
										<td align="right" valign="middle">&nbsp;</td>
										<td align="right" valign="middle">&nbsp;</td>
										<td align="right" valign="middle">&nbsp;</td>
										<td align="right" valign="middle">&nbsp;</td>
										<td align="right" valign="middle">&nbsp;</td>
									</tr>
								<? }
							  $contador=$contador+1;
							} ?>
							  
						</table>
					</form>	
				
			</div>
		</div>
	</body>
</html>
