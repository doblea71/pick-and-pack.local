<?php
	header('Content-type: text/html; charset=utf-8');
	$pat=$_SERVER['DOCUMENT_ROOT'];
	include ( "$pat/raiz.php" );
	$pat=$pat.$laraiz;
	
	require_once "$pat/fm/funciones/PHPPaging.lib.php";
	include ( "$pat/fm/conectar.php" );
	include ("../funciones/trae_parametros.php");		

	$uj=$_GET["uj"];
	if (!isset($uj)) { 
		include ( "$pat/fm/usuarioj.php" );
	} else {
		include ( "$pat/fm/usj.php" );
	}
	
	$altoventanascroll=275;
	//$altoventanascroll=400;
	$filasxpagina=9;
	//$filasxpagina=6;
	$haycheck="NO";	
	
	//=====================================================
	//      PARAMETRO DE ENTRADA PARA CAMPOS DE BUSQUEDA
	//=====================================================
	$puntero_entrada=$_GET["puntero_entrada"];

	$id_tabla=$_GET["id_tabla"];
	if (!isset($id_tabla)) { 
		exit;
	}
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda_param.= " ORDER BY orden ASC ";
	$rs_comprobar=mysql_query($busqueda_param);

	if ( 0===mysql_num_rows($rs_comprobar) ) { 
		exit;
	}	
	 
	//=============================================================
	//     SE CREA LA SENTENCIA DE BUSQUEDA PARA EL SELECT    
	//=============================================================
	$contador=0; $ordenlista=0; $join=""; $nombre_funcion="";
	$order=" ORDER BY ";
	$sql_busqueda = "SELECT ";
	$tabla=mysql_result($rs_comprobar,$contador,"tabla");	
	
	$archivodefuncion=mysql_result($rs_comprobar,$contador,"archivodefuncion");	
	$nombrefuncion=mysql_result($rs_comprobar,$contador,"nombrefuncion");	
	
	$habilita_header=trim(mysql_result($rs_comprobar,$contador,"habilita_header"));	
	
	$descripcion=mysql_result($rs_comprobar,$contador,"descripcion");		
	$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");		
	while ( $contador < mysql_num_rows($rs_comprobar) ) { 
		$listar=mysql_result($rs_comprobar,$contador,"listar");		
		$editar=mysql_result($rs_comprobar,$contador,"editar");		
		$indice=mysql_result($rs_comprobar,$contador,"indice");		
		$ordenadopor=mysql_result($rs_comprobar,$contador,"ordenadopor");	
		$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
		$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
		$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
		$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
		$origen=mysql_result($rs_comprobar,$contador,"origen");	
		$hijo=mysql_result($rs_comprobar,$contador,"hijo");	
		$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");	
		
		if ( ( $listar==1 or $editar==1 or $indice==1 ) and $origen<>"FUNCION" ) {
			if ( $origen=="JOIN" ) { 
				$sql_busqueda.= $nombre_tabla.".".$campo_descripcion.", ";
				$join.= " LEFT JOIN ".$nombre_tabla." ON ".$nombre_tabla.".".$campo_id."=".$tabla.".".$nombre_campo;				
			} else {
				$sql_busqueda.= $tabla.".".$nombre_campo.", ";
			}			
		}	
		if ( $hijo<>"" ) { $nombre_campo_hijo=$hijo; $nombre_campo_padre=$nombre_campo; } 
		if ( $indice==1 ) { $nombre_indice=$nombre_campo; } 
		if ( $tipo=="J" ) { $join=" LEFT JOIN ".$nombre_tabla." ON ".$nombre_tabla.".".$campo_id."=".$tabla.".".$nombre_indice; } 
		if ( $tipo=="K" and $listar==1 ) { $haycheck="SI"; } 
		
		if ( $ordenadopor==1 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." ASC"; } 
		if ( $ordenadopor==2 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." DESC"; } 

		if ( $origen=="FUNCION" ) {
			$nombre_funcion=$nombre_tabla;
		}
		
		$contador++;
	} 
	$sql_busqueda = substr( $sql_busqueda, 0, strlen($sql_busqueda)-2 );
	$sql_busqueda.= " FROM ".$tabla;
	
	if ( $nombre_funcion<>"" ) { require_once $nombre_funcion.'.php'; }
	if ( $join<>"" ) { $sql_busqueda.= $join; }
	
	//=======================================================================
	//     Recepcion de parametros de busqueda y configuracion de WHERE    
	//=======================================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$where=" WHERE 1=1"; 
	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"" or $puntero_entrada<>"" ) {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		
		$cont_para=1; $contador=0; 
		while ( $contador < mysql_num_rows($rs_comprobar) ) { 
			$busqueda=mysql_result($rs_comprobar,$contador,"busqueda");		
			$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
			$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
			$origen=mysql_result($rs_comprobar,$contador,"origen");	
			$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");	
			$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
			$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
			$indice=mysql_result($rs_comprobar,$contador,"indice");		
			$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");		
			$puntero=mysql_result($rs_comprobar,$contador,"puntero");		
			
			if ( $indice==1 ) { $nombre_indice=$nombre_campo; } 
			if ( $puntero==1 and $puntero_entrada<>"" ) { 
				if ( $tipo=="A" or $tipo=="T" or $tipo=="D" ) {
					$where.=" AND ".$tabla.".".$nombre_campo."='".$puntero_entrada."'"; 
				} 
				if ( $tipo=="N" or $tipo=="B" ) {
					$where.=" AND ".$tabla.".".$nombre_campo."=".$puntero_entrada; 
				} 
			} 
			if ( $busqueda==1 ) {
				if ( trim($array_cadena_busqueda[$cont_para])<>"" and trim($array_cadena_busqueda[$cont_para])<>'0' ) {
					if ( $tipo=="A" or $tipo=="T" or $tipo=="K" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND upper(".$nombre_tabla.".".$campo_descripcion.") like '".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						} else {
							$where.=" AND upper(".$tabla.".".$nombre_campo.") like '".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						}						
					} 					
					if ( $tipo=="D" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$campo_descripcion."='$array_cadena_busqueda[$cont_para]'"; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."='$array_cadena_busqueda[$cont_para]'"; 
						}
					} 
					if ( $tipo=="N" or $tipo=="B" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$campo_descripcion."=".$array_cadena_busqueda[$cont_para]; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."=".$array_cadena_busqueda[$cont_para]; 
						}
					} 
					if ( $tipo=="J" ) {
						$where.=" AND ".$nombre_tabla.".".$campo_descripcion."=".$array_cadena_busqueda[$cont_para]; 
					} 
				}
				$cont_para++;
			}
			$contador++;
		} 		
	}

	// Funcion que realiza un filtro al Query principal
	// Se pued eincluir un query para filtrar registros en la tabla que no se requieren
	if ( $archivodefuncion<>"" ) { 
		require_once $archivodefuncion.'.php'; 
		$filtro_where = $nombrefuncion($uj, $id_tabla, $local_user, $tabla);
		$where.=$filtro_where;
	}
	
	if ( $borrado_logico==2 ) { $where.=" AND ".$tabla . ".borrado=0 "; }
	if ( $ordenlista==1 ) { $where.=$order; }
	
	$sql_busqueda.=$where;
	
	$oksql=param( 'sql_busqueda', 'estado' ); 
	if ( $oksql==1 ) {
		echo $sql_busqueda;
	}
	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($sql_busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina($filasxpagina);
		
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
		<title>Consulta <? echo $descripcion;?></title>
		<link href="../estilos/estilos_mantenedor.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">		
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">		
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" src="../funciones/validarut.js"></script>			
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			function aexcel( idtabla ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;	
				location.href="excel.php?cadena_busqueda="+cadena_busqueda + "&id_tabla=" + idtabla;
			}		
			
			function carga_archivo_csv( idtabla ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;	
				//location.href="carga_archivo.php?cadena_busqueda="+cadena_busqueda + "&id_tabla=" + idtabla;
				miPopup = window.open("carga_archivo.php?cadena_busqueda="+cadena_busqueda + "&id_tabla=" + idtabla,"miwin","width=700,height=400,scrollbars=yes");						
			}
			
			function validacion( campo, validacion ) {
				if ( validacion=='valida_rut' ) {
					rr=document.getElementById(campo).value;			
					var resultado=Rutdv(rr,campo);
				}
			}			
			
			function nuevo( idtabla ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;	
				location.href="editar.php?cadena_busqueda="+cadena_busqueda + "&accion=nuevo" + "&id_tabla=" + idtabla;
			}
			
			function ver( id, idtabla ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar.php?id=" + id + "&cadena_busqueda=" + cadena_busqueda + "&accion=ver"+ "&id_tabla=" + idtabla;
			}		
			
			function modificar( id, idtabla ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="editar.php?id=" + id + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar"+ "&id_tabla=" + idtabla;
			}		
			
			function eliminar( id, idtabla ) {
				if ( confirm("Va a eliminar el registro, desea continuar?...") ) {
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="guardar.php?id=" + id + "&cadena_busqueda=" + cadena_busqueda + "&accion=baja"+ "&id_tabla=" + idtabla;
				}
			}	
			
			function CambiaColor(esto,fondo,texto) {
				esto.style.background=fondo;
				esto.style.color=texto;
			}

			function CambiaColor2(esto,texto,colorfondo) {
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}
			
			function hacer_cadena_busqueda() {
				cadena_campos = document.getElementById("cadena_campos").value;
				arreglocampos = cadena_campos.split('~');
				largo=arreglocampos.length;
				cadena = "~";
				for ( i=0; i<largo-1; i++ ) {
					cadena = cadena + document.getElementById(arreglocampos[i]).value + "~";
				}			
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				id_tabla=document.getElementById("id_tabla").value;
				location.href="../../fm.php?p="+id_tabla+"&cadena_busqueda="+cadena_busqueda;
			}			
				
			function limpiar() {
				cadena_campos = document.getElementById("cadena_campos").value;
				origencampos = document.getElementById("origencampos").value;
				arregloorigenc = origencampos.split('~');
				arreglocampos = cadena_campos.split('~');
				largo=arreglocampos.length;
				for ( i=0; i<largo-1; i++ ) {
					if ( arregloorigenc[i]=='' || arregloorigenc[i]=='JOIN' || arregloorigenc[i]=='AUTO' ) {
						document.getElementById(arreglocampos[i]).value="";
					} 
					if ( arregloorigenc[i]=='TABLA' ) {
						document.getElementById(arreglocampos[i]).value=0;
					} 
				}			
				buscar();
			}				
				
			function inicio( ) {
				cadena_campos = document.getElementById("cadena_campos").value;
				arreglocampos = cadena_campos.split('~');
				document.getElementById(arreglocampos[0]).focus();
			}		
			
			function cambia_estado( id, nombreindice, id_tabla, nombrecampo, dato, todos ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="cambiaestado.php?id=" + id + "&cadena_busqueda=" + cadena_busqueda + "&id_tabla=" + id_tabla + "&nombreindice=" + nombreindice + "&nombrecampo=" + nombrecampo + "&dato=" + dato + "&todos=" + todos;
			}	
			
			function marca_reg( id, nombreindice, id_tabla, nombrecampo, dato ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="marca_registro.php?id=" + id + "&cadena_busqueda=" + cadena_busqueda + "&id_tabla=" + id_tabla + "&nombreindice=" + nombreindice + "&nombrecampo=" + nombrecampo + "&dato=" + dato;
			}	
			
			function limpiamarcas( id_tabla ) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;			
				location.href="limpia_marcas.php?id_tabla=" + id_tabla + "&cadena_busqueda=" + cadena_busqueda;
			}				
			
			function verimagen( imagen ) {
				miPopup = window.open( "ver_imagen.php?imagen=" + imagen, "miwin", "width=420,height=420,scrollbars=yes" );
			}				
			
			//==============================================
			// INVOCA FUNCION DESDE BOTON
			//==============================================
			function ejecuta_boton( usuario, parametro, nombrescript, tipoejecucion, idtabla, ancho, alto ) {
				cadena_busqueda=hacer_cadena_busqueda();	
				cadena_campos=document.getElementById("cadena_campos").value;	
				if ( tipoejecucion=='W' ) {
					miPopup = window.open( nombrescript+".php?" + "idtabla=" + idtabla + "&id_usuario=" + usuario + "&parametro=" + parametro + "&cadena_busqueda=" + cadena_busqueda, "miwin","width="+ancho+",height="+alto+",scrollbars=yes");
				}
				if ( tipoejecucion=='P' ) {
					location.href = nombrescript + ".php?" + "idtabla=" + idtabla + "&id_usuario=" + usuario + "&parametro=" + parametro + "&cadena_busqueda=" + cadena_busqueda;
				}				
				if ( tipoejecucion=='F' ) {
					location.href = nombrescript + ".php?" + "idtabla=" + idtabla + "&id_usuario=" + usuario + "&parametro=" + parametro + "&cadena_busqueda=" + cadena_busqueda;
				}				
				if ( tipoejecucion=='B' ) {
					miPopup = window.open( nombrescript+".php?" + "idtabla=" + idtabla + "&id_usuario=" + usuario + "&registro=" + registro + "&cadena_busqueda=" + cadena_busqueda, "frame_datos","width=0,height=0,scrollbars=yes");
				}
			}		
			
			//==============================================
			// INVOCA FUNCION DESDE UNREGISTRO PARTICULAR
			//==============================================
			function ejecuta_boton_registro( usuario, nombrescript, tipoejecucion, registro, idtabla, ancho, alto ) {
				if ( tipoejecucion=='W' ) {
					miPopup = window.open( nombrescript+".php?" + "idtabla=" + idtabla + "&id_usuario=" + usuario + "&registro=" + registro, "miwin","width="+ancho+",height="+alto+",scrollbars=yes");
				}
				if ( tipoejecucion=='P' ) {
					location.href = nombrescript+".php?" + "idtabla=" + idtabla + "&registro=" + registro + "&id_usuario=" + usuario;
				}				
				if ( tipoejecucion=='F' ) {
					location.href = nombrescript+".php?" + "idtabla=" + idtabla + "&registro=" + registro + "&id_usuario=" + usuario;
				}				
				if ( tipoejecucion=='B' ) {
					miPopup = window.open( nombrescript+".php?" + "idtabla=" + idtabla + "&registro=" + registro + "&id_usuario=" + usuario, "frame_datos","width=0,height=0,scrollbars=yes");
				}
			}				
			
			//=====================================================================================
			// INVOCA FUNCION PARA SELECCION DE CAMPOS CON CHECKBOX y seleccion.php, tipo boton=2
			//=====================================================================================
			function ejecuta_seleccion( campo, nombrescript, tipoejecucion, registro, idtabla, ancho, alto ) {
				if ( tipoejecucion=='W' ) {
					miPopup = window.open( nombrescript+".php?idtabla=" + idtabla + "&registro=" + registro + "&campo=" + campo + "&selecciona=" + registro, "miwin","width="+ancho+",height="+alto+",scrollbars=yes");
				}
				if ( tipoejecucion=='P' ) {
					location.href = nombrescript+".php?idtabla=" + idtabla + "&registro=" + registro + "&campo=" + campo + "&selecciona=" + registro;
				}
			}				
			
			function funcion_link( tipo, campo, dato, ancho, alto, registro, idtabla ) {
				if ( tipo=='C') {
					document.getElementById(campo).value=dato;	
					document.getElementById(campo).focus();	
				}
				if ( tipo=='W') {
					miPopup = window.open( campo+".php?idtabla=" + idtabla + "&registro=" + registro, "miwin","width="+ancho+",height="+alto+",scrollbars=yes");
				}
				if ( tipo=='L') {
					miPopup = window.open( campo, "miwin","width="+ancho+",height="+alto+",scrollbars=yes");
				}
			}		
			
			function actualiza_hijo( idtabla, campo, hijo ) {
				indice_padre=document.getElementById(campo).value;			
				miPopup = window.open("llena_select.php?campo="+campo+"&idtabla="+idtabla+"&indice_padre="+indice_padre+"&hijo="+hijo,"frame_datos","width=700,height=80,scrollbars=yes");			
			}	
			
			//==============================================
			//       INVOCA FUNCION ORDENA POR COLUMNAS
			//==============================================
			function ordena_columna( id_tabla, id_campo ) {
				miPopup = window.open( "ordena_tabla.php?id_tabla=" + id_tabla + "&id_campo=" + id_campo, "frame_datos","width=0,height=0,scrollbars=yes");
			}				
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">TABLA DE <? echo $descripcion."  --- ( USUARIO: ".$usuarionombre." - PERFIL: ".$grupo_nombre." )";?></div>
			<form id="formulario" name="formulario" method="post" action="buscxxar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr><td></td></tr>
						<tr>
							<? $contador=0; $columnas=0; $cadena_campos=""; $origencampos=""; $idbusqueda=1;
							while ( $contador < mysql_num_rows($rs_comprobar) ) { 
								$busqueda=mysql_result($rs_comprobar,$contador,"busqueda");		
								$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
								$titulo=mysql_result($rs_comprobar,$contador,"titulo");	
								$origen=mysql_result($rs_comprobar,$contador,"origen");	
								$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
								$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
								$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");	
								$validacion=mysql_result($rs_comprobar,$contador,"validacion");	
								$tipo=mysql_result($rs_comprobar,$contador,"tipo");
								$habilita_excel=mysql_result($rs_comprobar,$contador,"habilita_excel");	
								$habilita_carga=mysql_result($rs_comprobar,$contador,"habilita_carga");	
								$habilita_nuevo=mysql_result($rs_comprobar,$contador,"habilita_nuevo");	
								$hijo=mysql_result($rs_comprobar,$contador,"hijo");	
								$padre=mysql_result($rs_comprobar,$contador,"padre");	
								$puntero=mysql_result($rs_comprobar,$contador,"puntero");	
								
								if ( $busqueda==1 ) {	
									$origencampos.=$origen."~";
									$cadena_campos.=$nombre_campo."~";
									if ( $columnas==0 ) { ?>
										<tr>
											<td width="2%"></td>
											<td width="11%"><? echo strtoupper($titulo); ?></td>
											<td width="38%">

												<? if ( strtoupper(trim($origen))=="TABLA" ) { 
													if ( $validacion==2 ) {
														$where=" WHERE ".$nombre_tabla.".borrado=0 ";
													} else {
														$where="";
													}
													if ( strtoupper(trim($tipo))=="J" ) { 
														$query_familias="SELECT DISTINCT ".$campo_descripcion." FROM ".$nombre_tabla.$where." ORDER BY ".$campo_descripcion." ASC";
														$campo_id=$campo_descripcion;	
													} else {
														$query_familias="SELECT ".$campo_id.", ".$campo_descripcion." FROM ".$nombre_tabla.$where." ORDER BY ".$campo_descripcion." ASC";
													}
													$res_familias=mysql_query($query_familias);
													$contador_sel=0; ?>   
													<select  <? if ( $hijo<>"" ) { echo 'onChange='.'"'.'actualiza_hijo'."('$id_tabla','$nombre_campo','$hijo')".'"'; } ?>  id="<? echo $nombre_campo; ?>" name="<? echo $nombre_campo; ?>" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
														<option value="0">Seleccione <? echo $titulo; ?></option>
														<?php
														if ( $padre=="" ) {
															while ($contador_sel < mysql_num_rows($res_familias)) { ?>
																<option value="<?php echo mysql_result($res_familias,$contador_sel,$campo_id)?>" 
																
																<?php 
																if( $puntero==1 and $puntero_entrada<>"" ) {
																	if( mysql_result($res_familias,$contador_sel,$campo_id) == $puntero_entrada ) { echo "selected"; } 
																} else {	
																	if( mysql_result($res_familias,$contador_sel,$campo_id) == $array_cadena_busqueda[$idbusqueda]) { echo "selected"; } 
																}
																?> 
																
																><?php echo mysql_result($res_familias,$contador_sel,$campo_descripcion)?></option>
																<? $contador_sel++;
															} 
														} ?>
														
													</select>													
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
												<? } ?>   											
												
												<? if ( strtoupper(trim($origen))=="" OR strtoupper(trim($origen))=="AUTO" OR strtoupper(trim($origen))=="JOIN" ) { ?>
													<input <? if ( $tipo=="D" ) { echo "readonly"; } ?> id="<? echo $nombre_campo; ?>" name="<? echo $nombre_campo; ?>" onChange="validacion('<? echo $nombre_campo; ?>','<? echo $validacion; ?>');" type="text" class="cajaGrande" maxlength="45" value="<? echo $array_cadena_busqueda[$idbusqueda]; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >

													<? if ( $tipo=="D" ) { ?>   
														<img src="../img/calendario.png" name="Image1<? echo $nombre_campo; ?>" width="16" height="16" border="0" align="absmiddle" id="Image1<? echo $nombre_campo; ?>" onMouseOver="this.style.cursor='pointer'" >
														<script type="text/javascript">
															Calendar.setup(
																{
																inputField : "<? echo $nombre_campo; ?>",
																ifFormat   : "%Y-%m-%d",
																button     : "Image1<? echo $nombre_campo; ?>"
																}
															);
														</script>
													<? } ?>   											
												
												<? } ?>   
											
											</td>
											<td width="1%"></td>										
											<? $columnas=1; $idbusqueda++;
										} else { ?>
											<td width="9%"><? echo strtoupper($titulo); ?></td>
											<td width="38%">
										
												<? if ( strtoupper(trim($origen))=="TABLA" ) { 
													if ( $validacion==2 ) {
														$where=" WHERE ".$nombre_tabla.".borrado=0 ";
													} else {
														$where="";
													}												
													if ( strtoupper(trim($tipo))=="J" ) { 
														$query_familias="SELECT DISTINCT ".$campo_descripcion." FROM ".$nombre_tabla.$where." ORDER BY ".$campo_descripcion." ASC";
														$campo_id=$campo_descripcion;	
													} else {
														$query_familias="SELECT ".$campo_id.", ".$campo_descripcion." FROM ".$nombre_tabla.$where." ORDER BY ".$campo_descripcion." ASC";
													}
													$res_familias=mysql_query($query_familias);
													$contador_sel=0; ?>   
													<select <? if ( $hijo<>"" ) { echo 'onChange='.'"'.'actualiza_hijo'."('$id_tabla','$nombre_campo','$hijo')".'"'; } ?> id="<? echo $nombre_campo; ?>" name="<? echo $nombre_campo; ?>" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
														<option value="0">Seleccione <? echo $titulo; ?></option>
														<?php
														if ( $padre=="" ) {
															while ($contador_sel < mysql_num_rows($res_familias)) { ?>
																<option value="<?php echo mysql_result($res_familias,$contador_sel,$campo_id)?>" 
																
																<?php 
																if( $puntero==1 and $puntero_entrada<>"" ) {
																	if( mysql_result($res_familias,$contador_sel,$campo_id) == $puntero_entrada ) { echo "selected"; }
																} else {	
																	if( mysql_result($res_familias,$contador_sel,$campo_id) == $array_cadena_busqueda[$idbusqueda]) { echo "selected"; }
																}
																?> 

																><?php echo mysql_result($res_familias,$contador_sel,$campo_descripcion)?></option>
														
														
																<? $contador_sel++;
															} 
														}?>				
													</select>													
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
												<? } ?>   											
												
												<? if ( strtoupper(trim($origen))=="" OR strtoupper(trim($origen))=="AUTO" OR strtoupper(trim($origen))=="JOIN" ) { ?>
													<input <? if ( $tipo=="D" ) { echo "readonly"; } ?> id="<? echo $nombre_campo; ?>" onChange="validacion('<? echo $nombre_campo; ?>','<? echo $validacion; ?>');" name="<? echo $nombre_campo; ?>" type="text" class="cajaGrande" maxlength="45" value="<? echo $array_cadena_busqueda[$idbusqueda]; ?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >

													<? if ( $tipo=="D" ) { ?>   
														<img src="../img/calendario.png" name="Image1<? echo $nombre_campo; ?>" width="16" height="16" border="0" align="absmiddle" id="Image1<? echo $nombre_campo; ?>" onMouseOver="this.style.cursor='pointer'" >
														<script type="text/javascript">
															Calendar.setup(
																{
																inputField : "<? echo $nombre_campo; ?>",
																ifFormat   : "%Y-%m-%d",
																button     : "Image1<? echo $nombre_campo; ?>"
																}
															);
														</script>
													<? } ?>   											

												<? } ?>   

											</td>
											<td width="1%"></td>
										</tr>
										<? $columnas=0; $idbusqueda++;
									}			
								}	
								$contador++;
							} ?>		
						</tr>
						<tr><td></td></tr>
							<!-- Este bloque corresponde al HEADER adicional -->
							<? 
								if ( strlen($habilita_header)>0 ) {	include ($habilita_header.'.php'); }
							?>
							<!------------------------------------------------->
						<tr><td></td></tr>
					</table>
				</div>
				<div id="botonBusqueda">
				
					<? 
					$query_botones = "SELECT * FROM man_botones WHERE id_tabla=$id_tabla AND habilitado=1 AND tipo=0";
					$res_botones=mysql_query($query_botones);
					$contador_botones=0;
					while ( $contador_botones < mysql_num_rows($res_botones) ) { 
					
						$tipo_botones = mysql_result($res_botones,$contador_botones,'tipo'); 
						$nombre_botones = mysql_result($res_botones,$contador_botones,'nombre'); 
						$script_botones = mysql_result($res_botones,$contador_botones,'script'); 
						$ancho = mysql_result($res_botones,$contador_botones,'ancho'); 
						$alto = mysql_result($res_botones,$contador_botones,'alto'); 
						$ejecuta_script = mysql_result($res_botones,$contador_botones,'ejecuta_script'); 
						
						$parametro = mysql_result($res_botones,$contador_botones,'campo'); 
						?>
						
						<input type="button" id="<?php echo $script_botones;?>" width="100" height="22" value="<?php echo $nombre_botones;?>" onClick="ejecuta_boton('<?php echo $uj;?>','<?php echo $parametro;?>','<?php echo $script_botones;?>','<?php echo $ejecuta_script;?>', '<? echo $id_tabla ?>', '<? echo $ancho ?>', '<? echo $alto ?>');" onMouseOver="style.cursor=cursor" />

						<? $contador_botones++;
					} ?>				

					<? if ( $permiso_carga==1 and $habilita_carga==1 ) { ?>		
						<input type="button" id="cargaa" width="100" height="22" value="Carga desde Archivo" onClick="carga_archivo_csv('<? echo $id_tabla ?>');" onMouseOver="style.cursor=cursor" />
					<? } ?>									
					<? if ( $permiso_excel==1 and $habilita_excel==1 ) { ?>		
						<input type="button" id="excel" width="100" height="22" value="Exportar a Excel" onClick="aexcel('<? echo $id_tabla ?>');" onMouseOver="style.cursor=cursor" />
					<? } ?>									
					<? if ( $permiso_agregar==1 and $habilita_nuevo==1 ) { ?>		
						<input type="button" id="nuevoreg" width="100" height="22" value="Agregar Registro" onClick="nuevo('<? echo $id_tabla ?>');" onMouseOver="style.cursor=cursor" />
					<? } ?>									
					<input type="button" id="buscard" width="100" height="22" value="Buscar" onClick="buscar()" onMouseOver="style.cursor=cursor" />
					<input type="button" id="limpiard" width="100" height="22" value="Limpiar" onClick="limpiar()" onMouseOver="style.cursor=cursor" />

				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de Registros :
								<input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>">
								<? if ( $haycheck=="SI" ) { ?>
									<input type="button" id="borram" width="100" height="22" value="Limpia registros marcados" onClick="limpiamarcas( '<? echo $id_tabla; ?>' )" onMouseOver="style.cursor=cursor" />
								<? } ?>
							</td>								
						</tr>
					</table>
				</div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
				<input type="hidden" id="cadena_campos" name="cadena_campos" value="<?php echo $cadena_campos ?>">
				<input type="hidden" id="origencampos" name="origencampos" value="<?php echo $origencampos ?>">
				<input type="hidden" id="id_tabla" name="id_tabla" value="<?php echo $id_tabla ?>">
				<div id="lineaResultadoDumy">
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
						<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>					
			</form>
			
			<div id="cabecera" class="header">Registros de la Tabla <? echo $descripcion." (".$id_tabla.")";?></div>	


			<div id="Resultados" style="overflow:auto;height:<? echo $altoventanascroll; ?>" name="text">
				
				<div id="HeaderResultados">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">	

						<!-- COMIENZO DE DESPLIEGUE DE TITULOS DE COLUMNAS  -->
						<!-- =============================================  -->
						<tr class="cabeceraTabla">
							<? $contador=0;
							while ( $contador < mysql_num_rows($rs_comprobar) ) { 
								$listar=mysql_result($rs_comprobar,$contador,"listar");		
								$titulo=mysql_result($rs_comprobar,$contador,"titulo");		
								$id_campo=mysql_result($rs_comprobar,$contador,"id_campo");		
								$habilita_ver = mysql_result($rs_comprobar,$contador,"habilita_ver");	
								$habilita_modificar=mysql_result($rs_comprobar,$contador,"habilita_modificar");	
								$habilita_eliminar=mysql_result($rs_comprobar,$contador,"habilita_eliminar");	
								if ( $listar==1 ) {	?>
								
									<!-- LINK ORDENA COLUMNA  -->
									<td ><b><a style="color: white;" onClick="ordena_columna( '<? echo $id_tabla; ?>','<? echo $id_campo; ?>' )"; href="#"><? echo strtoupper($titulo); ?></a></b></td>								
								
								<? }
								$contador++;
							} ?>		

							<? 
							$query_botones = "SELECT * FROM man_botones WHERE id_tabla=$id_tabla AND habilitado=1 AND ( tipo=1 or tipo=2 )";
							$res_botones=mysql_query($query_botones);
							$contador_botones=0;
							while ( $contador_botones < mysql_num_rows($res_botones) ) { ?>
								<td width="3%">&nbsp;</td> 		
								<? $contador_botones++;
							} ?>								
							
							<? if ( $habilita_ver==1 ) { ?>		
								<td width="3%">&nbsp;</td> 							
							<? } ?>									
							<? if ( $permiso_modificar==1 and $habilita_modificar==1 ) { ?>		
								<td width="3%">&nbsp;</td> 							
							<? } ?>									
							<? if ( $permiso_eliminar==1 and $habilita_eliminar==1 ) { ?>		
								<td width="3%">&nbsp;</td> 							
							<? } ?>									
						</tr>
						<!-- =============================================  -->
						
						<?php $contador_linea=0;
						while($datos = $paging->fetchResultado()) { 
							if ($contador_linea % 2) { $fondolinea="itemParTabla"; $colorfondo='#EBEDFE'; } else { $fondolinea="itemImparTabla"; $colorfondo='#F0E79A'; } ?>

							<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000', '<? echo $colorfondo; ?>')" >

								<!-- COMIENZO DE DESPLIEGUE DE COLUMNAS DE DATOS  -->
								<!-- ===========================================  -->
							
								<? $contador=0;
								while ( $contador < mysql_num_rows($rs_comprobar) ) { 
									$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");
									
									$habilita_ver = mysql_result($rs_comprobar,$contador,"habilita_ver");	
									$habilita_modificar=mysql_result($rs_comprobar,$contador,"habilita_modificar");	
									$habilita_eliminar=mysql_result($rs_comprobar,$contador,"habilita_eliminar");	
									
									$tipo=mysql_result($rs_comprobar,$contador,"tipo");		
									$indice=mysql_result($rs_comprobar,$contador,"indice");		
									$listar=mysql_result($rs_comprobar,$contador,"listar");		
									$origen=mysql_result($rs_comprobar,$contador,"origen");		
									$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");		
									$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");	
									$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
									
									$linkk=mysql_result($rs_comprobar,$contador,"linkk");	
									$tipo_link=mysql_result($rs_comprobar,$contador,"tipo_link");	
									$dato_link=mysql_result($rs_comprobar,$contador,"dato_link");	
									$ancho_link=mysql_result($rs_comprobar,$contador,"ancho_link");	
									$alto_link=mysql_result($rs_comprobar,$contador,"alto_link");	
									
									$valor=$datos[mysql_result($rs_comprobar,$contador,"nombre_campo")];
									
									if ( $indice==1 ) {	
										$nombreindice=mysql_result($rs_comprobar,$contador,"nombre_campo"); 
									}									
										
									if ( $origen=="TABLA" ) { 
										$query_familias="SELECT ".$campo_id.", ".$campo_descripcion." FROM ".$nombre_tabla." WHERE ".$campo_id."='".$valor."' ORDER BY ".$campo_descripcion." ASC";
										$res_familias=mysql_query($query_familias);
										if ( 0 < mysql_num_rows($res_familias) ) {
											$valor=mysql_result($res_familias,0,"$campo_descripcion");
										} else {
											$valor='';	
										}	
									}		
									
									if ( $origen=="FUNCION" ) { 
										$valor =  $campo_descripcion("$datos[$campo_id]");
									}		
									
									if ( strtoupper(trim($origen))=="LISTA" AND $tipo<>'B') { 
										$array_nombres = split("~",$nombre_tabla);
										$array_valores = split("~",$campo_descripcion);
										$contador_sel=1;  
										while ( $contador_sel <= $campo_id ) {
											if( $array_valores[$contador_sel] == $valor) { $valor=$array_nombres[$contador_sel]; }; 
											$contador_sel++;
										} 	
									}  									
									
									if ( $origen=="JOIN" ) { 
									// revisar
										//$valor = $datos[$nombre_tabla.$campo_descripcion];
										$valor = $datos[$campo_descripcion];
									}										
									
									if ( $listar==1 ) {	
									
										if ( $tipo=='B' ) {	
											if ($valor==0) { $imagens= "sem_err.png"; } else  { $imagens= "sem_ok.png"; }
											?><td><div align="center"><a href="#">
												<img src="../img/<?php echo $imagens ?>" width="16" height="16" border="0" onClick="cambia_estado( '<?php echo $datos[$nombre_indice]?>', '<?php echo $nombre_indice ?>', '<? echo $id_tabla ?>', '<? echo $nombre_campo ?>', <? echo $valor ?>, '<? echo $nombre_tabla ?>' )" title="Cambia Estado">
											</td></a></div><?						
										} else {
										
											if ( $tipo=='I' ) {	
												?><td><div align="center"><a href="#">
													<img src="../fotos/<?php echo $valor; ?>" width="<? echo $ancho_link; ?>" height="<? echo $alto_link; ?>" border="0" onClick="verimagen( '<?php echo $valor; ?>' );" title="Ver imagen">
												</td></a></div><?						
											} else {
											
												if ( $tipo=='K' ) {	
													?><td width="3%"> <div align="center">
														<input type="checkbox" name="ele" id="ele" onClick="marca_reg( '<?php echo $datos[$nombre_indice];?>', '<?php echo $nombre_indice; ?>', '<? echo $id_tabla; ?>', '<? echo $nombre_campo; ?>', '<? echo $valor; ?>' )"   <? if ( $valor=='S' ) { echo "checked"; } ?> style="border:0">
													</td></div><?						
												} else {
												
													if ( trim($valor)=="" ) { $valor="&nbsp;"; } 
													
													if ( $linkk==1 ) {
														if ( $tipo_link=='' ) {
															?><td><? echo $valor; ?></td> <?
														} else {
															?><td><a onClick="funcion_link( '<? echo $tipo_link; ?>', '<? echo $dato_link; ?>','<? echo $valor; ?>','<? echo $ancho_link; ?>','<? echo $alto_link; ?>','<?php echo $datos[$nombre_indice];?>', '<? echo $id_tabla; ?>')"; href="#"><? echo $valor; ?></a></td> <?
														}
													} else {
													
														if ( $tipo=='N' ) { 
															?><td align="right"><? echo number_format($valor,0,",","."); ?></td> <?
														} else {
															?><td><? echo $valor; ?></td> <?
														}

													}		
												}
											}
										}	
									}

									$contador++;
								} ?>	
								
								<!-- FIN DESPLIEGUE DE COLUMNAS DE DATOS  -->
								<!-- ===================================  -->
								
								<!-- COMIENZO DE DESPLIEGUE DE BOTONES DE LA DERECHA  -->
								<!-- ===============================================  -->

								<? 
								$query_botones = "SELECT * FROM man_botones WHERE id_tabla=$id_tabla AND habilitado=1 AND ( tipo=1 or tipo=2 )";
								$res_botones=mysql_query($query_botones);
								$contador_botones=0;
								while ( $contador_botones < mysql_num_rows($res_botones) ) { 
								
									$tipo_botones = mysql_result($res_botones,$contador_botones,'tipo'); 
									$nombre_botones = mysql_result($res_botones,$contador_botones,'nombre'); 
									$script_botones = mysql_result($res_botones,$contador_botones,'script'); 
									$titulo_botones = mysql_result($res_botones,$contador_botones,'titulo'); 
									$ancho = mysql_result($res_botones,$contador_botones,'ancho'); 
									$alto = mysql_result($res_botones,$contador_botones,'alto'); 
									$campo = mysql_result($res_botones,$contador_botones,'campo'); 
									$idtabla = mysql_result($res_botones,$contador_botones,'idtabla'); 
									$ejecuta_script = mysql_result($res_botones,$contador_botones,'ejecuta_script'); ?>
									
									<td width="3%">	<div align="center"><a href="#">
										<? if ( $tipo_botones==1 ) { ?> 
											<img src="../img/<?php echo $nombre_botones;?>" width="16" height="16" border="0" onClick="ejecuta_boton_registro('<?php echo $uj;?>','<?php echo $script_botones;?>','<?php echo $ejecuta_script;?>','<?php echo $datos[$nombre_indice]?>', '<? echo $id_tabla ?>', '<? echo $ancho ?>', '<? echo $alto ?>');" title="<? echo $titulo_botones ?>">
										<? } ?> 
										<? if ( $tipo_botones==2 ) { ?> 
											<img src="../img/<?php echo $nombre_botones;?>" width="16" height="16" border="0" onClick="ejecuta_seleccion('<?php echo $campo;?>','<?php echo $script_botones;?>','<?php echo $ejecuta_script;?>','<?php echo $datos[$nombre_indice]?>', '<? echo $idtabla ?>', '<? echo $ancho ?>', '<? echo $alto ?>');" title="<? echo $titulo_botones ?>">
										<? } ?> 
									</a></div></td>
	
									<? $contador_botones++;
								} ?>									
								
								<? if ( $habilita_ver==1 ) { ?>		
									<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver('<?php echo $datos[$nombre_indice]?>', '<? echo $id_tabla ?>' )" title="Ver registro"></a></div></td>
								<? } ?>		
								<? if ( $permiso_modificar==1 and $habilita_modificar==1 ) { ?>		
									<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar('<?php echo $datos[$nombre_indice]?>', '<? echo $id_tabla ?>' )" title="Modificar registro"></a></div></td>
								<? } ?>		
								<? if ( $permiso_eliminar==1 and $habilita_eliminar==1 ) { ?>		
									<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar('<?php echo $datos[$nombre_indice]?>', '<? echo $id_tabla ?>' )" title="Eliminar registro"></a></div></td>
								<? } ?>		

								<!-- FIN BOTONES DE LA DERECHA  -->
								<!-- =========================  -->
								
							</tr>				
							<?php
							$contador_linea++;
						} ?>
					</table>	
				</div>			
			</div>

            
			<div class="navigation" >
				<?php echo $paging->fetchNavegacion(); ?>
			</div>

		</div>
	</body>
</html>
