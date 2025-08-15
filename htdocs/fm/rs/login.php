<?php 
	include ("tamanos.php"); 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");	
	
	$tamano_letra_login=50;
	$alto_boton_login=120;
	$ancho_boton_login=260;
?>
<html>
	<head>
		<title>Login</title>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />
		<script language="javascript">
		
			function inicio() {
				document.formulario.usuariotp.focus();			
			}		
			
			function busca_usuario() {
				document.formulario.submit();		
			}			
			
		</script>
	</head>
	<body onload=inicio()>
		<div id="portada" class="aspectomarco" style="background: url(portada_tablet.jpg) no-repeat center center; -webkit-background-size: cover; -moz-background-size: cover; -o-background-size: cover; background-size: cover;" >
			<div id="ingresaclave">
				<form id="formulario" name="formulario" method="post" action="index.php" >				
					<table align="center" class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
						<tr>
							<td width="4%" height="20" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >&nbsp;</td>
							<td width="12%" align="left">&nbsp;</td>
							<td width="28%" align="right">&nbsp;</td>
							<td width="56%" align="left"></td>
						</tr>
						<tr align="center">
							<td height="30" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >&nbsp;</td>
							<td height="30" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ></td>						  
							<td align="right">
								<select style="width:auto; height:auto; font-size:<? echo $tamano_letra_login;?>px" id="usuariotp" class="cajaMediana" name="usuariotp" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="-1" selected >USUARIO</option>
									<?php
									$busca_vendedor = " SELECT * FROM jos_users WHERE block=0 ORDER BY name ASC";
									$rs_vendedor=mysql_query($busca_vendedor);
									$contador_sel=0;
									while ( $contador_sel < mysql_num_rows($rs_vendedor) ) {  ?>
										<option value="<?php echo mysql_result($rs_vendedor,$contador_sel,"id"); ?>" ><?php echo "(".mysql_result($rs_vendedor,$contador_sel,"id").") ".mysql_result($rs_vendedor,$contador_sel,"name"); ?></option>
										<? $contador_sel++;
									} ?>									  
								</select>
							</td>
							<td align="left"></td>
						</tr>
						<tr>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
						</tr>						<tr>
							<td height="29" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >&nbsp;</td>
							<td height="29" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ></td>						  
							<td align="center">
								<input name="clave" type="password" id="clave" style="width:auto; height:auto; font-size:<? echo $tamano_letra_login;?>px" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="<? echo $clave; ?>" size="12" maxlength="12">
							</td>
							<td align="left">&nbsp;</td>
						</tr>
						<tr>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
						</tr>							
						<tr>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
							<td align="center">&nbsp;</td>
						</tr>							
						<tr>
							<td height="30" align="left" >&nbsp;</td>
							<td align="left">&nbsp;</td>
							<td align="center">
								<input style='width:<? echo $ancho_boton_login;?>px; height:<? echo $alto_boton_login;?>px; font-size:<? echo $tamano_letra_login;?>px' type="button" onClick="busca_usuario()" id="aceptacli" width="15" height="22" value="INGRESA" />
							</td>
							<td align="left"></td>
						</tr>
					</table>
				</form>	
			</div>
		</div>                
	</body>
</html>