<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codtransporte=$_GET["codtransporte"];
	$cadena_busqueda=$_GET["cadena_busqueda"];

	$query="SELECT * FROM transporte WHERE codtransporte='$codtransporte'";
	$rs_query=mysql_query($query);
	$nombre=mysql_result($rs_query,0,"nombre");
	$telefono=mysql_result($rs_query,0,"fono");
	$email=mysql_result($rs_query,0,"emailt");
	$contactop=mysql_result($rs_query,0,"contactot");
	$direccion=mysql_result($rs_query,0,"direccion1");	
	$direccion2=mysql_result($rs_query,0,"direccion2");	
	$movil=mysql_result($rs_query,0,"celulart");	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
		<script language="javascript">
		
		function cancelar() {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			location.href="index.php?cadena_busqueda=" + cadena_busqueda;
		}
		
		function aceptar() {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			location.href="index.php?cadena_busqueda=" + cadena_busqueda;
		}		
		
		function eliminar(codtransporte) {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;		
			location.href="guardar_transporte.php?codtransporte=" + codtransporte + "&accion=baja" + "&cadena_busqueda=" + cadena_busqueda;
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
				<?php if ($accion=="ver") { ?>	<div id="tituloForm" class="header">VER TRANSPORTE</div> <?php } ?>
				<?php if ($accion=="eliminar") { ?>	<div id="tituloForm" class="header">ELIMINAR TRANSPORTE</div> <?php } ?>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="25%">Nombre</td>
						    <td width="75%" colspan="2"><?php echo $nombre ?></td>
					    </tr>
						<tr>
							<td width="25%">Persona de Contacto</td>
						    <td width="75%" colspan="2"><?php echo $contactop ?></td>
						</tr>						
						<tr>
							<td width="25%">Tel&eacute;fono</td>
						    <td width="75%" colspan="2"><?php echo $telefono ?></td>
					    </tr>
						<tr>
							<td width="25%">M&oacute;vil</td>
						    <td width="75%" colspan="2"><?php echo $movil ?></td>
					    </tr>
						<tr>
							<td width="25%">Correo electr&oacute;nico</td>
						    <td width="75%" colspan="2"><?php echo $email ?></td>
					    </tr>
						<tr>
							<td width="25%">Direcci&oacute;n 1</td>
						    <td width="75%" colspan="2"><?php echo $direccion ?></td>
					    </tr>						
						<tr>
							<td width="25%">Direcci&oacute;n 2</td>
						    <td width="75%" colspan="2"><?php echo $direccion2 ?></td>
					    </tr>						
					</table>
			  </div>
				<div id="botonBusqueda">
					<?php if ($accion=="ver") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar()" border="1" onMouseOver="style.cursor=cursor">
					<?php } ?>	
					<?php if ($accion=="eliminar") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="eliminar(<? echo $codtransporte?>)" border="1" onMouseOver="style.cursor=cursor">
						<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					<?php } ?>					
					<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">		
					<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
			  </div>
		  </div>
		  </div>
		</div>
	</body>
</html>
