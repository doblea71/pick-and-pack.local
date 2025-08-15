<?php
	include ("../conectar.php");
	include ("../usuarioj.php");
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
		$estado=$array_cadena_busqueda[2];
		$grupo=$array_cadena_busqueda[3];
	} else {
		$nombre="";
		$estado=9;
		$grupo=99999;
	}
	
	$where="1=1";
	if ($nombre <> "") { $where.=" AND name like '".$nombre."%'"; }
	if ($estado <> 9 ) { $where.=" AND block='$estado'"; }
	if ($grupo <> 99999 ) { $where.=" AND grupo_usuarios.id='$grupo'"; }
	
	$where.=" ORDER BY name ASC";
	$busqueda = " SELECT jos_users.id as id, name, username, email, usertype, block, registerDate, lastvisitDate, grupo_usuarios.grupo, ";
	$busqueda.= " carga_usuario_local.id_local, carga_usuario_local.id as lid";
	$busqueda.= " FROM jos_users ";
	$busqueda.= " LEFT JOIN grupo_usuarios ON grupo_usuarios.id=jos_users.grupo_id";
	$busqueda.= " LEFT JOIN carga_usuario_local ON carga_usuario_local.id_usuario=jos_users.id";
	$busqueda.= " WHERE ".$where;
	
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);
			
	// Poniendo 20 resultados por página 
	$paging->porPagina(8);
		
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
				document.getElementById("estado").value=9;				
				document.getElementById("grupo").value=99999;				
				document.getElementById("estado").focus();	
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre=document.getElementById("nombre").value;
				var estado=document.getElementById("estado").value;				
				var grupo=document.getElementById("grupo").value;			
				var cadena="~"+nombre+"~"+estado+"~"+grupo+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio() {
				document.getElementById("estado").focus();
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
			
			function ventanagrupo(id, name, groups_name, username, email, usertype, estado) {
				miPopup = window.open("ventana_grupos.php?id="+id+"&name="+name+"&groups_name="+groups_name+"&username="+username+"&email="+email+"&usertype="+usertype+"&estado="+estado,"miwin","width=725,height=335,scrollbars=no");			
			}			

			function nuevo_usuario() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_usuario.php?cadena_busqueda="+cadena_busqueda + "&accion=nuevo";
			}
			
			function modificar_usuario(id,usertype) {
				if (usertype!='Super Administrator') {
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="editar_usuario.php?id=" + id + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
				} else {
					alert("No puede modificar usuarios de este tipo...");
				}
			}		
			
			function eliminar_usuario(id,usertype) {
				if (usertype!='Super Administrator') {
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="guardar_usuario.php?id=" + id + "&cadena_busqueda=" + cadena_busqueda + "&accion=baja";
				} else {
					alert("No puede eliminar usuarios de este tipo...");
				}			
			}			
			
			function bloquea_usuario(id,estado,usertype) {
				if (usertype!='Super Administrator') {
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="guardar_estado.php?id=" + id + "&estado="+estado + "&cadena_busqueda="+cadena_busqueda;
				} else {
					alert("No puede bloquear usuarios de este tipo...");
				}			
			}			
			
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Usuarios</div>

			<form id="formulario" name="formulario" method="post" action="buscxxar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="3%">&nbsp;</td>
							<td width="11%">Estado</td>
							<td width="33%">
								<select id="estado" name="estado" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value=9>Seleccione un Estado</option>
									<option value=0 <?php if( $estado==0 ) echo "selected"; ?> >Ok</option>
									<option value=1 <?php if( $estado==1 ) echo "selected"; ?> >Nok</option>
								</select>
							</td>
							<td width="7%">&nbsp;</td>
							<td width="12%">Perfil</td>
							<td width="24%">
								<select id="grupo" name="grupo" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value=99999>Seleccione un Perfil</option>
									<?php $query_grupo="SELECT * FROM grupo_usuarios ORDER BY grupo ASC";
									$res_grupo=mysql_query($query_grupo);					  
									$contador=0;	
									while ($contador < mysql_num_rows($res_grupo)) { ?>
										<option value="<?php echo mysql_result($res_grupo,$contador,"id")?>"  <?php if(mysql_result($res_grupo,$contador,"id") == $grupo) echo "selected"; ?> ><?php echo mysql_result($res_grupo,$contador,"grupo")?></option>
									<? $contador++;
									} ?>
								</select>
							</td>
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
				
					<input type="button" id="nuevo" width="100" height="22" value="Nuevo Usuario" onClick="nuevo_usuario()" onMouseOver="style.cursor=cursor" />
					<input type="button" id="buscard" width="100" height="22" value="Buscar" onClick="buscar()" onMouseOver="style.cursor=cursor" />
					<input type="button" id="limpiard" width="100" height="22" value="Limpiar" onClick="limpiar()" onMouseOver="style.cursor=cursor" />

				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Usuarios :
								<input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>">
							</td>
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
			
			<div id="cabecera" class="header">Nomina de Usuarios  </div>	
 
			<div id="Resultados" style="overflow:auto" name="text">
            
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="20%">NOMBRE</td>
						<td width="10%">PERFIL</td>
						<td width="12%">USUARIO</td>
						<td width="20%">MAIL</td>
						<td width="12%">TIPO</td>
						<td width="8%">REGISTRO</td>
						<td width="8%">VISITA</td>
						<td width="3%">&nbsp;</td>
						<td width="3%">&nbsp;</td>
						<td width="3%">&nbsp;</td>
					</tr>
				</table>					
            </div>		
           
            
            
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table2">
					<?php $contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($datos['block']==0) { $imagens= "sem_ok.png";  } else  { $imagens= "sem_err.png"; }
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="20%"><div align="left"><? echo $datos['name']?></div></td>
							<td width="10%"><div align="left"><? echo $datos['grupo']?></div></td>
							<td width="12%"><div align="left"><? echo $datos['username']?></div></td>
							<td width="20%"><div align="left"><? echo $datos['email']?></div></td>
							<td width="12%"><div align="center"><? echo $datos['usertype']?></div></td>
							<td width="8%"><div align="center"><? echo substr($datos['registerDate'],0,10)?></div></td>
							<td width="8%"><div align="center"><? echo substr($datos['lastvisitDate'],0,10)?></div></td>
							
							
							<td width="3%">
							<div align="center">
							
							<a href="#">
								<img src="../img/<?php echo $imagens ?>" width="16" height="16" border="0" onClick="bloquea_usuario( <?php echo $datos['id']?>, <?php echo $datos['block']?>, '<? echo $datos['usertype']?>' )" title="Bloquea registro">
									</a>						
							
							</div>
							</td>
							
							<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_usuario('<?php echo $datos['id']?>', '<? echo $datos['usertype']?>')" title="Modificar usuario"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_usuario(<?php echo $datos['id']?>, '<? echo $datos['usertype']?>')" title="Eliminar Usuario"></a></div></td>
						</tr>				
						<?php
						$contador++;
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
