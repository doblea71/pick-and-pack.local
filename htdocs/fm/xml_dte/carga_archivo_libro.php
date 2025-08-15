<?php 
	header('Content-type: text/html; charset=utf-8');
	if (isset($_POST['submit'])) {  
		if(is_uploaded_file($_FILES['archivo']['tmp_name'])) { // verifica haya sido cargado el archivo 
			if(move_uploaded_file($_FILES['archivo']['tmp_name'], "../xml_dte/libros/".$_FILES['archivo']['name'])) { // se mueve a su lugar final 
				$nombre_archivo=$_FILES['archivo']['name'];
			} 
		} else {
			?><script>
				alert( "Seleccione el archivo del libro para carga ... ");
			</script><?			
		}
	} 
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">	
		<script language="javascript">

			function carga_registros() {
				var nombre_archivo=document.getElementById("nombre_archivo").value;				
				miPopup = window.open("lee_libro.php?nombre_archivo="+nombre_archivo,"miwin","width=470,height=550,scrollbars=yes");							
			}			
			
		</script>			
	</head>
	<body>
		<div id="tituloFormGrafico" class="header" align="center" >SELECCIONE EL ARCHIVO DEL LIBRO SUCURSAL PARA EL INGRESO</div>
		<div id="agregaimagen" align="center">		
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" id="formulario" name="formulario" method="post" enctype="multipart/form-data" align="center"> 
				<table width="577">
					<tr>
					  <td width="1%" align="center" ></td>
					  <td width="55%" align="center" ></td>
					  <td width="3%" align="center" ></td>
					  <td width="38%" align="center" ></td>
					  <td width="2%" align="center" ></td>
						<td width="1%" height="66" align="center" >
						</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td colspan="3" align="left"> </td>
					  <td align="center">&nbsp;</td>
					  <td height="42" align="center">&nbsp;</td>
				  </tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left">Seleccione el archivo en formato 'CSV'</td>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="submit" type="submit" value="Enviar Libro para Carga" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor"></td>
					  <td align="center">&nbsp;</td>
						<td height="25" align="center">&nbsp;</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="archivo" type="file" onChange="GetDiretory()" id="archivo" accept="csv" align="right" onMouseOver="style.cursor=cursor" ></td>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="vuelve" type="button" value="Carga Libro de sucursal" onClick="carga_registros()" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor" ></td>
                      <td align="left">&nbsp;</td>
					  <td align="center">&nbsp;</td>
				  </tr>
				</table>
				<input type="hidden" id="Directory" name="Directory" value="">  
				<input type="hidden" id="nombre_archivo" name="nombre_archivo" value="<? echo $nombre_archivo?>" >  
			</form>
		</div>	
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>		
	</body>
</html>			
