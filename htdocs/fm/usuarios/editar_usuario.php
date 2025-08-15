<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$id=$_GET["id"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	
	$idtabla=$_GET["idtabla"];	

	// MODIFICAR REGISTRO
	if ($accion=="modificar" or $accion=="ver") {
	
		$query = " SELECT jos_users.id as id, name, username, email, usertype, block, registerDate, lastvisitDate, ";
		$query.= " password, sendEmail, gid, activation, params, grupo_id, carga_usuario_local.id_local, carga_usuario_local.id as lid ";
		$query.= " FROM jos_users ";
		$query.= " LEFT JOIN carga_usuario_local ON carga_usuario_local.id_usuario=jos_users.id";
		$query.= " WHERE jos_users.id=$id ";
		$rs_query=mysql_query($query);

		$name=mysql_result($rs_query,0,"name");
		$username=mysql_result($rs_query,0,"username");
		$email=mysql_result($rs_query,0,"email");	
		$password=mysql_result($rs_query,0,"password");	
		$usertype=mysql_result($rs_query,0,"usertype");
		$block=mysql_result($rs_query,0,"block");
		$sendemail=mysql_result($rs_query,0,"sendEmail");
		$gid=mysql_result($rs_query,0,"gid");
		$registerdate=mysql_result($rs_query,0,"registerDate");
		$lastvisitdate=mysql_result($rs_query,0,"lastvisitDate");
		$activation=mysql_result($rs_query,0,"activation");
		$params=mysql_result($rs_query,0,"params");
		$idgrupo=mysql_result($rs_query,0,"grupo_id");
		$tablaid=mysql_result($rs_query,0,"id_local");
		$estado=mysql_result($rs_query,0,"block");
		
	}
	// NUEVO REGISTRO
	if ($accion=="nuevo") {
		if (isset($cadena_devuelta)) {
			// DEVUELTA DE GRABAR
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);  

			$name=$array_cadena_busqueda[1];	
			$username=$array_cadena_busqueda[2];	
			$email=$array_cadena_busqueda[3];		
			$usertype=$array_cadena_busqueda[4];	
			$block=$array_cadena_busqueda[5];	
			$registerdate=$array_cadena_busqueda[6];	
			$idgrupo=$array_cadena_busqueda[7];	
			$tablaid=$array_cadena_busqueda[8];		
			
		} else {
			$estado=0;
			$cadena_devuelta="";
			$nombre="";	$rut=""; $cboBanco=""; $cuentabanco=""; 
			$telefono=""; $movil=""; $email=""; $web=""; $cboPais="";  
			$Acbocategoria=1; $AcboVendedor=""; $AcboTransportes=""; $AcboFPago=""; $anombrecontacto=""; $girocliente=""; 
			$notas="Observación ..."; $dctocliente=0; $cbotarifa=0; $tablaid=0;
			$ciudad=''; $comuna=''; $direccion='';
			$registerdate=date("Y-m-d H:i:s");
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" language="javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>	
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">
		
		function cancelar() {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			location.href='/fm.php?p=<? echo $idtabla;?>';
		}     
		
		var cursor;
		if (document.all) {
		// Esta utilizando EXPLORER
		cursor='hand';
		} else {
		// Esta utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function validayenvia() {
			document.getElementById("formulario").submit(); 
		}			

		function inicio( accion ) {
			if (accion=="nuevo") {
				document.getElementById("nombre").focus();
			} 
			if (accion=="modificar") {
				document.getElementById("nombre").focus();
			}
		}		
		
		</script>
	</head>
	<body onload=inicio('<?php echo $accion ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="nuevo") { ?>	<div id="tituloForm" class="header">NUEVO USUARIO</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR USUARIO</div> <?php } ?>
					<?php if ($accion=="ver") { ?> <div id="tituloForm" class="header">VER USUARIO</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_usuario.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								
								<tr>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td width="6%" align="left" valign="top">&nbsp;</td>
							  </tr>
								<tr>
								  <td width="2%">&nbsp;</td>
									<td width="13%">Nombre</td>
									<td width="79%">
										<input value="<?php echo $name ?>" NAME="nombre" type="text" class="cajaGrande" id="nombre" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td align="left" valign="bottom">&nbsp;</td>
								</tr>								
								<tr>
								  <td>&nbsp;</td>
									<td>Username</td>
									<td>
										<input id="username" value="<?php echo $username ?>" name="username" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td>Mail</td>
									<td>
										<input NAME="email" value="<?php echo $email ?>" type="text" class="cajaGrande" id="email" size="35" maxlength="35" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>									
									</td>
									<td align="left" valign="bottom">&nbsp;</td>
								</tr>								
								<tr>
								  <td width="2%">&nbsp;</td>
									<td width="13%">Clave</td>
									<td width="79%"><input NAME="clave" type="text" class="cajaGrande" id="clave" size="60" maxlength="80" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Repita la Clave</td>
								  <td><input name="clave2" type="text" class="cajaGrande" id="clave2" size="60" maxlength="80" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>TipoUsuario</td>
								  <td>
									<select id="tipousuario" name="tipousuario" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<option value=""    >Seleccione Tipo Usuario</option>
										<option value="Registered" <?php if ("Registered" == $usertype) echo "selected"; ?> >Registrado</option>
										<option value="Super Administrator" <?php if ("Super Administrator" == $usertype) echo "selected"; ?> >Super Administrador</option>
									</select></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Fecha Modificacion</td>
								  <td>
									<input readonly value="<?php echo $registerdate?>" NAME="fecharegistro" type="text" class="cajaGrande" id="fecharegistro" size="60" maxlength="80" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									</td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Ultima Visita</td>
								  <td><input readonly value="<?php echo $lastvisitdate?>" NAME="ultimavisita" type="text" class="cajaGrande" id="ultimavisita" size="60" maxlength="80" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Perfil</td>
								  <td><select id="grupousuario" name="grupousuario" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								    <option value=0 >Seleccione un Perfil</option>
								    <?php $query_grupo="SELECT * FROM grupo_usuarios ORDER BY grupo ASC";
											$res_grupo=mysql_query($query_grupo);					  
											$contador=0;	
											while ($contador < mysql_num_rows($res_grupo)) { ?>
								    <option value="<?php echo mysql_result($res_grupo,$contador,"id")?>"  <?php if(mysql_result($res_grupo,$contador,"id") == $idgrupo) echo "selected"; ?> ><?php echo mysql_result($res_grupo,$contador,"grupo")?></option>
								    <? $contador++;
											} ?>
							      </select></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Local</td>
								  <td><select id="tablaid1" name="tablaid1" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								    <option value=0 >Seleccione un Local</option>
								    <?php $query_grupo="SELECT * FROM carga_locales ORDER BY nombre_local ASC";
											$res_grupo=mysql_query($query_grupo);					  
											$contador=0;	
											while ($contador < mysql_num_rows($res_grupo)) { ?>
								    <option value="<?php echo mysql_result($res_grupo,$contador,"id_local")?>"  <?php if(mysql_result($res_grupo,$contador,"id_local") == $tablaid) echo "selected"; ?> ><?php echo mysql_result($res_grupo,$contador,"nombre_local")?></option>
								    <? $contador++;
											} ?>
							      </select></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>Estado</td>
								  <td><select id="estado" name="estado" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								    <option value=0 <? if ( $estado==0 ) { echo "selected"; } ?> >Habilitado</option>
								    <option value=1 <? if ( $estado==1 ) { echo "selected"; } ?> >DesHabilitado</option>
							      </select></td>
								  <td align="left" valign="bottom">&nbsp;</td>
							  </tr>
								<tr>
								  <td width="2%">&nbsp;</td>
									<td width="13%">&nbsp;</td>
									<td width="79%">&nbsp;</td>
									
                                    <td align="left" valign="bottom">&nbsp;</td>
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
							<input id="id" name="id" value="<?php echo $id ?>" type="hidden">
							<input id="elrut" name="elrut" value="<?php echo $rut ?>" type="hidden">
							<input id="coddireccion" name="coddireccion" value="<?php echo $coddireccion ?>" type="hidden">
							<input id="idtabla" name="idtabla" value="<?php echo $idtabla ?>" type="hidden">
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
