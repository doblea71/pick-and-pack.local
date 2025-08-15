<?php

	//include ("../usuarioj.php");
	include ("../navegador.php");
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	require_once '../funciones/PHPPaging.lib.php'; 
	
	//====================================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//====================================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$nombre=$array_cadena_busqueda[1];
		$fechainicio=$array_cadena_busqueda[2];
		$fechafin=$array_cadena_busqueda[3];
		$estado=$array_cadena_busqueda[4];
	} else {
		$nombre="";
		$fechainicio="";
		$fechafin="";
		$estado=99;
	}

	$where="1=1";
	if ($nombre>0) { $where.=" AND codbeneficiario=$nombre"; }
	if ($estado<>99) { $where.=" AND estado=$estado"; }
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

	$where.=" ORDER BY fecha DESC";
	$busqueda =" SELECT * ";
    $busqueda.=" FROM cheques";
    $busqueda.=" WHERE ".$where;	
   
	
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
		<title>Cheques</title>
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
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("nombre").value=0;
				document.getElementById("fechainicio").value="";
				document.getElementById("fechafin").value="";
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre=document.getElementById("nombre").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				var estado=document.getElementById("estado").value;
				var cadena="";
				cadena="~"+nombre+"~"+fechainicio+"~"+fechafin+"~"+estado+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
						
			function inicio() {
				document.getElementById("cboEstados").focus();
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

			function isNumber(e) {
				k = (document.all) ? e.keyCode : e.which;
				if (k==8 || k==0) return true;
				patron =/^[\s-\w]*$/;
				n = String.fromCharCode(k);
				return patron.test(n);
			}			

			function excel() {
				var nombre=document.getElementById("nombre").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				var estado=document.getElementById("estado").value;
				window.open("cheques.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&nombre="+nombre+"&estado="+estado);
			} 			
						
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">CHEQUES POR COBRAR - <? echo "U:".$usuarionombre." G:".$usuariogrupo?></div>
			<form id="formulario2r" name="formulario2r" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>

						<tr>
							<td width="3%">&nbsp;</td>
							<td width="9%">&nbsp;</td>
							<td width="36%">&nbsp;</td>
							<td width="4%">&nbsp;</td>
							<td width="6%">&nbsp;</td>
							<td width="39%">&nbsp;</td>
							<td width="3%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Fecha de inicio</td>
							<td valign="middle"><input id="fechainicio" type="text" class="cajaPequena" name="fechainicio" maxlength="10" value="<? echo $fechainicio?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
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
							<td>CLIENTE</td>
													<?php
					  	$query_familias="SELECT * FROM clientes where borrado=0 ORDER BY nombre ASC";
						$res_familias=mysql_query($query_familias);
						$contador=0;
					    ?>
							<td width="39%"><select id="nombre" name="nombre" onChange="buscabodegas()" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value="0">Seleccione un Cliente</option>
							  <?php
								while ($contador < mysql_num_rows($res_familias)) { ?>
							  <option value="<?php echo mysql_result($res_familias,$contador,"codcliente")?>" <?php if ( mysql_result($res_familias,$contador,"codcliente") == $codcliente) echo selected?> > <?php echo mysql_result($res_familias,$contador,"nombre")?></option>
							  <? $contador++;
								} ?>
						    </select></td>							
							
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Fecha de fin</td>
							<td valign="middle"><input id="fechafin" type="text" class="cajaPequena" name="fechafin" maxlength="10" value="<? echo $fechafin?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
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
							<td>ESTADO</td>
							<td><select id="estado" name="estado" onChange="buscabodegas()" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value=99 >Estado</option>
							  <option value=0 >POR COBRAR</option>
							  <option value=1 >PAGADO</option>
							</select></td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>						
					</table>
		    </div>
				<div id="botonBusqueda"></div>
				<div id="lineaResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
						  
						  <td width="24%" align="left" valign="middle">Registros encontrados
					      <input id="filas" type="text" class="cajaPequena" name="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						  <td width="3%" align="left">&nbsp;</td>
						  <td width="72%" align="right">
							<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">&nbsp;
							<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">&nbsp;
							<img src="../img/botonexcel.jpg" width="79" height="22" border="1" onClick="excel()" onMouseOver="style.cursor=cursor">
						</td>
							
						</tr>
					</table>
        </div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
			</form>			
			<div id="cabecera" class="header">CHEQUES ENCONTRADOS</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="8%">COBRO</td>
						<td width="36%">CLIENTE</td>
						<td width="14%">SERIE</td>
						<td width="11%">MONTO</td>
						<td width="14%">BANCO</td>
						<td width="9%">FACTURA</td>
						<td width="8%">ESTADO</td>
					</tr>
				</table>					
            </div>
            <div id="Resultados" style="overflow:auto" name="text">
              <table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 id="Table2">
                <?php	
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
                <tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
                  <td width="8%"><div align="center"><? echo implota($datos['fecha'])?></div></td>
                  <td width="36%"><div align="left"><? echo $datos['nombre']?></div></td>
                  <td width="14%"><div align="left"><? echo $datos['numdoc']?></div></td>
                  <td width="11%"><div align="right"><? echo number_format($datos['monto'],0,",",".") ?></div></td>
                  <td width="14%"><div align="left"><? echo $datos['banco']?></div></td>
                  <td width="9%"><div align="right"><? echo $datos['codfactura']?></div></td>
                  <td width="8%"><div align="center"><? if ( $datos['estado']==0 ) { echo 'POR COBRAR'; } else { echo 'PAGADO'; } ?></div></td>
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
