<?php

	include ("../usuarioj.php");
	include ("../navegador.php");
	include ("../conectar_oracle.php");
	include ("../funciones/fechas.php");	
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];
	$offset=$_GET["offset"];

	$refresco=10;
	
	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$estadopro=$array_cadena_busqueda[1];
		$fechainicio=$array_cadena_busqueda[2];
		$fechaproceso=$array_cadena_busqueda[3];
		$refre=$array_cadena_busqueda[4];
		$ciclof2=$array_cadena_busqueda[5];
		$versionbusca=$array_cadena_busqueda[6];
	} else {
		$estadopro="";
		$fechainicio="";
		$fechaproceso="";
		$refre=0;
		$ciclof2=0;
		$versionbusca=0;
	}

	$where=" 1=1 ";
	if ( $ciclof2>0 ) { $where.=" AND CICLO=$ciclof2"; }
	if ( $estadopro>0 ) { $where.=" AND ESTADO='$estadopro'"; }
	if ( $fechainicio<>"" ) { $where.=" AND FECHAI>=to_date('$fechainicio','DD/MM/YYYY') "; }
	if ( $fechaproceso<>"" ) { $where.=" AND FECHAPROCESO=to_date('$fechaproceso','DD/MM/YYYY') "; }
	if ( $versionbusca>0 ) { $where.=" AND VERSION=$versionbusca "; }
	
	if (empty($offset) || $offset < 0) { 
		$offset=0; 
	} 
	$limit = 9;			
	
	// Cuenta los registros
	//==========================
	$busqueda =" SELECT count(*) FROM ".$prefijo."VF_LOG_PROCESOS WHERE ".$where;
	$busqueda.=" ORDER BY FECHAI desc";
	$stmt = OCIParse($conexion, $busqueda);
	if(!$stmt) {
		echo "<h1>ERROR - Could not parse SQL statement.</h1>";
		exit;
	}
	OCIExecute($stmt);

	OCIFetchInto($stmt, &$total_rows);
	if ( !$total_rows[0] ) {
		?><script>
			alert('No hay registros para esta busqueda ...');
			location.href="index.php";
		</script><?		
		exit;
	} 
	
	$begin =($offset+1); 
	$end = ($begin+($limit-1)); 
	if ($end > $total_rows[0]) { 
		$end = $total_rows[0]; 
	}
	OCIFreeStatement($stmt);	


	$busqueda =" SELECT * FROM ".$prefijo."VF_LOG_PROCESOS WHERE ".$where;
	$busqueda.=" ORDER BY FECHAI desc, FECHAPROCESO desc";

	$stmt = OCIParse($conexion, $busqueda);

	if(!$stmt) {
		echo "<h1>ERROR - Could not parse SQL statement.</h1>";
		exit;
	}
	OCIExecute($stmt);

	//OCILogoff($conexion);
	
	function cambiafecha( $dia, $mes, $ano, $formato ) {
	
		if ($mes=='ENE' or $mes=='JAN') { $mesn='01'; }
		if ($mes=='FEB' or $mes=='FEB') { $mesn='02'; }
		if ($mes=='MAR' or $mes=='MAR') { $mesn='03'; }
		if ($mes=='ABR' or $mes=='APR') { $mesn='04'; }
		if ($mes=='MAY' or $mes=='MAY') { $mesn='05'; }
		if ($mes=='JUN' or $mes=='JUN') { $mesn='06'; }
		if ($mes=='JUL' or $mes=='JUL') { $mesn='07'; }
		if ($mes=='AGO' or $mes=='AUG') { $mesn='08'; }
		if ($mes=='SEP' or $mes=='SEP') { $mesn='09'; }
		if ($mes=='OCT' or $mes=='OCT') { $mesn='10'; }
		if ($mes=='NOV' or $mes=='NOV') { $mesn='11'; }
		if ($mes=='DIC' or $mes=='DEC') { $mesn='12'; }
		if ($ano=='10' or $ano=='2010') { $anoo='2010'; }
		if ($ano=='11' or $ano=='2011') { $anoo='2011'; }
		if ($ano=='12' or $ano=='2012') { $anoo='2012'; }	
		
		if ( $formato==1 ) return($dia.'-'.$mesn.'-'.$anoo);
		if ( $formato==2 ) return($anoo.'-'.$mesn.'-'.$dia);
	}

