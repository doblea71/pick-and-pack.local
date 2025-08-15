<?php
	header('Content-Type: text/html; charset=UTF-8');
	include ("../conectar.php"); 

	$parametro=$_POST["parametro"];
	
	if ( $parametro=='' ) {
		$sel_lineas = " SELECT * FROM glosa_cotiza";
		$rs_lineas=mysql_query($sel_lineas);
		$glosa=mysql_result($rs_lineas,0,"texto");	
		//$glosa=utf8_encode($glosa);	
	}
	
	if ( $parametro=='actualiza' ) {
		$textoglosa=$_POST["textoglosa"];
		//$textoglosa=utf8_encode($textoglosa);	
		$sel_lineas = " UPDATE glosa_cotiza SET texto='$textoglosa'";
		$rs_lineas=mysql_query($sel_lineas);
	}	
		
?>	
<html>
	<head>
		<title>Ingresar texto</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script>
			var cursor;
			cursor='pointer';

			function inicio() {
				document.getElementById("textoglosa").focus();
			}

			function guardarglosa() {
				document.getElementById("parametro").value='actualiza';
				document.form1.submit();
			}
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div class="header" id="tituloForm2" >INGRESE TEXTO PARA PIE DE PAGINA</div>
		<form name="form1" id="form1" method="post" action="ingresa_glosa.php" target="frame_datos" >
			<div id="frmBusqueda2" align="center">
				<div align="center">
					<table width="95%" height="70" align="center" class="fuente8">
						<tr>
						  <td height="31">&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
							<td width="6%" height="31">&nbsp;</td>
							<td width="14%"><b>INGRESE TEXTO DE PIE DE PAGINA</b></td>
							<td width="37%">
								<textarea name="textoglosa" cols="40" rows="10" id="textoglosa" class="areaTexto" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><?php echo $glosa?></textarea>
							</td>
							<td width="6%">&nbsp;</td>
							<td width="15%">
								<input type="button" id="cerrar" value="Cerrar"  onClick="window.close()" onMouseOver="style.cursor=cursor" />
							</td>
							<td width="22%">
								<input type="button" id="cerrar" value="Guardar"  onClick="guardarglosa()" onMouseOver="style.cursor=cursor" />
							</td>
						</tr>					
				    </table>
			  </div>
				<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>
			</div>
			<input name="parametro" id="parametro" value="" type="hidden">
		</form>
	</body>
</html>
