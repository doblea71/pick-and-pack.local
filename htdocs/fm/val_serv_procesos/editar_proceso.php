<?php 
	include ("../conectar_oracle.php");

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codproceso=$_GET["codproceso"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	

	// MODIFICAR REGISTRO
	if ($accion=="modificar" or $accion=="ver") {
		
		$busqueda =" SELECT * FROM ".$prefijo."VF_PROCESOS WHERE codproceso=$codproceso";
		$busqueda.=" ORDER BY DESCRIPCION asc";

		$stmt = OCIParse($conexion, $busqueda);

		if(!$stmt) {
			echo "<h1>ERROR - Could not parse SQL statement.</h1>";
			exit;
		}
		OCIExecute($stmt);		
		$nrowsr = ocifetchstatement($stmt, $resultspro);				
		
		if ( $nrowsr>0 ) {
			$codigoproceso=$resultspro["CODPROCESO"][0];
			$nombreproceso=$resultspro["DESCRIPCION"][0];
			$validacion=$resultspro["COLV"][0];
			$estado=$resultspro["ESTADO"][0];
			$dts=$resultspro["DTS"][0];
		}		
	}
	// NUEVO REGISTRO
	if ($accion=="nuevo") {
		if (isset($cadena_devuelta)) {
			// DEVUELTA DE GRABAR
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);  
			
			$validacion=$array_cadena_busqueda[1];	
			$nombreproceso=$array_cadena_busqueda[2];
		} else {
			$cadena_devuelta="";
			$validacion="";	$nombreproceso="";
		}
	}	
?>
<html>
	<head>
		<title>Modificar paroceso</title>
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
			nombreproceso=document.getElementById("nombreproceso").value;
			validacion=document.getElementById("validacion").value;
			if ( nombreproceso=="" || validacion=="" ) {
				alert( "Debe ingresar nombre y validacion ..." );
			} else {
				document.getElementById("formulario").submit(); 
			}	
		}			

		function inicio( accion ) {
			if ( accion=='modificar' ) { 
				document.getElementById("codigoproceso").disabled=true; 
				document.getElementById("nombreproceso").focus();
			}
			if ( accion=='nuevo' ) { 
				document.getElementById("codigoproceso").focus();
			}
		}		
		
		</script>
	</head>
	<body onload=inicio('<?php echo $accion ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="nuevo") { ?>	<div id="tituloForm" class="header">NUEVO PROCESO</div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR PROCESO</div> <?php } ?>
					<?php if ($accion=="ver") { ?> <div id="tituloForm" class="header">VER PROCESO</div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_proceso.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="17%">Codigo Proceso</td>
									<td width="36%">
										<input value="<?php echo $codigoproceso ?>" NAME="codigoproceso" type="text" class="cajaGrande" id="codigoproceso" size="45" maxlength="3" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top">&nbsp;</td>
								</tr>									<tr>
									<td width="17%">Nombre Proceso</td>
									<td width="36%">
										<input value="<?php echo $nombreproceso ?>" NAME="nombreproceso" type="text" class="cajaGrande" id="nombreproceso" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top">&nbsp;</td>
								</tr>								
								<tr>
									<td>Validacion</td>
									<td>
										<input id="validacion" value="<?php echo $validacion ?>" type="text" class="cajaGrande" NAME="validacion" maxlength="4" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
								<tr>
									<td>Estado Proceso</td>
									<td>
										<input id="estado" value="<?php echo $estado ?>" type="text" class="cajaGrande" NAME="estado" maxlength="2" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*)</b></a>
									</td>
									<td colspan="3" align="left" valign="top"><ul id="lista-errores"></ul></td>
								</tr>
								<tr>
									<td>Llamada a Proceso</td>
									<td>
										<input id="dts" value="<?php echo $dts ?>" type="text" class="cajaGrande" NAME="dts" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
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
							<input id="codproceso" name="codproceso" value="<?php echo $codproceso ?>" type="hidden">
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
