<?php include ("../conectar.php"); 

$codsubfamilia=$_GET["codsubfamilia"];

$query="SELECT * FROM subfamilias WHERE codsubfamilia='$codsubfamilia'";
$rs_query=mysql_query($query);

?>
<html>
	<head>
		<title>Modificar Sub Familia</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
		
		function cancelar() {
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function limpiar() {
			document.getElementById("formulario").reset();
		}
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">MODIFICAR SUB FAMILIA</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_subfamilia.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td>C&oacute;digo</td>
							<td><?php echo $codsubfamilia?></td>
						    <td width="42%" rowspan="3" align="left" valign="top"><ul id="lista-errores"></ul></td>
						</tr>
						<tr>
						  <td>Nombre Sub Familia</td>
						  <td><input name="Anombre" type="text" class="cajaGrande" id="nombre" size="45" maxlength="45" value="<?php echo mysql_result($rs_query,0,"nombre")?>"></td>
					  </tr>
					  
					  <?php 
					  	$codfamilia=mysql_result($rs_query,0,"codfamilia");
					  	$query_familia="SELECT * FROM familias WHERE borrado=0 ORDER BY nombre ASC";
						$res_familia=mysql_query($query_familia);
						$contador=0;
					  ?>

						<tr>
							<td width="15%">Nombre Familia</td>
						    <td width="43%"><select id="listafamilias" name="listafamilias" class="comboGrande">
                              <option value="0">Seleccione una familia</option>
								<?php
								while ($contador < mysql_num_rows($res_familia)) { 
									if ($codfamilia == mysql_result($res_familia,$contador,"codfamilia")) {?>
								<option value="<?php echo mysql_result($res_familia,$contador,"codfamilia")?>" selected="selected"><?php echo mysql_result($res_familia,$contador,"nombre")?></option>
								<? } else { ?>
									<option value="<?php echo mysql_result($res_familia,$contador,"codfamilia")?>"><?php echo mysql_result($res_familia,$contador,"nombre")?></option>
								<? } $contador++;
								} ?>		
                            </select></td>
				        </tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar(formulario,true)" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" onClick="limpiar()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					<input id="accion" name="accion" value="modificar" type="hidden">
					<input id="id" name="Zid" value="<?php echo $codsubfamilia?>" type="hidden">
			  </div>
			  </form>
			 </div>
		  </div>
		</div>
	</body>
</html>
