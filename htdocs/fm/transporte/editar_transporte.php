<?php 
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; }
	$codtransporte=$_GET["codtransporte"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$cadena_devuelta=$_GET["cadena_devuelta"];	

	// Es una modificacion de Proveedor 
	if ($accion=="modificar") {
		$query="SELECT * FROM transporte WHERE codtransporte='$codtransporte'";
		$rs_query=mysql_query($query);
		$nombre=mysql_result($rs_query,0,"nombre");
		$telefono=mysql_result($rs_query,0,"fono");
		$email=mysql_result($rs_query,0,"emailt");
		$contactop=mysql_result($rs_query,0,"contactot");
		$direccion=mysql_result($rs_query,0,"direccion1");	
		$direccion2=mysql_result($rs_query,0,"direccion2");	
		$celular=mysql_result($rs_query,0,"celulart");			
	}
	else { 
		// Es un Nuevo Proveedor 
		if (isset($cadena_devuelta)) {
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_busqueda=split("~",$cadena_devuelta);
			$nombre=$array_cadena_busqueda[1];
			$telefono=$array_cadena_busqueda[2];			
			$email=$array_cadena_busqueda[3];		
			$contactop=$array_cadena_busqueda[4];				
			$direccion=$array_cadena_busqueda[5];		
			$direccion2=$array_cadena_busqueda[6];
			$celular=$array_cadena_busqueda[7];			
		} else {
			$cadena_devuelta="";
			$nombre="";	
			$telefono="";
			$email="";
			$contactop="";
			$direccion="";
			$direccion2="";
			$celular="";			
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
		<script language="javascript">
		
		function cancelar() {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			location.href="index.php?cadena_busqueda=" + cadena_busqueda;
		}
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function limpiar() {
			document.getElementById("formulario").reset();
		}
		
		function validayenvia() {
			validar(document.getElementById("formulario"),true); 
		}			

		function inicio() {
			document.getElementById("Anombre").focus();
		}
		
		</script>
	</head>
	<body onload=inicio()>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<?php if ($accion=="alta") { ?>	<div id="tituloForm" class="header">NUEVO TRANSPORTE</div> <?php } ?>
				<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header">MODIFICAR TRANSPORTE</div> <?php } ?>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_transporte.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						
						<tr>
							<td width="21%">Nombre Transporte</td>
						    <td width="37%"><input value="<?php echo $nombre ?>" NAME="Anombre" type="text" class="cajaGrande" id="Anombre" size="45" maxlength="45"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
					        <td width="42%" rowspan="8" align="left" valign="top"><ul id="lista-errores"></ul></td>
						</tr>
						<tr>
							<td>Persona de Contacto</td>
							<td><input id="contactop" value="<?php echo $contactop ?>" type="text" class="cajaGrande" NAME="contactop" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						</tr>						
						<tr>
							<td>Tel&eacute;fono </td>
							<td><input id="Atelefono" value="<?php echo $telefono ?>" name="Atelefono" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
						</tr>
						<tr>
							<td>Celular</td>
							<td><input id="acelular" value="<?php echo $celular ?>" name="acelular" type="text" class="cajaGrande" maxlength="25" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
						</tr>						
						<tr>
							<td>Correo electr&oacute;nico  </td>
							<td><input NAME="Aemail" value="<?php echo $email ?>" type="text" class="cajaGrande" id="Aemail" size="35" maxlength="35" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
                        </tr>
						<tr>
						  <td>Direcci&oacute;n 1</td>
						  <td><input NAME="adireccion" value="<?php echo $direccion ?>" type="text" class="cajaGrande" id="adireccion" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
					    </tr>
						<tr>
						  <td>Direcci&oacute;n 2</td>
						  <td><input NAME="adireccion2" value="<?php echo $direccion ?>" type="text" class="cajaGrande" id="adireccion2" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
					    </tr>

					</table>
			    </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validayenvia()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" onClick="limpiar()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">		
					<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
					<input id="id" name="id" value="<?php echo $codtransporte ?>" type="hidden">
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
