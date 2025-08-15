<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codcliente=$_GET["codcliente"];
	$cadena_busqueda=$_GET["cadena_busqueda"];

	$query="SELECT * FROM clientes WHERE codcliente='$codcliente'";
	$rs_query=mysql_query($query);
	$nombre=mysql_result($rs_query,0,"nombre");
	$rut=mysql_result($rs_query,0,"nif");
	$cboPais=mysql_result($rs_query,0,"codpais");	
	$cboBanco=mysql_result($rs_query,0,"codentidad");	
	$cuentabanco=mysql_result($rs_query,0,"cuentabancaria");
	$telefono=mysql_result($rs_query,0,"telefono");
	$movil=mysql_result($rs_query,0,"movil");
	$email=mysql_result($rs_query,0,"email");
	$web=mysql_result($rs_query,0,"web");
	$acbocategoria=mysql_result($rs_query,0,"codcategoria");
	$acbovendedor=mysql_result($rs_query,0,"codvendedor");
	$acbotransportes=mysql_result($rs_query,0,"codtransporte");
	$acbofpago=mysql_result($rs_query,0,"codformaPago");
	$anombrecontacto=mysql_result($rs_query,0,"contacto");	
	$girocliente=mysql_result($rs_query,0,"girocliente");	
	$notas=mysql_result($rs_query,0,"notas");		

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
		
		function eliminar(codcliente) {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;		
			location.href="guardar_cliente.php?codcliente=" + codcliente + "&accion=baja" + "&cadena_busqueda=" + cadena_busqueda;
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

						<tr>
							<td width="25%">Giro del Cliente</td>
						    <td width="75%" colspan="2"><?php echo $girocliente ?></td>
					    </tr>
						
						<?php
							$query_cat="SELECT * FROM categorias WHERE codcategoria='$acbocategoria'";
							$res_cat=mysql_query($query_cat);
						?>
						<tr>
							<td width="25%">Categoria</td>
						    <td width="75%" colspan="2"> <?php echo mysql_result($res_cat,0,"nombrecategoria") ?></td>
					    </tr>							
							
						<?php
							$query_cat="SELECT * FROM vendedores WHERE borrado=0 AND codvendedor='$acbovendedor'";
							$res_cat1=mysql_query($query_cat);
						?>
						<tr>
							<td width="25%">Vendedor</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_cat1,0,"nombre") ?></td>
					    </tr>						
						
						<?php
							$query_cat="SELECT * FROM transporte WHERE borrado=0 AND codtransporte='$acbotransportes'";
							$res_cat2=mysql_query($query_cat);
						?>
						<tr>
							<td width="25%">Transporte</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_cat2,0,"nombre") ?></td>
					    </tr>							

						<?php
							$query_cat="SELECT * FROM formapago WHERE borrado=0 AND codformapago='$acbofpago'";
							$res_cat3=mysql_query($query_cat);
						?>
						<tr>
							<td width="25%">Forma de pago</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_cat3,0,"nombrefp") ?></td>
					    </tr>								
						
						<?php
						$query_pais="SELECT * FROM paises WHERE borrado=0 AND codpais='$cboPais'";
						$res_pais=mysql_query($query_pais);
						?>
						<tr>
							<td width="25%">Pais del Proveedor</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_pais,0,"nombrepais") ?></td>
					    </tr>						
						<?php
					  	$query_entidades="SELECT * FROM entidades WHERE borrado=0 AND codentidad='$cboBanco'";
						$res_entidades=mysql_query($query_entidades);
					    ?>
						<tr>
							<td width="25%">Entidad Bancaria</td>
						    <td width="75%" colspan="2"><?php echo mysql_result($res_entidades,0,"nombreentidad") ?></td>
					    </tr>							
						
						<tr>
							<td width="25%">Cuenta bancaria</td>
						    <td width="75%" colspan="2"><?php echo $cuentabanco ?></td>
					    </tr>
						<tr>
							<td width="25%">Nombre contacto</td>
						    <td width="75%" colspan="2"><?php echo $anombrecontacto ?></td>
					    </tr>							
						<tr>
							<td width="25%">Tel&eacute;fono Contacto</td>
						    <td width="75%" colspan="2"><?php echo $telefono ?></td>
					    </tr>
						<tr>
							<td width="25%">M&oacute;vil Contacto</td>
						    <td width="75%" colspan="2"><?php echo $movil ?></td>
					    </tr>
						<tr>
							<td width="25%">Correo electr&oacute;nico Contacto</td>
						    <td width="75%" colspan="2"><?php echo $email ?></td>
					    </tr>
						<tr>
							<td width="25%">Direcci&oacute;n web</td>
						    <td width="75%" colspan="2"><?php echo $web ?></td>
					    </tr>
						<tr>
							<td width="25%">Observaciones :</td>
							<td width="75%" rowspan="7" align="left" valign="top">
								<textarea name="notas" id="notas" cols="40" rows="10" ><?php echo $notas ?></textarea>
							</td>
					    </tr>						
					</table>
			  </div>
				<div id="botonBusqueda">
					<?php if ($accion=="ver") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar()" border="1" onMouseOver="style.cursor=cursor">
					<?php } ?>	
					<?php if ($accion=="eliminar") { ?>	
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="eliminar(<? echo $codcliente?>)" border="1" onMouseOver="style.cursor=cursor">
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
