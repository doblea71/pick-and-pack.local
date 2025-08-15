<?php
	include ("../conectar.php"); 
?>	
<html>
	<head>
		<title>Ingresar texto</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script>
			var cursor;
			cursor='pointer';

			function inicio() {
				document.getElementById("textoglosa").focus();
				document.getElementById("textoglosa").value='';
			}

			function guardarglosa() {
				opener.document.getElementById("glosatexto").value=document.getElementById("textoglosa").value;
				window.close();
			}
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div class="header" id="tituloForm2" >INGRESE TEXTO DE LA GLOSA</div>
		<form name="form1" id="form1" method="post" action="guardarglosa();" target="frame_datos" onSubmit="guardarglosa();">
			<div id="frmBusqueda2" align="center">
				<div align="center">
					<table width="95%" height="65" align="center" class="fuente8">
						<tr>
							<td width="6%" height="31">&nbsp;</td>
							<td width="14%"><b>INGRESE TEXTO</b></td>
							<td width="37%">
								<input id="textoglosa" name="textoglosa" type="text" class="cajaGrande" maxlength="55" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
							<td width="6%">&nbsp;</td>
							<td width="15%">
								<input type="button" id="cerrar" value="Cerrar"  onClick="window.close()" onMouseOver="style.cursor=cursor" />
							</td>
							<td width="22%">
								<input type="button" id="cerrar" value="Guardar"  onClick="guardarglosa()" onMouseOver="style.cursor=cursor" />
							</td>
						</tr>					
				    </table>
				</div>
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
			</div>
		</form>
	</body>
</html>
