<?php
	include ("../conectar.php"); 	
	
	$id=$_GET["id"];
	$nombre=$_GET["name"];
	$grupo=$_GET["groups_name"];
	$usuario=$_GET["username"];
	$mail=$_GET["email"];
	$tipo=$_GET["usertype"];
	$estado=$_GET["estado"];

?>	
<html>
	<head>
		<title>Relacion de Precios</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
			ventanaX = 725;
			ventanaY = 420; 
			self.resizeTo(ventanaX,ventanaY);

			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
						
			function enviar() {
				var listagrupo=document.getElementById("listagrupo").value;
				if (listagrupo==99999) {
					alert ("Debe seleccionar un grupo ...");
					document.getElementById("listagrupo").focus();					
				} else {
					document.getElementById("formulario").submit();
				}
			}
			
		</script>
	</head>

	<body >
		<div id="pagina">
			<div id="zonaContenido">
				<div id="tituloForm2" class="header">ADMINISTRAR GRUPOS DE USUARIOS</div>
				<div id="frmBusqueda2">
					<div align="center">
						<form id="formulario" name="formulario" method="post" action="cambiagrupo.php" target="frame_resultado">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>
								<tr>
								  <td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td align="right">&nbsp;</td>
								  <td align="left">Nombre</td>
								  <td><input readonly id="nombre" name="nombre" type="text" class="cajaMediana" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
								  <td>Mail</td>
								  <td valign="middle"><input readonly id="mail" name="mail" type="text" class="cajaMediana" maxlength="45" value="<? echo $mail?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							  </tr>
								<tr>
								  <td align="right">&nbsp;</td>
								  <td align="left">Usuario</td>
								  <td><input readonly id="usuario" name="usuario" type="text" class="cajaMediana" maxlength="45" value="<? echo $usuario?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
								  <td>Tipo</td>
								  <td valign="middle"><input readonly id="tipo" name="tipo" type="text" class="cajaMediana" maxlength="45" value="<? echo $tipo?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							  </tr>
								<tr>
								  <td align="right">&nbsp;</td>
								  <td align="left">Grupo</td>
								  <td><input readonly id="grupo" name="grupo" type="text" class="cajaMediana" maxlength="45" value="<? echo $grupo?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td>&nbsp;</td>
								  <td>Estado</td>
								  <td valign="middle"><input readonly id="estado" name="estado" type="text" class="cajaMediana" maxlength="45" value="<? echo $estado?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							  </tr>
								<tr>
								  <td width="1%" align="right">&nbsp;</td>
									<td width="18%" align="left">&nbsp;</td>
									<td width="19%">&nbsp;</td>
									<td width="10%">&nbsp;</td>
									<td width="12%">&nbsp;</td>
									<td width="40%" valign="middle">&nbsp;</td>
								</tr>

								<tr>
								  <td align="right">&nbsp;</td>
								  <td height="26" align="left">Seleccione Grupo :</td>
								  <td>
								  
								<select id="listagrupo" name="listagrupo" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value=99999>Seleccione un Grupo</option>
									<?php $query_grupo="SELECT * FROM jos_docman_groups ORDER BY groups_name ASC";
									$res_grupo=mysql_query($query_grupo);					  
									$contador=0;	
									while ($contador < mysql_num_rows($res_grupo)) { ?>
										<option value="<?php echo mysql_result($res_grupo,$contador,"groups_id")?>"  <?php if(mysql_result($res_grupo,$contador,"groups_id") == $listagrupo) echo "selected"; ?> ><?php echo mysql_result($res_grupo,$contador,"groups_name")?></option>
									<? $contador++;
									} ?>
								</select>								  
								  
								  
								  </td>
								  <td>&nbsp;</td>
								  <td>Seleccione :</td>
								  <td align="left" valign="middle"><label>
								    <input type="radio" name="GrupoOpciones1" value="0" id="GrupoOpciones1_0" checked="true">
								    Agregar</label>
								    <br>
                                    <label>
                                      <input type="radio" name="GrupoOpciones1" value="1" id="GrupoOpciones1_1">
                                      Elimnar
                                    </label></td>
							  </tr>
								<tr>
								  <td align="right">&nbsp;</td>
								  <td height="23" align="left">Asociar Promotor:</td>
								  <td><select id="listagrupo2" name="listagrupo2" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								    <option value=99999>Seleccione Promotor</option>
								    <?php $query_grupo="SELECT * FROM vendedores ORDER BY nombre ASC";
									$res_grupo=mysql_query($query_grupo);					  
									$contador=0;	
									while ($contador < mysql_num_rows($res_grupo)) { ?>
								    <option value="<?php echo mysql_result($res_grupo,$contador,"codvendedor")?>"  <?php if(mysql_result($res_grupo,$contador,"codvendedor") == $codvendedor) echo "selected"; ?> ><?php echo mysql_result($res_grupo,$contador,"nombre")?></option>
								    <? $contador++;
									} ?>
							      </select></td>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								  <td align="left" valign="middle">&nbsp;</td>
							  </tr>
								<tr>
								  <td align="right">&nbsp;</td>
									<td align="left"><p>&nbsp;</p></td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								  <td>&nbsp;</td>
									<td align="left" valign="middle">&nbsp;</td>
								</tr>
							</table>										
							<br>
							<div align="center">
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="enviar()"  border="1" onMouseOver="style.cursor=cursor"> 
								<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
							</div>
							<br>
							<table width="100%" id="tabla_resultado" name="tabla_resultado" style="display:none" align="center">
								<tr>
									<td>
										<iframe width="0%" height="0" id="frame_resultado" name="frame_resultado">
											<ilayer width="0%" height="0" id="frame_resultado" name="frame_resultado"></ilayer>
										</iframe>
									</td>
								</tr>
							</table>		
							<input type="hidden" id="id" name="id" value="<?php echo $id ?>">
							</tr>							
						</form>	
					</div>
				</div>
			</div>
		</div>	
	</body>
</html>
