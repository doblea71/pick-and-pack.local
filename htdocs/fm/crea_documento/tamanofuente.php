
<html>
	<head>
		<title>Principal</title>

		<script language="javascript">
			function tamano(valor) {
				tam = parseFloat(document.body.style.fontSize);
				tam += valor;
				elem = document.getElementsByTagName('*');
				for(i=0;ele=elem[i];i++) ele.style.fontSize=tam+'em';
			}
		</script>

</head>

<body style="font-size:1em">

					<form id="formulario" name="formulario" method="post" action="guardar_factura.php">
							<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="15%">C&oacute;digo Cliente </td>
									<td colspan="3"><input onKeyUp="getCodCli(event);" NAME="codcliente" tabindex="1" type="text" class="cajaPequena" id="codcliente" size="6" maxlength="5" onClick="limpiarcaja()" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<img src="../img/ver.png" width="16" height="16" onClick="abreventana()" title="Buscar cliente" onMouseOver="style.cursor=cursor">
									<td width="9%">Nombre</td>
									<td width="29%"><input NAME="nombre" type="text" class="cajaGrande" id="nombre" size="45" maxlength="45" onKeyUp="getNomCli(event);" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td width="1%"></td>
									<td width="2%"></td>
								</tr>



								<input type="button" value="+" onclick="tamano(.1)" />
								<input type="button" value="-" onclick="tamano(-.1)" />

								<p>Esto es el texto que vamos a aumentar</p>
							</table>
					</form>								

</body>
</html>
