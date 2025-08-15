<?php 
	include ("../conectar.php");
	include ("../funciones/fechas.php"); 	
	include ("../funciones/trae_parametros.php");	

	$llamada=$_GET["llamada"];
	$cadena_busqueda=$_GET["cadena_busqueda"];	
	$desdeafuera=$_GET["desdeafuera"];	
	
	$FilasDetalleFactura=param( 'FilasDetalleFactura', 'valor' );
	
	$iva=$ivaimp;	
	$fechahoy=date("Y-m-d");
	
	if ( $llamada=="nuevafactura" ) {	
		$sel_fact="INSERT INTO facturastmp (codfactura, fecha) VALUE ('','$fechahoy')";
		$rs_fact=mysql_query($sel_fact);
		$codfacturatmp=mysql_insert_id();
		$accion="nuevafactura";
		$observacion="Observacion ...";		
		$descuentototal=0;		
	}
	
	if ( $llamada=="modificafactura" or $llamada=="verfactura" ) {	

		$estado=$_GET["estado"];	
		$accion="modificafactura";
		// Si la factura esta anulada se recupera
		// ===============================================
		if ($estado==3) { $accion="recuperafactura"; }
		$codfactura=$_GET["codfactura"];

		$sel_alb="SELECT * FROM facturas WHERE codfactura='$codfactura'";
		$rs_alb=mysql_query($sel_alb);
		
		$filasf=mysql_num_rows($rs_alb);
		if ( $filasf > 0 ) {
		
			$codcliente=mysql_result($rs_alb,0,"codcliente");
			$coddireccion=mysql_result($rs_alb,0,"coddir");
			$codvendedor=mysql_result($rs_alb,0,"codvendedor");
			$transportec=mysql_result($rs_alb,0,"codtransportef");
			$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
			$descuentototal=mysql_result($rs_alb,0,"descuentototal");
			$observacion=mysql_result($rs_alb,0,"observacion");	
			$numfacturaimpresa=mysql_result($rs_alb,0,"numfacturaimpresa");	
			
			$fecha=mysql_result($rs_alb,0,"fecha");		

			$sel_cliente = " SELECT nombre, nif, codcategoria, tarifas.tarifa as tarifa ";
			$sel_cliente.= " FROM clientes ";
			$sel_cliente.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$sel_cliente.= " WHERE codcliente='$codcliente' ";			
			$rs_cliente=mysql_query($sel_cliente);
			$nombre=mysql_result($rs_cliente,0,"nombre");
			$arut=mysql_result($rs_cliente,0,"nif");
			$tarifacliente=mysql_result($rs_cliente,0,"tarifa");	
			$codcategoria=mysql_result($rs_cliente,0,"codcategoria");			

			$sel_albaran="INSERT INTO facturastmp (codfactura,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codfacturatmp=mysql_insert_id();

			$sel_lineas="SELECT * FROM factulinea WHERE codfactura='$codfactura' ORDER BY numlinea ASC";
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
				$sel_tmp="INSERT INTO factulineatmp (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ('$codfacturatmp','','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
				$rs_tmp=mysql_query($sel_tmp);
				$contador++;
			}
		} else {
			if ($desdeafuera=="SI") {
				?><script>
					alert ("No existe la factura indicada ...");
					location.href="../albaranes_clientes/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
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
		<link href="../estilos/estilosfacturasclientes.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valfecha.js"></script>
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
			
			function ventanaArticulos(){
				miPopup = window.open("ver_articulos.php","miwin","width=850,height=550,scrollbars=yes");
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
				} else {
					codigo=document.getElementById("referencia").value;
					if (codigo.length>=20 || letra==13 ) {	
						if (codigo.length==0 ) {
							// LA SIGUIENTE LINEA ES PARA CORREGUIR QUE EL CAMPO REFERENCIA TOME NUEVAMENTE LA TECLA ENTER
							// =======================================================================================================
							document.getElementById("descripcion").focus();
							resco=confirm("Desea guardar la factura ...");						
							if ( resco ) {						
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
				var tarifacliente=document.getElementById("tarifacliente").value;
				miPopup = window.open("comprobararticulo2.php?referencia="+referencia+"&tarifacliente="+tarifacliente,"frame_datos","width=700,height=80,scrollbars=yes");
			}		
			
			function cancelar(desdeafuera) {
				if (desdeafuera=="SI") {
					location.href="../albaranes_clientes/index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				} else {	
					location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
				}				
			}
			
			function validar_cabecera(llamada)	{
				var mensaje="";
				if (document.getElementById("cboDireccion").value==0) { mensaje+="  - Direccion\n"; }
				if (document.getElementById("arut").value=="") { mensaje+="  - RUT\n"; }
				if (document.getElementById("nombre").value=="Seleccione el cliente")  { mensaje+="  - Nombre del Cliente\n"; }
				
				if (document.getElementById("codvendedor").value==0) { mensaje+="  - Vendedor\n"; }
				if (document.getElementById("formaopagoc").value==0) { mensaje+="  - Forma de Pago\n"; }
				if (document.getElementById("transportec").value==0) { mensaje+="  - Transporte\n"; }

				if (mensaje!="") {
					alert("Atencion, ingrese la siguiente información:\n\n"+mensaje);
					document.getElementById("arut").focus();
				} else {
					if (document.getElementById("numeroitems").value>0) {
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
			
			function inicio(llamada) {
				if (llamada=="nuevafactura") {	
					document.getElementById("producton").value="nuevafactura";				
					document.getElementById("nombre").value="Seleccione el cliente";
					document.getElementById("cboDireccion").length=0;
					document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
					document.getElementById("cboDireccion").options.length=1;			
					document.getElementById("arut").focus();
				}
				if (llamada=="modificafactura") {	
					document.getElementById("producton").value="modificacion";
				}
				if (llamada=="verfactura") {	
					document.getElementById("descuento").readOnly=true;
					document.getElementById("descripcion").readOnly=true;
					document.getElementById("cantidad").readOnly=true;
					document.getElementById("precio").readOnly=true;
					document.getElementById("preciosiva").readOnly=true;
					document.getElementById("arut").readOnly=true;
					document.getElementById("nombre").readOnly=true;
					document.getElementById("referencia").readOnly=true;
					document.getElementById("codvendedor").disabled=true;
					document.getElementById("transportec").disabled=true;
					document.getElementById("formaopagoc").disabled=true;
					document.getElementById("cboDireccion").disabled = true;					
				}				
				document.formulario_lineas.submit();
			}
			
			function limpiaheader(){
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";
				document.getElementById("descuentototalf").value=0;
				document.getElementById("descuentototal").value=0;
				document.getElementById("cboDireccion").length=0;
				document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
				document.getElementById("cboDireccion").options.length=1;
				document.getElementById("codvendedor").length=0;
				document.getElementById("codvendedor").options[0]=new Option("Seleccione el Vendedor");
				document.getElementById("codvendedor").options.length=1;	
				document.getElementById("formaopagoc").length=0;
				document.getElementById("formaopagoc").options[0]=new Option("Seleccione Forma de Pago");
				document.getElementById("formaopagoc").options.length=1;				
				document.getElementById("transportec").length=0;
				document.getElementById("transportec").options[0]=new Option("Seleccione un Transporte");
				document.getElementById("transportec").options.length=1;	
				document.formulario_lineas.submit();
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
						if ( codigo>0 ) {
							validarstock();
						} else {
							alert("Debe ingresar una cantidad mayor que cero ...");	
						}						
					}
				}	
			}

			function validarstock(){
				var cantidad=document.getElementById("cantidad").value;
				var referencia=document.getElementById("referencia").value;	
				var tarifacliente=document.getElementById("tarifacliente").value;	
				miPopup = window.open("comprobarstock.php?cantidad="+cantidad+"&referencia="+referencia+"&tarifacliente="+tarifacliente,"frame_datos","width=700,height=80,scrollbars=yes");
				miPopup.close();	
			}			

			function act_campo(e,iva){
			
				var e=window.event || e;
				var letra = e.keyCode;
			
				var preciosiva=document.getElementById("preciosiva").value;
				var precio=document.getElementById("precio").value;
				var cantidad=document.getElementById("cantidad").value;
				var descuento=document.getElementById("descuento").value;
				
				impu = (preciosiva*iva)/100;
				impu = Math.round(impu)+(preciosiva*1);
				document.getElementById("precio").value=impu;		

				descuento=descuento/100;
				var total=impu*cantidad;
				descuento=total*descuento;
				total=total-descuento;
				var original=parseFloat(total);
				var result=Math.round(original*100)/100 ;
				document.getElementById("importe").value=result;
				
				if (letra==13) { 
					document.getElementById("precio").focus();
				}
			}			
		
			//  Cuando hay cambios en el campo cantidad o descuento, se actualiza el importe y valida los campos
			//  Luego se hace el submit para agregar el articulo a la lista
			//  Luego se limpia los campos
			//  Luego se deja el foco nuevamente en el campo codigo de producto			
			function actualizar_importe(e,llamada,filasfactura)
			{
				var e=window.event || e;
				var letra = e.keyCode;
				
				var precio=document.getElementById("precio").value;
				var cantidad=document.getElementById("cantidad").value;
				var descuento=document.getElementById("descuento").value;

				var iva=document.getElementById("iva").value;
				
				if ( precio>0 && descuento>=0 ) { 
				
					descuento=descuento/100;
					var total=precio*cantidad;
					descuento=total*descuento;
					total=total-descuento;
					
					var original=parseFloat(total);
					var result=Math.round(original*100)/100 ;
					
					
//					document.getElementById("importe").value=result;
					document.getElementById("importe").value=redondear(total,0);
					
					preciosiniva=(precio*1)/(1+(iva/100));					
					document.getElementById("preciosiva").value=redondear(preciosiniva,0);		
					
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
									
									if (document.getElementById("numeroitems").value<filasfactura) {
										document.formulario_lineas.submit();							
									} else {
										alert(" Solo puede ingresar "+filasfactura+" items por factura ...");
									}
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
			
			function redondear(cantidad, decimales) {
				var cantidad = parseFloat(cantidad);
				var decimales = parseFloat(decimales);
				//decimales = (!decimales ? 2 : decimales);
				return Math.round(cantidad * Math.pow(10, decimales)) / Math.pow(10, decimales);0
			} 			
			
			// Formatea el RUT 
			function val_rut(valrut) {
				if (valrut=="SI") { 
					rr=document.getElementById("arut").value;			
					var resultado=Rutdv(rr);
				}
			}

			function buscavendedor(){
				// Se redirecciona a frame_datos para que no aparezca la ventana
				var coddireccion=document.getElementById("cboDireccion").value;
				miPopup = window.open("direccionvendedor.php?coddireccion="+coddireccion,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function imprimir(codfactura, layout, numera) {
				nombreprograma="../fpdf/"+layout+".php?codfactura=";
				window.open(nombreprograma+codfactura+"&numera="+numera);
			}		

			function leeFecha(e) {
				var e=window.event || e;
				var letra = e.keyCode;
							
				switch(letra)	{
						case 27:
								document.getElementById("fecha").value="";
								break;
						case 13:	
								codigo=document.getElementById("fecha").value;
								if (validarFecha(codigo)) {
									document.getElementById("referencia").focus();
								} else {
									alert("Ingrese una fecha correcta...");
									document.getElementById("fecha").focus();
								}	
								break;
						default:
								codigo=document.getElementById("fecha").value;
								codigo=codigo.replace(/[/]/g,"");
								if (codigo.length>2 && codigo.length<=4) {
									dia=codigo.substr(0,2);
									mes=codigo.substr(2,2);
									document.getElementById("fecha").value=dia+"/"+mes;
								}		
								if (codigo.length>4) {
									dia=codigo.substr(0,2);
									mes=codigo.substr(2,2);
									ano=codigo.substr(4,4);
									document.getElementById("fecha").value=dia+"/"+mes+"/"+ano;
								}
				}		
			}	

			function abreventanacli(){
				miPopup = window.open("nuevo_cliente.php","miwin","location=1,status=1,scrollbars=1,width=970,height=565");
				miPopup.focus();
			}			
			
			function cambiadireccion(){
				var coddireccion=document.getElementById("cboDireccion").value;	
				var codcliente=document.getElementById("codcliente").value;	
				var arut=document.getElementById("arut").value;	
				if ( arut!="" && coddireccion>0 ) {	
					miPopup = window.open("../direcciones/editar_direccion.php?coddireccion="+coddireccion+"&codcliente="+codcliente+"&accion=modificar"+"&puntero=defactura","miwin","location=1,status=1,scrollbars=1,width=800,height=340");
					miPopup.focus();
				} else {
					alert("Seleccione un Cliente y direccion ...");
				}	
			}	
			
		</script>
	</head>
	<body style="font-size:1.5em" onload=inicio('<? echo $llamada?>')>
		<div id="wrapper">
			<div align="center">
				<div id="tituloForm" class="headermostrador">
					<?php if ($llamada=="nuevafactura") { echo "INGRESO FACTURA CLIENTE"; } 
						  if ($llamada=="modificafactura" && $estado<>3 ) { echo "MODIFICAR FACTURA CLIENTE - Folio:".$codfactura; } 
						  if ($llamada=="verfactura" ) { echo "VER FACTURA CLIENTE - "; if ($numfacturaimpresa<>0) {echo $numfacturaimpresa;} else {echo "Folio:".$codfactura;} } 						  
						  if ($llamada=="modificafactura" && $estado==3 ) { echo "RECUPERAR FACTURA CLIENTE"; } ?></div>
				<div id="frmbusquedavnta" class="aspectomarco" >
					<form id="formulario" name="formulario" method="post" action="guardar_factura.php">
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%"><?php echo $nombrerut; ?></td>
								<td>
									<input value="<? echo $arut?>" onKeyUp="getRut(event);" tabindex="1" onChange="val_rut('<?php echo $valrut; ?>')" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<?php if ($llamada<>"verfactura" ) { ?>
										<img src="../img/ver.png" width="16" height="16" align="absmiddle" onClick="buscaclientes()" title="Buscar cliente" onMouseOver="style.cursor=cursor">
										<img src="../img/cliente.png" width="16" height="16" align="absmiddle" title="Agregar cliente" onClick="abreventanacli()" onMouseOver="style.cursor=cursor">
									<?php } ?>
								</td>
								<td width="1%">&nbsp;</td>
								<td width="10%">Vendedor</td>
								
								<td width="26%">
									<select class="cajaMediana" id="codvendedor" name="codvendedor" tabindex="3" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<?php if ($llamada=="modificafactura" or $llamada=="verfactura") {	
											$query_pais="SELECT * FROM vendedores WHERE borrado=0 ORDER BY nombre ASC";
											$res_pais=mysql_query($query_pais);
											$contador=0;								
											while ($contador < mysql_num_rows($res_pais)) { ?>
												<option value="<?php echo mysql_result($res_pais,$contador,"codvendedor")?>"  <?php if(mysql_result($res_pais,$contador,"codvendedor") == $codvendedor) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombre"))?></option>
												<? $contador++;
											}
										} else { ?>
											<option value="0">Seleccione el Vendedor</option>
										<?php } ?>				
									</select>
								</td>
								
								<td>&nbsp;</td>
								<td>IVA</td>
								<td align="right">%</td>
								<td>
									<input name="iva" type="text" id="iva" size="10" maxlength="5" value="<? echo $iva?>" readonly > 
								</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%">Nombre</td>
								<td width="29%">
									<input value="<? echo $nombre?>" class="cajaMediana" onKeyUp="getNomCli(event);" name="nombre" type="text" id="nombre" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								</td>
								<td width="1%"></td>
								<td width="10%">Transporte</td>
								<td>
									<select class="cajaMediana" id="transportec" name="transportec" tabindex="4" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<?php if ($llamada=="modificafactura" or $llamada=="verfactura") {	
											$query_pais="SELECT * FROM transporte WHERE borrado=0 ORDER BY nombre ASC";
											$res_pais=mysql_query($query_pais);
											$contador=0;								
											while ($contador < mysql_num_rows($res_pais)) { ?>
												<option value="<?php echo mysql_result($res_pais,$contador,"codtransporte")?>"  <?php if(mysql_result($res_pais,$contador,"codtransporte") == $transportec) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombre"))?></option>
												<? $contador++;
											}
										} else { ?>
											<option value="0">Seleccione un Transporte</option>
										<?php } ?>				
									</select>
								</td>
								
								<td>&nbsp;</td>
								<td>Fecha</td>
								<td align="right" valign="middle"><img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0"onMouseOver="this.style.cursor='pointer'"></td>
								<? if ($llamada<>"verfactura") { $fecha=date("d/m/Y"); } else { $fecha=implota($fecha); }?>
								<td>
									<input onKeyUp="leeFecha(event);" value="<? echo $fecha?>" name="fecha" tabindex="6" type="text" id="fecha" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  >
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
								</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="9%">Direccion</td>
								<td >
									<select onChange="buscavendedor();" tabindex="2" class="cajaMediana" id="cboDireccion" name="cboDireccion" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<?php if ($llamada=="modificafactura" or $llamada=="verfactura") {	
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
									</select>		
									<?php if ($llamada<>"verfactura" ) { ?>
										<img src="../img/ver.png" width="16" height="16" align="absmiddle" onClick="cambiadireccion()" title="Cambia direccion del cliente" onMouseOver="style.cursor=cursor">
									<?php } ?>									
								</td>
								<td width="1%">&nbsp;</td>
								<td width="10%">Forma Pago</td>
  								<td>
									<select class="cajaMediana" id="formaopagoc" name="formaopagoc" tabindex="5" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
										<?php if ($llamada=="modificafactura" or $llamada=="verfactura") {	
											$query_pais="SELECT * FROM formapago WHERE borrado=0 ORDER BY nombrefp ASC";
											$res_pais=mysql_query($query_pais);
											$contador=0;								
											while ($contador < mysql_num_rows($res_pais)) { ?>
												<option value="<?php echo mysql_result($res_pais,$contador,"codformapago")?>"  <?php if(mysql_result($res_pais,$contador,"codformapago") == $formaopagoc) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombrefp"))?></option>
												<? $contador++;
											}
										} else { ?>
											<option value="0">Seleccione Forma de Pago</option>
										<?php } ?>				
									</select>										
								</td>
								<td width="2%">&nbsp;</td>
								<td width="6%">&nbsp;</td>
								<td width="3%">&nbsp;</td>
								<td width="12%">&nbsp;</td>
								<td width="1%">&nbsp;</td>
							</tr>
						</table>						
						<input id="observacion" name="observacion" value="<? echo $observacion?>" type="hidden">						
						<input id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>" type="hidden">						
						<input id="codfactura" name="codfactura" value="<? echo $codfactura?>" type="hidden">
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
							  <td width="1%">&nbsp;</td>
								<td width="9%">Codigo   </td>
								<td>
									<input onKeyUp="getReferencia(event,'<? echo $llamada?>');" name="referencia" tabindex="7" type="text" id="referencia" size="20" maxlength="20" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<?php if ($llamada<>"verfactura" ) { ?>
										<img src="../img/ver.png" width="16" height="16" onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor" title="Buscar articulo">
									<?php } ?>
								</td>
								<td width="1%">&nbsp;</td>
								<td width="11%">Cantidad</td>
								<td width="9%">
									<input onKeyUp="getcantidad(event);" name="cantidad" tabindex="8" type="text" id="cantidad" size="5" maxlength="5" value="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								</td>
								<td align="right">Precio S/IVA - C/IVA&nbsp;&nbsp;<? echo $simbolomoneda ?></td>
								<td width="10%" align="right">
                                
                                <input onKeyUp="act_campo(event,<? echo $ivaimp ?>)" name="preciosiva" type="text" id="preciosiva" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> >
                                
                                </td>
								<td width="1%" align="right">&nbsp;</td>
								<td width="12%">
									<input onKeyUp="actualizar_importe(event,2,<? echo $FilasDetalleFactura?>)" name="precio" type="text" id="precio" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> >
								</td>
							</tr>
							<tr>
							  <td>&nbsp;</td>
								<td>Descripcion</td>
								<td width="29%">
									<input NAME="descripcion" type="text" class="cajaMediana" id="descripcion" size="29" maxlength="40" readonly>
								</td>
								<td>&nbsp;</td>
								<td>Descuento %</td>
								<td>
									<input name="descuento" onKeyUp="actualizar_importe(event,3,<? echo $FilasDetalleFactura?>)" type="text" id="descuento" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="0" size="5" maxlength="3" <?php if($editdescuento == "NO") echo "readonly"; ?>>
								</td>
								<td width="16%">&nbsp;</td>
								<td width="10%" align="right">Importe&nbsp;&nbsp;<? echo $simbolomoneda ?></td>
								<td align="right">&nbsp;</td>
								<td width="12%">
									<input name="importe" type="text" id="importe" size="10" maxlength="10" value="0" readonly>
								<td width="1%">&nbsp;</td>
							</tr>
						</table>
				    <input id="observacion" name="observacion" value="<? echo $observacion?>" type="hidden">						
						<input id="numeroitems" name="numeroitems" type="hidden">	
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="descuentototalf" name="descuentototalf" value="<? echo $descuentototal?>" type="hidden">	
						<input id="producton" name="producton" value="nuevoitem" type="hidden">
						<input id="llamada" name="llamada" value="<? echo $llamada?>" type="hidden">						
						<input id="tarifacliente" name="tarifacliente" value="<? echo $tarifacliente?>" type="hidden">
						<input id="tipocli" name="tipocli" value="<? echo $codcategoria?>" type="hidden">						
					</form>		
				</div>
 				<div id="lineaResultado"  class="aspectomarco" >
					<iframe id="frame_lineas" name="frame_lineas" width="100%" height="420" frameborder="0">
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
							<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir(<? echo $codfactura?>, '<? echo $layoutfactura?>', 'SI')" onMouseOver="style.cursor=cursor">
						<?php } ?>
						<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar('<? echo $desdeafuera?>')" border="1" onMouseOver="style.cursor=cursor">
				  </div>
			  </div>
			</div>
		</div>
	</body>
</html>
