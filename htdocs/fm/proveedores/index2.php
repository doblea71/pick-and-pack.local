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
		$nombre=$array_cadena_busqueda[1];
		$arut=$array_cadena_busqueda[2];
		$cboPais=$array_cadena_busqueda[3];
	} else {
		$nombre="";
		$arut="";
		$cboPais="";
	}
	
	$where="1=1";
	if ($nombre <> "") { $where.=" AND nombre like '%".$nombre."%'"; }
	if ($arut <> "") { $where.=" AND nif like '%".$arut."%'"; }
	if ($cboPais <> 0) { $where.=" AND proveedores.codpais='$cboPais'"; }	
	
	$where.=" AND proveedores.codpais=paises.codpais ORDER BY nombre ASC";
	$busqueda="SELECT * FROM proveedores, paises WHERE proveedores.borrado=0 AND paises.borrado=0 AND ".$where;
	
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
			
			function nuevo_proveedor() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_proveedor.php?cadena_busqueda="+cadena_busqueda + "&accion=nuevo";
			}
			
			function modificar_proveedor(codproveedor) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_proveedor.php?codproveedor=" + codproveedor + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
			}
					
			function ver_proveedor(codproveedor) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_proveedor.php?codproveedor=" + codproveedor + "&cadena_busqueda=" + cadena_busqueda + "&accion=ver";
			}

			function eliminar_proveedor(codproveedor) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="guardar_proveedor.php?codproveedor=" + codproveedor + "&cadena_busqueda=" + cadena_busqueda + "&accion=baja";
			}
		
			function imprimir() {
				var nombre=document.getElementById("nombre").value;
				var nif=document.getElementById("arut").value;			
				window.open("../fpdf/proveedores.php?nombre="+nombre+"&nif="+nif);
			}
			
			//  =======================================
			//  Llamadas a ventanas con otros scrip PHP
			//  =======================================		
			function excel() {
				var nombre=document.getElementById("nombre").value;
				var nif=document.getElementById("arut").value;
				window.open("../excel/proveedores.php?nombre="+nombre+"&nif="+nif);
			} 			
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";			
				document.getElementById("cboPais").value=0;				
				document.getElementById("arut").focus();	
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre=document.getElementById("nombre").value;
				var nif=document.getElementById("arut").value;			
				var cboPais=document.getElementById("cboPais").value;				
				var cadena="~"+nombre+"~"+nif+"~"+cboPais+"~";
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
			
			function buscaciudades(){
				// Se redirecciona a frame_datos para que no aparezca la ventana
				var codigo=document.getElementById("cboPais").value;
				miPopup = window.open("buscarciudades.php?codpais="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
			}

			// Formatea el RUT 
			function val_rut(valrut) {
				if (valrut=="SI") { 
					rr=document.getElementById("arut").value;			
					var resultado=Rutdv(rr);
				}
			}	
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Proveedor</div>

			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
						  <td width="3%">&nbsp;</td>
						  <td width="11%"><?php echo $nombrerut; ?></td>
						  <td width="33%"><input id="arut" type="text" class="cajaPequena" NAME="arut" onChange="val_rut('<?php echo $valrut; ?>')" maxlength="13" value="<? echo $arut?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td width="7%">&nbsp;</td>
                        					<?php
						$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
						$res_pais=mysql_query($query_pais);
						?>  
						  <td width="12%">Pais del Proveedor</td>
						  <td width="24%"><select id="cboPais" name="cboPais" class="comboMedio" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						    <option value="0">Seleccione un Pais</option>
						    <?php
								$contador=0;								
								while ($contador < mysql_num_rows($res_pais)) { ?>
						    <option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombrepais"))?></option>
						    <? $contador++;
								} ?>
					      </select></td>
						  <td width="7%">&nbsp;</td>
					    </tr>						
						<tr>
						  <td>&nbsp;</td>
							<td>Nombre</td>
							<td><input id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
	
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonexcel.jpg" width="79" height="22" border="1" onClick="excel()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonnuevoproveedor.jpg" width="130" height="22" border="1" onClick="nuevo_proveedor()" onMouseOver="style.cursor=cursor">
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de Proveedores encontradas <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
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
			
			<div id="cabecera" class="header">Nomina de Proveedores  </div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="40%">NOMBRE</td>
						<td width="10%"><?php echo $nombrerut; ?></td>
						<td width="15%">PAIS</td>
						<td width="20%">TELEFONO</td>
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

							<td width="40%"><div align="left"><? echo $datos['nombre']?></div></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo $datos['nif']?></div></td>
							<td width="15%"><? echo $datos['nombrepais']?></td>
							<td class="aDerecha" width="20%"><div align="center"><? echo $datos['telefono']?></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_proveedor(<?php echo $datos['codproveedor']?>)" title="Modificar"></a></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_proveedor(<?php echo $datos['codproveedor']?>)" title="Visualizar"></a></div></td>
							<td width="5%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_proveedor(<?php echo $datos['codproveedor']?>)" title="Eliminar"></a></div></td>
						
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
