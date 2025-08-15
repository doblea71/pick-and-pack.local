<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$coddireccion=$_GET["coddireccion"];
	$codcliente=$_GET["codcliente"];	
	$puntero=$_GET["puntero"];	
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	
	
	// Es una modificacion de Direccion 
	if ($accion=="modificar") {
		$query="SELECT * FROM proveedores WHERE codproveedor='$codcliente'";
		$rs_query=mysql_query($query);
		$direccion=mysql_result($rs_query,0,"direccion");
		$codprovincia=mysql_result($rs_query,0,"codprovincia");		
		$localidad=mysql_result($rs_query,0,"localidad");		
		$codpostal=mysql_result($rs_query,0,"codpostal");
		$coddircli=1;
		$telefono=mysql_result($rs_query,0,"telefono");
		$movil=mysql_result($rs_query,0,"movil");
		$email=mysql_result($rs_query,0,"email");
		$cboPais=mysql_result($rs_query,0,"codpais");			
		$AcboVendedor=1;		
	}
	else { 
		// Es una Nueva Direccion 
		if (isset($cadena_devuelta)) {
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);
			$direccion=$array_cadena_busqueda[1];
			$cboPais=$array_cadena_busqueda[2];
			$codprovincia=$array_cadena_busqueda[3];
			$localidad=$array_cadena_busqueda[4];
			$codpostal=$array_cadena_busqueda[5];
			$telefono=$array_cadena_busqueda[6];
			$movil=$array_cadena_busqueda[7];
			$email=$array_cadena_busqueda[8];
			$codcliente=$array_cadena_busqueda[9];
			$AcboVendedor=$array_cadena_busqueda[10];			
			$coddircli=$array_cadena_busqueda[11];			
		} else {
			$cadena_devuelta="";
			$direccion=""; $localidad=""; $codprovincia=""; $codpostal=""; $coddircli="";
			$telefono=""; $movil=""; $email=""; $cboPais=""; $AcboVendedor=0;
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
		
			function cancelar(puntero) {
				if ( puntero=="defactura" ) {
					window.close();
					opener.document.getElementById("cboDireccion").focus();				
				} else {
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="index.php?cadena_busqueda=" + cadena_busqueda;
				}	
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
		
			function buscaciudades() {
				// Se redirecciona a frame_datos para que no aparezca la ventana
				var codpais=document.getElementById("AcboPais").value;
				miPopup = window.open("buscarciudades.php?codpais="+codpais,"frame_datos","width=700,height=80,scrollbars=yes");
			}	
			
			function enviarfor() {
				document.getElementById("formulario").submit();
			}	
			
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="alta") { ?>	<div id="tituloForm" class="header">NUEVA DIRECCION</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR DIRECCION</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_direccion.php?puntero=<?php echo $puntero?>" >
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<?php
								$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
								$res_pais=mysql_query($query_pais);
								$contador=0;
								?>
								<tr>
									<td width="21%">Pais de la Direccion</td>
									<td width="37%"><select id="AcboPais" name="AcboPais" class="comboGrande"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="0">Seleccione un Pais</option>
										<?php
										while ($contador < mysql_num_rows($res_pais)) { ?>
											<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombrepais"))?></option>
											<? $contador++;
										} ?>				
									</select></td>
								</tr>					  

								<tr>
								  <td>Estado / Provincia / Ciudad</td>
								  <td><input NAME="AcboProvincias" value="<?php echo strtoupper($codprovincia) ?>" type="text" class="cajaGrande" id="AcboProvincias" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>								
								
								<tr>
								  <td>Comuna / Municipio / Localidad</td>
								  <td><input NAME="Alocalidad" value="<?php echo strtoupper($localidad) ?>" type="text" class="cajaGrande" id="Alocalidad" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								
								<tr>
								  <td>Direcci&oacute;n</td>
								  <td><input NAME="Adireccion" value="<?php echo strtoupper($direccion) ?>" type="text" class="cajaGrande" id="Adireccion" size="45" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								
								<?php
								$query_vendedor="SELECT * FROM vendedores WHERE borrado=0 ORDER BY nombre ASC";
								$res_vendedor=mysql_query($query_vendedor);
								$contador=0;
								?>
								<tr>
									<td width="22%">Vendedor</td>
									<td width="34%">
										<select id="AcboVendedor" name="AcboVendedor" class="comboGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un vendedor</option>
											<?php
											while ($contador < mysql_num_rows($res_vendedor)) { ?>
												<option value="<?php echo mysql_result($res_vendedor,$contador,"codvendedor")?>" <?php if(mysql_result($res_vendedor,$contador,"codvendedor") == $AcboVendedor) echo "selected"; ?>  ><?php echo mysql_result($res_vendedor,$contador,"nombre")?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
								</tr>								
								
								<tr>
									<td>Cod Direccion</td>
									<td><input id="codpostal" value="<?php echo $codpostal ?>" type="text" class="cajaPequena" NAME="codpostal" maxlength="5" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Cod Dir Cliente</td>
									<td><input id="coddircli" value="<?php echo $coddircli ?>" type="text" class="cajaPequena" NAME="coddircli" maxlength="5" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Tel&eacute;fono </td>
									<td><input id="Ntelefono" value="<?php echo $telefono ?>" name="Ntelefono" type="text" class="cajaPequena" maxlength="14" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>M&oacute;vil</td>
									<td><input id="Nmovil" value="<?php echo $movil ?>" name="Nmovil" type="text" class="cajaPequena" maxlength="14" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Correo electr&oacute;nico  </td>
									<td><input NAME="Aemail" value="<?php echo $email ?>" type="text" class="cajaGrande" id="Aemail" size="35" maxlength="35" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
							</table>
						</div>
						<div id="botonBusqueda">
							<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="enviarfor()" border="1" onMouseOver="style.cursor=cursor">
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar('<? echo $puntero?>')" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden">		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="codcliente" name="codcliente" value="<?php echo $codcliente ?>" type="hidden">
							<input id="coddireccion" name="coddireccion" value="<?php echo $coddireccion ?>" type="hidden">							
						</div>
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>		
					</form>						
				</div>
			</div>
		</div>	
	</body>
</html>
