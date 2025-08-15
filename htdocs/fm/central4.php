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

$doc="";
// Cuenta Clientes
$query = "SELECT codcliente FROM clientes where borrado='0'";
$res1 = mysql_query($query);
$clientes=mysql_num_rows($res1);
$doc.=""."Clientes;".$clientes."\r\n";

// Cuenta  Vendedores
$query = "SELECT codvendedor FROM vendedores where borrado='0'";
$res2 = mysql_query($query);
$vendedores=mysql_num_rows($res2);
$doc.=""."Vendedores;".$vendedores."\r\n";

// Cuenta  Proveedores
$query = "SELECT codproveedor FROM proveedores where borrado='0'";
$res3 = mysql_query($query);
$Proveedores=mysql_num_rows($res3);
$doc.=""."Proveedores;".$Proveedores."\r\n";

// Cuenta  Artículos
$query = "SELECT codarticulo FROM articulos where borrado='0'";
$res4 = mysql_query($query);
$Articulos=mysql_num_rows($res4);
$doc.=""."Articulos;".$Articulos."\r\n";

// Cuenta  Facturas
$query = "SELECT codfactura FROM facturas where borrado='0'";
$res5 = mysql_query($query);
$Facturas=mysql_num_rows($res5);
$doc.=""."Facturas Ventas;".$Facturas."\r\n";

// Cuenta  Facturas Proveedores
$query = "SELECT codfactura FROM facturasp where borrado='0'";
$res6 = mysql_query($query);
$Facturasp=mysql_num_rows($res6);
$doc.=""."Facturas Compras;".$Facturasp."\r\n";

// Genera Archivo
$file=$dir."estadistica.txt";
$archivo=fopen($file,"w");
fwrite($archivo,utf8_encode($doc));
fclose($archivo);

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Documento sin t&iacute;tulo</title>
	<style type="text/css"></style>

	<script language="javascript" type="text/javascript" src="../amcolumn/swfobject.js"></script>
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

	<div id=top align="center">
		<table width="93%" border="0" align="center">
			<tr height="220px">
				<td width="95%">
                	<div align="center"><img src="img/Logo Facturacion v3.png" width="535" height="182" border="0" /></div>
                </td>
			</tr>
		</table>
	</div>
        
    <div id=grafico align="center">
        
		<div id="flashcontent1" align="center">
			<strong>You need to upgrade your Flash Player</strong>
		</div>
		
		<script type="text/javascript">
			var so = new SWFObject("../amcolumn/amcolumn.swf", "amcolumn", "620", "200", "8", "#FFFFFF");
			so.addVariable("path", "../amcolumn/");
			so.addVariable("settings_file", encodeURIComponent("../graficos/estadistica.xml"));
			so.addVariable("data_file", encodeURIComponent("estadistica.txt"));
			so.write("flashcontent1");
		</script>
    </div>
        
	<div id=botom align="center">
    
		<table width="425"> 
  			<tr>
				<td>&nbsp;</td>
				<td><div align="center" class="Estilo6">Santiago de Chile, &copy; 2009</div></td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td>
					<table width="86%" height="25" border="0" align="center">
						<tr>
							<td><div align="center"><span class="Estilo5">Resolución óptima 1024 x 768 píxeles  </span></div></td>
						</tr>
					</table>
				</td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td height="29">&nbsp;</td>
				<td>
					<table width="77%" border="0" align="center">
						<tr>
							<td width="24%"><div align="left"><img src="img/firefox.gif" width="80" height="15" /></div></td>
							<td width="76%"><span class="Estilo5">Sistema Optimizado para Firefox </span></td>
						</tr>
					</table>
				</td>
				<td>&nbsp;</td>
			</tr>
		</table>
	</div>

</body>
</html>

