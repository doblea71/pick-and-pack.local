<?php 

	//subida imagen:
	if (isset($_POST['submit'])) {  
		if(is_uploaded_file($_FILES['foto']['tmp_name'])) { // verifica haya sido cargado el archivo 
			if(move_uploaded_file($_FILES['foto']['tmp_name'], "../fotos/fotosubida.jpg")) { // se coloca en su lugar final 
			} 
		} 
		$codarticuloa=$_POST['codarticuloa'];
		$imagena=$_POST['imagena'];
		$referenciaa=$_POST['referenciaa'];		
		$accion=$_POST['accion'];		
		$foto_namea="fotosubida.jpg";		
		$foto_name="foto".$codarticuloa.".jpg";		
		
		if ( $accion=="modificar" ) {
			if ($imagena==$foto_name) {
				$foto_name=$referenciaa.".jpg";
			}
			if (file_exists("../fotos/$foto_namea")) 
			{
				copy ("../fotos/$foto_namea", "../fotos/$foto_name");
				unlink("../fotos/$foto_namea"); 
			} 
		}
		if ( $accion=="alta" ) {
			$foto_name="fotosubida.jpg";		
		}
	} 
	else { 
		$codarticuloa=$_GET["codarticulo"];	
		$imagena=$_GET["imagen"];		
		$referenciaa=$_GET["referencia"];	
		$accion=$_GET["accion"];	
		$foto_name=$imagena;			
	} 
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<body onload=inicio('<?php echo $foto_name ?>') >
		<div id="tituloFormGrafico" class="header" align="center" >CAMBIAR LA IMAGEN</div>
		<div id="agregaimagen" align="center">		
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data" align="center"> 
				<table width="315">
					<tr>
						<td width="87%" height="150" align="center" ><img name="ima" id="ima" src="../fotos/<? echo $foto_name ?>" width="227" height="201" align="absmiddle"></td>
					</tr>
					<tr>
						<td height="42" align="center">Imagen [Formato jpg] [200x200]</td>
					</tr>
					<tr>
						<td align="center"><input name="foto" type="file" id="foto" accept="image/jpg" align="right"></td>
					</tr>
					<tr>
						<td align="center">
							<input id="codarticuloa" name="codarticuloa" value="<?php echo $codarticuloa?>" type="hidden">
							<input id="imagena" name="imagena" value="<?php echo $imagena?>" type="hidden">	
							<input id="referenciaa" name="referenciaa" value="<?php echo $referenciaa?>" type="hidden">							
							<input id="accion" name="accion" value="<?php echo $accion?>" type="hidden">							
							<input name="submit" type="submit" value="Guardar la imagen" class="cajaMediana" align="right">
							<img src="../img/botonvolver.jpg" width="85" height="22" border="1" align="absmiddle" onClick="window.close()" onMouseOver="style.cursor=cursor">
						</td>
					</tr>
				</table>
			</form>
		</div>	
	</body>
	<script type="text/javascript" src="../funciones/validar.js"></script>
	<script language="javascript">
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function inicio( nombrefoto ) {
			parent.opener.document.getElementById('fotoproducto').src="../fotos/"+nombrefoto;
			parent.opener.document.getElementById('imagen').value=nombrefoto;
		}
	</script>	
</html>			
