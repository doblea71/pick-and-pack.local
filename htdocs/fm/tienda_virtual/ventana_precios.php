<? 
	include ("../conectar.php"); 
	$query="SELECT preciobod, preciomost FROM parametros WHERE indice=1";
	$rs_query=mysql_query($query);
	$preciobod=mysql_result($rs_query,0,"preciobod");
	$precionmost=mysql_result($rs_query,0,"preciomost");
?>

<html>
	<head>
		<title>Relacion de Precios</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
			ventanaX = 600;
			ventanaY = 550; 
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
				document.getElementById("formulario").submit();
			}

			function enviar2() {
				document.getElementById("formulario2").submit();
			}

			function verifica() {
				var proveedor=document.getElementById("cboProveedores").value;
				var cambio=document.getElementById("Aporcentaje_art").value;
				var opciones=document.getElementById("GrupoOpciones1_0").value;
				
				if (proveedor=="0") {
					alert ("Debe seleccionar un proveedor");
				} else if (cambio=="") {
					alert ("Debe ingresar un cambio de precios");
				} else if (opciones=="") {
					alert ("Debe seleccionar aumento o rebaja de precios");
				}
			}
		</script>
	</head>

	<body >
		<div id="pagina">
			<div id="zonaContenido">
				<div id="tituloForm2" class="header">RELACION DE PRECIOS</div>
				<div id="frmBusqueda2">
					<div align="center">
						<form id="formulario" name="formulario" method="post" action="index.php" target="frame_datos">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td width="33%" align="right">Precio en Bodega</td>
									<td width="37%">= Precio compra + (Precio compra</td>
									<td width="2%">x</td>
									<td width="19%">
										<input name="precio_bodega" type="text" class="cajaPequena2" id="precio_bodega" size="45" maxlength="6" value="<? echo $preciobod?>">%)
									</td>
									<td width="9%">&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>						
								<tr>
									<td align="right">Precio en Mostrador</td>
									<td>= Precio compra + (Precio compra</td>
									<td>x</td>
									<td>
										<input name="precio_mostrador" type="text" class="cajaPequena2" id="precio_mostrador" size="10" maxlength="6" value="<? echo $precionmost?>">%)
									</td>
									<td>&nbsp;</td>
								</tr>
							</table>										
							<br>
							<div align="center">
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="javascript:enviar();window.opener.location.reload();window.close()"  border="1" onMouseOver="style.cursor=cursor"> <img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
							</div>
							<br>
							<input id="accion" name="accion" value="nuevo_precio" type="hidden">
						</form>
					</div>	
				</div>
				<br><br>
				<div id="tituloForm2" class="header">AUMENTO Y REBAJA DE PRECIOS</div>
				<div id="frmBusqueda2">
					<div align="center">
						<form id="formulario2" name="formulario2" method="post" action="index.php" target="frame_datos">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<?php
									$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY nombre ASC";
									$res_proveedores=mysql_query($query_proveedores);
									$contador=0;
									?>
									<td width="30%" align="right">Seleccione un Proveedor</td>
									<td width="27%">
										<select id="cboProveedores" name="AcboProveedores" class="comboMedio">
											<option value="0">Seleccione un proveedor</option>
											<?php
											while ($contador < mysql_num_rows($res_proveedores)) { 
												if ( mysql_result($res_proveedores,$contador,"codproveedor") == $proveedor) { ?>
													<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>" selected><?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
												<? } else { ?>
													<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>"><?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
												<? }
												$contador++;
											} ?>
										</select>
									</td>
									<td width="22%">Cambio de Precios</td>
									<td width="21%">
										<input name="porcentaje_art" type="text" class="cajaPequena2" id="Aporcentaje_art" size="45" maxlength="3" >%
									</td>
								</tr>
								<?php
								$query_familia="SELECT codfamilia,nombre FROM familias WHERE borrado=0 ORDER BY nombre ASC";
								$res_familia=mysql_query($query_familia);
								$contador=0;
								?>
								<tr>
									<td height="50" align="right">Seleccione una Familia</td>
									<td>
										<select id="cbofamilia" name="cbofamilia" class="comboMedio">
											<option value="0">Seleccione familia</option>
											<?php
											while ($contador < mysql_num_rows($res_familia)) { 
												if ( mysql_result($res_familia,$contador,"codfamilia") == $familia) { ?>
													<option value="<?php echo mysql_result($res_familia,$contador,"codfamilia")?>" selected><?php echo mysql_result($res_familia,$contador,"nombre")?></option>
												<? } else { ?>
													<option value="<?php echo mysql_result($res_familia,$contador,"codfamilia")?>"><?php echo mysql_result($res_familia,$contador,"nombre")?></option>
												<? }
												$contador++;
											} ?>
										</select>
									</td>
									<td>&nbsp;</td>
									<td>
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
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="javascript:enviar2();window.opener.location.reload();window.close()"  border="1" onMouseOver="verifica();style.cursor=cursor"> 
								<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
							</div>
							<br>
							<input id="accion" name="accion" value="nuevo_porcentaje" type="hidden">
							<input id="precio_bodega" name="precio_bodega" value="<? echo $preciobod?>" type="hidden">
							<input id="precio_mostrador" name="precio_mostrador" value="<? echo $precionmost?>" type="hidden">
						</form>	
					</div>
				</div>
			</div>
		</div>	
	</body>
</html>
