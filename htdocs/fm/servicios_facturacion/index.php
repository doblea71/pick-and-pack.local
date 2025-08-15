<?php
	include ("../navegador.php");
	include ("../conectar.php");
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
		$cbocat=$array_cadena_busqueda[4];
	} else {
		$nombre="";
		$arut="";
		$cboPais="";
		$cbocat="";
	}
	
	$where="1=1";
	if ($cbocat <> 0) { $where.=" AND clientes.codcategoria='$cbocat'"; }
	if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
	if ($arut <> "") { $where.=" AND clientes.nif like '%".$arut."%'"; }
	if ($cboPais <> 0) { $where.=" AND clientes.codpais='$cboPais'"; }	
	
	$busqueda =" SELECT clientes.*, tarifas.tarifa as tarifa, categorias.nombrecategoria as nombrecategoria, paises.nombrepais as nombrepais ";
	$busqueda.=" FROM clientes ";
	$busqueda.=" LEFT join paises ON clientes.codpais=paises.codpais ";
	$busqueda.=" LEFT join categorias ON clientes.codcategoria=categorias.codcategoria ";
	$busqueda.=" LEFT join tarifas ON clientes.codtarifa=tarifas.codtarifa ";
	$busqueda.=" WHERE clientes.borrado=0 AND ".$where;
	$busqueda.=" ORDER BY nombre ASC ";	



//===========================================
//    ORACLE
//===========================================

	
//$db_conn = oci_connect( "hpena", "javitopc98", "xc.cl-procesosdata.cl.attla.corp" );
//$db_conn = oci_connect( "hpena", "javitopc98", "cl-procesosdata.cl.attla.corp" );
$conexion = oci_connect( "hpena", "javitopc98", "cl-procesosdata.cl.attla.corp/xe" );

$busqueda = "select RUT, CLIENTE from servicios_opc where RUT='10049502-3' ";

$parsed = ociparse($conexion, $busqueda);
ociexecute($parsed);

$nrows = ocifetchstatement($parsed, $results);


echo "<html><head><title>Oracle PHP Test</title></head><body>";
echo "<center><h2>Oracle PHP Test</h2><br>";
echo "<table border=1 cellspacing='0' width='50%'>\n\<tr>\n";
echo "<td><b>Name</b></td>\n<td><b>Salary</b></td>\n</tr>\n";

for ($i = 0; $i < $nrows; $i++ ) 
{
    echo "<tr>\n";
    echo "<td>" . $results["RUT"][$i] . "</td>";
    echo "<td>" . $results["CLIENTE"][$i] . "</td>";
    echo "</tr>\n";
} 	



//creamos el stored procedure, en caso que no lo tengamos
  //$stmt = OCIParse($conexion, "create procedure suma(numero1 IN number, numero2 OUT number) as begin numero2 := numero1 + 10; end;");
  
  //OCIExecute($stmt, OCI_DEFAULT);//OCI_DEFAULT para eliminar el auto commit

  // se llama al stored procedure
  $entrada = 110;
  $stmt = OCIParse($conexion, "begin suma(:bind1, :bind2); end;");
  // OCIBindByName -- Enlaza una variable PHP a un Placeholder de Oracle
  OCIBindByName($stmt, ":bind1", $entrada);
  OCIBindByName($stmt, ":bind2", $salida, 32);//el 32 es para la longitud de la salida
  OCIExecute($stmt);
  echo "Valor retornado del procedimiento: " . $salida;


//cerrando la conexion
OCILogoff($conexion);





	//		$usuario = "hpena";
	//		echo $usuario."<br>";
	//		$passw = "javitopc98";
	//		echo $passw."<br>";			
	//		$db = "cl-procesosdata.cl.attla.corp/xe";
	//		echo $db."<br>";
			
	//		$conn = oci_connect($usuario, $passw, $db);
			//echo "$conn";
			
	//		$stmt = oci_parse($conn, "select count (1) from cargos");
			
	//		oci_execute($stmt);

	//		while ($row = oci_fetch_array($stmt, OCI_ASSOC+OCI_RETURN_NULLS)) 
	//		{
	//		  foreach ($row as $item) 
	//		  {
	//		  echo "Resultado:" . ($item !== null ? htmlentities($item, ENT_QUOTES) : "&nbsp;");
	//		  }

	//		}

