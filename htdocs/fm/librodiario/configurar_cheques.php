<?php 
include ("../conectar.php");
include ("../funciones/fechas.php");

$fechahoy=date("d/m/Y");
$hora=date("H:i:s"); 
$hoy=date("d/m/Y");
$cadena_elegidos=$_GET["cadena_elegidos"];
$nombre_pago=$_GET["nombre_pago"];
$fechainicio=$_GET["fechainicio"];
$idlibro=substr($cadena_elegidos,1,strlen($cadena_elegidos)-2);
$idlibro=str_replace("~",",",$idlibro);
$cadena_busqueda=$_GET["cadena_busqueda"];
$paginas2=$_GET["paginas2"];

if (isset($nombre_pago)) {

$sel_nom="SELECT nombre FROM cheques WHERE nombre='$nombre_pago'";
$res_nom=mysql_query($sel_nom);

	if (mysql_num_rows($res_nom) == 0)
		{ 
$select_cheques="SELECT * FROM librodiario WHERE id IN (".$idlibro.")";
$rs_cheques=mysql_query($select_cheques); 
$contador=0;
$comision=0;
while ($contador < mysql_num_rows($rs_cheques)) {
	$fecha=mysql_result($rs_cheques,$contador,"fecha");
	$tipopago=mysql_result($rs_cheques,$contador,"tipodocumento");
	$codcliente=mysql_result($rs_cheques,$contador,"codcomercial");
	$comision=mysql_result($rs_cheques,$contador,"comision");
	if  ($tipopago==$paginas2) {
	if ($tipopago==1) { 
		$sel_clientes="SELECT nombre,codproveedor FROM proveedores WHERE codproveedor='$codcliente'";
		$rs_clientes=mysql_query($sel_clientes);
		$nombrecomercial=mysql_result($rs_clientes,0,"nombre");
		$codvendedor=mysql_result($rs_clientes,0,"codproveedor"); 
	}
	else
	{ 
		$sel_clientes="SELECT codvendedor FROM clientes WHERE codcliente='$codcliente'";
		$rs_clientes=mysql_query($sel_clientes);
		$codvendedor=mysql_result($rs_clientes,0,"codvendedor"); 

		$query_vendedor="SELECT nombre FROM vendedores WHERE codvendedor='$codvendedor'";
		$res_vendedor=mysql_query($query_vendedor);
		$nombrecomercial=mysql_result($res_vendedor,0,"nombre");
		
	}
	$monto=mysql_result($rs_cheques,$contador,"total");
	$comisiontotal=$monto*$comision;
	$query_operacion="INSERT INTO cheques (id, nombre, fecha, hora, tipopago, codbeneficiario, nombrebeneficiario, monto, comision, comisiontotal, borrado) VALUES ('', '$nombre_pago', '$fechainicio', '$hora', '$tipopago', '$codvendedor', '$nombrecomercial', '$monto', '$comision', '$comisiontotal', '0')";					
	$rs_operacion=mysql_query($query_operacion);
	}
	$contador++;
}

$select_pagos="SELECT count(*) as ordena FROM cheques WHERE nombre='$nombre_pago'";
$rs_pagos=mysql_query($select_pagos); 
$ordena=mysql_result($rs_pagos,0,"ordena");
	}
	else
	{ ?>
	<script> alert("Este nombre de proceso ya existe, ingrese uno nuevo."); </script>
<?	}
}
?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
				<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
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
		
		function cancelar() {
			location.href="index.php";
		}
			
		function enviar() {
			var nombre_pago=document.getElementById("nombre_pago").value;
			var cadena_elegidos=document.getElementById("cadena_elegidos").value;
			var cadena_busqueda=document.getElementById("cadena_busqueda").value;
			var fechainicio=document.getElementById("fechainicio").value;
			var paginas2=document.getElementById("paginas2").value;
			if (nombre_pago=="") {
				alert ("Debe introducir el nombre del proceso de pago");
			}	else {		
			location.href="configurar_cheques.php?nombre_pago="+nombre_pago+"&cadena_elegidos="+cadena_elegidos+"&cadena_busqueda="+cadena_busqueda+"&paginas2="+paginas2+"&fechainicio="+fechainicio;
			}
		}
		function imprimir() {
			var nombre_pago=document.getElementById("nombre_pago").value;
			if (nombre_pago=="") {
				alert ("Debe introducir el nombre del proceso de pago");
			} else {
			document.getElementById("formulario2").submit();
			}
		}  

		</script>
	    <style type="text/css">
<!--
.Estilo1 {
	font-family: Helvetica;
	font-size: 8pt;
}
-->
        </style>
</head>
	<body>	
	<div align="center" class="header Estilo1" id="titulocheke">INGRESE NOMBRE DE PROCESO DE PAGO</div>
