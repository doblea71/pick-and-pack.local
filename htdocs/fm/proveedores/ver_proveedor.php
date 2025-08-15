<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codproveedor=$_GET["codproveedor"];
	$cadena_busqueda=$_GET["cadena_busqueda"];

	$query="SELECT * FROM proveedores WHERE codproveedor='$codproveedor'";
	$rs_query=mysql_query($query);
	$nombre=mysql_result($rs_query,0,"nombre");
	$rut=mysql_result($rs_query,0,"nif");
	$direccion=mysql_result($rs_query,0,"direccion");
	$cboPais=mysql_result($rs_query,0,"codpais");	
	$codprovincia=mysql_result($rs_query,0,"codprovincia");		
	$localidad=mysql_result($rs_query,0,"localidad");		
	$cboMoneda=mysql_result($rs_query,0,"codmoneda");	
	$cboBanco=mysql_result($rs_query,0,"codentidad");	
	$codswift=mysql_result($rs_query,0,"swiftentidad");			
	$cboBancoi=mysql_result($rs_query,0,"codintermediario");	
	$codswifti=mysql_result($rs_query,0,"swiftintermediario");			
	$cuentabanco=mysql_result($rs_query,0,"cuentabancaria");
	$codpostal=mysql_result($rs_query,0,"codpostal");
	$telefono=mysql_result($rs_query,0,"telefono");
	$movil=mysql_result($rs_query,0,"movil");
	$email=mysql_result($rs_query,0,"email");
	$web=mysql_result($rs_query,0,"web");
	$notasp=mysql_result($rs_query,0,"notasp");	
	$contactop=mysql_result($rs_query,0,"contactop");		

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
		
		function eliminar(codproveedor) {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;		
			location.href="guardar_proveedor.php?codproveedor=" + codproveedor + "&accion=baja" + "&cadena_busqueda=" + cadena_busqueda;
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
				<?php if ($accion=="ver") { ?>	<div id="tituloForm" class="header">VER PROVEEDOR</div> <?php } ?>
				<?php if ($accion=="eliminar") { ?>	<div id="tituloForm" class="header">ELIMINAR PROVEEDOR</div> <?php } ?>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
					
						<tr>
							<td width="25%"><?php echo $nombrerut; ?></td>
						    <td width="75%" colspan="2"><?php echo $rut ?></td>
					    </tr>						

						<tr>
							<td width="25%">Nombre</td>
						    <td width="75%" colspan="2"><?php echo $nombre ?></td>
					    </tr>

						<?php
						$query_pais="SELECT * FROM paises WHERE borrado=0 AND codpais='$cboPais'";
						$res_pais=mysql_query($query_pais);
						?>
						<tr>
							<td width="25%">Pais del Proveedor</td>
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

						<?php
					  	$query_monedas="SELECT * FROM monedas WHERE borrado=0 AND codmoneda='$cboMoneda'";
						$res_monedas=mysql_query($query_monedas);
					    ?>
						<tr>
							<td width="25%">Moneda de Origen</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_monedas,0,"nombremoneda") ?></td>
					    </tr>						
						<tr>
							<td width="25%">Entidad Bancaria</td>
						    <td width="75%" colspan="2"><?php echo $cboBanco ?></td>
					    </tr>							
						<tr>
							<td width="25%">C&oacute;digo SWIFT Entidad Bancaria</td>
						    <td width="75%" colspan="2"><?php echo $codswift ?></td>
					    </tr>						

						<?php
					  	$query_entidades="SELECT * FROM entidades WHERE borrado=0 AND codentidad='$cboBancoi'";
						$res_entidades=mysql_query($query_entidades);
					    ?>
						<tr>
							<td width="25%">Banco Intermediario</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_entidades,0,"nombreentidad") ?></td>
					    </tr>	
						<tr>
							<td width="25%">C&oacute;digo SWIFT Banco Intermediario</td>
						    <td width="75%" colspan="2"><?php echo $codswifti ?></td>
					    </tr>						
						<tr>
							<td width="25%">Cuenta bancaria</td>
						    <td width="75%" colspan="2"><?php echo $cuentabanco ?></td>
					    </tr>
						<tr>
							<td width="25%">C&oacute;digo postal</td>
						    <td width="75%" colspan="2"><?php echo $codpostal ?></td>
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
							<td width="25%">Direcci&oacute;n web</td>
						    <td width="75%" colspan="2"><?php echo $web ?></td>
					    </tr>
						<tr>
							<td width="25%">Observaciones :</td>
							<td width="75%" rowspan="7" align="left" valign="top">
								<textarea name="notasp" id="notasp" cols="40" rows="10" ><?php echo $notasp ?></textarea>
							</td>
					    </tr>						
					</table>
			  </div>
				<div id="botonBusqueda">
					<?php if ($accion=="ver") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar()" border="1" onMouseOver="style.cursor=cursor">
					<?php } ?>	
					<?php if ($accion=="eliminar") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="eliminar(<? echo $codproveedor?>)" border="1" onMouseOver="style.cursor=cursor">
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
