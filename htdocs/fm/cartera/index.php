<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conectar.php");

$codvendedor=$_GET["combovendedor"];
if (isset($codvendedor))
{
$cadena_elegidos=$_GET["cadena_elegidos"];
$clientes=substr($cadena_elegidos,1,strlen($cadena_elegidos)-2);
$clientes=str_replace("~",",",$clientes);
$cadena_busqueda=$_GET["cadena_busqueda"];
$select_albaranes="SELECT * FROM clientes WHERE codcliente IN (".$clientes.")";
$rs_albaranes=mysql_query($select_albaranes);

$act_fac="UPDATE clientes SET codvendedor='$codvendedor' WHERE codcliente IN (".$clientes.")";
$rs_fac=mysql_query($act_fac);
$query_vendedor="SELECT nombre FROM vendedores WHERE codvendedor='$codvendedor'";
$res_vendedor=mysql_query($query_vendedor);
$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
}


$cadena_busqueda=$_GET["cadena_busqueda"];

if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }

if ($cadena_busqueda<>"") {
	$array_cadena_busqueda=split("~",$cadena_busqueda);
	$codcliente=$array_cadena_busqueda[1];
	$nombre=$array_cadena_busqueda[2];
	$nombrevendedor=$array_cadena_busqueda[3];
	$dircodprovincia=$array_cadena_busqueda[4];
}
 else {
	$codcliente="";
	$nombre="";
	$nombrevendedor="";
	$provincia="";

}