?>
<html>
	<head>
		<title>Validacion Facturacion TELMEX</title>
		<link href="../estilos/val_serv.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<?php if ( $refre==1 ) { echo '<META HTTP-EQUIV="refresh" CONTENT="'.$refresco.'; URL=">';  } ?> 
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
			//  Llamadas a otros scrip PHP
			//  =======================================
			function nueva_factura() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_cingreso.php?cadena_busqueda="+cadena_busqueda + "&llamada=nuevafactura";
			}			
			
			function ver_factura(codfactura) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar_cingreso.php?codfactura=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&llamada=verfactura";
			}
			
			function modificar_factura(codfactura, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				if (estado==1 || estado==3) {
					location.href="editar_cingreso.php?codfactura=" + codfactura + "&cadena_busqueda="+cadena_busqueda + "&llamada=modificafactura" + "&estado=" + estado;				
				} else {
					alert ("Se pueden modificar solamente comprobantes de ingreso en estado ingresadas o anuladas...");
				}
			}
			
			function anular_factura(codfactura, estado) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				if (estado==4) {				
					if (confirm("Atencion! va a anular una factura, desea continuar?")) {
						miPopup = window.open("anular_factura.php?codfactura=" + codfactura + "&cadena_busqueda=" + cadena_busqueda + "&estado=" + estado,"frame_datos","width=700,height=80,scrollbars=yes");
					}
				} else {
					alert ("Se pueden anular solamente comprobantes de ingreso impresas...");
				}
			}

			//  =======================================
			//  Llamadas a ventanas con otros scrip PHP
			//  =======================================			
			function buscaclientes(){
				miPopup = window.open("ver_clientes.php","miwin","location=1,status=1,scrollbars=1,width=850,height=500");
				miPopup.focus();
			}
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("estadop").value="";
				document.getElementById("fechainicio").value="";
				document.getElementById("fechaproceso").value="";
				document.getElementById("ciclof2").value='0';
				document.getElementById("versionbusca").value='0';
				
				document.getElementById("cliof").options[0].selected = true;				
				document.getElementById("mediopago2").options[0].selected = true;	
				actua_llave2();	
			}			
			
			function actualizar() {
				document.getElementById("estadop").value="";
				document.getElementById("fechainicio").value="";
				document.getElementById("fechaproceso").value="";
				buscar();
			}

			function hacer_cadena_busqueda() {
				var estadop=document.getElementById("estadop").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechaproceso=document.getElementById("fechaproceso").value;
				var refre=document.getElementById("refre").value;
				var ciclof2=document.getElementById("ciclof2").value;
				var versionbusca=document.getElementById("versionbusca").value;
				var cadena="";
				cadena="~"+estadop+"~"+fechainicio+"~"+fechaproceso+"~"+refre+"~"+ciclof2+"~"+versionbusca+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}				
			
			function refresca_automatico() {
				if ( document.getElementById("refre").value==0 ) { 
					document.getElementById("refre").value=1; 
				} else { 
					document.getElementById("refre").value=0; 
				}
				buscar();
			}			
						
			function inicio() {
				if ( document.getElementById("refre").value==0 ) { 
					document.getElementById("refre").checked=false; 
				} else { 
					document.getElementById("refre").checked=true; 
				}
				actua_llave2();
									
				canreg=document.getElementById("datgraf").length;
				lallave=document.getElementById("llave").value;
				lallave=lallave.substr(0,10);
				for( var i=1; i<canreg; i++){
					var dato=document.getElementById("datgraf").options[i].value;
					dato=dato.substr(0,10);
					if ( dato==lallave ) {
						document.getElementById("datgraf").options[i].selected = true;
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

			//  Valida codigo cliente
			//  Presionando tecla ESC se limpian los campos 
			//  Presionando tecla ENTER se valida el codigo ingresado
			//  Si el largo del codigo ingresado llega a 15 se valida el codigo ingresado en forma automática
			function getRut(e){
				var e=window.event || e;
				var letra = e.keyCode;
				
				if (letra==27) {
					document.getElementById("arut").value="";
					document.getElementById("nombre").value="";
					document.getElementById("numfactura").value="";		
					document.getElementById("numfacturaimpresa").value="";		
					document.getElementById("cboEstados").value="0";
					document.getElementById("fechainicio").value="";
					document.getElementById("fechafin").value="";
					document.getElementById("arut").focus();
				}
				else {
					codigo=document.getElementById("arut").value;
					if (codigo.length>=12 || letra==13) {
						if ( letra==13) {
							if (codigo.length==0) {
								nueva_factura();
							}
							if (codigo.length>0) {
								buscar();
							}
						}							
					}
					if (letra==113) {
						buscaclientes();
					}
				}	
			}			
			
			function eliminar_reg( estado, codproceso, lallave ) {
				//if ( estado==99 ) {
					location.href="eliminar_registro.php?lallave="+lallave+"&codproceso="+codproceso;					
				//} else {
				//	alert(lallave+" --Se puede eliminar solamente procesos en estado de ESPERA ...");
				//}
			}			
			
			function actua_llave() {
				document.getElementById("llave").value=document.getElementById("tablaval").value+"_"+document.getElementById("mediopago2").value+"_"+document.getElementById("cliof").value;			
			}			
			
			function actua_llave2() {
				document.getElementById("llave").value=document.getElementById("tablaval").value+"_"+document.getElementById("mediopago2").value+"_"+document.getElementById("cliof").value;			
			}		

			function actua_llave3() {
				document.getElementById("llave").value=document.getElementById("tablaval").value+"_"+document.getElementById("mediopago2").value+"_"+document.getElementById("ciclo2").value;			
			}			
		
			function ver_graf(parametro) {
				llave=document.getElementById("datgraf").value;	
				miPopup = window.open("ventana_grafico.php?llave="+llave+"&parametro="+parametro,"miwin","width=600,height=600,scrollbars=yes");						
			}		
			
			function compara_periodo() {
				llave=document.getElementById("datgraf").value;	
				ciclof2=document.getElementById("ciclof2").value;	
				if ( ciclof2>0 ) {
					miPopup = window.open("grafico_comparativo.php?llave="+llave+"&ciclof2="+ciclof2,"miwin","width=600,height=600,scrollbars=yes");						
				} else {
					alert('Ingrese el ciclo para consultar ...');
				}
			}		
			
			function ver_resumen_detalle____() {
				llave=document.getElementById("datgraf").value;	
				//miPopup = window.open("resumen_errores.php?llave="+llave,"frame_datos","width=600,height=600,scrollbars=yes");						
				miPopup = window.open("genera_excel_detalle.php?llave="+llave,"frame_datos","width=600,height=600,scrollbars=yes");						
			}				
			
			function ver_resumen_detalle() {
				llave=document.getElementById("datgraf").value;	
				miPopup = window.open("excel_resumen.php?llave="+llave,"frame_datos","width=600,height=600,scrollbars=yes");						
			}	
			
			function repetir( estado, proceso, lallave ) {
				if ( estado=='3' ) {
					//alert( "Estado 3: "+estado+" Proceso: "+proceso+" La llave :"+lallave  );
					location.href="repite_validacion.php?parametro="+proceso+"&lallave="+lallave;									
				} else {
					if ( ( estado=='1' || estado=='2' || estado=='99' ) && ( proceso!='97' && proceso!='98' && proceso!='99' ) ) {
						//alert( "Estado 1 o 2 o 3 y cod 97 o 98 o 99: "+estado+" Proceso: "+proceso+" La llave :"+lallave  );
						location.href="repite_validacion.php?parametro="+proceso+"&lallave="+lallave;									
					} else {
						alert("Procesos de carga se pueden repetir solo en estado No OK...");
					}
				}
			}		
			
			function ver_detalle( codproceso, lallave ) {
				if (codproceso!=99) {
					if (codproceso==24) {
						miPopup = window.open("genera_excel_repa.php?llave="+lallave+"&codproceso="+codproceso,"frame_datos","width=600,height=600,scrollbars=yes");						
					} else {
						miPopup = window.open("genera_excel_grande.php?llave="+lallave+"&codproceso="+codproceso,"frame_datos","width=600,height=600,scrollbars=yes");						
					}
				} else {
					alert("Seleccione una validaci�n para la consulta ...");
				}
			}		
		
			function carga_valida() {
				ano=document.getElementById("tablaval").value;
				per=document.getElementById("mediopago2").value;
				cliclo=document.getElementById("cliof").value;			
				fechaproceso=document.getElementById("fechaproceso").value;			
				if ( ano!=0 && per!=0 && cliclo!=0 && fechaproceso!="" ) {
					llave=document.getElementById("llave").value;			
					location.href="carga_validaciones.php?llave="+llave+"&parametro=SI"+"&fechaproceso="+fechaproceso;					
				} else {
					alert("Ingrese la llave completa para iniciar el proceso de Carga y Validacion ...");
				}
			}

			function validacion() {
				validac=document.getElementById("mediopago").value;
				if ( validac>0 ) {
					ano=document.getElementById("tablaval").value;
					per=document.getElementById("mediopago2").value;
					cliclo=document.getElementById("cliof").value;			
					fechaproceso=document.getElementById("fechaproceso").value;			
					if ( ano!=0 && per!=0 && cliclo!=0 && fechaproceso!="" ) {
						llave=document.getElementById("llave").value;			
						location.href="carga_validaciones.php?llave="+llave+"&parametro="+validac+"&fechaproceso="+fechaproceso;					
					} else {
						alert("Ingrese la llave completa para iniciar la Validacion ...");
					}
				} else {
					alert("Seleccine la validacion para iniciar el proceso ...");
				}
			}		

			function siguiente_pagina( newoffset, codproceso, llave ) {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?offset="+newoffset+"&codproceso="+codproceso+"&llave="+llave+"&cadena_busqueda="+cadena_busqueda;
			}
			
			function verestado( fechainicio, estado, proceso, lallave ) {
				//location.href="ver_estado.php?parametro="+proceso+"&lallave="+lallave;		
				miPopup = window.open("ver_estado.php?parametro="+proceso+"&lallave="+lallave+"&fechainicio="+fechainicio,"miwin","width=600,height=300,scrollbars=yes");				
			}			
			
			function pru_parametros() {
				location.href="carga_valida_parametros.php";					
			}			
		
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">	
		
       	<div id="tituloForm" class="headermostrador">-- ADMINISTRACION DE PROCESOS DE VALIDACION --</div>
		
        	<div id="frmproductos">
		  <table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=0 ID="Table1">
					<tr class="cabeceraTabla">
						<td width="100%">Procesos de validacion</td> 
					</tr>
				</table>
			</div>
		  
			<div id="frmResultadoVTASM">
				<table class="fuente7" width="100%" cellspacing=1 cellpadding=3 border=0 ID="Table1">
					<tr class="cabeceraTabla">
						<td width="100%">CARGA DE INTERFACES Y VALIDACION</td>
					</tr>
				</table>
			</div>				         
            
			<div id="frmbusvtas" class="aspectomarco" >
				<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">
				    <table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td>&nbsp;</td>
							<td>NEGOCIO:</td>
							<td width="38%"><select class="cajaMediana" id="negocio" name="mediopago3" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
							  <option value="1">HFC</option>
							  <option value="2">DTH</option>                              
							  <?php
									$contador=0;
									while ($contador < $nrowsrp ) { ?>
							  <option value="<?php echo $resultsrp["CODPROCESO"][$contador]?>" > <?php echo $resultsrp["DESCRIPCION"][$contador] ?></option>
							  <? $contador++;
									} ?>
						    </select></td>
							<td align="center">&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td width="2%">&nbsp;</td>
							<td width="41%">PROCESOS:</td>
							<td><?php
		
									$pagina=10;
									
									if ( strtoupper($usuariouser)=='SUPERFACT' ) { 
											$busquedap =" SELECT * FROM ".$prefijo."vf_procesos order by descripcion";
									} else { 									
											$busquedap =" SELECT * FROM ".$prefijo."vf_procesos where codproceso=97 order by descripcion";
									} 									

									$parsedrp = ociparse($conexion, $busquedap);
									ociexecute($parsedrp);
									$nrowsrp = ocifetchstatement($parsedrp, $resultsrp);

								?>
                              <select class="cajaMediana" id="mediopago" name="mediopago" OnChange="limpiar();" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
                                <option value="0">Seleccione la Validacion</option>
                                <?php
									$contador=0;
									while ($contador < $nrowsrp ) { ?>
                                <option value="<?php echo $resultsrp["CODPROCESO"][$contador]?>" > <?php echo "(".$resultsrp["CODPROCESO"][$contador].") ".$resultsrp["DESCRIPCION"][$contador] ?></option>
                                <? $contador++;
									} ?>
                            </select></td>
							<td width="1%">&nbsp;</td>
							<td width="3%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>
							
							<? if ( trim($usuariogrupo)!='consultaslogwf'  ) { ?>
								<input type="button" id="proval" onClick="validacion();" width="10" height="22" value="Iniciar Proceso Seleccionado " onMouseOver="style.cursor=cursor" />
							<? } else { ?>
								<input  type="button" id="proval" disabled="true" onClick="validacion();" width="10" height="22" value="Iniciar Proceso Seleccionado " onMouseOver="style.cursor=cursor" />
							<? } ?>
							</td>
							<td>&nbsp;</td>
							<td width="3%">&nbsp;</td>
							<td width="1%">&nbsp;</td>
						</tr>
			        </table>
  			    </form>
			</div>        
          
			<div id="frmbusvtas2" class="aspectomarco" >
				<form id="formulario" name="formulario" method="post" action="buscar()" >
				    <table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>

						<tr>
							<td width="2%">&nbsp;</td>
							<td width="7%">A&ntilde;o</td>
							<td width="14%">
							
								<select class="cajaPequena" id="tablaval" name="tablaval" onChange="actua_llave();" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
									<option value="2010">2010</option>
									<option value="2011">2011</option>
								</select>
								
							</td>
							<td width="17%">

							<? if ( trim($usuariogrupo)!='consultaslogwf'  ) { ?>
								<input type="button" id="estad" width="10" height="22" value=" Carga / Valida "  onClick="carga_valida();"   onMouseOver="style.cursor=cursor" />
							<? } else { ?>
								<input disabled="true" type="button" id="estad" width="10" height="22" value=" Carga / Valida "  onClick="carga_valida();"   onMouseOver="style.cursor=cursor" />
							<? } ?>
							
							</td>
							
							<td width="32%">
                            	<?php
								
									$cual='ORACLE';
									
									if ( $cual=='ORACLE' ) {
								
										$pagina=10;
										$busquedar =" SELECT * ";
										$busquedar.=" FROM ".$prefijo."vf_resumen";
										$parsedr = ociparse($conexion, $busquedar);
										ociexecute($parsedr);
										$nrowsr = ocifetchstatement($parsedr, $resultsr);
										
									} else {
									
										//MYSQL
										//=====================================
										$Usuario="root";  
										$Password="mp5252";
										$Servidor="localhost"; 
										$BaseDeDatos="joomla";
										$conexion=mysql_connect($Servidor,$Usuario,$Password) or die("Error: El servidor no puede conectar con la base de datos");
										$descriptor=mysql_select_db($BaseDeDatos,$conexion);
										
										$pagina=10;
										$busquedar =" SELECT * ";
										$busquedar.=" FROM vf_resumen";
										
										$rs_operacion=mysql_query($busquedar);
										$nrowsr = mysql_num_rows($rs_operacion);
									}
								?>
                            
                            <select class="cajaMediana" id="datgraf" name="datgraf" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
							  <option value="0">Seleccione Resumen</option>
							  
								  <?php
									$contador=0;
									while ($contador < $nrowsr ) { 
										//$digitosmes=mysql_result($rs_operacion,$contador,"periodo"); 
										//$digitosmes=sprintf("%02d",$digitosmes); ?>
										<? if ( $cual=='ORACLE' ) { 
										
										$fechap=$resultsr["FECHAPROCESO"][$contador];
										
										$dia=substr($fechap,0,2);
										$mes=substr($fechap,3,3);
										$anoo=substr($fechap,7,2);
										
										if ($mes=='ENE' or $mes=='JAN') { $mesn='01'; }
										if ($mes=='FEB' or $mes=='FEB') { $mesn='02'; }
										if ($mes=='MAR' or $mes=='MAR') { $mesn='03'; }
										if ($mes=='ABR' or $mes=='APR') { $mesn='04'; }
										if ($mes=='MAY' or $mes=='MAY') { $mesn='05'; }
										if ($mes=='JUN' or $mes=='JUN') { $mesn='06'; }
										if ($mes=='JUL' or $mes=='JUL') { $mesn='07'; }
										if ($mes=='AGO' or $mes=='AUG') { $mesn='08'; }
										if ($mes=='SEP' or $mes=='SEP') { $mesn='09'; }
										if ($mes=='OCT' or $mes=='OCT') { $mesn='10'; }
										if ($mes=='NOV' or $mes=='NOV') { $mesn='11'; }
										if ($mes=='DIC' or $mes=='DEC') { $mesn='12'; }
										if ($anoo=='10') { $anoo='2010'; }
										if ($anoo=='11') { $anoo='2011'; }
										if ($anoo=='12') { $anoo='2012'; }
										
										$fecf=$dia."-".$mesn."-".$anoo;
										
										?>
										
											<option value="<?php echo $resultsr["ANO"][$contador]."_".$resultsr["PERIODO"][$contador]."_".$resultsr["CICLO"][$contador]."_".$resultsr["VERSION"][$contador]."_".$fecf?>" > <?php echo $resultsr["ANO"][$contador]."_".$resultsr["PERIODO"][$contador]."_".$resultsr["CICLO"][$contador]."_".$resultsr["VERSION"][$contador]."_".$fecf ?></option> 
										<? } else { ?>
										 <option value="<?php echo mysql_result($rs_operacion,$contador,"ANO")."_".$digitosmes."_".mysql_result($rs_operacion,$contador,"ciclo")."_".mysql_result($rs_operacion,$contador,"version")?>" > <?php echo mysql_result($rs_operacion,$contador,"ANO")."_".$digitosmes."_".mysql_result($rs_operacion,$contador,"ciclo")."_".mysql_result($rs_operacion,$contador,"version") ?></option> 
										<?}  $contador++;
									} ?>							  
							  
							  
						    </select></td>
							<td width="10%">Estado</td>
							<td width="17%">
								  <select class="cajaPequena" id="estadop" name="estadop" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
								    <option value="0">Seleccione Estado</option>
								    <option value="99">En espera</option>
                                    <option value="1">Iniciado</option>
								    <option value="2">Fin OK</option>
                                    <option value="3">Fin No OK</option>
					        </select></td>
							<td width="1%">&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Periodo</td>
							<td><select class="cajaPequena" id="mediopago2" name="mediopago2" onChange="actua_llave();" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
							  <option value="0">Periodo</option>
							  <option value="01" <? if ( trim(strtoupper(date("F")))=='JANUARY') { echo "selected"; } ?> >Enero</option>
							  <option value="02" <? if ( trim(strtoupper(date("F")))=='FEBRUARY') { echo "selected"; } ?> >Febrero</option>
							  <option value="03" <? if ( trim(strtoupper(date("F")))=='MARCH') { echo "selected"; } ?> >Marzo</option>
							  <option value="04" <? if ( trim(strtoupper(date("F")))=='APRIL') { echo "selected"; } ?> >Abril</option>
							  <option value="05" <? if ( trim(strtoupper(date("F")))=='MAY') { echo "selected"; } ?> >Mayo</option>
							  <option value="06" <? if ( trim(strtoupper(date("F")))=='JUNE') { echo "selected"; } ?> >Junio</option>
							  <option value="07" <? if ( trim(strtoupper(date("F")))=='JULY') { echo "selected"; } ?> >Julio</option>
							  <option value="08" <? if ( trim(strtoupper(date("F")))=='AUGUST' ) { echo "selected"; } ?> > Agosto</option>
							  <option value="09" <? if ( trim(strtoupper(date("F")))=='SEPTEMBER') { echo "selected"; } ?> >Septiembre</option>
							  <option value="10" <? if ( trim(strtoupper(date("F")))=='OCTOBER') { echo "selected"; } ?> >Octubre</option>
							  <option value="11" <? if ( trim(strtoupper(date("F")))=='NOVEMBER') { echo "selected"; } ?> >Noviembre</option>
							  <option value="12" <? if ( trim(strtoupper(date("F")))=='DECEMBER') { echo "selected"; } ?> >Diciembre</option>
					      </select></td>
							<td><input readonly name="llave" type="text" id="llave" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="<? echo $numfactura?>" size="14" maxlength="14" ></td>
							<td><input type="button" id="estad2" width="10" height="22" value="TOT" onClick="ver_graf(1);" onMouseOver="style.cursor=cursor" />
						    <input type="button" id="estaderro" width="10" height="22" value="Errores" onClick="ver_graf(2);" onMouseOver="style.cursor=cursor" />
							<input type="button" id="excerr" width="10" height="22" value="Detalles" onClick="ver_resumen_detalle();" onMouseOver="style.cursor=cursor" /> 
						  </td>
							<td>Fecha Inicio</td>
							<td>
								  <input id="fechainicio" type="text" class="cajaPequena" name="fechainicio" maxlength="10" value="<? echo $fechainicio?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                            <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario"></td>
							<script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechainicio",
											ifFormat   : "%d-%m-%Y",
											button     : "Image1"
										}
									);
								</script>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Ciclo 
						      <input name="ciclo2" type="text" id="ciclo2"  OnKeyUp="actua_llave3();" class="cajaMicro" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="<? echo $ciclo2?>" size="2" maxlength="2" ></td>
							<td><?php
						  
									$pagina=10;
									
									//$busquedap =" SELECT * FROM ".$prefijo."dim_periodo_fact";
									//$busquedap.=" ORDER BY PERFACT_YYYY DESC, PERFACT_PERIODO desc, PERFACT_CICLO desc";
								
									$busquedap =" SELECT DISTINCT PERFACT_CICLO FROM ".$prefijo."dim_periodo_fact";
									$busquedap.=" ORDER BY PERFACT_CICLO asc";

									$parsedrp = ociparse($conexion, $busquedap);
									ociexecute($parsedrp);
									$nrowsrc = ocifetchstatement($parsedrp, $resultsrp);

								?>
                            <select class="cajaPequena" id="cliof" name="cliof" onChange="actua_llave2();" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
                               <option value="0" > Ciclo</option>
 
								<?php
									$contador=0;
									while ($contador < $nrowsrc ) { ?>
                              <option value="<?php echo $resultsrp["PERFACT_CICLO"][$contador] ?>" > <?php echo $resultsrp["PERFACT_CICLO"][$contador] ?></option>
                              <? $contador++;
									} ?>
                          </select></td>
							<td>
						    FP 
						      <input id="fechaproceso" type="text" class="cajaPequena" name="fechaproceso" maxlength="10" value="<? echo $fechaproceso?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
<img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario">
							<script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechaproceso",
											ifFormat   : "%d-%m-%Y",
											button     : "Image2"
										}
									);
								</script>						

							</td>
							<td> 
							<!-- 
							<input type="button" id="compara" width="10" height="22" onClick="compara_periodo();" value="Comparar Periodos Procesos" onMouseOver="style.cursor=cursor" />
							-->
                            
 <input type="button" id="excerr" width="10" height="22" value="Prueba Parametros" onClick="pru_parametros();" onMouseOver="style.cursor=cursor" />                            
                            
							</td>
							
							<td>Ciclo/Version</td>
							<td valign="middle"><?php
						  
									$pagina=10;
									
									//$busquedap =" SELECT * FROM ".$prefijo."dim_periodo_fact";
									//$busquedap.=" ORDER BY PERFACT_YYYY DESC, PERFACT_PERIODO desc, PERFACT_CICLO desc";
								
									$busquedap =" SELECT DISTINCT PERFACT_CICLO FROM ".$prefijo."dim_periodo_fact";
									$busquedap.=" ORDER BY PERFACT_CICLO asc";

									$parsedrp = ociparse($conexion, $busquedap);
									ociexecute($parsedrp);
									$nrowsrc = ocifetchstatement($parsedrp, $resultsrp);

								?>
                              <select class="cajaPequena" id="ciclof2" name="ciclof2" onChange="actua_llave2();" tabindex="1" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
                                <option value=0 >Ciclo</option>
                                <?php
									$contador=0;
									while ($contador < $nrowsrc ) { ?>
                                <option value=<?php echo $resultsrp["PERFACT_CICLO"][$contador] ?> <? if ( $resultsrp["PERFACT_CICLO"][$contador]==$ciclof2) { echo "selected"; } ?> > <?php echo $resultsrp["PERFACT_CICLO"][$contador] ?></option>
                                <? $contador++;
									} ?>
                            </select>
                            <input name="versionbusca" class="cajaMicro" type="text" id="versionbusca" value="<?php echo $versionbusca ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" size="2" maxlength="2" ></td>
							
							
						  <td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td></td>
							<td></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>					
					
					
			        </table>
				</form>
			</div>		
		
				<div id="botonBusqueda">
						<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
						  <td width="50%" align="left" valign="middle">Registros de Procesos : <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_rows[0]?>"></td>
							<td width="50%" align="right" valign="middle"> 					
                            
                         <!--   <input type="button" id="aexcel" width="10" height="22" value="Excel" onMouseOver="style.cursor=cursor" /> -->
                            <input type="checkbox" name="refre" id="refre" onChange="refresca_automatico();" value=<? echo $refre?> >
                            <input type="button" id="actualizar" width="10" height="22" value="Actualizar" onClick="actualizar()" onMouseOver="style.cursor=cursor" />
                            <input type="button" id="buscar" width="10" height="22" value="Buscar" onClick="buscar()" onMouseOver="style.cursor=cursor" />
                            <input type="button" id="limpiar" width="10" height="22" value="Limpiar" onClick="limpiar()" onMouseOver="style.cursor=cursor" />
						</td>
						</tr>
					</table>		
	      </div>
		    <input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
			</form>
			<div id="HeaderResultados">

		  <table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
				  <tr class="cabeceraTabla">
						
						<td width="20%">LLAVE</td>
						<td width="6%">VER</td>
						<td width="23%">PROCESO</td>
						<td width="4%">EST</td>
						<td width="9%">INICIO</td>
						<td width="8%">FIN</td>
						<td width="8%">CLIENTES</td>
						<td width="9%">MONTO</td>
						<? if ( trim($usuariogrupo)!='consultaslogwf'  ) { ?>
							<td width="4%">REP</td>
						<? } ?>
						<td width="3%">&nbsp;</td>	
									
						<? if ( strtoupper($usuariouser)=='SUPERFACT' ) { ?>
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
							
								$estadop=$result_array[7];
								if ( $estadop==1 ) { $imagens= "sem_pro.png"; }
								if ( $estadop==2 ) { $imagens= "sem_ok.png";  }
								if ( $estadop==3 ) { $imagens= "sem_err.png"; }
								if ( $estadop==99 ) { $imagens= "error1.png"; }
								
								$dia=substr($result_array[3],0,2);
								$mes=substr($result_array[3],3,3);
								$anoo=substr($result_array[3],7,2);
								
								if ($mes=='ENE' or $mes=='JAN') { $mesn='01'; }
								if ($mes=='FEB' or $mes=='FEB') { $mesn='02'; }
								if ($mes=='MAR' or $mes=='MAR') { $mesn='03'; }
								if ($mes=='ABR' or $mes=='APR') { $mesn='04'; }
								if ($mes=='MAY' or $mes=='MAY') { $mesn='05'; }
								if ($mes=='JUN' or $mes=='JUN') { $mesn='06'; }
								if ($mes=='JUL' or $mes=='JUL') { $mesn='07'; }
								if ($mes=='AGO' or $mes=='AUG') { $mesn='08'; }
								if ($mes=='SEP' or $mes=='SEP') { $mesn='09'; }
								if ($mes=='OCT' or $mes=='OCT') { $mesn='10'; }
								if ($mes=='NOV' or $mes=='NOV') { $mesn='11'; }
								if ($mes=='DIC' or $mes=='DEC') { $mesn='12'; }
								if ($anoo=='10') { $anoo='2010'; }
								if ($anoo=='11') { $anoo='2011'; }
								if ($anoo=='12') { $anoo='2012'; }
								
								$fecf=$dia."-".$mesn."-".$anoo;
								
								$lallave=$result_array[1]."_".$result_array[2]."_".$result_array[0]."_".$fecf."_".$result_array[4];
								
								$diae=substr($result_array[8],0,2);
								$mese=substr($result_array[8],3,3);
								$anooe=substr($result_array[8],7,2);
								
								$fecestado=cambiafecha($diae, $mese, $anooe, 2); 
								
								// ==================================================================================
								// SACA CANTIDAD DE CLIENTES Y MONTO PARA CADA VALIDACION Y LA PRESENTA EN PANTALLA
								// ==================================================================================
								$anoc=$result_array[1];
								$periodoc=$result_array[2];
								$cicloc=$result_array[0];
								$versionc=$result_array[4];
								
								$sql =" SELECT * ";
								$sql.=" FROM ".$prefijo."VF_resumen";
								$sql.=" WHERE CICLO=$cicloc and ANO=$anoc and PERIODO=$periodoc and VERSION=$versionc AND ";
								$sql.=" FECHAPROCESO=to_date('".$fecf."','DD-MM-YYYY') ";

								$parsedr = OCIParse($conexion, $sql);			
								ociexecute($parsedr);
								$nrowsr = ocifetchstatement($parsedr, $resultsccli);								
								
								if ( $nrowsr>0 && $result_array[5]==99 ) {
									$numclientes=$resultsccli["TOTALFC"][0];
									$montofac=$resultsccli["TOTALFM"][0];
									$numclientes=number_format($numclientes,0,",",".");
									$montofac=number_format($montofac,0,",",".");
								} else {
									$numclientes=$resultsccli["TOTALV$result_array[5]C"][0];
									$montofac=$resultsccli["TOTALV$result_array[5]M"][0];
									$numclientes=number_format($numclientes,0,",",".");
									$montofac=number_format($montofac,0,",",".");
								}
								// ========================================================
								// ========================================================
								
								if ( $p===0 ) { 
									$p=1; 
									?><script>
										//===================================================
										// Se actualiza la fecha de proceso con la ultima
										//===================================================
										document.getElementById("fechaproceso").value="<? echo $fecf; ?>";
										
										//================================================
										// Se actualiza el comobo ciclo con el ultimo proceso 
										//================================================
										largo=document.getElementById("cliof").length;
										for(var i=0; i<largo; i++){
											codciclo=document.getElementById("cliof").options[i].value;
										
											if ( codciclo==<? echo $cicloc ?> ) {
												document.getElementById("cliof").options[i].selected = true;
											}	
										}	

										//================================================
										// Se actualiza el comobo resumen con el ultimo proceso 
										//================================================
										largo=document.getElementById("datgraf").length;
										for(var i=0; i<largo; i++){
											codresumen=document.getElementById("datgraf").options[i].value;
										
											if ( codresumen=='<?php echo $anoc."_".$periodoc."_".$cicloc."_".$versionc."_".$fecf?>' ) {
												document.getElementById("datgraf").options[i].selected = true;
											}	
										}										

										actua_llave2();		
										
									</script><?	
								} 
								if ($j % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
								<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
									<td width="4%"><div align="center"><? echo $result_array[1]?></div></td>
									<td width="5%"><div align="left"><? echo $result_array[2]?></div></td>
									<td width="4%"><div align="left"><? echo $result_array[0]?></div></td>
									<td width="7%"><div align="left"><? echo $result_array[3]?></div></td>
									<td width="6%"><div align="left"><? echo $result_array[4]?></div></td>
									<td width="23%"><div align="left"><? echo "(".$result_array[5].") ".$result_array[6]?></div></td>
									<td width="4%"><div align="center">
										<a href="#">
											<img src="../img/<?php echo $imagens ?>" onClick="verestado('<? echo $fecestado ?>','<? echo $estadop ?>', '<? echo $result_array[5] ?>', '<?php echo $lallave ?>')" width="18" height="18" border="0" title="Estado"></div>
										</a>
									</td>
									<td width="9%"><div align="center"><? echo $fecestado?></div></td>
									<td width="8%"><div align="center"><? echo $result_array[9]?></div></td>
									<td width="8%"><div align="center"><? echo $numclientes?></div></td>
									<td width="9%"><div align="center"><? echo $montofac?></div></td>
							
									<? if ( trim($usuariogrupo)!='consultaslogwf'  ) { ?>
										<td width="4%"><div align="center">
									
										<a href="#">
										<img src="../img/convertir.png" width="16" height="16" border="0" onClick="repetir('<? echo $estadop ?>', '<? echo $result_array[5] ?>', '<?php echo $lallave ?>')" title="Repetir">
										</a>
										</div></td>
										
									<? } ?>									
									
									<td width="3%">
										<div align="center"><a href="#">
											<img src="../img/excel.jpg" width="16" height="16" border="0" onClick="ver_detalle(<?php echo $result_array[5]?>, '<?php echo $lallave ?>' )" title="Ver Detalle"></a>
										</div>
									</td>
									
									<? if ( strtoupper($usuariouser)=='SUPERFACT' ) { ?>
										<td width="3%">
											<div align="center"><a href="#">
												<img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_reg(<?php echo $result_array[7]?>, <?php echo $result_array[5]?>, '<?php echo $lallave ?>' )" title="Ver Detalle"></a>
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

			<div class="navigation" align="center">
				
                <?
				
						$pages = intval($total_rows[0]/$limit); 
				 
			// $pages now contains total number of pages needed 
			// unless there is a remainder from division  
			if ($total_rows[0]%$limit) { 
				// has remainder so add one page  
				$pages++; 
			} 

			// Don't display PREV link if on first page 
			if ($offset!=0) {   
				$prevoffset=$offset-$limit; 
				echo   "<a href=\"index.php?offset=0&codproceso=$codproceso&llave=$llave&cadena_busqueda=$cadena_busqueda\"><|</a> &nbsp; \n", "<a href=\"index.php?offset=$prevoffset&codproceso=$codproceso&llave=$llave&cadena_busqueda=$cadena_busqueda\">< Anterior</a> &nbsp; \n"; 
			} 
			
			for ($i=1;$i<=$pages;$i++) { 
				// Check if on current page 
				if (($offset/$limit) == ($i-1)) { 
					// $i is equal to current page, so don't display a link 
					echo $i.'/'.$pages."&nbsp"; 
				} else { 
					// $i is NOT the current page, so display a link to page $i 
					$newoffset=$limit*($i-1); 
					//echo  "<a href=\"index.php?offset=$newoffset&codproceso=$codproceso&llave=$llave\">$i</a> &nbsp; \n"; 
				} 
			} 

			// Check to see if current page is last page 
			if (!((($offset/$limit)+1)==$pages) && $pages!=1) { 
				// Not on the last page yet, so display a NEXT Link 	
				$newoffset=$offset+$limit; 
				
				echo   "<a href=\"index.php?offset=$newoffset&codproceso=$codproceso&llave=$llave&cadena_busqueda=$cadena_busqueda\"> Siguiente ></a><p>\n"; 
			} 		
				
			?>
			
                
                
			</div>

            <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>

		</div>	
		
						
		
	</body>
</html>
