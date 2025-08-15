<?php

	include ("../navegador.php");	
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	require_once '../funciones/PHPPaging.lib.php'; 
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$desdemenu=$_GET["desdemenu"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$arut=$array_cadena_busqueda[1];
		$nombre=$array_cadena_busqueda[2];
		$numfactura=$array_cadena_busqueda[3];
		$cboEstados=$array_cadena_busqueda[4];
		$fechainicio=$array_cadena_busqueda[5];
		$fechafin=$array_cadena_busqueda[6];
		$numfacturaimpresa=$array_cadena_busqueda[7];
		$desdemenu=$array_cadena_busqueda[8];
	} else {
		$arut="";
		$nombre="";
		$numfactura="";
		$cboEstados="";
		$fechainicio="";
		$fechafin="";
		$numfacturaimpresa="";
	}

	$where="1=1";
	if ($arut <> "") { $where.=" AND clientes.nif='$arut'"; }
	if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
	if ($numfactura <> "") { $where.=" AND codpedido='$numfactura'"; }
	if ($numfacturaimpresa <> "") { $where.=" AND numfacturaimpresa='$numfacturaimpresa'"; }	
	if ($cboEstados > "0") { $where.=" AND estado='$cboEstados'"; }
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and fecha<='".explota($fechafin)."'";
			}
		}
	}

	$where.=" ORDER BY fecha DESC, codpedido DESC";
	$busqueda =" SELECT numfacturaimpresa, codpedido, jos_users.name as nombre, jos_users.username as username,";
	$busqueda.=" pedidos.fecha as fecha, totalfactura, estado, clientes.nombre as nom,";
	$busqueda.=" direcciones.direccion as dir, dirtelefono ";
    $busqueda.=" FROM pedidos";
    $busqueda.=" LEFT JOIN clientes ON pedidos.codcliente=clientes.codcliente";
    $busqueda.=" LEFT JOIN jos_users ON pedidos.codvendedor=jos_users.id";
    $busqueda.=" LEFT JOIN direcciones ON pedidos.coddir=direcciones.coddireccion";
    $busqueda.=" WHERE pedidos.borrado=0 AND ".$where;
	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina(8);
		
	// Personalizando el título de los links
	$paging->linkTitulo('Página %1$s: Ver registros del %2$s al %3$s (Total: %4$s)');
								
	// Cambiando el texto hacia la primera y última páginas 
	$paging->mostrarPrimera("|<", true); 
	$paging->mostrarUltima(">|", true); 
								
	// Ejecutamos la paginación
	$paging->ejecutar();  
						
	//Devuelve el número total de páginas
	$num_paginas = $paging->numTotalPaginas();

	//Devuelve el número de página actual
	$pagina_actual = $paging->numEstaPagina();

	//Devuelve el número del primer elemento mostrado en la página actual
	$primer_elemento = $paging->numPrimerRegistro();

	//Devuelve el número del último elemento mostrado en la página actual
	$ultimo_elemento = $paging->numUltimoRegistro();

	//Devuelve el número total de registros
	$total_registros = $paging->numTotalRegistros();
	
	//Devuelve el número de registros mostrados en la página actual
	$num_registros_aqui = $paging->numRegistrosMostrados();			
