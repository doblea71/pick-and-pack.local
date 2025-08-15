<?php 
	include ("tamanos.php"); 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");	

	$usuariotp=$_POST["usuariotp"];
	$clave=$_POST["clave"];
	$parametro=$_POST["parametro"];

	$loginventas=param( 'loginventas', 'estado' );
	if ( $loginventas==1 ) {
		$parametro='SINLOGIN';			
	}		
	
	if ($parametro=='SINLOGIN') {
		$query_operacion = " SELECT * FROM jos_users WHERE username='supervisor'";
		$rs_operacion=mysql_query($query_operacion);	

		if ( 0<mysql_num_rows($rs_operacion) ) {			
			$id_user=mysql_result($rs_operacion,0,"id");	
			?><script>
				location.href="index.php?user_id=<? echo $id_user ?>";
			</script><?		
		}
	} 		
	
	if ($parametro=='VALIDA') {

		$clave=MD5($clave);
		$query_operacion = " SELECT * FROM jos_users WHERE username='$usuariotp' AND password='$clave'";
		$rs_operacion=mysql_query($query_operacion);	

		if ( 0<mysql_num_rows($rs_operacion) ) {			
			$id_user=mysql_result($rs_operacion,0,"id");	
			?><script>
				location.href="index.php?user_id=<? echo $id_user ?>";
			</script><?		
		} else {
			?><script>
				alert( "Ingrese usuario y clave ..." );
			</script><?		
			$usuariotp='';
			$clave='';
		}
	} 	
?>
<html>
	<head>
		<title>Login</title>
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />
		<script language="javascript">
		
			function inicio() {
				document.formulario.usuariotp.focus();			
			}		
			
			function busca_usuario() {
				usuariotp=document.getElementById("usuariotp").value;			
				clave=document.getElementById("clave").value;			
				document.getElementById("parametro").value='VALIDA';			
				document.formulario.submit();		
			}			
			
		</script>
	</head>
	<body onload=inicio()>
		<div id="productos" class="aspectomarco" style="width:100%; height:300px" >
			<div id="buscaproductos">
			  <form id="formulario" name="formulario" method="post" action="login.php" >				
			  <table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0 >
					<tr>
						<td width="4%" height="20" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >&nbsp;</td>
					  <td width="12%" align="left">&nbsp;</td>
						<td width="28%" align="right">&nbsp;</td>
						<td width="56%" align="left"></td>
				</tr>
					<tr>
						<td height="30" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >&nbsp;</td>
					  <td height="30" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >Usuario</td>						  
			      <td align="right"><input style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" name="usuariotp" type="text" id="usuariotp" size="12" maxlength="12" value="<? echo $usuariotp; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
						<td align="left"></td>
					</tr>
					<tr>
						<td height="29" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >&nbsp;</td>
					  <td height="29" align="left" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" >Clave</td>						  
				    <td align="right"><input name="clave" type="password" id="clave" style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="<? echo $clave; ?>" size="12" maxlength="12"></td>
					  <td align="left">&nbsp;</td>
					</tr>
					<tr>
						<td height="30" align="left" >&nbsp;</td>
				    <td align="left">&nbsp;</td>
						<td align="right"><input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="busca_usuario()" id="aceptacli" width="15" height="22" value="------- INGRESAR-------" /></td>
						<td align="left"></td>
					</tr>
				</table>
				<input id="parametro" name="parametro" value='<? echo $parametro ?>' type="hidden">
		
				</form>	
			</div>
		</div>                
	</body>
</html>