<?php 
	header('Content-type: text/html; charset=utf-8');
    include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$desde_compras=$_GET["desde_compras"];	

	if ( $registro>0 ) { $accion="modificar"; } else { $accion="alta"; } 
	
	//$coddireccion=$_GET["coddireccion"];
	//$codcliente=$_GET["codcliente"];	
	//$puntero=$_GET["puntero"];	
	//$cadena_busqueda=$_GET["cadena_busqueda"];
	//$cadena_devuelta=$_GET["cadena_devuelta"];	
	//$accion="modificar";
	
	// Es una modificacion de Direccion 
	if ( $accion=="modificar") {
		$query="SELECT * FROM direcciones WHERE coddireccion=$registro";
		$rs_query=mysql_query($query);
		$codcliente=mysql_result($rs_query,0,"codcliente");
		$direccion=mysql_result($rs_query,0,"direccion");
		$cboPais=mysql_result($rs_query,0,"dircodpais");			
		$codprovincia=mysql_result($rs_query,0,"dircodprovincia");		
		$localidad=mysql_result($rs_query,0,"dirlocalidad");		
		$codpostal=mysql_result($rs_query,0,"dircodpostal");
		$telefono=mysql_result($rs_query,0,"dirtelefono");
		$movil=mysql_result($rs_query,0,"dirmovil");
		$email=mysql_result($rs_query,0,"diremail");
		//$AcboVendedor=mysql_result($rs_query,0,"codvendedorc");		
		$coddircli=mysql_result($rs_query,0,"coddircliente");
		$rut=mysql_result($rs_query,0,"rut");
		
		$query_cli="SELECT * FROM clientes WHERE codcliente=$codcliente";
		$rs_query_cli=mysql_query($query_cli);
		$nombre_clie=mysql_result($rs_query_cli,0,"nombre");
		$nif_clie=mysql_result($rs_query_cli,0,"nif");
		
	}
	if ( $accion=="alta") {
		$codcliente=0;
		$direccion='';
		$cboPais=0;			
		$codprovincia='';		
		$localidad='';		
		$codpostal='';
		$telefono='';
		$movil='';
		$email='';
		//$AcboVendedor=0;		
		$coddircli='';
		$nif_clie='';
	}
	
