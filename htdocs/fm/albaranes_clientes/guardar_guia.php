<?
	include ("../conectar.php"); 
	include ("../funciones/fechas.php");
	include ("../funciones/val_caracteres.php"); 	
	include ("../funciones/graba_stock.php");	
	include ("../funciones/trae_parametros.php");	
	 
	$accion=$_POST["accion"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }

	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { $cadena_busqueda=$_GET["cadena_busqueda"]; }

	$codfacturatmp=$_POST["codfacturatmp"];
	$codcliente=$_POST["codcliente"];
	$coddireccion=$_POST["cboDireccion"];
	$codvendedor=$_POST["codvendedor"];
	$transportec=$_POST["transportec"];
	$formaopagoc=$_POST["formaopagoc"];
	$tipoguia=$_POST["tipoguia"];
	$fecha=explota($_POST["fecha"]);
	$iva=$_POST["iva"];
	$observacion=valida_caracteres($_POST["observacion"]);
	$estado=$_POST["estado"];

	if ($accion=="baja") {
		$codalbaran=$_GET["codalbaran"];
		$coddireccion=$_GET["coddir"];
		$query="UPDATE albaranes SET borrado=1 WHERE codalbaran='$codalbaran'";
		$rs_query=mysql_query($query);
		$query="SELECT * FROM albalinea WHERE codalbaran='$codalbaran' ORDER BY numlinea ASC";
		$rs_tmp=mysql_query($query);
		$contador=0;
		$baseimponible=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfamilia=mysql_result($rs_tmp,$contador,"codfamilia");
			$codigo=mysql_result($rs_tmp,$contador,"codigo");
			$cantidad=mysql_result($rs_tmp,$contador,"cantidad");

			if ( 1==param( 'emiteguia', 'estado' ) ) {
				cambia_stock($codigo, 2, 'SUMA', $cantidad );			
			}				
			
			$contador++;
		}
		if ( $rs_query ) { 
			?><script>
				alert ("La Guia de Despacho ha sido eliminada correctamente");
				location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?		
		}		
	}

?>

<html>
	<head>
	</head>
	<body>
	</body>
</html>