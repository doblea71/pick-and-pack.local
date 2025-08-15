<?php 
include ("../conectar.php"); 
include ("../funciones/fechas.php"); 

$codfactura=$_GET["codfactura"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$sel_alb="SELECT * FROM nc_facturas WHERE codfactura='$codfactura'";
$rs_alb=mysql_query($sel_alb);

$codcliente=mysql_result($rs_alb,0,"codcliente");
$coddireccion=mysql_result($rs_alb,0,"coddir");
$iva=mysql_result($rs_alb,0,"iva");
$codvendedor=mysql_result($rs_alb,0,"codvendedor");
$fecha=mysql_result($rs_alb,0,"fecha");
$sel_cliente="SELECT nombre,nif FROM clientes WHERE codcliente='$codcliente'";
$rs_cliente=mysql_query($sel_cliente);
$nombre=mysql_result($rs_cliente,0,"nombre");
$nif=mysql_result($rs_cliente,0,"nif");


$sel_direccion="SELECT direccion FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
$rs_dir=mysql_query($sel_direccion);
$direccion=mysql_result($rs_dir,0,"direccion");

$fechahoy=date("Y-m-d");
$sel_albaran="INSERT INTO nc_facturastmp (codfactura,fecha) VALUE ('','$fechahoy')";
$rs_albaran=mysql_query($sel_albaran);
$codfacturatmp=mysql_insert_id();

$sel_lineas="SELECT * FROM nc_factulinea WHERE codfactura='$codfactura' ORDER BY numlinea ASC";
$rs_lineas=mysql_query($sel_lineas);
$contador=0;
while ($contador < mysql_num_rows($rs_lineas)) {
	$codfamilia=mysql_result($rs_lineas,$contador,"codfamilia");
	$codigo=mysql_result($rs_lineas,$contador,"codigo");
	$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
	$precio=mysql_result($rs_lineas,$contador,"precio");
	$importe=mysql_result($rs_lineas,$contador,"importe");
	$baseimponible=$baseimponible+$importe;
	$dcto=mysql_result($rs_lineas,$contador,"dcto");
	$sel_tmp="INSERT INTO nc_factulineatmp (codfactura,numlinea,codfamilia,codigo,cantidad,precio,importe,dcto) VALUES ('$codfacturatmp','','$codfamilia','$codigo','$cantidad','$precio','$importe','$dcto')";
	$rs_tmp=mysql_query($sel_tmp);
	$contador++;
}

$baseimpuestos=$baseimponible*($iva/100);
$preciototal=$baseimponible+$baseimpuestos;
//$preciototal=number_format($preciototal,2);
?>
<html>
	<head>
		<title>Principal</title>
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
		
		var miPopup
		function abreVentana(){
			miPopup = window.open("ver_clientes.php","miwin","width=700,height=380,scrollbars=yes");
			miPopup.focus();
		}
		
		function inicio() {
			document.getElementById("modif").value=1;
			document.formulario_lineas.submit();
			document.getElementById("modif").value=0;
		}
		
		function ventanaArticulos(){
			miPopup = window.open("ver_articulos.php","miwin","width=700,height=500,scrollbars=yes");
			miPopup.focus();
		}
		
		function ventanaDirecciones(){
			var codcliente=document.getElementById("codcliente").value;
			miPopup = window.open("ver_direcciones.php?codcliente="+codcliente,"miwin","width=700,height=380,scrollbars=yes");
			miPopup.focus();
		}
		
	
		function validarcliente(){
			var codigo=document.getElementById("codcliente").value;
			miPopup = window.open("comprobarcliente.php?codcliente="+codigo,"frame_datos","width=700,height=80,scrollbars=yes");
		}	
		
		function cancelar() {
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		function limpiarcaja() {
			document.getElementById("nombre").value="";
			document.getElementById("nif").value="";
		}
		
		function actualizar_importe()
			{
				var precio=document.getElementById("precio").value;
				var cantidad=document.getElementById("cantidad").value;
				var descuento=document.getElementById("descuento").value;
				var codarticulo=document.getElementById("codarticulo").value;
				descuento=descuento/100;
				total=precio*cantidad;
				descuento=total*descuento;
				total=total-descuento;
				var original=parseFloat(total);
				var result=Math.round(original*100)/100 ;
				document.getElementById("importe").value=result;
			}
			
		function validar_cabecera()
			{
				var mensaje="";
				if (document.getElementById("nombre").value=="") mensaje+="  - Nombre\n";
				if (document.getElementById("fecha").value=="") mensaje+="  - Fecha\n";
				if (mensaje!="") {
					alert("Atencion, se han detectado las siguientes incorrecciones:\n\n"+mensaje);
				} else {
					document.getElementById("formulario").submit();
				}
			}	
		
		function validar() 
			{
				var mensaje="";
				var entero=0;
				var enteroo=0;
		
				if (document.getElementById("codarticulo").value=="") mensaje="  - Codigo\n";
				if (document.getElementById("descripcion").value=="") mensaje+="  - Descripcion\n";
				if (document.getElementById("precio").value=="") { 
							mensaje+="  - Falta el precio\n"; 
						} else {
							if (isNaN(document.getElementById("precio").value)==true) {
								mensaje+="  - El precio debe ser numerico\n";
							}
						}
				if (document.getElementById("cantidad").value=="") 
						{ 
						mensaje+="  - Falta la cantidad\n";
						} else {
							enteroo=parseInt(document.getElementById("cantidad").value);
							if (isNaN(enteroo)==true) {
								mensaje+="  - La cantidad debe ser numerica\n";
							} else {
									document.getElementById("cantidad").value=enteroo;
								}
						}
				if (document.getElementById("descuento").value=="") 
						{ 
						document.getElementById("descuento").value=0 
						} else {
							entero=parseInt(document.getElementById("descuento").value);
							if (isNaN(entero)==true) {
								mensaje+="  - El descuento debe ser numerico\n";
							} else {
								document.getElementById("descuento").value=entero;
							}
						} 
				if (document.getElementById("importe").value=="") mensaje+="  - Falta el importe\n";
				
				if (mensaje!="") {
					alert("Atencion, se han detectado las siguientes incorrecciones:\n\n"+mensaje);
				} else {
					document.getElementById("baseimponible").value=parseFloat(document.getElementById("baseimponible").value) + parseFloat(document.getElementById("importe").value);	
					cambio_iva();
					document.getElementById("formulario_lineas").submit();
					document.getElementById("codarticulo").value="";
					document.getElementById("descripcion").value="";
					document.getElementById("precio").value="";
					document.getElementById("cantidad").value=1;
					document.getElementById("importe").value="";
					document.getElementById("descuento").value=0;	
										
				}
			}
			
		function cambio_iva() {
			var original=parseFloat(document.getElementById("baseimponible").value);
			var result=Math.round(original*100)/100 ;
			document.getElementById("baseimponible").value=result;
	
			document.getElementById("baseimpuestos").value=parseFloat(result * parseFloat(document.getElementById("iva").value / 100));
			var original1=parseFloat(document.getElementById("baseimpuestos").value);
			var result1=Math.round(original1*100)/100 ;
			document.getElementById("baseimpuestos").value=result1;
			var original2=parseFloat(result + result1);
			var result2=Math.round(original2*100)/100 ;
			document.getElementById("preciototal").value=result2;
		}	
		
		function abreVentanaven(){
			var codcliente=document.getElementById("codcliente").value;
			if (codcliente=="") {
				alert ("Debe introducir el codigo del cliente");
			} else {
			miPopup = window.open("ver_vendedor.php?codcliente="+codcliente,"miwin","width=700,height=380,scrollbars=yes");
			miPopup.focus();
			}
		}	
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">MODIFICAR FACTURA</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_factura.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						
						<tr>
						  <td>C&oacute;digo Cliente</td>
						  <td><input name="codcliente" type="text" class="cajaPequena" id="codcliente" size="6" maxlength="5" value="<? echo $codcliente?>" readonly></td>
						  <td>&nbsp;</td>
						  <td>Nombre</td>
						  <td><input name="nombre" type="text" class="cajaGrande" id="nombre" size="45" maxlength="45" value="<? echo $nombre?>" readonly></td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
							<td width="18%">Direccion:</td>
						    <td width="27%"><input name="direccion" type="text" class="cajaMedia" id="direccion" size="15" maxlength="15" value="<? echo $direccion?>">
					        <img src="../img/ver.png" width="16" height="16" onClick="ventanaDirecciones()" onMouseOver="style.cursor=cursor" title="Modificar Direccion"></td>
							<td>&nbsp;</td>
							<td><?php echo $nombrerut; ?></td>
				            <td width="31%"><input name="nif" type="text" class="cajaMedia" id="nif" size="20" maxlength="20" value="<? echo $nif?>" readonly></td>
				            <td width="7%">&nbsp;</td>
			            </tr>
						<? $hoy=date("d/m/Y"); ?>
						<tr>
						  <td>Fecha</td>
						  <td><input name="fecha" type="text" class="cajaPequena" id="fecha" size="10" maxlength="10" value="<? echo implota($fecha)?>" readonly>
                            <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'">
                            <script type="text/javascript">
					Calendar.setup(
					  {
					inputField : "fecha",
					ifFormat   : "%d/%m/%Y",
					button     : "Image1"
					  }
					);
		                    </script></td>
						  <td>&nbsp;</td>
						  <td>IVA</td>
						  <td><input name="iva" type="text" class="cajaPequena" id="iva" size="5" maxlength="5" onChange="cambio_iva()" value="<? echo $iva?>">
%&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Numero de factura: <?php echo $codfactura?></td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
							<td width="18%">C&oacute;digo Vendedor</td>
						    <td width="27%"><input name="cboVendedor" type="text" class="cajaPequena" id="cboVendedor" size="6" maxlength="5" value="<? echo $codvendedor?>">
					        &nbsp <img src="../img/ver.png" width="16" height="16" onClick="abreVentanaven()" title="Buscar vendedor" onMouseOver="style.cursor=cursor"> </td>
				            <td width="2%">&nbsp;</td>
			              <td width="15%">Vendedor</td>
					  <?php ////////****VENDEDOR****///////
					  	if ($codvendedor<>0) {
							$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
							$res_vendedor=mysql_query($query_vendedor);
							$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
						} else {
							$nombrevendedor="Sin determinar";						
						}
					  ?>
				         <td width="31%"><input name="nombrevendedor" type="text" class="cajaGrande" id="nombrevendedor" size="45" maxlength="45" value="<? echo $nombrevendedor?>" readonly></td>
				         <td width="7%">&nbsp;</td>
						</tr>
					</table>										
			  </div>
			  <input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
			  <input id="codfactura" name="codfactura" value="<? echo $codfactura?>" type="hidden">
			  <input id="baseimpuestos2" name="baseimpuestos" value="<? echo $baseimpuestos?>" type="hidden">
			  <input id="baseimponible2" name="baseimponible" value="<? echo $baseimponible?>" type="hidden">
			  <input id="preciototal2" name="preciototal" value="<? echo $preciototal?>" type="hidden">
			  <input id="coddireccion" name="coddireccion" value="<? echo $coddireccion?>" type="hidden">
			  <input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">			  
			  <input id="accion" name="accion" value="modificar" type="hidden">			  
			  </form>
			  <br>
			  <div id="frmBusqueda">
				<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas">
				<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
				  
				  <tr>
				    <td width="10%">Cod. Articulo</td>
				    <td><input name="referencia" type="text" class="cajaMedia" id="referencia" size="15" maxlength="15" readonly></td>
				    <td><img src="../img/ver.png" width="16" height="16" onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor" title="Buscar articulos">                  
				    <td>ID</td>
				    <td><input name="codarticulo" type="text" class="cajaMinima" id="codarticulo" size="10" maxlength="10" readonly></td>
				    <td align="right">Cantidad</td>
				    <td><input name="cantidad" type="text" class="cajaMinima" id="cantidad" size="10" maxlength="10" value="1" onKeyUp="actualizar_importe()">
				    <td width="4%"><input name="factorprecio" type="hidden" class="cajaMinima" id="factorprecio" size="10" maxlength="5" readonly>
				    <td width="3%">&nbsp;</td>
				    <td width="7%">&nbsp;</td>
			      </tr>
				  <tr>
					<td>Descripcion</td>
					<td width="19%"><input NAME="descripcion" type="text" class="cajaMedia" id="descripcion" size="30" maxlength="30" readonly></td>
					<td width="4%">
					<td width="8%" align="left">Precio <? echo $simbolomoneda ?></td>
					<td width="10%" align="left"><input name="precio" type="text" class="cajaPequena2" id="precio" size="10" maxlength="10" onChange="actualizar_importe()"></td>
					<td width="8%" align="right">Dcto.
					%</td>
					<td width="7%" align="left"><input name="descuento" type="text" class="cajaMinima" id="descuento" size="10" maxlength="10" onChange="actualizar_importe()">
					<td>Importe</td>
					<td width="3%"><? echo $simbolomoneda ?>
					<td><input name="importe" type="text" class="cajaPequena2" id="importe" size="10" maxlength="10" readonly></td><td width="20%"><img src="../img/botonagregar.jpg" width="72" height="22" border="1" onClick="validar()" onMouseOver="style.cursor=cursor" title="Agregar articulo"></td>
				 </tr>
				</table>
				</div>
				<br>
				<div id="frmBusqueda">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="5%">ITEM</td>
							<td width="18%">CODIGO</td>
							<td width="40%">DESCRIPCION</td>
							<td width="9%">CANTIDAD</td>
						  <td width="8%">PRECIO</td>
						  <td width="7%">DCTO%</td>
						  <td width="8%">IMPORTE</td>
						  <td width="5%">&nbsp;</td>
				  </tr>
				</table>
				<div id="lineaResultadoAW">
					<iframe width="100%" height="250" id="frame_lineas" name="frame_lineas" frameborder="0">
						<ilayer width="100%" height="250" id="frame_lineas" name="frame_lineas"></ilayer>
					</iframe>		
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>					
			  </div> 
			  <div id="frmBusquedaRRRR" style="display:none">
			<table width="25%" border=0 align="right" cellpadding=3 cellspacing=0>
			  <tr>
			    <td width="27%" ></td>
				<td width="73%" align="right"><div align="center">
			      <input  name="baseimponible" type="hidden" id="baseimponible" size="12" align="right" value="<? echo number_format($baseimponible,2)?>" readonly> 
		        </div></td>
			  </tr>
			  <tr>
				<td class="busqueda"></td>
				<td align="right"><div align="center">
			      <input  name="baseimpuestos" type="hidden" id="baseimpuestos" size="12" align="right" value="<? echo number_format($baseimpuestos,2)?>" readonly> 
		        </div></td>
			  </tr>
			  <tr>
				<td class="busqueda"></td>
				<td align="right"><div align="center">
			      <input  name="preciototal" type="hidden" id="preciototal" size="12" align="right" value="<? echo number_format($preciototal,2)?>" readonly> 
		        </div></td>
			  </tr>
		</table>
			  </div>
				<div id="botonBusquedaAW">					
				  <div align="center">
				    <img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar_cabecera()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
				    <input id="codfamilia" name="codfamilia" value="<? echo $codfamilia?>" type="hidden">
				    <input id="codfacturatmp" name="codfacturatmp" value="<? echo $codfacturatmp?>" type="hidden">
					<input id="modif" name="modif" value="0" type="hidden">				    
			      </div>
				</div>

			  </form>
			 </div>
		  </div>
		</div>
	</body>
</html>
