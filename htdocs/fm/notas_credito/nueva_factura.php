<?php 
	include ("../conectar.php"); 

	$base=$_GET["baseimponible"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$fechahoy=date("Y-m-d");
	$sel_fact="INSERT INTO nc_facturastmp (codfactura,fecha) VALUE ('','$fechahoy')";
	$rs_fact=mysql_query($sel_fact);
	$codfacturatmp=mysql_insert_id();

?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>
		<script language="javascript">
			var cursor;
			if (document.all) {
			// Está utilizando EXPLORER
			cursor='hand';
			} else {
			// Está utilizando MOZILLA/NETSCAPE
			cursor='pointer';
			}
			
			function inicio() {
				document.getElementById("codcliente").value="";
				document.getElementById("nombre").value="Seleccione el cliente";
				document.getElementById("codcliente").focus();
			}
			
			var miPopup
			function abreVentana(){
				limpiaheader();
				miPopup = window.open("ver_clientes2.php","miwin","width=700,height=550,scrollbars=yes");
				miPopup.focus();
			}
			
			function ventanaArticulos(){
				var codigo=document.getElementById("codcliente").value;
				if (codigo=="") {
					alert ("Debe introducir el codigo del cliente");
				} else {
					miPopup = window.open("ver_articulos.php","miwin","width=750,height=550,scrollbars=yes");
					miPopup.focus();
				}
			}
			
			function cancelar() {
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";				
			}
			
			function limpiarcaja() {
				document.getElementById("nombre").value="";
				document.getElementById("rut").value="";
			}
			
			function validar_cabecera()
			{
				var mensaje="";
				if (document.getElementById("nombre").value=="") mensaje+="  - Nombre\n";
				if (document.getElementById("fecha").value=="") mensaje+="  - Fecha\n";
							
				if (mensaje!="") {
					alert("Atencion, favor ingrese la siguiente informacion:\n\n"+mensaje);
				} else {
					document.getElementById("formulario").submit();
				}
			}	
			
			function validar(envio) 
			{
				var mensaje="";
				var entero=0;
				var enteroo=0;
			
				if (document.getElementById("referencia").value=="") mensaje="  - Referencia\n";
				if (document.getElementById("descripcion").value=="") mensaje+="  - Descripcion\n";
				if (document.getElementById("precio").value=="") { 
							mensaje+="  - Falta el precio\n"; 
				} else {
					if (isNaN(document.getElementById("precio").value)==true) {
						mensaje+="  - El precio debe ser numerico\n";
					}
				}
				if (document.getElementById("cantidad").value=="") 
				{ 
					mensaje+="  - Falta la cantidad\n";
				} else {
					enteroo=parseInt(document.getElementById("cantidad").value);
					if (isNaN(enteroo)==true) {
						mensaje+="  - La cantidad debe ser numerica\n";
					} else {
						document.getElementById("cantidad").value=enteroo;
					}
				}
				if (document.getElementById("descuento").value=="") 
				{ 
					document.getElementById("descuento").value=0 
				} else {
					entero=parseInt(document.getElementById("descuento").value);
					if (isNaN(entero)==true) {
						mensaje+="  - El descuento debe ser numerico\n";
					} else {
						document.getElementById("descuento").value=entero;
					}
				} 
				if (document.getElementById("importe").value=="") mensaje+="  - Falta el importe\n";
					
				if (mensaje!="") {
					alert("Atencion, se han detectado las siguientes incorrecciones:\n\n"+mensaje);
					return false;
				} else {
					document.getElementById("baseimponible").value=parseFloat(document.getElementById("baseimponible").value) + parseFloat(document.getElementById("importe").value);	
					cambio_iva();
					if (envio) {
						document.formulario_lineas.submit();
						document.formulario_lineas.referencia.value="";
						document.formulario_lineas.precio.value="";
						document.formulario_lineas.importe.value="";
						document.formulario_lineas.cantidad.value=1;
						document.formulario_lineas.descuento.value="";	
						document.formulario_lineas.descripcion.value="";					
						document.formulario_lineas.referencia.focus();
					}
					return true;
				}
			}
				
			function cambio_iva() {
				var original=parseFloat(document.getElementById("baseimponible").value);
				var result=Math.round(original*100)/100 ;
				document.getElementById("baseimponible").value=result;
		
				document.getElementById("baseimpuestos").value=parseFloat(result * parseFloat(document.getElementById("iva").value / 100));
				var original1=parseFloat(document.getElementById("baseimpuestos").value);
				var result1=Math.round(original1*100)/100 ;
				document.getElementById("baseimpuestos").value=result1;
				var original2=parseFloat(result + result1);
				var result2=Math.round(original2*100)/100 ;
				document.getElementById("preciototal").value=result2;
			}	
			
			function abreVentanadir(){
				var codcliente=document.getElementById("codcliente").value;
				if (codcliente=="") {
					alert ("Debe introducir el codigo del cliente");
				} else {
				miPopup = window.open("ver_direcciones.php?codcliente="+codcliente,"miwin","width=700,height=380,scrollbars=yes");
				miPopup.focus();
				}
			}
			
			function abreVentanaven(){
				var codcliente=document.getElementById("codcliente").value;
				if (codcliente=="") {
					alert ("Debe introducir el codigo del cliente");
				} else {
				miPopup = window.open("ver_vendedor.php?codcliente="+codcliente,"miwin","width=700,height=380,scrollbars=yes");
				miPopup.focus();
				}
			}
			
			//  Valida el ingrseo de articulos:
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getKeyCode(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("referencia").value="";
					document.getElementById("precio").value="";
					document.getElementById("importe").value="";
					document.getElementById("cantidad").value=1;
					document.getElementById("descuento").value="";	
					document.getElementById("descripcion").value="";
					document.getElementById("referencia").focus();
				}
				else {
					codigo=document.getElementById("referencia").value;
					if (codigo.length>=15 || letra==13) {	
						if (codigo.length==0 ) {	
							validar_cabecera();
						} else {	
							validarArticulo();
						}						
					}
				}	
			}
			
			//  Valida el ingrseo de cantidad de articulos y llama a validar stock:
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getcantidad(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("cantidad").value=1;
					document.getElementById("cantidad").focus();
				}
				else {
					codigo=document.getElementById("cantidad").value;
					if (codigo.length>=4 || letra==13) {	
						validarstock();
					}
				}	
			}

			function validarstock(){
				var cantidad=document.getElementById("cantidad").value;
				var referencia=document.getElementById("referencia").value;	
				miPopup = window.open("comprobarstock.php?cantidad="+cantidad+"&referencia="+referencia,"frame_datos","width=700,height=80,scrollbars=yes");
				miPopup.close();	
			}				
			
			//  Valida codigo cliente
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getCodCli(e){
				var e=window.event || e;
				var letra = e.keyCode;
				
				if (letra==27) {
					limpiaheader();
					document.getElementById("codcliente").focus();
				}
				else {
					codigo=document.getElementById("codcliente").value;
					if (codigo.length>=5 || letra==13) {
						validarcliente(1);
					}
				}	
			}
			
			function validarcliente(origen){
				var codigo=document.getElementById("codcliente").value;
				var nombrecli=document.getElementById("nombre").value;
				var rut=document.getElementById("rut").value;
				miPopup = window.open("comprobarcliente.php?codcliente="+codigo+"&nombrecli="+nombrecli+"&origen="+origen+"&rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function limpiaheader(){
				document.getElementById("nombre").value="";
				document.getElementById("rut").value="";
				document.getElementById("codcliente").value="";
				document.getElementById("cboVendedor").value="";
				document.getElementById("nombrevendedor").value="";
				document.getElementById("coddireccion").value="";	
				document.getElementById("cboDireccion").length=0;
				document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
				document.getElementById("cboDireccion").options.length=1;			
			}
			
			function getNomCli(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					limpiaheader();
					document.getElementById("nombre").focus();
				}
				else {
					ncodigo=document.getElementById("nombre").value;
					if (ncodigo.length>=15 || letra==13) {	
						validarcliente(2);
					}
				}	
			}

			//  Cuando hay cambios en el campo cantidad o descuento, se actualiza el importe y valida los campos
			//  Luego se hace el submit para agregar el articulo a la lista
			//  Luego se limpia los campos
			//  Luego se deja el foco nuevamente en el campo codigo de producto			
			function actualizar_importe(e,llamada)
			{
				var e=window.event || e;
				var letra = e.keyCode;			
					
				var precio=document.getElementById("precio").value;
				var cantidad=document.getElementById("cantidad").value;
				var descuento=document.getElementById("descuento").value;
				descuento=descuento/100;
				total=precio*cantidad;
				descuento=total*descuento;
				total=total-descuento;
				var original=parseFloat(total);
				var result=Math.round(original*100)/100;
				document.getElementById("importe").value=result;
				
				if (letra==13) { 
					if (validar(false)) {
						switch(llamada)	{
						case 1:	document.formulario_lineas.precio.focus();
								document.formulario_lineas.precio.select();
								break;
						case 2:	document.formulario_lineas.descuento.focus();
								document.formulario_lineas.descuento.select();
								break;
						case 3:	document.formulario_lineas.submit();							
								document.formulario_lineas.referencia.value="";
								document.formulario_lineas.precio.value="";
								document.formulario_lineas.importe.value="";
								document.formulario_lineas.cantidad.value=1;
								document.formulario_lineas.descuento.value="";	
								document.formulario_lineas.descripcion.value="";					
								document.formulario_lineas.referencia.focus();
								break;
						}	
					}	
				}				
			}
			
			function validarArticulo(){
				var codigo=document.getElementById("referencia").value;
				miPopup = window.open("comprobararticulo.php?referencia="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
				miPopup.close();	
			}		
		
			//  Valida codigo cliente
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getRut(e){
				var e=window.event || e;
				var letra = e.keyCode;
				
				if (letra==27) {
					limpiaheader();
					document.getElementById("rut").focus();
				}
				else {
					codigo=document.getElementById("rut").value;
					if (codigo.length>=12 || letra==13) {
						// Valida el RUT y llama a la rutina de validacion de los otros campos
						var resultado=Rut(codigo);
						if (resultado) validarcliente(3);
					}
				}	
			}
			
		</script>
	</head>
	<body onload=inicio()>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
					<div id="tituloForm_nf" class="header">INGRESAR NUEVA FACTURA</div>
					<div id="zonaContenido_nfNF">
						<form id="formulario" name="formulario" method="post" action="guardar_factura.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="17%">C&oacute;digo Cliente </td>
									<td colspan="3">
										<input NAME="codcliente" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" onKeyUp="getCodCli(event);" type="text" class="cajaPequena" id="codcliente" size="6" maxlength="5">
										<img src="../img/ver.png" width="16" height="16" onClick="abreVentana()" title="Buscar cliente" onMouseOver="style.cursor=cursor">
									</td>
									<td width="15%">IVA </td>
									<td width="43%"><input name="iva" type="text" class="cajaPequena2" id="iva" size="5" maxlength="5" value="<? echo $ivaimp?>" onChange="cambio_iva()" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
%&nbsp;</td>									
								</tr>						
								<tr>
									<td width="10%"><?php echo $nombrerut; ?></td>
									<td width="31%"><input name="rut" type="text" class="cajaPequena" id="rut" size="20" maxlength="20" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" onKeyUp="getRut(event);" ></td>
									<td width="1%"></td>
									<td width="1%"></td>
									<td width="1%">Fecha</td>
									<td width="2%"><? $hoy=date("d/m/Y"); ?>
										<input name="fecha" type="text" class="cajaPequena" id="fecha" size="10" maxlength="10" value="<? echo $hoy?>" readonly>
										<script type="text/javascript">
											Calendar.setup(
											  {
											inputField : "fecha",
											ifFormat   : "%d/%m/%Y",
											button     : "Image1"
											  }
											);
										</script>                                     
										<img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'">
									</td>
								</tr>
								<tr>
									<td>Nombre</td>
									<td colspan="3"><input name="nombre" onKeyUp="getNomCli(event);" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" type="text" class="cajaGrande" id="nombre" size="45" maxlength="45" ></td>                        
									<td>C&oacute;digo Vendedor</td>
									<td><input name="cboVendedor" type="text" class="cajaPequena" id="cboVendedor" size="6" maxlength="5" readonly>
                                    <img src="../img/ver.png" width="16" height="16" onClick="abreVentanaven()" title="Buscar vendedor" onMouseOver="style.cursor=cursor"></td>
								</tr>
								<tr>
									<td>Direccion</td>
									<td colspan="3"><select id="cboDireccion" name="cboDireccion" class="comboGrande" >
									  <option value="0">Seleccione una Direccion</option>
									  </select>									  &nbsp;&nbsp;&nbsp;&nbsp;
									<td>Vendedor</td>
									<td><input name="nombrevendedor" type="text" class="cajaGrande" id="nombrevendedor" size="45" maxlength="45" readonly></td>
								</tr>
							</table>	
							<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
							<input id="baseimpuestos2" name="baseimpuestos" value="<? echo $baseimpuestos?>" type="hidden">
							<input id="baseimponible2" name="baseimponible" value="<? echo $baseimponible?>" type="hidden">
							<input id="preciototal2" name="preciototal" value="<? echo $preciototal?>" type="hidden">
							<input id="accion" name="accion" value="alta" type="hidden">
							<input name="coddireccion" id="coddireccion" type="hidden" > 
							<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
						</form>
					</div>
					<br>
					<div id="frmBusqueda4MIL">
						<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">
							<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
								<tr>
									<td width="9%">Cod. Articulo</td>
									<td><input tabindex="1" name="referencia" type="text" onkeyup="getKeyCode(event);" class="cajaMedia" id="referencia" size="20" maxlength="20" onfocus="javascript:style.background='#FFD700';" onblur="javascript:style.background='#FFFFFF';"</td>
									<td align="left"><img src="../img/ver.png" width="16" height="16" onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor" title="Buscar articulos">                   
									<td align="left">Cantidad                  
									<td width="3%">&nbsp;</td>
									<td><input name="cantidad" type="text" class="cajaMinima" id="cantidad" size="10" maxlength="10" value=1 onKeyUp="getcantidad(event);" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
									<td><input name="factorprecio" type="hidden" class="cajaMinima" id="factorprecio" size="10" maxlength="5" readonly></td>
									<td>Importe
									<td width="12%"><input name="importe" type="text" class="cajaPequena2" id="importe" size="10" maxlength="10" value="0" readonly>
									<? echo $simbolomoneda ?></td>
								</tr>
								<tr>
									<td>Descripcion</td>
									<td width="18%"><input NAME="descripcion" type="text" class="cajaMedia" id="descripcion" size="30" maxlength="30" readonly></td>
									<td width="4%">                    
									<td width="5%">Precio<td><? echo $simbolomoneda ?></td><td width="7%"><input NAME="precio" type="text" class="cajaPequena2" id="precio" size="10" maxlength="10" onKeyUp="actualizar_importe(event,2);" ></td>
									<td width="10%">&nbsp;</td>
									<td width="9%">Dcto.</td>
									<td width="7%"><input tabindex="2" name="descuento" type="text" class="cajaMinima" id="descuento" size="10" maxlength="10" onKeyUp="actualizar_importe(event,3)" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									%<td width="16%"><img src="../img/botonagregar.jpg" width="72" height="22" border="1" onClick="validar(true)" onMouseOver="style.cursor=cursor" title="Agregar articulo"></td>
								</tr>
							</table>
					</div> 
							<input name="codarticulo" value="<? echo $codarticulo?>" type="hidden" id="codarticulo">
							<br>
							<div id="frmBusqueda2z">
								<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
									<tr class="cabeceraTabla">
										<td width="5%">ITEM</td>
										<td width="18%">CODIGO</td>
										<td width="39%">DESCRIPCION</td>
										<td width="9%">CANTIDAD</td>
										<td width="9%">PRECIO</td>
										<td width="8%">DCTO %</td>
										<td width="8%">IMPORTE</td>
										<td width="4%">&nbsp;</td>
									</tr>
								</table>
								<div id="lineaResultadoAWNF">
									<iframe width="100%" height="250" id="frame_lineas" name="frame_lineas" frameborder="0">
										<ilayer width="100%" height="250" id="frame_lineas" name="frame_lineas"></ilayer>
									</iframe>		
									<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
										<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
									</iframe>
								</div>
							</div>
							<div id="frmBusqueda" style="display:none">
								<table width="25%" border=0 align="right" cellpadding=3 cellspacing=0 class="fuente8">
								  <tr>
									<td width="27%" class="busqueda">Sub-total</td>
									<td width="73%" align="right"><div align="center"><? echo $simbolomoneda ?>
									  <input class="cajaTotales" name="baseimponible" type="text" id="baseimponible" size="12" value=0 align="right" readonly> 
									</div></td>
								  </tr>
								  <tr>
									<td class="busqueda">IVA</td>
									<td align="right"><div align="center"><? echo $simbolomoneda ?>
									  <input class="cajaTotales" name="baseimpuestos" type="text" id="baseimpuestos" size="12" align="right" value=0 readonly> 
									</div></td>
								  </tr>
								  <tr>
									<td class="busqueda">Precio Total</td>
									<td align="right"><div align="center"><? echo $simbolomoneda ?>
									  <input class="cajaTotales" name="preciototal" type="text" id="preciototal" size="12" align="right" value=0 readonly> 
									</div></td>
								  </tr>
								</table>
							</div>
							<div id="botonBusquedaAWA">					
								<div align="center">
									<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar_cabecera()" border="1" onMouseOver="style.cursor=cursor">
									<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
									<input id="codfamilia" name="codfamilia" value="<? echo $codfamilia?>" type="hidden">
									<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">	
									<input id="preciototal2" name="preciototal" value="<? echo $preciototal?>" type="hidden">
								
								</div>
							</div>
						</form>
						
				</div>
			</div>
		</div>
	</body>
</html>
