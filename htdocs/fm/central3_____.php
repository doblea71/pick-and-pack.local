<?php
	include ("conectar.php");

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

	// Genera Archivo para grafico 
	$file="estadistica.txt";
	$archivo=fopen($file,"w");
	fwrite($archivo,utf8_encode($doc));
	fclose($archivo);
	
?>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Documento sin titulo</title>
	<link href="../estilos/estilos_mantenedor.css" type="text/css" rel="stylesheet">

	<script language="javascript" type="text/javascript" src="../amcolumn/swfobject.js"></script>
	<script type="text/javascript">

		function revisarespaldo(archivo)
		{
			esto.style.background=fondo;
			esto.style.color=texto;
		}

		function CambiaColor(esto,fondo,texto)
		{
			esto.style.background=fondo;
			esto.style.color=texto;
		}		
		
		function inicio() { 
			miPopup = window.open("mantencion.php","frame_datos","width=700,height=80,scrollbars=yes");
			//setInterval( "parpadeo()", 2000 );	
		} 		
		
		function parpadeo() {
			document.getElementById("top").style.visibility = (document.getElementById("top").style.visibility == "visible") ? "hidden" : "visible";
		}
		
 	</script>
</head>

<body onload="inicio()">

		<div id=top align="center" >
			<table width="93%" border="0" align="center">
				<tr height="180px">
					<td width="95%">
						<div align="center">
							<a href="http://www.facturemas.com" target="_blank" >
								<img id=imagenl src="img/mantencion.jpg" width="535" height="190" border="0" />
							</a>
						</div>
					</td>
				</tr>
			</table>
		</div>
	   
		<div id=mozilla align="center">
			<table width="95%" border="0" align="center">
				<tr height="40px">
					<td width="76%">
						<div id='firefox'  align="center" >
							<span class="Estilo5">
								<a href="http://www.mozilla-europe.org/es/firefox/" target='_blank'>Este sistema se utiliza solo con Firefox y puedes descargargalo aquí</a>
							</span>
						</div>
					</td>
				</tr>
				<tr height="30px">
					<td width="50%">
						<div align="center"><a href="http://www.mozilla-europe.org/es/firefox/" target='_blank'><img src="img/firefox v2.jpg" width="210" height="70" border="0" /></a></div>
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
					<td><div align="center" class="Estilo6">Santiago de Chile, &copy; Marzo de 2012</div></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>
						<table width="86%" height="25" border="0" align="center">
							<tr>
								<td><div align="center"><span class="Estilo5">Resolución requerida 1024 x 768 píxeles  </span></div></td>
							</tr>
						</table>
					</td>
					<td>&nbsp;</td>
				</tr>
			</table>
			
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>		
			
		</div>
</body>
</html>

