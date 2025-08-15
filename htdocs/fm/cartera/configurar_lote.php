<?php 
include ("../conectar.php");
include ("../funciones/fechas.php");
 
$codvendedor=$_GET["combovendedor"];
$cadena_elegidos=$_GET["cadena_elegidos"];
$clientes=substr($cadena_elegidos,1,strlen($cadena_elegidos)-2);
$clientes=str_replace("~",",",$clientes);
$cadena_busqueda=$_GET["cadena_busqueda"];
$select_albaranes="SELECT * FROM clientes WHERE codcliente IN (".$clientes.")";
$rs_albaranes=mysql_query($select_albaranes);

$act_fac="UPDATE clientes SET codvendedor='$codvendedor' WHERE codcliente IN (".$clientes.")";
$rs_fac=mysql_query($act_fac);



?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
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
		
		function cancelar() {
			location.href="index.php";
		}
			
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">CLIENTES</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_facturacion.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
					<? 
					$contador=0;
					while ($contador < mysql_num_rows($rs_albaranes)) {
					 	$codcliente=mysql_result($rs_albaranes,$contador,"codcliente");

						?>
						<tr>
							<td width="15%">C&oacute;digo de cliente<? echo $contador+1;?></td>
						    <td width="15%"><? echo mysql_result($rs_albaranes,$contador,"codcliente");?> - <? echo $codvendedor;?></td>

						</tr>
					<? $contador++; 					
					} ?>

				
					</table>
			  </div>
				<div id="botonBusqueda">
					<input type="hidden" name="id" id="id" value="">
					<img src="../img/botonaceptar.jpg" width="85" height="22" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					<input id="accion" name="accion" value="convertir" type="hidden">					
					<input id="clientes" name="clientes" value="<? echo $clientes?>" type="hidden">
					<input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">
			  </div>
			  </form>
			 </div>
		  </div>
		</div>
	</body>
</html>
