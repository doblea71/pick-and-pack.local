<?
	header('Content-Type: text/html; charset=UTF-8');
	include ("../conectar.php"); 
	
	// NUEVO REGISTRO
	$accion="nuevo";
	$cadena_devuelta="";
	$nombre="";	$rut=""; $cboBanco=""; $cuentabanco=""; 
	$telefono=""; $movil=""; $email=""; $web=""; $cboPais="";  
	$Acbocategoria=""; $AcboVendedor=""; $AcboTransportes=""; $AcboFPago=""; $anombrecontacto="Contacto"; $girocliente=""; 
	$notas="Observacion ...";
	
	$ciudad=''; $comuna=''; $direccion='';
	
?>
<html>
	<head>
	<title>Ingresar Cliente</title>
	<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
	<script type="text/javascript" src="../funciones/validar.js"></script>
	<script type="text/javascript" src="../funciones/valrut.js"></script>	
	<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	<script language="javascript">
			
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

		function inicio( accion ) {
			document.getElementById("arut").focus();
		}		
		
		//  Valida codigo cliente
		//  Presionando tecla ESC se limpian los campos 
		//  Presionando tecla ENTER se valida el codigo ingresado
		//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
		function getRut(e){
			var e=window.event || e;
			var letra = e.keyCode;
				
			if (letra==27) {
				limpiaheader();
				document.getElementById("arut").focus();
			}
			else {
				codigo=document.getElementById("arut").value;
				if (codigo.length>=12 || letra==13) {
					validarcliente2();
				}
			}	
		}		

		function validarcliente2(){
			var rut=document.getElementById("arut").value;
			miPopup = window.open("comprobarnuevocliente.php?rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
		}		

		function limpiaheader(){
			document.getElementById("nombre").value="";
			document.getElementById("arut").value="";
			document.getElementById("cboDireccion").length=0;
			document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
			document.getElementById("cboDireccion").options.length=1;
			document.getElementById("codcliente").value="";			
			document.getElementById("codvendedor").length=0;
			document.getElementById("codvendedor").options[0]=new Option("Seleccione el vendedor");
			document.getElementById("codvendedor").options.length=1;				
		}			
		
	</script>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<div id="tituloForm" class="header">NUEVO CLIENTE</div>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="../clientes/guardar_cliente.php?puntero=desdeclientes">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
									<td><?php echo $nombrerut; ?></td>
									<td>
										<input  onKeyUp="getRut(event);" onChange="val_rut('<?php echo $valrut; ?>')" <?php if($accion == "modificar") echo "readonly" ?>  id="arut" value="<?php echo $rut ?>" type="text" class="cajaMediana" NAME="arut" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td width="41%" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
								<tr>
									<td width="22%">Nombre</td>
									<td width="37%">
										<input value="<?php echo $nombre ?>" NAME="Anombre" type="text" class="cajaGrande" id="Anombre" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td width="41%" align="left" valign="bottom">Direccion:</td>
								</tr>								
								<tr>
									<td>Tel&eacute;fono de Contacto </td>
									<td>
										<input id="Atelefono" value="<?php echo $telefono ?>" name="Atelefono" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td width="41%" align="left" valign="top"><input id="direccion" value="<?php echo $direccion ?>" name="direccion" type="text" class="cajaGrande" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								<tr>
									<td>Mail</td>
									<td>
										<input NAME="femail" value="<?php echo $email ?>" type="text" class="cajaGrande" id="femail" size="35" maxlength="35" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ></a>									
									</td>
									<td width="41%" align="left" valign="bottom">Comuna:</td>
								</tr>								
								<tr>
									<td width="22%">Giro del Cliente</td>
									<td width="37%"><input value="<?php echo $girocliente ?>" NAME="girocliente" type="text" class="cajaGrande" id="girocliente" size="60" maxlength="80" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td width="41%" align="left" valign="top"><input id="comuna" value="<?php echo $comuna ?>" name="comuna" type="text" class="cajaGrande" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
								
								<?php
									$query_cat="SELECT * FROM categorias WHERE borrado=0 ORDER BY codcategoria ASC";
									$res_cat=mysql_query($query_cat);
									$contador=0;
									if ($accion=="nuevo") { $Acbocategoria=mysql_result($res_cat,0,"codcategoria"); }
									$query_cat="SELECT * FROM categorias WHERE borrado=0 ORDER BY nombrecategoria ASC";
									$res_cat=mysql_query($query_cat);									
								?>
								<tr>
									<td width="22%">Categoria</td>
									<td width="37%">
										<select id="Acbocategoria" name="Acbocategoria" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una categoria</option>
											<?php
											while ($contador < mysql_num_rows($res_cat)) { ?>
												<option value="<?php echo mysql_result($res_cat,$contador,"codcategoria")?>"  <?php if(mysql_result($res_cat,$contador,"codcategoria") == $Acbocategoria) echo "selected"; ?> ><?php echo mysql_result($res_cat,$contador,"nombrecategoria")?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
									<td width="41%" align="left" valign="bottom">Ciudad:</td>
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
									<td width="22%">Vendedor</td>
									<td width="37%">
										<select id="AcboVendedor" name="AcboVendedor" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un vendedor</option>
											<?php
											while ($contador < mysql_num_rows($res_vendedor)) { ?>
												<option value="<?php echo mysql_result($res_vendedor,$contador,"codvendedor")?>" <?php if(mysql_result($res_vendedor,$contador,"codvendedor") == $AcboVendedor) echo "selected"; ?>  ><?php echo mysql_result($res_vendedor,$contador,"nombre")?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
									<td width="41%" align="left" valign="top"><input id="ciudad" value="<?php echo $ciudad ?>" name="ciudad" type="text" class="cajaGrande" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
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
									<td width="22%">Transporte</td>
									<td width="37%">
										<select id="AcboTransportes" name="AcboTransportes" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione un transporte</option>
											<?php
											while ($contador < mysql_num_rows($res_transp)) { ?>
												<option value="<?php echo mysql_result($res_transp,$contador,"codtransporte")?>" <?php if(mysql_result($res_transp,$contador,"codtransporte") == $AcboTransportes) echo "selected"; ?>  ><?php echo mysql_result($res_transp,$contador,"nombre")?></option>
												<? $contador++;
											} ?>				
										</select>
									</td>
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
									<td width="22%">Forma de pago</td>
									<td width="37%">
										<select id="AcboFPago" name="AcboFPago" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una forma de pago</option>
											<?php
											while ($contador < mysql_num_rows($res_formapago)) { ?>
												<option value="<?php echo mysql_result($res_formapago,$contador,"codformapago")?>" <?php if(mysql_result($res_formapago,$contador,"codformapago") == $AcboFPago) echo "selected"; ?> ><?php echo mysql_result($res_formapago,$contador,"nombrefp")?></option>
												<? $contador++;
											} ?>	
										</select>
									</td>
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
									<td width="22%">Pais del Cliente</td>
									<td width="37%"><select id="AcboPais" name="AcboPais" class="cajaGrande"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="0">Seleccione un Pais</option>
										<?php
										while ($contador < mysql_num_rows($res_pais)) { ?>
											<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) echo "selected"; ?> ><?php echo mysql_result($res_pais,$contador,"nombrepais")?></option>
											<? $contador++;
										} ?>				
										</select>
									</td>
									<td width="41%" align="left" valign="top">Observaciones :</td>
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
									<td width="22%">Entidad Bancaria</td>
									<td width="37%">
										<select id="AcboBanco" name="AcboBanco" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
											<option value="0">Seleccione una Entidad Bancaria</option>
											<?php
											while ($contador < mysql_num_rows($res_entidades)) { ?>
												<option value="<?php echo mysql_result($res_entidades,$contador,"codentidad")?>" <?php if(mysql_result($res_entidades,$contador,"codentidad") == $cboBanco) echo "selected"; ?> ><?php echo mysql_result($res_entidades,$contador,"nombreentidad")?></option>
												<? $contador++;
											} ?>
										</select>
									</td>
									<td width="41%" rowspan="7" align="left" valign="top">
										<textarea name="notas" id="notas" cols="40" rows="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"><?php echo $notas ?></textarea>
									</td>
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
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden">		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="id" name="id" value="<?php echo $codcliente ?>" type="hidden">
							<input id="elrut" name="elrut" value="<?php echo $rut ?>" type="hidden">
						</div>
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>					  
					</form>
				</div>
			</div>
		</div>	</body>
</html>
