<?php 
	include ("../navegador.php"); 
	include ("../conectar.php"); 
	include ("../funciones/trae_parametros.php");		    $dir_doc=$_SERVER['DOCUMENT_ROOT'];    $dir_doc2=str_replace('/public_html','',$dir_doc);    $dir_doc2=str_replace('/htdocs','',$dir_doc2);	$fname = param( 'certificado', 'valor' );	if ( file_exists( "$dir_doc2/xmlsec/bin/$fname" ) ) {		$f = fopen( "$dir_doc2/xmlsec/bin/$fname", "r"); 		$cert = fread($f, filesize("$dir_doc2/xmlsec/bin/$fname")); 		fclose($f); 		$datos = array();		$pass = param( 'certificadolla', 'valor' );		openssl_pkcs12_read($cert, $datos, $pass);		$datos = openssl_x509_parse($datos['cert'],0);		$epoch = $datos['validFrom_time_t'];		$dt = new DateTime("@$epoch");  // convert UNIX timestamp to PHP DateTime		$habilitado = $dt->format('Y-m-d H:i:s'); // output = 2017-01-01 00:00:00			$epoch = $datos['validTo_time_t'];		$dt = new DateTime("@$epoch");  // convert UNIX timestamp to PHP DateTime		$vence = $dt->format('Y-m-d H:i:s'); // output = 2017-01-01 00:00:00			$vence = $dt->format('Y-m-d'); // output = 2017-01-01 00:00:00		} else {		$vence = " No hay certificado";	}	
	$muestra_pc=param( 'muestra_pc', 'estado' );
	$llamada=$_GET["llamada"];	
	if (!isset($llamada)) { $llamada="nuevaventa"; }	
	
	$uj=$_GET["uj"];
	if (isset($uj)) { 
		include ( "../usj.php" );
	}	
	
	if ( $local_user=='' ) {
		?><script>
			location.href="../../logofm.php";
		</script><?php
	}	

	//=========================================================
	//	Obtiene el codigo de barras para el producto glosa
	//=========================================================
	$cons_codglosa="SELECT * FROM articulos WHERE upper(trim(referencia))='GLOSA' AND borrado=0 ";
	$rs_glosa=mysql_query($cons_codglosa);
	if ( mysql_num_rows($rs_glosa) > 0 ) {
		$codigobarras=mysql_result($rs_glosa,0,"codigobarras");
	} else {
		$codigobarras='';
	}
	
	$precio_defaul = param( 'precio_defaul', 'valor' );
	
	$codvendedor=$_GET["codvendedor"];	$impresora=$_GET["impresora"];
	if (!isset($codvendedor)) { 	
		$codvendedor = param( 'codvendedor', 'valor' );
	}	
	if ( $codvendedor>0 ) {
		$cons_vend="SELECT * FROM vendedores WHERE codvendedor=$codvendedor AND borrado=0 LIMIT 1";
		$rs_vend=mysql_query($cons_vend);
		if ( mysql_num_rows($rs_vend) > 0 ) {
			$nombre_vend=mysql_result($rs_vend,0,"nombre");		
		}
	} else {
		$nombre_vend='Vendedor no definido';
	} 	

	if ($llamada=="nuevaventa" ) {	
		$fechahoy=date("Y-m-d");
		$sel_fact="INSERT INTO facturastmp (codfactura, fecha) VALUE ('','$fechahoy')";
		$rs_fact=mysql_query($sel_fact);
		$codfacturatmp=mysql_insert_id();
		$descuentototal=0;
		$descuento=0;
		$tarifacliente=0;
		$lecturacampo=3;
		$codigocliente=$clientemostrador;
		
		$contacto='';	
		$comentario='';
		
		//$sel_cliente = " SELECT codcategoria, codvendedor ";
		//$sel_cliente.= " FROM clientes ";
		//$sel_cliente.= " WHERE codcliente='$codigocliente' ";			
		
		//$rs_cliente=mysql_query($sel_cliente);
		//if ( mysql_num_rows($rs_cliente) > 0 ) {
		//	$codcategoria=mysql_result($rs_cliente,0,"codcategoria");		
		//	$codvendedor=mysql_result($rs_cliente,0,"codvendedor");		
		//}
		
	}

	if ($llamada=="pedido" ) {	
		$codpedido=$_GET["cpedidoi"];
		$lecturacampo=$_GET["lecturacampo"];

		$num_pedidos = substr_count( $codpedido, ',');
		$arreglo_pedidos = explode( ',', $codpedido );
		if ( $num_pedidos>0 ) {
			$codpedido=$arreglo_pedidos[0];
		}
		
		$sel_alb="SELECT * FROM pedidos WHERE codpedido='$codpedido'";
		$rs_alb=mysql_query($sel_alb);
		
		$filasf=mysql_num_rows($rs_alb);
		if ( $filasf > 0 ) {
			$numeroguia=mysql_result($rs_alb,0,"numfacturaimpresa");					$codcliente=mysql_result($rs_alb,0,"codcliente");
			$codigocliente=$codcliente;
			$coddireccion=mysql_result($rs_alb,0,"coddir");
			$codvendedor=mysql_result($rs_alb,0,"codvendedor");

			if ( $codvendedor>0 ) {
				$cons_vend="SELECT * FROM vendedores WHERE codvendedor=$codvendedor AND borrado=0 LIMIT 1";
				$rs_vend=mysql_query($cons_vend);
				if ( mysql_num_rows($rs_vend) > 0 ) {
					$nombre_vend=mysql_result($rs_vend,0,"nombre");		
				}
			}
			
			$transportec=mysql_result($rs_alb,0,"codtransportef");
			$formaopagoc=mysql_result($rs_alb,0,"codformapagof");		
			$descuentototal=mysql_result($rs_alb,0,"descuentototal");
			$observacion=mysql_result($rs_alb,0,"observacion");	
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

			$sel_albaran="INSERT INTO facturastmp (codfactura,fecha,observacion) VALUE ('','$fechahoy','$observacion')";
			$rs_albaran=mysql_query($sel_albaran);
			$codfacturatmp=mysql_insert_id();

			$contador_ped=0;
			while ( $contador_ped <= $num_pedidos) {

				$codpedido = $arreglo_pedidos[$contador_ped];
				
				$sel_lineas="SELECT * FROM pedidolinea WHERE codpedido=$codpedido ORDER BY numlinea ASC";
				$rs_lineas=mysql_query($sel_lineas);
				$contador=0;
				while ($contador < mysql_num_rows($rs_lineas)) {
					$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
					$codigo=mysql_result($rs_lineas,$contador,"codigo");
					$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
					$precio=mysql_result($rs_lineas,$contador,"precio");
					$pre_iva=mysql_result($rs_lineas,$contador,"pre_iva");
					$importe=mysql_result($rs_lineas,$contador,"importe");
					$importe_iva=mysql_result($rs_lineas,$contador,"importe_iva");
					$dcto=mysql_result($rs_lineas,$contador,"dcto");
					$bodega=mysql_result($rs_lineas,$contador,"bodega");
					
					//==========================================================
					//    SE ELIMINAN LOS DECIMALES DE LA MULTIPLICACION DE:
					//    precio neto con decimales * cantidad sin decimales
					//==========================================================
					$importe=number_format($importe,0,"","");
					//==========================================================
					//==========================================================		

					$cod_impto=mysql_result($rs_lineas,$contador,"cod_impto");
					$por_impto=mysql_result($rs_lineas,$contador,"por_impto");
					$ret_impto=mysql_result($rs_lineas,$contador,"ret_impto");
					
					$sel_tmp = " INSERT INTO factulineatmp ";
					$sel_tmp.= " ( codfactura, numlinea, codfamilia, codigo, cantidad, precio, importe, dcto, bodega,pre_iva,importe_iva,cod_impto,por_impto,ret_impto) ";
					$sel_tmp.= " VALUES ";
					$sel_tmp.= " ( '$codfacturatmp', '', '$codfamilia', '$codigo', '$cantidad', '$precio', '$importe', '$dcto', $bodega, $pre_iva, $importe_iva,$cod_impto,$por_impto,$ret_impto)";
					$rs_tmp=mysql_query($sel_tmp);
					$contador++;
				}
				$contador_ped=$contador_ped+1;
			}
		
		} else {
			?><script>
				alert ( "No existe el pedido : <? echo $codpedido; ?> ...");
				//location.href="../../fm.php?p=99";
				var codvendedor=document.getElementById("vendedor").value;				var impresora=document.getElementById("impresora").value;
				location.href="../../fm.php?p=99&codvendedor="+codvendedor+"&impresora="+impresora;
			</script><?	
		}		
	}
	
	//========================================================
	// Consulta el parametro que habilita el campo descuento
	//========================================================
	$condctop=param( 'condctop', 'estado' );
	if ( $condctop==1 ) {
		$condctop=2;			
	} else {
		$condctop=3;			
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
				// Esta utilizando EXPLORER
				cursor='hand';
			} else {
				// Esta utilizando MOZILLA/NETSCAPE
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
				miPopup = window.open("comprobararticulo3.php?codbarras="+codbarras+"&busqcaproddesc="+busqcaproddesc+"&busqcaprod="+busqcaprod+"&tarifacliente="+tarifacliente+"&llamada="+llamada,"frame_datos","width=700,height=80,scrollbars=yes");
			}		
			
			function cancelar() {
				//location.href="index.php?llamada=nuevaventa";
				var codvendedor=document.getElementById("vendedor").value;				var impresora=document.getElementById("impresora").value;
				location.href="../../fm.php?p=99&codvendedor="+codvendedor+"&impresora="+impresora;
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
						//document.getElementById("cantidad").value=enteroo;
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
						//document.getElementById("cantidad").value=1;
						document.getElementById("importe").value="";
						document.getElementById("descuento").value=0;
					}
					return true;
				}
			}
			
			function inicio( codigocliente ) {		
				document.getElementById("titulovendedor").innerHTML=" <? echo "(".$codvendedor.") ".$nombre_vend." (Cert:".$vence.")";?>";				
				document.getElementById("codcliente").value=codigocliente;								validarcliente2(1);					
				//document.getElementById("confactura").checked=true;	
				//sifactura();
				document.getElementById("busqcaprod").focus();
				document.getElementById("producton").value="primeraentrada";
				document.getElementById("bodegap").value=document.getElementById("bodega").value;
				document.getElementById("bodegal").value=document.getElementById("bodega").value;
				document.formulario_lineas.submit();
				document.formulario_producto.submit();
			}
				
			function limpiaheader(){
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";
				document.getElementById("cboDireccion").length=0;
				document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
				document.getElementById("cboDireccion").options.length=1;
				document.getElementById("codcliente").value="";			
				//document.getElementById("codvendedor").length=0;
				//document.getElementById("codvendedor").options[0]=new Option("Seleccione el vendedor");
				//document.getElementById("codvendedor").options.length=1;				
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
				miPopup = window.open("comprobarcliente4.php?codcliente="+codigo+"&nombrecli="+nombrecli+"&origen="+origen+"&rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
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
				
				if ( (letra>=96 && letra<=105) || (letra>=48 && letra<=57) || letra==110 || letra==190 || letra==13 || letra==27 || letra==37 || letra==39 || letra==8 || letra==46 || letra==16 ) {
					if (letra==27) {
						document.getElementById("cantidad").value=1;
						document.getElementById("cantidad").focus();
						document.getElementById("cantidad").select();
					}
					else {
						codigo=document.getElementById("cantidad").value;
						if ( codigo.length>=4 || letra==13) {	
							if (document.getElementById("cantidad").value>0) {
								validarstock();
							} else { 
								alert("Ingrese una cantidad mayor que cero ...");
								document.getElementById("cantidad").value=1;
							}	
						}
					}
				}
				else {
					codigo=document.getElementById("cantidad").value;
					document.getElementById("cantidad").value = codigo.substring(0, codigo.length-1);
				}
			}

			function validarstock(){
				var cantidad=document.getElementById("cantidad").value;
				var codbarras=document.getElementById("codbarras").value;	
				var tarifacliente=document.getElementById("tarifacliente").value;					
				var user_j=document.getElementById("user_j").value;					
				var bodega=document.getElementById("bodega").value;					
				miPopup = window.open("comprobarstock.php?cantidad="+cantidad+"&bodega="+bodega+"&user_j="+user_j+"&codbarras="+codbarras+"&tarifacliente="+tarifacliente,"frame_datos","width=700,height=80,scrollbars=yes");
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
				
			function actualiza_totales( monto_desc ) {
				document.getElementById("producton").value="";							
				var codfacturatmp = document.getElementById("codfacturatmp").value;
				var mondesc = document.getElementById("mondesc").value;   
				var base = document.getElementById("baseimponible").value;
				if ( monto_desc=='m' ) {
					desc = ( mondesc * 100 ) / base;				
					document.getElementById("descuentot").value=desc;
				}
				if ( monto_desc=='d' ) {
					desc = document.getElementById("descuentot").value;
					mondesc = ( base * desc ) / 100;
					document.getElementById("mondesc").value=mondesc;
				}
				document.getElementById("descuentotfactura").value=mondesc;				
				miPopup = window.open("frame_lineas.php?codfacturatmp="+codfacturatmp+"&descuentot="+mondesc,"frame_lineas","width=700,height=80,scrollbars=yes");
			}					
				
			//  Cuando hay cambios en el campo cantidad o descuento, se actualiza el importe y valida los campos
			//  Luego se hace el submit para agregar el articulo a la lista
			//  Luego se limpia los campos
			//  Luego se deja el foco nuevamente en el campo codigo de producto			
			function actualizar_importe( e, llamada, iva )
			{
				var e=window.event || e;
				var letra = e.keyCode;
				
				var por_impto=document.getElementById("por_impto").value;
				
				var pre_neto=document.getElementById("pre_neto").value;
				var precio=document.getElementById("precio").value;
				var cantidad=document.getElementById("cantidad").value;
				var descuento=document.getElementById("descuento").value;
				
				if ( llamada==1 ) {					// ACTUALIZAMOS PRECIO CON IVA A PARTIR DEL NETO					iva_pre_neto = ((pre_neto*iva)/100) + ((pre_neto*por_impto)/100);					iva_pre_neto = iva_pre_neto*1;					pre_neto = pre_neto*1;					precio = Math.round(iva_pre_neto+pre_neto);					document.getElementById("precio").value=precio;					}				if ( llamada==2 ) {					// ACTUALIZAMOS PRECIO NETO A PARTIR DEL CIVA					pre_neto = (precio*1)/(1+(iva/100)+(por_impto/100));									pre_neto = pre_neto.toFixed(2);					document.getElementById("pre_neto").value=pre_neto;					}
				if ( precio>0 && pre_neto>0 && descuento>=0 ) {

			//var mdcto = ((precio*1) / ((por_impto/100)+1.19)) * descuento/100;
					descuento=descuento/100;

					var total=precio*cantidad;
					descuento_iva=total*descuento;
					total=total-descuento_iva;
					//total=parseFloat(total);
					//total=Math.round(total);

					var total_neto=pre_neto*cantidad;
					descuento_neto=total_neto*descuento;
					total_neto=total_neto-descuento_neto;
			//total_neto=total_neto-mdcto;

					//total_neto=parseFloat(total_neto);
					//total_neto=Math.round(total_neto);
					document.getElementById("importe").value=total;
					document.getElementById("importe_neto").value=total_neto;
            //document.getElementById("pre_neto").value=total_neto;
					
					if (letra==13) { 
						if (validar(false)) {
							switch(llamada)	{
							case 1:	document.getElementById("precio").focus();
									document.getElementById("precio").select();
									break;
							case 2:	//document.getElementById("vendedor").focus();
									//document.getElementById("vendedor").select();
									document.getElementById("producton").value="nuevo";							
									document.formulario_lineas.submit();							
									break;
							case 3:	//document.getElementById("vendedor").select();
									//document.getElementById("vendedor").focus();							
									document.getElementById("producton").value="nuevo";							
									document.formulario_lineas.submit();							
									break;
							}	
						}	
					}				
				} else {
					alert("Ingrese precio y descuento mayores que cero ...");
					document.getElementById("precio").value=1;
					document.getElementById("pre_neto").value=1;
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
				var desc = document.getElementById("descuentot").value;    // % De descuento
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

				//======================================
				//     CALCULAMOS DESCUENTO
				//======================================
				if ( campo=="p" ) {
					basedesc = ( base * desc ) / 100;
					basedesc = Math.round(basedesc);
					document.getElementById("mondesc").value=basedesc;
					document.getElementById("descuentotfactura").value=basedesc;				
					mondesc=basedesc;
				}  
				if (campo=="m") {
					desc = ( mondesc * 100 ) / base;
					//=========================================================
					//desc = Math.round(desc);					
					//=========================================================
					document.getElementById("descuentot").value=desc;
					document.getElementById("descuentotfactura").value=mondesc;				
				} 				

				//======================================
				//  CALCULAMOS PRECIO TOTAL
				//======================================
				subtot = base - mondesc;	
				//-->subtot = Math.round(subtot);
				document.getElementById("preciototal").value=subtot;				
				
				//======================================
				//  CALCULAMOS EL NETO
				//======================================
				baseneto = ( subtot * 100 ) / 119;
				baseimp = Math.round( ( subtot * 100 ) / 119 );
				document.getElementById("subtot").value=baseimp;	

				//======================================
				//  CALCULAMOS EL IVA
				//======================================
				totiva = Math.round( ( baseneto * iva ) / 100 );
				document.getElementById("baseimpuestos").value=totiva;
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
							var codvendedor=document.getElementById("vendedor").value;							var impresora=document.getElementById("impresora").value;
							validar_cabecera('SI');
							//location.href="../../fm.php?p=99";
							location.href="../../fm.php?p=99&codvendedor="+codvendedor+"&impresora="+impresora;
							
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
							//location.href="../../fm.php?p=99";							
							var codvendedor=document.getElementById("vendedor").value;							var impresora=document.getElementById("impresora").value;
							location.href="../../fm.php?p=99&codvendedor="+codvendedor+"&impresora="+impresora;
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
				//location.href="../../fm.php?p=99";					
				var codvendedor=document.getElementById("vendedor").value;				var impresora=document.getElementById("impresora").value;
				location.href="../../fm.php?p=99&codvendedor="+codvendedor+"&impresora="+impresora;
			}
						
			function efectuarpago() {
				var codfactura=document.getElementById("codfactura").value;
				var codcliente=document.getElementById("codcliente").value;
				var importe=document.getElementById("preciototal").value;
				var dctofactura=document.getElementById("descuentotfactura").value;	
				var user_j=document.getElementById("user_j").value;									var codpedido=document.getElementById("codpedido").value;					var numeroguia=document.getElementById("numeroguia").value;	
				
				var contacto=document.getElementById("contacto").value;	
				var comentario=document.getElementById("comentario").value;	
				var impresora=document.getElementById("impresora").value;
				miPopup = window.open("efectuarpago.php?codfactura="+codfactura+"&codpedido="+codpedido+"&numeroguia="+numeroguia+"&user_j="+user_j+"&impresora="+impresora+"&contacto="+contacto+"&comentario="+comentario+"&codcliente="+codcliente+"&importe="+importe+"&dctofactura="+dctofactura+"&local=<? echo $local_user;?>","miwin","width=850,height=300,scrollbars=yes");			
			}			
			
			function imprimir(layout) {
				var codfactura=document.getElementById("codfactura").value;			
				nombreprograma="../fpdf/"+layout+".php?codfactura=";
				window.open(nombreprograma+codfactura);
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
				
					document.getElementById("pagocompra").style.visibility="visible";	
					document.getElementById("pagocompra").style.position="relative";
					document.getElementById("aceptacompra").style.visibility="hidden";	
					document.getElementById("aceptacompra").style.position="absolute";
					
					var codfacturatmp=document.getElementById("codfacturatmp").value;
					var codcliente=document.getElementById("codcliente").value;	
					var codvendedor=document.getElementById("vendedor").value;	
					var cboDireccion=document.getElementById("cboDireccion").value;	
					var observacion=document.getElementById("observacion").value;	
					var dctofactura=document.getElementById("descuentotfactura").value;	
					var fecha=document.getElementById("fecha").value;	
					var iva=document.getElementById("iva").value;	

					var codfactura=document.getElementById("codfactura").value;
					var codcliente=document.getElementById("codcliente").value;
					var importe=document.getElementById("preciototal").value;
				
					var contacto=document.getElementById("contacto").value;	
					var comentario=document.getElementById("comentario").value;						
					var user_j=document.getElementById("user_j").value;												var impresora=document.getElementById("impresora").value;							var codpedido=document.getElementById("codpedido").value;					var numeroguia=document.getElementById("numeroguia").value;						
					miPopup = window.open("efectuarpago.php?accion=alta&local=<? echo $local_user;?>&codfacturatmp="+codfacturatmp+"&codpedido="+codpedido+"&numeroguia="+numeroguia+"&impresora="+impresora+"&user_j="+user_j+"&contacto="+contacto+"&comentario="+comentario+"&importe="+importe+"&codcliente="+codcliente+"&codvendedor="+codvendedor+"&cboDireccion="+cboDireccion+"&observacion="+observacion+"&dctofactura="+dctofactura+"&fecha="+fecha+"&iva="+iva, "miwin","width=500,height=300,scrollbars=yes,Top=10,Left=10");
				}
			}	

			function cambiacatclie() {
				document.getElementById("tipocli").value=document.getElementById("catcliente").value;	
			}			
			
			function imprimirticket() {
				var codfacturatmp=document.getElementById("codfacturatmp").value;
				var descuentot=document.getElementById("descuentot").value;
				miPopup = window.open("imprimir_ticket_encaja.php?codfacturatmp="+codfacturatmp+"&descuentot="+descuentot,"miwin","width=500,height=300,scrollbars=yes");			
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
							//location.href="../../fm.php?p=99";		
							var codvendedor=document.getElementById("vendedor").value;							var impresora=document.getElementById("impresora").value;
							location.href="../../fm.php?p=99&codvendedor="+codvendedor+"&impresora="+impresora;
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
			
				var codvendedor=document.getElementById("vendedor").value;
				cpedidoi=document.getElementById("cpedido").value;
				if ( cpedidoi.length>=13 ) {
					cpedidoi=cpedidoi.substr(6,6);
					document.getElementById("lecturacampo").value=2;			
					location.href="index.php?cpedidoi="+cpedidoi+"&llamada=pedido&uj=<? echo $uj?>&lecturacampo=2&codvendedor="+codvendedor;		
				}
				if ( letra==13 ) {	
					if ( cpedidoi.length>0 ) {	
						document.getElementById("lecturacampo").value=2;			
						location.href="index.php?cpedidoi="+cpedidoi+"&llamada=pedido&uj=<? echo $uj?>&lecturacampo=2&codvendedor="+codvendedor		
					} else {
						validar_cabecera('NO');						var impresora=document.getElementById("impresora").value;
						location.href="../../fm.php?p=99&codvendedor="+codvendedor+"&impresora="+impresora;
					}
				}
			}				
			
			function cambia_bodega() {
				document.getElementById("bodegap").value=document.getElementById("bodega").value;
				document.getElementById("bodegal").value=document.getElementById("bodega").value;
				document.formulario_producto.submit();				
			}			
			
			function buscavendedor() {	
				vendedor=document.getElementById("vendedor").value;
				miPopup = window.open( "busca_vendedor_2.php?vendedor="+vendedor, "frame_datos","width=0,height=0,scrollbars=yes" );
			}
			
			function lee_vendedor(e){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if ( letra==13 ) {
					buscavendedor();
				}
			}				
			
			function getdesc(e){
				var e=window.event || e;
				var letra = e.keyCode;

				if ( letra==13 ) {
					document.getElementById("codbarras").value=document.getElementById("codigobarras").value;
					document.getElementById("cantidad").value=1;
				    document.getElementById("lecturacampo").value=2;   // Para campo descripcion		
					document.getElementById("cantidad").focus();
					document.getElementById("cantidad").select();
				}
			}									function cambiaimpresora() {				//alert(document.getElementById("impresora").value);						}	
			
		</script>
	</head>
	<body style="font-size:1.5em" onLoad="inicio(<?php echo $codigocliente ?>)" >
		<div id="wrapper">
			<div align="center">
				<div id="tituloForm" class="headermostrador">PTO DE VENTA<?php echo "  - ( User: ".$usuarionombre." )";?>
				<span id="titulovendedor" ></span>
				</div>
				<div id="frmbusquedavnta" class="aspectomarco"  >
					<form id="formulario" name="formulario" method="post" action="guardar_factura.php" style='none' >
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
								<td width="7%">VENDEDOR</td>
								<td width="3%">
								</td>
								<td width="12%"><input onChange="buscavendedor();" onKeyUp="lee_vendedor(event);" name="vendedor" tabindex="5" type="text" id="vendedor" size="4" maxlength="4" value="<? echo $codvendedor; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" /></td>
								<td width="2%">&nbsp;</td>
							</tr>
							<tr>
							  <td width="1%">&nbsp;</td>
								<td width="11%">Nombre</td>
								<td width="29%"><input onKeyUp="getNomCli(event);" class="cajaMediana" tabindex="3" name="nombre" type="text" id="nombre" size="40" maxlength="40" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
								<td width="1%"></td>
								<td width="9%">Contacto</td>
								<td><input name="contacto" type="text" value="<? echo $contacto; ?>" class="cajaMediana" id="contacto" size="10" maxlength="100" value="<? echo $contacto?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>								
								<td></td>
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
						<input id="iva" name="iva" value="<? echo $ivaimp?>" type="hidden">
						<input id="codcliente" name="codcliente" value="<? echo $codcliente?>" type="hidden">
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="observacion" name="observacion" value="Punto de Venta..." type="hidden">
						<input id="dctofactura" name="dctofactura" type="hidden">
						<input id="accion" name="accion" value="alta" type="hidden">
						<input name="codfactura" id="codfactura" type="hidden">
						<input name="compraok" id="compraok" value="NO" type="hidden">
						<input name="user_j" id="user_j" value="<? echo $uj?>" type="hidden"> 												<input name="codpedido" id="codpedido" value="<? echo $codpedido?>" type="hidden"> 						<input name="numeroguia" id="numeroguia" value="<? echo $numeroguia?>" type="hidden"> 
					</form>
				</div>
				<div id="frmbusvtas" class="aspectomarco" > 
					<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">				
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
							<tr>								<td width="1%">&nbsp;</td>								<td width="11%">Cod. de Barras </td>								<td>									<input onKeyUp="getCodBarras(event);" class="cajaMediana" name="codbarras" tabindex="4" type="text" id="codbarras" size="15" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />									<img src="../img/ver.png" width="16" height="16" align="absmiddle" title="Buscar articulo" onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor">								</td>								<td width="1%">&nbsp;</td>								<td width="9%">Cantidad</td>								<td width="9%">									<input onKeyUp="getcantidad(event);" name="cantidad" tabindex="5" type="text" id="cantidad" size="5" maxlength="5" value="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />								</td>								<td colspan="2" valign="middle">NETO									<input name="pre_neto" type="text" onKeyUp="actualizar_importe( event,1,<? echo $ivaimp ?>)" id="pre_neto" size="7" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >								</td>								<td width="8%">CIVA</td>								<td width="2%" align="right"><? echo $simbolomoneda ?></td>								<td width="12%">									<input onKeyUp="actualizar_importe( event,2,<? echo $ivaimp ?>)" name="precio" type="text" id="precio" size="10" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" <?php if($editprecio == "NO") echo "readonly"; ?> >								</td>								<td width="2%">&nbsp;</td>							</tr>
							<tr>								<td>&nbsp;</td>								<td>Descripcion</td>								<td>									<input name="descripcion" onKeyUp="getdesc(event);" class="cajaMediana" type="text" id="descripcion" size="40" maxlength="500" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >								</td>								<td>&nbsp;</td>								<td>Descuento %</td>								<td>									<input name="descuento" onChange="actualizar_importe( event,3,<? echo $ivaimp ?>)" value=0 type="text" size="5" maxlength="2" id="descuento" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="0" <?php if($editdescuento == "NO") echo "readonly"; ?>>								</td>																<td colspan="2" valign="middle">																	<select id="impresora" name="impresora" onChange="cambiaimpresora();"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >										<?php										$busca_impp = " SELECT * FROM impr_ticket WHERE estado=1 order by ID ASC";										$rs_fpimp=mysql_query($busca_impp);										$contador_impp=0;										while ( $contador_impp < mysql_num_rows($rs_fpimp) ) {  ?>											<option value="<?php echo mysql_result($rs_fpimp,$contador_impp,"id"); ?>" <?php if( mysql_result($rs_fpimp,$contador_impp,"id") == $impresora )  echo "selected"; ?> ><?php echo mysql_result($rs_fpimp,$contador_impp,"impresora"); ?></option>											<? $contador_impp++;										} ?>									</select>								</td>																								<td>Importe</td>								<td align="right"><? echo $simbolomoneda ?></td>								<td>									<input name="importe" type="text" id="importe" size="10" maxlength="10" value="0" readonly>                            								</td>								<td>&nbsp;</td>							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>Pedido</td>
								<td width="29%">
                                	<input name="cpedido" onKeyUp="buscapedido(event)" class="cajaMediana" type="text" id="cpedido" size="40" maxlength="40"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                                </td>
								<td>&nbsp;</td>
								<td>Bodega</td>
								<td colspan="3">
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
								</td>								<? 	$rs_folios=mysql_query(" SELECT * FROM sii_folios where vigentes=1 and tipodte=33 ");									if ( 0 < mysql_num_rows($rs_folios) ) {  										$actual=mysql_result($rs_folios,0,"actual");										$fin=mysql_result($rs_folios,0,"fin");										$fol_fac=$fin-$actual;									} 									$rs_folios=mysql_query(" SELECT * FROM sii_folios where vigentes=1 and tipodte=39 ");									if ( 0 < mysql_num_rows($rs_folios) ) {  										$actual=mysql_result($rs_folios,0,"actual");										$fin=mysql_result($rs_folios,0,"fin");										$fol_bol=$fin-$actual;									} 																	$rs_folios=mysql_query(" SELECT * FROM sii_folios where vigentes=1 and tipodte=52 ");									if ( 0 < mysql_num_rows($rs_folios) ) {  										$actual=mysql_result($rs_folios,0,"actual");										$fin=mysql_result($rs_folios,0,"fin");										$fol_gui=$fin-$actual;									} 																	$rs_folios=mysql_query(" SELECT * FROM sii_folios where vigentes=1 and tipodte=61 ");									if ( 0 < mysql_num_rows($rs_folios) ) {  										$actual=mysql_result($rs_folios,0,"actual");										$fin=mysql_result($rs_folios,0,"fin");										$fol_ncr=$fin-$actual;									} ?>																								<? if ( $muestra_pc==1 ) { ?>									<td align="right" valign="middle">PC</td>									<td valign="middle"><input name="pcompra" type="text" id="pcompra" size="10" maxlength="10" readonly></td>								<? } else { ?>									<td colspan="3" valign="middle">FOLIOS -> <? echo "(33) ".$fol_fac."; (39) ".$fol_bol."; (54) ".$fol_gui."; (61) ".$fol_ncr; ?>									<input id="pcompra" name="pcompra" type="hidden"></td>								<? } ?>								
								<td width="2%">&nbsp;</td>
							</tr>
						</table>
						<input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
						<input id="producton" name="producton" value="nuevo" type="hidden">
						<input id="numitems" name="numitems" type="hidden">
						<input id="descuentotfactura" name="descuentotfactura" type="hidden">		
						<input id="tarifacliente" name="tarifacliente" value="<? echo $tarifacliente?>" type="hidden">							
						<input id="lecturacampo" name="lecturacampo" value="<? echo $lecturacampo?>" type="hidden">
						<input id="precio_siniva" name="precio_siniva" type="hidden">
						<input id="bodegal" name="bodegal" type="hidden">						
						<input id="importe_neto" name="importe_neto" value=0 type="hidden">						
						<input id="codigobarras" name="codigobarras" value="<? echo $codigobarras?>" type="hidden">	
						<input id="por_impto" name="por_impto" value=0 type="hidden">		
						<input id="user_j" name="user_j" value="<? echo $uj?>" type="hidden">						<input name="codpedido" id="codpedido" value="<? echo $codpedido?>" type="hidden"> 						<input name="numeroguia" id="numeroguia" value="<? echo $numeroguia?>" type="hidden"> 						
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
							<td width="32%">DESCRIPCION</td>
							<td width="4%">CANT</td>
							<td width="9%">NETO</td>
							<td width="5%">DCTO</td>
							<td width="7%">CIVA</td>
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
									<td width="75%" align="right">
										<input name="busqcaproddesc" onKeyUp="leecodproddesc(event);"  type="text" id="busqcaproddesc" size="35" maxlength="35"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
									</td>	
									<td width="2%" align="right">&nbsp;</td>	
								</tr>
							</table>
				
							<input id="tipocli" name="tipocli" value="<? echo $codcategoria?>" type="hidden">
							<input id="precio_defaul" name="precio_defaul" value="<? echo $precio_defaul?>" type="hidden">
							<input id="bodegap" name="bodegap" type="hidden">
							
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
				</div>
						
				<div id="ztotales" align="center">
					<table width="100%" border=0 align="center" cellpadding=3 cellspacing=0 class="fuente8">			
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td width="11%" class="busqueda"></td>
							<td colspan="3" class="busqueda">&nbsp;</td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><b>SUB-TOTAL</b></td>
							<td class="busqueda">&nbsp;</td>
							<td align="right" valign="middle" class="busqueda"><? echo $simbolomoneda ?>
                            <input class="cajaTotales" name="baseimponible" type="text" id="baseimponible" size="12" value="<?echo number_format($baseimp,0,",",".");?>" align="right" readonly></td>
							<td align="right">&nbsp;</td>
						</tr>
						<tr>
							<td width="1%" class="busqueda">&nbsp;</td>
							<td width="11%" rowspan="3" class="busqueda">
								<div id="pagocompra" style="visibility:hidden; position:absolute" >
									<img src="../img/caja.jpg" width="80" height="77" onClick="efectuarpago();" border="1" onMouseOver="style.cursor=cursor">							
								</div>
								<div id="aceptacompra" >
									<img src="../img/aceptacompra.jpg" width="80" height="77" onClick="aceptalacompra();" border="1" onMouseOver="style.cursor=cursor">							
								</div>
							</td>
							<td width="11%" rowspan="3" class="busqueda">
								<div id="imprimefactura" style="visibility:hidden; position:absolute" >
									<img src="../img/imprimirfactura.jpg" width="80" height="77" onClick="imprimir('<? echo $layoutfactura?>')" border="1" onMouseOver="style.cursor=cursor">							
								</div>							
								<div id="cancelacompra" >
									<img src="../img/cancelacompra.jpg" width="80" height="77" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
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
								<textarea id="comentario" rows="4" cols="50" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ><? echo $comentario; ?></textarea> 
                            </td>
							<td width="4%" rowspan="3" class="busqueda">&nbsp;</td>
							<td width="10%" class="busqueda"><b>DESCUENTO %</b></td>
							<td width="2%" class="busqueda">
								<input onChange="actualiza_totales('d');" name="descuentot" type="text" id="descuentot" size="2" value="<? echo $descuentototal;?>" maxlength="2" align="right" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
							<td width="12%" align="right" valign="middle" class="busqueda">
								<? echo $simbolomoneda ?><input onChange="actualiza_totales('m');" class="cajaTotales" name="mondesc" type="text" id="mondesc" size="12" align="right" value="<? echo number_format($mondesc,0,",",".");?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="2%" align="right">&nbsp;</td>																					 
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><b>NETO</b></td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda">
								<div align="right"><? echo $simbolomoneda ?>
									<input class="cajaTotales" name="subtot" type="text" id="subtot" size="12" align="right" value="<? echo number_format($subtot,0,",",".");?>" readonly> 
								</div>
							</td>
							<td align="right"></td>
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td colspan="2" class="busqueda"><b>IMPUESTOS ADICIONALES</b></td>
							<td class="busqueda"><div align="right"><? echo $simbolomoneda ?>
								<input class="cajaTotales" name="totimpadic" type="text" id="totimpadic" size="12" align="right" value="<? echo number_format($totimpadic,0,",",".");?>" readonly> 
								</div></td>
							<td align="right">
								
							</td>
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td width="11%" class="busqueda"></td>
							<td colspan="3" class="busqueda">&nbsp;</td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><b>IVA</b></td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda">
								<div align="right"><? echo $simbolomoneda ?>
									<input class="cajaTotales" name="baseimpuestos" type="text" id="baseimpuestos" size="12" align="right" value="<? echo number_format($baseiva,0,",",".");?>" readonly> 
								</div>
							</td>
							<td align="right"></td>
						</tr>
						<tr>
							<td class="busqueda">&nbsp;</td>
							<td width="11%" class="busqueda"></td>
							<td colspan="3" class="busqueda">&nbsp;</td>
							<td class="busqueda">&nbsp;</td>
							<td class="busqueda"><b>TOTAL</b></td>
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