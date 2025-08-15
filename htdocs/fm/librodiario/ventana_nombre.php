<html>
<head>
<title>Ingreso de Nombres</title>
<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">

<script language="javascript">
ventanaX = 530;
ventanaY = 320; 
self.resizeTo(ventanaX,ventanaY);
</script> 

<script>

var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
function enviar() {
			var nombre_pago=document.getElementById("nombre_pago").value;
			var cadena_elegidos=document.getElementById("cadena_elegidos").value;
			var cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			parent.location.href="configurar_cheques.php?nombre_pago="+nombre_pago+"&cadena_elegidos="+cadena_elegidos+"&cadena_busqueda="+cadena_busqueda;
}
</script>
</head>
<? include ("../conectar.php"); 
$cadena_elegidos=$_GET["cadena_elegidos"];
$cadena_busqueda=$_GET["cadena_busqueda"];
?>
<body Scroll="NO">
<div id="pagina">
<div id="zonaContenido">
<div id="tituloForm2" class="header">INGRESE NOMBRE DE PROCESO DE PAGO</div>
<div id="frmBusqueda2">
<div align="center">
<form id="formulario" name="formulario" method="post" action="configurar_cheques.php" target="frame_datos">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>

							<tr><td width="4%" height="36">&nbsp;</td>
						      <td width="44%">&nbsp;</td>
						      <td width="39%">&nbsp;</td>
						      <td width="13%">&nbsp;</td>
		              </tr>
						<tr>
						  <td>&nbsp;</td>
						    <td>Nombre de Proceso de Pago:</td>
						    <td><input name="nombre_pago" type="text" class="cajaGrande" id="nombre_pago" size="10" maxlength="50"></td>
						    <td>&nbsp;</td>
			            </tr>						


						<tr>
						  <td>&nbsp;</td>
				          <td>&nbsp;</td>
				          <td>&nbsp;</td>
				          <td>&nbsp;</td>
					  </tr>
					</table>										
</div>
			  <br><br>
			  <div align="center">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="javascript:enviar();window.close()"  border="1" onMouseOver="style.cursor=cursor"><img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor"></div>
					<input id="cadena_elegidos" name="cadena_elegidos" value="<?echo $cadena_elegidos?>" type="hidden">
					<input id="cadena_busqueda" name="cadena_busqueda" value="<?echo $cadena_busqueda?>" type="hidden">

	    <br><br>
</form>
			  </div>
			  </div>
			  </div>
			  </div>
<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
	<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
</iframe>
</body>
</html>
