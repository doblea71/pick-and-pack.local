<? 
	include ("../conectar.php");	
	
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];
	
?>
<html>
	<head>
		<title>Excel Libro diario</title>
		<script>
			
			function inicio() {
				document.getElementById("mail").focus();
			}				
			
			function envia_libro() {
				var mail=document.getElementById("mail").value;
				var registro=document.getElementById("registro").value;
				var id_usuario=document.getElementById("id_usuario").value;
				window.close();
				window.open("envia_libro_compras_cmatriz.php?mail="+mail+"&registro="+registro, "miwin","width=50,height=50,scrollbars=yes");
			}			
			
			function salir_cambia() {
				window.close();
			}		

		</script>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css"></style>
	</head>
	<body onLoad="inicio()" >
		<form id="formulario" name="formulario" method="post" action="" >
			<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 >
				<tr>
					<td >&nbsp;</td>
					<td >&nbsp;</td>
					<td >&nbsp;</td>
					<td >&nbsp;</td>
					<td >&nbsp;</td>
			    </tr>
				<tr>
					<td>&nbsp;</td>
					<td align="right">Ingrese mail para enviar libro</td>
					<td align="left" valign="middle">
						<input id="mail" type="text" class="cajaGrande" name="mail" value="<? echo $mail; ?>" maxlength="90" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
					</td>
					<td align="left"><input type="button" id="cambia_num_fac" width="100" height="22" value="Envia libro de compras" onClick="envia_libro();" /></td>
					<td>&nbsp;</td>
			    </tr>
				<tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
			    </tr>
			</table>
			<input id="idtabla" name="idtabla" value="<? echo $idtabla?>" type="hidden">
			<input id="registro" name="registro" value="<? echo $registro?>" type="hidden">
			<input id="id_usuario" name="id_usuario" value="<? echo $id_usuario?>" type="hidden">
		</form>
		<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>
	</body>
</html>
