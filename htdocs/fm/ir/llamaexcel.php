<html>
	<head>
		<title>Productos xianzhu</title>
		<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">
		<script language="javascript">
			ventanaX = 650;
			ventanaY = 315; 
			self.resizeTo(ventanaX,ventanaY);

			function inicio() {
				document.getElementById("pagado").focus();
				document.getElementById("pagado").select();	
			}

			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
					
			function enviar(codfactura) {
				var inicio=document.getElementById("inicio").value;
				var finalc=document.getElementById("finalc").value;
				location.href="excell.php?inicio="+inicio+"&finalc="+finalc;
			}

		</script>
	</head>
	
	<body style="font-size:5em" >
		<div id="wrapperpago">
			<div id="tituloForm2" class="headermostrador">PRODUCTOS XIANZHU EN EXCEL</div>
				<div id="pagocaja" class="aspectomarco" >
					<form id="formulario" name="formulario" method="post" action="excell.php" >
						<table width="98%" cellspacing="0" cellpadding="2" border="0">
							<tr></tr>
							<tr></tr>
							<tr>
								<td width="25%"></td>
								<td width="25%">Inicio</td>
								<td width="75%"><input NAME="inicio" id="inicio" type="text" id="codfactura" size="15" maxlength="15" value="1" >						
							</tr>
							<tr>
								<td width="25%"></td>
								<td width="25%">Fin</td>
								<td width="75%"><input NAME="finalc" id="finalc" type="text" id="codfactura" size="15" maxlength="15" value="1" >						
							</tr>
						</table>										
						<div align="center">
							<img src="../img/botonaceptar.jpg"  width="85" height="22" onClick="enviar();"       border="1" onMouseOver="style.cursor=cursor">
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close();" border="1" onMouseOver="style.cursor=cursor">
						</div>
					</form>
				</div>
			</div>
		</div>
		<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
