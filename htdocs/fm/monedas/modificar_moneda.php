<?php include ("../conectar.php"); 

$codmoneda=$_GET["codmoneda"];
$codpais=$_GET["codpais"];
$hoy=date("Y/m/d");
$hora=date("H:i:s");
$query="SELECT * FROM monedas WHERE codmoneda='$codmoneda'";
$rs_query=mysql_query($query);

?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
		
		function cancelar() {
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		function limpiar() {
			document.getElementById("nombremoneda").value="";
			document.getElementById("pais").value="";
		}
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">MODIFICAR MONEDA</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_moneda.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td>C&oacute;digo Moneda</td>
							<td><?php echo $codmoneda?></td>
						    <td width="42%" rowspan="2" align="left" valign="top"><ul id="lista-errores"></ul></td>
						</tr>
						<tr>
							<td width="15%">Nombre Moneda</td>
						    <td width="43%"><input NAME="Anombremoneda" type="text" class="cajaMedia" id="nombremoneda" size="20" maxlength="40" value="<?php echo mysql_result($rs_query,0,"nombremoneda")?>"></td>
				        </tr>
						
						<?php
						$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
						$res_pais=mysql_query($query_pais);
						$contador=0;
						?>
						<tr>
							<td width="15%">Nombre del Pais</td>
							<td width="43%"><select id="cboPais" name="AcboPais" class="comboGrande">
							<option value="0">Seleccione un Pais</option>
								<?php
								while ($contador < mysql_num_rows($res_pais)) { ?>
									<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>" <?php if(mysql_result($res_pais,$contador,"codpais") == $codpais) echo "selected"; ?> ><?php echo mysql_result($res_pais,$contador,"nombrepais")?></option>
									<? $contador++;
								} ?>				
								</select></td>
						</tr>

					    <input NAME="fecha" type="hidden" id="fecha" value="<?php echo $hoy ?>">
							
						<tr>
							<td width="15%">Cambio</td>
						    <td width="43%"><input NAME="Acambio" type="text" class="cajaPequena" id="cambio" size="5" maxlength="20" value="<?php echo mysql_result($rs_query,0,"cambio")?>"></td>
				        </tr>
						<tr>
							<td width="15%">Simbolo</td>
						    <td width="43%"><input NAME="Asimbolo" type="text" class="cajaPequena" id="simbolo" size="5" maxlength="20" value="<?php echo mysql_result($rs_query,0,"simbolo")?>"></td>
				        </tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar(formulario,true)" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" onClick="limpiar()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					<input id="accion" name="accion" value="modificar" type="hidden">
					<input id="id" name="Zid" value="<?php echo $codmoneda?>" type="hidden">
			  </div>
			  </form>
			 </div>
		  </div>
		</div>
	</body>
</html>
