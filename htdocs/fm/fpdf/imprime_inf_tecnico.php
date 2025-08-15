<?php 
    include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];	
	$parametro=$_GET["parametro"];
	$hoy=date("Y-m-d H:i:s");
	$hoy=date("Y-m-d");
	
?>
<html>
	<head>
		<title>Editar Guia Despacho</title>
		<link href="../estilos/estilos_mantenedor.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">		
		<script type="text/javascript" src="../funciones/validarut.js"></script>	
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">
		
			function cancelar() {
				window.close();
			}     
			
			var cursor;
			if (document.all) {
			// Esta utilizando EXPLORER
			cursor='hand';
			} else {
			// Esta utilizando MOZILLA/NETSCAPE
			cursor='pointer';
			}
			
		</script>
	</head>
	<body>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<div id="tituloForm" class="header">PARAMETROS DE IMPRESION DE INFORME TECNICO</div>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_guia.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="11%"></td>
									<td width="21%">&nbsp;</td>
									<td width="56%">&nbsp;</td>
									<td width="4%"></td>
									<td width="4%"></td>
									<td width="4%">
									</td>
								</tr>
								<tr>
									<td></td>
									<td>NUMERO DE ORDEN </td>
									<td> <? echo $registro; ?></td>
									<td></td>
									<td></td>
									<td></td>
								</tr>
								<? 
								
                           			$busqueda_desrep = " SELECT * FROM st_informe_tecnico WHERE id_or=$registro ";
									$rs_descrep=mysql_query($busqueda_desrep);
									$filas=0;
									while ( $filas<mysql_num_rows($rs_descrep) ) { 
									
										$numfoto = $filas+1;
										$nombre_foto = "foto_".$registro."_".$numfoto.".jpg";
										?> <tr><td></td>
										<td> FOTO <? echo $numfoto; ?></td>
										<td><? if ( file_exists("../fotos/$nombre_foto") ) { ?> <input name="foto1" id="foto1" <?php echo $checked; ?> type="checkbox" > <? } ?></td></tr> <?
										
										$filas++;
									}	
								
								?>
								<tr>
									<td width="11%"></td>
									<td width="21%">&nbsp;</td>
									<td width="56%">&nbsp;</td>
									<td width="4%"></td>
									<td width="4%"></td>
									<td width="4%"></td>
								</tr>
								<tr><td></td><td></td><td></td><td></td><td></td><td></td></tr>
							</table>
						</div>
					  <div id="botonBusqueda">
							<input type="button" id="Salir" width="100" height="22" value="Cerrar" onClick="cancelar()" onMouseOver="style.cursor=cursor" />
						</div>
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>					  
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
