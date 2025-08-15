<html>
<head>
<title>Relacion de Precios</title>
<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">

<script language="javascript">
ventanaX = 500;
ventanaY = 300; 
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
	document.getElementById("formulario").submit();
}

function actualizar_importe()
			{
				var new_porcentaje=document.getElementById("new_porcentaje").value;
				var monto=document.getElementById("monto").value;
				total=new_porcentaje*monto;
				var original=parseFloat(total);
				var result=Math.round(original*100)/100 ;
				document.getElementById("total_comision").value=result;
			}

</script>
</head>
<? include ("../conectar.php"); 
$idlibro=$_GET["id"];
$cadena_busqueda=$_GET["cadena_busqueda"];
$query="SELECT comision,total FROM librodiario WHERE id='$idlibro'";
$rs_query=mysql_query($query);
$comision=mysql_result($rs_query,0,"comision");
$total=mysql_result($rs_query,0,"total");

?>
<body onload=actualizar_importe()>
<div id="pagina">
<div id="zonaContenido">
<div id="tituloForm2" class="header">MODIFICAR COMISION DE VENTA</div>
<div id="frmBusqueda2">
<div align="center">
<form id="formulario" name="formulario" method="post" action="rejilla.php" target="frame_datos">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>

							<tr>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
					  </tr>
							<tr>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>Comision</td>
							  <td>Monto</td>
							  <td>Total</td>
					  </tr>
							<tr><td width="6%" align="right"></td>
						      <td width="46%">Ingrese la nueva comision de venta</td>
						      <td width="20%"><input name="new_porcentaje" type="text" class="cajaPequena2" id="new_porcentaje" size="45" maxlength="6" value="<? echo $comision?>" onChange="actualizar_importe()">
%</td>
						      <td width="17%"><input name="monto" type="text" class="cajaPequena2" id="monto" size="45" maxlength="6" value="<? echo $total?>" onChange="actualizar_importe()"></td>
						      <td width="11%"><input name="total_comision" type="text" class="cajaPequena2" id="total_comision" size="45" maxlength="6"></td>
		              </tr>
						<tr>
							<td>&nbsp;</td>
					      <td>&nbsp;</td>
						    <td>&nbsp;</td>
						    <td>&nbsp;</td>
						    <td>&nbsp;</td>
			            </tr>						
					</table>										
</div>
			  <br>
			  <div align="center"><img src="../img/botonaceptar.jpg" width="85" height="22" onClick="javascript:enviar();window.opener.location.reload();window.close()"  border="1" onMouseOver="style.cursor=cursor"> <img src="../img/botoncancelar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor"></div><br>
			  <input id="accion" name="accion" value="nuevo_porcentaje" type="hidden">
			  <input id="idlibro" name="idlibro" value="<? echo $idlibro?>" type="hidden">
			  <input id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>" type="hidden">

	    
</form>
			  </div>
              <br>
</div>
</div>


</body>
</html>
