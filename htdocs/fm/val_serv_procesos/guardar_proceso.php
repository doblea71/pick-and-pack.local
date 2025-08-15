<?
	include ("../conectar_oracle.php");
	include ("../funciones/val_caracteres.php"); 

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }

	$validacion=valida_caracteres($_POST["validacion"]);
	$codigoproceso=valida_caracteres($_POST["codigoproceso"]);
	$nombreproceso=valida_caracteres($_POST["nombreproceso"]);
	$estado=valida_caracteres($_POST["estado"]);
	//$dts=htmlspecialchars(addslashes($_POST["dts"]));
	$dts=$_POST["dts"];
	$codproceso=valida_caracteres($_POST["codproceso"]);

	$cadena_devuelta ="~".$tarifa."~".$nombreproceso."~";

	if ($accion=="nuevo") {
		$sql =" BEGIN ";
		$sql.=" INSERT INTO ".$prefijo."VF_PROCESOS ";
		$sql.=" ( CODPROCESO, COLV, DESCRIPCION, ESTADO, DTS ) ";
		$sql.=" VALUES ";
		$sql.=" ( '$codigoproceso', '$validacion', '$nombreproceso', '$estado', '$dts' ); ";
		$sql.=" COMMIT; END; ";
		$parsedr = OCIParse($conexion, $sql);			
		ociexecute($parsedr);

		?><script>
			alert ("El nuevo registro ha sido ingresada correctamente...");
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		</script><?		
	}

	if ($accion=="modificar") {

		$sql =" BEGIN ";
		$sql.=" UPDATE ".$prefijo."VF_PROCESOS ";
		$sql.=" SET ";
		$sql.=" DESCRIPCION='$nombreproceso', ";
		$sql.=" COLV='$validacion', ";
		$sql.=" ESTADO='$estado' ";
		//$sql.=" DTS='$dts' ";
		$sql.=" WHERE CODPROCESO=$codproceso ; ";
		$sql.=" COMMIT; END; ";
		$parsedr = OCIParse($conexion, $sql);			
		ociexecute($parsedr);

		?><script>
			alert ("El registro ha sido modificado correctamente...");
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		</script><?		
	}

	if ($accion=="baja") {
		$codproceso=$_GET["codproceso"];
		
		$sql =" BEGIN ";
		$sql.=" DELETE FROM ".$prefijo."VF_PROCESOS ";
		$sql.=" WHERE CODPROCESO=$codproceso ; ";
		$sql.=" COMMIT; END; ";
		$parsedr = OCIParse($conexion, $sql);			
		ociexecute($parsedr);

		?><script>
			alert ("El registro ha sido eliminado correctamente...");
			location.href="index.php?cadena_busqueda=<? echo $cadena_busqueda?>";
		</script><?		
	}
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body></body>
</html>
