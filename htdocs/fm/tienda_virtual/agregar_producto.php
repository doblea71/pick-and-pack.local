<?php 
    include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 	

	$accion=$_GET["accion"];
	$referencia=$_GET["referencia"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$codpedidotmp=$_GET["codpedidotmp"];
	$cantidad=$_GET["cantidad"];
	echo "RMM2";
	$query = "SELECT referencia, descripcion, imagen, stock, precio_tienda, familias.nombre as nomfam, embalajes.nombre as nomemb ";
	$query.= "FROM articulos ";
	$query.= "LEFT JOIN embalajes ON articulos.codembalaje=embalajes.codembalaje ";
	$query.= "LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia ";
	$query.= "WHERE referencia='$referencia' ";
	$rs_query=mysql_query($query);

	$Areferencia=mysql_result($rs_query,0,"referencia");
	$nomfam=mysql_result($rs_query,0,"nomfam");	
	$nstock=mysql_result($rs_query,0,"stock");	
	$precio_tienda=mysql_result($rs_query,0,"precio_tienda");	
	$nomemb=mysql_result($rs_query,0,"nomemb");
	$imagen=mysql_result($rs_query,0,"imagen");	
	$descripcion=mysql_result($rs_query,0,"descripcion");	
		
?>
<html>
	<head>
		<title></title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">		
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/validar.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>	
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" /> 		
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
			document.getElementById("formulario").submit();		
		}

		function buscamonedas(accion) {
			// Se redirecciona a frame_datos para que no aparezca la ventana		
			var codproveedor=document.getElementById("AcboProveedores1").value;
			var codmoneda=document.getElementById("AcboMoneda").value;			
			miPopup = window.open("buscarmonedas.php?codproveedor="+codproveedor+"&codmoneda="+codmoneda+"&accion="+accion,"frame_datos","width=700,height=80,scrollbars=yes");			
		}		
		
		function actualizabarras() {
			var codb=document.getElementById("codigobarras").value;
			document.getElementById("imagencodigo").src="../barcode/barcode.php?encode=EAN-13&bdata="+codb+"&height=50&scale=2&bgcolor=%23FFFFEC&color=%23333366&type=jpg";
		}

		function abreVentana(){
			var codarticulo=document.getElementById("codarticulo").value;
			var imagen=document.getElementById("imagen").value;	
			var referencia=document.getElementById("Areferencia").value;				
			var miPopup = window.open("agrega_imagen.php?codarticulo="+codarticulo+"&imagen="+imagen+"&referencia="+referencia,"miwin","width=325,height=450,scrollbars=yes");
			miPopup.focus();
		}		

		function inicio() {
			// Elimina los espacios en blanco en los textareas
			document.getElementById("cantidad").focus();
		}
		
		function actualizaiva(impuesto) {
			var ptienda=document.getElementById("qprecio_tienda").value;	
			ptienda=(ptienda*1)+((ptienda*impuesto)/100);	
			document.getElementById("qprecio_iva").value=ptienda;		
		}
		
		function buscasubfamilias() {
			var AcboFamilias=document.getElementById("AcboFamilias").value;
			miPopup = window.open("buscarsubfamiliasedit.php?codfamilia="+AcboFamilias,"frame_datos","width=700,height=80,scrollbars=yes");			
		}			
		
		</script>
	</head>
	<body onload=inicio()>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar_producto.php" >
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="4%">&nbsp;</td>
									<td height="28" colspan="3" valign="middle"><?php echo "Categoria : ".$nomfam?></td>
									<td width="3%">&nbsp;</td>
								</tr>
								<tr>
									<td height="29">&nbsp;</td>
									<td colspan="3"><?php echo $descripcion?></td>
									<td>&nbsp;</td>
								</tr>						
								<tr>
									<td>&nbsp;</td>
									<td colspan="3" rowspan="8"><img id="fotoproducto" src="../fotos/<? echo $imagen?>" width="310" height="300px" border="1"></td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>

								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>						
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
								  <td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td width="18%">&nbsp;</td>
									<td width="19%">&nbsp;</td>
									<td width="51%">&nbsp;</td>
									<td>&nbsp;</td>
								</tr>						
								<tr>
									<td>&nbsp;</td>
									<td>Stock</td>
									<td><?php echo number_format($nstock,0,",",".")?></td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
								  <td>&nbsp;</td>
									<td>Valor por:</td>
									<td><?php echo $nomemb ?></td>
									<td>&nbsp;</td>
									<td align="left" valign="top">&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>Precio:</td>
									<td><?php echo "$ ".number_format($precio_tienda,0,",",".") ?></td>
									<td>&nbsp;</td>
								</tr>						
								<tr>
									<td>&nbsp;</td>
									<td>Cantidad:</td>
									<td>
          								<input name="cantidad" value="<? echo $cantidad?>" type="text" id="cantidad" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                                    </td>
									<td align="right">
										<img src="../img/botonsave.jpg" width="85" height="22" onClick="validayenvia();" border="1" onMouseOver="style.cursor=cursor">&nbsp;&nbsp;
										<img src="../img/botonvolver.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor"></td>
								  <td>&nbsp;</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
							</table>
						  <input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
							<input type="hidden" id="precio" name="precio" value="<?php echo $precio_tienda ?>">
							<input type="hidden" id="referencia" name="referencia" value="<?php echo $referencia ?>">
							<input type="hidden" id="codpedidotmp" name="codpedidotmp" value="<?php echo $codpedidotmp ?>">
						</form>	
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>					  
					</div>			  
				</div>
			</div>
		</div>
	</body>
</html>
