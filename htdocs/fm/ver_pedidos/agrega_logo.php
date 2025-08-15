<?php 
	if (isset($_POST['submit'])) {  
		if(is_uploaded_file($_FILES['file']['tmp_name'])) { // verifica haya sido cargado el archivo 
			if(move_uploaded_file($_FILES['file']['tmp_name'], "../fotos/logocotizacion.jpg")) { // se coloca en su lugar final 
			}
		} 
	}
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
			var cursor;
			cursor='pointer';
			
			function inicio( ) {
				document.getElementById('ima').src='../fotos/logocotizacion.jpg';
			}
		</script>			
	</head>
	<body onload=inicio() >
		<div id="tituloFormGrafico" class="header" align="center" >INGRESAR LOGO DE COTIZACION</div>
		<div id="agregaimagen" align="center">		
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data" align="center"> 
				<table width="315">
					<tr>
						<td width="87%" height="150" align="center" >
							<img name="ima" id="ima" src="../fotos/logocotizacion.jpg" width="227" height="201" align="absmiddle">
						</td>
					</tr>
					<tr>
						<td height="42" align="center">Imagen [Formato jpg] </td>
					</tr>
					<tr>
						<td align="center">
							<input name="file" type="file" id="file" accept="image/jpg" align="right">
						</td>
					</tr>
					<tr>
						<td align="center">
							<input name="submit" type="submit" value="Guardar la imagen" class="cajaMediana" align="right">
							<img src="../img/botonvolver.jpg" width="85" height="22" border="1" align="absmiddle" onClick="window.close()" onMouseOver="style.cursor=cursor">
						</td>
					</tr>
				</table>
			</form>
		</div>	
	</body>
</html>			
