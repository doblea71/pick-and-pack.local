<?php

	include ("../usuarioj.php");
	include ("../navegador.php");
	include ("../conectar_oracle.php");
	
	$offset=$_GET["offset"];
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT    
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$codigo_proceso=$array_cadena_busqueda[1];
		$nombre_proceso=$array_cadena_busqueda[2];
	} else {
		$nombre_proceso="";
		$codigo_proceso="";
	}
	
	$where="1=1";
	if ($nombre_proceso <> "") { $where.=" AND DESCRIPCION like '".$nombre_proceso."%'"; }
	if ($codigo_proceso <> "") { $where.=" AND CODPROCESO=$codigo_proceso"; }
	
	
	if (empty($offset) || $offset < 0) { 
		$offset=0; 
	} 
	$limit = 9;			
	
	// Cuenta los registros
	//==========================
	$busqueda =" SELECT count(*) FROM ".$prefijo."VF_PROCESOS WHERE ".$where;
	$busqueda.=" ORDER BY DESCRIPCION ASC";
	$stmt = OCIParse($conexion, $busqueda);
	if(!$stmt) {
		echo "<h1>ERROR - Could not parse SQL statement.</h1>";
		exit;
	}
	OCIExecute($stmt);

	OCIFetchInto($stmt, &$total_rows);
	$total_registros=$total_rows[0];
	
	$begin =($offset+1); 
	$end = ($begin+($limit-1)); 
	if ($end > $total_rows[0]) { 
		$end = $total_rows[0]; 
	}
	OCIFreeStatement($stmt);	


	$busqueda =" SELECT * FROM ".$prefijo."VF_PROCESOS WHERE ".$where;
	$busqueda.=" ORDER BY DESCRIPCION asc";

	$stmt = OCIParse($conexion, $busqueda);

	if(!$stmt) {
		echo "<h1>ERROR - Could not parse SQL statement.</h1>";
		exit;
	}
	OCIExecute($stmt);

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
			
			function nuevo_proceso() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_proceso.php?accion=nuevo";
			}
			
			function modificar_proceso(codproceso) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_proceso.php?codproceso=" + codproceso + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
			}
					
			function eliminar_proceso(codproceso) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="guardar_proceso.php?codproceso=" + codproceso + "&cadena_busqueda="+cadena_busqueda + "&accion=baja";
			}
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("nombre_proceso").value="";
				document.getElementById("codigo_proceso").value="";			
				document.getElementById("codigo_proceso").focus();
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre_proceso=document.getElementById("nombre_proceso").value;
				var codigo_proceso=document.getElementById("codigo_proceso").value;			
				var cadena="~"+codigo_proceso+"~"+nombre_proceso+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio() {
				document.getElementById("codigo_proceso").focus();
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
			<div id="titulobusqueda" class="header">Mantenedor de Tabla de Procesos</div>
			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
						  <td width="2%">&nbsp;</td>
							<td width="12%">Codigo Proceso</td>
							<td width="30%"><input id="codigo_proceso" type="text" class="cajaPequena" name="codigo_proceso" onChange="val_rut('<?php echo $valrut; ?>')" maxlength="20" value="<? echo $codigo_proceso?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="4%">&nbsp;</td>
							<td width="12%"></td>
							<td width="31%"></td>
							<td width="1%">&nbsp;</td>
							<td width="8%" align="right"></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Nombre Proceso</td>
							<td><input id="nombre_proceso" name="nombre_proceso" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre_proceso?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td></td>
							<td></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
					</table>
				</div>
				<div id="botonBusqueda"></div>
				<div id="lineaResultado">
				  <table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
						  <td width="25%" align="left">Procesos Definidos :
					      <input id="filas" type="text" class="cajaPequena" name="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						  <td width="25%" align="left">&nbsp;</td>
						  <td width="49%" align="right">
						  <img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">&nbsp;
						  <img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">&nbsp;
						  <img src="../img/nuevo.jpg" width="69" height="22" border="1" onClick="nuevo_proceso()" onMouseOver="style.cursor=cursor" title="Ingresar Nuevo Proceso"></td>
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
			
			<div id="cabecera" class="header">Nomina de Procesos</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="12%">COD PROCESO</td>
						<td width="34%">DESCRIPCION</td>						
						<td width="16%">ESTADO</td>						
						<td width="32%">PROCESO</td>						
						<td width="3%">&nbsp;</td>			
						<? if ( trim($usuariogrupo)!='consultaslogwf'  ) { ?>
							<td width="3%">&nbsp;</td>			
						<? } ?>	
						
					</tr>
				</table>					
            </div>		

			<div id="Resultados" style="overflow:auto" name="text">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
					<?php 
					
					$i=0; $j=0; $p=0; 
					while( OCIFetchInto($stmt, &$result_array) ) {
						if ($i>=$offset) {
							if ($j < $limit) { 
							
								if ( $result_array[3]>=1) { $imagens= "sem_ok.png"; }
								if ( $result_array[3]==0) { $imagens= "sem_err.png"; }
							
								if ($j % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
								<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
									<td width="12%"><div align="center"><? echo $result_array[0]?></div></td>
									<td class="aDerecha" width="34%"><div align="left"><? echo $result_array[2]?></div></td>
									<td class="aDerecha" width="16%"><div align="center">
										<img src="../img/<?php echo $imagens ?>" width="18" height="18" border="0" title="Estado"></div>
									</div></td>		
									<td class="aDerecha" width="32%"><div align="left"><? echo $result_array[4]?></div></td>									
									<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_proceso(<?php echo $result_array[0]?>)" title="Modificar Proceso"></a></div></td>

									<? if ( trim($usuariogrupo)!='consultaslogwf'  ) { ?>
										<td width="3%">
											<div align="center">
												<a href="#">
													<img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_proceso(<?php echo $result_array[0]?>)" title="Eliminar Proceso">
												</a>
											</div>
										</td>
									<? } ?>	
								</tr> <? 
							}
							$j++;
						}
						$i++;
					} ?>					

				</table>
			</div>

			<div class="navigation" align="center" >
			
                <? $pages = intval($total_rows[0]/$limit); 
				 
				// $pages now contains total number of pages needed 
				// unless there is a remainder from division  
				if ($total_rows[0]%$limit) { 
					// has remainder so add one page  
					$pages++; 
				} 

				// Don't display PREV link if on first page 
				if ($offset!=0) {   
					$prevoffset=$offset-$limit; 
					echo   "<a href=\"index.php?offset=0\"><|</a> &nbsp; \n", "<a href=\"index.php?offset=$prevoffset\">< Anterior</a> &nbsp; \n"; 
				} 
				
				for ($i=1;$i<=$pages;$i++) { 
					// Check if on current page 
					if (($offset/$limit) == ($i-1)) { 
						// $i is equal to current page, so don't display a link 
						echo $i.'/'.$pages."&nbsp"; 
					} else { 
						// $i is NOT the current page, so display a link to page $i 
						$newoffset=$limit*($i-1); 
						//echo  "<a href=\"index.php?offset=$newoffset\">$i</a> &nbsp; \n"; 
					} 
				} 

				// Check to see if current page is last page 
				if (!((($offset/$limit)+1)==$pages) && $pages!=1) { 
					// Not on the last page yet, so display a NEXT Link 	
					$newoffset=$offset+$limit; 
					echo   "<a href=\"index.php?offset=$newoffset\"> Siguiente ></a><p>\n"; 
				} 		
					
				?>			
			</div>

		</div>
	</body>
</html>
