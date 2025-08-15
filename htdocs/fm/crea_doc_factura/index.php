<?php 
	include ("../navegador.php"); 
	include ("../conectar.php"); 

	$ancho_boton_n=80;
	$alto_boton_n=77;
	$tamano_letra_boton_n=16;
	
	$llamada=$_GET["llamada"];	
	if (!isset($llamada)) { $llamada="nuevaventa"; }	

	$fechahoy=date("Y-m-d");

	if ($llamada=="nuevaventa" ) {	
	
		$titulo="INGRESO GUIA DE DESPACHO";	

		$sel_fact="INSERT INTO albaranestmp (codalbaran, fecha) VALUE ('','$fechahoy')";
		$rs_fact=mysql_query($sel_fact);
		$codfacturatmp=mysql_insert_id();
		$descuentototal=0;
		$descuentotfactura=0;
		$mondesc=0;
		$tarifacliente=0;
		$lecturacampo=2;
		$codigocliente=$clientemostrador;
		
		$sel_cliente = " SELECT codcategoria ";
		$sel_cliente.= " FROM clientes ";
		$sel_cliente.= " WHERE codcliente='$codigocliente' ";			
		
		$rs_cliente=mysql_query($sel_cliente);
		if ( mysql_num_rows($rs_cliente) > 0 ) {
			$codcategoria=mysql_result($rs_cliente,0,"codcategoria");		
		}
	}

	// CARGA UN PEDIDO PARA GUARDARLO COMO GUIA DE DESPACHO
	if ( $llamada=="cargapedido" ) {		

		$titulo="INGRESO GUIA DE DESPACHO DESDE PEDIDO ";
		$codpedido=$_GET["cpedidoi"];
		$lecturacampo=$_GET["lecturacampo"];

		$sel_alb="SELECT * FROM pedidos WHERE codpedido=$codpedido";
		$rs_alb=mysql_query($sel_alb);
		
		$filasf=mysql_num_rows($rs_alb);
		if ( $filasf > 0 ) {
		
			$codcliente=mysql_result($rs_alb,0,"codcliente");
			$codigocliente=$codcliente;
			$coddireccion=mysql_result($rs_alb,0,"coddir");
			$codvendedor=mysql_result($rs_alb,0,"codvendedor");
			$transportec=mysql_result($rs_alb,0,"codtransportef");
			$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
			$descuentototal=mysql_result($rs_alb,0,"descuentototal");
			$observacion=mysql_result($rs_alb,0,"observacion");	
			$observacion='Guia desde pedido...';	
			$numfacturaimpresa=mysql_result($rs_alb,0,"numfacturaimpresa");	
			
			$fecha=mysql_result($rs_alb,0,"fecha");		

			$sel_cliente = " SELECT nombre, nif, tarifas.tarifa as tarifa, codcategoria ";
			$sel_cliente.= " FROM clientes ";
			$sel_cliente.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$sel_cliente.= " WHERE codcliente='$codcliente' ";			
			$rs_cliente=mysql_query($sel_cliente);
			$nombre=mysql_result($rs_cliente,0,"nombre");
			$arut=mysql_result($rs_cliente,0,"nif");
			$tarifacliente=mysql_result($rs_cliente,0,"tarifa");			
			$codcategoria=mysql_result($rs_cliente,0,"codcategoria");			

			$sel_albaran="INSERT INTO albaranestmp (codalbaran,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codfacturatmp=mysql_insert_id();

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
				$sel_tmp="INSERT INTO albalineatmp  (codalbaran,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ($codfacturatmp,'','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
				$rs_tmp=mysql_query($sel_tmp);
				$contador++;
			}
		} else {
			?><script>
				alert ("No existe el pedido indicado ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?	
		}		
	}
	
	// MODIFICA GUIA DE DESPACHO
	if ( $llamada=="pedido" ) {	

		$titulo="MODIFICAR GUIA DE DESPACHO";	
		$codpedido=$_GET["cpedidoi"];
		$lecturacampo=$_GET["lecturacampo"];

		$sel_alb="SELECT * FROM albaranes WHERE codalbaran=$codpedido";
		$rs_alb=mysql_query($sel_alb);
		
		$filasf=mysql_num_rows($rs_alb);
		if ( $filasf > 0 ) {
		
			$codcliente=mysql_result($rs_alb,0,"codcliente");
			$codigocliente=$codcliente;
			$coddireccion=mysql_result($rs_alb,0,"coddir");
			$codvendedor=mysql_result($rs_alb,0,"codvendedor");
			$transportec=mysql_result($rs_alb,0,"codtransportef");
			$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
			$descuentotfactura=mysql_result($rs_alb,0,"descuentototal");
			$observacion=mysql_result($rs_alb,0,"observacion");	
			$numfacturaimpresa=mysql_result($rs_alb,0,"numguiaimpresa");	
			
			$fecha=mysql_result($rs_alb,0,"fecha");		

			$sel_cliente = " SELECT nombre, nif, tarifas.tarifa as tarifa, codcategoria ";
			$sel_cliente.= " FROM clientes ";
			$sel_cliente.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$sel_cliente.= " WHERE codcliente='$codcliente' ";			
			$rs_cliente=mysql_query($sel_cliente);
			$nombre=mysql_result($rs_cliente,0,"nombre");
			$arut=mysql_result($rs_cliente,0,"nif");
			$tarifacliente=mysql_result($rs_cliente,0,"tarifa");			
			$codcategoria=mysql_result($rs_cliente,0,"codcategoria");			

			$sel_albaran="INSERT INTO albaranestmp (codalbaran,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codfacturatmp=mysql_insert_id();

			$sel_lineas="SELECT * FROM albalinea   WHERE codalbaran=$codpedido ORDER BY numlinea ASC";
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
				$sel_tmp="INSERT INTO albalineatmp (codalbaran,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ($codfacturatmp,'','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
				$rs_tmp=mysql_query($sel_tmp);
				$contador++;
			}
		} else {
			?><script>
				alert ("No existe la guia indicada ...");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?	
		}		
	}
	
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
				miPopup = window.open("nuevo_cliente.php","miwin","location=1,status=1,scrollbars=1,width=970,height=585");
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
					document.getElementById("codbarras").focus();
					document.getElementById("lecturacampo").value=0;				
					miPopup = window.open("ver_articulos.php","miwin","width=850,height=550,scrollbars=yes");
					miPopup.focus();
				}
			}
			
			function validarArticulo(llamada){
				var codbarras=document.getElementById("codbarras").value;
				var tarifacliente=document.getElementById("tarifacliente").value;				
				var busqcaprod=document.getElementById("busqcaprod").value;				
				var busqcaproddesc=document.getElementById("busqcaproddesc").value;				
				miPopup = window.open("comprobararticulo2.php?codbarras="+codbarras+"&busqcaproddesc="+busqcaproddesc+"&busqcaprod="+busqcaprod+"&tarifacliente="+tarifacliente+"&llamada="+llamada,"frame_datos","width=700,height=80,scrollbars=yes");
			}		
			
			function salir() {
				location.href="../albaranes_clientes/index.php";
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
					alert("Atencion, ingrese la siguiente informacion:\n\n"+mensaje);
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
				sifactura();
				document.getElementById("busqcaprod").focus();
				document.getElementById("producton").value="primeraentrada";
				document.formulario_producto.submit();				
				document.formulario_lineas.submit();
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
			
			//  Valida el ingreso de cantidad de articulos y llama a validar stock:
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
				var tarifacliente=document.getElementById("tarifacliente").value;					
				miPopup = window.open("comprobarstock.php?cantidad="+cantidad+"&codbarras="+codbarras+"&tarifacliente="+tarifacliente,"frame_datos","width=700,height=80,scrollbars=yes");
				miPopup.close();	
			}			
		
			function aproximavalor( numeropara ) {
				var valortotal=numeropara.toString();
				var largonumero=valortotal.length;
				var ultimodigito=1*valortotal.substring(largonumero-1,largonumero);
				if ( ultimodigito>4 ) { numeropara=numeropara+(10-ultimodigito); }
				else {  numeropara=numeropara-ultimodigito; }
				return numeropara;	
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
					total=parseFloat(total);
					total=Math.round(total) ;					
					
					//total=aproximavalor(total);
					
					//var original=parseFloat(total);
					//var result=Math.round((original*100)/100) ;
					
					//var result=parseFloat(result);
					//var result=Math.round(result) ;
					document.getElementById("importe").value=total;
					
					if (letra==13) { 
						if (validar(false)) {
							switch(llamada)	{
							case 1:	document.getElementById("precio").focus();
									document.getElementById("precio").select();
									break;
							case 2:	document.getElementById("descuento").focus();
									document.getElementById("descuento").select();
									break;
							case 3:	document.getElementById("producton").value="nuevo";							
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
			
			function redondear(cantidad, decimales) {
				var cantidad = parseFloat(cantidad);
				var decimales = parseFloat(decimales);
				return Math.round(cantidad * Math.pow(10, decimales)) / Math.pow(10, decimales);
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
					basedesc = ( base * desc ) / 100;
					basedesc = Math.round(basedesc);
					document.getElementById("mondesc").value=basedesc;
					mondesc=basedesc;
				}  
				if (campo=="m") {
					desc = ( mondesc * 100 ) / base;
					desc = Math.round(desc);					
					document.getElementById("descuentot").value=desc;
				}  

				// CALCULAMOS VALOR TOTAL
				ptot = base - mondesc;	
				document.getElementById("preciototal").value=ptot;

				// ACTUALIZAMOS SUB-TOTAL
				subtot = (ptot*100)/119;
				subtot = Math.round(subtot);
				document.getElementById("subtot").value=subtot;				

				// ACTUALIZAMOS MONTO DEL IVA
				impu = (subtot*iva)/100;
				impu = Math.round(impu);
				document.getElementById("baseimpuestos").value=impu;
				
				document.getElementById("descuentotfactura").value=document.getElementById("mondesc").value;				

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
			
			function leecodprod(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==27) {
					document.getElementById("busqcaprod").value="";
					document.getElementById("busqcaprod").focus();
				}
				else {
					codigo=document.getElementById("busqcaprod").value;
					if (codigo.length>=20 || letra==13 ) {	
						if ( codigo.length==0 ) {
							validar_cabecera('SI');
							location.href="index.php";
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
							validar_cabecera('SI'); 
							location.href="index.php";
						} else {	
							document.getElementById("lecturacampo").value=1;						
							validarArticulo(2);
						}	
					} else {
						document.getElementById("busqcaprod").value="";
						document.formulario_producto.submit();
					}
				}	
			}			
			
			function aceptalacompra() {
				validar_cabecera('SI');
			}
						
			function validar_cabecera(aviso)	{
				var mensaje="";
				if (document.getElementById("codcliente").value=="") mensaje+="  - Codigo del Cliente\n";
				if (document.getElementById("cboDireccion").value==0) mensaje+="  - Direccion\n";
				if (document.getElementById("arut").value=="") mensaje+="  - RUT\n";
				if (document.getElementById("nombre").value=="") mensaje+="  - Nombre del Cliente\n";
				if (document.getElementById("numitems").value==0) mensaje+="  - Ingrese productos ...\n";

				if ( mensaje!="" ) {
					if ( aviso=='SI') {
						alert("Atencion, ingrese la siguiente información:\n\n"+mensaje);
						document.getElementById("codbarras").focus();
					} 
				} else {
				
					var codfacturatmp=document.getElementById("codfacturatmp").value;
					var codcliente=document.getElementById("codcliente").value;	
					var codvendedor=document.getElementById("codvendedor").value;	
					var cboDireccion=document.getElementById("cboDireccion").value;	
					var observacion=document.getElementById("observacion").value;	
					var dctofactura=document.getElementById("descuentotfactura").value;	
					var fecha=document.getElementById("fecha").value;	
					var iva=document.getElementById("iva").value;	
					var codfactura=document.getElementById("codfactura").value;
					var codcliente=document.getElementById("codcliente").value;
					var importe=document.getElementById("preciototal").value;
					var codalbaran=document.getElementById("codalbaran").value;
					location.href="guardar.php?accion=<? echo $llamada;?>"+"&codalbaran="+codalbaran+"&codfacturatmp="+codfacturatmp+"&importe="+importe+"&codcliente="+codcliente+"&codvendedor="+codvendedor+"&cboDireccion="+cboDireccion+"&observacion="+observacion+"&dctofactura="+dctofactura+"&fecha="+fecha+"&iva="+iva;
				}
			}	

			function cambiacatclie() {
				document.getElementById("tipocli").value=document.getElementById("catcliente").value;	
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
							validar_cabecera('SI');
							location.href="index.php";
						} else {	
							document.getElementById("lecturacampo").value=0;						
							validarArticulo(0);
						}	
					}
				}	
			}			
			
			function buscapedido(e) {
				var e=window.event || e;
				var letra = e.keyCode;
			
				pedidoi=document.getElementById("cpedido").value;
				if ( pedidoi.length>=13 ) {
					pedidoi=pedidoi.substr(6,6);
					document.getElementById("lecturacampo").value=2;			
					location.href="index.php?cpedidoi="+pedidoi+"&llamada=cargapedido&lecturacampo=2";		
				}
				if ( letra==13 ) {	
					if ( pedidoi.length>0 ) {	
						document.getElementById("lecturacampo").value=2;			
						location.href="index.php?cpedidoi="+pedidoi+"&llamada=cargapedido&lecturacampo=2";		
					} else {
						validar_cabecera('SI');
						location.href="index.php";					
					}
				}
			}				
			
		</script>
	</head>
	<body style="font-size:1.5em" onLoad="inicio(<?php echo $codigocliente ?>)" >
		<div id="wrapper">
			<div align="center">
				<div id="tituloForm" class="headermostrador"><?php echo $titulo." ".$codpedido?></div>
				<div id="frmbusquedavnta" class="aspectomarco"  >
					<form id="formulario" name="formulario" method="post" action="guardar_guia.php" style='none' >
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="11%"><?php echo $nombrerut; ?></td>
								<td>
									<input onChange="val_rut('<?php echo $valrut; ?>')" onKeyUp="getRut(event);" class="cajaMediana" tabindex="2" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar cliente" onClick="abreventana()" onMouseOver="style.cursor=cursor"> 
									<img src="../img/cliente.png" width="16" height="16" align="absmiddle" title="Agregar cliente" onClick="abreventanacli()" onMouseOver="style.cursor=cursor">
								</td>
								<td width="1%">&nbsp;</td>
								<td width="9%">Direccion</td>
								<td width="23%">
									<select id="cboDireccion" class="cajaMediana" name="cboDireccion" >
										<option value="0">Seleccione una Direccion</option>
									</select>
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" onClick="cambiadireccion()" title="Cambia direccion del cliente" onMouseOver="style.cursor=cursor">
								</td>
								<td width="2%">&nbsp;</td>
								<td width="7%">IVA</td>
								<td width="3%">&nbsp;</td>
								<td width="12%"><input name="iva" type="text" id="iva" size="10" maxlength="5" value="<? echo $ivaimp?>" readonly ">&nbsp;%</td>
								<td width="2%">&nbsp;</td>
							</tr>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="11%">Nombre</td>
								<td width="29%"><input onKeyUp="getNomCli(event);" class="cajaMediana" tabindex="3" name="nombre" type="text" id="nombre" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								<td width="1%"></td>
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
						</table>						
						<input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">
						<input id="codalbaran" name="codalbaran" value="<? echo $codpedido?>" type="hidden">
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="observacion" name="observacion" value="Guia de despacho ..." type="hidden">
						<input id="dctofactura" name="dctofactura" type="hidden">
						<input id="accion" name="accion" value="alta" type="hidden">
						<input name="codfactura" id="codfactura" type="hidden">
						<input name="compraok" id="compraok" value="NO" type="hidden">
					</form>
				</div>
				<div id="frmbusvtas" class="aspectomarco" > 
					<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">				
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="11%">Cod. de Barras </td>
								<td>
									<input onKeyUp="getCodBarras(event);" class="cajaMediana" name="codbarras" tabindex="4" type="text" id="codbarras" size="15" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
									<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar articulo" onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor">
								</td>
								<td width="1%">&nbsp;</td>
								<td width="9%">Cantidad</td>
								<td width="9%">
									<input onKeyUp="getcantidad(event);" name="cantidad" tabindex="5" type="text" id="cantidad" size="5" maxlength="5" value="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />
								</td>
								<td>&nbsp;</td>
								<td align="left">&nbsp;</td>
								<td width="8%">P.C/IVA </td>
								<td width="2%" align="right"><? echo $simbolomoneda ?></td>
								<td width="12%"><input onKeyUp="actualizar_importe(event,2)" name="precio" type="text" id="precio" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> ></td>
								<td width="2%">&nbsp;</td>
							</tr>
							<tr>
							  <td>&nbsp;</td>
							  <td>Descripcion</td>
							  <td><input name="descripcion" class="cajaMediana" type="text" id="descripcion" size="40" maxlength="40" readonly></td>
							  <td>&nbsp;</td>
							  <td>Descuento %</td>
							  <td><input name="descuento" onKeyUp="actualizar_importe(event,3)" type="text" size="5" maxlength="2" id="descuento" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="0" <?php if($editdescuento == "NO") echo "readonly"; ?>></td>
							  <td>&nbsp;</td>
							  <td>&nbsp;</td>
							  <td>Importe</td>
							  <td align="right"><? echo $simbolomoneda ?></td>
							  <td><input name="importe" type="text" id="importe" size="10" maxlength="10" value="0" readonly>                            
						  
							  <td>&nbsp;</td>
						  </tr>
							<tr>
								<td>&nbsp;</td>
								<td>Ingrese Pedido</td>
								<td width="29%">
                                	<input name="cpedido" onKeyUp="buscapedido(event)" class="cajaMediana" type="text" id="cpedido" size="40" maxlength="40"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                                </td>
								<td>&nbsp;</td>
								<td></td>
								<td></td>
								<td width="5%">&nbsp;</td>
								<td width="11%">&nbsp;</td>
								<td valign="middle">Factura
									<input type="checkbox" name="confactura" id="confactura" onChange="sifactura()" > 
								</td>
								<td align="right" valign="middle">PC</td>
								<td valign="middle"><input name="pcompra" type="text" id="pcompra" size="10" maxlength="10" readonly></td>
								<td width="2%">&nbsp;</td>
							</tr>
						</table>
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="producton" name="producton" value="nuevo" type="hidden">
						<input id="numitems" name="numitems" type="hidden">
						<input id="descuentotfactura" name="descuentotfactura" value="<? echo $descuentotfactura?>" type="hidden">		
						<input id="tarifacliente" name="tarifacliente" value="<? echo $tarifacliente?>" type="hidden">							
						<input id="lecturacampo" name="lecturacampo" value="<? echo $lecturacampo?>" type="hidden">
						<input id="precio_siniva" name="precio_siniva" type="hidden">
					</form>
				</div>
				<div id="frmproductos">
				  <table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=0 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="100%">PRODUCTOS</td> 
						</tr>
					</table>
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

				<div id="productos" class="aspectomarco" >

					<div id="buscaproductos">
						<form id="formulario_producto" name="formulario_producto" method="post" action="frame_productos.php" target="frame_productos">				
							<table class="fuente7" width="100%" cellspacing=1 cellpadding=2 border=0 >
								<tr>
									<td width="2%"></td>
									<td width="21%">CODIGO</td>
									<td width="75%" align="right">
										<input name="busqcaprod" onKeyUp="leecodprod(event);"  type="text" id="busqcaprod" size="35" maxlength="35"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
							    </td>	
									<td width="2%" align="right">&nbsp;</td>	
								</tr>
								<tr>
									<td width="2%"></td>
									<td width="21%">DESCRICION</td>
									<td width="75%" align="right"><input name="busqcaproddesc" onKeyUp="leecodproddesc(event);"  type="text" id="busqcaproddesc" size="35" maxlength="35"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>	
									<td width="2%" align="right">&nbsp;</td>	
								</tr>
							</table>
				
							<input id="tipocli" name="tipocli" value="<? echo $codcategoria?>" type="hidden">
						</form>	
					</div>
					<div id="listaproductos">
						<iframe id="frame_productos" name="frame_productos" width="98%" height="190" frameborder="0">
							<ilayer width="98%" height="190" id="frame_productos" name="frame_productos"></ilayer> 
						</iframe>
					</div>
					<br>

				</div>

				<div id="lineaResultado"  class="aspectomarco" >
					<iframe id="frame_lineas" name="frame_lineas" width="100%" height="260" frameborder="0">
						<ilayer width="100%" height="200" id="frame_lineas" name="frame_lineas">
						</ilayer>	
					</iframe><br>
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
					<iframe id="frame_datos2" name="frame_datos2" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos2" name="frame_datos2"></ilayer>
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
							<td width="2%" class="busqueda">&nbsp;</td>
							<td width="10%" rowspan="3" class="busqueda">
								<div id="aceptacompra" >
									<input type="button" onClick="aceptalacompra();" id="guarda" width="1" value="Guardar" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px'  />
								</div>
							</td>
							<td width="11%" rowspan="3" class="busqueda">
								<div id="cancelacompra" >
									<input type="button" onClick="salir();" id="nuevodoc" width="1" value="Salir" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px'  />
                                </div>							
							</td>
							<td width="14%" rowspan="3" class="busqueda">
								<div id="cancelacompra2" style="visibility:hidden; position:absolute" >
									<img src="../img/cancelacompra.jpg" width="80" height="77" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
                                </div>							
                            </td>
							<td width="33%" rowspan="3" class="busqueda">
								<div id="mensajecaja" style="visibility:hidden; position:absolute" >
 									<img src="../img/mensajecaja.jpg" width="250" height="77" >
                                </div>	                            
                            </td>
							<td width="4%" rowspan="3" class="busqueda">&nbsp;</td>
							<td width="10%" class="busqueda"><b>Descuento %</b></td>
							<td width="2%" class="busqueda"><input onKeyUp="actualizatotal(event,<? echo $ivaimp ?>,'p');" name="descuentot" type="text" id="descuentot" size="2" value="<? echo $descuentototal?>" maxlength="2" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="12%" align="right" valign="middle" class="busqueda"><? echo $simbolomoneda ?>
                            <input onKeyUp="actualizatotal(event,<? echo $ivaimp ?>,'m');" class="cajaTotales" name="mondesc" type="text" id="mondesc" size="12" align="right" value="<? echo number_format($mondesc,0,",",".");?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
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