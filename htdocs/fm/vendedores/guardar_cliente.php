<?
include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");

$accion=$_POST["accion"];
if (!isset($accion)) { $accion=$_GET["accion"]; }

$nombre=valida_caracteres($_POST["Anombre"]);
$nif=valida_caracteres($_POST["arut"]);
$direccion=valida_caracteres($_POST["adireccion"]);
$localidad=valida_caracteres($_POST["alocalidad"]);
$comision=valida_caracteres($_POST["acomision"]);
$codprovincia=valida_caracteres($_POST["cboProvincias"]);
$codpostal=valida_caracteres($_POST["acodpostal"]);
$telefono=valida_caracteres($_POST["atelefono"]);
$movil=valida_caracteres($_POST["amovil"]);
$email=valida_caracteres($_POST["aemail"]);

if ($accion=="alta") {
	$query_operacion="INSERT INTO vendedores (codvendedor, nombre, nif, direccion, codprovincia, localidad, codpostal, telefono, movil, email, comision, borrado) VALUES ('', '$nombre', '$nif', '$direccion', '$codprovincia', '$localidad', '$codpostal', '$telefono', '$movil', '$email', '$comision', '0')";					
	$rs_operacion=mysql_query($query_operacion);
	if ($rs_operacion) { $mensaje="El vendedor ha sido dado de alta correctamente"; }
	$cabecera1="Inicio >> Clientes &gt;&gt; Nuevo Cliente ";
	$cabecera2="INSERTAR VENDEDOR ";
	$sel_maximo="SELECT max(codvendedor) as maximo FROM vendedores";
	$rs_maximo=mysql_query($sel_maximo);
	$codvendedor=mysql_result($rs_maximo,0,"maximo");
}

if ($accion=="modificar") {
	$codvendedor=$_POST["codvendedor"];
	$query="UPDATE vendedores SET nombre='$nombre', nif='$nif', direccion='$direccion', codprovincia='$codprovincia', localidad='$localidad', codpostal='$codpostal', telefono='$telefono', movil='$movil', email='$email', comision='$comision', borrado=0 WHERE codvendedor='$codvendedor'";
	$rs_query=mysql_query($query);
	if ($rs_query) { $mensaje="Los datos del cliente han sido modificados correctamente"; }
	$cabecera1="Inicio >> Clientes &gt;&gt; Modificar Cliente ";
	$cabecera2="MODIFICAR CLIENTE ";
}

if ($accion=="baja") {
	$codvendedor=$_GET["codvendedor"];
	$query="UPDATE vendedores SET borrado=1 WHERE codvendedor='$codvendedor'";
	$rs_query=mysql_query($query);
	if ($rs_query) { $mensaje="El vendedor ha sido eliminado correctamente"; }
	$cabecera1="Inicio >> Clientes &gt;&gt; Eliminar Cliente ";
	$cabecera2="ELIMINAR CLIENTE ";
	$query_mostrar="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
	$rs_mostrar=mysql_query($query_mostrar);
	$nombre=mysql_result($rs_mostrar,0,"nombre");
	$nif=mysql_result($rs_mostrar,0,"nif");
	$direccion=mysql_result($rs_mostrar,0,"direccion");
	$localidad=mysql_result($rs_mostrar,0,"localidad");
	$codprovincia=mysql_result($rs_mostrar,0,"codprovincia");
	$codpostal=mysql_result($rs_mostrar,0,"codpostal");
	$telefono=mysql_result($rs_mostrar,0,"telefono");
	$movil=mysql_result($rs_mostrar,0,"movil");
	$email=mysql_result($rs_mostrar,0,"email");
	$comision=mysql_result($rs_mostrar,0,"comision");
}

?>

<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function aceptar() {
			location.href="index.php";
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
				<div id="tituloForm" class="header"><?php echo $cabecera2?></div>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="15%"></td>
							<td width="85%" colspan="2" class="mensaje"><?php echo $mensaje;?></td>
					    </tr>
						<tr>
							<td width="15%">C&oacute;digo</td>
							<td width="85%" colspan="2"><?php echo $codvendedor?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre</td>
						    <td width="85%" colspan="2"><?php echo $nombre?></td>
					    </tr>
						<tr>
						  <td><?php echo $nombrerut; ?></td>
						  <td colspan="2"><?php echo $nif?></td>
						</tr>
						<tr>
						  <td>Direcci&oacute;n</td>
						  <td colspan="2"><?php echo $direccion?></td>
						</tr>
						<tr>
						  <td>Localidad</td>
						  <td colspan="2"><?php echo $localidad?></td>
						</tr>
						<?php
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
							<td colspan="2"><?php echo $codpostal?></td>
						</tr>
						<tr>
							<td>Tel&eacute;fono</td>
							<td><?php echo $telefono?></td>
						</tr>
						<tr>
							<td>M&oacute;vil</td>
							<td colspan="2"><?php echo $movil?></td>
						</tr>
						<tr>
							<td>Comision de Venta</td>
							<td colspan="2"><?php echo $comision?> %</td>
						</tr>
						<tr>
							<td>Correo electr&oacute;nico  </td>
							<td colspan="2"><?php echo $email?></td>
						</tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar()" border="1" onMouseOver="style.cursor=cursor">
			  </div>
			 </div>
		  </div>
		</div>
	</body>
</html>
