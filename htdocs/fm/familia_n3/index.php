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
		$familia=$array_cadena_busqueda[2];
		$subfamilia=$array_cadena_busqueda[3];
	} else {
		$nombre="";
		$familia="";
		$subfamilia="";
	}

	$where="1=1";
	if ( $nombre!='' ) { $where.=" AND n3.nombre like '".$nombre."%'"; }
	if ( $familia>0 ) { $where.=" AND f.codfamilia=$familia"; }
	if ( $subfamilia>0 ) { $where.=" AND sf.codsubfamilia=$subfamilia"; }

	$where.=" ORDER BY n3.nombre ASC";
	$busqueda = " SELECT n3.cod_familia_n3, n3.nombre, f.nombre as nf, sf.nombre as nsf ";
	$busqueda.= " FROM familia_n3 n3";
	$busqueda.= " LEFT JOIN familias f on f.codfamilia=n3.codfamilia ";
	$busqueda.= " LEFT JOIN subfamilias sf on sf.codsubfamilia=n3.codsubfamilia ";
	$busqueda.= " WHERE n3.borrado=0 and ".$where;	
   	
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
				document.getElementById("nombre").value='';
				document.getElementById("familia").value=0;
				document.getElementById("subfamilia").value=0;
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre=document.getElementById("nombre").value;
				var familia=document.getElementById("familia").value;
				var subfamilia=document.getElementById("subfamilia").value;
				var cadena="";
				cadena="~"+nombre+"~"+familia+"~"+subfamilia+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
						
			function inicio( subfamilia ) {
				document.getElementById("nombre").focus();
				if ( subfamilia>0 ) {
					buscasubfamilia();
				}
			}			
		
			function CambiaColor(esto,fondo,texto) {
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto) {
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}		
			
			function nueva_subfamilia() {
				location.href="nueva_subfamilia.php?parametro=NUEVA";
			}	
			
			function modificar_subfamilia( codsubfam ) {
				location.href="nueva_subfamilia.php?parametro=MODIFICAR"+"&codsubfam="+codsubfam;
			}			
			
			function buscasubfamilia(){
				var familia=document.getElementById("familia").value;
				var subfamilia=document.getElementById("subfamilia").value;
				miPopup = window.open("busca_subfamilia.php?familia="+familia+"&subfamilia="+subfamilia,"frame_datos","width=700,height=80,scrollbars=yes");
			}			
			
			function eliminar( codigo ) {
				if ( confirm("Atencion! va a eliminar una subfamilia, desea continuar?") ) {
					miPopup = window.open("elimina_subfamilia.php?codigo="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
				}
			}				
						
		</script>
	</head>
	<body onLoad="inicio('<? echo $subfamilia ?>' )">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">FAMILIAS NIVEL 3 - <? echo "U:".$usuarionombre." G:".$usuariogrupo?></div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>

						<tr>
							<td width="1%">&nbsp;</td>
							<td width="17%">&nbsp;</td>
							<td width="30%">&nbsp;</td>
							<td width="6%">&nbsp;</td>
							<td width="10%">&nbsp;</td>
							<td width="35%">&nbsp;</td>
							<td width="1%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Nombre Sub Familia Nivel 3</td>
							<td valign="middle"><input id="nombre" type="text" class="cajaGrande" name="nombre" maxlength="10" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
					    </td>
							<td>&nbsp;</td>
							<td>FAMILIA</td>
													<?php
					  	$query_familias="SELECT * FROM familias where borrado=0 ORDER BY nombre ASC";
						$res_familias=mysql_query($query_familias);
						$contador=0;
					    ?>
							<td width="35%"><select id="familia" name="familia" onChange="buscasubfamilia()" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value="0">Seleccione Familia</option>
							  <?php
								while ($contador < mysql_num_rows($res_familias)) { ?>
							  <option value="<?php echo mysql_result($res_familias,$contador,"codfamilia")?>" <?php if ( mysql_result($res_familias,$contador,"codfamilia") == $familia) echo selected?> > <?php echo mysql_result($res_familias,$contador,"nombre")?></option>
							  <? $contador++;
								} ?>
						    </select></td>							
							
							<td>&nbsp;</td>
						</tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>SUB-FAMILIA</td>
						  <td><select id="subfamilia" name="subfamilia" onChange="buscabodegas()" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						    <option value="0">Seleccione Sub-Familia</option>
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
                          <img src="../img/botonnuevasubfamilia.jpg" width="131" height="22" border="1" onClick="nueva_subfamilia()" onMouseOver="style.cursor=cursor"></td>
					 
							
						</tr>
					</table>
        </div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
			</form>			
			<div id="cabecera" class="header">FAMILIAS NIVEL 3</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="10%">CODIGO</td>
						<td width="27%">SUB-FAMILIA N3</td>
						<td width="27%">FAMILIA</td>
						<td width="27%">SUBFAMILIA</td>
						<td width="4%">&nbsp;</td>
						<td width="4%">&nbsp;</td>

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
                  <td width="10%"><div align="left"><? echo $datos['cod_familia_n3']?></div></td>
                  <td width="27%"><div align="left"><? echo $datos['nombre']?></div></td>
                  <td width="27%"><div align="left"><? echo $datos['nf']?></div></td>
                  <td width="27%"><div align="left"><? echo $datos['nsf']?></div></td>
				  
					<td width="4%"><div align="center"><a href="#">
						<img src="../img/modificar.png" onClick="modificar_subfamilia('<?php echo $datos['cod_familia_n3']?>')" width="16" height="16" border="0" title="Modificar"></a></div>
					</td>
					<td width="4%"><div align="center"><a href="#">
						<img src="../img/eliminar.png" onClick="eliminar('<?php echo $datos['cod_familia_n3']?>')" width="16" height="16" border="0" title="Eliminar"></a></div>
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
			
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>

		</div>
	</body>
</html>