<div id="frmnewcheke">
					<div align="center">
	<form id="formulario" name="formulario" method="post" action="configurar_cheques.php" target="frame_datos">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>

						<tr>
						  <td width="4%">&nbsp;</td>
						    <td width="44%">Ingrese el Nombre del Proceso de Pago:</td>
						    <td width="39%"><input name="nombre_pago" type="text" class="cajaGrande" id="nombre_pago" size="10" maxlength="50" value="<? echo $nombre_pago?>"></td>
						    <td width="13%">&nbsp;</td>
			            </tr>
						<tr>
						  <td width="4%">&nbsp;</td>
						    <td width="44%">Ingrese la fecha de Pago:</td>
						  <td><input id="fechainicio" type="text" class="cajaPequena" NAME="fechainicio" maxlength="10" value="<? echo $fechainicio?>" readonly><img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario">
							<script type="text/javascript">
										Calendar.setup(
										  {
										inputField : "fechainicio",
										ifFormat   : "%Y/%m/%d",
										button     : "Image1"
										  }
										);
							</script>	</td>
						    <td width="13%">&nbsp;</td>
			            </tr>							
						<input type="hidden" id="cadena_elegidos" name="cadena_elegidos" value="<? echo $cadena_elegidos?>">						
						<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>">
						<input type="hidden" id="paginas2" name="paginas2" value="<? echo $paginas2?>">
					</table>										
</div>



			  <div align="center"><br>
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="javascript:enviar()"  border="1" onMouseOver="style.cursor=cursor"></div>

</form>
			  </div>
			  </div>
			  </div>
		<div id="pagina">
		
			<div id="zonaContenido">
			
			
			
			
			
				<div align="center">
				<div id="titulocheke2" class="header">LISTADO DE CHEQUES A IMPRIMIR</div>
				<div id="Resultadopacheke">
				<form id="formulario2" name="formulario2" method="post" action="../fpdf/cheques.php">
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1>

						<tr class="cabeceraTabla">
						  <td width="16%">PROCESO DE PAGO</td>
						  <td width="11%">FECHA PAGO</td>							
						  <td width="13%">HORA</td>
						  <td width="16%">TIPO DE PAGO</td>
						  <td width="13%">BENEFICIARIO</td>
						  <?
						  if ($paginas2==2) 	{ ?>
						  <td width="17%">COMISION</td>
						  <?	}  ?>
						  
						  <td width="14%">MONTO</td>
				      </tr>
					
					</table>
					<div id="chekes">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=1>


						
						<? if ($ordena > 0) { ?>
						<? $sel_resultado="SELECT nombre,fecha,hora,tipopago,codbeneficiario,nombrebeneficiario, SUM(monto) AS smtotal, SUM(comisiontotal) AS sctotal  FROM cheques WHERE nombre='$nombre_pago' GROUP BY codbeneficiario";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   while ($contador < mysql_num_rows($res_resultado)) { 
								 if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
							<tr class="<?php echo $fondolinea?>">
							<td width="16%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>
							<td width="10%"><div align="left"><? echo mysql_result($res_resultado,$contador,"fecha")?></div></td>
							<td width="13%"><div align="left"><? echo mysql_result($res_resultado,$contador,"hora")?></div></td>
							<?
							$tipopago=mysql_result($res_resultado,$contador,"tipopago");
							if ($tipopago==2) {?>
							<td width="16%"><div align="left">Comision por venta</div></td>
							
							<?} else	{?>
							<td width="16%"><div align="left">Pago proveedor</div></td>
							<?}?>

							<td width="12%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombrebeneficiario")?></div></td>
							<?
							//$codbeneficiario=mysql_result($res_resultado,$contador,"codbeneficiario");
							//$sel_comi="SELECT comision FROM vendedores WHERE codvendedor='$codbeneficiario' AND borrado=0";
						    //$res_comi=mysql_query($sel_comi);
							//$comision_vend=mysql_result($res_comi,0,"comision");
							//$stotal_vend=mysql_result($res_resultado,$contador,"stotal");
							//$comisionfinal=$stotal_vend*$comision_vend;
							$comisionfinal=mysql_result($res_resultado,$contador,"sctotal");
							?>
							<?if ($tipopago==2) {

							?>
							<td width="16%"><div align="left"><? echo number_format($comisionfinal,1,",",".")?></div></td>
							
							<?}?>
							
							<td width="12%"><div align="left"><? echo number_format(mysql_result($res_resultado,$contador,"smtotal"),1,",",".")?></div></td>

					  </tr>
						<? $contador++; ?>
						
					<?}?>			
						
					</table>
					<? }?>
					</div>
			  </div>
				<div id="botonBusqueda">
					<input type="hidden" name="id" id="id" value="">
					<input id="nombre_pago" name="nombre_pago" value="<? echo $nombre_pago?>" type="hidden">
					<input id="accion" name="accion" value="convertir" type="hidden">
					<input id="paginas2" name="paginas2" value="<?echo $paginas2?>" type="hidden">

			  </div>
			  </form>
			  <div align="center" id="Aceptchek"><img src="../img/botonimprimircheques.jpg" width="129" height="22" onClick="imprimir()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor"></div>					
			 </div>
		  </div>
		</div>
	</body>
</html>