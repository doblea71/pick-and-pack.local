<?php 

	if (isset($_POST['submit'])) {  
		if(is_uploaded_file($_FILES['archivo']['tmp_name'])) { 	// verifica haya sido cargado el archivo 
			if(move_uploaded_file($_FILES['archivo']['tmp_name'], "../copias/carga_clientes.csv")) { // se mueve a su lugar final 
			} 
		} 
	} 
 
?>
<html>
	<head>
		<title>Carga Clientes</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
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
			}			
			
			function carga_registros() {
				miPopup = window.open("lee_clientes.php","frame_datos","width=600,height=600,scrollbars=yes");						
			}			
			
			function ingresar_registros() {
				miPopup = window.open("carga_clientes.php","frame_datos","width=600,height=600,scrollbars=yes");						
			}				
			
		</script>			
	</head>
	<body onload=inicio() >
		<div id="tituloFormGrafico" class="header" align="center" >SELECCIONE EL ARCHIVO DE CLIENTES PARA EL INGRESO</div>
		<div id="agregaimagen" align="center">		
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" id="formulario" name="formulario" method="post" enctype="multipart/form-data" align="center"> 
				<table width="577">
					<tr>
					  <td width="1%" align="center" ></td>
					  <td width="55%" align="center" ></td>
					  <td width="3%" align="center" ></td>
					  <td width="38%" align="center" ></td>
					  <td width="2%" align="center" ></td>
						<td width="1%" height="66" align="center" >
						</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left">Seleccione el archivo en formato 'CSV'</td>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="submit" type="submit" value="Enviar Archivo para Carga" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor"></td>
					  <td align="center">&nbsp;</td>
						<td height="25" align="center">&nbsp;</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="archivo" type="file" onChange="GetDiretory()" id="archivo" accept="csv" align="right" onMouseOver="style.cursor=cursor" ></td>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="vuelve" type="button" value="-- Carga Tabla de Paso --" onClick="carga_registros()" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor" ></td>
                      <td align="left">&nbsp;</td>
					  <td align="center">&nbsp;</td>
				  </tr>
					<tr>
						<td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
						<td align="left"><input name="vuelve2" type="button" value="----- Ingresar Clientes -----" onClick="ingresar_registros()" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor" ></td>
					  <td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="left">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>
				</table>
				<input type="hidden" id="Directory" name="Directory" value="">  
			</form>
		</div>	
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>		
	</body>
</html>			
