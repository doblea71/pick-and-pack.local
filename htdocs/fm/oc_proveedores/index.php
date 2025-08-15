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
	} else {
		$arut="";
		$nombre="";
		$numfactura="";
		$cboEstados="";
		$fechainicio="";
		$fechafin="";
	}

	$where="1=1";
	if ($arut <> "") { $where.=" AND proveedores.nif='$arut'"; }
	if ($nombre <> "") { $where.=" AND proveedores.nombre like '%".$nombre."%'"; }
	if ($numfactura <> "") { $where.=" AND codoc='$numfactura'"; }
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

	$where.=" ORDER BY fecha DESC, codoc DESC";
	$busqueda =" SELECT codguia, codoc, proveedores.codproveedor as codproveedor, proveedores.nombre as nombre, proveedores.nif as arut, oc_albaranesp.fecha as fecha, totaloc, estado";
    $busqueda.=" FROM oc_albaranesp";
    $busqueda.=" LEFT JOIN proveedores ON oc_albaranesp.codproveedor=proveedores.codproveedor";
    $busqueda.=" WHERE oc_albaranesp.borrado=0 AND ".$where;
	
	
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
		<title>Ordenes de Compra Proveedores</title>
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
			function nueva_oc() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_oc.php?cadena_busqueda="+cadena_busqueda + "&llamada=nuevaoc";
			}			
			
			function ver_oc(codoc) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_oc.php?codoc=" + codoc + "&cadena_busqueda="+cadena_busqueda + "&llamada=veroc";
			}
			
			function modificar_oc(codoc, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				if (estado==1 || estado==3) {
					location.href="editar_oc.php?codoc=" + codoc + "&cadena_busqueda="+cadena_busqueda + "&llamada=modificaoc" + "&estado=" + estado;				
				} else {
					alert ("Se pueden modificar solamente Ordenes de Compra ingresadas o anuladas...");
				}
			}
			
			function anular_oc(codoc, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				if (estado==4) {				
					if (confirm("Atencion! va a anular una Orden de Compra, desea continuar?")) {
						miPopup = window.open("anular_oc.php?codoc=" + codoc + "&cadena_busqueda=" + cadena_busqueda + "&estado=" + estado,"frame_datos","width=700,height=80,scrollbars=yes");
					}
				} else {
					alert ("Se pueden anular solamente Ordenes de Compra en estado impresa...");
				}
			}

			function eliminar_oc(codoc, estadof) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;		
				if (estadof==1) {
					if (confirm("Atencion va a eliminar una Orden de Compra, desea continuar... ?")) {
						location.href="guardar_oc.php?codoc=" + codoc + "&accion=baja" + "&cadena_busqueda="+cadena_busqueda;
					}
				} else {
					alert ("Se pueden eliminar solamente Ordenes de Compra en estado ingresada...");
				}
			}		

			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function buscarproveedores(){
				miPopup = window.open("ver_proveedores.php","miwin","location=1,status=1,scrollbars=1,width=950,height=500");
				miPopup.focus();
			}			
			
			function limpiar() {
				document.getElementById("arut").value="";
				document.getElementById("nombre").value="";
				document.getElementById("numfactura").value="";	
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
				var cadena="";
				cadena="~"+arut+"~"+nombre+"~"+numfactura+"~"+cboEstados+"~"+fechainicio+"~"+fechafin+"~";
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
						buscarproveedores();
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

			function generar_guia() {
				var cadena_elegidos=busca_elejidos("elegido");
				var cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				if (opciones==0)  {
					alert("Debe seleccionar Ordenes de Compra del mismo proveedor para generar la guia ...");
				} else {
					miPopup = window.open("ventana_generar_guias_proveedores.php?cadena_busqueda="+cadena_busqueda+"&cadena_elegidos="+cadena_elegidos,"miwin","width=450,height=150,scrollbars=yes");			
				}
			}			
						
			function generar_oc() {
				miPopup = window.open("ventana_ordenes.php","miwin","width=300,height=350,scrollbars=yes");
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
						
			function ver_guia(codguia,codproveedor) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="../albaranes_proveedores/editar_guia.php?codalbaran=" + codguia + "&cadena_busqueda="+cadena_busqueda + "&llamada=verguia" + "&desdeafuera=SI" + "&codproveedor="+codproveedor;
			}			

			function isNumber(e) {
				k = (document.all) ? e.keyCode : e.which;
				if (k==8 || k==0) return true;
				patron =/^[\s-\w]*$/;
				n = String.fromCharCode(k);
				return patron.test(n);
			}				
						
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Ordenes de Compra Proveedores - <? echo "U:".$usuarionombre." G:".$usuariogrupo?></div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="2%">&nbsp;</td>
							<td width="15%"><?php echo $nombrerut; ?></td>
							<td width="35%">
								<input value="<? echo $arut?>" onKeyUp="getRut(event);" tabindex="2" onChange="val_rut('<?php echo $valrut; ?>')" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<img src="../img/ver.png" width="16" height="16" onClick="buscarproveedores()" title="Buscar cliente" onMouseOver="style.cursor=cursor"></td>
							<td width="5%">&nbsp;</td>
							<td width="11%">Estado</td>
							<td width="29%">
								<select id="cboEstados" name="cboEstados" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="0" <?php if($cboEstados == "")  echo "selected"; ?>>Todos los estados</option>
									<option value="1" <?php if($cboEstados == "1") echo "selected"; ?>>Ingresada</option>
									<option value="2" <?php if($cboEstados == "2") echo "selected"; ?>>Con Guia</option>
								</select>
							</td>
							<td width="3%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Nombre Proveedor</td>
							<td><input onkeypress="return isNumber(event);" id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Fecha de inicio</td>
							<td>
								<input id="fechainicio" type="text" class="cajaPequena" name="fechainicio" maxlength="10" value="<? echo $fechainicio?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario">
								<script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechainicio",
											ifFormat   : "%d/%m/%Y",
											button     : "Image1"
										}
									);
								</script>
							</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Numero de Orden</td>
							<td><input id="numfactura" type="text" class="cajaPequena" name="numfactura" maxlength="15" value="<? echo $numfactura?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Fecha de fin</td>
							<td>
								<input id="fechafin" type="text" class="cajaPequena" name="fechafin" maxlength="10" value="<? echo $fechafin?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
								<img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario"2>
								<script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechafin",
											ifFormat   : "%d/%m/%Y",
											button     : "Image2"
										}
									);
								</script>
							</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td></td>
							<td></td>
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
					<img src="../img/generaoc.jpg" width="131" height="22" border="1" onClick="generar_oc()" onMouseOver="style.cursor=cursor">
					<img src="../img/generaguia.jpg" width="131" height="22" border="1" onClick="generar_guia()" onMouseOver="style.cursor=cursor">
					<img src="../img/nuevaocompra.jpg" width="126" height="22" border="1" onClick="nueva_oc()" onMouseOver="style.cursor=cursor">					
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de Ordenes de Compra encontradas :<input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						</tr>
					</table>
				</div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
						
				<div id="cabecera" class="header">Nomina de Ordenes de Compra Proveedores</div>	
				<div id="HeaderResultados">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
						<tr class="cabeceraTabla">
							<td width="3%">G</td>
							<td width="8%">FECHA</td>						
							<td width="12%">ORDEN COMPRA</td>
							<td width="8%">GUIA</td>
							<td width="31%">PROVEEDOR</td>
							<td width="10%"><?php echo $nombrerut; ?></td>
							<td width="11%">IMPORTE</td>
							<td width="8%">ESTADO</td>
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
						
							$marcaestado=$datos['estado'];
							if ($marcaestado == 1) { $estado="Ingresada"; }
							if ($marcaestado == 2) { $estado="Con Guia"; }
							if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
							<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
								<td width="3%"><div  align="center"><input type="checkbox" name="elegido" id="elegido" value="<? echo $datos['codoc']?>" style="border:0"></div></td>
								<td width="8%"><div align="center"><? echo implota($datos['fecha'])?></div></td>
								<td width="12%"><div align="center"><? echo $datos['codoc']?></div></td>
								<td width="8%"><div align="center"><a href="#" onClick="ver_guia('<?php echo $datos['codguia']?>','<?php echo $datos['codproveedor']?>')" > <? echo $datos['codguia']?> </a></div></td>
								<td width="31%"><div align="left"><? echo $datos['nombre']?></div></td>
								<td width="10%"><div align="left"><? echo $datos['arut']?></div></td>
								<td width="11%"><div align="center"><? echo number_format($datos['totaloc'],0,",",".")?></div></td>
								<td width="8%"><div align="center" background="#FFD9B3"><? echo $estado?></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_oc('<?php echo $datos['codoc']?>',<? echo $datos['estado']?>)" title="Modificar Orden de Compra"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_oc('<?php echo $datos['codoc']?>')" title="Visualizar Orden de Compra"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_oc('<?php echo $datos['codoc']?>',<? echo $datos['estado']?>)" title="Eliminar Orden de Compra"></a></div></td>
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
