<?php
	include ("../conectar.php");
	
	if (file_exists('../../joomla/eco.php')) {
		include('../../joomla/eco.php');
	} 
	if (file_exists('../joomla/eco.php')) {
		include('../joomla/eco.php');
	} 
	if (file_exists('../../eco.php')) {
		include('../../eco.php');
	}    
	if (file_exists('../eco.php')) {
		include('../eco.php');
	}   
	if (JFactory::getUser()->usertype == NULL) {
		// El usuario no esta logueado
		$user = "";
		$usuarioid=0;
		$usuarionombre="";
		$usuariouser="";
		$email="";
		$rut="";
		$telefono="";
		$direccion="";
		$localidad="";
		$provincia="";
		$codcliente="";			
		
		$totalp=number_format($_GET["totalp"],0,'','.');			
		
	} else {
		// El usuario esta logueado, se recuperan sus datos desde joomla para que confirme
		
		$user = JFactory::getUser();
		$usuarioid=$user->id;
		$usuarionombre=$user->name;
		$usuariouser=$user->username;
		$email="";
		
		$busqueda =" SELECT * FROM jos_users WHERE id='$usuarioid'";
		$rs_lineas=mysql_query($busqueda);
		if (0 < mysql_num_rows($rs_lineas)) {
			$email=mysql_result($rs_lineas,0,"email");
		}	

		$busqueda =" SELECT * FROM clientes WHERE userj='$usuarioid' and borrado=0";
		$rs_lineas=mysql_query($busqueda);
		if (0 < mysql_num_rows($rs_lineas)) {
			$rut=mysql_result($rs_lineas,0,"nif");
			$telefono=mysql_result($rs_lineas,0,"telefono");
			$direccion=mysql_result($rs_lineas,0,"direccion");
			$localidad=mysql_result($rs_lineas,0,"localidad");
			$provincia=mysql_result($rs_lineas,0,"codprovincia");
			$codcliente=mysql_result($rs_lineas,0,"codcliente");
			if ($usuarionombre=="") { $usuarionombre=mysql_result($rs_lineas,0,"nombre"); }

			//----------------------------------------------------------------------------------------------------------
			// Saca la direccion 
			//----------------------------------------------------------------------------------------------------------
			$query_tmpdr="SELECT * FROM direcciones WHERE codcliente='$codcliente' ";
			$rs_tmpdr=mysql_query($query_tmpdr);
			if (0 < mysql_num_rows($rs_tmpdr)) {
				$telefono=mysql_result($rs_tmpdr,0,"dirtelefono");
				$direccion=mysql_result($rs_tmpdr,0,"direccion");
				$localidad=mysql_result($rs_tmpdr,0,"dirlocalidad");
				$provincia=mysql_result($rs_tmpdr,0,"dircodprovincia");
				if ($email=="") { $email=mysql_result($rs_tmpdr,0,"diremail"); }
			}
		}	
	}
	$cadena_busqueda=$_GET["cadena_busqueda"];
    $codpedidotmp=$_SESSION['codpedidotmp'];
