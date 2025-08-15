<?php
	include ("../conectar.php");
	require_once '../funciones/PHPPaging.lib.php';
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT    
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	$registro=$_GET["registro"];
	if ( isset($registro) ) { 
		$cadena_busqueda="~".$registro."~";	
	} 
	
	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$codcliente=$array_cadena_busqueda[1];
		$arut=$array_cadena_busqueda[2];
		
		if ($codcliente<>"") {
			$query_cliente =" SELECT * FROM clientes";
			$query_cliente.=" LEFT join paises ON clientes.codpais=paises.codpais";
			$query_cliente.=" WHERE clientes.codcliente='$codcliente' AND clientes.borrado=0";		
		} else {
			$query_cliente =" SELECT * FROM clientes";
			$query_cliente.=" LEFT join paises ON clientes.codpais=paises.codpais";
			$query_cliente.=" WHERE clientes.nif='$arut' AND clientes.borrado=0";		
		}
			
		$res_cliente=mysql_query($query_cliente);
		if (mysql_num_rows($res_cliente) > 0 ) {
			$nombre=mysql_result($res_cliente,0,"nombre");
			$arut=mysql_result($res_cliente,0,"nif");
			$cboPais=mysql_result($res_cliente,0,"codPais");
			$nombrepais=mysql_result($res_cliente,0,"nombrepais");
			$codcliente=mysql_result($res_cliente,0,"codcliente");
		} else {
			$nombre="";
			$arut="";
			$nombrepais="";		
			$codcliente="";	
		}
	} else {
		$codcliente="";
		$nombre="";
		$arut="";
		$nombrepais="";
	}	

	$where="1=1";
	if ($codcliente <> "") { $where.=" AND codcliente='$codcliente'"; }
	else { $where.=" AND codcliente=9999999 "; }
	$where.=" ORDER BY direccion ASC";
	
	$busqueda =" SELECT * FROM direcciones";
	$busqueda.=" LEFT join paises ON direcciones.dircodpais=paises.codpais";
	$busqueda.=" WHERE direcciones.borrado=0 AND ".$where;
	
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
		<title>Direcciones</title>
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
			
			function nueva_direccion() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				codcliente=document.getElementById("codcliente").value;				
				location.href="editar_direccion.php?cadena_busqueda=" + cadena_busqueda + "&accion=alta" + "&codcliente=" + codcliente;
			}
			
			function modificar_direccion(coddireccion) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;		
				codcliente=document.getElementById("codcliente").value;						
				location.href="editar_direccion.php?coddireccion=" + coddireccion + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar" + "&codcliente=" + codcliente;
			}
					
			function ver_direccion(coddireccion) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="ver_direccion.php?coddireccion=" + coddireccion + "&cadena_busqueda="+cadena_busqueda + "&accion=ver";
			}

			function eliminar_direccion(coddireccion) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="ver_direccion.php?coddireccion=" + coddireccion + "&cadena_busqueda="+cadena_busqueda + "&accion=eliminar";
			}
		
			function imprimir() {
				var codcliente=document.getElementById("codcliente").value;
				var cadena_busqueda=document.getElementById("cadena_busqueda").value;					
				window.open("../fpdf/imprime_direcciones.php?codcliente="+codcliente+"&cadena_busqueda="+cadena_busqueda);
			}
			
			//  =======================================
			//  Llamadas a ventanas con otros scrip PHP
			//  =======================================		
			function buscaclientes(){
				miPopup = window.open("ver_clientes.php","miwin","location=1,status=1,scrollbars=1,width=850,height=500");
				miPopup.focus();
			}
		
			function validarcliente(){
				var codigo=document.getElementById("codcliente").value;
				miPopup = window.open("comprobarcliente.php?codcliente="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
			}
			
			function excel() {
				var codcliente=document.getElementById("codcliente").value;
				var cadena_busqueda=document.getElementById("cadena_busqueda").value;					
				window.open("../excel/direcciones.php?codcliente="+codcliente+"&cadena_busqueda="+cadena_busqueda);
			} 	
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";			
				document.getElementById("nombrepais").value="";
				document.getElementById("codcliente").value="";				
				document.getElementById("cadena_busqueda").value="";					
				document.getElementById("arut").focus();
				buscar();
			}
			
			function hacer_cadena_busqueda() {
				var codcliente=document.getElementById("codcliente").value;
				var arut=document.getElementById("arut").value;
				var cadena="~"+codcliente+"~"+arut+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				location.href="index.php?cadena_busqueda=" + cadena_busqueda;
			}				
				
			function inicio() {
				document.getElementById("arut").focus();
			}			
			
			//  Valida codigo cliente
			function GetRut(e){
				var e=window.event || e;
				var letra = e.keyCode;
				
				if (letra==27) {
					limpiar();
				}
				else {
					codigo=document.getElementById("arut").value;
					if ( letra==13) {
						if (codigo.length==0) {
							nueva_direccion();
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
			
			function volver_clientes() {
				location.href="../clientes/index.php";
			}			
	
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Direcciones del Cliente</div>

			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>

						<tr>
						  <td><?php echo $nombrerut; ?></td>
						  <td><input id="arut" onchange="buscar();" type="text" onKeyUp="GetRut(event);" class="cajaPequena" NAME="arut" maxlength="20" value="<? echo $arut?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
					      <img src="../img/ver.png" width="16" height="16" onClick="buscaclientes()" title="Buscar Cliente" onMouseOver="style.cursor=cursor" ></td>
						  <td width="5%">&nbsp;</td>
						  <td width="5%">&nbsp;</td>
						  <td width="6%">&nbsp;</td>
						</tr>						
						<tr>
							<td>Nombre</td>
							<td><input readonly id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>

						<tr>
							<td width="21%">Pais del Cliente</td>
							<td width="68%"><input readonly id="nombrepais" name="nombrepais" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombrepais?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
					
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonnuevadireccion.jpg" width="130" height="22" border="1" onClick="nueva_direccion()" onMouseOver="style.cursor=cursor">
<!--					<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonexcel.jpg" width="79" height="22" border="1" onClick="excel()" onMouseOver="style.cursor=cursor">
-->					<img src="../img/botonvolverclientes.jpg" width="95" height="22" border="1" onClick="volver_clientes()" onMouseOver="style.cursor=cursor">
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de Direcciones encontradas <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						</tr>
					</table>
				</div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
				<input type="hidden" id="codcliente" name="codcliente" value="<?php echo $codcliente ?>">				
				<div id="lineaResultadoDumy">
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>					
			</form>
			
			<div id="cabecera" class="header">Direcciones del Clientes</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="24%">DIRECCION</td>
						<td width="15%">LOCALIDAD</td>						
						<td width="15%">CIUDAD</td>
						<td width="10%">PAIS</td>
						<td width="7%">TELEFONO</td>
						<td width="20%">MAIL</td>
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
					
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="24%"><div align="left"><? echo $datos['direccion']?></div></td>
							<td width="15%"><div align="left"><? echo substr($datos['dirlocalidad'],0,23)?></div></td>
							<td width="15%"><div align="left"><? echo substr($datos['dircodprovincia'],0,23)?></div></td>	
							<td width="10%"><? echo $datos['nombrepais']; ?></td>
							<td class="aDerecha" width="7%"><div align="center"><? echo $datos['dirtelefono']?></div></td>
							<td width="20%"><? echo $datos['diremail']?></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_direccion(<?php echo $datos['coddireccion']?>)" title="Modificar"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_direccion(<?php echo $datos['coddireccion']?>)" title="Visualizar"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_direccion(<?php echo $datos['coddireccion']?>)" title="Eliminar"></a></div></td>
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
