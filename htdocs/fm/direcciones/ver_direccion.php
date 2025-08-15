<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$coddireccion=$_GET["coddireccion"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$query="SELECT direcciones.coddircliente,direcciones.direccion, direcciones.dircodprovincia, direcciones.dirlocalidad, direcciones.dircodpostal, direcciones.dirtelefono, direcciones.dirmovil, direcciones.diremail, direcciones.dircodpais,	vendedores.nombre FROM direcciones LEFT JOIN vendedores ON direcciones.codvendedorc=vendedores.codvendedor WHERE coddireccion='$coddireccion'";

	$rs_query=mysql_query($query);
	$direccion=mysql_result($rs_query,0,"direcciones.direccion");
	$codprovincia=mysql_result($rs_query,0,"direcciones.dircodprovincia");		
	$localidad=mysql_result($rs_query,0,"direcciones.dirlocalidad");		
	$codpostal=mysql_result($rs_query,0,"direcciones.dircodpostal");
	$coddircli=mysql_result($rs_query,0,"direcciones.coddircliente");
	$telefono=mysql_result($rs_query,0,"direcciones.dirtelefono");
	$movil=mysql_result($rs_query,0,"direcciones.dirmovil");
	$email=mysql_result($rs_query,0,"direcciones.diremail");
	$cboPais=mysql_result($rs_query,0,"direcciones.dircodpais");	
	$nombreVendedor=mysql_result($rs_query,0,"vendedores.nombre");			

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
		
		function eliminar(coddireccion) {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;		
			location.href="guardar_direccion.php?coddireccion=" + coddireccion + "&accion=baja" + "&cadena_busqueda=" + cadena_busqueda;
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
				<?php if ($accion=="ver") { ?>	<div id="tituloForm" class="header">VER DIRECCION</div> <?php } ?>
				<?php if ($accion=="eliminar") { ?>	<div id="tituloForm" class="header">ELIMINAR DIRECCION</div> <?php } ?>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
					
						<?php
						$query_pais="SELECT * FROM paises WHERE borrado=0 AND codpais='$cboPais'";
						$res_pais=mysql_query($query_pais);
						?>
						<tr>
							<td width="25%">Pais de la Direccion</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_pais,0,"nombrepais") ?></td>
					    </tr>						
						<tr>
							<td width="25%">Ciudad / Provincia</td>
						    <td width="75%" colspan="2"><?php echo $codprovincia ?></td>
					    </tr>						
						<tr>
							<td width="25%">Comuna / Localidad</td>
						    <td width="75%" colspan="2"><?php echo $localidad ?></td>
					    </tr>	
						<tr>
							<td width="25%">Direcci&oacute;n</td>
						    <td width="75%" colspan="2"><?php echo $direccion ?></td>
					    </tr>
						<tr>
							<td width="25%">Vendedor</td>
						    <td width="75%" colspan="2"><?php echo $nombreVendedor ?></td>
					    </tr>
						<tr>
							<td width="25%">Cod Direccion</td>
						    <td width="75%" colspan="2"><?php echo $codpostal ?></td>
					    </tr>
						<tr>
							<td width="25%">Cod Dir Cliente</td>
						    <td width="75%" colspan="2"><?php echo $coddircli ?></td>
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
					</table>
			  </div>
				<div id="botonBusqueda">
					<?php if ($accion=="ver") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar()" border="1" onMouseOver="style.cursor=cursor">
					<?php } ?>	
					<?php if ($accion=="eliminar") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="eliminar(<? echo $coddireccion?>)" border="1" onMouseOver="style.cursor=cursor">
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
