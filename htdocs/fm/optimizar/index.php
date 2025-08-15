<?php

$mensaje=$_GET["mensaje"];

?>
<html>
<head>
<title>OPTIMIZAR BD</title>
<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
<style>
/* ESTILO DE LA TABLA */
.tabla_optimizar {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	font-weight: normal;
	color: #666666;
	/* background-color: #e1e1e1; 
	border: 1px dotted #999999; */
}
/* ESTILO DEL BOTON: MOUSE OUT */
.boton_optimizar_off {
border: solid 1px #999999;
color: #999999;
background:#e1e1e1 ;
padding:5px; 

}
/* ESTILO DEL BOTON: MOUSE OVER */
.boton_optimizar_on {
border: solid 1px #999999;
background: #CCCCFF;
color: #333333;
padding:5px; 

}

</style>
</head>
<body>
		<div id="pagina">
			<div id="zonaContenido">
			  <div align="center">
				<div id="tituloForm" class="header">Optimizar la Base de Datos</div>
				<div id="frmBusqueda">
					<table width="100%" border="0" cellpadding="5" cellspacing="10" class="tabla_optimizar">
						<tr>
							<td><img src="../img/restaurar.png" width="16" height="16"> La optimizacion de la base de datos se realiza con el comando "OPTIMIZE TABLE", la cual permite reparar tablas cuando se ha borrado o dividido registros, si las paginas indice no estan ordenadas, si las estadisticas no estan ordenadas. Mientras se optimiza la base, se bloquean las tablas, por lo cual se debe hacer cuando esta sin uso el sistema.</td>
						</tr>
						<tr>
							<td><div align="center">
							<? if($mensaje=="confirmar"){?>
									<img src="../img/error3.png" width="16" height="16"><strong>La base de datos se ha optimizada correctamente. </strong><a href="index.php" style="text-decoration:none; color:#990000"><strong>[X]</strong></a>
							<? }if($mensaje=="error"){?>
									<img src="../img/error2.png" width="16" height="16"> <strong>Se ha producido un error en la optimizaci&oacute;n. </strong> <a href="index.php" style="text-decoration:none; color:#990000"><strong>[X]</strong></a>
							<? }if($mensaje==""){?>
								</div>
									<form action="optmizar.php">
										<div align="center">
										<input type="submit" value="Optimizar ahora &raquo;" class="boton_optimizar_off" onmouseover="this.className ='boton_optimizar_on'" onmouseout="this.className ='boton_optimizar_off'">
										</div>
								</form>
                            <? } ?></td>
						</tr>
					</table>
				</div>
				</div>
			</div>
		</div>
</body>
</html>
