<?php
	//include ("../navegador.php");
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
		$tipoot=$array_cadena_busqueda[9];
		$buscareintentos=$array_cadena_busqueda[10];
		$etapafin=$array_cadena_busqueda[11];
	} else {
		$nombre="";
		$arut="1542365-K";
		$cboPais="";
		$distintos=0;
		$tiquet="";
		$baccion="";		
		$fechainicio="";
		$fechafin="";
		$tipoot="";
		$buscareintentos="NO";
		$etapafin="";
	}
	
	$where="1=1 ";
	if ( $distintos == 1 ) { 
		$filtro = " DISTINCT accion "; 

		// CUANDO SE SELECCIONAN LOS DISTINTOS, SE BUSCA EL FLUJO DE REINTENTO ASOCIADO AL FLUJO
		// SELECCIONADO PARA MOSTRAR EL DIAGRAMA COMPLETO. FALTARIA EL FLUJO DE OBJECION
		// =====================================================================================
		$consultafe = "SELECT flujo_error FROM flujo_ws where flujo_act='$cboPais'";
		$resfe = mysql_query($consultafe);		
		if (mysql_num_rows($resfe)>0) {	
			$flujorein=mysql_result($resfe,0,flujo_error);		
			if ( $cboPais <> "" ) { $where.=" AND ( logwf.tipo='$cboPais' OR logwf.tipo='$flujorein' )"; }	
		} else {
			if ( $cboPais <> "" ) { $where.=" AND logwf.tipo='$cboPais'"; }	
		}
	} else {
		$filtro = " * "; 
		if ( $cboPais <> "" ) { $where.=" AND logwf.tipo='$cboPais'"; }	
	}	

	if ( $etapafin <> "" ) { $where.=" AND logwf.codetapafin='$etapafin'"; }
	if ( $nombre <> "" ) { $where.=" AND logwf.ot='$nombre'"; }
	if ( $arut <> "" ) { $where.=" AND logwf.rut='$arut'"; }
	if ( $tiquet > 0 ) { $where.=" AND logwf.ticket='$tiquet'"; }
	if ( $baccion <> "" ) { $where.=" AND logwf.accion='$baccion'"; }
	if ( $tipoot <> "" ) { $where.=" AND logwf.orden='$tipoot'"; }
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
	$filtrobusquedagrafico=$where;

	if ( $buscareintentos=="SI" ) {
		$busqueda = " SELECT tipo, fecha, orden, rut, diferencia, ot, ticket, codetapafin, etapa_fin, accion, COUNT(etapa_fin) as contador1 ";
		$busqueda.= " FROM logwf ";
		$busqueda.= " WHERE etapa_fin like 'rei%' AND ".$where;		
		$busqueda.= " group by tipo, etapa_fin ";		
		$busqueda.= " order by contador1 desc ";		
		$res_buscarein=mysql_query($busqueda);	
		
		// GENERA ARCHIVO PARA EL GRAFICO
		//================================
		$arr = array();
		while($obj = mysql_fetch_object($res_buscarein)){
		  $arr[] = $obj;
		}
		
		// CUENTA REGISTROS
		//=================
		$contador=0;								
		$cantidad=0;								
		while ($contador < mysql_num_rows($res_buscarein)) { 
			$cantidad=$cantidad+mysql_result($res_buscarein,$contador,"contador1"); $contador=$contador+1;
		}		

		// GUARDA DATOS PARA EL GRAFICO EN ARCHIVO
		//=========================================
		$doc =""; $contreg=0; $totalreg=0;
		for ($i = $contador; $i >= 0 ; $i--) {
			$etapa_fin=$arr[$i]->tipo."-".$arr[$i]->etapa_fin;
			$cuentar = $arr[$i]->contador1;
	  
			if ( $i>7 ) {
				$totalreg=$totalreg+$cuentar;
			} else {
				$doc.="".$etapa_fin.";".$cuentar."\r\n";
			}
			$contreg=$contreg+1;
		}
		$doc.=""."Otros Reintentos del dia".";".$totalreg."\r\n";

		$file='cartera.cvs';
		$archivo=fopen($file,"w");
		fwrite($archivo,utf8_encode($doc));
		fclose($archivo);		
		
	} else {
		//$where.=" ORDER BY id ASC";
		$busqueda = " SELECT ";
		$busqueda.= $filtro;
		$busqueda.= " FROM logwf ";
		$busqueda.= " WHERE ".$where;
	}	
	
	$res_optbusc=mysql_query('SET sort_buffer_size=200000');	
		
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
		<title>Sistema LOG de WorkFlow SUR</title>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
		<link href="../estilos/estiloslog.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/javascript" src="../funciones/valrut.js"></script>	
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>		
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
				document.getElementById("reintentos").value="";
				document.getElementById("nombre").value="";
				document.getElementById("arut").value="";			
				document.getElementById("cboPais").value="";				
				document.getElementById("tipoot").value="";				
				document.getElementById("buscareintentos").value="NO";				
				document.getElementById("baccion").value="";				
				document.getElementById("tiquet").value="";				
				document.getElementById("arut").focus();
				document.getElementById("fechainicio").value="";
				document.getElementById("fechafin").value="";
				document.getElementById("distintos").checked=false;
				document.getElementById("etapafin").value="";
				//buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre=document.getElementById("nombre").value;
				var tiquet=document.getElementById("tiquet").value;
				var baccion=document.getElementById("baccion").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				var nif=document.getElementById("arut").value;			
				var cboPais=document.getElementById("cboPais").value;	
				var tipoot=document.getElementById("tipoot").value;	
				var buscareintentos=document.getElementById("buscareintentos").value;	
				var etapafin=document.getElementById("etapafin").value;	
				if ( document.getElementById("distintos").checked==true ) {
					document.getElementById("distintos").value=1;
					var dist=1;
				} else {
					document.getElementById("distintos").value=0;
					var dist=0;
				}
				var cadena="~"+nif+"~"+nombre+"~"+cboPais+"~"+dist+"~"+tiquet+"~"+baccion+"~"+fechainicio+"~"+fechafin+"~"+tipoot+"~"+buscareintentos+"~"+etapafin+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio(distint,cantidad) {
				document.getElementById("arut").focus();
				document.getElementById("reintentos").value=cantidad;
				
				if ( distint==1 ) {
					document.getElementById("distintos").checked=true;
				} else {
					document.getElementById("distintos").checked=false;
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
				var accion=document.getElementById("baccion").value;
				var tiquet=document.getElementById("tiquet").value;
				var tipoot=document.getElementById("tipoot").value;
				if ( document.getElementById("distintos").checked == true ) {
					var dist=1;
				} else {
					var dist=0;
				}				
				miPopup = window.open("generadiagrama.php?rut="+rut + "&ot="+ot + "&tipoot="+tipoot + "&tipo="+tipo + "&accion="+accion + "&tiquet="+tiquet + "&dist="+dist ,"frame_datos","width=700,height=80,scrollbars=yes");
			}				
			
			function ver_reintentosflu() {
				document.getElementById("buscareintentos").value="SI";			
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}		
			
			function ver_reinexcel() {
				document.getElementById("buscareintentos").value="SI";			
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				
				var rut=document.getElementById("arut").value;
				var ot=document.getElementById("nombre").value;
				var tiquet=document.getElementById("tiquet").value;
				var tipo=document.getElementById("cboPais").value;
				var tipoot=document.getElementById("tipoot").value;
				var accion=document.getElementById("baccion").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				//location.href="ver_reintentos.php?rut="+rut+"&ot="+ot+"&tiquet="+tiquet+"&tipoot="+tipoot+"&accion="+accion+"&fechainicio="+fechainicio+"&fechafin="+fechafin;
				location.href="ver_reintentos.php?cadena_busqueda="+cadena_busqueda;
			}			
			
			function ver_graf() {
				verrein=document.getElementById("buscareintentos").value;			
				if (verrein=="SI") {
					miPopup = window.open("ventana_grafico.php","miwin","width=600,height=600,scrollbars=yes");						
				} else {
					alert("Seleccione los reintentos primero ...");
				}	
			}					
			
			function act_tipos() {
				miPopup = window.open("actualiza_tipos.php","frame_datos","width=700,height=80,scrollbars=yes");
				//miPopup = window.open("dependencias.php","frame_datos","width=700,height=80,scrollbars=yes");
			}				
			
			function act_accion() {
				miPopup = window.open("actualiza_accion.php","frame_datos","width=700,height=80,scrollbars=yes");
			}
			
			function act_tipoot() {
				miPopup = window.open("actualiza_tipoot.php","frame_datos","width=700,height=80,scrollbars=yes");
			}
			
			function selecciona_etapa(tipoflu) {
				document.getElementById("etapafin").value=tipoflu;
			}
			
			function selecciona_flujo(tipoflu) {
				largocom=document.getElementById("cboPais").length;
				for(var i=0; i<largocom; i++){
					if ( document.getElementById("cboPais").options[i].value==tipoflu ) {
						document.getElementById("cboPais").options[i].selected = true;
					}
				} 
			}			
			
			function selecciona_ot(ot) {
				document.getElementById("nombre").value=ot;
			}			
			
			function selecciona_orden(orden) {
				document.getElementById("tipoot").value=orden;
			}			
			
			function selecciona_rut(rut) {
				document.getElementById("arut").value=rut;
			}	
			
			function verflujo() {
				nomflujo=document.getElementById("cboPais").value;
				if (nomflujo!='') {
					miPopup = window.open("vercopia.php?nomflujo="+nomflujo,"miwin","scrollbars=yes, Toolbar=YES  ");
					miPopup.focus();
				} else {
					alert("Seleccione un flujo para ver ...");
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
						
			

		</script>
	</head>
	<body onLoad="inicio('<? echo $distintos ?>','<? echo $cantidad ?>' );">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">--  Sistema LOG de WorkFlow SUR  --</div>

			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
						  <td width="1%">&nbsp;</td>
							<td width="11%">Por RUT</td>
							<td width="12%">
								<input id="arut" type="text" class="cajaPequena" name="arut" onChange="val_rut('<?php echo $valrut; ?>')" maxlength="20" value="<? echo $arut?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
							<td width="1%">&nbsp;</td>
							<td width="8%">Por Flujo</td>
							<td width="44%" valign="middle">
                                <select id="cboPais" name="cboPais" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
										<option value="" >Seleccione un Flujo</option>
										<?php
										$query_pais="SELECT * FROM tipo_flujo ORDER BY codflu ASC";
										$res_pais=mysql_query($query_pais);					  
										$contador=0;								
										while ($contador < mysql_num_rows($res_pais)) { 
											$nomflu=mysql_result($res_pais,$contador,"codflu")."-".mysql_result($res_pais,$contador,"descflu");
											
											$nomflujoa=trim(mysql_result($res_pais,$contador,"codflu"));
											$archivoa='diagramas/'."$nomflujoa".'.png';
											if (file_exists($archivoa)) {
												$nomflu=$nomflu." *";
											} 		
											
											?>
											<option value="<?php echo mysql_result($res_pais,$contador,"codflu")?>" <?php if (mysql_result($res_pais,$contador,"codflu")==$cboPais) { echo selected; } ?> ><?php echo $nomflu; ?></option>
											<? $contador++;
										} ?>
								</select>
<input name="numflujos" type="text" id="numflujos" value="<? echo $contador ?>" size="5" maxlength="10" readonly  >								

								<input type="button" id="acttipos" width="20" height="20" value="Act" onClick="act_tipos()" onMouseOver="style.cursor=cursor" />
                                
                                <input type="button" id="acttipos" width="50" height="20" value="Ver" onClick="verflujo()" onMouseOver="style.cursor=cursor" />
                                
                                </td>
							<td width="7%">Distintos</td>
							<td width="15%" align="left"><input type="checkbox" name="distintos" id="distintos" ></td>
						</tr>
						<tr>
							<td></td>
							<td>Por OT</td>
							<td>
								<input id="nombre" name="nombre" type="text" class="cajaPequena" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
							<td></td>
							<td>Por Tipo OT</td>
							<td valign="middle"><select id="tipoot" name="tipoot" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value="" >Seleccione un Tipo</option>
							  <?php
									$query_pais="SELECT * FROM tipo_ot ORDER BY OT ASC";
									$res_pais=mysql_query($query_pais);					  
									$contador=0;								
									while ($contador < mysql_num_rows($res_pais)) { ?>
										<option value="<?php echo mysql_result($res_pais,$contador,"OT")?>" <?php if (mysql_result($res_pais,$contador,"OT")==$tipoot) { echo selected; } ?> ><?php echo mysql_result($res_pais,$contador,"OT"); ?></option>
										<? $contador++;
									} ?>
						    </select>
						      <input name="numtipos" type="text" id="numtipos" value="<? echo $contador ?>" size="5" maxlength="10" readonly >
					        <input type="button" id="actot" width="20" height="22" value="Act" onClick="act_tipoot()" onMouseOver="style.cursor=cursor" /></td>
							<td></td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td></td>
							<td>Por TICKET</td>
							<td width="12%">
							
								<input id="tiquet" name="tiquet" type="text" value="<? echo $tiquet ?>" class="cajaPequena" maxlength="4" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >

							<td></td>
							<td>Por ACCION</td>
							<td width="44%" valign="middle">
								<select id="baccion" name="baccion" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="">Seleccione Accion</option>
									<?php $query_accion="SELECT * FROM tipo_accion ORDER BY accionflujo ASC";
									$res_accion=mysql_query($query_accion);					  
									$cuenta=0;								
									while ($cuenta< mysql_num_rows($res_accion)) { ?>
										<option value="<?php echo mysql_result($res_accion,$cuenta,"accionflujo")?>" <?php if (mysql_result($res_accion,$cuenta,"accionflujo")==$baccion) { echo selected; } ?> ><?php echo strtoupper(mysql_result($res_accion,$cuenta,"accionflujo"))?></option>
										<? $cuenta++;
									} ?>
								</select>
							  <input name="numaccion" type="text" id="numaccion" value="<? echo $cuenta ?>" size="5" maxlength="10" readonly >
								<input type="button" id="actaccion" width="20" height="22" value="Act" onClick="act_accion()" onMouseOver="style.cursor=cursor" /></td>
							<td width="7%"><input id="reintentos" type="text" name="reintentos" size="5" maxlength="10"  onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"></td>
							<td width="15%">
								<input type="button" id="reinten" width="20" height="22" value="Rein" onClick="ver_reintentosflu()" onMouseOver="style.cursor=cursor" />
								<input type="button" id="excreinten" width="5" height="22" value="Ex" onClick="ver_reinexcel()" onMouseOver="style.cursor=cursor" />
                                <input type="button" id="grafico" width="5" height="22" value="Graf" onClick="ver_graf()" onMouseOver="style.cursor=cursor" />
							</td>
							<td width="1%"></td>
						</tr>
						<tr>
						  <td></td>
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
						  <td></td>
						  <td>Por EtapaFin</td>
						  <td>
                          
                          <input id="etapafin" name="etapafin" type="text" value="<? echo $etapafin ?>" class="cajaPequena" maxlength="5" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                          
                          </td>
						  <td></td>
					  </tr>
						<tr>
							<td></td>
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
							<td></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td></td>
						</tr>
						
					</table>
</div>
				<div id="botonBusqueda">
					<img src="generaarchivo.jpg" width="110" height="22" border="1" onClick="creaarchivodot()" onMouseOver="style.cursor=cursor">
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
				<input id="buscareintentos" name="buscareintentos" value="<?php echo $buscareintentos ?>" type="hidden">
			</form>
			
			<div id="cabecera" class="header">Ordenes de Trabajo</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="10%">FECHA</td>
						<td width="10%">TIPO OT</td>
						<td width="10%">RUT</td>
						<td width="5%">OT</td>						
						<?php if ( $buscareintentos=="SI" ) { ?>
							<td width="5%">REIN</td>						
						<?php } else { ?>
							<td width="5%">TICKET</td>						
						<?php } ?>
						<td width="30%">FLUJO</td>
						<td width="30%">ACCION</td>
					</tr>
				</table>					
            </div>		

			<div id="Resultados" style="overflow:auto" name="text">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
					<?php	
					
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
					
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }
						if ( $buscareintentos=="SI" ) { 
							$variable=$datos['contador1'];
							$flujoerr=$datos['tipo'];
							$consultafe = "SELECT flujo_act FROM flujo_ws where flujo_error='$flujoerr'";
							$resfe = mysql_query($consultafe);		
							if (mysql_num_rows($resfe)>0) {	
								//$flujoactu="-".mysql_result($resfe,0,flujo_act);	
								$flujoactu="";	
							} else {
								$flujoactu="";
							}		
						} else { 
							$variable=$datos['ticket']; 
						}
						?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >

							<td width="10%"><div align="left"><? echo $datos['fecha']?></div></td>
							<td width="10%"><div align="left"><a href="#" onClick="selecciona_orden('<?php echo $datos['orden']?>')" ><? echo $datos['orden']?></div></td>
							<td width="10%"><div align="left"><a href="#" onClick="selecciona_rut('<?php echo $datos['rut']?>')" ><? echo $datos['rut']?></div></td>
							<td class="aDerecha" width="5%"><div align="center"><a href="#" onClick="selecciona_ot('<?php echo $datos['ot']?>')" ><? echo $datos['ot']?></a></div></td>							
							<td width="5%"><div align="center"><? echo $variable?></div></td>							
							<td width="30%"><a href="#" onClick="selecciona_flujo('<?php echo $datos['tipo']?>')" >  <? echo $datos['tipo']."-".$datos['diferencia'].$flujoactu?> </a></td>
							<td width="30%"><a href="#" onClick="selecciona_etapa('<?php echo $datos['codetapafin']?>')" >  <? echo $datos['accion'] ?> </a></td>
						</tr>				
						<?php $contador++;
					} ?>
				</table>
			</div>

			<div class="navigation" >
				<?php echo $paging->fetchNavegacion(); ?>
			</div>

		</div>
	</body>
</html>

