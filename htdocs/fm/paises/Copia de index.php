<?php
	include ("../conectar.php");
	require_once '../funciones/PHPPaging.lib.php';

	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$codpais=$array_cadena_busqueda[1];
		$nombre=$array_cadena_busqueda[2];
	} else {
		$codpais="";
		$nombre="";
	}

	$where="1=1";
	if ($codpais <> "") { $where.=" AND codpais='$codpais'"; }
	if ($nombre <> "") { $where.=" AND nombrepais like '%".$nombre."%'"; }
	$where.=" ORDER BY nombrepais ASC";
	$busqueda="SELECT * FROM paises WHERE borrado=0 AND ".$where;
	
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
		<title>Paises</title>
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
			
			function ver_pais(codpais) { 
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				location.href="ver_pais.php?codpais=" + codpais + "&cadena_busqueda=" + cadena_busqueda;
			}
				
			function modificar_pais(codpais) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				location.href="modificar_pais.php?codpais=" + codpais+"&cadena_busqueda="+cadena_busqueda;
			}
				
			function eliminar_pais(codpais) { 
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="eliminar_pais.php?codpais=" + codpais+"&cadena_busqueda="+cadena_busqueda;
			}

			function nuevo_pais() { 
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="nuevo_pais.php?cadena_busqueda=" + cadena_busqueda;
			}
			
			function imprimir() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				var codpais=document.getElementById("codpais").value;
				var nombre=document.getElementById("nombre").value;
				window.open("../fpdf/paises.php?codpais="+codpais+"&nombre="+nombre+"&cadena_busqueda="+cadena_busqueda);
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				var codpais=document.getElementById("codpais").value;
				var nombre=document.getElementById("nombre").value;
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}
			
			function hacer_cadena_busqueda() {
				var codpais=document.getElementById("codpais").value;
				var nombre=document.getElementById("nombre").value;
				cadena_busqueda="~"+codpais+"~"+nombre+"~";
				return cadena_busqueda;
			}			

			function limpiar_busqueda() {
				document.getElementById("codpais").value="";
				document.getElementById("nombre").value="";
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
	<body>
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Pais</div>

			<form id="form_busqueda" name="form_busqueda" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="16%">C&oacute;digo de Pais</td>
							<td width="68%"><input id="codpais" type="text" class="cajaPequena" NAME="codpais" maxlength="3" value="<? echo $codpais?>"></td>
							<td width="16%"></td>
						</tr>
						<tr>
							<td>Nombre del Pais</td>
							<td><input id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="50" value="<? echo $nombre?>"></td>
						</tr>
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar_busqueda()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonpais.jpg" width="118" height="22" border="1" onClick="nuevo_pais()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir()" onMouseOver="style.cursor=cursor">																	
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de paises encontrados <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						</tr>
					</table>
				</div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
			</form>
			
			<div id="cabecera" class="header">Nomina de Paises  </div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="24%">CODIGO PAIS</td>
						<td width="52%">NOMBRE PAIS</td>
						<td width="8%"></td>
						<td width="8%"></td>
						<td width="8%"></td>
					</tr>
				</table>					
            </div>		

			<div id="Resultados" style="overflow:auto" name="text">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
					<?php	
					// Imprimimos los resultados, para esto creamos un ciclo while
					// Similar a while($datos = mysql_fetch_array($sql))
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="24%"><div align="center"><? echo $datos['codpais']?></div></td>
							<td width="52%"><div align="center"><? echo $datos['nombrepais']?></div></td>
							<td width="8%"><div align="center"><a href="#">
								<img src="../img/modificar.png" onClick="modificar_pais(<?php echo $datos['codpais']?>)" width="16" height="16" border="0" title="Modificar"></a></div>
							</td>
							<td width="8%"><div align="center"><a href="#">
								<img src="../img/ver.png" onClick="ver_pais(<?php echo $datos['codpais']?>)" width="16" height="16" border="0"  title="Visualizar"></a></div>
							</td>
							<td width="8%"><div align="center"><a href="#">
								<img src="../img/eliminar.png" onClick="eliminar_pais(<?php echo $datos['codpais']?>)" width="16" height="16" border="0" title="Eliminar"></a></div>
							</td>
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
