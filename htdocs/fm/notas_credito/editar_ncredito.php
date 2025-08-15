<?php 
	include ("../conectar.php"); 
	include ("../funciones/fechas.php"); 
	
	$llamada=$_GET["llamada"];
	$cadena_busqueda=$_GET["cadena_busqueda"];	
	$desdedevolucion=$_GET["desdedevolucion"];
	
	$iva=$ivaimp;	
	$fechahoy=date("Y-m-d");
	
	if ($llamada=="nuevafactura") {	
		$sel_fact="INSERT INTO nc_facturastmp (codfactura, fecha) VALUE ('','$fechahoy')";
		$rs_fact=mysql_query($sel_fact);
		$codfacturatmp=mysql_insert_id();
		$accion="nuevafactura";
		$observacion="Observacion ...";
	}
	
	if ($llamada=="modificafactura" or $llamada=="vernota") {	

		$estado=$_GET["estado"];	
		$accion="modificafactura";
		// Si la factura esta anulada se recupera
		// ===============================================
		if ($estado==3) { $accion="recuperafactura"; }
		$codfactura=$_GET["codfactura"];

		$sel_alb="SELECT * FROM nc_facturas WHERE codfactura='$codfactura'";
		$rs_alb=mysql_query($sel_alb);

		$filasfp=mysql_num_rows($rs_alb);
		if ( $filasfp > 0 ) {		
		
			$codcliente=mysql_result($rs_alb,0,"codcliente");
			$coddireccion=mysql_result($rs_alb,0,"coddir");
			$codvendedor=mysql_result($rs_alb,0,"codvendedor");
			$transportec=mysql_result($rs_alb,0,"codtransportef");
			$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
			$descuentototal=mysql_result($rs_alb,0,"descuentototal");
			$tiponc=mysql_result($rs_alb,0,"tiponc");
			$observacion=mysql_result($rs_alb,0,"observacion");
			$fecha=mysql_result($rs_alb,0,"fecha");
			
			$sel_cliente="SELECT nombre, nif FROM clientes WHERE codcliente='$codcliente'";
			$rs_cliente=mysql_query($sel_cliente);
			$nombre=mysql_result($rs_cliente,0,"nombre");
			$arut=mysql_result($rs_cliente,0,"nif");

			$sel_albaran="INSERT INTO nc_facturastmp (codfactura, fecha, observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codfacturatmp=mysql_insert_id();

			$sel_lineas="SELECT * FROM nc_factulinea WHERE codfactura='$codfactura' ORDER BY numlinea ASC";
			$rs_lineas=mysql_query($sel_lineas);
			$contador=0;
			while ($contador < mysql_num_rows($rs_lineas)) {
				$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
				$codigo=mysql_result($rs_lineas,$contador,"codigo");
				$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
				$precio=mysql_result($rs_lineas,$contador,"precio");
				$importe=mysql_result($rs_lineas,$contador,"importe");
				$baseimponible=$baseimponible+$importe;
				$dcto=mysql_result($rs_lineas,$contador,"dcto");
				$estadoproducto=mysql_result($rs_lineas,$contador,"estadoproducto");			
				$ffactura=mysql_result($rs_lineas,$contador,"fechaitem");	
				$factura=mysql_result($rs_lineas,$contador,"factura");
				
				$sel_tmp="INSERT INTO nc_factulineatmp (fechaitem,estadoproducto,factura,codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ('$ffactura','$estadoproducto','$factura','$codfacturatmp','','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
				$rs_tmp=mysql_query($sel_tmp);
				$contador++;
			}
		} else {
			if ($desdedevolucion=="SI") {
				?><script>
					alert ("No existe la Nota de Credito indicada ...");
					location.href="../devoluciones/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?	
			} else {	
				?><script>
					alert ("No existe la Nota de Credito indicada ...");
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?	
			}	
		}			
	}
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosnotac.css" type="text/css" rel="stylesheet">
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
			function buscaclientes(){
				miPopup = window.open("ver_clientes.php","miwin","location=1,status=1,scrollbars=1,width=850,height=500");
				miPopup.focus();
			}
			
			function ventanafacturas(){
				var cliente=document.getElementById("arut").value;			
				miPopup = window.open("ver_facturas.php?cliente="+cliente,"miwin","width=740,height=520,scrollbars=yes");
				miPopup.focus();
			}
			
			function getfactura(e,llamada){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("ffactura").value="";
					document.getElementById("precio").value="";
					document.getElementById("importe").value="";
					document.getElementById("nfactura").value="";
					document.getElementById("cantidad").value="";
					document.getElementById("descuento").value="";
					document.getElementById("cboitem").length=0;	
					document.getElementById("cboitem").options[0]=new Option("Seleccione un Item");
					document.getElementById("cboitem").options.length=1;					
					document.getElementById("nfactura").focus();
				}
				else {
					codigo=document.getElementById("nfactura").value;
					if (codigo.length>=13 || letra==13 ) {	
						if (codigo.length==0 ) {
							if (confirm(" Desea guardar la Nota de Credito ? ")) {						
								validar_cabecera(llamada);
							}	
						} else {	
							buscarfactura();
						}	
					}
					if (letra==113) {
						ventanafacturas();
					}					
				}	
			}
			
			function buscarfactura(){
				var nfactura=document.getElementById("nfactura").value;
				var arut=document.getElementById("arut").value;
				miPopup = window.open("buscaritems.php?nfactura="+nfactura+"&arut="+arut,"frame_datos","width=700,height=80,scrollbars=yes");
			}
			
			function datositem(){
				var ncoditem=document.getElementById("cboitem").value;
				var nfactura=document.getElementById("nfactura").value;
				if (ncoditem>0) {	
					miPopup = window.open("buscadatositem.php?nfactura="+nfactura+"&ncoditem="+ncoditem,"frame_datos","width=700,height=80,scrollbars=yes");
				}
			}	
			
			function cancelar(desdedevolucion) {
				if (desdedevolucion=="SI") {
					location.href="../devoluciones/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				} else {	
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				}
			}
			
			function validar_cabecera(llamada)	{
				var mensaje="";
				if (document.getElementById("cboDireccion").value==0) mensaje+="  - Direccion\n";
				if (document.getElementById("arut").value=="") mensaje+="  - RUT\n";
				if (document.getElementById("nombre").value=="") mensaje+="  - Nombre del Cliente\n";
				
				if (mensaje!="") {
					alert("Atencion, ingrese la siguiente información:\n\n"+mensaje);
				} else {
					document.getElementById("formulario").submit();
				}
			}	
			
			function validar(envio) 
			{
				var mensaje="";
				var entero=0;
				var enteroo=0;
			
				if (document.getElementById("nfactura").value=="") mensaje="  - Codigo de barras\n";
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
						document.getElementById("nfactura").value="";
						document.getElementById("precio").value="";
						document.getElementById("cantidad").value=1;
						document.getElementById("importe").value="";
						document.getElementById("descuento").value=0;
					}
					return true;
				}
			}
			
			function inicio(llamada) {
				if (llamada=="nuevafactura") {	
					document.getElementById("producton").value="nuevanota";					
					document.getElementById("nombre").value="Seleccione el cliente";
					document.getElementById("cboDireccion").length=0;
					document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
					document.getElementById("cboDireccion").options.length=1;	
					document.getElementById("arut").focus();
					tiponotacredito();
				}
				if (llamada=="modificafactura") {	
					document.getElementById("producton").value="modificacion";
					document.getElementById("cbotiponc").disabled=true;
					tiponotacredito();
				}
				if (llamada=="vernota") {	
					document.getElementById("cboestadop").options[0].selected = true;
					document.getElementById("cboestadop").disabled=true;
					document.getElementById("cbotiponc").disabled=true;
					document.getElementById("cantidad").readOnly=true;
					document.getElementById("descuento").readOnly=true;
					document.getElementById("precio").readOnly=true;					
					document.getElementById("cboitem").disabled=true;						
					document.getElementById("arut").readOnly=true;
					document.getElementById("nombre").readOnly=true;
					document.getElementById("nfactura").readOnly=true;
					document.getElementById("cboDireccion").disabled = true;					
				}	
				document.formulario_lineas.submit();
			}
			
			function limpiaheader(){
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";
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
						validarcliente2(2);
					}
				}	
			}
			
			function validarcliente2(origen){
				var nombrecli=document.getElementById("nombre").value;
				var rut=document.getElementById("arut").value;
				miPopup = window.open("comprobarcliente2.php?nombrecli="+nombrecli+"&origen="+origen+"&rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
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
					if (letra==113) {
						buscaclientes();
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
					
						document.getElementById("descuento").select();
						document.getElementById("descuento").focus();
						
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
				var precioitem=document.getElementById("precioitem").value;
				var descuento=document.getElementById("descuento").value;
				var descuentoitem=document.getElementById("descuentoitem").value;
				
				precio=precio*1;
				precioitem=precioitem*1;
				descuento=descuento*1;
				descuentoitem=descuentoitem*1;
			
				if ( precio<=precioitem && descuento>=descuentoitem ) {
				
					var cantidad=document.getElementById("cantidad").value;
					descuento=descuento/100;
					var total=precio*cantidad;
					var valordescuento=total*descuento;
					total=total-valordescuento;
					var original=parseFloat(total);
					var result=Math.round(original*100)/100;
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
							case 3: document.getElementById("producton").value="nuevoitem";	
									document.getElementById("cboestadop").disabled=false;
									document.getElementById("cantidad").readOnly=false;
									document.getElementById("descuento").readOnly=false;
									document.getElementById("precio").readOnly=false;		

									if (document.getElementById("numeroitems").value<10) {
										document.formulario_lineas.submit();							
									} else {
										alert(" Solo puede ingresar 10 items por nota de credito ...");
									}
					
									break;
							}	
						}	
					}
				} 
				else {
					if (precio>precioitem) {
						alert("El precio debe ser menor que el de la factura ...");
						document.getElementById("precio").value=document.getElementById("precioitem").value;
						document.getElementById("precio").select();
						document.getElementById("precio").focus();
					}	
					if (descuento<descuentoitem) {
						alert("El descuento debe ser mayor que el de la factura ...");
						document.getElementById("descuento").value=document.getElementById("descuentoitem").value;
						document.getElementById("descuento").select();
						document.getElementById("descuento").focus();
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
			
			function tiponotacredito() {
				document.getElementById("tiponcred").value=document.getElementById("cbotiponc").value;

				document.getElementById("cboestadop").options[0].selected = true;
				document.getElementById("cboestadop").disabled=false;
				document.getElementById("cantidad").readOnly=false;
				document.getElementById("descuento").readOnly=false;
				document.getElementById("precio").readOnly=false;					
				document.getElementById("cboitem").disabled=false;				

				if (document.getElementById("tiponcred").value==2) { 
					// DIFERENCIA DE PRECIO
					document.getElementById("cboestadop").options[1].selected = true;
					document.getElementById("cboestadop").disabled=true;
					document.getElementById("cantidad").readOnly=true;
				}
				if (document.getElementById("tiponcred").value==1) { 
					// DEVOLUCION
					document.getElementById("descuento").readOnly=true;
					document.getElementById("precio").readOnly=true;
				}
				if (document.getElementById("tiponcred").value==4) { 
					// ERROR EN GLOSA
					document.getElementById("cboestadop").options[1].selected = true;
					document.getElementById("cboestadop").disabled=true;
					document.getElementById("cantidad").readOnly=true;
					document.getElementById("descuento").readOnly=true;
					document.getElementById("precio").readOnly=true;
					document.getElementById("cboitem").disabled=true;
				}				
				if (document.getElementById("tiponcred").value==3) { 
					// ERROR EN DESPACHO
					document.getElementById("cboestadop").options[1].selected = true;
					document.getElementById("cboestadop").disabled=true;
					document.getElementById("descuento").readOnly=true;
					document.getElementById("precio").readOnly=true;
				}
				if (document.getElementById("tiponcred").value==5) { 
					// STOCK AGOTADO
					document.getElementById("cboestadop").options[1].selected = true;
					document.getElementById("cboestadop").disabled=true;
					document.getElementById("descuento").readOnly=true;
					document.getElementById("precio").readOnly=true;
				}				
				document.getElementById("nfactura").focus();
			}
			
			function buscavendedor(){
				// Se redirecciona a frame_datos para que no aparezca la ventana
				var coddireccion=document.getElementById("cboDireccion").value;
				miPopup = window.open("direccionvendedor.php?coddireccion="+coddireccion,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function acantidad() {
				document.getElementById("cantidad").select();			
				document.getElementById("cantidad").focus();
			}
			
			function imprimir(codfactura, layout) {
				nombreprograma="../fpdf/"+layout+".php?codfactura=";
				window.open(nombreprograma+codfactura);
			}
			
		</script>
	</head>
	<body style="font-size:1.5em" onload=inicio('<? echo $llamada?>')>
		<div id="wrapper">
			<div align="center">
				<div id="tituloForm" class="headermostrador">
					<?php if ($llamada=="nuevafactura") { echo "INGRESO NOTA DE CREDITO"; } 
						  if ($llamada=="modificafactura" && $estado<>3 ) { echo "MODIFICAR NOTA DE CREDITO"; } 
						  if ($llamada=="vernota" ) { echo "VER NOTA DE CREDITO"; } 
						  if ($llamada=="modificafactura" && $estado==3 ) { echo "RECUPERAR NOTA DE CREDITO"; } ?></div>
				<div id="frmbusquedavnta" class="aspectomarco" >
					<form id="formulario" name="formulario" method="post" action="guardar_ncredito.php">
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="1%">&nbsp;</td>
								<td width="9%"><?php echo $nombrerut; ?></td>
								<td>
									<input value="<? echo $arut?>" class="cajaMediana" onKeyUp="getRut(event);" tabindex="2" onChange="val_rut('<?php echo $valrut; ?>')" name="arut" type="text" id="arut" size="40" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<?php if ($llamada<>"vernota" ) { ?>
										<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar cliente" onClick="buscaclientes()" onMouseOver="style.cursor=cursor">
									<?php } ?>
								</td>
								<td width="1%">&nbsp;</td>
								<td width="10%">Direccion</td>
								
								<td width="26%"><select onChange="buscavendedor();" class="cajaMediana" id="cboDireccion" name="cboDireccion" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
									<?php if ($llamada=="modificafactura" or $llamada=="vernota") {	
											$query_pais="SELECT * FROM direcciones WHERE borrado=0 AND codcliente='".$codcliente."' ORDER BY direccion ASC";
											$res_pais=mysql_query($query_pais);
											$contador=0;								
											while ($contador < mysql_num_rows($res_pais)) { ?>
												<option value="<?php echo mysql_result($res_pais,$contador,"coddireccion")?>"  <?php if(mysql_result($res_pais,$contador,"coddireccion") == $coddireccion) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"direccion"))?></option>
												<? $contador++;
											}
									} else { ?>
												<option value="0">Seleccione una Direccion</option>
								  <?php } ?>
									</select></td>
								
								<td width="2%">&nbsp;</td>
								<td width="6%">IVA</td>
								<td width="3%" align="right">%</td>
								<td width="12%">
									<input name="iva" type="text" id="iva" size="10" maxlength="5" value="<? echo $iva?>" readonly > 
								</td>
								<td width="1%">&nbsp;</td>
							</tr>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%">Nombre</td>
								<td width="29%">
									<input value="<? echo $nombre?>" class="cajaMediana" onKeyUp="getNomCli(event);" tabindex="3" name="nombre" type="text" id="nombre" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								</td>
								<td width="1%"></td>
								<td width="10%">Tipo Nota C.</td>
								<td>
									<select onChange="tiponotacredito()" class="cajaMediana" id="cbotiponc" name="cbotiponc" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<option value="0">Seleccione Tipo NC</option>
										<?php if ($llamada!="nuevafactura") { ?> 
											<option value="1" <?php if($tiponc == 1) echo "selected"; ?> >Devolucion</option>
										<?php } ?> 
										<option value="2" <?php if($tiponc == 2) echo "selected"; ?> >Diferencia de Precio</option>
										<option value="3" <?php if($tiponc == 3) echo "selected"; ?> >Error en Despacho</option>
										<option value="4" <?php if($tiponc == 4) echo "selected"; ?> >Error en Glosa</option>
										<option value="5" <?php if($tiponc == 5) echo "selected"; ?> >Stock Agotado</option>
									</select>
								</td>
								<td>&nbsp;</td>
								<td>Fecha</td>
								<td align="right" valign="middle"><img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'"></td>
								<? if ($llamada<>"vernota") { $fecha=date("d/m/Y"); } else { $fecha=implota($fecha); }?>
								<td>
									<input value="<? echo $fecha?>" name="fecha" type="text" id="fecha" size="10" maxlength="10" readonly>
									<?php if ($llamada<>"vernota" ) { ?>
										<script type="text/javascript">
											Calendar.setup(
												{
												inputField : "fecha",
												ifFormat   : "%d/%m/%Y",
												button     : "Image1"
												}
											);
										</script>
									<?php } ?>
								</td>
								<td>&nbsp;</td>
							</tr>
						</table>				
						<input id="observacion" name="observacion" value="<? echo $observacion?>" type="hidden">
						<input id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>" type="hidden">						
						<input id="codfactura" name="codfactura" value="<? echo $codfactura?>" type="hidden">
						<input id="codvendedor" name="codvendedor" value="<? echo $codvendedor?>" type="hidden">
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">						
						<input id="descuentototal" name="descuentototal" value="<? echo $descuentototal?>" type="hidden">	
						<input id="accion" name="accion" value="<? echo $accion?>" type="hidden">
					</form>
				</div>
				
				<div id="frmbusvtas" class="aspectomarco" > 
					<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">				
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td>&nbsp;</td>
								<td>Factura</td>
								<td width="29%"><input class="cajaMediana" onKeyUp="getfactura(event,'<? echo $llamada?>');" name="nfactura" tabindex="4" type="text" id="nfactura" size="12" maxlength="12" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  /> 
								<?php if ($llamada<>"vernota" ) { ?>
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar articulo" onClick="ventanafacturas()" onMouseOver="style.cursor=cursor"> </td>
								<?php } ?>
								<td>&nbsp;</td>
								<td>Fecha Factura</td>								
								<td>
									<input readonly name="ffactura" tabindex="4" type="text" id="ffactura" size="10" maxlength="10" />
									&nbsp;hace&nbsp;
									<input readonly name="diasfactura" tabindex="6" type="text" id="diasfactura" size="4" maxlength="4" />
									dias
								</td>								
								<td width="2%">&nbsp;</td>
								<td width="6%">Descuento</td>
								<td width="3%" align="right">%</td>								
								<td width="12%">
									<input name="descuento" onkeyup="actualizar_importe(event,1)" type="text" id="descuento" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="0" size="10" maxlength="3" <?php if($editdescuento == "NO") echo "readonly"; ?>>
								</td>
								<td width="1%">&nbsp;</td>								
							</tr>						
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%">Item</td>
								<td><select onchange="datositem()" class="cajaMediana" id="cboitem" name="cboitem" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
								  <option value="0">Seleccione un Item</option>
								  </select>
								</td>
								<td width="1%">&nbsp;</td>
								<td width="10%">Cantidad</td>
								<td width="26%"><input onKeyUp="getcantidad(event);" name="cantidad" tabindex="5" type="text" id="cantidad" size="10" maxlength="5" value="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" /></td>
								<td>&nbsp;</td>
								<td width="6%">Precio </td>
								<td width="3%" align="right"><? echo $simbolomoneda ?></td>
								<td width="12%">
									<input onkeyup="actualizar_importe(event,3)" name="precio" type="text" id="precio" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> >
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Estado Item</td>
								<td width="29%">
									<select onChange="acantidad();" class="cajaMediana" id="cboestadop" name="cboestadop" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<option value=0 >Seleccione Estado del Item</option>
										<option value=1 >Bueno</option>
										<option value=2 >Malo</option>
									</select>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td width="2%">&nbsp;</td>
								<td width="6%">Importe</td>
								<td align="right"><? echo $simbolomoneda ?></td>
								<td width="12%">
									<input name="importe" type="text" id="importe" size="10" maxlength="10" value="0" readonly>
								<td width="1%">&nbsp;</td>
							</tr>
						</table>
						<input id="numeroitems" name="numeroitems" type="hidden">							
						<input id="precioitem" name="precioitem" type="hidden">						
						<input id="descuentoitem" name="descuentoitem" type="hidden">						
						<input id="observacion" name="observacion" value="<? echo $observacion?>" type="hidden">
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="descuentototal" name="descuentototal" value="<? echo $descuentototal?>" type="hidden">	
						<input id="llamada" name="llamada" value="<? echo $llamada?>" type="hidden">
						<input id="producton" name="producton" value="nuevoitem" type="hidden">
						<input id="tiponcred" name="tiponcred" type="hidden">
					</form>		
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
						<?php if ($llamada<>"vernota" ) { ?>
							<img src="../img/guardarfactura.jpg" width="85" height="22" onClick="validar_cabecera('<? echo $llamada?>');" border="1" onMouseOver="style.cursor=cursor">
						<?php } else { ?>
							<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir(<? echo $codfactura?>, '<? echo $layoutnotac?>')" onMouseOver="style.cursor=cursor">
						<?php } ?>
						<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar('<? echo $desdedevolucion?>')" border="1" onMouseOver="style.cursor=cursor">
				  </div>
			  </div>
			</div>
		</div>
	</body>
</html>
