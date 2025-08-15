<?php
include ("./conectar.php");
$hoy=date("Y-m-d");

$sel_tmp="SELECT codalbaran FROM albaranestmp WHERE datediff('$hoy',fecha) > 2";
$rs_tmp=mysql_query($sel_tmp);
$contador=0;
while ($contador < mysql_num_rows($rs_tmp)) {
	$codalbaran=mysql_result($rs_tmp,$contador,"codalbaran");
	$sel_borrar="DELETE FROM albalineatmp WHERE codalbaran='$codalbaran'";
	$rs_borrar=mysql_query($sel_borrar);
	$contador++;
}

$sel_borrar="DELETE FROM albaranestmp WHERE datediff('$hoy',fecha) > 2";
$rs_borrar=mysql_query($sel_borrar);

$sel_tmp="SELECT codalbaran FROM albaranesptmp WHERE datediff('$hoy',fecha) > 2";
$rs_tmp=mysql_query($sel_tmp);
$contador=0;
while ($contador < mysql_num_rows($rs_tmp)) {
	$codalbaran=mysql_result($rs_tmp,$contador,"codalbaran");
	$sel_borrar="DELETE FROM albalineaptmp WHERE codalbaran='$codalbaran'";
	$rs_borrar=mysql_query($sel_borrar);
	$contador++;
}

$sel_borrar="DELETE FROM albaranesptmp WHERE datediff('$hoy',fecha) > 2";
$rs_borrar=mysql_query($sel_borrar);

$sel_tmp="SELECT codfactura FROM facturastmp WHERE datediff('$hoy',fecha) > 2";
$rs_tmp=mysql_query($sel_tmp);
$contador=0;
while ($contador < mysql_num_rows($rs_tmp)) {
	$codfactura=mysql_result($rs_tmp,$contador,"codfactura");
	$sel_borrar="DELETE FROM factulineatmp WHERE codfactura='$codfactura'";
	$rs_borrar=mysql_query($sel_borrar);
	$contador++;
}

$sel_borrar="DELETE FROM facturastmp WHERE datediff('$hoy',fecha) > 2";
$rs_borrar=mysql_query($sel_borrar);

$sel_tmp="SELECT codfactura FROM facturasptmp WHERE datediff('$hoy',fecha) > 2";
$rs_tmp=mysql_query($sel_tmp);
$contador=0;
while ($contador < mysql_num_rows($rs_tmp)) {
	$codfactura=mysql_result($rs_tmp,$contador,"codfactura");
	$sel_borrar="DELETE FROM factulineaptmp WHERE codfactura='$codfactura'";
	$rs_borrar=mysql_query($sel_borrar);
	$contador++;
}

$sel_borrar="DELETE FROM facturasptmp WHERE datediff('$hoy',fecha) > 2";
$rs_borrar=mysql_query($sel_borrar);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">

</style>

<script type="text/javascript">
function CambiaColor(esto,fondo,texto)
 {
    esto.style.background=fondo;
    esto.style.color=texto;
 }

function doBlink() { 
var blink = document.all.tags("BLINK") 
for (var i=0; i < blink.length; i++) 
blink[i].style.visibility = blink[i].style.visibility == "" ? "hidden" : "" 
} 

function startBlink() { 
if (document.all) setInterval("doBlink()",500) 
} 
window.onload = startBlink; 
 
 
</script>

</head>
<body>
<table width="90%" border="0" align="center">
  <tr height="220px">
    <td>&nbsp;</td>
    <td><div align="center"><img src="img/Logo Facturacion v3.png" width="550" height="200" border="0" /></div></td>
    <td>&nbsp;</td>
  </tr>
  
  <tr height="10px">
    <td>&nbsp;</td>
  </tr>
  
  <tr onMouseOver="CambiaColor(this,'#ffffff','#FF0000')" onMouseOut="CambiaColor(this,'#ffffff','#000000')" >
	<td>&nbsp;</td>
	<td><div align="center" class="Estilo6">( Para una mayor seguridad, la instalación del sistema se puede habilitar como la Intranet de la empresa )</div></td> 
    <td>&nbsp;</td>
  </tr>
  <tr onMouseOver="CambiaColor(this,'#ffffff','#FF0000')" onMouseOut="CambiaColor(this,'#ffffff','#000000')" >
    <td>&nbsp;</td>
    <td><blink>
	<div align="center" class="Estilo6">( Esta es una instalación para realizar pruebas remotas sobre Internet )</div>
	</blink></td>
    <td>&nbsp;</td>
  </tr>
  
  <tr height="30px">
    <td>&nbsp;</td>
  </tr>
  
  <tr>
    <td>&nbsp;</td>
    <td>
	<div align="center" class="Estilo6"><b>Historial de Optimizaciones</b></div>	</td>
    <td>&nbsp;</td>
  </tr>
  
  <tr>
    <td>&nbsp;</td>
	<td><div align="center" class="Estilo6">
	  <textarea name="Adescripcion" cols="91" rows="4" id="descripcion" align="left">- Incorporada la opcion de graficos en linea.
- Personalizacion de ingreso de codigos de barras.
- Corregido error en busqueda del Sub Menu Pagos - Cobros - Facturas - Guias de Despacho - Facturar Guias Despacho.
- Incorporado Exportar a Excel a: Proveedores - Clientes - Vendedores - Articulos - Guias de Despacho - Cobros - Pagos - Libro Diario.
- Mejoramiento Interfaz a: Proveedores - Clientes - Vendedores - Articulos - Familia Articulos - Ventas Mostrador - Facturas - Guias de Despacho - Facturar Guias Despacho - Cobros - Pagos - Caja Diaria - Libro Diario - Etiquetas - Impuestos - Entidades Bancarias - Ubicaciones - Embalajes - Formas de Pago - Parametros del Sistema.
- Actualización de la imagen de un articúlo.
- Parametrización de la moneda.
- Creación de módulo de parámetros generales.
- Corrección de ingreso de fechas de busqueda libro diario.
- Corrección de valor importe ticket de cobro por caja.
- Formateo de impresión de ticket por caja + Factura + impresión de Caja diaria.
- Nuevos parámetros, RUT, Giro empresa, imágen de factura, nombre empresa, fonos, dirección y para sincronizar el número de factura.	
	  </textarea>
	</div>
	<td align="left">&nbsp;</td>
	</td>
	<td>&nbsp;</td>
  </tr>
  

  <tr height="30px">
    <td>&nbsp;</td>
  </tr>
  
  <tr>
    <td>&nbsp;</td>
	<td><div align="center" class="Estilo6">Santiago de Chile, &copy; 2009</div></td>
    <td>&nbsp;</td>
   </tr>
    <tr>
	<td>&nbsp;</td>
        <td><table width="50%" border="0" align="center">
        <tr>
          <td><div align="center"><span class="Estilo5">Resolución óptima 1024 x 768 píxeles  </span></div></td>
        </tr>
      </table></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="27">&nbsp;</td>
      <td><table width="50%" border="0" align="center">
        <tr>
          <td width="38%"><div align="right"><img src="img/firefox.gif" width="80" height="15" /></div></td>
          <td width="62%"><span class="Estilo5">Sistema Optimizado para Firefox </span></td>
        </tr>
      </table></td>
      <td>&nbsp;</td>
    </tr>
</table>
</body>

</html>
