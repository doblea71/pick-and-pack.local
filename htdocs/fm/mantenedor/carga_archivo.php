<?php 
	include ("../conectar.php");

	$id_tabla=$_GET["id_tabla"];
	$parametro=$_GET["parametro"];

	if (!isset($id_tabla)) {
		$id_tabla=$_POST["id_tabla"];
		if (!isset($id_tabla)) {
			$id_tabla=$parametro;
			if (!isset($id_tabla)) {
				exit;
			}
		}
	}
		
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda_param.= " ORDER BY orden ASC ";
	$rs_comprobar=mysql_query($busqueda_param);

	if ( 0<mysql_num_rows($rs_comprobar) ) {
		$tabla=mysql_result($rs_comprobar,0,"tabla");		
	} else {
		exit;
	}	

	if (isset($_POST['submit'])) {  
		if(is_uploaded_file($_FILES['archivo']['tmp_name'])) { // verifica haya sido cargado el archivo 
			if(move_uploaded_file($_FILES['archivo']['tmp_name'], "../copias/".$tabla.".csv")) { // se mueve a su lugar final 
				?><script>
					alert( "El archivo se recibio correctamente ... " );
				</script><?	
			} 
		} else {
			?><script>
				alert( "No ha seleccionado un archivo para enviar ... " );
			</script><?	
		}
		$separador=$_POST['separador'];  
	} 
 
?>
<html>
	<head>
		<title>Carga de Archivo Plano</title>
		<link href="../estilos/estilos_mantenedor.css" type="text/css" rel="stylesheet">
		<script language="javascript">
			var cursor;
			if (document.all) {
			// Esta utilizando EXPLORER
			cursor='hand';
			} else {
			// Esta utilizando MOZILLA/NETSCAPE
			cursor='pointer';
			}
			
			function inicio() {
			}			
			
			function carga_registros() {
				id_tabla=document.getElementById("id_tabla").value;	
				separador=document.getElementById("separador").value;	
				miPopup = window.open("lee_archivo_plano.php?id_tabla="+id_tabla+"&separador="+separador,"frame_datos","width=600,height=600,scrollbars=yes");
			}			
			
			function ingresar_registros() {
				if ( confirm("Va a agregar nuevos registros a la tabla, favor asegurese que el separador de columnas es el correcto y confirmar...") ) {
					id_tabla=document.getElementById("id_tabla").value;	
					miPopup = window.open("carga_tabla.php?id_tabla="+id_tabla,"frame_datos","width=600,height=600,scrollbars=yes");						
				}			
			}				
			
		</script>			
	</head>
	<body onload=inicio() >
		<div id="tituloFormGrafico" class="header" align="center" >SELECCIONE EL ARCHIVO DE <? echo strtoupper($tabla);?> PARA HACER LA CARGA</div>
		<div id="agregaimagen" align="center">		
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" id="formulario" name="formulario" method="post" enctype="multipart/form-data" align="center"> 
				<table width="680">
					<tr>
					  <td width="2%" align="center" ></td>
					  <td width="48%" align="center" ></td>
					  <td width="2%" align="center" ></td>
					  <td width="45%" align="center" ></td>
					  <td width="2%" align="center" ></td>
						<td width="1%" height="27" align="center" >						</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td colspan="3" align="left">
							<p>Seleccione el archivo en formato 'CSV' para agregarlo a la tabla &quot;<? echo strtoupper($tabla);?>&quot;					  </p>
							<p>Para actualizar la tabla completa, descargue los registros en excel, modifique la informacion,</p>
							<p>y luego haga la carga para actualizar la informacion.</p>
							<p>Si el ID del registro existe, se actualizan los datos, si no existe se agrega el registro.</p>
							<p>&nbsp;</p>
							<p>&nbsp;</p>
					  </td>
					  <td align="center">&nbsp;</td>
					  <td height="72" align="center">&nbsp;</td>
				  </tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="archivo" type="file" onChange="GetDiretory()" id="archivo" accept="csv" align="right" onMouseOver="style.cursor=cursor" ></td>
					  <td align="center">&nbsp;</td>
					  <td align="left"><input name="submit" type="submit" value="------- Enviar Archivo -------" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor"></td>
					  <td align="center">&nbsp;</td>
						<td height="25" align="center">&nbsp;</td>
					</tr>
					<tr>
						<td align="center">&nbsp;</td>
						<td align="left">
							Seleccione el separador de columnas
						</td>
						<td align="center">&nbsp;</td>
						<td align="left"><input name="vuelve" type="button" value="--- Carga Tabla de Paso ---" onClick="carga_registros()" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor" ></td>
						<td align="left">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
						<td align="center">&nbsp;</td>
						<td align="left">
							<select name="separador" id="separador" size="1" >
								<option value="PC" <? if ( $separador=="PC" ) { echo "selected"; } ?> >Separado por Punto y Coma ( ; ) </option>
								<option value="CO" <? if ( $separador=="CO" ) { echo "selected"; } ?> >Separado por Coma ( , ) </option>
							</select>
						</td>
						<td align="center">&nbsp;</td>
						<td align="left"><input name="vuelve2" type="button" value="----- Ingresar <? echo strtoupper($tabla);?> -----" onClick="ingresar_registros()" class="cajaMediana" align="right" onMouseOver="style.cursor=cursor" ></td>
					  <td align="center">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="left">&nbsp;</td>
						<td align="center">&nbsp;</td>
					</tr>
			  </table>
				<input type="hidden" id="id_tabla" name="id_tabla" value="<?php echo $id_tabla ?>">
			</form>
		</div>	
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
			<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		</iframe>		
	</body>
</html>			
