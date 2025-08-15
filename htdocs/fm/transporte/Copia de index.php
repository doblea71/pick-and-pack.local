<?php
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
		$codtransporte=$array_cadena_busqueda[1];
		$nombre=$array_cadena_busqueda[2];
		$contactot=$array_cadena_busqueda[3];
	} else {
		$codtransporte="";
		$nombre="";
		$contactot="";
	}
	
	$where="1=1";
	if ($codtransporte <> "") { $where.=" AND codtransporte='$codtransporte'"; }
	if ($nombre <> "") { $where.=" AND nombre like '%".$nombre."%'"; }
	if ($contactot <> "") { $where.=" AND contactot like '%".$contactot."%'"; }
	
	$where.=" ORDER BY nombre ASC";
	$busqueda="SELECT * FROM transporte WHERE borrado=0 AND ".$where;
	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina(15);
		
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
			
			function nuevo_transporte() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_transporte.php?cadena_busqueda="+cadena_busqueda + "&accion=alta";
			}
			
			function modificar_transporte(codtransporte) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_transporte.php?codtransporte=" + codtransporte + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
			}
					
			function ver_transporte(codtransporte) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="ver_transporte.php?codtransporte=" + codtransporte + "&cadena_busqueda="+cadena_busqueda + "&accion=ver";
			}

			function eliminar_transporte(codtransporte) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="ver_transporte.php?codtransporte=" + codtransporte + "&cadena_busqueda="+cadena_busqueda + "&accion=eliminar";
			}
		
			function imprimir() {
				var codtransporte=document.getElementById("codtransporte").value;
				var nombre=document.getElementById("nombre").value;
				var contactot=document.getElementById("contactot").value;			
				window.open("../fpdf/transportes.php");
			}

			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("codtransporte").value="";
				document.getElementById("nombre").value="";
				document.getElementById("contactot").value="";			
				document.getElementById("codtransporte").focus();
				buscar();	
			}

			function hacer_cadena_busqueda() {
				var codtransporte=document.getElementById("codtransporte").value;
				var nombre=document.getElementById("nombre").value;
				var contactot=document.getElementById("contactot").value;			
				var cadena="~"+codtransporte+"~"+nombre+"~"+contactot+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio() {
				document.getElementById("codtransporte").focus();
			}			
			
			//  Valida codigo cliente
			function LeeCodPro(e){
				var e=window.event || e;
				var letra = e.keyCode;
				
				if (letra==27) {
					// limpiaheader();
					document.getElementById("codtransporte").value="";
					document.getElementById("codtransporte").focus();
				}
				else {
					codigo=document.getElementById("codtransporte").value;
					if ( letra==13) {
						if (codigo.length==0) {
							nuevo_proveedor();
						}
						if (codigo.length>0) {
							buscar();
						}
					}	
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
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Transportes</div>

			<form id="form_busqueda" name="form_busqueda" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="16%">Codigo de Transporte</td>
							<td width="68%">
							  <input id="codtransporte" onKeyUp="LeeCodPro(event);" type="text" class="cajaPequena" NAME="codtransporte" maxlength="10" value="<? echo $codtransporte?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  >  
							</td>
							<td width="5%">&nbsp;</td>
							<td width="5%">&nbsp;</td>
							<td width="6%" align="right"></td>
						</tr>
						<tr>
							<td>Nombre Transporte</td>
							<td><input id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>						
						<tr>
						  <td>Nombre Contacto</td>
						  <td><input id="contactot" type="text" class="cajaGrande" NAME="contactot" maxlength="45" value="<? echo $contactot?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						</tr>						
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonnuevoproveedor.jpg" width="130" height="22" border="1" onClick="nuevo_transporte()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir()" onMouseOver="style.cursor=cursor">
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de Transportes encontrados <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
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
			
			<div id="cabecera" class="header">Nomina de Transportes</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="5%">COD</td>
						<td width="25%">NOMBRE TRANSPORTE</td>
						<td width="25%">PERSONA DE CONTACTO</td>
						<td width="10%">TELEFONO</td>
						<td width="20%">MAIL</td>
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

							<td width="5%"><div align="center"><? echo $datos['codtransporte']?></div></td>
							<td width="25%"><div align="center"><? echo $datos['nombre']?></div></td>
							<td width="25%"><? echo $datos['contactot']?></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo $datos['fono']?></div></td>
							<td class="aDerecha" width="20%"><div align="center"><? echo $datos['emailt']?></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_transporte(<?php echo $datos['codtransporte']?>)" title="Modificar"></a></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_transporte(<?php echo $datos['codtransporte']?>)" title="Visualizar"></a></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_transporte(<?php echo $datos['codtransporte']?>)" title="Eliminar"></a></div></td>
						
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