?>
<html>
	<head>
		<title>Pedidos de Clientes On-Line</title>
		<link href="../estilos/estilosfmguia.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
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
			
			//  =======================================
			//  Llamadas a otros scrip PHP
			//  =======================================
			function nuevo_pedido() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_pedido.php?cadena_busqueda="+cadena_busqueda + "&llamada=nuevopedido";
			}			
			
			function ver_pedido(codpedido) {
				cadena_busqueda=hacer_cadena_busqueda();	
				document.getElementById("cadena_busqueda").value=cadena_busqueda;			
				location.href="editar_pedido.php?codpedido=" + codpedido + "&cadena_busqueda="+cadena_busqueda + "&llamada=verpedido";
			}
			
			function modificar_pedido(codpedido, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				if (estado==1 || estado==3 || estado==5) {
					location.href="editar_pedido.php?codpedido=" + codpedido + "&cadena_busqueda="+cadena_busqueda + "&llamada=modificapedido" + "&estado=" + estado;				
				} else {
					alert ("Se pueden modificar solamente Pedidos en estado ingresado o anulados...");
				}
			}
			
			function anular_pedido(codpedido, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				if (estado==4) {				
					if (confirm("Atencion! va a anular un Pedido, desea continuar?")) {
						miPopup = window.open("anular_guia.php?codpedido=" + codpedido + "&cadena_busqueda=" + cadena_busqueda + "&estado=" + estado,"frame_datos","width=700,height=80,scrollbars=yes");
					}
				} else {
					alert ("Se pueden anular solamente Pedidos en estado impreso...");
				}
			}

			function eliminar_pedido(codpedido, estadof) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;		
				if (estadof==1) {
					if (confirm("Atencion va a proceder a eliminar un Pedido, desea continuar?")) {
						location.href="guardar_pedido.php?codpedido=" + codpedido + "&cadena_busqueda="+cadena_busqueda + "&accion=baja";				
					}
				} else {
					alert ("Se pueden eliminar solamente Pedidos en estado ingresado...");
				}
			}			

			//  =======================================
			//  Llamadas a ventanas con otros scrip PHP
			//  =======================================			
			function buscaclientes(){
				miPopup = window.open("ver_clientes.php","miwin","location=1,status=1,scrollbars=1,width=850,height=500");
				miPopup.focus();
			}
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("arut").value="";
				document.getElementById("nombre").value="";
				document.getElementById("numfactura").value="";	
				document.getElementById("numfacturaimpresa").value="";
				document.getElementById("cboEstados").value="0";
				document.getElementById("fechainicio").value="";
				document.getElementById("fechafin").value="";
				document.getElementById("arut").focus();
				buscar();
			}

			function hacer_cadena_busqueda() {
				var arut=document.getElementById("arut").value;
				var nombre=document.getElementById("nombre").value;
				var numfactura=document.getElementById("numfactura").value;			
				var cboEstados=document.getElementById("cboEstados").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				var numfacturaimpresa=document.getElementById("numfacturaimpresa").value;				
				var desdemenu=document.getElementById("desdemenu").value;				
				var cadena="";
				cadena="~"+arut+"~"+nombre+"~"+numfactura+"~"+cboEstados+"~"+fechainicio+"~"+fechafin+"~"+numfacturaimpresa+"~"+desdemenu+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
						
			function inicio() {
				document.getElementById("arut").focus();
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

			//  Valida codigo cliente
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getRut(e){
				var e=window.event || e;
				var letra = e.keyCode;
				
				if (letra==27) {
					document.getElementById("arut").value="";
					document.getElementById("nombre").value="";
					document.getElementById("numfactura").value="";		
					document.getElementById("numfacturaimpresa").value="";		
					document.getElementById("cboEstados").value="0";
					document.getElementById("fechainicio").value="";
					document.getElementById("fechafin").value="";
					document.getElementById("arut").focus();
				}
				else {
					codigo=document.getElementById("arut").value;
					if (codigo.length>=12 || letra==13) {
						if ( letra==13) {
							if (codigo.length==0) {
								nueva_factura();
							}
							if (codigo.length>0) {
								buscar();
							}
						}							
					}
					if (letra==113) {
						buscaclientes();
					}
				}	
			}
			
			function clienteydireccion(){
				var rut=document.getElementById("arut").value;
				miPopup = window.open("clienteydireccion.php?rut="+rut,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
						
			// Formatea el RUT 
			function val_rut(valrut) {
				if (valrut=="SI") { 
					rr=document.getElementById("arut").value;			
					var resultado=Rutdv(rr);
				}
			}			

			function facturar_guia() {
				var cadena_elegidos="";
				var cadena_busqueda="";
				cadena_elegidos=busca_elejidos("elegido");
				if (opciones==0)  {
					alert("Debe seleccionar las guias del mismo cliente que quiere facturar ...");
				} else {
					if (confirm("Va a facturar "+opciones+" guias de despacho. Desea continuar ? ...")) {
						window.location.href="facturar_guias.php?cadena_busqueda="+cadena_busqueda+"&cadena_elegidos="+cadena_elegidos;
					}
				}
			}			
			
			function busca_elejidos(check) {
				cadena="";
				existe=false;
				contador_check=0;
				opciones=0;
			
				// CUENTA CANTIDAD DE ELEJIDOS
				for (i=0;i<eval("document.formulario.elements.length");i++) {
					if (eval("document.formulario.elements[i].name=='"+check+"'")) {
						contador_check=contador_check+1;
						existe=true;				
					}				
				}
				
				if (existe) {
					if (contador_check==1) {
					//sólo hay un check, o sea, que no se forma un array con los checks y hay que 
					//evaluarlo independientemente
						if (eval("document.getElementById('"+check+"').checked")) {
							cadena=eval("document.getElementById('"+check+"').value+'~'");
							opciones=1;
						}
					} else {		
						for (i=0;i<eval("document.formulario.elements.length");i++) { 
							if (eval("(document.formulario.elements[i].checked)") && eval("(document.formulario.elements[i].name=='"+check+"')")) {
								cadena=cadena+eval("document.formulario.elements[i].value+'~'");
								opciones=opciones+1;
							}
						} 
					}
				}
				if (cadena=="") {
					return "";
				} else {
					cadena="~"+cadena;
					return cadena;
				}				
			}			
			
			function ver_factura(codfactura) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="../facturas_clientes/editar_factura.php?codfactura=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&llamada=verpedido" + "&desdeafuera=SI";
			}	
			
			function isNumber(e) {
				k = (document.all) ? e.keyCode : e.which;
				if (k==8 || k==0) return true;
				patron =/^[\s-\w]*$/;
				n = String.fromCharCode(k);
				return patron.test(n);
			}				

			//function imprimir(ncopias,codpedido) {
			//	miPopup = window.open("../fpdf/imprimir_ticket_pedido.php?codpedido="+codpedido+"&ncopias="+ncopias,"miwin","width=500,height=300,scrollbars=yes");			
			//}				
			
			function imprimir(codpedido) {
				//var codpedido=document.getElementById("codpedido").value;
				//        ESTA LINEA IMPRIME CON WINDOWS.PRINT
				//miPopup = window.open("../fpdf/imprimir_ticket_pedido.php?codpedido="+codpedido+"&ncopias="+ncopias,"miwin","width=10,height=10,scrollbars=yes");			
				//        ESTA LINEA IMPRIME CON PDF
				
				//miPopup = window.open("imprimir_ticket_pdf.php?codpedido="+codpedido,"frame_datos","width=0,height=0,scrollbars=yes");			
				miPopup = window.open("imprimir_ticket_pdf.php?codpedido="+codpedido,"miwin","width=1,height=1,scrollbars=yes");			
				location.href="index.php";				
			}		
			
			function imprimir_pedido(codpedido) {
				miPopup = window.open("../fpdf/imprime_cotizacion.php?codpedido="+codpedido,"miwin","width=800,height=600,scrollbars=yes");			
				location.href="index.php";				
			}			
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Pedidos</div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="2%">&nbsp;</td>
							<td width="15%"><?php echo $nombrerut; ?></td>
							<td width="35%">
								<input value="<? echo $arut?>" onKeyUp="getRut(event);" tabindex="2" class="cajaMediana" onChange="val_rut('<?php echo $valrut; ?>')" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<img src="../img/ver.png" width="16" height="16" onClick="buscaclientes()" title="Buscar cliente" onMouseOver="style.cursor=cursor"></td>
							<td width="5%">&nbsp;</td>
							<td width="11%">Estado</td>
							<td width="29%"><select id="cboEstados" name="cboEstados" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value="0" <?php if($cboEstados == "")  echo "selected"; ?>>Todos los estados</option>
							  <option value="1" <?php if($cboEstados == "1") echo "selected"; ?>>Ingresada</option>
							  <option value="2" <?php if($cboEstados == "2") echo "selected"; ?>>Facturada</option>
							  <option value="3" <?php if($cboEstados == "3") echo "selected"; ?>>Anulada</option>
							  <option value="4" <?php if($cboEstados == "4") echo "selected"; ?>>Impresa</option>
						    </select></td>
							<td width="3%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Nombre</td>
							<td><input onKeyPress="return isNumber(event);" id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Fecha de inicio</td>
							<td><input id="fechainicio" type="text" class="cajaPequena" name="fechainicio" maxlength="10" value="<? echo $fechainicio?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                              <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario">
                            <script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechainicio",
											ifFormat   : "%d/%m/%Y",
											button     : "Image1"
										}
									);
								</script></td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Folio de Ingreso</td>
							<td><input id="numfactura" type="text" class="cajaPequena" name="numfactura" maxlength="15" value="<? echo $numfactura?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Fecha de fin</td>
							<td><input id="fechafin" type="text" class="cajaPequena" name="fechafin" maxlength="10" value="<? echo $fechafin?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
                              <img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario"2>
                            <script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechafin",
											ifFormat   : "%d/%m/%Y",
											button     : "Image2"
										}
									);
							  </script></td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Numero de Pedido</td>
							<td>
								<input id="numfacturaimpresa" type="text" class="cajaPequena" name="numfacturaimpresa" maxlength="15" value="<? echo $numfacturaimpresa?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>						
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
					<!-- <img src="../img/generaguia.jpg" width="131" height="22" border="1" onClick="facturar_guia()" onMouseOver="style.cursor=cursor"> -->
					<!-- <img src="../img/nuevaocompra.jpg" width="126" height="22" border="1" onClick="nuevo_pedido()" onMouseOver="style.cursor=cursor"> -->					
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de Pedidos encontrados <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						</tr>
					</table>
				</div>
			  <input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
			  <input type="hidden" id="desdemenu" name="desdemenu" value="<?php echo $desdemenu ?>">
						
				<div id="cabecera" class="header">Nomina de Pedidos</div>	
				<div id="HeaderResultados">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
						<tr class="cabeceraTabla">
							<td width="3%">F</td>
							<td width="5%">PEDIDO</td>
							<td width="4%">GUIA</td>						
							<td width="4%">FAC</td>
							<td width="17%">CLIENTE</td>
							<td width="7%">FONO</td>
							<td width="18%">DIRECCION</td>							
							<td width="9%">USUARIO</td>
							<td width="6%">IMPORTE</td>
							<td width="6%">FECHA</td>
							<td width="6%">ESTADO</td>
							<td width="3%">&nbsp;</td>
							<td width="3%">&nbsp;</td>
							<td width="3%">&nbsp;</td>
							<!-- <td width="3%">&nbsp;</td> -->	
							<td width="3%">&nbsp;</td>	
						</tr>
					</table>					
				</div>		

				<div id="Resultados" style="overflow:auto" name="text">
				  <table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
						<?php	

						$contador=0;
						while($datos = $paging->fetchResultado()) { 
						
							$numguiaimpresa=$datos['numguiaimpresa'];
							if ($numguiaimpresa=="") { $numguiaimpresa=0; }
							
							$marcaestado=$datos['estado'];
							if ($marcaestado == 1) { $estado="Ingresada"; }
							if ($marcaestado == 2) { $estado="Facturada"; }
							if ($marcaestado == 3) { $estado="Anulada"; }
							if ($marcaestado == 4) { $estado="Impresa"; }			
							if ($marcaestado == 5) { $estado="Carga"; }	
				
							$dirtel=$datos['dirtelefono'];
							$direc=substr($datos['dir'],0,12);
							
							if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
							<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
								<td width="3%"><div  align="center"><input type="checkbox" name="elegido" id="elegido" value="<? echo $datos['codpedido']?>" style="border:0"></div></td>
								<td width="5%"><div align="center"><? echo $datos['codpedido']?></div></td>
								<td width="4%"><div align="center"><? echo $datos['numfacturaimpresa']?></div></td>
								<td width="4%"><div align="center"><a href="#" onClick="ver_factura(<?php echo $datos['codfactura']?>)" > <? if ($datos['codfactura']>0) { echo $datos['codfactura']; } else { echo ""; } ?> </a></div></td>
								<td width="17%"><div align="left"><? echo $datos['nom']?></div></td>
								<td width="7%"><div align="left"><? echo $dirtel?></div></td>
								<td width="18%"><div align="left"><? echo $direc ?></div></td>
								<td width="9%"><div align="left"><? echo $datos['username']?></div></td>
								<td width="6%"><div align="center"><? echo number_format($datos['totalfactura'],0,",",".")?></div></td>
								<td width="6%"><div align="center"><? echo implota($datos['fecha'])?></div></td>
								<td width="6%"><div align="center" background="#FFD9B3"><? echo $estado?></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/pdfv2.png" width="18" height="18" border="0" onClick="imprimir_pedido(<? echo $datos['codpedido']?>)" title="Imprime PDF"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/imprimir.png" width="16" height="16" border="0" onClick="imprimir(<? echo $datos['codpedido']?>)" title="Imprime Ticket"></a></div></td>
								<!-- <td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_pedido(<?php echo $datos['codpedido']?>,<? echo $datos['estado']?>)" title="Modificar Pedido"></a></div></td> -->
								<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_pedido(<?php echo $datos['codpedido']?>)" title="Ver Pedido"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_pedido(<?php echo $datos['codpedido']?>,<? echo $datos['estado']?>)" title="Eliminar Pedido"></a></div></td>
							</tr>				
							<?php $contador++;
						} ?>
					</table>
				</div>

		    <?php echo "<br><br>"; ?>
				<div class="navigation" >
					<?php echo $paging->fetchNavegacion(); ?>
				</div>
			
			</form>
			
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>

		</div>
	</body>
</html>
