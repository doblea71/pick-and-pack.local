<?php
	include ("../navegador.php");
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	require_once '../funciones/PHPPaging.lib.php';
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT    
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$arut=$array_cadena_busqueda[1];
		$nombre=$array_cadena_busqueda[2];
		$cboPais=$array_cadena_busqueda[3];
		$distintos=$array_cadena_busqueda[4];
		$tiquet=$array_cadena_busqueda[5];
		$baccion=$array_cadena_busqueda[6];
		$fechainicio=$array_cadena_busqueda[7];
		$fechafin=$array_cadena_busqueda[8];
		
		
	} else {
		$nombre="";
		$arut="";
		$cboPais="";
		$distintos="";
		$tiquet="";
		$baccion="";		
		$fechainicio="";
		$fechafin="";
	}
	
	$where="1=1";
	if ( $nombre <> "" ) { $where.=" AND logwf.ot='$nombre'"; }
	if ( $arut <> "" ) { $where.=" AND logwf.rut='$arut'"; }
	if ( $cboPais <> 0 ) { $where.=" AND logwf.tipo='$cboPais'"; }	
	if ( $distintos == 1 ) { $filtro = " DISTINCT accion "; } else { $filtro = " * "; }	
	if ( $tiquet > 0 ) { $where.=" AND logwf.ticket='$tiquet'"; }
	if ( $baccion <> "" ) { $where.=" AND logwf.accion='$baccion'"; }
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
	//if ( $baccion <> 0 ) { $where.=" AND logwf.accion='$baccion'"; }
	
	
	$busqueda = " SELECT ";
	$busqueda.= $filtro;
	$busqueda.= " FROM logwf ";
	$busqueda.= " WHERE 1=1 AND ".$where;
	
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
		<title>Log de WorkFlow</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></s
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
			
			function nuevo_cliente() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_cliente.php?cadena_busqueda="+cadena_busqueda + "&accion=nuevo";
			}
			
			function modificar_cliente(codcliente) {
			    if (codcliente!=1 && codcliente!=2) {			
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="editar_cliente.php?codcliente=" + codcliente + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
				} else {
					alert("Los clientes 1 y 2 no se pueden modificar, se utilizan en ventas por internet y mostrador ...");	
				}
			}
					
			function direccion_cliente(codcliente) {
				cadena_busqueda="~"+codcliente+"~";		
				location.href="../direcciones/index.php?cadena_busqueda=" + cadena_busqueda;
			}
					
			function ver_cliente(codcliente) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_cliente.php?codcliente=" + codcliente + "&cadena_busqueda="+cadena_busqueda + "&accion=ver";
			}
			
			function cliente_proveedor(codcliente){
				// Se redirecciona a frame_datos para que no aparezca la ventana
				if ( confirm("Confirme al cliente como Proveedor...") ) {
					//alert( "El cliente:" + codcliente );	
					miPopup = window.open("cliente_a_proveedor.php?codcliente=" + codcliente,"frame_datos","width=700,height=80,scrollbars=yes");
				}
			}		
			
			function eliminar_cliente(codcliente) {
			    if (codcliente!=1 && codcliente!=2) {
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="guardar_cliente.php?codcliente=" + codcliente + "&cadena_busqueda="+cadena_busqueda + "&accion=baja";
				} else {
					alert("Los clientes 1 y 2 no se pueden eliminar, se utilizan en ventas por internet y mostrador ...");	
				}
			}
		
			function imprimir() {
				var nombre=document.getElementById("nombre").value;
				var nif=document.getElementById("arut").value;			
				window.open("../fpdf/clientes.php?codcliente="+codcliente+"&nombre="+nombre+"&nif="+nif);
			}
			
			//  =======================================
			//  Llamadas a ventanas con otros scrip PHP
			//  =======================================		
			
			function abreVentana(){
				miPopup = window.open("ventana_cliente.php","miwin","width=700,height=380,scrollbars=yes");
				miPopup.focus();
			}

			function excel() {
				var nombre=document.getElementById("nombre").value;
				var nif=document.getElementById("arut").value;
				window.open("../excel/clientes.php?codcliente="+codcliente+"&nombre="+nombre+"&nif="+nif);
			} 			
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";			
				document.getElementById("cboPais").value=0;				
				document.getElementById("baccion").value="";				
				document.getElementById("tiquet").value=0;				
				document.getElementById("arut").focus();
				document.getElementById("fechainicio").value="";
				document.getElementById("fechafin").value="";
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre=document.getElementById("nombre").value;
				var tiquet=document.getElementById("tiquet").value;
				var baccion=document.getElementById("baccion").value;
				var nif=document.getElementById("arut").value;			
				var cboPais=document.getElementById("cboPais").value;	
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				if ( document.getElementById("distintos").checked ) {
					var dist=1;
				} else {
					var dist=0;
				}
				var cadena="~"+nif+"~"+nombre+"~"+cboPais+"~"+dist+"~"+tiquet+"~"+baccion+"~"+fechainicio+"~"+fechafin+"~";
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
			
			// Formatea el RUT 
			function val_rut(valrut) {
				if (valrut=="SI") { 
					rr=document.getElementById("arut").value;			
					var resultado=Rutdv(rr);
				}
			}			
			
			function creaarchivodot() {
				var rut=document.getElementById("arut").value;
				var ot=document.getElementById("nombre").value;
				var tipo=document.getElementById("cboPais").value;
				if ( document.getElementById("distintos").checked == true ) {
					var dist=1;
				} else {
					var dist=0;
				}				
				miPopup = window.open("generadiagrama.php?rut="+rut + "&ot="+ot + "&tipo="+tipo + "&dist="+dist ,"frame_datos","width=700,height=80,scrollbars=yes");
			}			

		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">LOG de WorkFlow</div>

			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
						  <td width="2%">&nbsp;</td>
							<td width="12%">RUT</td>
							<td width="30%"><input id="arut" type="text" class="cajaPequena" name="arut" onChange="val_rut('<?php echo $valrut; ?>')" maxlength="20" value="<? echo $arut?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="4%">&nbsp;</td>
							<td width="12%">Tipo de OT</td>
							<td width="31%"><select id="cboPais" name="cboPais" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione un Tipo OT</option>
								<?php $query_pais="SELECT DISTINCT tipo FROM logwf ";
								$res_pais=mysql_query($query_pais);					  
								$contador=0;								
								while ($contador < mysql_num_rows($res_pais)) { ?>
									<option value="<?php echo mysql_result($res_pais,$contador,"tipo")?>"  <?php if(mysql_result($res_pais,$contador,"tipo") == $cboPais) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"tipo"))?></option>
									<? $contador++;
								} ?>
						    </select></td>
							<td width="1%">&nbsp;</td>
							<td width="8%" align="right"></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>OT</td>
							<td><input id="nombre" name="nombre" type="text" class="cajaPequena" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Distintos</td>
							<td>
								<input type="checkbox" name="distintos" id="distintos" >
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>TICKET</td>
							<td width="20%"><select id="tiquet" name="tiquet" class="cajaPequena" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							<option value="0">Seleccione Ticket</option>
							<option value="1" <?php if($tiquet==1) echo "selected"; ?> >1</option>
							<option value="2" <?php if($tiquet==2) echo "selected"; ?> >2</option>
							<option value="3" <?php if($tiquet==3) echo "selected"; ?> >3</option>
							<option value="4" <?php if($tiquet==4) echo "selected"; ?> >4</option>
							<option value="5" <?php if($tiquet==5) echo "selected"; ?> >5</option>
							<option value="6" <?php if($tiquet==6) echo "selected"; ?> >6</option>
							<td>&nbsp;</td>
							<td>ACCION</td>
							<td width="20%"><select id="baccion" name="baccion" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="">Seleccione Accion</option>
								<?php $query_accion="SELECT DISTINCT accion FROM logwf ";
								$res_accion=mysql_query($query_accion);					  
								$cuenta=0;								
								while ($cuenta< mysql_num_rows($res_accion)) { ?>
									<option value="<?php echo mysql_result($res_accion,$cuenta,"accion")?>"  <?php if(mysql_result($res_accion,$cuenta,"accion") == $baccion) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_accion,$cuenta,"accion"))?></option>
									<? $cuenta++;
								} ?>
						    </select></td>
							<td width="1%">&nbsp;</td>
							<td width="8%" alig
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
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="creaarchivodot()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
				</div>
				<div id="lineaResultado">
				  <table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de registros encontrados <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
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
			
			<div id="cabecera" class="header">Ordenes de Trabajo</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="22%">RUT</td>
						<td width="10%">OT</td>						
						<td width="10%">TICKET</td>						
						<td width="8%">TIPO</td>
						<td width="10%">ACCION</td>
						<td width="8%">FECHA</td>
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

							<td width="22%"><div align="left"><? echo $datos['rut']?></div></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo $datos['ot']?></div></td>							
							<td width="10%"><div align="center"><? echo $datos['ticket']?></div></td>							
							<td width="8%"><? echo $datos['tipo']?></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo substr($datos['accion'],0,30)?></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_cliente(<?php echo $datos['codcliente']?>)" title="Modificar datos del Cliente"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_cliente(<?php echo $datos['codcliente']?>)" title="Ver Cliente"></a></div></td>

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