?>
<html>
	<head>
		<title>Proveedores</title>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>	
		<link href="../estilos/estilos_pedidos_fm.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />
		<style type="text/css">
        <!--
           .Estilo6 {font-family: Arial, Helvetica, sans-serif;font-weight: bold;font-size: 10px;}
           .Estilo8 {font-family: Arial, Helvetica, sans-serif}
           .Estilo9 {font-size: 11px}
           .Estilo1 {font-family: Verdana, Arial, Helvetica, sans-serif;font-size: 12px;color: #b3b82d;font-weight: bold}
        -->
        </style>
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				// Esta� utilizando EXPLORER
				cursor='hand';
			} else {
				// Esta� utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			//  =======================================
			//  Llamadas a otros scrip PHP
			//  =======================================
			function Validar_Ingreso(usuarioid) 
            { 
				autoriza=true;
				if ( document.getElementById("nombre").value=="" ) { autoriza=false; }
				if ( document.getElementById("direccion").value=="" ) { autoriza=false; }
				if ( document.getElementById("telefono").value=="" ) { autoriza=false; }
				if ( document.getElementById("comuna").value=="" ) { autoriza=false; }
				if ( document.getElementById("ciudad").value=="" ) { autoriza=false; }
				if ( autoriza===true ) {
					formulario.submit();
				} else {
					alert("Ingrese la informacion para el despacho ...");
				}
			}	
			
			function agregar_pedido(referencia) 
			{
				codpedidotmp=document.getElementById("codpedidotmp").value;				
				location.href="agregar_producto.php?referencia=" + referencia + "&codpedidotmp=" + codpedidotmp;
			}
					
			function ver_articulo(codarticulo) 
			{
				location.href="ver_articulo.php?codarticulo=" + codarticulo;
			}
			
			function ver_pedido() 
			{
				codpedidotmp=document.getElementById("codpedidotmp").value;				
				location.href="ver_pedido.php?codpedidotmp=" + codpedidotmp;
			}			
		
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function inicio() 
			{
				document.getElementById("arut").focus();
			}			
		
			function CambiaColor(esto,fondo,texto) 
			{
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto) 
			{
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}			
		
			function cancelar() 
			{
				location.href="ver_pedido.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			}

			function eliminar_producto(codigo,numlinea,codpedidotmp)	
			{
				if (confirm(" Desea eliminar este producto del pedido ? ")) 
				{
					document.getElementById("frame_datos").src="eliminar_producto.php?codigo="+codigo+"&numlinea="+numlinea+ "&codpedidotmp="+codpedidotmp;
				}
			}
			
			function getRut(e,accion){
				var e=window.event || e;
				var letra = e.keyCode;

				if (accion==1 || letra==13) {
					validarcliente2(3);
				}
			}			

			function validarcliente2(origen){
				var rut=document.getElementById("arut").value;
				miPopup = window.open("comprobarcliente3.php?origen="+origen+"&rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
			}				
			
			function val_rut(valrut) {
				rr=document.getElementById("arut").value;			
				var resultado=Rutdv(rr);
			}	
			
			function guardapedido()	{
				var rut=document.getElementById("arut").value;			
				var codpedidotmp=document.getElementById("codpedidotmp").value;			
				var nombre=document.getElementById("nombre").value;			
				var telefono=document.getElementById("telefono").value;			
				var mail=document.getElementById("mail").value;			
				var direccion=document.getElementById("direccion").value;			
				var comuna=document.getElementById("comuna").value;			
				var ciudad=document.getElementById("ciudad").value;			
				var usuarioid=document.getElementById("usuarioid").value;			
				var codcliente=document.getElementById("codcliente").value;			
				location.href="guardar_pedido.php?accion=nuevopedido"+"&cadena_busqueda=<? echo $cadena_busqueda?>"+"&codcliente="+codcliente+"&usuarioid="+usuarioid+"&arut="+rut+"&nombre="+nombre+"&telefono="+telefono+"&mail="+mail+"&direccion="+direccion+"&comuna="+comuna+"&ciudad="+ciudad+"&codpedidotmp="+codpedidotmp;
			}
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
            <div id="HeaderRegistro">
				<div align="center">
					<form name="formulario" id="formulario" method="post" action="guardar_pedido.php">
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="4%">&nbsp;</td>
								<td width="18%">&nbsp;</td>
								<td width="43%">&nbsp;</td>
								<td width="26%">&nbsp;</td>
								<td width="9%">&nbsp;</td>
							</tr>
							<tr>
								<td height="41">&nbsp;</td>
								<td colspan="3" class="Estilo1" >
									Estimado cliente, favor ingrese sus datos, con ello podra administrar sus pedidos y recibir ofertas.  
								<BR><BR>
									El costo de envio es de:
								<BR><BR>
									En santiago $ 3.000, a Regiones $ 10.000
								</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>RUT</td>
								<td><input name="arut" type="text" id="arut" value="<? echo $rut?>" size="40" onKeyUp="getRut(event,0);" onChange="val_rut('<?php echo $valrut; ?>')" onFocus="javascript:style.background='#FFD700';" onBlur="getRut(event,1);javascript:style.background='#FFFFFF';" ></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Nombre</td>
								<td><input name="nombre" id="nombre" value="<? echo $usuarionombre?>" type="text" size="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" /></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Mail</td>
								<td><input name="correo" id="correo" value="<? echo $email?>" type="text" size="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" /></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Telefonos</td>
								<td><input value="<? echo $telefono?>" size="40" name="telefono" type="text" id="telefono" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Direccion</td>
								<td><input value="<? echo $direccion?>" size="40" name="direccion" type="text" id="direccion" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Comuna</td>
								<td><input value="<? echo $localidad?>" size="40" name="comuna" type="text" id="comuna" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Ciudad</td>
								<td><input value="<? echo $provincia?>" size="40" name="ciudad" type="text" id="ciudad" maxlength="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Forma de Pago</td>
								<td>
									<select id="formapago" name="formapago" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<option value="0" >Efectivo a la entrega</option>
										<option value="1" >Transferencia bancaria</option>
										<option value="2" >Cheque a la entrega</option>
									</select>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							
							<?  if ( $usuarioid == 0 ) { ?> 						
							
							<tr>
								<td>&nbsp;</td>
								<td height="28">Ingrese un Usuario</td>
								<td><input name="username" type="text" id="username" size="20" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" /></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td height="28">Ingrese  una Clave</td>
								<td><input id="password" name="password" type="password" size="20" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" /></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Confirme la Clave</td>
								<td><input id="repassword" name="repassword" type="password" size="20" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  /></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							
							<?  } ?> 						
							
							<tr>
								<td>&nbsp;</td>
								<td colspan="2">
								<BR><BR>
								<? if ($usuarioid==0) { ?> 						
									<input value="Registrarse y Confirmar Pedido" type="button" name="button" onClick="Validar_Ingreso('<? echo $usuarioid ?>');" />
								<? } else { ?> 						
									<input value="Actualizar y Confirmar Pedido" type="button" name="button" onClick="Validar_Ingreso('<? echo $usuarioid ?>');" />
								<? } ?> 						
									<input value="Volver" type="button" name="button2" onClick="cancelar()" />
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							
						</table>
						<input id="totalp" name="totalp" value="<?echo $totalp?>" type="hidden">
						<input id="codpedidotmp" name="codpedidotmp" value="<?echo $codpedidotmp?>" type="hidden">
						<input id="usuarioid" name="usuarioid" value="<?echo $usuarioid?>" type="hidden">
						<input id="codcliente" name="codcliente" value="<?echo $codcliente?>" type="hidden">
					</form>
				</div>
				<div >
					<iframe id="frame_lineas" name="frame_lineas" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_lineas" name="frame_lineas"></ilayer>
					</iframe>	
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>				
				</div>
			</div>
		</div>
	</body>
</html>
