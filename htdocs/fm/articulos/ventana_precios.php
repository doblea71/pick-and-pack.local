<?php
	include ("../conectar.php"); 	
?>	
<html>
	<head>
		<title>Relacion de Precios</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
			ventanaX = 600;
			ventanaY = 320; 
			self.resizeTo(ventanaX,ventanaY);

			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
						
			function enviar() {
				var proveedor=document.getElementById("AcboProveedores").value;
				var cambio=document.getElementById("Aporcentaje_art").value;
				var cbofamilia=document.getElementById("cbofamilia").value;
				var aumento=document.getElementById("GrupoOpciones1_0").checked;
				var rebaja=document.getElementById("GrupoOpciones1_1").checked;
				
				if (proveedor==0) {
					alert ("Debe seleccionar un proveedor ...");
				} else if ( cambio<=0 ) {
					alert ("Debe ingresar un % de cambio de precios positivo ...");
				} else {
					document.getElementById("formulario").submit();
				}
			}
			
		</script>
	</head>

	<body >
		<div id="pagina">
			<div id="zonaContenido">
				<div id="tituloForm2" class="header">AUMENTO Y REBAJA DE PRECIOS</div>
				<div id="frmBusqueda2">
					<div align="center">
						<form id="formulario" name="formulario" method="post" action="cambiaprecios.php" target="frame_resultado">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td width="1%" align="right">&nbsp;</td>
									<?php
									$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY nombre ASC";
									$res_proveedores=mysql_query($query_proveedores);
									$contador=0;
									?>
									<td width="31%" align="left">Seleccione un Proveedor :</td>
									<td width="19%">
										<select id="AcboProveedores" name="AcboProveedores" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un proveedor</option> <?php
											while ($contador < mysql_num_rows($res_proveedores)) { ?>
												<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>"><?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
												<? $contador++;
											} ?>
										</select>
									</td>
									<td width="7%">&nbsp;</td>
									<td width="27%">Cambio de Precio en %:</td>
									<td width="15%" valign="middle">
										<input name="Aporcentaje_art" type="text" class="cajaPequena2" id="Aporcentaje_art" size="45" maxlength="2" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<?php
								$query_familia="SELECT codfamilia,nombre FROM familias WHERE borrado=0 ORDER BY nombre ASC";
								$res_familia=mysql_query($query_familia);
								$contador=0;
								?>
								<tr>
								  <td align="right">&nbsp;</td>
									<td height="50" align="left">Seleccione una Familia :</td>
									<td>
										<select id="cbofamilia" name="cbofamilia" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione familia</option> <?php
											while ($contador < mysql_num_rows($res_familia)) { ?>
												<option value="<?php echo mysql_result($res_familia,$contador,"codfamilia")?>"><?php echo mysql_result($res_familia,$contador,"nombre")?></option>
												<? $contador++;
											} ?>
										</select>
									</td>
									<td>&nbsp;</td>
								  <td>&nbsp;</td>
									<td align="left" valign="middle">
										<label>
											<input type="radio" name="GrupoOpciones1" value="0" id="GrupoOpciones1_0" checked="true">Aumento
										</label>
										<br>
										<label>
											<input type="radio" name="GrupoOpciones1" value="1" id="GrupoOpciones1_1">Rebaja
										</label>
									</td>
								</tr>
							</table>										
					    <br>
							<div align="center">
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="enviar()"  border="1" onMouseOver="style.cursor=cursor"> 
								<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
							</div>
							<br>
							<table width="100%" id="tabla_resultado" name="tabla_resultado" style="display:none" align="center">
								<tr>
									<td>
										<iframe width="0%" height="0" id="frame_resultado" name="frame_resultado">
											<ilayer width="0%" height="0" id="frame_resultado" name="frame_resultado"></ilayer>
										</iframe>
									</td>
								</tr>
							</table>							
						</form>	
					</div>
				</div>
			</div>
		</div>	
	</body>
</html>
