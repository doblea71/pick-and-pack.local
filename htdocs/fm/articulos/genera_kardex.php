<? 
	include ("../conectar.php");	

	$fechainicio=date("Y-m-01");
	$fechahoy=date("Y-m-d");
	$periodo=date("Y").'-'.date("m");
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
?>
<html>
	<head>
		<title>Genera Kardex</title>
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script>
			
			function genera_kardex(id_registro) {
				var fechainicio=document.getElementById("fechaini").value;
				var fechafin=document.getElementById("fechafin").value;
				window.close();
				window.open("consulta_kardex.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&id_registro="+id_registro, "miwin","width=50,height=50,scrollbars=yes");
			}			
			
			function salir_cambia() {
				window.close();
			}		

		</script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css"></style>
	</head>
	<body>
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
					<td align="right">Fecha Inicio</td>
					<td align="right" valign="middle">
						<input id="fechaini" type="text" class="cajaPequena" name="fechaini" value="<? echo $fechainicio; ?>" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'">
						<script type="text/javascript">
							Calendar.setup(
								{
									inputField : "fechaini",
									ifFormat   : "%Y/%m/%d",
									button     : "Image1"
								}
							);
						</script>
					</td>
			    <td align="right"><input type="button" id="cambia_num_fac" width="100" height="22" value="Genera Kardex" onClick="genera_kardex(<? echo $registro; ?>);" /></td>
					<td>&nbsp;</td>
			    </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td align="right">Fecha Termino</td>
					<td align="right">
						<input id="fechafin" type="text" class="cajaPequena" name="fechafin" maxlength="15" value="<? echo $fechahoy; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						<img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'">
						<script type="text/javascript">
							Calendar.setup(
								{
									inputField : "fechafin",
									ifFormat   : "%Y/%m/%d",
									button     : "Image2"
								}
							);
						</script>
					</td>
					<td align="right"><input type="button" id="salir" width="100" height="22" value="Salir" onClick="salir_cambia();" /></td>
					<td>&nbsp;</td>
			  </tr>
				<tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
			    </tr>
			</table>
	</form>
		<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
