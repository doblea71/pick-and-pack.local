<?
include ("../conectar.php"); 

$codvendedor=$_GET["codvendedor"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$query="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
$rs_query=mysql_query($query);

?>

<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function aceptar(codvendedor) {
			location.href="guardar_cliente.php?codvendedor=" + codvendedor + "&accion=baja" + "&cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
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
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">ELIMINAR VENDEDOR</div>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="15%">C&oacute;digo</td>
							<td width="85%" colspan="2"><?php echo $codvendedor?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($rs_query,0,"nombre")?></td>
					    </tr>
						<tr>
						  <td><?php echo $nombrerut; ?></td>
						  <td colspan="2"><?php echo mysql_result($rs_query,0,"nif")?></td>
						</tr>
						<tr>
						  <td>Direcci&oacute;n</td>
						  <td colspan="2"><?php echo mysql_result($rs_query,0,"direccion")?></td>
						</tr>
						<tr>
						  <td>Localidad</td>
						  <td colspan="2"><?php echo mysql_result($rs_query,0,"localidad")?></td>
						</tr>
						<?php
							$codprovincia=mysql_result($rs_query,0,"codprovincia");
							if ($codprovincia<>0) {
								$query_provincias="SELECT * FROM provincias WHERE codprovincia='$codprovincia'";
								$res_provincias=mysql_query($query_provincias);
								$nombreprovincia=mysql_result($res_provincias,0,"nombreprovincia");
							} else {
							$nombreprovincia="Sin determinar";
							}
						?>
						<tr>
							<td width="15%">Provincia</td>
							<td width="85%" colspan="2"><?php echo $nombreprovincia?></td>
					    </tr>
						<tr>
							<td>C&oacute;digo postal</td>
							<td colspan="2"><?php echo mysql_result($rs_query,0,"codpostal")?></td>
						</tr>
						<tr>
							<td>Tel&eacute;fono</td>
							<td><?php echo mysql_result($rs_query,0,"telefono")?></td>
						</tr>
						<tr>
							<td>M&oacute;vil</td>
							<td colspan="2"><?php echo mysql_result($rs_query,0,"movil")?></td>
						</tr>
						<tr>
							<td>Comision de Venta</td>
							<td colspan="2"><?php echo mysql_result($rs_query,0,"comision")?> %</td>
						</tr>
						<tr>
							<td>Correo electr&oacute;nico  </td>
							<td colspan="2"><?php echo mysql_result($rs_query,0,"email")?></td>
						</tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar(<? echo $codvendedor?>)" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
			  </div>
			  </div>
		  </div>
		</div>
	</body>
</html>
