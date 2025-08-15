<?php 
	include ("../navegador.php"); 
	include ("../conectar.php"); 

	$fechahoy=date("Y-m-d");
	$sel_fact="INSERT INTO facturastmp (codfactura, fecha) VALUE ('','$fechahoy')";
	$rs_fact=mysql_query($sel_fact);
	$codfacturatmp=mysql_insert_id();

	if (!isset($clientemostrador)) { $clientemostrador=0; }
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosventamostrador.css" type="text/css" rel="stylesheet">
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
			
			var miPopup;
			function abreventana(){
				miPopup = window.open("ver_clientes.php","miwin","location=1,status=1,scrollbars=1,width=850,height=500");
				miPopup.focus();
			}
			
			function abreventanacli(){
				miPopup = window.open("nuevo_cliente.php","miwin","location=1,status=1,scrollbars=1,width=970,height=565");
				miPopup.focus();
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
			
			function ventanaArticulos(){
				var codigo=document.getElementById("codcliente").value;
				if (codigo=="") {
					alert ("Debe introducir el codigo del cliente");
				} else {
					miPopup = window.open("ver_articulos.php","miwin","width=850,height=550,scrollbars=yes");
					miPopup.focus();
				}
			}
			
			function getCodBarras(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("descripcion").value="";
					document.getElementById("precio").value="";
					document.getElementById("importe").value="";
					document.getElementById("codbarras").value="";
					document.getElementById("cantidad").value=1;
					document.getElementById("descuento").value="";
					document.getElementById("codbarras").focus();
				}
				else {
					codigo=document.getElementById("codbarras").value;
					if (codigo.length>=13 || letra==13 ) {	
						if (codigo.length==0 ) {
							if (confirm(" Desea guardar la factura ? ")) {						
								validar_cabecera();
							}	
						} else {	
							validarArticulo();
						}	
					}
				}	
			}
		
			function validarArticulo(){
				var codbarras=document.getElementById("codbarras").value;
				miPopup = window.open("comprobararticulo2.php?codbarras="+codbarras,"frame_datos","width=700,height=80,scrollbars=yes");
			}		
			
			function cancelar() {
				location.href="index.php";
			}
			
			function validar_cabecera()	{
				var mensaje="";
				if (document.getElementById("codcliente").value=="") mensaje+="  - Codigo del Cliente\n";
				if (document.getElementById("cboDireccion").value==0) mensaje+="  - Direccion\n";
				if (document.getElementById("arut").value=="") mensaje+="  - RUT\n";
				if (document.getElementById("nombre").value=="") mensaje+="  - Nombre del Cliente\n";
				if (document.getElementById("numitems").value==0) mensaje+="  - Ingrese productos ...\n";

				if (mensaje!="") {
					alert("Atencion, ingrese la siguiente información:\n\n"+mensaje);
					document.getElementById("codbarras").focus();
				} else {
					document.getElementById("formulario").submit();
				}
			}	
			
			function validar(envio) 
			{
				var mensaje="";
				var entero=0;
				var enteroo=0;
			
				if (document.getElementById("codbarras").value=="") mensaje="  - Codigo de barras\n";
				if (document.getElementById("descripcion").value=="") mensaje+="  - Descripcion\n";
				if (document.getElementById("precio").value=="") { 
					mensaje+="  - Falta el precio\n"; 
				} else {
					if (isNaN(document.getElementById("precio").value)==true) {
						mensaje+="  - El precio debe ser numerico\n";
					}
				}
				if (document.getElementById("cantidad").value=="") { 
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
					document.getElementById("descuento").value=0; 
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
					if (envio) {
						document.getElementById("formulario_lineas").submit();
						document.getElementById("codbarras").value="";
						document.getElementById("descripcion").value="";
						document.getElementById("precio").value="";
						document.getElementById("cantidad").value=1;
						document.getElementById("importe").value="";
						document.getElementById("descuento").value=0;
					}
					return true;
				}
			}
			
			function inicio(codigocliente) {
				document.getElementById("codcliente").value=1;
				validarcliente2(1);					
				document.getElementById("confactura").checked=false;	
				document.getElementById("frmbusquedavnta").style.visibility="hidden";	
				document.getElementById("frmbusquedavnta").style.position="absolute";				
				document.getElementById("codbarras").focus();
			}
				
			function limpiaheader(){
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";
				document.getElementById("cboDireccion").length=0;
				document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
				document.getElementById("cboDireccion").options.length=1;
				document.getElementById("codcliente").value="";			
				document.getElementById("codvendedor").length=0;
				document.getElementById("codvendedor").options[0]=new Option("Seleccione el vendedor");
				document.getElementById("codvendedor").options.length=1;				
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
						validarcliente2(2);
					}
				}	
			}
			
			function validarcliente2(origen){
				var codigo=document.getElementById("codcliente").value;
				var nombrecli=document.getElementById("nombre").value;
				var rut=document.getElementById("arut").value;
				miPopup = window.open("comprobarcliente2.php?codcliente="+codigo+"&nombrecli="+nombrecli+"&origen="+origen+"&rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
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
					document.getElementById("arut").focus();
				}
				else {
					codigo=document.getElementById("arut").value;
					if (codigo.length>=12 || letra==13) {
						// Valida el RUT y llama a la rutina de validacion de los otros campos
						validarcliente2(3);
					}
				}	
			}
			
			// Formatea el RUT 
			function val_rut(valrut) {
				if (valrut=="SI") { 
					rr=document.getElementById("arut").value;			
					var resultado=Rutdv(rr);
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
						if (document.getElementById("cantidad").value>0) {
							validarstock();
						} else { 
							alert("Ingrese una cantidad mayor que cero ...");
							document.getElementById("cantidad").value=1;
						}	
					}
				}	
			}

			function validarstock(){
				var cantidad=document.getElementById("cantidad").value;
				var codbarras=document.getElementById("codbarras").value;	
				miPopup = window.open("comprobarstock.php?cantidad="+cantidad+"&codbarras="+codbarras,"frame_datos","width=700,height=80,scrollbars=yes");
				miPopup.close();	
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
				
				if (precio>0 && descuento>=0 ) {
					descuento=descuento/100;
					var total=precio*cantidad;
					descuento=total*descuento;
					total=total-descuento;
					var original=parseFloat(total);
					var result=Math.round((original*100)/100) ;
					document.getElementById("importe").value=result;
					
					if (letra==13) { 
						if (validar(false)) {
							switch(llamada)	{
							case 1:	document.getElementById("precio").focus();
									document.getElementById("precio").select();
									break;
							case 2:	document.getElementById("descuento").focus();
									document.getElementById("descuento").select();
									break;
							case 3:	document.formulario_lineas.submit();							
									break;
							}	
						}	
					}				
				} else {
					alert("Ingrese precio y descuento mayores que cero ...");
					document.getElementById("precio").value=1;
					document.getElementById("descuento").value=0;					
				}	
			}
					
			function sifactura() {
				if (document.getElementById("confactura").checked==true) {
					document.getElementById("frmbusquedavnta").style.visibility="visible";	
					document.getElementById("frmbusquedavnta").style.position="relative";
				} else {
					document.getElementById("frmbusquedavnta").style.visibility="hidden";	
					document.getElementById("frmbusquedavnta").style.position="absolute";
				}	
			}			
			
		</script>
	</head>
	<body style="font-size:1.5em" onload=inicio(<?php echo $clientemostrador; ?>)>
		<div id="wrapper">
			<div align="center">
				<div id="tituloForm" class="headermostrador">VENTA EN MOSTRADOR</div>
				<div id="frmbusquedavnta" class="aspectomarco" style="visibility:hidden; position:absolute" >
					<form id="formulario" name="formulario" method="post" action="guardar_factura.php" style = 'none';   >
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="12%">C&oacute;digo Cliente </td>
								<td></td>
								<td width="2%">&nbsp;</td>
								<td width="9%">Direccion</td>
								<td><select id="cboDireccion" class="cajaMediana" name="cboDireccion" >
								  <option value="0">Seleccione una Direccion</option>
							    </select></td>
								<td>&nbsp;</td>
								<td>IVA</td>
								<td>&nbsp;</td>
								<td><input name="iva" type="text" id="iva" size="10" maxlength="5" value="<? echo $ivaimp?>" readonly ">%</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td width="12%"><?php echo $nombrerut; ?></td>
								<td width="29%">
									<input onChange="val_rut('<?php echo $valrut; ?>')" onkeyup="getRut(event);" class="cajaMediana" tabindex="2" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar cliente" onClick="abreventana()" onMouseOver="style.cursor=cursor">
									<img src="../img/cliente.png" width="16" height="16" align="absmiddle" title="Buscar cliente" onClick="abreventanacli()" onMouseOver="style.cursor=cursor">
								</td>
								<td width="2%"></td>
								<td width="9%">Vendedor</td>
								
								<td>
									<select id="codvendedor" class="cajaMediana" name="codvendedor" >
										<option value="<? echo $codvendedor?>">Seleccione un Vendedor</option>
									</select>
								</td>								
								<td>&nbsp;</td>
								<td>Fecha</td>
								<td>&nbsp;</td>
                                <? $hoy=date("d/m/Y"); ?>
								<td><input name="fecha" type="text" id="fecha" size="10" maxlength="10" value="<? echo $hoy?>" readonly>
									<img src="../img/calendario.png" name="Image1" width="16" height="16" border="0" align="absmiddle" id="Image1"onMouseOver="this.style.cursor='pointer'">
									<script type="text/javascript">
										Calendar.setup(
											{
											inputField : "fecha",
											ifFormat   : "%d/%m/%Y",
											button     : "Image1"
											}
										);
									</script></td>
								<td>&nbsp;</td>
								
							</tr>
							<tr>
								<td width="12%">Nombre</td>
								<td >
									<input onKeyUp="getNomCli(event);" class="cajaMediana" tabindex="3" name="nombre" type="text" id="nombre" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								</td>
								<td width="2%">&nbsp;</td>
								<td width="9%">&nbsp;</td>
							  <td width="24%">&nbsp;</td>
							  <td width="2%">&nbsp;</td>
							  <td width="5%">&nbsp;</td>
							  <td width="3%">&nbsp;</td>
							  <td width="13%">&nbsp;</td>
							  <td width="1%">&nbsp;</td>
							</tr>
						</table>						
						<input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="accion" name="accion" value="alta" type="hidden">
					</form>
				</div>
				
				<div id="frmbusvtas" class="aspectomarco" > 
					<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">				
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="12%">Codigo  de Barras </td>
								<td>
									<input onKeyUp="getCodBarras(event);" class="cajaMediana" name="codbarras" tabindex="4" type="text" id="codbarras" size="15" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar articulo" onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor">
								</td>
								<td width="2%">&nbsp;</td>
								<td width="9%">Cantidad</td>
								<td width="7%">
									<input onKeyUp="getcantidad(event);" name="cantidad" tabindex="5" type="text" id="cantidad" size="5" maxlength="5" value="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />
								</td>
								<td>&nbsp;</td>
								<td width="6%">Precio </td>
								<td width="3%" align="right"><? echo $simbolomoneda ?></td>
								<td width="10%"><input onKeyUp="actualizar_importe(event,2)" name="precio" type="text" id="precio" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> ></td>
								<td width="8%">&nbsp;</td>
                                <td width="6%">Factura</td>
                                <td width="4%">
									<input type="checkbox" name="confactura" id="confactura" onChange="sifactura()" >
								</td>
							</tr>
							<tr>
								<td>Descripcion</td>
								<td width="29%">
									<input NAME="descripcion" class="cajaMediana" type="text" id="descripcion" size="40" maxlength="40" readonly>
								</td>
								<td>&nbsp;</td>
								<td>Descuento %</td>
								<td><input name="descuento" onKeyUp="actualizar_importe(event,3)" type="text" size="5" maxlength="2" id="descuento" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="0" <?php if($editdescuento == "NO") echo "readonly"; ?>></td>
								<td width="4%">&nbsp;</td>
								<td width="6%">Importe</td>
								<td align="right"><? echo $simbolomoneda ?></td>
								<td width="10%"><input name="importe" type="text" id="importe" size="10" maxlength="10" value="0" readonly>                                
								<td width="8%">&nbsp;</td>
							    <td width="6%">&nbsp;</td>
						      <td width="4%">&nbsp;</td>
							</tr>
						</table>
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="producton" name="producton" value="nuevo" type="hidden">
						<input id="numitems" name="numitems" type="hidden">
					</form>		
				</div>
 
				<div id="frmResultadoVTASM">
					<table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=0 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="3%">ITEM</td>
							<td width="11%">CODIGO</td>
							<td width="18%">DESCRIPCION</td>
							<td width="16%">FAMILIA</td>
							<td width="4%">CANT</td>
							<td width="9%">PRECIO</td>
							<td width="5%">DCTO %</td>
							<td width="7%">IMPORTE</td>
							<td width="9%">TOTAL</td>							
							<td width="3%">&nbsp;</td>
						</tr>
					</table>
				</div>
				
				<div id="lineaResultado"  class="aspectomarco" >
					<iframe id="frame_lineas" name="frame_lineas" width="100%" height="367" frameborder="0">
						<ilayer width="100%" height="250" id="frame_lineas" name="frame_lineas"></ilayer>
					</iframe><br>
					
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>
				
				<div id="botonBusqueda">					
					<div align="center">
						<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar_cabecera();" border="1" onMouseOver="style.cursor=cursor">
						<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					</div>
				</div>

			</div>
		</div>
	</body>
</html>