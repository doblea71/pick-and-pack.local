<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codtarifa=$_GET["codtarifa"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	

	// MODIFICAR REGISTRO
	if ($accion=="modificar" or $accion=="ver") {
		$query="SELECT * FROM tarifas WHERE codtarifa='$codtarifa'";
		$rs_query=mysql_query($query);
		$nombretarifa=mysql_result($rs_query,0,"nombretarifa");
		$tarifa=mysql_result($rs_query,0,"tarifa");
	}
	// NUEVO REGISTRO
	if ($accion=="nuevo") {
		if (isset($cadena_devuelta)) {
			// DEVUELTA DE GRABAR
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);  
			
			$tarifa=$array_cadena_busqueda[1];	
			$nombretarifa=$array_cadena_busqueda[2];
		} else {
			$cadena_devuelta="";
			$tarifa="";	$nombretarifa="";
		}
	}	
?>
<html>
	<head>
		<title>Tarifas</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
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
	
		function validayenvia() {
			nombretarifa=document.getElementById("nombretarifa").value;
			tarifa=document.getElementById("tarifa").value;
			if ( nombretarifa=="" || tarifa=="" ) {
				alert( "Debe ingresar nombre y tarifa ..." );
			} else {
				document.getElementById("formulario").submit(); 
			}	
		}			

		function inicio( accion ) {
			if (accion=="nuevo") {
				document.getElementById("nombretarifa").focus();
			} 
			if (accion=="modificar") {
				document.getElementById("nombretarifa").focus();
			}
			if (accion=="ver") {
				document.getElementById("nombretarifa").readOnly=true;
				document.getElementById("tarifa").readOnly=true;
			}			
		}		
		
		</script>
	</head>
	<body onload=inicio('<?php echo $accion ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="nuevo") { ?>	<div id="tituloForm" class="header">NUEVA TARIFA</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR TARIFA</div> <?php } ?>
					<?php if ($accion=="ver") { ?> <div id="tituloForm" class="header">VER TARIFA</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_tarifa.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="17%">Nombre Tarifa</td>
									<td width="36%">
										<input value="<?php echo $nombretarifa ?>" NAME="nombretarifa" type="text" class="cajaGrande" id="nombretarifa" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top">&nbsp;</td>
								</tr>								
								<tr>
									<td>% Tarifa</td>
									<td>
										<input id="tarifa" value="<?php echo $tarifa ?>" type="text" class="cajaMediana" NAME="tarifa" maxlength="2" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
							
							</table>
						</div>
						<div id="botonBusqueda">
							<?php if ($accion<>"ver" ) { ?>						
								<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validayenvia()" border="1" onMouseOver="style.cursor=cursor">
							<?php } ?>	
							<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden">		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="codtarifa" name="codtarifa" value="<?php echo $codtarifa ?>" type="hidden">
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
