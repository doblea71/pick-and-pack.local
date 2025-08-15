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
			ventanaY = 350; 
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
				var codproveedor=document.getElementById("cboProveedores").value;
				var mesesstock=document.getElementById("mesesstock").value;
				var mesesadicionales=document.getElementById("mesesadicionales").value;
				
				if (codproveedor>0) {
					if (mesesstock>0) {
						document.getElementById("frame_datos").src="generaoc.php?codproveedor="+codproveedor+"&ventasmeses="+mesesstock+"&mesesadicionales="+mesesadicionales;
					} else {
						alert("Seleccione los meses de stock ...");
					}	
				} else {
					alert("Seleccione un Proveedor ...");
				}	
			}
			
			function salir() {
				window.close();
			}

		</script>
	</head>

	<body >
		<div id="pagina">
			<div id="zonaContenido">
				<div id="tituloForm2" class="header">GENERAR PROPUESTA DE ORDEN DE COMPRA A PROVEEDOR</div>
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
								  <td width="12%" align="right">&nbsp;</td>
									<?php
									$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY nombre ASC";
									$res_proveedores=mysql_query($query_proveedores);
									$contador=0;
									?>
									<td width="38%" align="left">Seleccione un Proveedor :</td>
									<td width="38%">
										<select id="cboProveedores" name="AcboProveedores" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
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
									<td width="12%">&nbsp;</td>
								</tr>
								<tr>
								  <td align="right">&nbsp;</td>
									<td align="left">Seleccione Meses de Ventas :</td>
									<td>
										<select id="mesesstock" name="mesesstock" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Stock</option>
											<option value="1">1 mes</option>
											<option value="2">2 meses</option>
											<option value="3">3 meses</option>
											<option value="4">4 meses</option>
										</select>
									</td>
									<td>
								    </td>
								</tr>
								<tr>
								  <td align="right">&nbsp;</td>
									<td align="left">Seleccione Meses Adicionales :</td>
									<td>
										<select id="mesesadicionales" name="mesesadicionales" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Meses adicionales</option>
											<option value="1">1 mes</option>
											<option value="2">2 meses</option>
											<option value="3">3 meses</option>
											<option value="4">4 meses</option>
											<option value="5">5 meses</option>
											<option value="6">6 meses</option>
											<option value="7">7 meses</option>
											<option value="8">8 meses</option>
											<option value="9">9 meses</option>
											<option value="10">10 meses</option>
										</select>
									</td>
									<td>
								    </td>
								</tr>								
							</table>										
							<br>
							<div align="center">
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="javascript:enviar()"  border="1" > 
								<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="salir()" border="1" onMouseOver="style.cursor=cursor">
								<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
									<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
								</iframe>								
							</div>
							<br>
						</form>	
					</div>
				</div>
			</div>
		</div>	
	</body>
</html>
