<?php
	header('Content-Type: text/html; charset=UTF-8');
	$idtabla=$_GET["idtabla"];	$registro=$_GET["registro"];	$id_usuario=$_GET["id_usuario"];
?>	
<html>
	<head>
		<title>Ingresar texto</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script>
			var cursor;
			cursor='pointer';
			function inicio() {			}
			function resta_stock() {				document.getElementById("parametro").value='resta';				document.form1.submit();			}						function suma_stock() {				document.getElementById("parametro").value='suma';				registro=document.getElementById("registro").value;				idtabla=document.getElementById("idtabla").value;				document.form1.submit();			}
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div class="header" id="tituloForm2" >ACTUALIZAR STOCK</div>
		<form name="form1" id="form1" method="post" action="actualiza_stock.php" target="frame_datos" >
			<div id="frmBusqueda2" align="center">
				<div align="center">
					<table align="center" class="fuente8">
						<tr><td>&nbsp;</td></tr>						<tr><td>&nbsp;</td></tr>						<tr><td>&nbsp;</td></tr>
						<tr>
							<td>&nbsp;</td>
							<td>
								<input type="button" id="cerrar" value="RESTAR STOCK"  onClick="resta_stock()" onMouseOver="style.cursor=cursor" />
							</td>							<td>&nbsp;</td>							<td>&nbsp;</td>							<td>&nbsp;</td>							<td>&nbsp;</td>							<td>&nbsp;</td>
							<td>
								<input type="button" id="cerrar" value="SUMAR STOCK"  onClick="suma_stock()" onMouseOver="style.cursor=cursor" />
							</td>														<td>&nbsp;</td>							
						</tr>											<tr><td>&nbsp;</td></tr>						<tr><td>&nbsp;</td></tr>						<tr><td>&nbsp;</td></tr>						<tr>												<td align="center">								<td>&nbsp;</td>								<td>&nbsp;</td>								<td>&nbsp;</td>								<td>&nbsp;</td>								<td>								<input type="button" id="cerrar" value="SALIR"  onClick="window.close();" onMouseOver="style.cursor=cursor" />								</td>																<td>&nbsp;</td>								<td>&nbsp;</td>								<td>&nbsp;</td>								<td>&nbsp;</td>							</td>													</tr>					
				    </table>
			  </div>
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
			</div>
			<input name="parametro" id="parametro" value="" type="hidden">			<input name="idtabla" id="idtabla" value="<? echo $idtabla; ?>" type="hidden">			<input name="registro" id="registro" value="<? echo $registro; ?>" type="hidden">			<input name="id_usuario" id="id_usuario" value="<? echo $id_usuario; ?>" type="hidden">
		</form>
	</body>
</html>
