<?
include ("../conectar.php"); 

$accion=$_POST["accion"];
if (!isset($accion)) { $accion=$_GET["accion"]; }

$nombre=$_POST["Anombre"];

if ($accion=="alta") {
	$query_operacion="INSERT INTO categorias (codcategoria, nombrecategoria, borrado) 
					VALUES ('', '$nombre', '0')";					
	$rs_operacion=mysql_query($query_operacion);
	if ($rs_operacion) { $mensaje="La categoria ha sido dada de alta correctamente"; }
	$cabecera1="Inicio >> Categorias &gt;&gt; Nueva Categoria ";
	$cabecera2="INSERTAR CATEGORIA ";
	$sel_maximo="SELECT max(codcategoria) as maximo FROM categorias";
	$rs_maximo=mysql_query($sel_maximo);
	$codcategoria=mysql_result($rs_maximo,0,"maximo");
}

if ($accion=="modificar") {
	$codcategoria=$_POST["Zid"];
	$query="UPDATE categorias SET nombrecategoria='$nombre', borrado=0 WHERE codcategoria='$codcategoria'";
	$rs_query=mysql_query($query);
	if ($rs_query) { $mensaje="Los datos de la categoria han sido modificados correctamente"; }
	$cabecera1="Inicio >> Categorias &gt;&gt; Modificar Categoria ";
	$cabecera2="MODIFICAR CATEGORIA ";
}

if ($accion=="baja") {
		$codcategoria=$_GET["codcategoria"];
		$query="UPDATE categorias SET borrado=1 WHERE codcategoria='$codcategoria'";
		$rs_query=mysql_query($query);
		if ($rs_query) { $mensaje="La categoria ha sido eliminada correctamente"; }
		$cabecera1="Inicio >> Categorias &gt;&gt; Eliminar Categoria ";
		$cabecera2="ELIMINAR CATEGORIA ";
		$query_mostrar="SELECT * FROM categorias WHERE codcategoria='$codcategoria'";
		$rs_mostrar=mysql_query($query_mostrar);
		$codcategoria=mysql_result($rs_mostrar,0,"codcategoria");
		$nombre=mysql_result($rs_mostrar,0,"nombrecategoria");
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
							<td width="15%">C&oacute;digo categoria</td>
							<td width="85%" colspan="2"><?php echo $codcategoria?></td>
					    </tr>
						<tr>
							<td width="15%">Nombre categoria</td>
						    <td width="85%" colspan="2"><?php echo $nombre?></td>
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
