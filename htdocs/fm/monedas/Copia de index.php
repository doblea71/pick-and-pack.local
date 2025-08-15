<?php
include ("../conectar.php");

$cadena_busqueda=$_GET["cadena_busqueda"];

if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }

if ($cadena_busqueda<>"") {
	$array_cadena_busqueda=split("~",$cadena_busqueda);
	$nompais=$array_cadena_busqueda[1];
	$nombremoneda=$array_cadena_busqueda[2];
} else {
	$nompais="";
	$nombremoneda="";
}

?>
<html>
	<head>
		<title>Mantenedor de Monedas</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function inicio() {
			document.getElementById("form_busqueda").submit();
		}
		function nueva_moneda() {
			location.href="nueva_moneda.php";
		}
		
		function limpiar_busqueda() {
			document.getElementById("nompais").value="";
			document.getElementById("nombremoneda").value="";
		}
		
		function excel() {
			var nompais=document.getElementById("nompais").value;
			var nombremoneda=document.getElementById("nombremoneda").value;
			window.open("../excel/monedas.php?nompais="+nompais+"&nombremoneda="+nombremoneda);
		}
		
		function buscar() {
			var cadena;
			cadena=hacer_cadena_busqueda();
			document.getElementById("cadena_busqueda").value=cadena;
			if (document.getElementById("iniciopagina").value=="") {
				document.getElementById("iniciopagina").value=1;
			} else {
				document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
			}
			document.getElementById("form_busqueda").submit();
		}
		
		function paginar() {
			document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
			document.getElementById("form_busqueda").submit();
		}
		
		function hacer_cadena_busqueda() {
			var nompais=document.getElementById("nompais").value;
			var nombremoneda=document.getElementById("nombremoneda").value;
			var cadena="";
			cadena="~"+nompais+"~"+nombremoneda+"~";
			return cadena;
			}
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">BUSCAR MONEDA</div>
				<div id="frmBusqueda">
				<form id="form_busqueda" name="form_busqueda" method="post" action="rejilla.php" target="frame_rejilla">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>					
						<tr>
							<td width="16%">Pais</td>
							<td width="68%"><input id="nompais" type="text" class="cajaPequena" NAME="nompais" maxlength="50" value="<? echo $nompais?>"></td>
							<td width="5%">&nbsp;</td>
							<td width="5%">&nbsp;</td>
							<td width="6%" align="right"></td>
						</tr>
						<tr>
							<td>Nombre moneda</td>
							<td><input id="nombremoneda" name="nombremoneda" type="text" class="cajaGrande" maxlength="40" value="<? echo $nombremoneda?>"></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
					</table>
			  </div>
			 	<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
			 	  <img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar_busqueda()" onMouseOver="style.cursor=cursor">
					 <img src="../img/nuevamoneda.jpg" width="130" height="22" border="1" onClick="nueva_moneda()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonexcel.jpg" width="79" height="22" border="1" onClick="excel()" onMouseOver="style.cursor=cursor">												
				</div>
			  <div id="lineaResultado">
			  <table class="fuente8" width="80%" cellspacing=0 cellpadding=3 border=0>
			  	<tr>
				<td width="50%" align="left">Numero de monedas encontradas <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly></td>
				<td width="50%" align="right">Mostrados <select name="paginas" id="paginas" onChange="paginar()">
		          </select></td>
			  </table>
				</div>
				<div id="cabeceraResultado" class="header">
					TABLA DE MONEDAS</div>
				<div id="frmResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="5%">ITEM</td>
							<td width="17%">PAIS</td>
							<td width="20%">MONEDA</td>
							<td width="15%">CAMBIO</td>
							<td width="16%">FECHA CAMBIO</td>
							<td width="14%">SIMBOLO</td>
							<td width="6%">&nbsp;</td>
							<td width="6%">&nbsp;</td>
							<td width="6%">&nbsp;</td>
						</tr>
				</table>
				</div>
				<input type="hidden" id="iniciopagina" name="iniciopagina">
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda">
			</form>
				<div id="lineaResultado_pagos">
					<iframe width="100%" height="250" id="frame_rejilla" name="frame_rejilla" frameborder="0">
						<ilayer width="100%" height="250" id="frame_rejilla" name="frame_rejilla"></ilayer>
					</iframe>
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