//===========================================
//    ORACLE
//===========================================

	
	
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
		<title>Clientes</title>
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
			
			function nuevo_cliente() {
				cadena_busqueda=document.getElementById("cadena_busqueda").value;				
				location.href="editar_cliente.php?cadena_busqueda="+cadena_busqueda + "&accion=nuevo";
			}
			
			function modificar_cliente(codcliente) {
			    //if (codcliente!=1 && codcliente!=2) {			
					cadena_busqueda=document.getElementById("cadena_busqueda").value;			
					location.href="editar_cliente.php?codcliente=" + codcliente + "&cadena_busqueda=" + cadena_busqueda + "&accion=modificar";
				//} else {
				//	alert("Los clientes 1 y 2 no se pueden modificar, se utilizan en ventas por internet y mostrador ...");	
				//}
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
				document.getElementById("cbocat").value=0;				
				document.getElementById("arut").focus();
				buscar();
			}

			function hacer_cadena_busqueda() {
				var nombre=document.getElementById("nombre").value;
				var nif=document.getElementById("arut").value;			
				var cboPais=document.getElementById("cboPais").value;				
				var cbocat=document.getElementById("cbocat").value;
				var cadena="~"+nif+"~"+nombre+"~"+cboPais+"~"+cbocat+"~";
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

		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">Buscar Cliente</div>

			<form id="formulario" name="formulario" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
						<tr>
						  <td width="2%">&nbsp;</td>
							<td width="12%"><?php echo $nombrerut; ?></td>
							<td width="30%"><input id="arut" type="text" class="cajaPequena" name="arut" onChange="val_rut('<?php echo $valrut; ?>')" maxlength="20" value="<? echo $arut?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td width="4%">&nbsp;</td>
							<td width="12%">Pais del Cliente</td>
							<td width="31%"><select id="cboPais" name="cboPais" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione un Pais</option>
								<?php $query_pais="SELECT * FROM paises WHERE borrado=0 ORDER BY nombrepais ASC";
								$res_pais=mysql_query($query_pais);					  
								$contador=0;								
								while ($contador < mysql_num_rows($res_pais)) { ?>
									<option value="<?php echo mysql_result($res_pais,$contador,"codpais")?>"  <?php if(mysql_result($res_pais,$contador,"codpais") == $cboPais) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombrepais"))?></option>
									<? $contador++;
								} ?>
						    </select></td>
							<td width="1%">&nbsp;</td>
							<td width="8%" align="right"></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>Nombre</td>
							<td><input id="nombre" name="nombre" type="text" class="cajaGrande" maxlength="45" value="<? echo $nombre?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Categoria</td>
							<td>
							<select id="cbocat" name="cbocat" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Seleccione una Categoria</option>
								<?php $query_cat="SELECT * FROM categorias WHERE borrado=0 ORDER BY nombrecategoria ASC";
								$res_cat=mysql_query($query_cat);					  
								$contador=0;	
								while ($contador < mysql_num_rows($res_cat)) { ?>
									<option value="<?php echo mysql_result($res_cat,$contador,"codcategoria")?>"  <?php if(mysql_result($res_cat,$contador,"codcategoria") == $cbocat) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_cat,$contador,"nombrecategoria"))?></option>
								<? $contador++;
								} ?>
							</select>
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
					</table>
				</div>
				<div id="botonBusqueda">
					<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
					<img src="../img/botonnuevocliente.jpg" width="130" height="22" border="1" onClick="nuevo_cliente()" onMouseOver="style.cursor=cursor" title="Ingresar Nuevo Cliente">
					</div>
				<div id="lineaResultado">
				  <table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
							<td width="50%" align="left">Numero de Clientes encontrados <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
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
			
			<div id="cabecera" class="header">Nomina de Clientes</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="22%">CLIENTE</td>
						<td width="10%"><?php echo $nombrerut; ?></td>						
						<td width="10%">CATEGORIA</td>						
						<td width="8%">PAIS</td>
						<td width="10%">TELEFONO</td>
						<td width="15%">CONTACTO</td>
						<td width="5%">DCTO</td>
						<td width="5%">TAR</td>
						<td width="3%">&nbsp;</td>
						<td width="3%">&nbsp;</td>
						<td width="3%">&nbsp;</td>			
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

							<td width="22%"><div align="left"><? echo substr($datos['nombre'],0,32)?></div></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo substr($datos['nif'],0,13)?></div></td>							
							<td width="10%"><div align="center"><? echo $datos['nombrecategoria']?></div></td>							
							<td width="8%"><? echo $datos['nombrepais']?></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo substr($datos['telefono'],0,13)?></div></td>
							<td width="15%"><? echo substr($datos['contacto'],0,20)?></td>
							<td width="5%"><div align="center"><? echo $datos['dctoc']?></div></td>
							<td width="5%"><div align="center"><? echo $datos['tarifa']?></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/NuevaDireccion.png" width="16" height="16" border="0" onClick="direccion_cliente(<?php echo $datos['codcliente']?>)" title="Direcciones del Cliente"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/cliente.png" width="16" height="16" border="0" onClick="cliente_proveedor(<?php echo $datos['codcliente']?>)" title="Agregar cliente a Proveedores"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_cliente(<?php echo $datos['codcliente']?>)" title="Modificar datos del Cliente"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/ver.png" width="16" height="16" border="0" onClick="ver_cliente(<?php echo $datos['codcliente']?>)" title="Ver Cliente"></a></div></td>
							<td width="3%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_cliente(<?php echo $datos['codcliente']?>)" title="Eliminar Cliente"></a></div></td>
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
