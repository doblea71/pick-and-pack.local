<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codproveedor=$_GET["codproveedor"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	

	// MODIFICAR REGISTRO
	if ($accion=="modificar" || $accion=="ver") {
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
		$impuesto=mysql_result($rs_query,0,"factorprecio");	
	}
	// NUEVO REGISTRO
	if ($accion=="nuevo") {
		if (isset($cadena_devuelta)) {
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);
			$nombre=$array_cadena_busqueda[1];
			$rut=$array_cadena_busqueda[2];		
			$direccion=$array_cadena_busqueda[3];
			$cboPais=$array_cadena_busqueda[4];
			$codprovincia=$array_cadena_busqueda[5];
			$localidad=$array_cadena_busqueda[6];
			$cboMoneda=$array_cadena_busqueda[7];
			$cboBanco=$array_cadena_busqueda[8];
			$codswift=$array_cadena_busqueda[9];
			$cboBancoi=$array_cadena_busqueda[10];
			$codswifti=$array_cadena_busqueda[11];
			$cuentabanco=$array_cadena_busqueda[12];
			$codpostal=$array_cadena_busqueda[13];
			$telefono=$array_cadena_busqueda[14];
			$movil=$array_cadena_busqueda[15];
			$email=$array_cadena_busqueda[16];
			$web=$array_cadena_busqueda[17];
			$notasp=$array_cadena_busqueda[18];			
			$contactop=$array_cadena_busqueda[19];				
			$impuesto=$array_cadena_busqueda[20];				
		} else {
			$cadena_devuelta="";
			$nombre="";	$rut=""; $direccion=""; $localidad=""; $codprovincia=""; $cboBanco=""; $cuentabanco=""; $codpostal="";
			$telefono=""; $movil=""; $email=""; $web=""; $cboPais=""; $cboMoneda=""; $codswift=""; $cboBancoi=""; $codswifti=""; 
			$notasp="Observación ..."; $contactop=""; $impuesto=0;
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" src="../funciones/valrut.js"></script>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">
		
			function cancelar() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="index.php?cadena_busqueda=" + cadena_busqueda;
			}
			
			var cursor;
			if (document.all) {
			// Esta utilizando EXPLORER
			cursor='hand';
			} else {
			// Esta utilizando MOZILLA/NETSCAPE
			cursor='pointer';
			}
			
			// Valida y formatea el RUT 
			function val_rut(valrut) {
				if (valrut=="SI") { 
					rr=document.getElementById("arut").value;			
					var resultado=Rutdv(rr);
				}
			}	
			
			// Valida nuevamente el RUT y hace el submit 		
			function validayenvia(valrut) {
				if (valrut=="NO") {
					resultado=true; 
				}
				else { 
					rr=document.getElementById("arut").value;
					resultado=Rut(rr); 
				}
				if (resultado) {
					validar(document.getElementById("formulario"),true); 
				}			
			}			
			
			function buscaciudades(){
				// Se redirecciona a frame_datos para que no aparezca la ventana
				var codigo=document.getElementById("AcboPais").value;
				miPopup = window.open("buscarciudades.php?codpais="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
			}	
			
			function buscamonedas(){
				// Se redirecciona a frame_datos para que no aparezca la ventana		
				var codigo=document.getElementById("AcboPais").value;
				miPopup = window.open("buscarmonedas.php?codpais="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");			
			}		

			function inicio( accion ) {
				if (accion=="nuevo") {
					document.getElementById("arut").focus();
				} 
				if (accion=="modificar") {
					document.getElementById("Anombre").focus();
				}
				if (accion=="ver") {
					document.getElementById("arut").readOnly=true;
					document.getElementById("Anombre").readOnly=true;
					document.getElementById("AcboPais").disabled=true;
					document.getElementById("acboProvincias").readOnly = true;	
					document.getElementById("alocalidad").readOnly=true;
					document.getElementById("adireccion").readOnly=true;
					document.getElementById("AcboMoneda").disabled = true;	
					document.getElementById("acboBanco").readOnly = true;						
					document.getElementById("acodswift").readOnly=true;		
					document.getElementById("cboBancoi").disabled=true;				
					document.getElementById("acodswifti").readOnly=true;		
					document.getElementById("acuentabanco").readOnly=true;
					document.getElementById("ncodpostal").readOnly=true;
					document.getElementById("contactop").readOnly=true;
					document.getElementById("atelefono").readOnly=true;
					document.getElementById("amovil").readOnly=true;
					document.getElementById("Aemail").readOnly=true;
					document.getElementById("aweb").readOnly=true;
					document.getElementById("notasp").readOnly=true;
				}				
			}
		</script>
	</head>
	<body onload=inicio('<?php echo $accion; ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="nuevo") { ?> <div id="tituloForm" class="header">NUEVO PROVEEDOR</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR PROVEEDOR</div> <?php } ?>
					<?php if ($accion=="ver") { ?> <div id="tituloForm" class="header">VER PROVEEDOR</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_proveedor.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td><?php echo $nombrerut; ?></td>
									<td>
										<input type="text" name="arut" id="arut" <?php if($accion == "modificar") { echo "readonly"; }?>  onchange="val_rut('<?php echo $valrut; ?>')" value="<?php echo $rut ?>" class="cajaPequena" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>									
									</td>
								  <td width="42%" align="left" valign="top"></td>
								</tr>
								<tr>
									<td width="21%">Nombre</td>
									<td width="37%">
										<input type="text" name="Anombre" id="Anombre" value="<?php echo $nombre ?>" class="cajaGrande" size="45" maxlength="45"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>							
									</td>
									<td width="42%" rowspan="8" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
								<tr>
									<td>Teléfono </td>
									<td>
										<input id="atelefono" value="<?php echo $telefono ?>" name="atelefono" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>						
									</td>
								</tr>
								<tr>
									<td>Correo electrónico  </td>
									<td>
										<input name="Aemail" value="<?php echo $email ?>" type="text" class="cajaGrande" id="Aemail" size="35" maxlength="35" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
								</tr>
								<tr>
									<td width="21%">Pais del Proveedor</td>
									<td width="37%">
										<select name="AcboPais" id="AcboPais" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un Pais</option>
											<?php
											$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY codpais ASC";
											$res_pais=mysql_query($query_pais);
											$contador=0;			
											if ($accion=="nuevo") { $cboPais=mysql_result($res_pais,0,"codpais"); }	
											$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
											$res_pais=mysql_query($query_pais);											
											while ($contador < mysql_num_rows($res_pais)) { ?>
												<option value="<?php echo mysql_result($res_pais,$contador,"codpais");?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) { echo "selected"; } ?> ><?php echo mysql_result($res_pais,$contador,"nombrepais");?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
								</tr>					  
								<tr>
									<td>Estado / Provincia / Ciudad</td>
									<td><input type="text" name="acboProvincias" id="acboProvincias" class="cajaGrande" size="35" maxlength="35" value="<?php echo $codprovincia; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
								  <td>Comuna / Municipio / Localidad</td>
								  <td><input type="text" name="alocalidad" id="alocalidad" class="cajaGrande" size="35" maxlength="35" value="<?php echo $localidad; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
								  <td>Impuesto de Compra</td>
								  <td><input type="text" name="impuesto" id="impuesto" value="<?php echo $impuesto ?>" class="cajaGrande" size="45" maxlength="2" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
								  <td>Dirección</td>
								  <td><input type="text" name="adireccion" id="adireccion" value="<?php echo $direccion ?>" class="cajaGrande" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td width="21%">Moneda de Origen</td>
									<td width="37%">
										<select id="AcboMoneda" name="AcboMoneda" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione la Moneda de Origen</option>
											<?php  
											$query_monedas="SELECT * FROM monedas WHERE borrado=0 ORDER BY codmoneda ASC";
											$res_monedas=mysql_query($query_monedas);
											$contador=0;
											if ($accion=="nuevo") { $cboMoneda=mysql_result($res_monedas,0,"codmoneda"); }	
											$query_monedas="SELECT * FROM monedas WHERE borrado=0 ORDER BY nombremoneda ASC";
											$res_monedas=mysql_query($query_monedas);											
											while ($contador < mysql_num_rows($res_monedas)) { ?>
												<option value="<?php echo mysql_result($res_monedas,$contador,"codmoneda");?>" <?php if(mysql_result($res_monedas,$contador,"codmoneda") == $cboMoneda) { echo "selected"; } ?> ><?php echo mysql_result($res_monedas,$contador,"nombremoneda"); ?></option>
												<? $contador++;
											} ?>	
										</select>
									</td>
								</tr>						
								<tr>
									<td>Entidad Bancaria</td>
									<td><input name="acboBanco" id="acboBanco" value="<?php echo $cboBanco ?>" type="text" class="cajaGrande"  maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>						
								<tr>
									<td>Código SWIFT Entidad Bancaria </td>
									<td><input id="acodswift" value="<?php echo $codswift ?>" type="text" class="cajaGrande" name="acodswift" size="15" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>						
								<tr>
									<td width="21%">Banco Intermediario</td>
									<td width="37%">
										<select id="cboBancoi" name="cboBancoi" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un Banco Intermediario</option>
											<?php
											$query_entidades="SELECT * FROM entidades WHERE borrado=0 ORDER BY nombreentidad ASC";
											$res_entidades=mysql_query($query_entidades);
											$contador=0;											
											while ($contador < mysql_num_rows($res_entidades)) { ?>
												<option value="<?php echo mysql_result($res_entidades,$contador,"codentidad");?>" <?php if(mysql_result($res_entidades,$contador,"codentidad") == $cboBancoi) { echo "selected"; }?> ><?php echo mysql_result($res_entidades,$contador,"nombreentidad");?></option>
												<? $contador++;
											} ?>
										</select>
									</td>
									<td width="42%" align="left" valign="top">Observaciones :</td>
								</tr>						
								<tr>
									<td>Código SWIFT Banco Intermediario</td>
									<td><input id="acodswifti" value="<?php echo $codswifti ?>" type="text" class="cajaGrande" name="acodswifti" size="15" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td width="44%" rowspan="7" align="left" valign="top">
										<textarea name="notasp" id="notasp" cols="40" rows="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"><?php echo $notasp; ?></textarea>
									</td>							
								</tr>							
								<tr>
									<td>Cuenta bancaria</td>
									<td><input id="acuentabanco" value="<?php echo $cuentabanco ?>" type="text" class="cajaGrande" name="acuentabanco" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Código postal </td>
									<td><input id="ncodpostal" value="<?php echo $codpostal ?>" type="text" class="cajaGrande" name="ncodpostal" maxlength="5" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Persona de Contacto</td>
									<td><input id="contactop" value="<?php echo $contactop ?>" type="text" class="cajaGrande" name="contactop" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>						
								<tr>
									<td>Móvil</td>
									<td><input id="amovil" value="<?php echo $movil ?>" name="amovil" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Dirección web </td>
									<td><input name="aweb" value="<?php echo $web ?>" type="text" class="cajaGrande" id="aweb" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
							</table>
						</div>
						<div id="botonBusqueda">
							<?php if ( $accion<>"ver" ) { ?>						
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validayenvia('<?php echo $valrut; ?>')" border="1" onMouseOver="style.cursor=cursor">
							<?php } ?>	
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden" >		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="id" name="id" value="<?php echo $codproveedor ?>" type="hidden">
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