?>
<html>
	<head>
		<title>Principal</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
		<script language="javascript">
		
			function cancelar() {
				window.close();
			}

			// Valida y formatea el RUT 
			function val_rut() {
				rr=document.getElementById("arut").value;			
				var resultado=Rutdv(rr);
			}			
			
			//  Valida rut cliente
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el rut ingresado
			function getRut(e){
				var e=window.event || e;
				var letra = e.keyCode;
					
				if (letra==27) {
					document.getElementById("arut").value='';
					document.getElementById("nombre_cliente").value='';
					document.getElementById("arut").focus();
				} else {
					if ( letra==13) {
						document.getElementById("nombre_cliente").focus();
					}
				}	
			}		
			
			function validar_cliente(){
				var rut=document.getElementById("arut").value;
				miPopup = window.open("comprobarcliente.php?rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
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
		
			function enviarfor() {
				datos=true;	
				if ( document.getElementById("arut").value=='' ) { datos=false }
				if ( document.getElementById("nombre_cliente").value=='' ) { datos=false }
				if ( document.getElementById("Adireccion").value=='' ) { datos=false }
				if ( document.getElementById("Alocalidad").value=='' ) { datos=false }
				if ( document.getElementById("AcboProvincias").value=='' ) { datos=false }
				if ( document.getElementById("Ntelefono").value=='' ) { datos=false }
				if ( document.getElementById("AcboPais").value==0 ) { datos=false }
			
				if ( datos==true ) {
					if ( document.getElementById("accion").value=='modificar' ) {
						document.getElementById("formulario").submit();
					} 	
					if ( document.getElementById("accion").value=='alta' ) {
						validar_cliente();
						if ( document.getElementById("ret_val").value==1 ) { 
							document.getElementById("formulario").submit();
						}						
					} 	

				} else {
					alert( "Ingrese toda la informacion...." );
					inicio();
				}
			}	
			
			function inicio() {
				if ( document.getElementById("accion").value=='alta' ) {
					document.getElementById("arut").focus();
				}				
				if ( document.getElementById("accion").value=='modificar' ) {
					document.getElementById("Adireccion").focus();
				}				
			}				
		
		</script>
	</head>
	<body onload=inicio() >
		<div id="pagina">
			<?php if ($accion=="alta") { ?>	<div id="tituloForm" class="header">NUEVA DIRECCION</div> <?php } ?>
			<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR DIRECCION</div> <?php } ?>
			<div id="zonaContenido">
				<div align="center">
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_direccion.php?puntero=<?php echo $puntero?>" >
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>RUT</td>
									<td>
										<?php if ( $accion=="modificar" ) { ?>
											<input readonly name="arut" value="<?php echo strtoupper($nif_clie) ?>" type="text" class="cajaGrande" id="arut" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<?php } ?>
										<?php if ( $accion=="alta" ) { ?>
											<input onKeyUp="getRut(event);" onChange="val_rut()" name="arut" value="" type="text" class="cajaGrande" id="arut" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';validar_cliente();" >
										<?php } ?>
									</td>
								  <td>&nbsp;</td>
							  </tr>							  
								<tr>
									<td>&nbsp;</td>
									<td>CLIENTE</td>
									<td>
										<input readonly name="nombre_cliente" value="<?php echo strtoupper($nombre_clie) ?>" type="text" class="cajaGrande" id="nombre_cliente" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
								  <td>&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>DIRECCION</td>
								  <td><input name="Adireccion" value="<?php echo strtoupper($direccion) ?>" type="text" class="cajaGrande" id="Adireccion" size="45" maxlength="100" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>COMUNA</td>
								  <td><input name="Alocalidad" value="<?php echo strtoupper($localidad) ?>" type="text" class="cajaGrande" id="Alocalidad" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>CIUDAD</td>
								  <td><input name="AcboProvincias" value="<?php echo strtoupper($codprovincia) ?>" type="text" class="cajaGrande" id="AcboProvincias" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
							  </tr>
								<tr>
								  <td width="10%">&nbsp;</td>
									<td width="42%">TELEFONO</td>
									<td width="41%"><input id="Ntelefono" value="<?php echo $telefono ?>" name="Ntelefono" type="text" class="cajaGrande" maxlength="35" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td width="7%">&nbsp;</td>
								</tr>					  

								<tr>
								  <td>&nbsp;</td>
								  <td>CELULAR</td>
								  <td><input id="Nmovil" value="<?php echo $movil ?>" name="Nmovil" type="text" class="cajaGrande" maxlength="35" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
								</tr>								
								
								<tr>
								  <td>&nbsp;</td>
								  <td>MAIL</td>
								  <td><input name="Aemail" value="<?php echo $email ?>" type="text" class="cajaGrande" id="Aemail" size="35" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
								</tr>
								
								<tr>
								  <td>&nbsp;</td>
									<td>PAIS</td>
									<?php
									$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
									$res_pais=mysql_query($query_pais);
									$contador=0;
									?>										
									<td><select id="AcboPais" name="AcboPais" class="cajaGrande"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									  <option value="0" selected>Seleccione Pais</option>
									  <?php
										while ($contador < mysql_num_rows($res_pais)) { ?>
									  <option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombrepais"))?></option>
									  <? $contador++;
										} ?>
								    </select></td>
							  
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
							</table>
						</div>
						<div id="botonBusqueda">
							<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="enviarfor()" border="1" onMouseOver="style.cursor=cursor">
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar('<? echo $puntero?>')" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden">		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="codcliente" name="codcliente" value="<?php echo $codcliente ?>" type="hidden">
							<input id="coddireccion" name="coddireccion" value="<?php echo $registro ?>" type="hidden">							
							<input id="ret_val" name="ret_val" value=0 type="hidden">							
							<input id="rut_cli" name="rut_cli" value="<?php echo $nif_clie ?>" type="hidden">							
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
