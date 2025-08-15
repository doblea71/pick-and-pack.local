<?php
	
	// SE RECUPERAN LOS VALORES PASADOS POR PARAMETROS
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_elegidos=$_GET["cadena_elegidos"];
	
?>	
<html>
	<head>
		<title>Generar Guias de Despacho Proveedores</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script>
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}

			ventanaX = 500; ventanaY = 280; 
			self.resizeTo(ventanaX,ventanaY);			
			
			function generar_guia() {
				if ( document.getElementById("numguia").value!="") {
					document.getElementById("formulario").submit();
				} else {
					alert("Ingrese el numero de la factura ...");
					document.getElementById("numguia").focus();
				}   
			}	

			function inicio() {
				document.getElementById("numguia").focus();
			}			
			
		</script>
	</head>

	<body onLoad="inicio()">
		<div class="header" id="tituloForm2" >GENERAR GUIAS DE DESPACHO PROVEEDORES</div>
		<div align="center">
			<form id="formulario" name="formulario" method="post" action="frame_guias.php" target="frame_resultado">
			
				<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>
					<tr>
						<td width="1%" height="56" align="right">&nbsp;</td>
						<td width="44%" align="right">Ingrese el Numero de la Guia :</td>
						<td width="49%">
							<input name="numguia" type="text" class="cajaPequena2" id="numguia" size="30" maxlength="20" >
						</td>
						<td width="1%">&nbsp;</td>
					</tr>
				</table>										
				<div align="center">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="generar_guia()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botonvolver.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
				</div>
				<table width="100%" id="tabla_resultado" name="tabla_resultado" style="display:none" align="center">
					<tr>
						<td>
							<iframe width="0%" height="0" id="frame_resultado" name="frame_resultado">
								<ilayer width="0%" height="0" id="frame_resultado" name="frame_resultado"></ilayer>
							</iframe>
						</td>
					</tr>
				</table>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
				<input type="hidden" id="cadena_elegidos" name="cadena_elegidos" value="<?php echo $cadena_elegidos ?>">
				
			</form>
		</div>
	</body>
</html>