?>
<html>
	<head>
		<title>Administracion de Cartera</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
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
		
		function activartodos() {
			if (document.formulario.todos.checked==true) {
				for (i=0;i<frames['frame_rejilla'].document.form1.elements.length;i++)
				  if(frames['frame_rejilla'].document.form1.elements[i].type == "checkbox")
					 frames['frame_rejilla'].document.form1.elements[i].checked=1
			} else {
				for (i=0;i<frames['frame_rejilla'].document.form1.elements.length;i++)
				  if(frames['frame_rejilla'].document.form1.elements[i].type == "checkbox")
					 frames['frame_rejilla'].document.form1.elements[i].checked=0
			}
		}
		
		function devolver_cadena_checks(frame,check) {
			cadena="";
			existe=false;
			contador_check=0;
			opciones=0;
		
			for (i=0;i<eval("frames['"+frame+"'].document.form1.elements.length");i++) {
				if (eval("frames['"+frame+"'].document.form1.elements[i].name=='"+check+"'")) {
					contador_check=contador_check+1;
					existe=true;				
				}				
			}
		
			if (existe) {
				if (contador_check==1) {
				//sólo hay un check, o sea, que no se forma un array con los checks y hay que 
				//evaluarlo independientemente
					if (eval("frames['"+frame+"'].document.getElementById('"+check+"').checked")) {
						cadena=eval("frames['"+frame+"'].document.getElementById('"+check+"').value+'~'");
						opciones=1;
					}
				} else {		
		
					for (i=0;i<eval("frames['"+frame+"'].document.form1.elements.length");i++) { 
						if (eval("(frames['"+frame+"'].document.form1.elements[i].checked)") && eval("(frames['"+frame+"'].document.form1.elements[i].name=='"+check+"')")) {
							cadena=cadena+eval("frames['"+frame+"'].document.form1.elements[i].value+'~'");
							opciones=opciones+1;
						}
					} 
				}
			}
							
			if (cadena=="") {
				return "";
			} else {
				cadena="~"+cadena;
				return cadena;
			}		
		}
		
		function abreVentana(){
			miPopup = window.open("ver_clientes.php","miwin","width=700,height=380,scrollbars=yes");
			miPopup.focus();
		}
		
		function validarcliente(){
			var codigo=document.getElementById("codcliente").value;
			miPopup = window.open("comprobarcliente.php?codcliente="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
		}
		
		function asociar_vendedor() {
			var cadena_elegidos="";
			var cadena_busqueda="";
			var combovendedor=document.getElementById("combovendedor").value;
			cadena_elegidos=devolver_cadena_checks("frame_rejilla","checkbox_socio");
			if (opciones==0)  {
				alert("No hay clientes seleccionados.");
			} else {
				if (confirm("Va a asociar "+opciones+" clientes. Desea continuar?")) {
					window.location.href="index.php?cadena_busqueda="+cadena_busqueda+"&cadena_elegidos="+cadena_elegidos+"&combovendedor="+combovendedor;
					}
			}
		}
		
		function buscar() {
			var cadena;
			var nombre=document.getElementById("nombre").value;
				cadena=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena;
				if (document.getElementById("iniciopagina").value=="") {
					document.getElementById("iniciopagina").value=1;
				} else {
					document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
				}
				document.getElementById("formulario").submit();
			}
		
		function paginar() {
			document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
			document.getElementById("formulario").submit();
		}
		
		function hacer_cadena_busqueda() {
			var codcliente=document.getElementById("codcliente").value;
			var nombre=document.getElementById("nombre").value;
			var nombrevendedor=document.getElementById("nombrevendedor").value;
			var provincia=document.getElementById("cboProvincias").value;
			var cadena="";
			cadena="~"+codcliente+"~"+nombre+"~"+"~"+nombrevendedor+"~"+"~"+provincia+"~";
			return cadena;
			}
		
		function limpiar() {
			document.getElementById("formulario").reset();
		}
		function inicio() {
			document.getElementById("formulario").submit();
		}
		
		function excel() {
			var codcliente=document.getElementById("codcliente").value;
			var nombre=document.getElementById("nombre").value;
			var nombrevendedor=document.getElementById("nombrevendedor").value;
			var cboProvincias=document.getElementById("cboProvincias").value;	
			window.open("../excel/cartera.php?codcliente="+codcliente+"&nombre="+nombre+"&nombrevendedor="+nombrevendedor+"&cboProvincias="+cboProvincias);
						} 
		
		function imprimir() {
			var codcliente=document.getElementById("codcliente").value;
			var nombre=document.getElementById("nombre").value;
			var nombrevendedor=document.getElementById("nombrevendedor").value;
			var cboProvincias=document.getElementById("cboProvincias").value;			
			window.open("../fpdf/cartera.php?codcliente="+codcliente+"&nombre="+nombre+"&nombrevendedor="+nombrevendedor+"&cboProvincias="+cboProvincias);
		}
		
		function ventana_grafico() {
			miPopup = window.open("ventana_grafico.php","miwin","width=600,height=550,scrollbars=yes");			
		}
				
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">BUSCAR CLIENTES</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="rejilla.php" target="frame_rejilla">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>					
						<tr>
							<td width="21%">Codigo de cliente</td>
							<td width="29%"><input id="codcliente" type="text" class="cajaPequena" name="codcliente" maxlength="10">
						    <img src="../img/ver.png" width="16" height="16" onClick="abreVentana()" title="Buscar cliente"> <img src="../img/cliente.png" width="16" height="16" onClick="validarcliente()" title="Validar cliente"></td>
						  
                        <?php
					  	$query_vendedor="SELECT * FROM vendedores ORDER BY nombre ASC";
						$res_vendedor=mysql_query($query_vendedor);
						$contador=0;
						?>
                          <td></td>
						</tr>
						<tr>
							<td>Nombre Cliente</td>
							<td><input id="nombre" name="nombre" type="text" size="26" maxlength="45"></td>
							
						</tr>
						<tr>
							<td>Nombre Vendedor</td>
							<td><input id="nombrevendedor" name="nombrevendedor" type="text" size="26" maxlength="45"></td>
							
						</tr>
						<?php
					  	$query_provincias="SELECT * FROM provincias ORDER BY nombreprovincia ASC";
						$res_provincias=mysql_query($query_provincias);
						$contador=0;
					    ?>
						<tr>
						  <td>Provincia</td>
						  <td><select id="cboProvincias" name="cboProvincias">
                            <option value="0" selected>Seleccione provincia</option>
                            <?php
								while ($contador < mysql_num_rows($res_provincias)) { 
									if ( mysql_result($res_provincias,$contador,"codprovincia") == $dircodprovincia) { ?>
                            <option value="<?php echo mysql_result($res_provincias,$contador,"codprovincia")?>" selected><?php echo mysql_result($res_provincias,$contador,"nombreprovincia")?></option>
                            <? } else { ?>
                            <option value="<?php echo mysql_result($res_provincias,$contador,"codprovincia")?>"><?php echo mysql_result($res_provincias,$contador,"nombreprovincia")?></option>
                            <? }
								$contador++;
								} ?>
                          </select></td>
						  
					  </tr>

						<tr>
						  <td height="41">&nbsp;</td>
						  <td>&nbsp;</td>
						  
					  </tr>
                        <?php
					  	$query_vendedor="SELECT * FROM vendedores ORDER BY nombre ASC";
						$res_vendedor=mysql_query($query_vendedor);
						$contador=0;
						?>
						<tr>
							<td>Asociar a:</td>
							<td><select id="combovendedor" name="combovendedor">
                              <option value="0">Seleccione un vendedor </option>
                              <?php
								while ($contador < mysql_num_rows($res_vendedor)) { ?>
                              <option value="<?php echo mysql_result($res_vendedor,$contador,"codvendedor")?>"><?php echo mysql_result($res_vendedor,$contador,"nombre")?></option>
                              <? $contador++;
								
								} ?>
                            </select></td>
							
					    </tr>
					</table>
			  </div>
			  <div id="lineaResultado">
			    <table class="fuente8" width="80%" cellspacing=0 cellpadding=3 border=0>
			  	<tr>
				<td width="19%" align="left"><select name="paginas" id="paginas" onChange="paginar()">
                  </select>
				  Mostrados</td>
				<td width="81%" align="right">
				<img src="../img/asociarvendedor.png" width="144" height="23" border="1" onClick="asociar_vendedor();alert('Los clientes fueron asociados al vendedor seleccionado')" onMouseOver="style.cursor=cursor">
				<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
				<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor"> 
				<img src="../img/botonimprimir.jpg" width="79" height="22" border="1" onClick="imprimir()" onMouseOver="style.cursor=cursor"> 
				<img src="../img/botonexcel.jpg" width="79" height="22" border="1" onClick="excel()" onMouseOver="style.cursor=cursor">
				<img src="../img/botongrafico.jpg" width="75" height="22" border="1" onClick="ventana_grafico()" onMouseOver="style.cursor=cursor">	
				</td>
			  </table>
				</div>
				<div id="cabeceraResultado" class="header">
				  NOMINA DE CLIENTES</div>
				<div id="frmResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="10%"><input name="todos" type="checkbox" value="todos" onClick="activartodos()"></td>
							<td width="10%">ITEM</td>
							<td width="15%">Cod. Cliente</td>												
							<td width="25%">NOMBRE CLIENTE</td>
							<td width="15%">Cod. Vendedor</td>		
							<td width="25%">NOMBRE VENDEDOR</td>									
						</tr>
				</table>
				</div>
				<input type="hidden" id="iniciopagina" name="iniciopagina">
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda">
			</form>
				<div id="lineaResultado_pagos">
					<iframe width="100%" height="250" id="frame_rejilla" name="frame_rejilla" frameborder="0">
						<ilayer width="100%" height="250" id="frame_rejilla" name="frame_rejilla"></ilayer>
					</iframe>
				</div>
				<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>
		  </div>			
		</div>
	</body>
</html>
