<?php 
	include ("../conectar.php");
	include ("../funciones/fechas.php"); 	

	$llamada=$_GET["llamada"];
	$cadena_busqueda=$_GET["cadena_busqueda"];	
	$desdeafuera=$_GET["desdeafuera"];	
	
	$iva=0;	
	$fecha=date("Y-m-d");
	
	if ($llamada=="nuevafactura" ) {	
		$sel_fact="INSERT INTO facturasptmp (codfactura, fecha) VALUE ('','$fecha')";
		$rs_fact=mysql_query($sel_fact);
		$codfacturatmp=mysql_insert_id();
		$accion="nuevafactura";
		$observacion="Observacion ...";		
		$descuentototal=0;
		$ajuste=0;
		$numerofactura="";		
	}
	
	if ($llamada=="modificafactura" or $llamada=="verfactura") {	

		$estado=$_GET["estado"];	
		$accion="modificafactura";
		
		// Si la factura esta anulada se recupera
		// ===============================================
		if ($estado==3) { $accion="recuperafactura"; }
		$codfactura=$_GET["codfactura"];
		$codproveedor=$_GET["codproveedor"];		
		
		$sel_alb =" SELECT ajuste, descuentototal, iva, fecha, facturasp.codmoneda, codproveedor, observacion, codfactura, nombremoneda, simbolo ";       
		$sel_alb.=" FROM facturasp";
		$sel_alb.=" LEFT JOIN monedas ON facturasp.codmoneda=monedas.codmoneda";
		$sel_alb.=" WHERE codfactura='$codfactura' AND codproveedor='$codproveedor' AND facturasp.borrado=0";		
		
		$rs_alb=mysql_query($sel_alb);
		
		$filasfp=mysql_num_rows($rs_alb);
		if ( $filasfp > 0 ) {		
		
			$codmoneda=mysql_result($rs_alb,0,"codmoneda");
			$descuentototal=mysql_result($rs_alb,0,"descuentototal");
			$ajuste=mysql_result($rs_alb,0,"ajuste");
			$observacion=mysql_result($rs_alb,0,"observacion");		
			$fecha=mysql_result($rs_alb,0,"fecha");		
			$numerofactura=mysql_result($rs_alb,0,"codfactura");
			$simbolo=mysql_result($rs_alb,0,"simbolo");
			$iva=mysql_result($rs_alb,0,"iva");
			
			$sel_cliente="SELECT nombre, nif FROM proveedores WHERE codproveedor='$codproveedor'";
			$rs_cliente=mysql_query($sel_cliente);
			$nombre=mysql_result($rs_cliente,0,"nombre");
			$arut=mysql_result($rs_cliente,0,"nif");

			$sel_albaran="INSERT INTO facturasptmp (codfactura,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codfacturatmp=mysql_insert_id();

			$sel_lineas="SELECT * FROM factulineap WHERE codfactura='$codfactura' AND codproveedor='$codproveedor' ORDER BY numlinea ASC";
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
				$sel_tmp="INSERT INTO factulineaptmp (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ('$codfacturatmp','','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
				$rs_tmp=mysql_query($sel_tmp);
				$contador++;
			}
		} else {
			if ($desdeafuera=="SI") {
				?><script>
					alert ("No existe la factura indicada ...");
					location.href="../albaranes_proveedores/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?	
			} else {	
				?><script>
					alert ("No existe la factura indicada ...");
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				</script><?	
			}	
		}	
	}
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilosfacturasproveedores.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>
		<script language="javascript">

			var cursor;
			if (document.all) {
				// Esta utilizando EXPLORER
				cursor='hand';
			} else {
				// Esta utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			var miPopup;
			function buscarproveedores(){
				miPopup = window.open("ver_proveedores.php","miwin","location=1,status=1,scrollbars=1,width=950,height=500");
				miPopup.focus();
			}
			
			function ventanaArticulos____(){
				var arut=document.getElementById("arut").value;			
				miPopup = window.open("ver_articulos.php?arut="+arut,"miwin","width=950,height=550,scrollbars=yes");
				miPopup.focus();
			}
			
			function ventanaArticulos(){
				var codproveedor=document.getElementById("codproveedor").value;			
				miPopup = window.open("../mantenedor/index.php?id_tabla=21&puntero_entrada="+codproveedor,"miwin","width=950,height=550,scrollbars=yes");
				miPopup.focus();
			}				
			
			function getReferencia(e,llamada){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("descripcion").value="";
					document.getElementById("precio").value="";
					document.getElementById("importe").value="";
					document.getElementById("referencia").value="";
					document.getElementById("cantidad").value=1;
					document.getElementById("descuento").value="";
					document.getElementById("referencia").focus();
				}
				else {
					codigo=document.getElementById("referencia").value;
					if (codigo.length>=20 || letra==13 ) {	
						if (codigo.length==0 ) {
							if (confirm(" Desea guardar la factura ? ")) {						
								validar_cabecera(llamada);
							}	
						} else {	
							validarArticulo();
						}	
					}
					if (letra==113) {
						ventanaArticulos();
					}					
				}	
			}
		
			function validarArticulo(){
				var referencia=document.getElementById("referencia").value;
				var arut=document.getElementById("arut").value;				
				miPopup = window.open("comprobararticulo2.php?referencia="+referencia+"&arut="+arut,"frame_datos","width=700,height=80,scrollbars=yes");
			}		
			
			function cancelar(desdeafuera) {
				if (desdeafuera=="SI") {
					location.href="../albaranes_proveedores/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				} else {	
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				}				
			}
			
			function validar_cabecera(llamada)	{
				var mensaje="";
				if (document.getElementById("arut").value=="") mensaje+="  - RUT\n";
				if (document.getElementById("nombre").value=="Seleccione el cliente") mensaje+="  - Nombre del Cliente\n";
				if (document.getElementById("codmoneda").value==0) mensaje+="  - Moneda\n";
				if (document.getElementById("numerofactura").value=="") mensaje+="  - Factura\n";
				
				if (mensaje!="") {
					alert("Atencion, ingrese la siguiente información:\n\n"+mensaje+"\nIngrese Rut sin DV y luego presione Enter ...\n\n");
					document.getElementById("arut").focus();
				} else {
					if (document.getElementById("numeroitems").value>0) {
						// SE activa el codigo de moneda para grabar
						document.getElementById("codmoneda").disabled = false;	
						document.getElementById("formulario").submit();
					} else {
						alert("Ingrese items para la factura ...");
					}
				}
			}	
			
			function validar(envio) 
			{
				var mensaje="";
				var entero=0;
				var enteroo=0;
			
				if (document.getElementById("referencia").value=="") mensaje="  - Codigo de barras\n";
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
						document.getElementById("referencia").value="";
						document.getElementById("descripcion").value="";
						document.getElementById("precio").value="";
						document.getElementById("cantidad").value=1;
						document.getElementById("importe").value="";
						document.getElementById("descuento").value=0;
					}
					return true;
				}
			}
			
			function inicio(llamada, iva) {
				if (llamada=="nuevafactura") {	
					document.getElementById("producton").value="nuevafactura";				
					document.getElementById("nombre").value="Seleccione el cliente";
					document.getElementById("codmoneda").disabled = true;					
					document.getElementById("arut").focus();
				}
				if (llamada=="modificafactura") {	
					document.getElementById("producton").value="modificacion";
					document.getElementById("codmoneda").disabled = true;	
					document.getElementById("numerofactura").readOnly=true;					
					validarcliente2(3);		
				}
				if (llamada=="verfactura") {	
					document.getElementById("descuento").readOnly=true;
					document.getElementById("descripcion").readOnly=true;
					document.getElementById("cantidad").readOnly=true;
					document.getElementById("precio").readOnly=true;
					document.getElementById("arut").readOnly=true;
					document.getElementById("nombre").readOnly=true;
					document.getElementById("referencia").readOnly=true;
					document.getElementById("codmoneda").disabled = true;
					document.getElementById("numerofactura").readOnly=true;
					validarcliente2(3);
				}				
				if ( iva>0 ) {
					document.getElementById("coniva").checked=true;
					document.getElementById("facturaconiva").value=1;
				}
				document.formulario_lineas.submit();
			}
			
			function limpiaheader(){
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";
				document.formulario.codproveedor.value="";				
				document.getElementById("codmoneda").length=0;
				document.getElementById("codmoneda").options[0]=new Option("Seleccione la Moneda");
				document.getElementById("codmoneda").options.length=1;
				document.formulario.numerofactura.value="";			
				document.formulario.simbolomo.value="";
				document.formulario_lineas.simbolomo2.value="";
				document.formulario_lineas.simbolomo3.value="";				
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
				var ivafinal=document.getElementById("ivafinal").value;
				var llamada=document.getElementById("llamada").value;					
				miPopup = window.open("comprobarcliente2.php?nombrecli="+nombrecli+"&llamada="+llamada+"&origen="+origen+"&rut="+rut+"&ivafinal="+ivafinal,"frame_datos","width=700,height=80,scrollbars=yes");
			}	
			
			function cambiamoneda(){
				var codmoneda=document.getElementById("codmoneda").value;
				miPopup = window.open("cambiamoneda.php?codmoneda="+codmoneda,"frame_datos","width=700,height=80,scrollbars=yes");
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
						buscarproveedores();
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
						if ( codigo>0 ) {
							var precio=document.getElementById("precio").value;
							var cantidad=document.getElementById("cantidad").value;
							var descuento=document.getElementById("descuento").value;							
							descuento=descuento/100;
							var total=precio*cantidad;
							descuento=total*descuento;
							total=total-descuento;
							var original=parseFloat(total);
							var result=((original*100)/100).toFixed( 2 ) ;	
							document.getElementById("importe").value=result;	
							document.getElementById("precio").focus();							
						} else {
							alert("Debe ingresar una cantidad mayor que cero ...");	
						}		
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

				if ( precio>0 && descuento>=0 ) { 
					descuento=descuento/100;
					var total=precio*cantidad;
					descuento=total*descuento;
					total=total-descuento;
					var original=parseFloat(total);
					var result=((original*100)/100).toFixed( 2 ) ;	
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
							case 3:	document.getElementById("producton").value="nuevoitem";

									document.getElementById("cantidad").readOnly=false;
									document.getElementById("descuento").readOnly=false;
									document.getElementById("precio").readOnly=false;	
									
									document.formulario_lineas.submit();							
									break;
							}	
						}	
					}
				} else {
					alert("Debe ingresar un precio mayor que cero y descuento positivo ...");
					document.getElementById("precio").value=1;	
					document.getElementById("descuento").value=0;					
				}
			}
			
			// Formatea el RUT 
			function val_rut(valrut) {
				if (valrut=="SI") { 
					rr=document.getElementById("arut").value;			
					var resultado=Rutdv(rr);
				}
			}
			
			function imprimir(codfactura, codproveedor,layout) {
				nombreprograma="../fpdf/default_factura_venta_proveedor.php?codfactura=";
				window.open(nombreprograma+codfactura+"&codproveedor="+codproveedor);
			}			
			
			function comprueba_factura(){
				var numerofactura=document.getElementById("numerofactura").value;
				var codproveedor=document.getElementById("codproveedor").value;
				miPopup = window.open("comprobar_factura.php?numerofactura="+numerofactura+"&codproveedor="+codproveedor,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function sinconiva(iva) {
				if (document.getElementById("coniva").checked==true) {
					document.getElementById("facturaconiva").value=1;
					document.getElementById("iva").value=iva;
					document.getElementById("ivafinal").value=iva;
				} else {
					document.getElementById("facturaconiva").value=0;
					document.getElementById("iva").value=0;					
					document.getElementById("ivafinal").value=0;					
				}	
				document.getElementById("producton").value="refresca";
				document.formulario_lineas.submit();
			}

		</script>
	</head>
	<body style="font-size:1.5em" onload=inicio('<? echo $llamada?>','<? echo $iva ?>')>
		<div id="wrapper">
			<div align="center">
				<div id="tituloForm" class="headermostrador">
					<?php if ($llamada=="nuevafactura") { echo "INGRESO FACTURA PROVEEDOR"; } 
						  if ($llamada=="modificafactura" && $estado<>3 ) { echo "MODIFICAR FACTURA PROVEEDOR"; } 
						  if ($llamada=="verfactura" ) { echo "VER FACTURA PROVEEDOR"; } 						  
						  if ($llamada=="modificafactura" && $estado==3 ) { echo "RECUPERAR FACTURA PROVEEDOR"; } ?></div>
				<div id="frmbusquedavnta" class="aspectomarco" >
					<form id="formulario" name="formulario" method="post" action="guardar_factura.php">
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%"><?php echo $nombrerut; ?></td>
								<td>
									<input value="<? echo $arut?>" onKeyUp="getRut(event);" tabindex="2" onChange="val_rut('<?php echo $valrut; ?>')" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<?php if ($llamada<>"verfactura" ) { ?>
										<img src="../img/ver.png" width="16" height="16" onClick="buscarproveedores()" title="Buscar Proveedores" onMouseOver="style.cursor=cursor">
									<?php } ?>
								</td>
								<td width="1%">&nbsp;</td>
								<td width="10%">Moneda</td>
								<td width="25%">
									<select readonly onChange="cambiamoneda();" class="cajaMediana" id="codmoneda" name="codmoneda" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<?php if ($llamada=="modificafactura" or $llamada=="verfactura") {	
											$query_pais="SELECT * FROM monedas WHERE borrado=0 ORDER BY nombremoneda ASC";
											$res_pais=mysql_query($query_pais);
											$contador=0;								
											while ($contador < mysql_num_rows($res_pais)) { ?>
												<option value="<?php echo mysql_result($res_pais,$contador,"codmoneda")?>"  <?php if(mysql_result($res_pais,$contador,"codmoneda") == $codmoneda) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombremoneda"))?></option>
												<? $contador++;
											}
										} else { ?>
											<option value="0">Seleccione la Moneda</option>
										<?php } ?>				
									</select>
								</td>
								
								<td width="1%">&nbsp;</td>
								<td width="10%">% IVA Compra</td>
								<td width="4%" align="right">
									<input <?php if ($llamada=="verfactura" ) { echo "disabled='disabled'"; } ?> onChange="sinconiva('<? echo $ivacompra ?>')" type="checkbox" name="coniva" id="coniva" >
                                </td>
							    <td width="12%"><input value="<? echo $iva?>" name="iva" type="text" id="iva" size="10" maxlength="10" readonly ></td>
								<td width="1%">&nbsp;</td>
							</tr>
							<tr>
							  <td>&nbsp;</td>
							  <td>Nombre</td>
							  <td><input value="<? echo $nombre?>" class="cajaMediana" onKeyUp="getNomCli(event);" tabindex="3" name="nombre" type="text" id="nombre" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							  <td></td>
							  <td>Simbolo hola</td>
							  <td><input name="simbolomo" type="text" id="simbolomo" size="10" maxlength="5" readonly ></td>
							  <td>&nbsp;</td>
							  <td>Fecha</td>
							  <td align="right" valign="middle">
								<img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'"></td>
							  <td><input value="<? echo implota($fecha)?>" name="fecha" type="text" id="fecha" size="10" maxlength="10" readonly></td>
                              		<?php if ($llamada<>"verfactura") { ?>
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
							  <td>&nbsp;</td>
						  </tr>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%">&nbsp;</td>
								<td width="26%">&nbsp;</td>
								<td width="1%"></td>
								<td width="10%">Factura</td>
								<td><input onChange="comprueba_factura()" value="<? echo $numerofactura?>" class="cajaMediana" tabindex="3" name="numerofactura" type="text" id="numerofactura" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td align="right" valign="middle">&nbsp;</td>
								<? if ($llamada<>"verfactura") { $fecha=date("d/m/Y"); } else { $fecha=implota($fecha); }?>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
						</table>		
						<!-- Campos que seutilizan para la rutina de Grabacion   --> 						
						<input id="observacionx" name="observacionx" value="<? echo $observacion?>" type="hidden">						
						<input id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>" type="hidden">						
						<input id="codfactura" name="codfactura" value="<? echo $codfactura?>" type="hidden">
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="codproveedor" name="codproveedor" value="<? echo $codproveedor?>" type="hidden">						
						<input id="descuentototalx" name="descuentototalx" value="<? echo $descuentototal?>" type="hidden">	
						<input id="ajustex" name="ajustex" value="<? echo $ajuste?>" type="hidden">	
						<input id="accion" name="accion" value="<? echo $accion?>" type="hidden">
						<input id="simbolomo5" name="simbolomo5" value="<? echo $simbolo?>" type="hidden">						
					</form>
				</div>
				
				<div id="frmbusvtas" class="aspectomarco" > 
					<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">				
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%">Codigo   </td>
								<td>
									<input onKeyUp="getReferencia(event,'<? echo $llamada?>');" name="referencia" tabindex="4" type="text" id="referencia" size="20" maxlength="20" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
									<?php if ($llamada<>"verfactura" ) { ?>
										<img src="../img/ver.png" width="16" height="16" onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor" title="Buscar articulo">
									<?php } ?>
								</td>
								<td width="1%">&nbsp;</td>
								<td width="10%">Cantidad</td>
								<td width="27%">
									<input onKeyUp="getcantidad(event);" name="cantidad" tabindex="5" type="text" id="cantidad" size="5" maxlength="5" value="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />
								</td>
								<td>&nbsp;</td>
								<td width="8%">Precio </td>
								<td width="4%" align="right"><input name="simbolomo2" type="text" id="simbolomo2" size="4" maxlength="10" readonly ></td>
								<td width="12%">
									<input onKeyUp="actualizar_importe(event,2)" name="precio" type="text" id="precio" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> >
								</td>
							</tr>
							<tr>
							  <td>&nbsp;</td>
								<td>Descripcion</td>
								<td width="26%">
									<input NAME="descripcion" type="text" class="cajaMediana" id="descripcion" size="29" maxlength="40" readonly>
								</td>
								<td>&nbsp;</td>
								<td>Descuento %</td>
								<td>
									<input name="descuento" onKeyUp="actualizar_importe(event,3)" type="text" id="descuento" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="0" size="5" maxlength="3" <?php if($editdescuento == "NO") echo "readonly"; ?>>
								</td>
								<td width="1%">&nbsp;</td>
								<td width="8%">Importe</td>
								<td align="right"><input name="simbolomo3" type="text" id="simbolomo3" size="4" maxlength="10" readonly ></td>
								<td width="12%">
									<input name="importe" type="text" id="importe" size="10" maxlength="10" value="0" readonly>
								<td width="1%">&nbsp;</td>
							</tr>
						</table>
						<!-- Campos que se utilizan para la de Refresco de lineas de items   --> 						
						<input id="observacion" name="observacion" value="<? echo $observacion?>" type="hidden">						
						<input id="numeroitems" name="numeroitems" type="hidden">	
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="descuentototal" name="descuentototal" value="<? echo $descuentototal?>" type="hidden">	
						<input id="producton" name="producton" value="nuevoitem" type="hidden">
						<input id="llamada" name="llamada" value="<? echo $llamada?>" type="hidden">		
						<input id="ajuste" name="ajuste" value="<? echo $ajuste?>" type="hidden">							
						<input id="simbolomo4" name="simbolomo4" value="<? echo $simbolo?>" type="hidden">
						<input id="ivafinal" name="ivafinal" value="<? echo $iva?>" type="hidden">
						<input id="facturaconiva" name="facturaconiva" value="<? if ($iva>0) { echo 1; } else { echo 0; }?>" type="hidden">
					</form>		
				</div>
 				<div id="lineaResultado"  class="aspectomarco" >
					<iframe id="frame_lineas" name="frame_lineas" width="100%" height="446" frameborder="0">
						<ilayer width="100%" height="250" id="frame_lineas" name="frame_lineas"></ilayer>
					</iframe><br>
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>
				<div id="botonBusqueda">					
					<div align="center">
						<?php if ($llamada<>"verfactura" ) { ?>
							<img src="../img/guardarfactura.jpg" width="85" height="22" onClick="validar_cabecera('<? echo $llamada?>');" border="1" onMouseOver="style.cursor=cursor">
						<?php } else { ?>
							<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir('<? echo $codfactura?>', '<? echo $codproveedor?>', '<? echo $layoutfactura?>')" onMouseOver="style.cursor=cursor">
						<?php } ?>
						<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar('<? echo $desdeafuera?>')" border="1" onMouseOver="style.cursor=cursor">
				  </div>
			  </div>
			</div>
		</div>
	</body>
</html>
