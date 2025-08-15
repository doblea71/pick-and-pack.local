<?php
	include ("../conectar.php"); 
	
	$refe=$_GET["refe"];	
	
	$query_refe = "SELECT * FROM articulos WHERE referencia='$refe' AND borrado=0";
	$res_refe=mysql_query($query_refe);
	if ( 0 < mysql_num_rows($res_refe)) { 
		$imagenp=mysql_result($res_refe,0,"imagen");
		$descripcion=mysql_result($res_refe,0,"descripcion");
	} 
	
?>	
<html>
	<head>
		<title>FOTO</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script>
		</script>
	</head>

	<body>
		<div class="header" id="tituloForm2" ><? echo $refe ?></div>
		<form name="form1" id="form1" method="post" action="frame_articulos.php" target="frame_resultado" onSubmit="buscar()">
			<div id="frmBusqueda2" align="center">
				
				<table width="100%" border="0">
					<tr>
					  <td width="2%" height="28">&nbsp;</td>
					  <td  align="center" width="96%"><? echo $descripcion?></td>
					  <td width="2%">&nbsp;</td>
				  </tr>
					<tr>
					  <td height="263">&nbsp;</td>
					  <td align="center"><img src="../fotos/<? echo $imagenp?>" width="303" height="241" border="0" onClick="window.close()" onMouseOver="style.cursor=cursor"></td>
					  <td>&nbsp;</td>
				  </tr>
					<tr>
					  <td>&nbsp;</td>
					  <td align="center">
                      <div>
                      <img src="../img/botoncerrar.jpg" width="70" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
                      </div>
                      </td>
					  <td>&nbsp;</td>
					</tr>
				</table>
			</div>
		</form>
	</body>
</html>
