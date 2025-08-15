<html>
<head>
	<title>Buscador de Articulos</title>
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
	
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<style type="text/css"></style>
</head>
<? include ("../conectar.php"); ?>
<body onLoad="buscar()">
	<form name="form1" id="form1" method="post" action="frame_articulos.php" target="frame_resultado" onSubmit="buscar()">
		<div id="frmBusqueda2">
			<div align="center">	
				<table class="fuente8" align="center" width="95%">
					<tr>
						<td width="36%">Familia:</td>
						<td width="64%">
							<select id="cmbfamilia" name="cmbfamilia" class="comboGrande">
								<? $consultafamilia="select * from familias where borrado=0 order by nombre ASC";
								$queryfamilia=mysql_query($consultafamilia);
								?><option value=0>Todos los articulos</option><?
								while ($rowfamilia=mysql_fetch_row($queryfamilia))
								{ 
									if ($anterior==$rowfamilia[0]) { ?>
										<option value="<? echo $rowfamilia[0]?>" selected><? echo utf8_encode($rowfamilia[1])?></option>
								<?	} else { ?>
										<option value="<? echo $rowfamilia[0]?>"><? echo utf8_encode($rowfamilia[1])?></option>
								<?	}   
								}; ?>
							</select>
						</td>
					</tr>
					<?php $query_subfamilias="SELECT * FROM subfamilias WHERE borrado=0 ORDER BY nombre ASC";
					$res_subfamilias=mysql_query($query_subfamilias);
					$contador=0; ?>
					<tr>
						<td>Sub Familia</td>
						<td>
							<select id="subfamilias" name="subfamilias" class="comboMedio">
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
                            </select>
						</td>
					</tr>
					<tr>
						<td width="36%" class="busqueda">Codigo de Articulo:</td>
						<td width="64%"><input name="referencia" type="text" id="referencia" size="20" class="cajaMedia"></td>
					</tr>
					<tr>
						<td width="36%" class="busqueda">Descripci&oacute;n:</td>
						<td width="64%"><input name="descripcion" type="text" id="descripcion" size="50" class="cajaGrande"></td>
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
						<iframe width="98%" height="300" id="frame_resultado" name="frame_resultado">
							<ilayer width="98%" height="300" id="frame_resultado" name="frame_resultado"></ilayer>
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
