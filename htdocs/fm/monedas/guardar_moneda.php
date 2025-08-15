<?
include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");

$accion=$_POST["accion"];
if (!isset($accion)) { $accion=$_GET["accion"]; }

$nombremoneda=strtoupper(valida_caracteres($_POST["Anombremoneda"]));
$cambio=$_POST["Acambio"];
$fecha=$_POST["fecha"];
$simbolo=valida_caracteres($_POST["Asimbolo"]);
$codpais=$_POST["AcboPais"];

if ($accion=="alta") {

	$query_comprobar="SELECT * FROM monedas WHERE nombremoneda='$nombremoneda' AND borrado=0";
	$rs_comprobar=mysql_query($query_comprobar);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		?><script>
			alert ("No se puede agregar esta Moneda porque existe en la tabla.");
			location.href="index.php";
		</script><?
	} else {
		$query_operacion="INSERT INTO monedas (codmoneda, codpais, nombremoneda, cambio, fechacambio, simbolo, borrado) 
					VALUES ('', '$codpais', '$nombremoneda', '$cambio', '$fecha', '$simbolo', '0')";					
		$rs_operacion=mysql_query($query_operacion);
		if ($rs_operacion) { $mensaje="La moneda ha sido dado de alta correctamente"; }
		$cabecera1="Inicio >> Monedas &gt;&gt; Nueva Moneda ";
		$cabecera2="INSERTAR MONEDA ";
		$sel_maximo="SELECT max(codmoneda) as maximo FROM monedas";
		$rs_maximo=mysql_query($sel_maximo);
		$codmoneda=mysql_result($rs_maximo,0,"maximo");
	}
}

if ($accion=="modificar") {
	$codmoneda=$_POST["Zid"];
	$query="UPDATE monedas SET codpais='$codpais', nombremoneda='$nombremoneda', cambio='$cambio', fechacambio='$fecha', simbolo='$simbolo', borrado=0 WHERE codmoneda='$codmoneda'";
	$rs_query=mysql_query($query);
	if ($rs_query) { $mensaje="Los datos de la moneda han sido modificados correctamente"; }
	$cabecera1="Inicio >> Monedas &gt;&gt; Modificar Moneda ";
	$cabecera2="MODIFICAR MONEDA ";
}

if ($accion=="baja") {
	$codmoneda=$_GET["codmoneda"];
	$query="UPDATE monedas SET borrado=1 WHERE codmoneda='$codmoneda'";
	$rs_query=mysql_query($query);
	if ($rs_query) { $mensaje="La moneda ha sido eliminada correctamente"; }
	$cabecera1="Inicio >> Monedas &gt;&gt; Eliminar Moneda ";
	$cabecera2="ELIMINAR MONEDA";
	$query_mostrar="SELECT * FROM monedas WHERE codmoneda='$codmoneda'";
	$rs_mostrar=mysql_query($query_mostrar);
	$codmoneda=mysql_result($rs_mostrar,0,"codmoneda");
	$nombremoneda=mysql_result($rs_mostrar,0,"nombremoneda");
	$codpais=mysql_result($rs_mostrar,0,"codpais");
	$cambio=mysql_result($rs_mostrar,0,"cambio");
	$fecha=mysql_result($rs_mostrar,0,"fechacambio");
	$simbolo=mysql_result($rs_mostrar,0,"simbolo");
}

?>

<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function aceptar() {
			location.href="index.php";
		}
		
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header"><?php echo $cabecera2?></div>
				<div id="frmBusqueda">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="15%"></td>
							<td width="85%" colspan="2" class="mensaje"><?php echo $mensaje;?></td>
					    </tr>
						<tr>
							<td width="15%">C&oacute;digo</td>
							<td width="85%" colspan="2"><?php echo $codmoneda?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre Moneda</td>
						    <td width="85%" colspan="2"><?php echo $nombremoneda?></td>
					    </tr>
						<tr>
							<? $sel_resultado="SELECT * FROM paises WHERE codpais='$codpais' AND borrado=0";
						    $res_resultado=mysql_query($sel_resultado); ?>
							<td width="15%">Pais</td>
						    <td width="85%" colspan="2"><?php echo mysql_result($res_resultado,0,"nombrepais")?></td>
					    </tr>
						<tr>
							<td width="15%">Cambio</td>
							<td width="85%" colspan="2"><?php echo $cambio?></td>
					    </tr>	
						<tr>
							<td width="15%">Fecha</td>
							<td width="85%" colspan="2"><?php echo $fecha?></td>
					    </tr>	
						<tr>
							<td width="15%">Simbolo</td>
							<td width="85%" colspan="2"><?php echo $simbolo?></td>
					    </tr>							
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="aceptar()" border="1" onMouseOver="style.cursor=cursor">
			  </div>
			 </div>
		  </div>
		</div>
	</body>
</html>
