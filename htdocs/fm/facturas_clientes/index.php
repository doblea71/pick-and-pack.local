<?php

	//include ("../usuarioj.php");
	include ("../navegador.php");
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	require_once '../funciones/PHPPaging.lib.php'; 
	//include ("../funciones/limpiamov.php"); 
	include ("../funciones/trae_parametros.php");	
	
	$uj=$_GET["uj"];
	if (isset($uj)) { 
		include ( "../usj.php" );
	}	
	
	$result=param( 'facturahtml', 'estado' );
	if ( $result==false ) {
		$formatofactura='HTML';			
	}	
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$parametro=$_GET["parametro"];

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
	} else {
		$arut="";
		$nombre="";
		$numfactura="";
		$cboEstados="";
		$fechainicio="";
		$fechafin="";
		$numfacturaimpresa="";
	}

	if ( file_exists ("../boleta.txt") ) { 
		$where="facturas.observacion<>'boleta' ";
	} else {
		$where="1=1 ";
	}
	if ($arut <> "") { $where.=" AND clientes.nif='$arut'"; }
	if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
	if ($numfactura <> "") { $where.=" AND codfactura='$numfactura'"; }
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

	$where.=" ORDER BY fecha DESC, codfactura DESC";
	$busqueda =" SELECT numfacturaimpresa, codfactura, clientes.nombre as nombre, clientes.nif as arut, facturas.fecha as fecha,totalfactura,estado,vendedores.nombre as nombrevendedor";
    $busqueda.=" FROM facturas";
    $busqueda.=" LEFT JOIN clientes ON facturas.codcliente=clientes.codcliente";
    $busqueda.=" LEFT JOIN vendedores ON facturas.codvendedor=vendedores.codvendedor";
    $busqueda.=" WHERE facturas.borrado=0 AND ".$where;
	
	$busca_numf =" SELECT * FROM numerofacturas ORDER BY factura DESC";
	$res_cat=mysql_query($busca_numf);
	if (mysql_num_rows($res_cat)>0) {
		$num_factura=mysql_result($res_cat,0,"factura");
	}
	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina(9);
		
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
		<title>Facturas</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut2.js"></script>		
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
			function nueva_factura() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_factura.php?cadena_busqueda="+cadena_busqueda + "&llamada=nuevafactura";
			}			
			
			function ver_factura(codfactura) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_factura.php?codfactura=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&llamada=verfactura";
			}
			
			//function modificar_factura(codfactura, estado) {
			//	cadena_busqueda=document.getElementById("cadena_busqueda").value;				
			//	if (estado==1 || estado==3) {
			//		location.href="editar_factura.php?codfactura=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&llamada=modificafactura" + "&estado=" + estado;				
			//	} else {
			//		alert ("Se pueden modificar solamente facturas ingresadas o anuladas...");
			//	}
			//}
			
			function modificar_factura(codfactura, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_factura.php?codfactura=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&llamada=modificafactura" + "&estado=" + estado;				
			}
			
			function anular_factura(codfactura, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				if (estado==4) {				
					if (confirm("Atencion! va a anular una factura, desea continuar?")) {
						miPopup = window.open("anular_factura.php?codfactura=" + codfactura + "&cadena_busqueda=" + cadena_busqueda + "&estado=" + estado,"frame_datos","width=700,height=80,scrollbars=yes");
					}
				} else {
					alert ("Se pueden anular solamente facturas imprimidas...");
				}
			}
			
			function estadofactura( codfactura ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;		
				miPopup = window.open( "estado_factura.php?codfactura=" + codfactura + "&cadena_busqueda=" + cadena_busqueda, "miwin","width=450,height=190,scrollbars=yes" );
			}

			function eliminar_factura(codfactura, estadof) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;		
				if (estadof==1) {
					if (confirm("Atencion va a proceder a la eliminacion de una factura. Desea continuar?")) {
						location.href="guardar_factura.php?codfactura=" + codfactura + "&cadena_busqueda=" + cadena_busqueda + "&accion=baja";
					}
				} else {
					alert ("Se pueden eliminar solamente facturas en estado ingresada...");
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
				var cadena="";
				cadena="~"+arut+"~"+nombre+"~"+numfactura+"~"+cboEstados+"~"+fechainicio+"~"+fechafin+"~"+numfacturaimpresa+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
						
			function inicio(parametro) {
				document.getElementById("arut").focus();
				if (parametro=="venta") {
					ventanaX = 1024;
					ventanaY = 700; 
					self.resizeTo(ventanaX,ventanaY);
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
								buscar();
							}
						}							
					}
					if (letra==113) {
						buscaclientes();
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
			
			function isNumber(e) {
				k = (document.all) ? e.keyCode : e.which;
				if (k==8 || k==0) return true;
				patron =/^[\s-\w]*$/;
				n = String.fromCharCode(k);
				return patron.test(n);
			}			

			function imprimir2( formatofactura, codfactura, layout, numera) {
				if ( formatofactura=='HTML' ) {
					miPopup = window.open( "../fpdf/imprime_factura_html.php?codfactura="+codfactura,"miwin","width=0,height=0,scrollbars=yes");			
				} else {
					nombreprograma="../fpdf/"+layout+".php?codfactura=";
					window.open(nombreprograma+codfactura+"&numera="+numera);
					//miPopup = window.open(nombreprograma+codfactura+"&numera="+numera,"frame_datos","width=0,height=0,scrollbars=yes");			
				}
			}
			
			function cambia_numeracion() {
				numero=document.getElementById("numero_factura").value;
				miPopup = window.open("cambia_numerofactura.php?numero="+numero,"frame_datos","width=0,height=0,scrollbars=yes");			
			}			
						
		</script>
	</head>
	<body onLoad="inicio('<? echo $parametro ?>')">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Factura Clientes - <? echo "U:".$usuarionombre." G:".$usuariogrupo?></div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>

						<tr>
							<td width="2%">&nbsp;</td>
							<td width="15%"><?php echo $nombrerut; ?></td>
							<td width="35%"><input value="<? echo $arut?>" onKeyUp="getRut(event);" tabindex="2" onChange="val_rut('<?php echo $valrut; ?>')" name="arut" type="text" id="arut" size="20" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							<img src="../img/ver.png" width="16" height="16" onClick="buscaclientes()" title="Buscar cliente" onMouseOver="style.cursor=cursor"></td>
							<td width="5%">&nbsp;</td>
							<td width="11%">Estado</td>
							<td width="29%"><select id="cboEstados" name="cboEstados" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						    <option value="0" <?php if($cboEstados == "")  echo "selected"; ?>>Todos los estados</option>
						    <option value="1" <?php if($cboEstados == "1") echo "selected"; ?>>Ingresada</option>
						    <option value="2" <?php if($cboEstados == "2") echo "selected"; ?>>Pagada</option>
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
							<td>Numero de Factura</td>
							<td><input id="numfacturaimpresa" type="text" class="cajaPequena" name="numfacturaimpresa" maxlength="15" value="<? echo $numfacturaimpresa?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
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
					<img src="../img/botonnuevafactura.jpg" width="106" height="22" border="1" onClick="nueva_factura()" onMouseOver="style.cursor=cursor">					
				</div>
				<div id="lineaResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="28%" align="left">Numero de facturas encontradas :<input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
									
							<td>
								Ultima factura : 
								<input id="numero_factura" value="<? echo $num_factura;?>" type="text" class="cajaPequena" name="numero_factura" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<input type="button" id="cambia_num_fac" width="100" height="22" value="Cambia numero factura" onClick="cambia_numeracion();" onMouseOver="style.cursor=cursor" />
							</td>	
							
						</tr>
					</table>
				</div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
			</form>			
			<div id="cabecera" class="header">Nomina de Facturas Clientes </div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="6%">FOLIO</td>
						<td width="6%">FAC</td>						
						<td width="24%">CLIENTE</td>
						<td width="8%"><?php echo $nombrerut; ?></td>
						<td width="14%">VENDEDOR</td>
						<td width="8%">IMPORTE</td>
						<td width="8%">FECHA</td>
						<td width="8%">ESTADO</td>
						<td width="3%">&nbsp;</td>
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
					
						$marcaestado=$datos['estado'];
						if ($marcaestado == 1) { $estado="Ingresada"; }
						if ($marcaestado == 2) { $estado="Pagada"; }
						if ($marcaestado == 3) { $estado="Anulada"; }
						if ($marcaestado == 4) { $estado="Impresa"; }						
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="6%"><div align="center"><? echo $datos['codfactura']?></div></td>
							<td width="6%"><div align="center"><? echo $datos['numfacturaimpresa']?></div></td>
							<td width="24%"><div align="left"><? echo $datos['nombre']?></div></td>
							<td width="8%"><div align="left"><? echo $datos['arut']?></div></td>
							<td width="14%"><div align="left"><? echo substr($datos['nombrevendedor'],0,22)?></div></td>								
							<td width="8%"><div align="center"><? echo number_format($datos['totalfactura'],0,",",".") ?></div></td>
							<td width="8%"><div align="center"><? echo implota($datos['fecha'])?></div></td>
							<td width="8%"><div align="center" background="#FFD9B3"><? echo $estado?></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/restaurar.png" width="16" height="16" border="0" onClick="estadofactura(<?php echo $datos['codfactura']?>)" title="Cambia estado Factura"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/error2.png" width="16" height="16" border="0" onClick="anular_factura(<?php echo $datos['codfactura']?>,<? echo $datos['estado']?>)" title="Anular Factura"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/imprimir.png" width="16" height="16" border="0" onClick="imprimir2( '<? echo $formatofactura?>', <? echo $datos['codfactura']?>, '<? echo $layoutfactura?>', 'SI')" onMouseOver="style.cursor=cursor" title="Imprimir factura" ></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_factura(<?php echo $datos['codfactura']?>,<? echo $datos['estado']?>)" title="Modificar Factura"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_factura(<?php echo $datos['codfactura']?>)" title="Visualizar Factura"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_factura(<?php echo $datos['codfactura']?>,<? echo $datos['estado']?>)" title="Eliminar Factura"></a></div></td>
						</tr>				
						<?php $contador++;
					} ?>
				</table>
			</div>

            <?php echo "<br><br>"; ?>
			<div class="navigation" >
				<?php echo $paging->fetchNavegacion(); ?>
			</div>
			
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>

		</div>
	</body>
</html>
