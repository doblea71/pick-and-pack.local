<? 
	include ("../conectar.php");	

	$fechahoy=date("d/m/Y");
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$folionuevo=$_GET["folionuevo"];

	$query="SELECT * FROM facturas WHERE codfactura=$registro AND borrado=0 ";
	$rs_query=mysql_query($query);
	if ( mysql_num_rows($rs_query) > 0 ) {	
		$tipodte=mysql_result($rs_query,0,"tipodte");
		$boleta=mysql_result($rs_query,0,"boleta");
		
		if ( $tipodte<>35 ) {
			?><script language="javascript">
				alert("El documento no es boleta...");
				window.close();
			</script><?
		} 
	
	}
	
?>
<html>
	<head>
		<title>Cambia folio a boleta</title>
		<script>
			
			function cambiaf() {
				var folioactual=document.getElementById("folioactual").value;
				var folionuevo=document.getElementById("folionuevo").value;
				var registro=document.getElementById("registro").value;
				if ( folionuevo>0 && folionuevo!=folioactual ) {
					miPopup = window.open("../xml_dte/cambia_folio.php?folionuevo="+folionuevo+"&folioactual="+folioactual+"&registro="+registro,"frame_datos","width=700,height=80,scrollbars=yes");
				} else {
					alert("Ingrese el nuevo folio...");
					inicio();
				}	
			}			
			
			function consultaf() {
				var folioactual=document.getElementById("folioactual").value;
				var folionuevo=document.getElementById("folionuevo").value;
				var registro=document.getElementById("registro").value;
				if ( folionuevo>0 && folionuevo!=folioactual ) {
					//miPopup = window.open("../xml_dte/consulta_folio.php?folionuevo="+folionuevo+"&folioactual="+folioactual+"&registro="+registro,"miwin","width=700,height=80,scrollbars=yes");
					miPopup = window.open("../xml_dte/consulta_folio.php?folionuevo="+folionuevo+"&folioactual="+folioactual+"&registro="+registro,"frame_datos","width=700,height=80,scrollbars=yes");
				} else {
					alert("Ingrese el nuevo folio...");
					inicio();
				}	
			}	
			
			function inicio() {
				document.getElementById("folionuevo").focus();
			}	
			
			function salir_cambia() {
				window.close();
			}		

		</script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css"></style>
	</head>
	<body onload=inicio() >
		<form id="formulario" name="formulario" method="post" action="" >
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 >
				<tr>
					<td width="7%">&nbsp;</td>
					<td width="17%">                    
					<td width="38%">                    
					<td width="25%">
					<td width="13%">&nbsp;</td>
			    </tr>
				<tr>
					<td>&nbsp;</td>
					<td align="right">Folio actual</td>
					<td align="right" valign="middle">
						<input id="folioactual" readonly type="text" class="cajaPequena" name="folioactual" value="<? echo $boleta; ?>" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
			    <td align="right"><input type="button" id="cambia_num_fac" width="100" height="22" value="Cambia folio" onClick="cambiaf();" /></td>
					<td>&nbsp;</td>
			    </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Folio nuevo</td>
					<td align="right">
						<input id="folionuevo" type="text" class="cajaPequena" name="folionuevo" maxlength="15" value="<? echo $folionuevo; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
					<td align="right"><input type="button" id="cambia_num_fac" width="100" height="22" value="Consulta folio" onClick="consultaf();" /></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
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
					<td align="right"><input type="button" id="salir" width="100" height="22" value="Salir" onClick="salir_cambia();" /></td>
					<td>&nbsp;</td>
				</tr>
			</table>
			<input id="registro" name="registro" value="<?php echo $registro ?>" type="hidden">
		</form>
		<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
