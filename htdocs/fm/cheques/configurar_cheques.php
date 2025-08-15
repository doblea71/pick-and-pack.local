<?php 
include ("../conectar.php");
include ("../funciones/fechas.php");

$fechahoy=date("d/m/Y");
$hora=date("H:i:s"); 
$hoy=date("d/m/Y");
$nombre_agrupac=$_GET["nombre_agrupac"];
$cadena_busqueda=$_GET["cadena_busqueda"];

$query="SELECT count(*) as ordena FROM cheques WHERE nombre='$nombre_agrupac'";
$rs_query=mysql_query($query);
$ordena=mysql_result($rs_query,0,"ordena");

$query2="SELECT * FROM cheques WHERE nombre='$nombre_agrupac'";
$rs_query2=mysql_query($query2);
$nombreproceso=mysql_result($rs_query2,0,"nombre");
$fechaproceso=mysql_result($rs_query2,0,"fecha");
$tipopago=mysql_result($rs_query2,0,"tipopago");
?>
<html>
	<head>
		<title>Configurar Cheques</title>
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
	<div align="center" class="header Estilo1" id="titulocheke">NOMBRE DE PROCESO DE PAGO</div>
<div id="frmnewcheke">
					<div align="center">
	<form id="formulario" name="formulario" method="post" action="configurar_cheques.php" target="frame_datos">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=2 border=0>

						<tr>
						  <td width="4%">&nbsp;</td>
						    <td width="44%">Nombre del Proceso de Pago:</td>
						    <td width="39%"><input name="nombre_pago" type="text" class="cajaGrande" id="nombre_pago" size="10" maxlength="50" value="<? echo $nombreproceso?>" readonly></td>
						    <td width="13%">&nbsp;</td>
			            </tr>
						<tr>
						  <td width="4%">&nbsp;</td>
						    <td width="44%">Fecha de Pago:</td>
						  <td><input id="fechaproceso" type="text" class="cajaPequena" NAME="fechaproceso" maxlength="10" value="<? echo $fechaproceso?>" readonly></td>
						    <td width="13%">&nbsp;</td>
			            </tr>							
						<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<? echo $cadena_busqueda?>">
						
					</table>										
</div>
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
						  if ($tipopago==2) 	{ ?>
						  <td width="17%">COMISION</td>
						  <?	}  ?>
						  
						  <td width="14%">MONTO</td>
				      </tr>
					
					</table>
					<div id="chekes">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=1>


						
						<? if ($ordena > 0) { ?>
						<? $sel_resultado="SELECT nombre,fecha,hora,tipopago,codbeneficiario,nombrebeneficiario,SUM(monto) AS smtotal, SUM(comisiontotal) AS sctotal FROM cheques WHERE nombre='$nombre_agrupac' GROUP BY codbeneficiario";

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
					<input id="nombre_pago" name="nombre_pago" value="<? echo $nombre_agrupac?>" type="hidden">
					<input id="accion" name="accion" value="convertir" type="hidden">
					<input id="paginas2" name="paginas2" value="<?echo $tipopago?>" type="hidden">

			  </div>
			  </form>
			  <div align="center" id="Aceptchek"><img src="../img/botonimprimircheques.jpg" width="129" height="22" onClick="imprimir()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor"></div>					
			 </div>
		  </div>
		</div>
	</body>
</html>