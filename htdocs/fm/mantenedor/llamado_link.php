<?php 
    include ("../conectar.php"); 

	//================================================
	//    RECIBE LOS PARAMETROS BASICOS
	//    ID DE LA TABLA
	//    EL CODIGO DEL REGISTRO INDICE DE LA TABLA
	//================================================
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos_mantenedor.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				//  utilizando EXPLORER
				cursor='hand';
			} else {
				//  utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}

			function Aceptar() {
				window.close(); 
			}		
			
			function Cancelar() {
				window.close(); 
			}
		
		</script>
	</head>
	<body>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<div id="tituloForm" class="header">LLAMADO DESDE LINK</div> 
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guarda_ror.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="3%">&nbsp;</td>
									<td width="9%">&nbsp;</td>
									<td width="40%">&nbsp;</td>
									<td width="8%" align="left" valign="top">&nbsp;</td>
									<td width="34%" align="left" valign="top">&nbsp;</td>
									<td width="6%" align="left" valign="top"></td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td align="left" valign="bottom"></td>
									<td align="left" valign="bottom"></td>
									<td align="left" valign="bottom">&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td><? echo $idtabla;?></td>
									<td>&nbsp;</td>
									<td align="left" valign="bottom"></td>
									<td align="left" valign="bottom"></td>
									<td align="left" valign="bottom">&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td><? echo $registro;?></td>
									<td>&nbsp;</td>
								  <td align="left" valign="bottom"></td>
								  <td align="left" valign="bottom"></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td align="left" valign="bottom"></td>
								  <td align="left" valign="bottom"></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td align="left" valign="bottom"></td>
								  <td align="left" valign="bottom"></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
							</table>
							
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="3%">&nbsp;</td>
									<td width="9%">&nbsp;</td>
									<td width="87%" align="right" valign="top">
										<input type="button" name="acepbot"  id="acepbot" onClick="Aceptar();" onMouseOver="style.cursor=cursor" value="Aceptar" width="100" height="22" />
										<input type="button" name="canbot"  id="canbot" onClick="window.close();" onMouseOver="style.cursor=cursor" value="Cancelar" width="100" height="22" />
									</td>
									<td width="1%" align="left" valign="top"></td>
								</tr>
							</table>							
						
							<div id="lineaResultadoDumy">
								<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
									<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
								</iframe>
							</div>					  
						</form>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>
