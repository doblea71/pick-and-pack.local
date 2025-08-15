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
		$desde=$array_cadena_busqueda[1];
		$hasta=$array_cadena_busqueda[2];
	} else {
		$desde="";
		$hasta="";
	}
	
	$where="Where 1=1";
	if ($desde <> "") { $where.=" AND rangoini<='$desde'"; }
	if ($hasta <> "") { $where.=" AND rangofin>='$hasta'"; }

	$busqueda="SELECT * FROM multiplos ".$where;
	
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
		<title>Proveedores</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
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
			
			function nuevo_multiplo() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar.php?cadena_busqueda="+cadena_busqueda + "&accion=nuevo";
			}
			
			function modificar_multiplo(codmultiplo) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar.php?codmultiplo=" + codmultiplo + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
			}
					
			function ver_multiplo(codmultiplo) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar.php?codmultiplo=" + codmultiplo + "&cadena_busqueda=" + cadena_busqueda + "&accion=ver";
			}

			function eliminar_multiplo(codmultiplo) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="guardar.php?codmultiplo=" + codmultiplo + "&cadena_busqueda=" + cadena_busqueda + "&accion=baja";
			}
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("hasta").value="";
				document.getElementById("desde").value="";			
				buscar();
			}

			function hacer_cadena_busqueda() {
				var hasta=document.getElementById("hasta").value;
				var desde=document.getElementById("desde").value;			
				var cadena="~"+desde+"~"+hasta+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio() {
				document.getElementById("desde").focus();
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
			<div id="titulobusqueda" class="header">Multiplos de Productos para Ordenes de Compra</div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="3%">&nbsp;</td>
							<td width="11%">Desde</td>
							<td width="33%">
								<input id="desde" type="text" class="cajaPequena" NAME="desde" maxlength="13" value="<? echo $desde?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
							<td width="7%">&nbsp;</td>
							<td width="12%"></td>
							<td width="24%"></td>
							<td width="7%">&nbsp;</td>
					    </tr>						
						<tr>
						  <td>&nbsp;</td>
							<td>Hasta</td>
							<td><input id="hasta" name="hasta" type="text" class="cajaPequena" maxlength="45" value="<? echo $hasta?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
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
					<img src="../img/botonnuevoproveedor.jpg" width="130" height="22" border="1" onClick="nuevo_multiplo()" onMouseOver="style.cursor=cursor">
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Registros encontrados :<input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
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
			
			<div id="cabecera" class="header">Multiplos Definidos</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="35%">Desde</td>
						<td width="35%">Hasta</td>
						<td width="15%">Multiplo</td>
						<td width="5%">&nbsp;</td>
						<td width="5%">&nbsp;</td>
						<td width="5%">&nbsp;</td>				
					</tr>
				</table>					
            </div>		

			<div id="Resultados" style="overflow:auto" name="text">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table2">
					<?php	
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
					
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >

							<td width="35%"><div align="center"><? echo $datos['rangoini']?></div></td>
							<td class="aDerecha" width="35%"><div align="center"><? echo $datos['rangofin']?></div></td>
							<td width="15%"><div align="center"><? echo $datos['multiplo']?></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_multiplo(<?php echo $datos['codmultiplo']?>)" title="Modificar"></a></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_multiplo(<?php echo $datos['codmultiplo']?>)" title="Visualizar"></a></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_multiplo(<?php echo $datos['codmultiplo']?>)" title="Eliminar"></a></div></td>
						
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
