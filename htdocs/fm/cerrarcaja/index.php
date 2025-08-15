<?php

	include ("../conectar.php");
	include ("../funciones/fechas.php");

	$uj=$_GET["uj"];
	if ( isset($uj) ) { 
		include ( "../usj.php" );
	}	
	
	$fechainicio=$_GET["fechainicio"];
	if (!isset($fechainicio)) {
		$fechainicio=date("Y-m-d");
	}	
	
	$local=$_GET["local"];
	if ( !isset($local) or $local==0 ) {
		$local=$local_user;
	}
	
	if ( $local=='' ) {
		?><script>
			location.href="../../logofm.php";
		</script><?php
	}	
		
?>
<html>
	<head>
		<title>Caja diaria</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script language="javascript">
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function inicio() {
//			contador=0;
//			while (contador < 1) {
//				window.print();
//				contador=contador+1;
//			}
//			window.close();
		}
		
		function buscar() {
			fechainicio=document.getElementById("fechainicio").value;
			local=document.getElementById("local").value;
			location.href = "../../fm.php?p=97&fechainicio="+fechainicio+"&local="+local;
		}
		
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
					<div id="tituloForm" class="header">BUSCAR UNA FECHA DE CIERRE DE CAJA</div>
					<div id="frmBusquedaCC">
				  <form id="formulario" name="formulario" method="post" action="index.php" target="frame_rejilla">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>					
								<tr>
									<td width="16%" height="60" align="left" valign="middle">FECHA DE CIERRE</td>
									<td width="22%" align="left" valign="middle">
										<input readonly id="fechainicio" type="text" class="cajaPequena" NAME="fechainicio" maxlength="10" value="<? echo $fechainicio?>" >
										<img src="../img/calendario.png" name="Image1" width="16" height="16" border="0" id="Image1" title="Calendario" onMouseOver="this.style.cursor='pointer'">
								  <script type="text/javascript">
											Calendar.setup(
											  {
												inputField : "fechainicio",
												ifFormat   : "%Y-%m-%d",
												button     : "Image1"
											  }
											);
										</script>	</td>
									<td width="6%">LOCAL</td>
									<td width="32%">
                                   		<select id="local" class="cajaMediana" name="local" >
											<?php
											$busca_bodega = " SELECT * FROM locales_usuarios ";
											$busca_bodega.= " LEFT JOIN locales ON locales_usuarios.local=locales.codlocal ";
											$busca_bodega.= " WHERE locales_usuarios.usuario=$uj AND locales.borrado=0 ";
											$rs_bodega=mysql_query($busca_bodega);
											$contador_sel=0;
											while ( $contador_sel < mysql_num_rows($rs_bodega) ) {  ?>
												<option value="<?php echo mysql_result($rs_bodega,$contador_sel,"local"); ?>" <?php if ( mysql_result($rs_bodega,$contador_sel,"local")==$local ) { echo "selected"; } ?> ><?php echo "(".mysql_result($rs_bodega,$contador_sel,"local").") ".mysql_result($rs_bodega,$contador_sel,"nombre"); ?></option>
												<? $contador_sel++;
											} ?>									  
										</select> 
                                    </td>
									<td width="24%" align="left" valign="middle">
                                    	<div id="botonBusquedaBC">
                                    	  <input type="button" id="buscarc" onClick="buscar()" value="Buscar Cierre de Caja" onFocus"javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />

                                        
                                      </div>
                                    </td>
								</tr>
							</table>
							<input type="hidden" id="cadena_busqueda" name="cadena_busqueda">
						</form>
					</div>
					<div id="lineaResultado">
						<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="50%" align="left"></td>
								<td width="50%" align="right"></td>
							</tr>	
						</table>
					</div>
					<div id="cabeceraResultadoCC" class="header">DETALLES DE CIERRE DE CAJA</div>
					<br>
					<div id="lineaResultadoCC">

						<table class="fuente8" width="95%" cellspacing=0 cellpadding=3 border=0>
							<tr>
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
							<?	
							$llena_caja_inicio = " SELECT * FROM caja WHERE local=$local AND fecha='$fechainicio' ";
							$rs_caja_inicio=mysql_query($llena_caja_inicio);					  
							
							$monto_inicio=0;
							if ( 0 < mysql_num_rows($rs_caja_inicio) ) { 						
								$monto_inicio=mysql_result($rs_caja_inicio,0,"monto_inicio"); 
							} else {
								$monto_inicio=0;
							} ?>	
							
							<tr>
  							    <td>&nbsp;</td>                            
								<td>INICIO CAJA</td>
								<td colspan="2">TOTAL EFECTIVO</td>
								<td align="right">$ <? echo number_format($monto_inicio,0,",","."); ?></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr> 
							<?	
							
							$llena_caja = " SELECT codformapagof, fp.nombrefp, sum(totalfactura) as total "; 
							$llena_caja.= " FROM facturas f ";
							$llena_caja.= " LEFT JOIN formapago fp ON f.codformapagof=fp.codformapago "; 
							$llena_caja.= " WHERE boleta>0 AND numfacturaimpresa=0 ";
							//$llena_caja.= " AND estado=2 AND f.local=$local";
							$llena_caja.= " AND f.local=$local";
							$llena_caja.= " AND f.fecha='$fechainicio'";
							$llena_caja.= " group by codformapagof ";
							$rs_caja=mysql_query($llena_caja);					  
							
							$totalboletas=0;
							$contador=0;
							while ( $contador < mysql_num_rows($rs_caja) ) { 
								$nombrefp=mysql_result($rs_caja,$contador,"nombrefp");		
								$total=mysql_result($rs_caja,$contador,"total"); ?>		
								<tr>
								  <td>&nbsp;</td>                            
								  <td><? if ( $contador==0 ) { echo "BOLETAS"; } ?></td>
								  <td colspan="2"><? echo $nombrefp; ?></td>
								  <td align="right">$ <? echo number_format($total,0,",","."); ?></td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								</tr> <?
								$totalboletas=$totalboletas+$total;
								$contador++;
							} 		
							?>
							<tr>
							  <td>&nbsp;</td>                            
							  <td>&nbsp;</td>
							  <td colspan="2">TOTAL BOLETAS</td>
							  <td align="right">$ <? echo number_format($totalboletas,0,",","."); ?></td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							</tr> 						  
							<tr>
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
						  
							<?	
							$llena_caja = " SELECT codformapagof, fp.nombrefp, sum(totalfactura) as total "; 
							$llena_caja.= " FROM facturas f ";
							$llena_caja.= " LEFT JOIN formapago fp ON f.codformapagof=fp.codformapago "; 
							$llena_caja.= " WHERE boleta=0 AND numfacturaimpresa>0";
							//$llena_caja.= " AND estado=2 AND f.local=$local";
							$llena_caja.= " AND f.local=$local";
							$llena_caja.= " AND f.fecha='$fechainicio'";
							$llena_caja.= " group by codformapagof ";
							$rs_caja=mysql_query($llena_caja);					  
							
							$total_facturas=0;
							$contador=0;
							while ( $contador < mysql_num_rows($rs_caja) ) { 
								$nombrefp=mysql_result($rs_caja,$contador,"nombrefp");		
								$total=mysql_result($rs_caja,$contador,"total"); ?>		
								<tr>
								  <td>&nbsp;</td>                            
								  <td><? if ( $contador==0 ) { echo "FACTURAS"; } ?></td>
								  <td colspan="2"><? echo $nombrefp; ?></td>
								  <td align="right">$ <? echo number_format($total,0,",","."); ?></td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								</tr> <?
								$total_facturas=$total_facturas+$total;
								$contador++;
							} 		
							//=========================================================================
							// BUSCA NOTAS DE CREDITO
							//=========================================================================
							$llena_notac = " SELECT sum(nc.totaldoc) as total_ncred "; 
							$llena_notac.= " FROM ncred nc ";
							$llena_notac.= " WHERE nc.boleta=0 AND nc.numdocimpreso>0";
							//$llena_notac.= " AND estado=2 AND f.local=$local";
							$llena_notac.= " AND nc.local=$local";
							$llena_notac.= " AND nc.fecha='$fechainicio'";
							$rs_notac=mysql_query($llena_notac);					  

							if ( 0 < mysql_num_rows($rs_notac) ) { 
								$total_ncred=mysql_result($rs_notac,0,"total_ncred");	
								?>
								<tr>
								  <td>&nbsp;</td>                            
								  <td>&nbsp;</td>
								  <td colspan="2">TOTAL NOTAS DE CREDITO</td>
								  <td align="right">$ <? echo number_format($total_ncred,0,",","."); ?></td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								</tr> 
								<?
							}
							
							?>
							<tr>
							  <td>&nbsp;</td>                            
							  <td>&nbsp;</td>
							  <td colspan="2">TOTAL FACTURAS</td>
							  <td align="right">$ <? echo number_format($totalboletas-$total_ncred,0,",","."); ?></td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							</tr> 						  						  
	
							<tr>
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
						  
							<?	
							$llena_caja = " SELECT codformapagof, fp.nombrefp, sum(totalfactura) as total "; 
							$llena_caja.= " FROM facturas f ";
							$llena_caja.= " LEFT JOIN formapago fp ON f.codformapagof=fp.codformapago "; 
							$llena_caja.= " WHERE ( ( numfacturaimpresa>0 AND boleta=0 ) OR ( numfacturaimpresa=0 AND boleta>0 ) ) ";
							//$llena_caja.= " AND estado=2 AND f.local=$local";
							$llena_caja.= " AND f.local=$local";
							$llena_caja.= " AND f.fecha='$fechainicio'";
							$llena_caja.= " group by codformapagof ";
							$rs_caja=mysql_query($llena_caja);					  
							
							$total_facturas2=0;
							$contador=0;
							while ( $contador < mysql_num_rows($rs_caja) ) { 
								$nombrefp=mysql_result($rs_caja,$contador,"nombrefp");		
								$total=mysql_result($rs_caja,$contador,"total"); ?>		
								<tr>
								  <td>&nbsp;</td>                            
								  <td><? if ( $contador==0 ) { echo "TOTAL"; } ?></td>
								  <td colspan="2"><? echo $nombrefp; ?></td>
								  <td align="right">$ <? echo number_format($total,0,",","."); ?></td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								</tr> <?
								$total_facturas2=$total_facturas2+$total;
								$contador++;
							} 		
							?>
								<tr>
								  <td>&nbsp;</td>                            
								  <td>&nbsp;</td>
								  <td colspan="2">TOTAL NOTAS DE CREDITO</td>
								  <td align="right">$ <? echo number_format($total_ncred,0,",","."); ?></td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								</tr> 							
						    <tr>
							      <td>&nbsp;</td>
							      <td>&nbsp;</td>
							      <td colspan="2">&nbsp;</td>
							      <td align="right">&nbsp;</td>
							      <td>&nbsp;</td>
							      <td>&nbsp;</td>
							      <td>&nbsp;</td>
							      <td>&nbsp;</td>
							      <td>&nbsp;</td>
							      <td>&nbsp;</td>
					      </tr>
						    <tr>
							  <td>&nbsp;</td>                            
							  <td>&nbsp;</td>
							  <td colspan="2">TOTAL NETO</td>
							  <td align="right">
							  $ <?
							  		$totasiniva=(($totalboletas+$total_facturas-$total_ncred+$monto_inicio)*1)/(1+(19/100));
									echo number_format($totasiniva,0,",",".");
							  ?>
							  </td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							</tr> 						  						  
							<tr>
							  <td>                            
							  </td>                            
							  <td>&nbsp;</td>
							  <td colspan="2">IVA ( 19% )</td>
							  <td align="right">
							  $ <?
							  		$totiva=$totalboletas+$total_facturas+$monto_inicio-$totasiniva;
									echo number_format($totiva,0,",",".");
							  ?>							  
							  </td>
							  <td></td>
							  <td>&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
						  </tr>
							<tr>
							  <td>                            
							  </td>                            
							  <td>&nbsp;</td>
							  <td colspan="2">TOTAL TOTAL</td>
							  <td align="right">$ <? echo number_format($totalboletas+$total_facturas-$total_ncred+$monto_inicio,0,",","."); ?></td>
							  <td></td>
							  <td>&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
						  </tr>
							<tr>
							  <td>                            
							  </td>                            
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td></td>
							  <td>&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
						  </tr>
							<tr>
							  <td>                            
							  </td>                            
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td></td>
							  <td>&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td align="right">&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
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
								  
							  
						</table>
					
					
					

					</div>
				</div>			
			</div>			
		</div>
	</body>
</html>
