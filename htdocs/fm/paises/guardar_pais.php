<?
include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php");

$accion=$_POST["accion"];
if (!isset($accion)) { $accion=$_GET["accion"]; }

$nombrepais=strtoupper(valida_caracteres($_POST["Anombre"]));

if ($accion=="alta") {

	$query_comprobar="SELECT * FROM paises WHERE nombrepais='$nombrepais' AND borrado=0";
	$rs_comprobar=mysql_query($query_comprobar);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		?><script>
			alert ("No se puede agregar este Pais porque existe en la tabla.");
			location.href="index.php";
		</script>
		<?
	} else {
		$query_operacion="INSERT INTO paises (codpais, nombrepais, borrado)	VALUES ('', '$nombrepais', '0')";					
		$rs_operacion=mysql_query($query_operacion);
		if ($rs_operacion) { $mensaje="El pais ha sido dado de alta correctamente"; }
		$cabecera1="Inicio >> Paises; Nuevo Pais ";
		$cabecera2="INSERTAR PAIS ";
		$sel_maximo="SELECT max(codpais) as maximo FROM paises";
		$rs_maximo=mysql_query($sel_maximo);
		$codpais=mysql_result($rs_maximo,0,"maximo");
	}	
}

if ($accion=="modificar") {
	$codpais=$_POST["Zid"];
	$query="UPDATE paises SET nombrepais='$nombrepais', borrado=0 WHERE codpais='$codpais'";
	$rs_query=mysql_query($query);
	if ($rs_query) { $mensaje="Los datos del Pais han sido modificados correctamente"; }
	$cabecera1="Inicio >> Paises; Modificar Pais ";
	$cabecera2="MODIFICAR PAIS";
}

if ($accion=="baja") {
	$codpais=$_GET["codpais"];
	$query_comprobar="SELECT * FROM monedas WHERE codpais='$codpais' AND borrado=0";
	$rs_comprobar=mysql_query($query_comprobar);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		?><script>
			alert ("No se puede eliminar este Pais porque tiene articulos asociados.");
			location.href="eliminar_pais.php?codpais=<? echo $codpais?>";
		</script>
		<?
	} else {
		$query="UPDATE paises SET borrado=1 WHERE codpais='$codpais'";
		$rs_query=mysql_query($query);
		if ($rs_query) { $mensaje="El pais ha sido eliminado correctamente"; }
		$cabecera1="Inicio >> Paises; Eliminar Pais ";
		$cabecera2="ELIMINAR PAIS ";
		$query_mostrar="SELECT * FROM paises WHERE codpais='$codpais'";
		$rs_mostrar=mysql_query($query_mostrar);
		$codpais=mysql_result($rs_mostrar,0,"codpais");
		$nombrepais=mysql_result($rs_mostrar,0,"nombrepais");
	}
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
							<td width="15%">C&oacute;digo de Pais</td>
							<td width="85%" colspan="2"><?php echo $codpais?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre de Pais</td>
						    <td width="85%" colspan="2"><?php echo $nombrepais?></td>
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
