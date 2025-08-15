<?
include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");

$accion=$_POST["accion"];
if (!isset($accion)) { $accion=$_GET["accion"]; }

$nombre=valida_caracteres($_POST["Anombre"]);
$familia=valida_caracteres($_POST["listafamilias"]);

if ($accion=="alta") {
	$query_operacion="INSERT INTO subfamilias (codsubfamilia, codfamilia, nombre, borrado) 
					VALUES ('', '$familia', '$nombre', '0')";					
	$rs_operacion=mysql_query($query_operacion);
	if ($rs_operacion) { $mensaje="La Sub familia ha sido dada de alta correctamente"; }
	$cabecera1="Inicio >> Sub Familias &gt;&gt; Nueva Sub Familia ";
	$cabecera2="INSERTAR SUB FAMILIA ";
	$sel_maximo="SELECT max(codsubfamilia) as maximo FROM subfamilias";
	$rs_maximo=mysql_query($sel_maximo);
	$codsubfamilia=mysql_result($rs_maximo,0,"maximo");
}

if ($accion=="modificar") {
	$codsubfamilia=$_POST["Zid"];
	$familia=$_POST["listafamilias"];
	$query="UPDATE subfamilias SET codfamilia='$familia', nombre='$nombre', borrado=0 WHERE codsubfamilia='$codsubfamilia'";
	$rs_query=mysql_query($query);
	if ($rs_query) { $mensaje="Los datos de la Sub familia han sido modificados correctamente"; }
	$cabecera1="Inicio >> Sub Familias &gt;&gt; Modificar Sub Familia ";
	$cabecera2="MODIFICAR SUB FAMILIA ";
}

if ($accion=="baja") {
		$codsubfamilia=$_GET["codsubfamilia"];
		$query="UPDATE subfamilias SET borrado=1 WHERE codsubfamilia='$codsubfamilia'";
		$rs_query=mysql_query($query);
		if ($rs_query) { $mensaje="La Sub familia ha sido eliminada correctamente"; }
		$cabecera1="Inicio >> Sub Familias &gt;&gt; Eliminar Sub Familia ";
		$cabecera2="ELIMINAR SUB FAMILIA ";
		$query_mostrar="SELECT * FROM subfamilias WHERE codsubfamilia='$codsubfamilia'";
		$rs_mostrar=mysql_query($query_mostrar);
		$familia=mysql_result($rs_mostrar,0,"codsubfamilia");
		$nombre=mysql_result($rs_mostrar,0,"nombre");
	
}

?>

<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function aceptar() {
			location.href="index.php";
		}
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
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
							<td width="85%" colspan="2"><?php echo $codsubfamilia?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre Sub Familia</td>
						    <td width="85%" colspan="2"><?php echo $nombre?></td>
					    </tr>
						<?php ////////****FAMILIA ASOCIADA****///////
					  	if ($familia<>0) {
							$query_familia="SELECT nombre FROM familias WHERE codfamilia='$familia'";
							$res_familia=mysql_query($query_familia);
							$nombrefamilia=mysql_result($res_familia,0,"nombre");
						} else {
							$nombrefamilia="Sin determinar";						
						}
					  ?>
						<tr>
							<td width="15%">Nombre Familia</td>
						    <td width="85%" colspan="2"><?php echo $nombrefamilia?></td>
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
