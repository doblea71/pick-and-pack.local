<?php 
	header('Content-type: text/html; charset=utf-8');
    include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];	
	
	$accion="alta";
	$rut='';		
	$fecha=date("Y-m-01");
	$fecha_libro=date("Y-m-d");
	$rsocial='';		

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
				
		function inicio(accion) {
			if ( accion=="alta" ) {
				document.getElementById("arut").focus();
				document.getElementById("arut").select();
			}	
		}			
		
		</script>
	</head>
	<body onload=inicio("<? echo $accion; ?>") >
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<div id="tituloForm" class="header">CONSULTA DE DOCUMENTOS IMPAGOS</div>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="genera_cobranza.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td>&nbsp;</td>
								  <td colspan="2">&nbsp;</td>
								  <td colspan="3" valign="middle">&nbsp;</td>
								  <td align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
								  <td width="90">&nbsp;</td>
									<td colspan="2">Documentos con Saldo</td>
									<td colspan="3">
										<select id="tipodoc" name="tipodoc" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=1 >Facturas y Boletas impagas</option>
											<option value=2 >Facturas impagas</option>
											<option value=3 >Boletas impagas</option>
										</select>
									</td>
									<td width="81" align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td colspan="2">Fecha inicio</td>
									<td colspan="3" valign="middle"><input NAME="fecha_ini" type="text" value='<?php echo $fecha;?>' class="cajaPequena" id="fecha_ini" size="10" maxlength="10" readonly> <img src="../img/calendario.png" name="Image2" width="16" height="16" border="0" align="absmiddle" id="Image2" >
									<script type="text/javascript">
										Calendar.setup(
											{
											inputField : "fecha_ini",
											ifFormat   : "%Y-%m-%d",
											button     : "Image2"
											}
										);
									</script></td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td colspan="2">Fecha Fin</td>
									<td colspan="3" valign="middle"><input NAME="fecha_fin" type="text" value='<?php echo $fecha_libro;?>' class="cajaPequena" id="fecha_fin" size="10" maxlength="10" readonly> <img src="../img/calendario.png" name="Image3" width="16" height="16" border="0" align="absmiddle" id="Image3" >
									<script type="text/javascript">
										Calendar.setup(
											{
											inputField : "fecha_fin",
											ifFormat   : "%Y-%m-%d",
											button     : "Image3"
											}
										);
									</script></td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td width="90">&nbsp;</td>
									<td colspan="2">Resumen del informe</td>
									<td colspan="3">
										<select id="totales" name="totales" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=1 >Totales por cliente</option>
											<option value=2 >Detalle por cliente</option>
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
								  <td width="90" valign="middle">&nbsp;</td>
									<td height="29" colspan="2" valign="middle">RAZON SOCIAL</td>
									<td colspan="3">
										<input name="rsocial" id="rsocial" value="<?php echo $rsocial?>" maxlength="100" class="cajaGrande" type="text" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
							</table>
							
						</div>
						<div id="botonBusqueda">
							<input type="button" class="botones" id="genera" width="100" height="33" value="Genera consulta en excel" onClick="validayguarda();" onMouseOver="style.cursor=cursor" />
							<input type="button" class="salir" id="salir" width="100" height="33" value="Salir" onClick="window.close();" onMouseOver="style.cursor=cursor" />
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="registro" name="registro" value="<?php echo $registro ?>" type="hidden">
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
