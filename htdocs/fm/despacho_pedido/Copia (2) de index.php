<?php 
	header('Content-Type: text/html; charset=UTF-8');
	
	include ("../navegador.php"); 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");	

	$si_imprime=param( 'ticketenpedido', 'estado' ); 
	$editaprecio=param( 'editaprecio', 'estado' ); 
	
	$uj=$_GET["uj"];
	if (isset($uj)) { 
		include ( "../usj.php" );
	}		
	
	if ( $local_user=='' ) {
		?><script>
			location.href="../../logofm.php";
		</script><?php
	}	
	
	$impresora=$_GET["impresora"];
	if (!isset($impresora)) { 
		$impresora=1;
	}		
	
	$llamada=$_GET["llamada"];	
	if (!isset($llamada)) { 
		$llamada="nuevodoc";
	}		

	if ( $llamada=="nuevodoc" ) {	
		$fechahoy=date("Y-m-d");
		$sel_fact="INSERT INTO pedidostmp (codpedido, fecha, observacion) VALUE ('','$fechahoy', 'Pedido cliente...')";
		$rs_fact=mysql_query($sel_fact);
		$codpedidotmp=mysql_insert_id();

		$titulo = "INGRESA PEDIDO - ";	
		
		$producton="inicio";
		$descuentototal=0;
		$tarifacliente=0;
		$lecturacampo=1;
		$codpedido=0;
		$accion="alta";
		
		//=======================================================================
		// BUSCA EL RUT DEL CLIENTE EN BASE AL ID DEL CLIENTE POR DEFECTO
		//=======================================================================
		$sel_cli = " SELECT nif FROM clientes WHERE codcliente=$clientemostrador ";			
		$rs_clie=mysql_query($sel_cli);		
		if ( 0 < mysql_num_rows($rs_clie) ) { $rut_clientei=mysql_result($rs_clie,0,"nif"); }
		
	}	

	if ( $llamada=="modifica" ) {		

		$titulo = "MODIFICA PEDIDO ";	
		$codpedido=$_GET["codpedido"];
		$lecturacampo=1;
		$producton="modifica";
		$accion="modifica";

		$sel_alb="SELECT * FROM pedidos WHERE codpedido=$codpedido";
		$rs_alb=mysql_query($sel_alb);
	
		$filasf=mysql_num_rows($rs_alb);
		if ( $filasf > 0 ) {
		
			$codcliente=mysql_result($rs_alb,0,"codcliente");
			$clientemostrador=$codcliente;
			$coddireccion=mysql_result($rs_alb,0,"coddir");
			$codvendedor=mysql_result($rs_alb,0,"codvendedor");
			$transportec=mysql_result($rs_alb,0,"codtransportef");
			$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
			$descuentotdoc=mysql_result($rs_alb,0,"descuentototal");
			$observacion=mysql_result($rs_alb,0,"observacion");	
			$observacion='Guia desde pedido...';	
			$numfacturaimpresa=mysql_result($rs_alb,0,"numfacturaimpresa");	
			
			$fecha=mysql_result($rs_alb,0,"fecha");		

			$sel_cliente = " SELECT nombre, nif, tarifas.tarifa as tarifa, codcategoria ";
			$sel_cliente.= " FROM clientes ";
			$sel_cliente.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$sel_cliente.= " WHERE codcliente=$codcliente ";			
			$rs_cliente=mysql_query($sel_cliente);
			$nombre=mysql_result($rs_cliente,0,"nombre");
			$arut=mysql_result($rs_cliente,0,"nif");
			$rut_clientei=mysql_result($rs_cliente,0,"nif");
			$tarifacliente=mysql_result($rs_cliente,0,"tarifa");			
			$codcategoria=mysql_result($rs_cliente,0,"codcategoria");			

			$sel_albaran="INSERT INTO pedidostmp (codpedido,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codpedidotmp=mysql_insert_id();

			$sel_lineas="SELECT * FROM pedidolinea WHERE codpedido=$codpedido ORDER BY numlinea ASC";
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
				$bodega=mysql_result($rs_lineas,$contador,"bodega");
				$glosa=mysql_result($rs_lineas,$contador,"glosa");
				$sel_tmp = " INSERT INTO pedidoslineatmp ";
				$sel_tmp.= " (codpedido,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto,bodega,glosa) ";
				$sel_tmp.= " VALUES ($codpedidotmp,'','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto',$bodega,'$glosa')";
				$rs_tmp=mysql_query($sel_tmp);
				$contador++;
			}
		} else {
			?><script>
				alert ("No existe el pedido indicado ...");
				location.href="../../fm.php?p=98";
			</script><?	
		}		
	}
	
