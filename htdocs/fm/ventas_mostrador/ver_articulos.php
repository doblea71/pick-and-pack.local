<?php
	include ("../conectar.php"); 
		
?>	
<html>
	<head>
		<title>Buscador de PRODUCTOS</title>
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

			function buscar() {
				if (document.getElementById("iniciopagina").value=="") {
					document.getElementById("iniciopagina").value=1;
				} else {
					document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
				}
				document.getElementById("form1").submit();
				document.getElementById("tabla_resultado").style.display="";
				document.getElementById("cmbfamilia").focus();
			}

			function inicio() {
				var combo_familia=document.getElementById("cmbfamilia").value;
				if (combo_familia==0) {
					buscar();
				} else {
					document.getElementById("tabla_resultado").style.display="none";
				}
			}

			function paginar() {
				document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
				document.getElementById("form1").submit();
			}

			function enviar() {
				document.getElementById("form1").submit();
			}
			
			function limpiar() {
				document.getElementById("referencia").value="";
				document.getElementById("descripcion").value="";			
				document.getElementById("cmbfamilia").value=0;				
				document.getElementById("subfamilias").value=0;	
				document.getElementById("cmbfamilia").focus();
				enviar();
			}			
			
		</script>
	</head>

	<body onLoad="buscar()">
		<div class="header" id="tituloForm2" >BUSCAR PRODUCTOS</div>
		<form name="form1" id="form1" method="post" action="frame_articulos.php" target="frame_resultado" onSubmit="buscar()">
			<div id="frmBusqueda2" align="center">
				<div align="center">
					<table width="95%" height="65" align="center" class="fuente8">
						<tr>
							<td width="2%" height="26">&nbsp;</td>
							<td width="15%">Familia :</td>
							<td width="29%">
								<select id="cmbfamilia" name="cmbfamilia" class="comboGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<?	$consultafamilia="select * from familias where borrado=0 order by nombre ASC";
									$queryfamilia=mysql_query($consultafamilia); ?>
									<option value=0>Todos los articulos</option><?
									while ($rowfamilia=mysql_fetch_row($queryfamilia))
									{ 
										if ($anterior==$rowfamilia[0]) { ?>
											<option value="<? echo $rowfamilia[0]?>" selected><? echo utf8_encode($rowfamilia[1])?></option>
										<?	} else { ?>
											<option value="<? echo $rowfamilia[0]?>"><? echo utf8_encode($rowfamilia[1])?></option>
										<?	}   
									};?>
								</select>
							</td>
							<td width="5%">&nbsp;</td>
							<td width="18%">Codigo del Articulo:</td>
							<td width="27%"><input name="referencia" type="text" id="referencia" size="20" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="2%">&nbsp;</td>
							<td><img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor"></td>
							<td width="2%" align="right"></td>
						</tr>
						<tr>
							<td height="31">&nbsp;</td>
							<td>SubFamilia :</td>
							<td>
								<select id="subfamilias" name="subfamilias" class="comboGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="0">Todas las Sub familias</option>
									<?php
									while ($contador < mysql_num_rows($res_subfamilias)) { 
										if ( mysql_result($res_subfamilias,$contador,"codsubfamilia") == $familia) { ?>
											<option value="<?php echo mysql_result($res_subfamilias,$contador,"codsubfamilia")?>" selected><?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
										<? } else { ?>
											<option value="<?php echo mysql_result($res_subfamilias,$contador,"codsubfamilia")?>"><?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
										<? }
										$contador++;
									} ?>
								</select></td>
							<td>&nbsp;</td>
							<td>Descripción:</td>
							<td><input name="descripcion" type="text" id="descripcion" size="50" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td><img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="enviar()" onMouseOver="style.cursor=cursor"></td>
							<td align="right">&nbsp;</td>
						</tr>					
				    </table>
				</div>
				<table width="100%" id="tabla_resultado" name="tabla_resultado" style="display:none" align="center">
					<tr>
						<td>
						<div id="marco" align="center">
							<iframe width="95%" height="360" id="frame_resultado" name="frame_resultado">
								<ilayer width="95%" height="360" id="frame_resultado" name="frame_resultado"></ilayer>
							</iframe>
						</div>	
						</td>
					</tr>
				</table>
				<input type="hidden" id="iniciopagina" name="iniciopagina">
				<input type="hidden" id="cliente" name="cliente" value="<? echo $cliente?>" >				
				<table width="100%" border="0">
					<tr>
						<td>
							<div align="center">
								<img src="../img/botoncerrar.jpg" width="70" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
							</div>
						</td>
					</tr>
				</table>
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
			</div>
		</form>
	</body>
</html>
