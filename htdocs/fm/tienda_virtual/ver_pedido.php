<?php
	include ("../conectar.php");
	
	if (file_exists('../../joomla/eco.php'))
	{
		include('../../joomla/eco.php');
	} 
	if (file_exists('../joomla/eco.php'))
	{
		include('../joomla/eco.php');
	} 
	if (file_exists('../../eco.php'))
	{
		include('../../eco.php');
	}    
	if (file_exists('../eco.php'))
	{
		include('../eco.php');
	}   

	if (JFactory::getUser()->usertype == NULL) 
	{
		// El usuario no esta logueado	
		$user = "";
		$usuarioid=0;
		$usuarionombre="";
		$usuariouser="";
	} 
	else 
	{
		// El usuario esta logueado
		$user = JFactory::getUser();
		$usuarioid=$user->id;
		$usuarionombre=$user->name;
		$usuariouser=$user->username;
	}	
	
	$cadena_busqueda=$_GET["cadena_busqueda"];
    $codpedidotmp=$_SESSION['codpedidotmp'];
?>
<html>
	<head>
		<title>Proveedores</title>
		<link href="../estilos/estilos_pedidos_fm.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function inicio() 
			{
				document.formulariopedido.submit();			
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
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			}

			function eliminar_producto(codigo,numlinea,codpedidotmp)	
			{
				if (confirm(" Desea eliminar este producto del pedido ? ")) 
				{
					document.getElementById("frame_datos").src="eliminar_producto.php?codigo="+codigo+"&numlinea="+numlinea+ "&codpedidotmp="+codpedidotmp;
				}
			}
			
			function confirmapedido()	
			{
				total=document.getElementById("total").value;				
				location.href="confirma_pedido.php?accion=nuevopedido&usuarioid=<? echo $usuarioid?>&totalp="+total+"&cadena_busqueda=<? echo $cadena_busqueda?>";
			}			

		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
            <div id="HeaderResultados">
				<form id="formulariopedido" name="formulariopedido" method="post" action="frame_pedido.php" target="frame_lineas" >
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="2%"></td>
							<td></td>
							<td width="6%"></td>
							<td width="7%"></td>
							<td width="33%"></td>
							<td width="10%"></td>
							<td width="1%"></td>
						</tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>Hola <? echo $usuarionombre?>, el detalle de tu pedido es:</td>
						  <td></td>
						  <td></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td></td>
						  <td>
						  </td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
							<td width="2%">&nbsp;</td>
							<td width="41%" valign="middle"> Total Pedido $ :
							  <input readonly name="total" type="text" id="total" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>&nbsp;</td>
							<td width="7%">
							</td>
							<td width="33%" align="right"><img src="../img/confirmapedido.jpg" width="110" height="22" onClick="confirmapedido();" border="1" onMouseOver="style.cursor=cursor"></td>
							<td width="10%" align="left"><img src="../img/botonvolver.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor"></td>
							<td width="1%">&nbsp;</td>
						</tr>
						<tr>
							<td width="2%">&nbsp;</td>
							<td width="41%">&nbsp;</td>
							<td width="6%">&nbsp;</td>
							<td width="7%">&nbsp;
							<td width="33%">&nbsp;</td>
							<td width="10%">&nbsp;</td>
							<td width="1%">&nbsp;</td>
						</tr>						
					</table>
                                <input id="codpedidotmp" name="codpedidotmp" value="<? echo $codpedidotmp?>" type="hidden">
				</form>	
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="20%"></td>
						<td width="40%"></td>
						<td width="10%"></td>
						<td width="10%"></td>
						<td width="10%"></td>
						<td width="10%"></td>
					</tr>
				</table>			
            </div>		
 			<div >
				<iframe id="frame_lineas" name="frame_lineas" width="100%" height="620" frameborder="0">
					<ilayer width="100" height="620" id="frame_lineas" name="frame_lineas"></ilayer>
				</iframe>	
				<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
				</iframe>				
			</div>
		</div>
	</body>
</html>
