<?php

	include ("../navegador.php");	
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	require_once '../funciones/PHPPaging.lib.php'; 
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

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
		$cbodireccion=$array_cadena_busqueda[8];
	} else {
		$arut="";
		$nombre="";
		$numfactura="";
		$cboEstados="";
		$fechainicio="";
		$fechafin="";
		$numfacturaimpresa="";
		$cbodireccion=0;
	}

	$where="1=1";
	if ($arut <> "") { $where.=" AND clientes.nif='$arut'"; }
	if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
	if ($numfactura <> "") { $where.=" AND codalbaran='$numfactura'"; }
	if ($numfacturaimpresa <> "") { $where.=" AND numguiaimpresa='$numfacturaimpresa'"; }	
	if ($cboEstados > "0") { $where.=" AND estado='$cboEstados'"; }
	if ($cbodireccion > 0) { $where.=" AND coddir='$cbodireccion'"; }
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

	$where.=" ORDER BY fecha DESC, numguiaimpresa DESC, codalbaran DESC";
	$busqueda =" SELECT numguiaimpresa, direcciones.direccion as direccion, codfactura, codalbaran, clientes.nombre as nombre,";
	$busqueda.=" clientes.nif as arut, albaranes.fecha as fecha, totalalbaran, estado, albaranes.tipoguia as tipoguia";
    $busqueda.=" FROM albaranes";
    $busqueda.=" LEFT JOIN clientes ON albaranes.codcliente=clientes.codcliente";
    $busqueda.=" LEFT JOIN direcciones ON albaranes.coddir=direcciones.coddireccion";
    $busqueda.=" WHERE albaranes.borrado=0 AND albaranes.estado<>5 AND ".$where;
	
	$busca_numf =" SELECT * FROM numeroguias ORDER BY guia DESC";
	$res_cat=mysql_query($busca_numf);
	if (mysql_num_rows($res_cat)>0) {
		$num_factura=mysql_result($res_cat,0,"guia");
	}	
	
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
		<title>Guias de Despacho Clientes</title>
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
			function nueva_guia() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				//location.href="editar_guia.php?cadena_busqueda="+cadena_busqueda + "&llamada=nuevaguia";
				location.href="../crea_documento/index.php?llamada=nuevaventa&lecturacampo=2";				
			}			
			
			function ver_guia(codalbaran) {
				cadena_busqueda=hacer_cadena_busqueda();	
				document.getElementById("cadena_busqueda").value=cadena_busqueda;			
				location.href="editar_guia.php?codalbaran=" + codalbaran + "&cadena_busqueda="+cadena_busqueda + "&llamada=verguia";
			}
			
			function modificar_guia(codalbaran, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				if (estado==1 ) {
					//location.href="editar_guia.php?codalbaran=" + codalbaran + "&cadena_busqueda="+cadena_busqueda + "&llamada=modificaguia" + "&estado=" + estado;				
					location.href="../crea_documento/index.php?cpedidoi="+codalbaran+"&llamada=pedido&lecturacampo=2";				
				} else {
					alert ("Se pueden modificar solamente guias ingresadas o anuladas...");
				}
			}
			
			function anular_guia(codfactura, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				if (estado==4) {				
					if (confirm("Atencion! va a anular una Guia de Despacho, desea continuar?")) {
						miPopup = window.open("anular_guia.php?codfactura=" + codfactura + "&cadena_busqueda=" + cadena_busqueda + "&estado=" + estado,"frame_datos","width=700,height=80,scrollbars=yes");
					}
				} else {
					alert ("Se pueden anular solamente Guias en estado impresa...");
				}
			}

			function eliminar_guia(codfactura, estadof) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;		
				if (estadof==1) {
					if (confirm("Atencion va a proceder a la eliminacion de una Guia de Despacho. Desea continuar?")) {
						location.href="guardar_guia.php?codalbaran=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&accion=baja";				
					}
				} else {
					alert ("Se pueden eliminar solamente Guias de Despacho en estado ingresada...");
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
				document.getElementById("cbodireccion").value="0";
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
				var cbodireccion=document.getElementById("cbodireccion").value;				
				var cadena="";
				cadena="~"+arut+"~"+nombre+"~"+numfactura+"~"+cboEstados+"~"+fechainicio+"~"+fechafin+"~"+numfacturaimpresa+"~"+cbodireccion+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
						
			function inicio() {
				document.getElementById("arut").focus();
				if ( document.getElementById("arut").value!="" ) {
					clienteydireccion();
				}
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
								//buscar();
								clienteydireccion();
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
//						miPopup = window.open("facturar_guias.php?cadena_busqueda="+cadena_busqueda+"&cadena_elegidos="+cadena_elegidos,"frame_datos","width=700,height=80,scrollbars=yes");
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
				location.href="../facturas_clientes/editar_factura.php?codfactura=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&llamada=verfactura" + "&desdeafuera=SI";
			}	
			
			function isNumber(e) {
				k = (document.all) ? e.keyCode : e.which;
				if (k==8 || k==0) return true;
				patron =/^[\s-\w]*$/;
				n = String.fromCharCode(k);
				return patron.test(n);
			}				
			
			function imprimir( codalbaran, layout ) {
				nombreprograma="../fpdf/"+layout+".php?codalbaran=";
				window.open(nombreprograma+codalbaran+"&numera=SI");
			}				
			
			function cambia_numeracion() {
				numero=document.getElementById("numero_factura").value;
				miPopup = window.open("cambia_numeroguia.php?numero="+numero,"frame_datos","width=0,height=0,scrollbars=yes");			
			}				
						
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Guia de Despacho</div>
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
							<td width="11%">Direccion</td>
							<td width="29%"><select id="cbodireccion" name="cbodireccion" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value="0" <?php if($cbodireccion == "")  echo "selected"; ?>>Seleccione ...</option>
						    </select></td>
							<td width="3%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Nombre</td>
							<td><input onKeyPress="return isNumber(event);" id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Estado</td>
							<td><select id="cboEstados" name="cboEstados" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value="0" <?php if($cboEstados == "")  echo "selected"; ?>>Todos los estados</option>
							  <option value="1" <?php if($cboEstados == "1") echo "selected"; ?>>Ingresada</option>
							  <option value="2" <?php if($cboEstados == "2") echo "selected"; ?>>Facturada</option>
							  <option value="3" <?php if($cboEstados == "3") echo "selected"; ?>>Anulada</option>
							  <option value="4" <?php if($cboEstados == "4") echo "selected"; ?>>Impresa</option>
						    </select></td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Folio de Ingreso</td>
							<td><input id="numfactura" type="text" class="cajaPequena" name="numfactura" maxlength="15" value="<? echo $numfactura?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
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
							<td>Numero de Guia</td>
							<td>
								<input id="numfacturaimpresa" type="text" class="cajaPequena" name="numfacturaimpresa" maxlength="15" value="<? echo $numfacturaimpresa?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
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
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonfacturaralbaranes.jpg" width="131" height="22" border="1" onClick="facturar_guia()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonnuevoalbaran.jpg" width="106" height="22" border="1" onClick="nueva_guia()" onMouseOver="style.cursor=cursor">					
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="28%" align="left">Numero de Guias encontradas <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>">
							</td>
						
							<td>
								Ultima guia : 
								<input id="numero_factura" value="<? echo $num_factura;?>" type="text" class="cajaPequena" name="numero_factura" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<input type="button" id="cambia_num_fac" width="100" height="22" value="Cambia numero guia" onClick="cambia_numeracion();" onMouseOver="style.cursor=cursor" />
							</td>						
					
						</tr>
					</table>
				</div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
				<div id="cabecera" class="header">Nomina de Guias de Despacho  </div>	
				<div id="HeaderResultados">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
						<tr class="cabeceraTabla">
							<td width="4%">F</td>
							<td width="5%">FOLIO</td>
							<td width="5%">GUIA</td>						
							<td width="5%">FAC</td>
							<td width="22%">CLIENTE</td>
							<td width="10%">DIRECCION</td>							
							<td width="9%"><?php echo $nombrerut; ?></td>
							<td width="9%">IMPORTE</td>
							<td width="8%">FECHA</td>
							<td width="8%">ESTADO</td>
							<td width="3%">&nbsp;</td>
							<td width="3%">&nbsp;</td>
							<td width="3%">&nbsp;</td>
							<td width="3%">&nbsp;</td>	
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
							if ($marcaestado == 6) { $estado="Aprobada"; }	
							if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
							<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
								<td width="4%"><div  align="center"><input type="checkbox" name="elegido" id="elegido" value="<? echo $datos['codalbaran']?>" style="border:0"></div></td>
								<td width="5%"><div align="center"><? echo $datos['codalbaran']?></div></td>
								<td width="5%"><div align="center"><? echo $datos['numguiaimpresa']?></div></td>
								<td width="5%"><div align="center"><a href="#" onClick="ver_factura(<?php echo $datos['codfactura']?>)" > <? if ($datos['codfactura']>0) { echo $datos['codfactura']; } else { echo ""; } ?> </a></div></td>
								<td width="22%"><div align="left"><? echo $datos['nombre']?></div></td>
								<td width="10%"><div align="left"><? echo substr($datos['direccion'],0,11)?></div></td>
								<td width="9%"><div align="left"><? echo $datos['arut']?></div></td>
								<td width="9%"><div align="center"><? echo number_format($datos['totalalbaran'],0,",",".")?></div></td>
								<td width="8%"><div align="center"><? echo implota($datos['fecha'])?></div></td>
								<td width="8%"><div align="center"><? echo $estado?></div></td>
								<td width="3%"><div align="center"><a href="#">
								<img src="../img/imprimir.jpg" width="16" height="16" border="0" onClick="imprimir(<? echo $datos['codalbaran']?>, '<? echo $layoutguia?>')" onMouseOver="style.cursor=cursor" title="Imprimir Guia de despacho">
								<td width="3%"><div align="center"><a href="#"><img src="../img/error2.png" width="16" height="16" border="0" onClick="anular_guia(<?php echo $datos['codalbaran']?>,<? echo $datos['estado']?>)" title="Anular Guia de despacho"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_guia(<?php echo $datos['codalbaran']?>,<? echo $datos['estado']?>)" title="Modificar Guia de despacho"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_guia(<?php echo $datos['codalbaran']?>)" title="Visualizar Guia de despacho"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_guia(<?php echo $datos['codalbaran']?>,<? echo $datos['estado']?>)" title="Eliminar Guia de despacho"></a></div></td>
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
