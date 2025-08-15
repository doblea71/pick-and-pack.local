<html>
	<head>
		<title>Buscador de Clientes</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css">	</style>
		<script language="javascript">
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			//  Valida el ingrseo de articulos:
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getTecla(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("codcliente").value="";
					document.getElementById("nombre").value="";
					document.getElementById("nif").value="";
					document.getElementById("localidad").value="";	
				}
				else {
					codigo=document.getElementById("nombre").value;
					if ( codigo.length>=15 || letra==13) {	
						document.getElementById("form1").submit();
					}
				}	
			}
			
			function buscar() {
				if (document.getElementById("iniciopagina").value=="") {
					document.getElementById("iniciopagina").value=1;
				} else {
					document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
				}
				document.getElementById("form1").submit();
				document.getElementById("tabla_resultado").style.display="";
				document.getElementById("nombre").focus();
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

		</script>
	</head>

	<? include ("../conectar.php"); ?>
	<body onLoad="buscar()">
		<form name="form1" id="form1" method="post" action="frame_clientes2.php" target="frame_resultado" onSubmit="buscar()">
			<div id="frmBusqueda2">
				<div align="center">
					<table class="fuente8" align="center" width="95%">
						<tr>
							<td width="16%">Codigo de cliente </td>
							<td width="68%">
								<input id="codcliente" type="text" class="cajaPequena" NAME="codcliente" maxlength="10" value="<? echo $codcliente?>">
							</td>
							<td width="5%">&nbsp;</td>
							<td width="5%">&nbsp;</td>
							<td width="6%" align="right"></td>
						</tr>
						<tr>
							<td>Nombre</td>
							<td><input id="nombre" name="nombre" onkeyup="getTecla(event);" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>"></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td><?php echo $nombrerut; ?></td>
							<td><input id="rut" type="text" class="cajaPequena" NAME="rut" maxlength="20" value="<? echo $rut?>"></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<?php
					  	$query_provincias="SELECT * FROM provincias ORDER BY nombreprovincia ASC";
						$res_provincias=mysql_query($query_provincias);
						$contador=0;
						?>
						<tr>
							<td>Provincia</td>
							<td><select id="cboProvincias" name="cboProvincias" class="comboMedio">
								<option value="0" selected>Todas las provincias</option>
								<?php
								while ($contador < mysql_num_rows($res_provincias)) { 
									if ( mysql_result($res_provincias,$contador,"codprovincia") == $dircodprovincia) { ?>
								<option value="<?php echo mysql_result($res_provincias,$contador,"codprovincia")?>" selected><?php echo mysql_result($res_provincias,$contador,"nombreprovincia")?></option>
								<? } else { ?> 
								<option value="<?php echo mysql_result($res_provincias,$contador,"codprovincia")?>"><?php echo mysql_result($res_provincias,$contador,"nombreprovincia")?></option>
								<? }
								$contador++;
								} ?>				
								</select>
							</td>
					    </tr>
						<tr>
							<td>Localidad</td>
							<td><input id="localidad" type="text" class="cajaGrande" name="localidad" maxlength="30" value="<? echo $localidad?>"></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td><img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="enviar()" onMouseOver="style.cursor=cursor"></td>
						</tr>
					</table>
				</div>
				<table width="95%" id="tabla_resultado" name="tabla_resultado" style="display:none" align="center">
					<tr>
						<td>
							<iframe width="95%" height="300" id="frame_resultado" name="frame_resultado">
								<ilayer width="95%" height="300" id="frame_resultado" name="frame_resultado"></ilayer>
							</iframe>
						</td>
					</tr>
				</table>
				<input type="hidden" id="iniciopagina" name="iniciopagina">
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
