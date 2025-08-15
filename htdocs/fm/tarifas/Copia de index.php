<?php
	include ("../navegador.php");
	include ("../conectar.php");
	require_once '../funciones/PHPPaging.lib.php';
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT    
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$codigotarifa=$array_cadena_busqueda[1];
		$nombret=$array_cadena_busqueda[2];
	} else {
		$nombret="";
		$codigotarifa="";
	}
	
	$where="1=1";
	if ($nombret <> "") { $where.=" AND nombretarifa like '%".$nombret."%'"; }
	if ($codigotarifa <> "") { $where.=" AND codtarifa='$codigotarifa%'"; }
	
	$busqueda =" SELECT * FROM tarifas ";
	$busqueda.=" WHERE borrado=0 and ".$where;
	$busqueda.=" ORDER BY nombretarifa ASC ";	

	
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
		<title>Tarifas</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/valrut.js"></script>		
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
			
			function nueva_tarifa() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_tarifa.php?cadena_busqueda="+cadena_busqueda + "&accion=nuevo";
			}
			
			function modificar_tarifa(codtarifa) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_tarifa.php?codtarifa=" + codtarifa + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
			}
					
			function ver_tarifa(codtarifa) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_tarifa.php?codtarifa=" + codtarifa + "&cadena_busqueda="+cadena_busqueda + "&accion=ver";
			}
			
			function eliminar_tarifa(codtarifa) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="guardar_tarifa.php?codtarifa=" + codtarifa + "&cadena_busqueda="+cadena_busqueda + "&accion=baja";
			}
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("nombret").value="";
				document.getElementById("codigotarifa").value="";			
				document.getElementById("codigotarifa").focus();
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombret=document.getElementById("nombret").value;
				var codigotarifa=document.getElementById("codigotarifa").value;			
				var cadena="~"+codigotarifa+"~"+nombret+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio() {
				document.getElementById("codigotarifa").focus();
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
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Tarifa</div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
						  <td width="2%">&nbsp;</td>
							<td width="12%">Codigo Tarifa</td>
							<td width="30%"><input id="codigotarifa" type="text" class="cajaPequena" name="codigotarifa" onChange="val_rut('<?php echo $valrut; ?>')" maxlength="20" value="<? echo $codigotarifa?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="4%">&nbsp;</td>
							<td width="12%"></td>
							<td width="31%"></td>
							<td width="1%">&nbsp;</td>
							<td width="8%" align="right"></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Nombre Tarifa</td>
							<td><input id="nombret" name="nombret" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombret?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td></td>
							<td></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonnuevocliente.jpg" width="130" height="22" border="1" onClick="nueva_tarifa()" onMouseOver="style.cursor=cursor" title="Ingresar Nuevo Cliente">
					</div>
				<div id="lineaResultado">
				  <table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Tarifas encontradas : <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						</tr>
					</table>
				</div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
				<div id="lineaResultadoDumy">
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>					
			</form>
			
			<div id="cabecera" class="header">Nomina de Tarifas</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="16%">CODIGO</td>
						<td width="50%">TARIFA</td>						
						<td width="25%">%</td>						
						<td width="3%">&nbsp;</td>			
						<td width="3%">&nbsp;</td>			
						<td width="3%">&nbsp;</td>			
					</tr>
				</table>					
            </div>		

			<div id="Resultados" style="overflow:auto" name="text">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
					<?php $contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="16%"><div align="center"><? echo $datos['codtarifa']?></div></td>
							<td class="aDerecha" width="50%"><div align="center"><? echo $datos['nombretarifa']?></div></td>
							<td class="aDerecha" width="25%"><div align="center"><? echo $datos['tarifa']?></div></td>							
							<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_tarifa(<?php echo $datos['codtarifa']?>)" title="Modificar Tarifa"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_tarifa(<?php echo $datos['codtarifa']?>)" title="Ver Tarifa"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_tarifa(<?php echo $datos['codtarifa']?>)" title="Eliminar Tarifa"></a></div></td>
						</tr>				
						<?php $contador++;
					} ?>
				</table>
			</div>

            <?php echo "<br><br>"; ?>
			<div class="navigation" >
				<?php echo $paging->fetchNavegacion(); ?>
			</div>

		</div>
	</body>
</html>
