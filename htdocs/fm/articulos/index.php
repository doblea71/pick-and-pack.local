<?php
	$pat=$_SERVER['DOCUMENT_ROOT'];
	include ( "$pat/raiz.php" );
	$pat=$pat.$laraiz;
	
	require_once "$pat/fm/funciones/PHPPaging.lib.php";
	include ( "$pat/fm/conectar.php" );
	include ( "$pat/fm/usuarioj.php" );
	//include ( "$pat/fm/navegador.php" );

	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT    
	//=============================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$referencia=$array_cadena_busqueda[1];
		$codproproveedor=$array_cadena_busqueda[2];
		$codoriginal=$array_cadena_busqueda[3];
		$descripcion=$array_cadena_busqueda[4];		
		$codfamilia=$array_cadena_busqueda[5];
		$codsubfamilia=$array_cadena_busqueda[6];
		$codproveedor=$array_cadena_busqueda[7];
		$codpais=$array_cadena_busqueda[8];	
		$codproveedor2=$array_cadena_busqueda[9];

	} else {
		$referencia="";
		$codproproveedor="";
		$codoriginal="";
		$descripcion="";
		$codfamilia=0;
		$codsubfamilia=0;
		$codproveedor=0;
		$codpais=0;
		$codproveedor2=0;
	}
	
	$where="1=1";
	if ($referencia <> "") { $where.=" AND articulos.referencia like '%".$referencia."%'"; }
	if ($codproproveedor <> "") { $where.=" AND articulos.descripcion_corta like '%".$codproproveedor."%'"; }
	if ($codoriginal <> "") { $where.=" AND articulos.observaciones like '%".$codoriginal."%'"; }
	if ($descripcion <> "") { $where.=" AND articulos.descripcion like '%".$descripcion."%'";  }
	if ($codfamilia <> 0) { $where.=" AND articulos.codfamilia='$codfamilia'"; }
	if ($codsubfamilia <> 0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }	
	if ($codproveedor <> 0) { $where.=" AND articulos.codproveedor1='$codproveedor'"; }
	if ($codproveedor2 <> 0) { $where.=" AND articulos.codproveedor2='$codproveedor2'"; }	
	if ($codpais <> 0) { $where.=" AND proveedores.codpais='$codpais'"; }	
	
	$where.=" ORDER BY referencia ASC";
	$busqueda="SELECT articulos.imagen, articulos.xllegar, articulos.codarticulo, articulos.referencia, articulos.descripcion, articulos.precio_tienda, articulos.stock, articulos.stock_minimo,";
    $busqueda.=" familias.nombre as nomfam, subfamilias.nombre as nomsubfam, proveedores.codpais as codipas, paises.nombrepais as nompaisar,";
	$busqueda.=" proveedores.nombre as nompro1, articulos.codproveedor2,articulos.precio_almacen,articulos.precio_pvp,articulos.precio_iva, codigobarras, ";
	$busqueda.=" subfamilia3, precio_compra ";
    $busqueda.=" FROM articulos";
    $busqueda.=" LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia";
    $busqueda.=" LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia";
    $busqueda.=" LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor";
    $busqueda.=" LEFT JOIN paises ON proveedores.codpais=paises.codpais";
    $busqueda.=" Where articulos.borrado=0 AND ".$where;
	
	//echo $busqueda;
	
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
		<link href="../estilos/articulosfm.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />			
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
			
			function nuevo_articulo() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_productos.php?cadena_busqueda="+cadena_busqueda + "&accion=alta";
			}
			
			function modificar_articulo(referencia) {
				cadena_busqueda=hacer_cadena_busqueda();			
				location.href="editar_productos.php?referencia=" + referencia + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
			}	
			
			function ver_articulo(referencia) {
				cadena_busqueda=hacer_cadena_busqueda();			
				location.href="editar_productos.php?referencia=" + referencia + "&cadena_busqueda=" + cadena_busqueda + "&accion=ver";
			}
					
			//function ver_articulo(codarticulo) {
			//	cadena_busqueda=document.getElementById("cadena_busqueda").value;
			//	location.href="ver_articulo.php?codarticulo=" + codarticulo + "&cadena_busqueda="+cadena_busqueda + "&accion=ver";
			//}

			function eliminar_articulo(codarticulo) {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				location.href="eliminar_articulo.php?codarticulo=" + codarticulo + "&cadena_busqueda="+cadena_busqueda + "&accion=eliminar";
			}
		
			function imprimir() {
				var referencia=document.getElementById("referencia").value;
				var codproproveedor=document.getElementById("codproproveedor").value;
				var codoriginal=document.getElementById("codoriginal").value;
				var descripcion=document.getElementById("descripcion").value;
				var codfamilia=document.getElementById("codfamilia").value;
				var codsubfamilia=document.getElementById("codsubfamilia").value;
				var codproveedor=document.getElementById("codproveedor").value;
				var codpais=document.getElementById("codpais").value;		
				var codproveedor2=document.getElementById("codproveedor2").value;					
				window.open("../fpdf/articulos.php?referencia="+referencia+"&codproproveedor="+codproproveedor+"&codoriginal="+codoriginal+"&descripcion="+descripcion+"&codfamilia="+codfamilia+"&codsubfamilia="+codsubfamilia+"&codproveedor="+codproveedor+"&codpais="+codpais+"&codproveedor2="+codproveedor2);
			}
			
			//  =======================================
			//  Llamadas a ventanas con otros scrip PHP
			//  =======================================		
			function validarproveedor(){
				var codigo=document.getElementById("codproveedor").value;
				miPopup = window.open("comprobarproductos.php?codproveedor="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
			}
			
			function excel() {
				var referencia=document.getElementById("referencia").value;
				var codproproveedor=document.getElementById("codproproveedor").value;
				var codoriginal=document.getElementById("codoriginal").value;
				var descripcion=document.getElementById("descripcion").value;
				var codfamilia=document.getElementById("codfamilia").value;
				var codsubfamilia=document.getElementById("codsubfamilia").value;
				var codproveedor=document.getElementById("codproveedor").value;
				var codpais=document.getElementById("codpais").value;
				var codproveedor2=document.getElementById("codproveedor2").value;				
				window.open("../excel/articulos.php?referencia="+referencia+"&codproproveedor="+codproproveedor+"&codoriginal="+codoriginal+"&descripcion="+descripcion+"&codfamilia="+codfamilia+"&codsubfamilia="+codsubfamilia+"&codproveedor="+codproveedor+"&codpais="+codpais+"&codproveedor2="+codproveedor2);
			} 	
			
			function pvendidos() {
				window.open("../excel/pvendidos.php");
			} 			
			
			function excelstock() {
				var referencia=document.getElementById("referencia").value;
				var codproproveedor=document.getElementById("codproproveedor").value;
				var codoriginal=document.getElementById("codoriginal").value;
				var descripcion=document.getElementById("descripcion").value;
				var codfamilia=document.getElementById("codfamilia").value;
				var codsubfamilia=document.getElementById("codsubfamilia").value;
				var codproveedor=document.getElementById("codproveedor").value;
				var codpais=document.getElementById("codpais").value;
				var codproveedor2=document.getElementById("codproveedor2").value;		
				var ventasmeses=document.getElementById("mesesstock").value;
				var mesesadicionales=document.getElementById("mesesadicionales").value;
				window.open("../excel/stockarticulos.php?referencia="+referencia+"&mesesadicionales="+mesesadicionales+"&codproproveedor="+codproproveedor+"&ventasmeses="+ventasmeses+"&codoriginal="+codoriginal+"&descripcion="+descripcion+"&codfamilia="+codfamilia+"&codsubfamilia="+codsubfamilia+"&codproveedor="+codproveedor+"&codpais="+codpais+"&codproveedor2="+codproveedor2);
			}			
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("referencia").value="";
				document.getElementById("codproproveedor").value="";
				document.getElementById("codoriginal").value="";
				document.getElementById("descripcion").value="";
				document.getElementById("codfamilia").value=0;
				document.getElementById("codsubfamilia").value=0;
				document.getElementById("codproveedor").value=0;
				document.getElementById("codpais").value=0;		
				document.getElementById("codproveedor2").value=0;				
				document.getElementById("referencia").focus();	
				buscar();	
			}

			function hacer_cadena_busqueda() {
				var referencia=document.getElementById("referencia").value;
				var codproproveedor=document.getElementById("codproproveedor").value;
				var codoriginal=document.getElementById("codoriginal").value;
				var descripcion=document.getElementById("descripcion").value;
				var codfamilia=document.getElementById("codfamilia").value;
				var codsubfamilia=document.getElementById("codsubfamilia").value;
				var codproveedor=document.getElementById("codproveedor").value;
				var codpais=document.getElementById("codpais").value;
				var codproveedor2=document.getElementById("codproveedor2").value;				
				var cadena="~"+referencia+"~"+codproproveedor+"~"+codoriginal+"~"+descripcion+"~"+codfamilia+"~"+codsubfamilia+"~"+codproveedor+"~"+codpais+"~"+codproveedor2+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio() {
				document.getElementById("referencia").focus();
			}			
			
			//  Valida codigo cliente
			function LeeCodPro(e){
				var e=window.event || e;
				var letra = e.keyCode;
				
				if (letra==27) {
					// limpiaheader();
					document.getElementById("referencia").value="";
					document.getElementById("referencia").focus();
				}
				else {
					codigo=document.getElementById("referencia").value;
					if ( letra==13) {
						if (codigo.length==0) {
							nuevo_articulo();
						}
						if (codigo.length>0) {
							buscar();
						}
					}	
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
			
			function ventanaprecios() {
				miPopup = window.open("ventana_precios.php","miwin","width=600,height=350,scrollbars=no");			
			}			
			
			function buscasubfamilias() {
				var codfamilia=document.getElementById("codfamilia").value;
				miPopup = window.open("buscarsubfamilias.php?codfamilia="+codfamilia,"frame_datos","width=700,height=80,scrollbars=yes");			
			}			
		
			function verfoto(referencia) {
				var codfamilia=document.getElementById("codfamilia").value;
			}			
		
			var pop_ventana;		
		
			function detectar_existente(obj){
				return (typeof obj !="undefined");
			}

			function __pop_img(img_path, popwidth, popheight, descripcion_img){

				var color_fondo_pop="#CCCCCC";
				var titulo="Imagen blasten.com";
			
				function posicion(){
					izquierda_=(detectar_existente(window.screenLeft))?	screenLeft+document.body.clientWidth/2-popwidth/2 :	detectar_existente(window.screenX)? screenX+innerWidth/2-popwidth/2 : 0;
					superior_=(detectar_existente(window.screenTop))? screenTop+document.body.clientHeight/2-popheight/2 : detectar_existente(window.screenY)? screenY+innerHeight/2-popheight/2 : 0;
					if (window.opera){
						izquierda_-=screenLeft;
						superior_-=screenTop;
					}
				}

				posicion();
				
				var winattributes='width='+popwidth+',height='+popheight+',resizable=yes,left='+izquierda_+',top='+superior_;
				var contenido=(color_fondo_pop.indexOf(".")!=-1)?'background="'+color_fondo_pop+'"' : 'bgcolor="'+color_fondo_pop+'"';
				
				if (typeof pop_ventana=="undefined" || pop_ventana.closed)
					pop_ventana=window.open("","",winattributes);
				else{
					pop_ventana.resizeTo(popwidth, popheight+30);
				}
				pop_ventana.document.open();
				pop_ventana.document.write('<html><title>'+titulo+'</title><body '+contenido+'><img src="'+img_path+'" style="margin-bottom: 0.5em"><br>'+descripcion_img+'</body></html>');
				pop_ventana.document.close();
				pop_ventana.focus();
			}
		
			function pop_img( img_path, popwidth, popheight, descripcion_img ){

				var color_fondo_pop="#CCCCCC";
				var titulo="Imagen blasten.com";
				
				var winattributes='width='+popwidth+',height='+popheight+',resizable=yes,left=700,top=300';
				var contenido=(color_fondo_pop.indexOf(".")!=-1)?'background="'+color_fondo_pop+'"' : 'bgcolor="'+color_fondo_pop+'"';
				
				if (typeof pop_ventana=="undefined" || pop_ventana.closed)
					pop_ventana=window.open("","",winattributes);
				else{
					pop_ventana.resizeTo(popwidth, popheight+10);
				}
				
				pop_ventana.document.open();
				pop_ventana.document.write('<html><title>'+titulo+'</title><body '+contenido+'><img src="'+img_path+'" style="margin-bottom: 0.5em"><br>'+descripcion_img+'</body></html>');
				pop_ventana.document.close();
				pop_ventana.focus();
			}		
			
			function cierre_pop_img(){
				pop_ventana.close();
			}
			
			function cod_barra(codigob) {
				window.open("../fpdf/codigo.php?codigo="+codigob);			
			}		
			
			function codbarras() {
				var referencia=document.getElementById("referencia").value;
				var codproproveedor=document.getElementById("codproproveedor").value;
				var codoriginal=document.getElementById("codoriginal").value;
				var descripcion=document.getElementById("descripcion").value;
				var codfamilia=document.getElementById("codfamilia").value;
				var codsubfamilia=document.getElementById("codsubfamilia").value;
				var codproveedor=document.getElementById("codproveedor").value;
				var codpais=document.getElementById("codpais").value;
				var codproveedor2=document.getElementById("codproveedor2").value;				
				location.href="../fpdf/codigos_barra.php?referencia="+referencia+"&codproproveedor="+codproproveedor+"&codoriginal="+codoriginal+"&descripcion="+descripcion+"&codfamilia="+codfamilia+"&codsubfamilia="+codsubfamilia+"&codproveedor="+codproveedor+"&codpais="+codpais+"&codproveedor2="+codproveedor2;				
			}			
		
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Productos</div>
			<form id="form_busqueda" name="form_busqueda" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<?php
					  	$query_familias="SELECT * FROM familias WHERE borrado=0 ORDER BY nombre ASC";
						$res_familias=mysql_query($query_familias);
						$contador=0;
					    ?>
						<tr>
							<td width="1%">&nbsp;</td>
							<td width="18%">Codigo del Producto</td>
							<td width="33%">
								<input id="referencia" onKeyUp="LeeCodPro(event);" type="text" class="cajaGrande" name="referencia" maxlength="15" value="<? echo $referencia?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  >
							</td>
							<td width="4%">&nbsp;</td>
							<td width="12%">Familia</td>
							<td width="30%"><select id="codfamilia" name="codfamilia" onChange="buscasubfamilias()" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione una Familia</option>
								<?php
								while ($contador < mysql_num_rows($res_familias)) { ?>
									<option value="<?php echo mysql_result($res_familias,$contador,"codfamilia")?>" <?php if ( mysql_result($res_familias,$contador,"codfamilia") == $codfamilia) echo selected?> > <?php echo mysql_result($res_familias,$contador,"nombre")?></option>
									<? $contador++;
								} ?>
						    </select></td>
							<td width="2%">&nbsp;</td>
						</tr>
						<tr>
							<td width="1%">&nbsp;</td>
							<td width="18%">Codigo Producto Proveedor</td>
							<td width="33%">
								<input id="codproproveedor" type="text" class="cajaGrande" name="codproproveedor" maxlength="15" value="<? echo $codproproveedor?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  >
							</td>
							<td width="4%">&nbsp;</td>
							<td width="12%">Sub Familia</td>
							<td width="30%">
								<select id="codsubfamilia" name="codsubfamilia" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<option value="0">Seleccione una Sub Familia</option>
									<?php
									if ($codfamilia<>"") {
										$query_familias="SELECT * FROM subfamilias WHERE codfamilia='$codfamilia' AND borrado=0";
										$res_subfamilias=mysql_query($query_familias);
										$contador=0;									
										while ($contador < mysql_num_rows($res_subfamilias)) { ?>
											<option value="<?php echo mysql_result($res_subfamilias,$contador,"codsubfamilia")?>" <?php if ( mysql_result($res_subfamilias,$contador,"codsubfamilia")==$codsubfamilia) echo selected?> > <?php echo mysql_result($res_subfamilias,$contador,"nombre")?></option>
											<? $contador++;
										} 
									}?>									
								</select>
							</td>
							<td width="2%">&nbsp;</td>
						</tr>
						<?php
					  	$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY nombre ASC";
						$res_proveedores=mysql_query($query_proveedores);
						$contador=0;
		 			    ?>						
						<tr>
							<td width="1%">&nbsp;</td>
							<td width="18%">Codigo Original Fabrica</td>
							<td width="33%">
								<input id="codoriginal" type="text" class="cajaGrande" name="codoriginal" maxlength="15" value="<? echo $codoriginal?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  >
							</td>
							<td width="4%">&nbsp;</td>
							<td width="12%">Proveedor 1</td>
							<td width="30%"><select id="codproveedor" name="codproveedor" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione el Proveedor 1</option>
								<?php
								while ($contador < mysql_num_rows($res_proveedores)) { ?>
									<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>" <?php if ( mysql_result($res_proveedores,$contador,"codproveedor") == $codproveedor) echo selected?> > <?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
									<? $contador++;
								} ?>
						    </select></td>
							<td width="2%">&nbsp;</td>
						</tr>		
						<?php
						$query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
						$res_pais=mysql_query($query_pais);
						?>						
						<tr>
							<td height="30">&nbsp;</td>
							<td>Descripci&oacute;n</td>
							<td>
								<input id="descripcion" name="descripcion" type="text" class="cajaGrande" maxlength="45" value="<? echo $descripcion?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							</td>
							<td>&nbsp;</td>
							<td>Pais Proveedor 1</td>
							<td><select id="codpais" name="codpais" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione Pais Proveedor 1</option>
								<?php
								$contador=0;								
								while ($contador < mysql_num_rows($res_pais)) { ?>
									<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $codpais) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombrepais"))?></option>
									<? $contador++;
								} ?>
						    </select></td>
							<td>&nbsp;</td>
						</tr>		
						<?php
					  	$query_proveedores="SELECT codproveedor,nombre,nif FROM proveedores WHERE borrado=0 ORDER BY nombre ASC";
						$res_proveedores=mysql_query($query_proveedores);
						$contador=0;
		 			    ?>	
						<tr>
							<td width="1%">&nbsp;</td>
							<td width="18%"></td>
							<td width="33%"></td>
							<td width="4%">&nbsp;</td>
							<td width="12%">Proveedor 2</td>
							<td width="30%"><select id="codproveedor2" name="codproveedor2" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione Proveedor 2</option>
								<?php
								while ($contador < mysql_num_rows($res_proveedores)) { ?>
									<option value="<?php echo mysql_result($res_proveedores,$contador,"codproveedor")?>" <?php if ( mysql_result($res_proveedores,$contador,"codproveedor") == $codproveedor2) echo selected?> > <?php echo mysql_result($res_proveedores,$contador,"nombre")?></option>
									<? $contador++;
								} ?>
						    </select></td>
							<td width="2%">&nbsp;</td>
						</tr>							
					</table>
				</div>
				<div id="botonBusqueda">
					<td valign="absmiddle">
					  <select id="mesesadicionales" name="mesesadicionales" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							<option value="0">Adicional de</option>
							<option value="1">1 mes</option>
							<option value="2">2 meses</option>
							<option value="3">3 meses</option>
							<option value="4">4 meses</option>
						</select>
					</td>
					<td valign="absmiddle">
					  <select id="mesesstock" name="mesesstock" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							<option value="0">Ventas de</option>
							<option value="1">1 mes</option>
							<option value="2">2 meses</option>
							<option value="3">3 meses</option>
							<option value="4">4 meses</option>
						</select>
					</td>
					
					<input type="button" id="barra" width="100" height="22" value="CodBarra" onClick="codbarras()" onMouseOver="style.cursor=cursor" />
					<? if ( trim($usuariogrupo)!='vendedores' and trim($usuariogrupo)!='consultas'  ) { ?>
						<input type="button" id="vendidos" width="100" height="22" value="Los mas Vendidos" onClick="pvendidos()" onMouseOver="style.cursor=cursor" />
						<img src="../img/excelstock.jpg" width="79" height="22" border="1" align="absmiddle" onClick="excelstock()" onMouseOver="style.cursor=cursor">
						<img src="../img/botonexcel.jpg" width="79" height="22" border="1" align="absmiddle" onClick="excel()" onMouseOver="style.cursor=cursor">
						<img src="../img/precios.jpg" width="75" height="22" border="1" onClick="ventanaprecios()" align="absmiddle" onMouseOver="style.cursor=cursor">			 	
						<img src="../img/botonnuevoarticulo.jpg" width="130" height="22" border="1" align="absmiddle" onClick="nuevo_articulo()" onMouseOver="style.cursor=cursor">
					<? } ?>					
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" align="absmiddle" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" align="absmiddle" onClick="limpiar()" onMouseOver="style.cursor=cursor">
				</div>
				<div id="lineaResultado">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left" valign="bottom">Productos 
						  encontrados:    
							  <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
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
			
			<div id="cabecera" class="header">Nomina de Productos</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="8%">IMAGEN</td>
						<td width="9%">CODIGO</td>
						<td width="19%">DESCRIPCION</td>
						<td width="5%">PT</td>
						<td width="5%">PC</td>
						<td width="5%">STOCK</td>
						<td width="5%">MALOS</td>
						<td width="6%">LLEGAR</td>						
						<td width="9%">Familia</td>
						<td width="11%">Proveedor</td>	
						<td width="3%">&nbsp;</td> 
						<td width="3%">&nbsp;</td>
						<? if ( trim($usuariogrupo)!='vendedores' and trim($usuariogrupo)!='consultas'  ) { ?>
							<td width="3%">&nbsp;</td>
							<td width="3%">&nbsp;</td>
						<? } ?>					
					</tr>
				</table>			
            </div>		
			<div id="Resultados" style="overflow:auto" name="text">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table2">
					<?php	
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }
						$codarticulo=$datos['codarticulo'];
						
						$consultas =" SELECT sum(cantidad) as cant";
						$consultas.=" FROM stock_productos";
						$consultas.=" LEFT JOIN ubicaciones ON stock_productos.codubicacion=ubicaciones.codubicacion";
						$consultas.=" WHERE stock_productos.codubicacion<>1 AND stock_productos.codproducto='$codarticulo' ";
						$consultas.=" GROUP BY codproducto";
						$rs_tablas=mysql_query($consultas);		
						
						if (0 < mysql_num_rows($rs_tablas)) { $stockf=mysql_result($rs_tablas,0,"cant"); } else { $stockf=0; } 	
						
						$consultas =" SELECT cantidad";
						$consultas.=" FROM stock_productos";
						$consultas.=" WHERE stock_productos.codubicacion=1 AND stock_productos.codproducto='$codarticulo' ";
						$rs_tablas=mysql_query($consultas);				
						if (0 < mysql_num_rows($rs_tablas)) { $stockmalos=mysql_result($rs_tablas,0,"cantidad"); } else { $stockmalos=0; }		
						
						?>
						<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
							<td width="8%">
								<div align="center">
									<img src="../fotos/<? echo $datos['imagen']?>" width="70" height="52" border="0" title="Modificar">							
								</div>
							</td>
							<td width="9%"><div align="left"><? echo $datos['referencia']?></div></td>
							<td width="19%"><div align="left"><? echo $datos['descripcion']?></div></td>
							<td width="5%"><div align="center"><? echo number_format($datos['precio_almacen'],0,'','.')?></div></td>
							<td width="5%"><div align="center"><? echo number_format($datos['precio_compra'],0,'','.')?></div></td>
							<td width="5%"><div align="center"><? echo $stockf?></div></td>
							<td width="5%"><div align="center"><? echo $stockmalos?></div></td>
							<td width="6%"><div align="center"><? echo $datos['xllegar']?></div></td>
							<td width="9%"><div align="center"><? echo substr($datos['nomfam'],0,15)?></div></td>
							<td width="11%"><div align="left"><? echo substr($datos['nompro1'],0,18)?></div></td>	
							<td width="3%"><div align="center"><a href="#"><img src="../img/barras.png" width="16" height="16" border="0" onClick="cod_barra('<?php echo $datos['codigobarras']?>')" title="Codigo de Barras"></a></div>
							</td> 
							<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_articulo('<?php echo $datos['referencia']?>')" title="Visualizar"></a></div></td>
							<? if ( trim($usuariogrupo)!='vendedores' and trim($usuariogrupo)!='consultas'  ) { ?>
								<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_articulo('<?php echo $datos['referencia']?>')" title="Modificar"></a></div></td>
								<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_articulo('<?php echo $datos['codarticulo']?>')" title="Eliminar"></a></div></td>
							<? } ?>					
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