?>
<html>
	<head>
		<title>Tomar Pedido</title>
		<link href="../estilos/tomapedido.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<meta charset=utf-8">			
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut.js"></script>
		<script language="javascript">

			var cursor;
			cursor='pointer';
						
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
					//document.getElementById("codbarras").focus();
					document.getElementById("lecturacampo").value=0;				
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
					document.getElementById("lecturacampo").value=0;					
				}
				else {
					codigo=document.getElementById("codbarras").value;
					if (codigo.length>=13 || letra==13 ) {	
						if (codigo.length==0 ) {
							compraok=document.getElementById("compraok").value;
							if (compraok=="NO") { 
								validar_cabecera();
							} else {
								imprimir(2);
							}	
						} else {	
							document.getElementById("lecturacampo").value=0;						
							validarArticulo(0);
						}	
					}
				}	
			}
		
			function validarArticulo(llamada){
				var arut=document.getElementById("arut").value;
				var codbarras=document.getElementById("codbarras").value;
				var tarifacliente=document.getElementById("tarifacliente").value;				
				var busqcaprod=document.getElementById("busqcaprod").value;				
				miPopup = window.open("comprobararticulo2.php?codbarras="+codbarras+"&arut="+arut+"&busqcaprod="+busqcaprod+"&tarifacliente="+tarifacliente+"&llamada="+llamada,"frame_datos","width=700,height=80,scrollbars=yes");
			}		
			
			function cancelar() {
				location.href="../../fm.php?p=98";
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
			
				document.getElementById("codcliente").value=codigocliente;
				validarcliente2(1);					
				document.getElementById("confactura").checked=true;	
				document.getElementById("frmbusquedavnta").style.visibility="visible";	
				document.getElementById("frmbusquedavnta").style.position="relative";				
				
				document.getElementById("bodegap").value=document.getElementById("bodega").value;
				document.getElementById("bodegal").value=document.getElementById("bodega").value;
				
				document.formulario_producto.submit();
				document.formulario_lineas.submit();
				document.getElementById("busqcaprod").focus();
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
				// Esto es para que frame_producto.php obtenga el rut del cliente cuando lo cambie
				document.getElementById("rut_cliente").value=document.getElementById("arut").value;				
				document.formulario_producto.submit();
			}			
			
			//  Valida el ingreso de cantidad de articulos y llama a validar stock:
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getcantidad(e, editaprecio){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("cantidad").value=1;
					document.getElementById("cantidad").focus();
				}
				else {
					codigo=document.getElementById("cantidad").value;
					calculo=document.getElementById("calculo").value;
				
					document.getElementById("importe").value=document.getElementById("cantidad").value*document.getElementById("precio").value;
					if (codigo.length>=4 || letra==13) {	
						if (document.getElementById("cantidad").value>0) {
							codbarras=document.getElementById("codbarras").value;	
							if ( codbarras=='' ) {
								alert("Seleccione un artículo ...");
							} else {		
								validarstock(editaprecio);
							}	
						} else { 
							alert("Ingrese una cantidad mayor que cero ...");
							document.getElementById("cantidad").value=1;
						}	
					}
				}	
			}

			function validarstock(editaprecio){
				var precio=document.getElementById("precio").value;
				var cantidad=document.getElementById("cantidad").value;
				var codbarras=document.getElementById("codbarras").value;	
				var tarifacliente=document.getElementById("tarifacliente").value;
				var bodega=document.getElementById("bodega").value;				
				var usuarioj=document.getElementById("usuarioj").value;				
			
				miPopup = window.open("comprobarstock.php?cantidad="+cantidad+"&editaprecio="+editaprecio+"&codbarras="+codbarras+"&tarifacliente="+tarifacliente+"&usuarioj="+usuarioj+"&bodega="+bodega,"frame_datos","width=700,height=80,scrollbars=yes");
				
				//descuento=0;
				//var total=precio*cantidad;
				//descuento=total*descuento;
				//total=total-descuento;
				//var original=parseFloat(total);
				//var result=Math.round((original*100)/100) ;
				//document.getElementById("importe").value=result;				
				if ( editaprecio==0 ) {
					document.formulario_lineas.producton.value="nuevo";		
					document.formulario_lineas.submit();
					document.getElementById("precio").readOnly = true;
				} else {
					document.getElementById("precio").readOnly = false;
				}				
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
							case 3:	document.formulario_lineas.producton.value="nuevo";						
									document.formulario_lineas.submit();							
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
			
			function actualizatotal(e, iva, campo) {
			
				var e=window.event || e;
				var letra = e.keyCode;
				
				var base = document.getElementById("baseimponible").value;
				var desc = document.getElementById("descuentot").value;
				var mondesc = document.getElementById("mondesc").value;
				var subtot = document.getElementById("subtot").value;
				var impu = document.getElementById("baseimpuestos").value;
				var ptot = document.getElementById("preciototal").value;

				// SACAMOS LOS PUNTOS DE LOS VALORES				
				base=base.replace(".","");
				desc=desc.replace(".","");
				mondesc=mondesc.replace(".","");
				subtot=subtot.replace(".","");
				impu=impu.replace(".","");
				ptot=ptot.replace(".","");
				document.getElementById("baseimponible").value=base;				
				
				// CALCULAMOS EL DESCUENTO 
				if (campo=="p") {
					desc = desc / 100;
					basedesc = base * desc;
					basedesc = Math.round(basedesc);
					document.getElementById("mondesc").value=basedesc;
				}  
				if (campo=="m") {
					basedesc = mondesc;
					desc = ( mondesc * 100 ) / base;
					desc = Math.round(desc);					
					document.getElementById("descuentot").value=desc;
				}  

				// ACTUALIZAMOS SUB-TOTAL
				subtot=base-basedesc;
				document.getElementById("subtot").value=subtot;				

				// ACTUALIZAMOS MONTO DEL IVA
				impu = (subtot*iva)/100;
				impu = Math.round(impu);
				document.getElementById("baseimpuestos").value=impu;
				
				// CALCULAMOS VALOR TOTAL
				ptot = subtot + impu;	
				ptot = Math.round(ptot);
				document.getElementById("preciototal").value=ptot;
				
				document.getElementById("descuentotfactura").value=document.getElementById("descuentot").value;				
				
				if (letra==13) {
					document.getElementById('codbarras').focus();
				}
				
			}			
			
			function CambiaColor(esto,fondo,texto) {
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto) {
				esto.style.background=colorfondo;
				esto.style.color=texto;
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
				
					var siimprime=document.getElementById("siimprime").value;
					if ( siimprime==1 ) {
						document.getElementById("imprimeticket").style.visibility="visible";	
						document.getElementById("imprimeticket").style.position="relative";
					}	
					document.getElementById("aceptacompra").style.visibility="hidden";	
					document.getElementById("aceptacompra").style.position="absolute";
					
					var codpedidotmp=document.getElementById("codpedidotmp").value;
					var codpedido=document.getElementById("codpedido").value;
					var codcliente=document.getElementById("codcliente").value;	
					var codvendedor=document.getElementById("usuarioj").value;	
					var cboDireccion=document.getElementById("cboDireccion").value;	
					var observacion=document.getElementById("observacion").value;	
					var dctofactura=document.getElementById("dctofactura").value;	
					var fecha=document.getElementById("fecha").value;	
					var iva=document.getElementById("iva").value;	
					var impresora=document.getElementById("impresora").value;	
					var accion=document.getElementById("accion").value;	
					miPopup = window.open("guardar_pedido.php?accion="+accion+"&impresora="+impresora+"&codpedido="+codpedido+"&codpedidotmp="+codpedidotmp+"&local=<? echo $local_user;?>"+"&codcliente="+codcliente+"&codvendedor="+codvendedor+"&cboDireccion="+cboDireccion+"&observacion="+observacion+"&dctofactura="+dctofactura+"&fecha="+fecha+"&iva="+iva, "frame_datos","width=700,height=80,scrollbars=yes");
				}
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
			
			function leecodproddesc(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("busqcaproddesc").value="";
					document.getElementById("busqcaproddesc").focus();
				}
				else {
					codigo=document.getElementById("busqcaproddesc").value;
					if (codigo.length>=24 || letra==13 ) {	
						if (codigo.length==0 ) {
							validar_cabecera(); 
							//location.href="index.php";
						} else {	
							document.getElementById("lecturacampo").value=1;						
							validarArticulo(1);
						}	
					} else {
						document.getElementById("busqcaprod").value="";
						document.formulario_producto.submit();
					}
				}	
			}			
			
			function leecodprod(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("busqcaprod").value="";
					document.getElementById("busqcaprod").focus();
				}
				else {
					codigo=document.getElementById("busqcaprod").value;
					if (codigo.length>=13 || letra==13 ) {	
						if (codigo.length==0 ) {
							compraok=document.getElementById("compraok").value;
							if (compraok=="NO") { 
								validar_cabecera();
							} else {
								imprimir(2);	
							}							
						} else {	
							document.getElementById("lecturacampo").value=1;						
							validarArticulo(1);
						}	
					} else {
						document.getElementById("busqcaproddesc").value="";					
						document.formulario_producto.submit();
					}
				}	
			}			 

			function imprimir(ncopias) {
				var codpedido=document.getElementById("codpedido").value;
				var impresora=document.getElementById("impresora").value;
				var siimprime=document.getElementById("siimprime").value;
				//        ESTA LINEA IMPRIME CON WINDOWS.PRINT
				//miPopup = window.open("../fpdf/imprimir_ticket_pedido.php?codpedido="+codpedido+"&ncopias="+ncopias,"miwin","width=10,height=10,scrollbars=yes");			
				//        ESTA LINEA IMPRIME CON PDF
				//miPopup = window.open("imprimir_ticket_pdf.php?codpedido="+codpedido,"frame_datos","width=10,height=10,scrollbars=yes");			
				if ( siimprime==1 ) {
					miPopup = window.open("imprimir_ticket_pdf.php?codpedido="+codpedido+"&ncopias="+ncopias+"&local=<? echo $local_user;?>","miwin","width=10,height=10,scrollbars=yes");			
				}			
				location.href="../../fm.php?p=98&impresora="+impresora;				
			}			
			
			function cambia_bodega() {
				document.getElementById("bodegap").value=document.getElementById("bodega").value;
				document.getElementById("bodegal").value=document.getElementById("bodega").value;
				document.formulario_producto.submit();				
			}			
			
			function llenaglosa() {	
				miPopup = window.open( "ingresatexto.php", "miwin","width=700,height=120,scrollbars=yes" );
			}
			
		</script>
	</head>
	<body style="font-size:1.5em" onLoad="inicio(<?php echo $clientemostrador; ?>)" >
		<div id="wrapper">
			<div align="center">
				<div id="tituloForm" class="headermostrador"><?php echo $titulo; if( $codpedido>0 ) { echo " - ".$codpedido." - "; } echo "Usuario:".$usuarionombre ?></div>
				<div id="frmbusquedavnta" class="aspectomarco"  style="visibility:hidden; position:absolute"  >
					<form id="formulario" name="formulario" method="post" action="guardar_pedido.php" style='none' >
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="7%"><?php echo $nombrerut; ?></td>
								<td>
									<input onChange="val_rut('<?php echo $valrut; ?>')" onKeyUp="getRut(event);" class="cajaMediana" tabindex="2" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar cliente" onClick="abreventana()" onMouseOver="style.cursor=cursor"> 
									<img src="../img/cliente.png" width="16" height="16" align="absmiddle" title="Agregar cliente" onClick="abreventanacli()" onMouseOver="style.cursor=cursor">
								</td>
								<td width="1%">&nbsp;</td>
								<td width="6%">Direccion</td>
								<td width="30%">
									<select id="cboDireccion" class="cajaMediana" name="cboDireccion" >
										<option value="0">Seleccione una Direccion</option>
									</select>
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" onClick="cambiadireccion()" title="Cambia direccion del cliente" onMouseOver="style.cursor=cursor">
								</td>
								<td width="2%">&nbsp;</td>
								<td width="5%">IVA</td>
								<td width="2%">
								</td>
								<td width="16%"><input name="iva" type="text" id="iva" size="10" maxlength="5" value="<? echo $ivaimp?>" readonly ">&nbsp;%</td>
								<td width="1%">&nbsp;</td>
							</tr>
							<tr>
								<td width="7%">Nombre</td>
								<td width="30%"><input onKeyUp="getNomCli(event);" class="cajaMediana" tabindex="3" name="nombre" type="text" id="nombre" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								<td width="1%"></td>
								<td width="6%">Bodega</td>
								<td>
									<select id="bodega" class="cajaMediana" name="bodega" onChange="cambia_bodega(event)"  >
										<?php
										$busca_bodega = " SELECT * FROM bodega_usuarios ";
										$busca_bodega.= " LEFT JOIN ubicaciones ON ubicaciones.codubicacion=bodega_usuarios.ubicacion ";
										$busca_bodega.= " WHERE bodega_usuarios.usuario=$uj AND ubicaciones.borrado=0 ";
										$rs_bodega=mysql_query($busca_bodega);
										$contador_sel=0;
										while ( $contador_sel < mysql_num_rows($rs_bodega) ) {  ?>
											<option value="<?php echo mysql_result($rs_bodega,$contador_sel,"ubicacion"); ?>" ><?php echo "(".mysql_result($rs_bodega,$contador_sel,"ubicacion").") ".mysql_result($rs_bodega,$contador_sel,"nombre"); ?></option>
											<? $contador_sel++;
										} ?>									  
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
						</table>						
						<input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">
						<input id="codpedidotmp" name="codpedidotmp" value="<? echo $codpedidotmp?>" type="hidden">
						<input id="observacion" name="observacion" value="Pedido Cliente..." type="hidden">
						<input id="producton" name="producton" value="<? echo $producton?>" type="hidden">
						<input id="dctofactura" name="dctofactura" type="hidden">
						<input id="accion" name="accion" value="<? echo $accion?>" type="hidden">
						<input name="codpedido" id="codpedido" value="<? echo $codpedido?>" type="hidden">
						<input name="compraok" id="compraok" value="NO" type="hidden">
						<input name="usuarioj" id="usuarioj" value="<? echo $uj?>" type="hidden">
						<input name="siimprime" id="siimprime" value="<? echo $si_imprime;?>" type="hidden">
					</form>
				</div>
                
				<div id="productos" class="aspectomarco" >

					<div id="buscaproductos">
						<form id="formulario_producto" name="formulario_producto" method="post" action="frame_productos.php" target="frame_productos">				
							<table class="fuente7" width="100%" cellspacing=1 cellpadding=2 border=0 >
								<tr>
								  <td></td>
								  <td>CODIGO DE BARRAS</td>
								  <td align="left"><input name="codbarras" onKeyUp="getCodBarras(event);"  type="text" id="codbarras" size="50" maxlength="50"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">                                                                  
								  <td align="left" valign="middle">&nbsp;</td>
							  </tr>
								<tr>
									<td width="1%"></td>
									<td width="22%">CODIGO</td>
									<td width="72%" align="left">
										<input name="busqcaprod" onKeyUp="leecodprod(event);"  type="text" id="busqcaprod" size="50" maxlength="50"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
									<td width="5%" align="left" valign="middle">&nbsp;</td>	
								</tr>
								<tr>
									<td width="1%"></td>
									<td width="22%">DESCRICION</td>
									<td width="72%" align="left">
										<input name="busqcaproddesc" onKeyUp="leecodproddesc(event);"  type="text" id="busqcaproddesc" size="50" maxlength="50"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
									</td>	
									<td width="5%" align="right">&nbsp;</td>	
								</tr>								
							</table>
							<input id="tipocli" name="tipocli" type="hidden">				
							<input id="bodegap" name="bodegap" type="hidden">
							<input id="rut_cliente" name="rut_cliente" value="<? echo $rut_clientei;?>" type="hidden">
							
						</form>	
					</div>				

					<iframe id="frame_productos" name="frame_productos" width="98%" height="250" frameborder="0">
						<ilayer width="98%" height="200" id="frame_productos" name="frame_productos">
						</ilayer>	
					</iframe>
                    <br>

				</div>                
                
				<div id="frmbusvtas" class="aspectomarco" > 
					<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">				
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
								<td width="1%">&nbsp;</td>
								<td>Cantidad</td>
								<td width="1%">&nbsp;</td>
								<td width="12%"><input onKeyUp="getcantidad(event, '<? echo $editaprecio;?>' );" name="cantidad" tabindex="5" type="text" id="cantidad" size="5" maxlength="5" value="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" /></td>
								<td width="4%">&nbsp;</td>
								<td>Precio </td>
								<td width="1%">&nbsp;</td>
								<td width="4%" align="right"><? echo $simbolomoneda ?></td>
								<td width="19%"><input readonly onKeyUp="actualizar_importe(event,2)" name="precio" type="text" id="precio" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> ></td>
								<td width="4%">PC</td>
                                <td width="29%"><input readonly onKeyUp="actualizar_importe(event,2)" name="pcompra" type="text" id="pcompra" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> ></td>
                                <td width="5%">
									<input type="checkbox" name="confactura" id="confactura" onChange="sifactura()" >
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td width="13%">Descto %</td>
								<td>&nbsp;</td>
								<td><input readonly name="descuento" onKeyUp="actualizar_importe(event,3)" type="text" size="5" maxlength="2" id="descuento" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="0" <?php if($editdescuento == "NO") echo "readonly"; ?>></td>
								<td>&nbsp;</td>
								<td width="7%">Importe</td>
								<td width="1%">&nbsp;</td>
								<td align="right"><? echo $simbolomoneda ?></td>
								<td width="19%"><input name="importe" type="text" id="importe" size="10" maxlength="10" value="0" readonly>                                
								<td>&nbsp;</td>
								<td>
									<select id="impresora" name="impresora" onChange="cambiaimpresora();"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<?php
										$busca_fp = " SELECT * FROM impr_ticket WHERE estado=1 ";
										$rs_fp=mysql_query($busca_fp);
										$contador_sel=0;
										while ( $contador_sel < mysql_num_rows($rs_fp) ) {  ?>
											<option value="<?php echo mysql_result($rs_fp,$contador_sel,"id"); ?>" <?php if( mysql_result($rs_fp,$contador_sel,"id") == $impresora )  echo "selected"; ?> ><?php echo mysql_result($rs_fp,$contador_sel,"impresora"); ?></option>
											<? $contador_sel++;
										} ?>
									</select>
								</td>
								<td width="5%">&nbsp;</td>
							</tr>
						</table>
						<input id="codbarrafl" name="codbarrafl" type="hidden">
						<input id="descripcion" name="descripcion" type="hidden">
						<input id="codpedidotmp" name="codpedidotmp" value="<? echo $codpedidotmp?>" type="hidden">
						<input id="producton" name="producton" value="<? echo $producton?>" type="hidden">
						<input id="numitems" name="numitems" type="hidden">
						<input id="descuentotfactura" name="descuentotfactura" type="hidden">		
						<input id="tarifacliente" name="tarifacliente" value="<? echo $tarifacliente?>" type="hidden">							
						<input id="lecturacampo" name="lecturacampo" value="<? echo $lecturacampo?>" type="hidden">
						<input id="bodegal" name="bodegal" type="hidden">
						<input name="glosatexto" id="glosatexto" type="hidden">
						<input name="calculo" id="calculo" type="hidden">
						
					</form>
				</div>

				<div id="frmResultadoVTASM">
					<table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=0 ID="Table1">
						<tr class="cabeceraTabla">
					   		<td width="3%">ITEM</td>
							<td width="11%">CODIGO</td>
							<td width="34%">DESCRIPCION</td>
							<td width="4%">CANT</td>
							<td width="9%">PRECIO</td>
							<td width="5%">DCTO</td>
							<td width="7%">IMPORTE</td>
							<td width="9%">TOTAL</td>							
							<td width="3%">&nbsp;</td>
						</tr>
					</table>
				</div>

				<div id="lineaResultado"  class="aspectomarco" >
					<iframe id="frame_lineas" name="frame_lineas" width="100%" height="280" frameborder="0">
						<ilayer width="100%" height="200" id="frame_lineas" name="frame_lineas">
						</ilayer>	
					</iframe><br>
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>
						
				<div id="ztotales" align="center">
					<table width="100%" border=0 align="center" cellpadding=3 cellspacing=0 class="fuente8">			
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td width="11%" class="busqueda"></td>
							<td colspan="3" class="busqueda">&nbsp;</td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><b>Sub-total</b></td>
							<td class="busqueda">&nbsp;</td>
							<td align="right" valign="middle" class="busqueda"><? echo $simbolomoneda ?>
                            <input class="cajaTotales" name="baseimponible" type="text" id="baseimponible" size="12" value="<?echo number_format($baseimp,0,",",".");?>" align="right" readonly></td>
							<td align="right">&nbsp;</td>
						</tr>
						<tr>
							<td width="1%" class="busqueda">&nbsp;</td>
							<td width="11%" rowspan="3" class="busqueda">
								<div id="imprimeticket" style="visibility:hidden; position:absolute" >
									<img src="../img/ticketpago.jpg" width="80" height="77" onClick="imprimir(2);" border="1" onMouseOver="style.cursor=cursor">                             
                            </div>
								<div id="aceptacompra" >
									<img src="../img/aceptapedido.jpg" width="80" height="77" onClick="validar_cabecera();" border="1" onMouseOver="style.cursor=cursor">							
								</div>
							</td>
							<td width="11%" rowspan="3" class="busqueda">
								<div id="cancelacompra" >
									<img src="../img/nuevopedido.jpg" width="80" height="77" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
                                </div>							
							</td>
							<td width="14%" rowspan="3" class="busqueda">
                            </td>
							<td width="33%" rowspan="3" align="left" valign="middle" class="busqueda">
								<div id="mensajecaja" style="visibility:hidden; font-size: 2em;" >
 									<blink> <span class="MensajePedido" id="mensajepedido" >Pedido ingresado ... </span></blink> 
								</div>	                            
                            </td>
							<td width="4%" rowspan="3" class="busqueda">&nbsp;</td>
							<td width="10%" class="busqueda"><b>Descuento %</b></td>
							<td width="2%" class="busqueda">
								<input readonly name="descuentot" type="text" id="descuentot" size="2" value="<? echo $descuentototal?>" maxlength="2" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="12%" align="right" valign="middle" class="busqueda"><? echo $simbolomoneda ?>
								<input readonly class="cajaTotales" name="mondesc" type="text" id="mondesc" size="12" align="right" value="<? echo number_format($mondesc,0,",",".");?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="2%" align="right">&nbsp;</td>																					 
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
						  <td class="busqueda"><b>Sub-total</b></td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><div align="right"><? echo $simbolomoneda ?>
									<input class="cajaTotales" name="subtot" type="text" id="subtot" size="12" align="right" value="<? echo number_format($subtot,0,",",".");?>" readonly> 
								</div></td>
							<td align="right">
								
							</td>
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><b>IVA</b></td>
							<td align="left">&nbsp;</td>		
							<td class="busqueda"><div align="right"><? echo $simbolomoneda ?>
									<input class="cajaTotales" name="baseimpuestos" type="text" id="baseimpuestos" size="12" align="right" value="<? echo number_format($baseiva,0,",",".");?>" readonly> 
								</div></td>
							<td align="right">
								
							</td>
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td width="11%" class="busqueda"></td>
							<td colspan="3" class="busqueda">&nbsp;</td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><b>Precio Total</b></td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda">
								<div align="right"><? echo $simbolomoneda ?>
									<input class="cajaTotales" name="preciototal" type="text" id="preciototal" size="12" align="right" value="<? echo number_format($preciotot,0,",",".");?>" readonly> 
								</div>
							</td>
							<td align="right"></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</body>
</html>