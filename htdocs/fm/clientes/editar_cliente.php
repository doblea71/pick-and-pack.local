<?php 
	header('Content-Type: text/html; charset=UTF-8');
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codcliente=$_GET["codcliente"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	

	// MODIFICAR REGISTRO
	if ($accion=="modificar" or $accion=="ver") {
		$query="SELECT * FROM clientes WHERE codcliente='$codcliente'";
		$rs_query=mysql_query($query);
		$nombre=mysql_result($rs_query,0,"nombre");
		$rut=mysql_result($rs_query,0,"nif");
		$cboPais=mysql_result($rs_query,0,"codpais");	
		$cboBanco=mysql_result($rs_query,0,"codentidad");	
		$cuentabanco=mysql_result($rs_query,0,"cuentabancaria");
		$telefono=mysql_result($rs_query,0,"telefono");
		$movil=mysql_result($rs_query,0,"movil");
		$email=mysql_result($rs_query,0,"email");				$web=mysql_result($rs_query,0,"web");
		$Acbocategoria=mysql_result($rs_query,0,"codcategoria");
		$AcboVendedor=mysql_result($rs_query,0,"codVendedor");
		$AcboTransportes=mysql_result($rs_query,0,"codTransporte");
		$AcboFPago=mysql_result($rs_query,0,"codFormaPago");
		$anombrecontacto=mysql_result($rs_query,0,"contacto");
		$girocliente=mysql_result($rs_query,0,"girocliente");
		$notas=mysql_result($rs_query,0,"notas");		
		$dctocliente=mysql_result($rs_query,0,"dctoc");		
		$cbotarifa=mysql_result($rs_query,0,"codtarifa");		
		
		$rs_query_dir = " SELECT * FROM direcciones WHERE codcliente='$codcliente' order by coddireccion ASC"; 
		$rs_op_dir=mysql_query($rs_query_dir);

		$nrows_dir = mysql_num_rows($rs_op_dir);
		if ( 0 < $nrows_dir ) { 
			$coddireccion=mysql_result($rs_op_dir,0,"coddireccion");
			$ciudad=mysql_result($rs_op_dir,0,"dircodprovincia");
			$comuna=mysql_result($rs_op_dir,0,"dirlocalidad");
			$direccion=mysql_result($rs_op_dir,0,"direccion");
			$email=mysql_result($rs_op_dir,0,"diremail");
			$telefono=mysql_result($rs_op_dir,0,"dirtelefono");
			$movil=mysql_result($rs_op_dir,0,"dirmovil");
		} else {
			//$ciudad='';			
			//$comuna='';			
			//$direccion='';			
		}	
		
	}
	// NUEVO REGISTRO
	if ($accion=="nuevo") {
		if (isset($cadena_devuelta)) {
			// DEVUELTA DE GRABAR
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);  
			
			$rut=$array_cadena_busqueda[1];	
			$nombre=$array_cadena_busqueda[2];
			$girocliente=$array_cadena_busqueda[3];
			$Acbocategoria=$array_cadena_busqueda[4];
			$AcboVendedor=$array_cadena_busqueda[5];
			$AcboTransportes=$array_cadena_busqueda[6];
			$AcboFPago=$array_cadena_busqueda[7];
			$cboPais=$array_cadena_busqueda[8];
			$cboBanco=$array_cadena_busqueda[9];
			$cuentabanco=$array_cadena_busqueda[10];
			$anombrecontacto=$array_cadena_busqueda[11];				
			$telefono=$array_cadena_busqueda[12];
			$movil=$array_cadena_busqueda[13];
			$email=$array_cadena_busqueda[14];
			$web=$array_cadena_busqueda[15];
			$notas=$array_cadena_busqueda[16];			
			$dctocliente=$array_cadena_busqueda[17];			
			$cbotarifa=$array_cadena_busqueda[18];			

			$ciudad=$array_cadena_busqueda[19];			
			$comuna=$array_cadena_busqueda[20];			
			$direccion=$array_cadena_busqueda[21];			
			
		} else {
			$cadena_devuelta="";
			$nombre="";	$rut=""; $cboBanco=""; $cuentabanco=""; 
			$telefono=""; $movil=""; $email=""; $web=""; $cboPais="";  
			$Acbocategoria=1; $AcboVendedor=""; $AcboTransportes=""; $AcboFPago=""; $anombrecontacto=""; $girocliente=""; 
			$notas="Observaci�n ..."; $dctocliente=0; $cbotarifa=0;
			$ciudad=''; $comuna=''; $direccion='';
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
		<script language="javascript">
		
		function cancelar() {
			//cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			//location.href="index.php?cadena_busqueda=" + cadena_busqueda;
			window.close();
		}     
		
		var cursor;
		if (document.all) {
		// EstÃ¡ utilizando EXPLORER
		cursor='hand';
		} else {
		// EstÃ¡ utilizando MOZILLA/NETSCAPE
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

		function inicio( accion ) {
			if (accion=="nuevo") {
				document.getElementById("arut").focus();
			} 
			if (accion=="modificar") {
				document.getElementById("Anombre").focus();
			}
			if (accion=="ver") {
				document.getElementById("direccion").readOnly=true;
				document.getElementById("comuna").readOnly=true;
				document.getElementById("ciudad").readOnly=true;
				
				document.getElementById("arut").readOnly=true;
				document.getElementById("dctocliente").readOnly=true;
				document.getElementById("Anombre").readOnly=true;
				document.getElementById("girocliente").readOnly=true;
				document.getElementById("acuentabanco").readOnly=true;
				document.getElementById("anombrecontacto").readOnly=true;
				document.getElementById("Atelefono").readOnly=true;
				document.getElementById("amovil").readOnly=true;
				document.getElementById("Aemail").readOnly=true;
				document.getElementById("aweb").readOnly=true;
				document.getElementById("notas").readOnly=true;
				document.getElementById("Acbocategoria").disabled=true;
				document.getElementById("AcboVendedor").disabled=true;
				document.getElementById("AcboTransportes").disabled=true;
				document.getElementById("AcboFPago").disabled = true;	
				document.getElementById("AcboPais").disabled = true;	
				document.getElementById("AcboBanco").disabled = true;	
				document.getElementById("cbotarifa").disabled = true;	
			}			
		}		
		
		</script>
	</head>
	<body onload=inicio('<?php echo $accion ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="nuevo") { ?>	<div id="tituloForm" class="header">NUEVO CLIENTE</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR CLIENTE</div> <?php } ?>
					<?php if ($accion=="ver") { ?> <div id="tituloForm" class="header">VER CLIENTE</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_cliente.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								
								<tr>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td colspan="3" align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
									<td><?php echo $nombrerut; ?></td>
									<td>
										<input  onchange="val_rut('<?php echo $valrut; ?>')" <?php if($accion == "modificar") echo "readonly" ?>  id="arut" value="<?php echo $rut ?>" type="text" class="cajaMediana" NAME="arut" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
								<tr>
									<td width="17%">Nombre</td>
									<td width="36%">
										<input value="<?php echo $nombre ?>" NAME="Anombre" type="text" class="cajaGrande" id="Anombre" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="bottom">Direccion</td>
								</tr>								
								<tr>
									<td>Tel&eacute;fono de Contacto </td>
									<td>
										<input id="Atelefono" value="<?php echo $telefono ?>" name="Atelefono" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top"><input value="<?php echo $direccion ?>" name="direccion" type="text" class="cajaGrande" id="direccion" size="50" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Mail</td>
									<td>
										<input NAME="Aemail" value="<?php echo $email ?>" type="text" class="cajaGrande" id="Aemail" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>									
									</td>
									<td colspan="3" align="left" valign="bottom">Comuna:</td>
								</tr>								
								<tr>
									<td width="17%">Giro del Cliente</td>
									<td width="36%"><input value="<?php echo $girocliente ?>" NAME="girocliente" type="text" class="cajaGrande" id="girocliente" size="60" maxlength="80" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td colspan="3" align="left" valign="top"><input value="<?php echo $comuna ?>" name="comuna" type="text" class="cajaGrande" id="comuna" size="50" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td width="17%">Categoria</td>
									<td width="36%">
										<select id="Acbocategoria" name="Acbocategoria" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value=0 >Seleccione una categoria</option>
											<option value=1 <?php if(  $Acbocategoria == 1 ) { echo "selected"; } ?> >Detalle</option>
											<option value=2 <?php if(  $Acbocategoria == 2 ) { echo "selected"; } ?> >Mayorista</option>
											<option value=3 <?php if(  $Acbocategoria == 3 ) { echo "selected"; } ?> >Catalogo</option>
										</select>
									</td>
									
                                    <td colspan="3" align="left" valign="bottom">Ciudad:</td>
							    </tr>						

								<?php
								$query_vendedor="SELECT * FROM vendedores WHERE borrado=0 ORDER BY codvendedor ASC";
								$res_vendedor=mysql_query($query_vendedor);
								$contador=0;
								if ($accion=="nuevo") { $AcboVendedor=mysql_result($res_vendedor,0,"codvendedor"); }
								$query_vendedor="SELECT * FROM vendedores WHERE borrado=0 ORDER BY nombre ASC";
								$res_vendedor=mysql_query($query_vendedor);								
								?>
								<tr>
									<td width="17%">Vendedor</td>
									<td width="36%">
										<select id="AcboVendedor" name="AcboVendedor" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un vendedor</option>
											<?php
											while ($contador < mysql_num_rows($res_vendedor)) { ?>
												<option value="<?php echo mysql_result($res_vendedor,$contador,"codvendedor")?>" <?php if(mysql_result($res_vendedor,$contador,"codvendedor") == $AcboVendedor) echo "selected"; ?>  ><?php echo mysql_result($res_vendedor,$contador,"nombre")?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
									<td colspan="3" align="left" valign="bottom"><input value="<?php echo $ciudad ?>" name="ciudad" type="text" class="cajaGrande" id="ciudad" size="50" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							    </tr>

								<?php
								$query_transporte="SELECT * FROM transporte WHERE borrado=0 ORDER BY codtransporte ASC";
								$res_transp=mysql_query($query_transporte);
								$contador=0;
								if ($accion=="nuevo") { $AcboTransportes=mysql_result($res_transp,0,"codtransporte"); }			
								$query_transporte="SELECT * FROM transporte WHERE borrado=0 ORDER BY nombre ASC";
								$res_transp=mysql_query($query_transporte);								
								?>
								<tr>
									<td width="17%">Transporte</td>
									<td width="36%">
										<select id="AcboTransportes" name="AcboTransportes" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un transporte</option>
											<?php
											while ($contador < mysql_num_rows($res_transp)) { ?>
												<option value="<?php echo mysql_result($res_transp,$contador,"codtransporte")?>" <?php if(mysql_result($res_transp,$contador,"codtransporte") == $AcboTransportes) echo "selected"; ?>  ><?php echo mysql_result($res_transp,$contador,"nombre")?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
                                    <td width="8%">Descuento : %</td>
                                    <td width="1%"></td>
                                    <td width="38%"><input name="dctocliente" value="<?php echo $dctocliente ?>" type="text" class="cajaPequena" id="dctocliente" size="10" maxlength="2" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<?php
								$query_formapago="SELECT * FROM formapago WHERE borrado=0 ORDER BY codformapago ASC";
								$res_formapago=mysql_query($query_formapago);
								$contador=0;
								if ($accion=="nuevo") { $AcboFPago=mysql_result($res_formapago,0,"codformapago"); }	
								$query_formapago="SELECT * FROM formapago WHERE borrado=0 ORDER BY nombrefp ASC";
								$res_formapago=mysql_query($query_formapago);								
								?>
								<tr>
									<td width="17%">Forma de pago</td>
									<td width="36%">
										<select id="AcboFPago" name="AcboFPago" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una forma de pago</option>
											<?php
											while ($contador < mysql_num_rows($res_formapago)) { ?>
												<option value="<?php echo mysql_result($res_formapago,$contador,"codformapago")?>" <?php if(mysql_result($res_formapago,$contador,"codformapago") == $AcboFPago) echo "selected"; ?> ><?php echo mysql_result($res_formapago,$contador,"nombrefp")?></option>
												<? $contador++;
											} ?>	
										</select>
									</td>
                                    <td>Tarifa</td><td></td><td><select id="cbotarifa" name="cbotarifa" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                                      <option value="0" selected >Seleccione una tarifa</option>
                                      <?php  
												$query_tarifa="SELECT * FROM tarifas WHERE borrado=0 ORDER BY codtarifa ASC";
												$res_tarifa=mysql_query($query_tarifa);
												$contador=0;
												while ($contador < mysql_num_rows($res_tarifa)) { ?>
                                      <option value="<?php echo mysql_result($res_tarifa,$contador,"codtarifa")?>" <?php if(mysql_result($res_tarifa,$contador,"codtarifa") == $cbotarifa) echo "selected"; ?>  ><?php echo "(".mysql_result($res_tarifa,$contador,"tarifa")." %)  ".mysql_result($res_tarifa,$contador,"nombretarifa")?></option>
                                      <? $contador++;
												} ?>
                                    </select></td>
								</tr>						
								
								<?php
								$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY codpais ASC";
								$res_pais=mysql_query($query_pais);
								$contador=0;
								if ($accion=="nuevo") { $cboPais=mysql_result($res_pais,0,"codpais"); }									
								$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
								$res_pais=mysql_query($query_pais);
								?>
								<tr>
									<td width="17%">Pais del Cliente</td>
									<td width="36%"><select id="AcboPais" name="AcboPais" class="cajaGrande"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="0">Seleccione un Pais</option>
										<?php
										while ($contador < mysql_num_rows($res_pais)) { ?>
											<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) echo "selected"; ?> ><?php echo mysql_result($res_pais,$contador,"nombrepais")?></option>
											<? $contador++;
										} ?>				
										</select>
									</td>
									<td colspan="3" align="left" valign="bottom">Observaciones :</td>
								</tr>					  
								
								<?php
								$query_entidades="SELECT * FROM entidades WHERE borrado=0 ORDER BY codentidad ASC";
								$res_entidades=mysql_query($query_entidades);
								$contador=0;
								if ($accion=="nuevo") { $cboBanco=mysql_result($res_entidades,0,"codentidad"); }	
								$query_entidades="SELECT * FROM entidades WHERE borrado=0 ORDER BY nombreentidad ASC";
								$res_entidades=mysql_query($query_entidades);								
								?>
								<tr>
									<td width="17%">Entidad Bancaria</td>
									<td width="36%">
										<select id="AcboBanco" name="AcboBanco" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una Entidad Bancaria</option>
											<?php
											while ($contador < mysql_num_rows($res_entidades)) { ?>
												<option value="<?php echo mysql_result($res_entidades,$contador,"codentidad")?>" <?php if(mysql_result($res_entidades,$contador,"codentidad") == $cboBanco) echo "selected"; ?> ><?php echo mysql_result($res_entidades,$contador,"nombreentidad")?></option>
												<? $contador++;
											} ?>
										</select>
									</td>
									<td colspan="3" rowspan="7" align="left" valign="top"><textarea name="notas" id="notas" cols="40" rows="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"><?php echo $notas ?></textarea></td>
								</tr>
								<tr>
									<td>Cuenta bancaria</td>
									<td><input id="acuentabanco" value="<?php echo $cuentabanco ?>" type="text" class="cajaGrande" NAME="acuentabanco" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Nombre contacto</td>
									<td><input id="anombrecontacto" name="anombrecontacto" value="<?php echo $anombrecontacto ?>" type="text" class="cajaGrande" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>						
								<tr>
									<td>M&oacute;vil de Contacto</td>
									<td><input id="amovil" value="<?php echo $movil ?>" name="amovil" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Direcci&oacute;n web </td>
									<td><input NAME="aweb" value="<?php echo $web ?>" type="text" class="cajaGrande" id="aweb" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
							</table>
						</div>
						<div id="botonBusqueda">
							<?php if ($accion<>"ver" ) { ?>						
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validayenvia('<?php echo $valrut; ?>')" border="1" onMouseOver="style.cursor=cursor">
							<?php } ?>	
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden">		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="id" name="id" value="<?php echo $codcliente ?>" type="hidden">
							<input id="elrut" name="elrut" value="<?php echo $rut ?>" type="hidden">
							<input id="coddireccion" name="coddireccion" value="<?php echo $coddireccion ?>" type="hidden">
							<input id="femail" name="femail" value="<?php echo $email ?>" type="hidden">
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
