<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codmultiplo=$_GET["codmultiplo"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	

	// MODIFICAR REGISTRO
	if ($accion=="modificar" || $accion=="ver") {
		$query="SELECT * FROM multiplos WHERE codmultiplo='$codmultiplo'";
		$rs_query=mysql_query($query);
		$rdesde=mysql_result($rs_query,0,"rangoini");
		$rhasta=mysql_result($rs_query,0,"rangofin");
		$rmultiplo=mysql_result($rs_query,0,"multiplo");
	}
	// NUEVO REGISTRO
	if ($accion=="nuevo") {
		if (isset($cadena_devuelta)) {
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);
			$rdesde=$array_cadena_busqueda[1];
			$rhasta=$array_cadena_busqueda[2];		
			$rmultiplo=$array_cadena_busqueda[3];		
		} else {
			$cadena_devuelta="";
			$rdesde="";	$rhasta=""; $rmultiplo="";
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">
		
			function cancelar() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="index.php?cadena_busqueda=" + cadena_busqueda;
			}
			
			var cursor;
			if (document.all) {
			// Esta utilizando EXPLORER
			cursor='hand';
			} else {
			// Esta utilizando MOZILLA/NETSCAPE
			cursor='pointer';
			}
		
			// Valida nuevamente el RUT y hace el submit 		
			function validayenvia() {
				validar(document.getElementById("formulario"),true); 
			}			
			
			function inicio( accion ) {
				if (accion=="nuevo") {
					document.getElementById("rdesde").focus();
				} 
				if (accion=="modificar") {
					document.getElementById("rdesde").focus();
				}
				if (accion=="ver") {
					document.getElementById("rdesde").readOnly=true;
					document.getElementById("rhasta").readOnly=true;
					document.getElementById("rmultiplo").readOnly=true;
				}				
			}
		</script>
	</head>
	<body onload=inicio('<?php echo $accion; ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="nuevo") { ?> <div id="tituloForm" class="header">NUEVO MULTIPLO</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR MULTIPLO</div> <?php } ?>
					<?php if ($accion=="ver") { ?> <div id="tituloForm" class="header">VER MULTIPLO</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
								  <td>Desde</td>
								  <td><input type="text" name="rdesde" id="rdesde" value="<?php echo $rdesde ?>" class="cajaPequena" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								  <td width="42%" align="left" valign="top"></td>
								</tr>
								<tr>
									<td>Hasta</td>
									<td><input type="text" name="rhasta" id="rhasta" value="<?php echo $rhasta ?>" class="cajaPequena" size="45" maxlength="45"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td width="42%" rowspan="8" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
								<tr>
									<td>Multiplo</td>
									<td><input type="text" name="rmultiplo" id="rmultiplo" class="cajaPequena" size="35" maxlength="35" value="<?php echo $rmultiplo; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								</tr>
							</table>
						</div>
						<div id="botonBusqueda">
							<?php if ( $accion<>"ver" ) { ?>						
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validayenvia()" border="1" onMouseOver="style.cursor=cursor">
							<?php } ?>	
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden" >		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="id" name="id" value="<?php echo $codmultiplo ?>" type="hidden">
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
