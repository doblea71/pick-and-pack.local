<?php 
	header('Content-Type: text/html; charset=UTF-8');
    include ("../conectar.php"); 

	$accion=$_GET["accion"];
	if (!isset($accion)) { $accion=""; } 
	$id=$_GET["id"];
	$id_tabla=$_GET["id_tabla"];
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$busqueda = " SELECT * ";
	$busqueda.= " FROM mantenedor ";
	$busqueda.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda.= " ORDER BY orden ASC ";
	$rs_comprobar=mysql_query($busqueda);
	$tabla=mysql_result($rs_comprobar,0,"tabla");		
	$descripcion=mysql_result($rs_comprobar,0,"descripcion");		

	// MODIFICAR REGISTRO
	if ($accion=="modificar" or $accion=="ver") {
		//=============================================================
		//     SE CREA LA SENTENCIA DE BUSQUEDA PARA EL SELECT    
		//=============================================================
		$contador=0;
		$sql_busqueda = "SELECT ";
		while ( $contador < mysql_num_rows($rs_comprobar) ) { 
			$editar=mysql_result($rs_comprobar,$contador,"editar");		
			$indice=mysql_result($rs_comprobar,$contador,"indice");		
			if ( $editar==1 ) {
				$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
				$sql_busqueda.= $nombre_campo.", ";
			}
			if ( $indice==1 ) {	
				$nombreindice=mysql_result($rs_comprobar,$contador,"nombre_campo"); 
			}
			$contador++;
		} 
		$sql_busqueda = substr( $sql_busqueda, 0, strlen($sql_busqueda)-2 );
		$sql_busqueda.= " FROM ".$tabla." WHERE ".$nombreindice."='".$id."'";
		$rs_datos=mysql_query($sql_busqueda);
	}
	
	// NUEVO REGISTRO
	if ($accion=="nuevo") {
		$cadena_devuelta=$_GET["cadena_devuelta"];	
		if ( isset($cadena_devuelta) ) {
			// DEVUELTA DE GRABAR
		    $cadena_devuelta=str_replace("",",",$cadena_devuelta);
			$array_cadena_devuelta=split("~",$cadena_devuelta);  
		} else {
			$cadena_devuelta="";
		}
	}	
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos_mantenedor.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">		
		<script type="text/javascript" src="../funciones/validarut.js"></script>	
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<meta charset=utf-8">					
		<script language="javascript">
		
		function cancelar() {
			cadena_busqueda=document.getElementById("cadena_busqueda").value;			
			id_tabla=document.getElementById("id_tabla").value;			
			//location.href="index.php?cadena_busqueda=" + cadena_busqueda + "&id_tabla=" + id_tabla;
			location.href="../../fm.php?p="+id_tabla+"&cadena_busqueda="+cadena_busqueda;
		}     
		
		var cursor;
		if (document.all) {
		// Esta utilizando EXPLORER
		cursor='hand';
		} else {
		// Esta utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function valida() {
			document.getElementById("formulario").submit(); 
		}		

		function validacion( campo, validacion ) {
			if ( validacion=='valida_rut' ) {
				rr=document.getElementById(campo).value;			
				var resultado=Rutdv(rr,campo);
			}
		}		

		function validar_dato( tipo, campo ) {
			nuevovalor=''; error=false;
			caracteres=document.getElementById(campo).value;
			if ( tipo=='N') {
				for ( i=0; i<caracteres.length; i++ ) {
					letra=caracteres.substr(i,1);
					if ( letra=='0' || letra===0 || letra==1 || letra==2 || letra==3 || letra==4 || letra==5 || letra==6 || letra==7 || letra==8 || letra==9 ) { 
						nuevovalor=nuevovalor+letra;
					} else {
						error=true;
					}	
				}
				if ( error===true ) { alert ("Ingrese solo numeros..."); }
				document.getElementById(campo).value=nuevovalor;
			}
			if ( tipo=='T') {
				for ( i=0; i<caracteres.length; i++ ) {
					letra=caracteres.substr(i,1);
					if ( letra!='0' && letra!==0 && letra!=1 && letra!=2 && letra!=3 && letra!=4 && letra!=5 && letra!=6 && letra!=7 && letra!=8 && letra!=9 ) { 
						nuevovalor=nuevovalor+letra;
					} else {
						error=true;
					}	
				}
				if ( error===true ) { alert ("Ingrese solo caracteres..."); }
				document.getElementById(campo).value=nuevovalor;
			}
		}			

		function inicio( accion ) {
		//	if (accion=="nuevo") {
		//		document.getElementById("nombre").focus();
		//	} 
		//	if (accion=="modificar") {
		//		document.getElementById("nombre").focus();
		//	}
		}		
		
		</script>
	</head>
	<body onload=inicio('<?php echo $accion ?>')>
		<div id="wrapper">
			<div id="zonaContenido">
				<div align="center">
					<?php if ($accion=="nuevo") { ?>	<div id="tituloForm" class="header"><div id="titad" class="centro_header">INGRESE UN NUEVO REGISTRO EN LA TABLA DE <? echo $descripcion;?></div></div> <?php } ?>
					<?php if ($accion=="modificar") { ?> <div id="tituloForm" class="header"><div id="titac" class="centro_header">MODIFICAR <? echo $descripcion;?></div></div> <?php } ?>
					<?php if ($accion=="ver") { ?> <div id="tituloForm" class="header"><div id="titacd" class="centro_header">VER <? echo $descripcion;?></div></div> <?php } ?>
					<div id="frmBusqueda">
						<form id="formulario" name="formulario" method="post" action="guardar.php">
							<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
								<tr><td></td></tr>
								<?php 
									$contador=0;
									while ( $contador < mysql_num_rows($rs_comprobar) ) { 

										$editar=mysql_result($rs_comprobar,$contador,"editar");		
										if ( $editar==1 ) {	
											$titulo=mysql_result($rs_comprobar,$contador,"titulo");	
											$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
											$indice=mysql_result($rs_comprobar,$contador,"indice");	
											$obligatorio=mysql_result($rs_comprobar,$contador,"obligatorio");	
											$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
											$origen=mysql_result($rs_comprobar,$contador,"origen");	
											$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
											$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
											$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");	
											$validacion=mysql_result($rs_comprobar,$contador,"validacion");	
											$modificable=mysql_result($rs_comprobar,$contador,"modificable");	
											$largo=mysql_result($rs_comprobar,$contador,"largo");	
										
											if ( $accion=="modificar" or $accion=="ver" ) {    
												$valor=mysql_result( $rs_datos , 0, "$nombre_campo" );
												if ( trim($valor)=="" ) { $valor=""; }
											}
											if ( $accion=="nuevo" ) {    
												$valor=$array_cadena_devuelta[$contador];
												if ( trim($valor)=="" ) {
													if ( $tipo<>'N') {
														$valor = "";
													} else {
														$valor = 0;
													}			
												}			

												// ORIGEN=auto es para campos autollenado por ejemplo con la fecha del dia
												//==========================================================================
												if ( strtoupper(trim($origen))=="AUTO" ) { 
													$hoy=date("Y-m-d H:i:s");
													$hoy=date("Y-m-d");
													$valor = $hoy;
												}
												
											} ?>
											<tr>
												<td width="10%">&nbsp;</td>
												<td width="13%"><? echo strtoupper($titulo); ?></td>
												<td width="79%">
												
													<? if ( strtoupper(trim($origen))=="TABLA" ) { 
														if ( $validacion==2 ) {
															$where=" WHERE ".$nombre_tabla.".borrado=0 ";
														} else {
															$where="";
														}													
														$query_familias="SELECT ".$campo_id.", ".$campo_descripcion." FROM ".$nombre_tabla.$where." ORDER BY ".$campo_descripcion." ASC";
														$res_familias=mysql_query($query_familias);
														$contador_sel=0; ?>   
														<select id="<? echo $nombre_campo; ?>" name="<? echo $nombre_campo; ?>" <? if ( $indice==1 or $accion=="ver" or ($modificable==0 and $accion=="modificar")) { echo 'disabled="disabled"'; } ?> class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
															<option value="0">Seleccione <? echo $titulo; ?></option>
															<?php
															while ($contador_sel < mysql_num_rows($res_familias)) { ?>
																<option value="<?php echo mysql_result($res_familias,$contador_sel,$campo_id)?>" <?php if(mysql_result($res_familias,$contador_sel,$campo_id) == $valor) echo "selected"; ?> ><?php echo mysql_result($res_familias,$contador_sel,$campo_descripcion)?></option>
																<? $contador_sel++;
															} ?>				
														</select>	
														<? if ( ( $accion=="modificar" or $accion=="nuevo" ) and $obligatorio==1 ) { ?>   
															<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*) Campo obligatorio</b></a>									
														<? } ?>   
													<? } ?>   
													
													<? if ( strtoupper(trim($origen))=="LISTA" ) { 
														$array_nombres = split("~",$nombre_tabla);
														$array_valores = split("~",$campo_descripcion);
														$contador_sel=1; ?>   
														<select id="<? echo $nombre_campo; ?>" name="<? echo $nombre_campo; ?>" <? if ( $indice==1 or $accion=="ver" or ($modificable==0 and $accion=="modificar")) { echo 'disabled="disabled"'; } ?> class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
															<option value="0">Seleccione <? echo $titulo; ?></option>
															<?php
															while ( $contador_sel <= $campo_id ) { ?>
																<option value="<?php echo $array_valores[$contador_sel] ?>" <?php if( $array_valores[$contador_sel] == $valor) echo "selected"; ?> ><?php echo $array_nombres[$contador_sel] ?></option>
																<? $contador_sel++;
															} ?>				
														</select>	
														<? if ( ( $accion=="modificar" or $accion=="nuevo" ) and $obligatorio==1 ) { ?>   
															<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*) Campo obligatorio</b></a>									
														<? } ?>   
													<? } ?>   
													
													<? if ( strtoupper(trim($origen))=="" OR strtoupper(trim($origen))=="AUTO" ) { ?>
														<input id="<? echo $nombre_campo; ?>" <? if ( $indice==1 or $accion=="ver" or $tipo=="D" or ($modificable==0 and $accion=="modificar")) { echo "readonly"; } ?> onChange="validacion('<? echo $nombre_campo; ?>','<? echo $validacion; ?>');" onKeyup="validar_dato('<? echo $tipo; ?>','<? echo $nombre_campo; ?>');" name="<? echo $nombre_campo; ?>" type="text" class="cajaGrande" maxlength="<? echo $largo; ?>" value="<? echo $valor; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
														<? if ( $tipo=="D" and  ( $accion=="modificar" or $accion=="nuevo" ) ) { ?>   
															<img src="../img/calendario.png" name="<? echo "i".$nombre_campo; ?>" width="16" height="16" border="0" align="absmiddle" id="<? echo "i".$nombre_campo; ?>" onMouseOver="this.style.cursor='pointer'" >

															<? if ( $modificable==1 ) { ?> 															
																<script type="text/javascript">
																	Calendar.setup(
																		{
																		inputField : "<? echo $nombre_campo; ?>",
																		ifFormat   : "%Y-%m-%d",
																		button     : "<? echo "i".$nombre_campo; ?>"
																		}
																	);
																</script>
															<? } ?>   
														<? } ?>   
														<? if ( ( $accion=="modificar" or $accion=="nuevo" ) and $obligatorio==1 ) { ?>   
															<a style="color: #FF0F0F;text-align:left;" ><b>&nbsp;(*) Campo obligatorio</b></a>									
														<? } ?>   
													<? } ?>   
													
												</td>
												<td align="left" valign="bottom"></td>
											</tr>
										<? }
										$contador++;
									} 
								?>
								<tr><td></td></tr>
							</table>
						</div>
						<div id="botonBusqueda">
							<? if ( $accion=="modificar" or $accion=="nuevo" ) { ?> 
								<input type="button" class="botones" id="aceptar" width="100" height="22" value="Guardar Cambios" onClick="valida()" onMouseOver="style.cursor=cursor" />
							<? } ?> 
							<input type="button" class="botones" id="Salir" width="100" height="22" value="Volver" onClick="cancelar()" onMouseOver="style.cursor=cursor" />
							<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden">		
							<input id="accion" name="accion" value="<?php echo $accion ?>" type="hidden">
							<input id="id" name="id" value="<?php echo $id ?>" type="hidden">
							<input id="id_tabla" name="id_tabla" value="<?php echo $id_tabla ?>" type="hidden">
						</div>
						<div id="lineaResultadoDumy">
							<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
								<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
							</iframe>
						</div>					  
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
